<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Repositories\CourseRepository;
use App\Repositories\EnrollmentRepository;
use App\Repositories\UserRepository;

/**
 * Dashboard Controller
 *
 * Handles the main dashboard view for authenticated users.
 * Shows role-specific content and statistics.
 */
class DashboardController extends Controller
{
    private Auth $auth;
    private CourseRepository $courseRepository;
    private EnrollmentRepository $enrollmentRepository;
    private UserRepository $userRepository;

    public function __construct()
    {
        parent::__construct();
        $this->auth = new Auth($this->session(), $this->db());
        $this->courseRepository = new CourseRepository($this->db());
        $this->enrollmentRepository = new EnrollmentRepository($this->db());
        $this->userRepository = new UserRepository($this->db());
    }

    /**
     * Show the dashboard
     */
    public function index(): void
    {
        // Ensure user is authenticated
        if (!$this->auth->check()) {
            $this->session()->error('Please login to access the dashboard');
            $this->redirect('/auth/login');
            return;
        }

        // Get current user data
        $user = $this->auth->user();
        $isAdmin = $this->auth->hasRole(['admin', 'super_admin']);
        $isTrainer = $this->auth->hasRole(['trainer', 'admin', 'super_admin']);

        // Get statistics based on role
        $stats = $this->getStatistics($user, $isAdmin, $isTrainer);

        // Get recent activity
        $recentCourses = $this->getRecentCourses($user, $isAdmin, $isTrainer);
        $myEnrollments = $this->getMyEnrollments($user['id']);

        $this->view('dashboard/index', [
            'title' => 'Dashboard',
            'user' => $user,
            'isAdmin' => $isAdmin,
            'isTrainer' => $isTrainer,
            'stats' => $stats,
            'recentCourses' => $recentCourses,
            'myEnrollments' => $myEnrollments
        ]);
    }

    /**
     * Get statistics based on user role
     */
    private function getStatistics(array $user, bool $isAdmin, bool $isTrainer): array
    {
        $stats = [];

        if ($isAdmin) {
            // Admin statistics
            $stats['total_users'] = $this->getTotalUsers();
            $stats['total_courses'] = $this->getTotalCourses();
            $stats['total_enrollments'] = $this->getTotalEnrollments();
            $stats['active_learners'] = $this->getActiveLearners();
        } elseif ($isTrainer) {
            // Trainer statistics
            $stats['my_courses'] = $this->getTrainerCourseCount($user['id']);
            $stats['total_enrollments'] = $this->getTrainerEnrollmentCount($user['id']);
            $stats['completion_rate'] = $this->getTrainerCompletionRate($user['id']);
        } else {
            // Learner statistics
            $stats['enrolled_courses'] = $this->getLearnerEnrollmentCount($user['id']);
            $stats['completed_courses'] = $this->getLearnerCompletedCount($user['id']);
            $stats['in_progress'] = $this->getLearnerInProgressCount($user['id']);
            $stats['completion_rate'] = $this->getLearnerCompletionRate($user['id']);
        }

        return $stats;
    }

    /**
     * Get recent courses based on role
     */
    private function getRecentCourses(array $user, bool $isAdmin, bool $isTrainer): array
    {
        if ($isAdmin || $isTrainer) {
            // Show all recent courses for admin/trainer
            return $this->courseRepository->findAll([], 5, 0);
        }

        return [];
    }

    /**
     * Get user's enrollments
     */
    private function getMyEnrollments(int $userId): array
    {
        return $this->enrollmentRepository->findByUserId($userId, 5);
    }

    // Admin statistics methods
    private function getTotalUsers(): int
    {
        return $this->userRepository->count([]);
    }

    private function getTotalCourses(): int
    {
        return $this->courseRepository->count([]);
    }

    private function getTotalEnrollments(): int
    {
        return $this->enrollmentRepository->count([]);
    }

    private function getActiveLearners(): int
    {
        // Users who have at least one enrollment
        $sql = "SELECT COUNT(DISTINCT user_id) as count FROM enrollments WHERE status = 'active'";
        $result = $this->db()->fetchOne($sql);
        return (int)($result['count'] ?? 0);
    }

    // Trainer statistics methods
    private function getTrainerCourseCount(int $userId): int
    {
        return $this->courseRepository->count(['created_by' => $userId]);
    }

    private function getTrainerEnrollmentCount(int $userId): int
    {
        $sql = "SELECT COUNT(*) as count FROM enrollments e
                INNER JOIN courses c ON e.course_id = c.id
                WHERE c.created_by = ?";
        $result = $this->db()->fetchOne($sql, [$userId]);
        return (int)($result['count'] ?? 0);
    }

    private function getTrainerCompletionRate(int $userId): float
    {
        $sql = "SELECT
                    COUNT(*) as total,
                    SUM(CASE WHEN e.status = 'completed' THEN 1 ELSE 0 END) as completed
                FROM enrollments e
                INNER JOIN courses c ON e.course_id = c.id
                WHERE c.created_by = ?";
        $result = $this->db()->fetchOne($sql, [$userId]);

        if (empty($result) || $result['total'] == 0) {
            return 0.0;
        }

        return round(($result['completed'] / $result['total']) * 100, 1);
    }

    // Learner statistics methods
    private function getLearnerEnrollmentCount(int $userId): int
    {
        return $this->enrollmentRepository->count(['user_id' => $userId]);
    }

    private function getLearnerCompletedCount(int $userId): int
    {
        return $this->enrollmentRepository->count(['user_id' => $userId, 'status' => 'completed']);
    }

    private function getLearnerInProgressCount(int $userId): int
    {
        return $this->enrollmentRepository->count(['user_id' => $userId, 'status' => 'active']);
    }

    private function getLearnerCompletionRate(int $userId): float
    {
        $total = $this->getLearnerEnrollmentCount($userId);

        if ($total == 0) {
            return 0.0;
        }

        $completed = $this->getLearnerCompletedCount($userId);
        return round(($completed / $total) * 100, 1);
    }
}
