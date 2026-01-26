<?php

namespace App\Services;

use App\Repositories\EnrollmentRepository;
use App\Repositories\CourseRepository;
use App\Repositories\UserRepository;
use App\Repositories\ProgressRepository;
use App\Core\Auth;
use App\Core\Database;

/**
 * Enrollment Service
 *
 * Handles business logic for course enrollments
 */
class EnrollmentService
{
    private EnrollmentRepository $enrollmentRepository;
    private CourseRepository $courseRepository;
    private UserRepository $userRepository;
    private ProgressRepository $progressRepository;
    private Database $db;
    private Auth $auth;

    public function __construct(
        EnrollmentRepository $enrollmentRepository,
        CourseRepository $courseRepository,
        UserRepository $userRepository,
        ProgressRepository $progressRepository,
        Database $db,
        Auth $auth
    ) {
        $this->enrollmentRepository = $enrollmentRepository;
        $this->courseRepository = $courseRepository;
        $this->userRepository = $userRepository;
        $this->progressRepository = $progressRepository;
        $this->db = $db;
        $this->auth = $auth;
    }

    /**
     * Enroll a user in a course
     *
     * @param int $userId User ID to enroll
     * @param int $courseId Course ID
     * @param bool $bypassPublishedCheck Allow admins to enroll users in draft courses
     */
    public function enrollUser(int $userId, int $courseId, bool $bypassPublishedCheck = false): array
    {
        // 1. Validate user exists
        $user = $this->userRepository->findById($userId);
        if (!$user) {
            return ['success' => false, 'message' => 'User not found.'];
        }

        // 2. Validate course exists
        $course = $this->courseRepository->findById($courseId);
        if (!$course) {
            return ['success' => false, 'message' => 'Course not found.'];
        }

        // 3. Check if course is published (unless bypassed by admin)
        if (!$bypassPublishedCheck && $course['status'] !== 'published') {
            return ['success' => false, 'message' => 'Course is not available for enrollment.'];
        }

        // 4. Check if already enrolled
        if ($this->enrollmentRepository->checkEnrollment($userId, $courseId)) {
            return ['success' => false, 'message' => 'User is already enrolled in this course.'];
        }

        // 5. Check course capacity
        if (!empty($course['max_enrollments'])) {
            $currentEnrollments = $this->enrollmentRepository->count(['course_id' => $courseId]);
            if ($currentEnrollments >= $course['max_enrollments']) {
                return [
                    'success' => false,
                    'message' => 'This course has reached its maximum enrollment capacity.'
                ];
            }
        }

        // 6. Check prerequisites
        if (!empty($course['prerequisites'])) {
            $prerequisiteIds = json_decode($course['prerequisites'], true);
            if (is_array($prerequisiteIds)) {
                foreach ($prerequisiteIds as $prereqId) {
                    $prereqEnrollment = $this->enrollmentRepository->findByUserAndCourse($userId, $prereqId);
                    if (!$prereqEnrollment || $prereqEnrollment['status'] !== 'completed') {
                        $prereqCourse = $this->courseRepository->findById($prereqId);
                        return [
                            'success' => false,
                            'message' => 'You must complete "' . ($prereqCourse['title'] ?? 'prerequisite course') . '" before enrolling in this course.'
                        ];
                    }
                }
            }
        }

        // 7. Create enrollment
        try {
            $enrollmentId = $this->enrollmentRepository->create([
                'user_id' => $userId,
                'course_id' => $courseId,
                'status' => 'active'
            ]);

            return [
                'success' => true,
                'message' => 'Successfully enrolled in course.',
                'enrollment_id' => $enrollmentId
            ];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Failed to enroll: ' . $e->getMessage()];
        }
    }

    /**
     * Unenroll a user from a course
     */
    public function unenroll(int $userId, int $courseId): array
    {
        // Find enrollment
        $enrollment = $this->enrollmentRepository->findByUserAndCourse($userId, $courseId);
        if (!$enrollment) {
            return ['success' => false, 'message' => 'Enrollment not found.'];
        }

        // Check if user can unenroll (only active enrollments can be dropped)
        if ($enrollment['status'] === 'completed') {
            return ['success' => false, 'message' => 'Cannot unenroll from a completed course.'];
        }

        // Update status to dropped
        try {
            $this->enrollmentRepository->update($enrollment['id'], [
                'status' => 'dropped'
            ]);

            return ['success' => true, 'message' => 'Successfully unenrolled from course.'];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Failed to unenroll: ' . $e->getMessage()];
        }
    }

    /**
     * Bulk enroll users in a course
     *
     * This method is only accessible to admins/trainers, so it bypasses the published check.
     * Admins should be able to enroll users in draft courses for testing/preparation.
     */
    public function bulkEnroll(array $userIds, int $courseId): array
    {
        // Validate course exists
        $course = $this->courseRepository->findById($courseId);
        if (!$course) {
            return ['success' => false, 'message' => 'Course not found.'];
        }

        // Enroll users (bypass published check since this is admin bulk enrollment)
        $enrolled = 0;
        $skipped = 0;
        $errors = [];

        foreach ($userIds as $userId) {
            // Pass true to bypass published check for bulk enrollment
            $result = $this->enrollUser((int)$userId, $courseId, true);
            if ($result['success']) {
                $enrolled++;
            } else {
                if (str_contains($result['message'], 'already enrolled')) {
                    $skipped++;
                } else {
                    $errors[] = "User $userId: " . $result['message'];
                }
            }
        }

        // Build detailed message
        $message = "Enrolled $enrolled users. Skipped $skipped (already enrolled).";
        if (!empty($errors)) {
            $message .= " Errors: " . implode('; ', $errors);
        }

        return [
            'success' => true,
            'message' => $message,
            'enrolled' => $enrolled,
            'skipped' => $skipped,
            'errors' => $errors
        ];
    }

    /**
     * Get user's enrollments
     */
    public function getUserEnrollments(int $userId): array
    {
        return $this->enrollmentRepository->findByUser($userId);
    }

    /**
     * Get course roster (enrolled users)
     */
    public function getCourseRoster(int $courseId): array
    {
        return $this->enrollmentRepository->findByCourse($courseId);
    }

    /**
     * Check if user can access course
     */
    public function canAccessCourse(int $userId, int $courseId): bool
    {
        // Check if user is enrolled
        $enrollment = $this->enrollmentRepository->findByUserAndCourse($userId, $courseId);
        if (!$enrollment) {
            return false;
        }

        // Check if enrollment status allows access
        return in_array($enrollment['status'], ['active', 'completed']);
    }

    /**
     * Get enrollment statistics
     */
    public function getCourseStatistics(int $courseId): array
    {
        return $this->enrollmentRepository->getCourseStatistics($courseId);
    }

    /**
     * Get user statistics
     */
    public function getUserStatistics(int $userId): array
    {
        return $this->enrollmentRepository->getUserStatistics($userId);
    }

    /**
     * Update enrollment progress
     */
    public function updateProgress(int $enrollmentId, float $percentage): array
    {
        try {
            $this->enrollmentRepository->updateProgress($enrollmentId, $percentage);

            // If progress reaches 100%, mark as completed
            if ($percentage >= 100.0) {
                $this->enrollmentRepository->markAsCompleted($enrollmentId);
            }

            return ['success' => true, 'message' => 'Progress updated successfully.'];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Failed to update progress: ' . $e->getMessage()];
        }
    }

    /**
     * Calculate course progress for an enrollment
     */
    public function calculateProgress(int $enrollmentId): float
    {
        // Get enrollment
        $enrollment = $this->enrollmentRepository->findById($enrollmentId);
        if (!$enrollment) {
            throw new \Exception('Enrollment not found');
        }

        // Get total lessons count for the course
        $sql = "SELECT COUNT(DISTINCT l.id) as total_lessons
                FROM lessons l
                INNER JOIN modules m ON l.module_id = m.id
                WHERE m.course_id = ?";
        $result = $this->db->fetchOne($sql, [$enrollment['course_id']]);
        $totalLessons = (int)($result['total_lessons'] ?? 0);

        if ($totalLessons === 0) {
            return 0.0;
        }

        // Get completed lessons count
        $completedLessons = $this->progressRepository->getCompletedLessonsCount($enrollmentId);

        // Calculate percentage
        $percentage = round(($completedLessons / $totalLessons) * 100, 2);

        // Update enrollment record
        $this->enrollmentRepository->update($enrollmentId, [
            'progress_percentage' => $percentage
        ]);

        return $percentage;
    }

    /**
     * Get recent enrollments (for dashboard)
     */
    public function getRecentEnrollments(int $limit = 10): array
    {
        return $this->enrollmentRepository->getRecentEnrollments($limit);
    }
}
