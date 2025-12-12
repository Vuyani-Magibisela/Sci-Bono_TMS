<?php

namespace App\Services;

use App\Repositories\SessionRepository;
use App\Repositories\CourseRepository;
use App\Repositories\EnrollmentRepository;
use App\Repositories\CourseTrainerRepository;
use App\Repositories\AttendanceRepository;
use App\Core\Database;

/**
 * Session Service
 *
 * Handles business logic for training sessions
 */
class SessionService
{
    private SessionRepository $sessionRepository;
    private CourseRepository $courseRepository;
    private EnrollmentRepository $enrollmentRepository;
    private CourseTrainerRepository $courseTrainerRepository;
    private AttendanceRepository $attendanceRepository;
    private ReminderService $reminderService;
    private Database $db;

    public function __construct(
        SessionRepository $sessionRepository,
        CourseRepository $courseRepository,
        EnrollmentRepository $enrollmentRepository,
        CourseTrainerRepository $courseTrainerRepository,
        AttendanceRepository $attendanceRepository,
        ReminderService $reminderService,
        Database $db
    ) {
        $this->sessionRepository = $sessionRepository;
        $this->courseRepository = $courseRepository;
        $this->enrollmentRepository = $enrollmentRepository;
        $this->courseTrainerRepository = $courseTrainerRepository;
        $this->attendanceRepository = $attendanceRepository;
        $this->reminderService = $reminderService;
        $this->db = $db;
    }

    /**
     * Create a new session
     */
    public function createSession(array $data, int $createdBy): array
    {
        // 1. Validate course exists
        $course = $this->courseRepository->findById($data['course_id']);
        if (!$course) {
            return ['success' => false, 'message' => 'Course not found.'];
        }

        // 2. Validate trainer is assigned to course
        if (!$this->courseTrainerRepository->isTrainerAssignedToCourse($data['trainer_id'], $data['course_id'])) {
            return ['success' => false, 'message' => 'Trainer is not assigned to this course.'];
        }

        // 3. Validate session date is not in the past
        $sessionDate = new \DateTime($data['session_date']);
        $today = new \DateTime('today');
        if ($sessionDate < $today) {
            return ['success' => false, 'message' => 'Session date cannot be in the past.'];
        }

        // 4. Validate start time is before end time
        $startTime = new \DateTime($data['start_time']);
        $endTime = new \DateTime($data['end_time']);
        if ($startTime >= $endTime) {
            return ['success' => false, 'message' => 'Start time must be before end time.'];
        }

        // 5. Validate session type-specific fields
        if ($data['type'] === 'online' || $data['type'] === 'hybrid') {
            if (empty($data['meeting_link'])) {
                return ['success' => false, 'message' => 'Meeting link is required for online/hybrid sessions.'];
            }
        }

        if ($data['type'] === 'face_to_face' || $data['type'] === 'hybrid') {
            if (empty($data['location'])) {
                return ['success' => false, 'message' => 'Location is required for face-to-face/hybrid sessions.'];
            }
        }

        try {
            $this->db->beginTransaction();

            // Add created_by
            $data['created_by'] = $createdBy;

            // Create main session
            $sessionId = $this->sessionRepository->create($data);

            if (!$sessionId) {
                $this->db->rollBack();
                return ['success' => false, 'message' => 'Failed to create session.'];
            }

            // Get the created session
            $session = $this->sessionRepository->findById($sessionId);

            // If recurring, generate child sessions
            $childSessions = [];
            if (isset($data['recurring_pattern']) && $data['recurring_pattern'] !== 'none') {
                $childSessions = $this->generateRecurringSessions($sessionId, $data);

                if (empty($childSessions)) {
                    $this->db->rollBack();
                    return ['success' => false, 'message' => 'Failed to generate recurring sessions.'];
                }
            }

            // Initialize attendance for the session
            $this->attendanceRepository->initializeAttendanceForSession($sessionId);

            // Schedule reminders for enrolled users
            $this->reminderService->scheduleRemindersForSession($sessionId, $session);

            $this->db->commit();

            return [
                'success' => true,
                'message' => 'Session created successfully.' . (count($childSessions) > 0 ? ' ' . count($childSessions) . ' recurring sessions generated.' : ''),
                'data' => [
                    'session_id' => $sessionId,
                    'session' => $session,
                    'child_sessions' => $childSessions
                ]
            ];

        } catch (\Exception $e) {
            $this->db->rollBack();
            return ['success' => false, 'message' => 'Error creating session: ' . $e->getMessage()];
        }
    }

    /**
     * Generate recurring sessions
     */
    public function generateRecurringSessions(int $parentId, array $parentData): array
    {
        $pattern = $parentData['recurring_pattern'];
        $startDate = new \DateTime($parentData['session_date']);
        $endDate = isset($parentData['recurring_until']) ?
            new \DateTime($parentData['recurring_until']) :
            (clone $startDate)->modify('+6 months'); // Default 6 months

        $childSessions = [];
        $currentDate = clone $startDate;

        // Limit to prevent infinite loops
        $maxOccurrences = 100;
        $occurrenceCount = 0;

        while ($currentDate <= $endDate && $occurrenceCount < $maxOccurrences) {
            // Move to next occurrence based on pattern
            switch ($pattern) {
                case 'daily':
                    $currentDate->modify('+1 day');
                    break;
                case 'weekly':
                    $currentDate->modify('+1 week');
                    break;
                case 'monthly':
                    $currentDate->modify('+1 month');
                    break;
                default:
                    break 2; // Exit loop if invalid pattern
            }

            if ($currentDate > $endDate) {
                break;
            }

            try {
                // Create child session
                $childId = $this->sessionRepository->createChildSession(
                    $parentId,
                    $currentDate->format('Y-m-d')
                );

                if ($childId) {
                    $childSession = $this->sessionRepository->findById($childId);

                    // Initialize attendance for child session
                    $this->attendanceRepository->initializeAttendanceForSession($childId);

                    // Schedule reminders for child session
                    $this->reminderService->scheduleRemindersForSession($childId, $childSession);

                    $childSessions[] = $childSession;
                    $occurrenceCount++;
                }

            } catch (\Exception $e) {
                // Log error but continue with other sessions
                log_message("Failed to create recurring session: " . $e->getMessage(), 'error');
            }
        }

        return $childSessions;
    }

    /**
     * Update session
     */
    public function updateSession(int $sessionId, array $data): array
    {
        // 1. Validate session exists
        $session = $this->sessionRepository->findById($sessionId);
        if (!$session) {
            return ['success' => false, 'message' => 'Session not found.'];
        }

        // 2. Check if session can be updated (not completed or cancelled)
        if (in_array($session['status'], ['completed', 'cancelled'])) {
            return ['success' => false, 'message' => 'Cannot update a ' . $session['status'] . ' session.'];
        }

        // 3. Validate trainer if being changed
        if (isset($data['trainer_id']) && $data['trainer_id'] != $session['trainer_id']) {
            if (!$this->courseTrainerRepository->isTrainerAssignedToCourse($data['trainer_id'], $session['course_id'])) {
                return ['success' => false, 'message' => 'New trainer is not assigned to this course.'];
            }
        }

        // 4. Validate times if being changed
        if (isset($data['start_time']) && isset($data['end_time'])) {
            $startTime = new \DateTime($data['start_time']);
            $endTime = new \DateTime($data['end_time']);
            if ($startTime >= $endTime) {
                return ['success' => false, 'message' => 'Start time must be before end time.'];
            }
        }

        try {
            $this->db->beginTransaction();

            // Update session
            $updated = $this->sessionRepository->update($sessionId, $data);

            if (!$updated) {
                $this->db->rollBack();
                return ['success' => false, 'message' => 'Failed to update session.'];
            }

            // If date/time changed, reschedule reminders
            if (isset($data['session_date']) || isset($data['start_time'])) {
                $updatedSession = $this->sessionRepository->findById($sessionId);
                $this->reminderService->rescheduleReminders($sessionId, $updatedSession);
            }

            $this->db->commit();

            return [
                'success' => true,
                'message' => 'Session updated successfully.',
                'data' => $this->sessionRepository->findById($sessionId)
            ];

        } catch (\Exception $e) {
            $this->db->rollBack();
            return ['success' => false, 'message' => 'Error updating session: ' . $e->getMessage()];
        }
    }

    /**
     * Cancel session
     */
    public function cancelSession(int $sessionId, string $reason = null): array
    {
        // 1. Validate session exists
        $session = $this->sessionRepository->findById($sessionId);
        if (!$session) {
            return ['success' => false, 'message' => 'Session not found.'];
        }

        // 2. Check if already cancelled
        if ($session['status'] === 'cancelled') {
            return ['success' => false, 'message' => 'Session is already cancelled.'];
        }

        try {
            $this->db->beginTransaction();

            // Update session status
            $this->sessionRepository->update($sessionId, [
                'status' => 'cancelled',
                'notes' => ($session['notes'] ?? '') . "\n\nCancelled: " . ($reason ?? 'No reason provided')
            ]);

            // Cancel all pending reminders
            $this->reminderService->cancelRemindersForSession($sessionId);

            // TODO: Send cancellation email to enrolled users

            $this->db->commit();

            return [
                'success' => true,
                'message' => 'Session cancelled successfully.',
                'data' => $this->sessionRepository->findById($sessionId)
            ];

        } catch (\Exception $e) {
            $this->db->rollBack();
            return ['success' => false, 'message' => 'Error cancelling session: ' . $e->getMessage()];
        }
    }

    /**
     * Delete session
     */
    public function deleteSession(int $sessionId): array
    {
        // 1. Validate session exists
        $session = $this->sessionRepository->findById($sessionId);
        if (!$session) {
            return ['success' => false, 'message' => 'Session not found.'];
        }

        // 2. Check if session has attendance records
        $attendanceCount = $this->attendanceRepository->count(['session_id' => $sessionId]);
        if ($attendanceCount > 0) {
            return ['success' => false, 'message' => 'Cannot delete session with attendance records. Cancel it instead.'];
        }

        try {
            $this->sessionRepository->delete($sessionId);

            return [
                'success' => true,
                'message' => 'Session deleted successfully.'
            ];

        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Error deleting session: ' . $e->getMessage()];
        }
    }

    /**
     * Get sessions for a user (based on enrollments)
     */
    public function getUserSessions(int $userId): array
    {
        try {
            $sessions = $this->sessionRepository->findByUser($userId);

            return [
                'success' => true,
                'data' => $sessions
            ];

        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Error retrieving sessions: ' . $e->getMessage()];
        }
    }

    /**
     * Get sessions for a trainer
     */
    public function getTrainerSessions(int $trainerId, string $status = null): array
    {
        try {
            $sessions = $this->sessionRepository->findByTrainer($trainerId, $status);

            return [
                'success' => true,
                'data' => $sessions
            ];

        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Error retrieving trainer sessions: ' . $e->getMessage()];
        }
    }

    /**
     * Get upcoming sessions
     */
    public function getUpcomingSessions(int $limit = 10, array $filters = []): array
    {
        try {
            $sessions = $this->sessionRepository->findUpcoming($limit, $filters);

            return [
                'success' => true,
                'data' => $sessions
            ];

        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Error retrieving upcoming sessions: ' . $e->getMessage()];
        }
    }

    /**
     * Get session with attendance statistics
     */
    public function getSessionWithStats(int $sessionId): array
    {
        try {
            $session = $this->sessionRepository->findById($sessionId, true);

            if (!$session) {
                return ['success' => false, 'message' => 'Session not found.'];
            }

            $stats = $this->sessionRepository->getSessionStatistics($sessionId);

            return [
                'success' => true,
                'data' => [
                    'session' => $session,
                    'statistics' => $stats
                ]
            ];

        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Error retrieving session: ' . $e->getMessage()];
        }
    }
}
