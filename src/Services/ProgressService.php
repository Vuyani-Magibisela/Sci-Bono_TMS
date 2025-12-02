<?php

namespace App\Services;

use App\Repositories\ProgressRepository;
use App\Repositories\EnrollmentRepository;
use App\Core\Auth;

/**
 * Progress Service
 *
 * Handles business logic for lesson progress tracking
 */
class ProgressService
{
    private ProgressRepository $progressRepository;
    private EnrollmentRepository $enrollmentRepository;
    private Auth $auth;

    public function __construct(
        ProgressRepository $progressRepository,
        EnrollmentRepository $enrollmentRepository,
        Auth $auth
    ) {
        $this->progressRepository = $progressRepository;
        $this->enrollmentRepository = $enrollmentRepository;
        $this->auth = $auth;
    }

    /**
     * Mark a lesson as complete
     */
    public function markLessonComplete(int $enrollmentId, int $lessonId): array
    {
        // Verify enrollment exists and user has access
        $enrollment = $this->enrollmentRepository->findById($enrollmentId);
        if (!$enrollment) {
            return ['success' => false, 'message' => 'Enrollment not found.'];
        }

        // Verify user owns this enrollment or is admin
        if ((int)$enrollment['user_id'] !== $this->auth->id() && 
            !$this->auth->hasRole(['super_admin', 'admin'])) {
            return ['success' => false, 'message' => 'Unauthorized.'];
        }

        try {
            // Mark lesson as complete
            $this->progressRepository->markAsComplete($enrollmentId, $lessonId);

            // Recalculate and update enrollment progress
            $this->updateEnrollmentProgress($enrollmentId);

            return [
                'success' => true,
                'message' => 'Lesson marked as complete.',
                'progress' => $this->getEnrollmentProgress($enrollmentId)
            ];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Failed to update progress: ' . $e->getMessage()];
        }
    }

    /**
     * Mark a lesson as incomplete
     */
    public function markLessonIncomplete(int $enrollmentId, int $lessonId): array
    {
        // Verify enrollment and permissions
        $enrollment = $this->enrollmentRepository->findById($enrollmentId);
        if (!$enrollment) {
            return ['success' => false, 'message' => 'Enrollment not found.'];
        }

        if ((int)$enrollment['user_id'] !== $this->auth->id() && 
            !$this->auth->hasRole(['super_admin', 'admin'])) {
            return ['success' => false, 'message' => 'Unauthorized.'];
        }

        try {
            // Mark lesson as incomplete
            $this->progressRepository->markAsIncomplete($enrollmentId, $lessonId);

            // Recalculate and update enrollment progress
            $this->updateEnrollmentProgress($enrollmentId);

            return [
                'success' => true,
                'message' => 'Lesson marked as incomplete.',
                'progress' => $this->getEnrollmentProgress($enrollmentId)
            ];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Failed to update progress: ' . $e->getMessage()];
        }
    }

    /**
     * Track lesson access (update last accessed timestamp)
     */
    public function trackLessonAccess(int $enrollmentId, int $lessonId): array
    {
        try {
            $this->progressRepository->updateLastAccessed($enrollmentId, $lessonId);
            $this->enrollmentRepository->updateLastAccessed($enrollmentId);

            return ['success' => true, 'message' => 'Access tracked.'];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Failed to track access: ' . $e->getMessage()];
        }
    }

    /**
     * Update time spent on a lesson
     */
    public function updateTimeSpent(int $enrollmentId, int $lessonId, int $seconds): array
    {
        try {
            $this->progressRepository->updateTimeSpent($enrollmentId, $lessonId, $seconds);

            return ['success' => true, 'message' => 'Time tracked.'];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Failed to track time: ' . $e->getMessage()];
        }
    }

    /**
     * Save learner notes for a lesson
     */
    public function saveNotes(int $enrollmentId, int $lessonId, string $notes): array
    {
        // Verify enrollment and permissions
        $enrollment = $this->enrollmentRepository->findById($enrollmentId);
        if (!$enrollment) {
            return ['success' => false, 'message' => 'Enrollment not found.'];
        }

        if ((int)$enrollment['user_id'] !== $this->auth->id()) {
            return ['success' => false, 'message' => 'Unauthorized.'];
        }

        try {
            $this->progressRepository->saveNotes($enrollmentId, $lessonId, $notes);

            return ['success' => true, 'message' => 'Notes saved.'];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Failed to save notes: ' . $e->getMessage()];
        }
    }

    /**
     * Get enrollment progress details
     */
    public function getEnrollmentProgress(int $enrollmentId): array
    {
        $statistics = $this->progressRepository->getEnrollmentStatistics($enrollmentId);
        $progressRecords = $this->progressRepository->getEnrollmentProgressWithDetails($enrollmentId);
        $nextLesson = $this->progressRepository->getNextLesson($enrollmentId);

        return [
            'statistics' => $statistics,
            'lessons' => $progressRecords,
            'next_lesson' => $nextLesson
        ];
    }

    /**
     * Calculate and update enrollment progress percentage
     */
    public function updateEnrollmentProgress(int $enrollmentId): bool
    {
        $statistics = $this->progressRepository->getEnrollmentStatistics($enrollmentId);
        $percentage = $statistics['completion_percentage'] ?? 0;

        // Update enrollment
        $this->enrollmentRepository->updateProgress($enrollmentId, $percentage);

        // If 100% complete, mark enrollment as completed
        if ($percentage >= 100.0) {
            $this->enrollmentRepository->markAsCompleted($enrollmentId);
        }

        return true;
    }

    /**
     * Initialize progress tracking for a new enrollment
     */
    public function initializeEnrollment(int $enrollmentId): array
    {
        try {
            $count = $this->progressRepository->initializeEnrollmentProgress($enrollmentId);

            return [
                'success' => true,
                'message' => 'Progress tracking initialized.',
                'lessons_initialized' => $count
            ];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Failed to initialize: ' . $e->getMessage()];
        }
    }

    /**
     * Get next lesson to study
     */
    public function getNextLesson(int $enrollmentId): ?array
    {
        return $this->progressRepository->getNextLesson($enrollmentId);
    }

    /**
     * Get recently accessed lessons
     */
    public function getRecentLessons(int $enrollmentId, int $limit = 5): array
    {
        return $this->progressRepository->getRecentLessons($enrollmentId, $limit);
    }

    /**
     * Get progress for a specific lesson
     */
    public function getLessonProgress(int $enrollmentId, int $lessonId): ?array
    {
        return $this->progressRepository->findByEnrollmentAndLesson($enrollmentId, $lessonId);
    }

    /**
     * Bulk mark lessons as complete (for testing or admin)
     */
    public function bulkMarkComplete(int $enrollmentId, array $lessonIds): array
    {
        // Verify enrollment and admin permissions
        if (!$this->auth->hasRole(['super_admin', 'admin', 'trainer'])) {
            return ['success' => false, 'message' => 'Unauthorized.'];
        }

        $completed = 0;
        foreach ($lessonIds as $lessonId) {
            try {
                $this->progressRepository->markAsComplete($enrollmentId, $lessonId);
                $completed++;
            } catch (\Exception $e) {
                // Continue with next lesson
            }
        }

        // Update overall enrollment progress
        $this->updateEnrollmentProgress($enrollmentId);

        return [
            'success' => true,
            'message' => "Marked $completed lessons as complete.",
            'completed_count' => $completed
        ];
    }

    /**
     * Reset progress for an enrollment (admin only)
     */
    public function resetProgress(int $enrollmentId): array
    {
        // Verify admin permissions
        if (!$this->auth->hasRole(['super_admin', 'admin'])) {
            return ['success' => false, 'message' => 'Unauthorized.'];
        }

        try {
            // Get all progress records
            $progressRecords = $this->progressRepository->findByEnrollment($enrollmentId);

            // Mark all as incomplete
            foreach ($progressRecords as $progress) {
                $this->progressRepository->update($progress['id'], [
                    'completed' => 0,
                    'completed_at' => null,
                    'time_spent' => 0
                ]);
            }

            // Reset enrollment progress
            $this->enrollmentRepository->updateProgress($enrollmentId, 0);

            return [
                'success' => true,
                'message' => 'Progress reset successfully.'
            ];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Failed to reset progress: ' . $e->getMessage()];
        }
    }

    /**
     * Get completion report for an enrollment
     */
    public function getCompletionReport(int $enrollmentId): array
    {
        $statistics = $this->progressRepository->getEnrollmentStatistics($enrollmentId);
        $progressRecords = $this->progressRepository->getEnrollmentProgressWithDetails($enrollmentId);

        // Group by modules
        $modules = [];
        foreach ($progressRecords as $record) {
            $moduleId = $record['module_id'];
            
            if (!isset($modules[$moduleId])) {
                $modules[$moduleId] = [
                    'id' => $moduleId,
                    'title' => $record['module_title'],
                    'order' => $record['module_order'],
                    'lessons' => [],
                    'total_lessons' => 0,
                    'completed_lessons' => 0,
                    'completion_percentage' => 0
                ];
            }

            $modules[$moduleId]['lessons'][] = $record;
            $modules[$moduleId]['total_lessons']++;
            if ($record['completed']) {
                $modules[$moduleId]['completed_lessons']++;
            }
        }

        // Calculate module completion percentages
        foreach ($modules as &$module) {
            if ($module['total_lessons'] > 0) {
                $module['completion_percentage'] = round(
                    ($module['completed_lessons'] / $module['total_lessons']) * 100,
                    2
                );
            }
        }

        // Sort modules by order
        usort($modules, fn($a, $b) => $a['order'] <=> $b['order']);

        return [
            'statistics' => $statistics,
            'modules' => array_values($modules)
        ];
    }
}
