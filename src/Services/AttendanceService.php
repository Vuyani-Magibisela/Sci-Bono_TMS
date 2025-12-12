<?php

namespace App\Services;

use App\Repositories\AttendanceRepository;
use App\Repositories\SessionRepository;
use App\Repositories\EnrollmentRepository;
use App\Core\Database;

/**
 * Attendance Service
 *
 * Handles business logic for session attendance
 */
class AttendanceService
{
    private AttendanceRepository $attendanceRepository;
    private SessionRepository $sessionRepository;
    private EnrollmentRepository $enrollmentRepository;
    private Database $db;

    public function __construct(
        AttendanceRepository $attendanceRepository,
        SessionRepository $sessionRepository,
        EnrollmentRepository $enrollmentRepository,
        Database $db
    ) {
        $this->attendanceRepository = $attendanceRepository;
        $this->sessionRepository = $sessionRepository;
        $this->enrollmentRepository = $enrollmentRepository;
        $this->db = $db;
    }

    /**
     * Initialize attendance for a session
     * Creates attendance records for all enrolled users
     */
    public function initializeAttendance(int $sessionId): array
    {
        // 1. Validate session exists
        $session = $this->sessionRepository->findById($sessionId);
        if (!$session) {
            return ['success' => false, 'message' => 'Session not found.'];
        }

        try {
            $count = $this->attendanceRepository->initializeAttendanceForSession($sessionId);

            return [
                'success' => true,
                'message' => "Initialized attendance for $count users.",
                'data' => ['initialized_count' => $count]
            ];

        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Error initializing attendance: ' . $e->getMessage()];
        }
    }

    /**
     * Mark attendance for a single user
     */
    public function markAttendance(int $sessionId, int $userId, string $status, int $markedBy, array $additionalData = []): array
    {
        // 1. Validate session exists
        $session = $this->sessionRepository->findById($sessionId);
        if (!$session) {
            return ['success' => false, 'message' => 'Session not found.'];
        }

        // 2. Validate user is enrolled in the course
        $enrollment = $this->enrollmentRepository->findByUserAndCourse($userId, $session['course_id']);
        if (!$enrollment) {
            return ['success' => false, 'message' => 'User is not enrolled in this course.'];
        }

        // 3. Validate status
        $validStatuses = ['present', 'absent', 'late', 'excused'];
        if (!in_array($status, $validStatuses)) {
            return ['success' => false, 'message' => 'Invalid attendance status.'];
        }

        try {
            // Check if attendance record exists
            $existing = $this->attendanceRepository->findBySessionAndUser($sessionId, $userId);

            $updateData = [
                'status' => $status,
                'marked_by' => $markedBy,
                'marked_at' => date('Y-m-d H:i:s')
            ];

            // Add additional data (notes, check-in/out times)
            if (isset($additionalData['notes'])) {
                $updateData['notes'] = $additionalData['notes'];
            }

            if (isset($additionalData['check_in_time'])) {
                $updateData['check_in_time'] = $additionalData['check_in_time'];
            }

            if (isset($additionalData['check_out_time'])) {
                $updateData['check_out_time'] = $additionalData['check_out_time'];
            }

            // Auto-populate check-in time for present/late status
            if (($status === 'present' || $status === 'late') && !isset($additionalData['check_in_time'])) {
                $updateData['check_in_time'] = date('Y-m-d H:i:s');
            }

            if ($existing) {
                // Update existing record
                $success = $this->attendanceRepository->update($existing['id'], $updateData);
            } else {
                // Create new record
                $updateData['session_id'] = $sessionId;
                $updateData['user_id'] = $userId;
                $updateData['enrollment_id'] = $enrollment['id'];
                $success = $this->attendanceRepository->create($updateData);
            }

            if ($success) {
                return [
                    'success' => true,
                    'message' => 'Attendance marked successfully.',
                    'data' => $this->attendanceRepository->findBySessionAndUser($sessionId, $userId)
                ];
            } else {
                return ['success' => false, 'message' => 'Failed to mark attendance.'];
            }

        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Error marking attendance: ' . $e->getMessage()];
        }
    }

    /**
     * Bulk mark attendance (for multiple users)
     */
    public function bulkMarkAttendance(int $sessionId, array $attendanceData, int $markedBy): array
    {
        // 1. Validate session exists
        $session = $this->sessionRepository->findById($sessionId);
        if (!$session) {
            return ['success' => false, 'message' => 'Session not found.'];
        }

        try {
            $this->db->beginTransaction();

            // Add session_id to each attendance record
            foreach ($attendanceData as &$data) {
                $data['session_id'] = $sessionId;
            }

            $results = $this->attendanceRepository->bulkMarkAttendance($attendanceData, $markedBy);

            $this->db->commit();

            return [
                'success' => true,
                'message' => "{$results['success']} attendance records updated, {$results['failed']} failed.",
                'data' => $results
            ];

        } catch (\Exception $e) {
            $this->db->rollBack();
            return ['success' => false, 'message' => 'Error with bulk attendance: ' . $e->getMessage()];
        }
    }

    /**
     * Mark all users as present
     */
    public function markAllPresent(int $sessionId, int $markedBy): array
    {
        // 1. Validate session exists
        $session = $this->sessionRepository->findById($sessionId);
        if (!$session) {
            return ['success' => false, 'message' => 'Session not found.'];
        }

        try {
            // First initialize attendance if not already done
            $this->attendanceRepository->initializeAttendanceForSession($sessionId);

            // Mark all as present
            $count = $this->attendanceRepository->markAllPresent($sessionId, $markedBy);

            return [
                'success' => true,
                'message' => "$count users marked as present.",
                'data' => ['marked_count' => $count]
            ];

        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Error marking all present: ' . $e->getMessage()];
        }
    }

    /**
     * Mark all users as absent
     */
    public function markAllAbsent(int $sessionId, int $markedBy): array
    {
        // 1. Validate session exists
        $session = $this->sessionRepository->findById($sessionId);
        if (!$session) {
            return ['success' => false, 'message' => 'Session not found.'];
        }

        try {
            // First initialize attendance if not already done
            $this->attendanceRepository->initializeAttendanceForSession($sessionId);

            // Mark all as absent
            $count = $this->attendanceRepository->markAllAbsent($sessionId, $markedBy);

            return [
                'success' => true,
                'message' => "$count users marked as absent.",
                'data' => ['marked_count' => $count]
            ];

        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Error marking all absent: ' . $e->getMessage()];
        }
    }

    /**
     * Get attendance report for a session
     */
    public function getAttendanceReport(int $sessionId): array
    {
        // 1. Validate session exists
        $session = $this->sessionRepository->findById($sessionId, true);
        if (!$session) {
            return ['success' => false, 'message' => 'Session not found.'];
        }

        try {
            $attendanceRecords = $this->attendanceRepository->findBySession($sessionId);
            $statistics = $this->attendanceRepository->getAttendanceStatistics($sessionId);

            // Calculate percentage
            $total = $statistics['total'];
            $statistics['present_percentage'] = $total > 0 ? round(($statistics['present_count'] / $total) * 100, 1) : 0;
            $statistics['absent_percentage'] = $total > 0 ? round(($statistics['absent_count'] / $total) * 100, 1) : 0;
            $statistics['late_percentage'] = $total > 0 ? round(($statistics['late_count'] / $total) * 100, 1) : 0;
            $statistics['excused_percentage'] = $total > 0 ? round(($statistics['excused_count'] / $total) * 100, 1) : 0;

            return [
                'success' => true,
                'data' => [
                    'session' => $session,
                    'attendance_records' => $attendanceRecords,
                    'statistics' => $statistics
                ]
            ];

        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Error generating report: ' . $e->getMessage()];
        }
    }

    /**
     * Get user attendance statistics
     */
    public function getUserAttendanceStatistics(int $userId, int $courseId = null): array
    {
        try {
            $stats = $this->attendanceRepository->getUserAttendanceStatistics($userId, $courseId);
            $attendanceRate = $this->attendanceRepository->getUserAttendanceRate($userId, $courseId);

            $stats['attendance_rate'] = round($attendanceRate, 1);

            return [
                'success' => true,
                'data' => $stats
            ];

        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Error retrieving statistics: ' . $e->getMessage()];
        }
    }

    /**
     * Get attendance records for a user
     */
    public function getUserAttendance(int $userId, int $limit = null): array
    {
        try {
            $records = $this->attendanceRepository->findByUser($userId, $limit);

            return [
                'success' => true,
                'data' => $records
            ];

        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Error retrieving attendance: ' . $e->getMessage()];
        }
    }

    /**
     * Update attendance notes
     */
    public function updateAttendanceNotes(int $attendanceId, string $notes): array
    {
        try {
            $updated = $this->attendanceRepository->update($attendanceId, [
                'notes' => $notes
            ]);

            if ($updated) {
                return [
                    'success' => true,
                    'message' => 'Notes updated successfully.',
                    'data' => $this->attendanceRepository->findById($attendanceId)
                ];
            } else {
                return ['success' => false, 'message' => 'Failed to update notes.'];
            }

        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Error updating notes: ' . $e->getMessage()];
        }
    }
}
