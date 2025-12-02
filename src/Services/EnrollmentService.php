<?php

namespace App\Services;

use App\Repositories\EnrollmentRepository;
use App\Repositories\CourseRepository;
use App\Repositories\UserRepository;
use App\Core\Auth;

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
    private Auth $auth;

    public function __construct(
        EnrollmentRepository $enrollmentRepository,
        CourseRepository $courseRepository,
        UserRepository $userRepository,
        Auth $auth
    ) {
        $this->enrollmentRepository = $enrollmentRepository;
        $this->courseRepository = $courseRepository;
        $this->userRepository = $userRepository;
        $this->auth = $auth;
    }

    /**
     * Enroll a user in a course
     */
    public function enrollUser(int $userId, int $courseId): array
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

        // 3. Check if course is published
        if ($course['status'] !== 'published') {
            return ['success' => false, 'message' => 'Course is not available for enrollment.'];
        }

        // 4. Check if already enrolled
        if ($this->enrollmentRepository->checkEnrollment($userId, $courseId)) {
            return ['success' => false, 'message' => 'User is already enrolled in this course.'];
        }

        // 5. TODO: Check capacity (max_enrollments) if set
        // 6. TODO: Check prerequisites if set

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
     */
    public function bulkEnroll(array $userIds, int $courseId): array
    {
        // Validate course exists
        $course = $this->courseRepository->findById($courseId);
        if (!$course) {
            return ['success' => false, 'message' => 'Course not found.'];
        }

        // Enroll users
        $enrolled = 0;
        $skipped = 0;
        $errors = [];

        foreach ($userIds as $userId) {
            $result = $this->enrollUser($userId, $courseId);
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

        return [
            'success' => true,
            'message' => "Enrolled $enrolled users. Skipped $skipped (already enrolled).",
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
            return 0.0;
        }

        // Get total lessons in course
        $sql = "SELECT COUNT(l.id) as total_lessons
                FROM lessons l
                INNER JOIN modules m ON l.module_id = m.id
                WHERE m.course_id = ?";
        
        $courseId = $enrollment['course_id'];
        
        // TODO: Execute query to get total lessons
        // For now, return current progress
        return (float)$enrollment['progress_percentage'];
    }

    /**
     * Get recent enrollments (for dashboard)
     */
    public function getRecentEnrollments(int $limit = 10): array
    {
        return $this->enrollmentRepository->getRecentEnrollments($limit);
    }
}
