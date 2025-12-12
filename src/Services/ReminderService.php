<?php

namespace App\Services;

use App\Repositories\SessionReminderRepository;
use App\Repositories\EnrollmentRepository;

/**
 * Reminder Service
 *
 * Handles business logic for session email reminders
 */
class ReminderService
{
    private SessionReminderRepository $reminderRepository;
    private EnrollmentRepository $enrollmentRepository;

    public function __construct(
        SessionReminderRepository $reminderRepository,
        EnrollmentRepository $enrollmentRepository
    ) {
        $this->reminderRepository = $reminderRepository;
        $this->enrollmentRepository = $enrollmentRepository;
    }

    /**
     * Schedule reminders for a session
     * Creates 3 reminders per enrolled user: 24h, 1h, 15min before session
     */
    public function scheduleRemindersForSession(int $sessionId, array $sessionData): array
    {
        try {
            // Get all active enrollments for the course
            $enrollments = $this->enrollmentRepository->findByCourse($sessionData['course_id']);

            // Filter only active enrollments
            $activeEnrollments = array_filter($enrollments, function($enrollment) {
                return $enrollment['status'] === 'active';
            });

            if (empty($activeEnrollments)) {
                return [
                    'success' => true,
                    'message' => 'No active enrollments found for this course.',
                    'data' => ['reminders_created' => 0]
                ];
            }

            // Calculate reminder times
            $sessionDateTime = new \DateTime($sessionData['session_date'] . ' ' . $sessionData['start_time']);

            // 24 hours before
            $reminder24h = (clone $sessionDateTime)->modify('-24 hours');
            // 1 hour before
            $reminder1h = (clone $sessionDateTime)->modify('-1 hour');
            // 15 minutes before
            $reminder15m = (clone $sessionDateTime)->modify('-15 minutes');

            $remindersCreated = 0;
            $now = new \DateTime();

            foreach ($activeEnrollments as $enrollment) {
                // Only schedule reminders that are in the future
                if ($reminder24h > $now) {
                    if (!$this->reminderRepository->exists($sessionId, $enrollment['user_id'], '24_hours')) {
                        $this->reminderRepository->create([
                            'session_id' => $sessionId,
                            'user_id' => $enrollment['user_id'],
                            'reminder_type' => '24_hours',
                            'scheduled_for' => $reminder24h->format('Y-m-d H:i:s'),
                            'status' => 'pending'
                        ]);
                        $remindersCreated++;
                    }
                }

                if ($reminder1h > $now) {
                    if (!$this->reminderRepository->exists($sessionId, $enrollment['user_id'], '1_hour')) {
                        $this->reminderRepository->create([
                            'session_id' => $sessionId,
                            'user_id' => $enrollment['user_id'],
                            'reminder_type' => '1_hour',
                            'scheduled_for' => $reminder1h->format('Y-m-d H:i:s'),
                            'status' => 'pending'
                        ]);
                        $remindersCreated++;
                    }
                }

                if ($reminder15m > $now) {
                    if (!$this->reminderRepository->exists($sessionId, $enrollment['user_id'], '15_minutes')) {
                        $this->reminderRepository->create([
                            'session_id' => $sessionId,
                            'user_id' => $enrollment['user_id'],
                            'reminder_type' => '15_minutes',
                            'scheduled_for' => $reminder15m->format('Y-m-d H:i:s'),
                            'status' => 'pending'
                        ]);
                        $remindersCreated++;
                    }
                }
            }

            return [
                'success' => true,
                'message' => "$remindersCreated reminders scheduled successfully.",
                'data' => ['reminders_created' => $remindersCreated]
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Error scheduling reminders: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Cancel all pending reminders for a session
     */
    public function cancelRemindersForSession(int $sessionId): array
    {
        try {
            $cancelledCount = $this->reminderRepository->cancelRemindersBySession($sessionId);

            return [
                'success' => true,
                'message' => "$cancelledCount reminders cancelled.",
                'data' => ['cancelled_count' => $cancelledCount]
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Error cancelling reminders: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Reschedule reminders (cancel old, create new)
     */
    public function rescheduleReminders(int $sessionId, array $newSessionData): array
    {
        try {
            // Cancel existing pending reminders
            $this->cancelRemindersForSession($sessionId);

            // Schedule new reminders
            return $this->scheduleRemindersForSession($sessionId, $newSessionData);

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Error rescheduling reminders: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Get pending reminders that need to be sent
     */
    public function getPendingReminders(string $currentTime = null): array
    {
        try {
            $reminders = $this->reminderRepository->getPendingReminders($currentTime);

            return [
                'success' => true,
                'data' => $reminders
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Error retrieving pending reminders: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Mark reminder as sent
     */
    public function markReminderAsSent(int $reminderId): bool
    {
        return $this->reminderRepository->markAsSent($reminderId);
    }

    /**
     * Mark reminder as failed
     */
    public function markReminderAsFailed(int $reminderId, string $errorMessage): bool
    {
        return $this->reminderRepository->markAsFailed($reminderId, $errorMessage);
    }

    /**
     * Get reminder statistics for a session
     */
    public function getReminderStatistics(int $sessionId): array
    {
        try {
            $stats = $this->reminderRepository->getReminderStatistics($sessionId);

            return [
                'success' => true,
                'data' => $stats
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Error retrieving reminder statistics: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Cleanup old sent/cancelled reminders
     */
    public function cleanupOldReminders(int $daysOld = 30): array
    {
        try {
            $deletedCount = $this->reminderRepository->deleteOldReminders($daysOld);

            return [
                'success' => true,
                'message' => "$deletedCount old reminders deleted.",
                'data' => ['deleted_count' => $deletedCount]
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Error cleaning up reminders: ' . $e->getMessage()
            ];
        }
    }
}
