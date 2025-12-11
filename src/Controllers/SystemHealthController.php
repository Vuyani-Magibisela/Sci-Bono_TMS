<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Repositories\UserRepository;
use App\Repositories\CourseRepository;
use App\Repositories\EnrollmentRepository;

/**
 * System Health Monitoring Controller
 *
 * Provides system health and monitoring dashboard for admins
 */
class SystemHealthController extends Controller
{
    private UserRepository $userRepository;
    private CourseRepository $courseRepository;
    private EnrollmentRepository $enrollmentRepository;

    public function __construct()
    {
        parent::__construct();

        // Require admin role
        if (!$this->auth->hasRole(['super_admin', 'admin'])) {
            redirect('/dashboard');
            exit;
        }

        $db = $this->app()->getDatabase();
        $this->userRepository = new UserRepository($db);
        $this->courseRepository = new CourseRepository($db);
        $this->enrollmentRepository = new EnrollmentRepository($db);
    }

    /**
     * Display system health dashboard
     */
    public function index(): void
    {
        $data = [
            'page_title' => 'System Health',
            'database' => $this->getDatabaseHealth(),
            'system' => $this->getSystemInfo(),
            'statistics' => $this->getSystemStatistics(),
            'disk_space' => $this->getDiskSpace(),
            'php_info' => $this->getPhpInfo(),
        ];

        $this->view('admin/system-health/index', $data);
    }

    /**
     * Get database health status
     */
    private function getDatabaseHealth(): array
    {
        $status = [
            'connected' => false,
            'database' => null,
            'tables_count' => 0,
            'total_size' => 0,
        ];

        try {
            $db = $this->app()->getDatabase();

            // Check connection
            $result = $db->fetchOne("SELECT DATABASE() as db_name");
            $status['connected'] = true;
            $status['database'] = $result['db_name'] ?? 'unknown';

            // Get table count and size
            $tables = $db->fetchAll("
                SELECT
                    COUNT(*) as table_count,
                    SUM(data_length + index_length) as total_size
                FROM information_schema.TABLES
                WHERE table_schema = DATABASE()
            ");

            if (!empty($tables)) {
                $status['tables_count'] = $tables[0]['table_count'] ?? 0;
                $status['total_size'] = $tables[0]['total_size'] ?? 0;
            }
        } catch (\Exception $e) {
            $status['error'] = $e->getMessage();
        }

        return $status;
    }

    /**
     * Get system information
     */
    private function getSystemInfo(): array
    {
        return [
            'php_version' => phpversion(),
            'server_software' => $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown',
            'server_os' => php_uname('s') . ' ' . php_uname('r'),
            'server_time' => date('Y-m-d H:i:s'),
            'timezone' => date_default_timezone_get(),
            'max_execution_time' => ini_get('max_execution_time'),
            'memory_limit' => ini_get('memory_limit'),
            'upload_max_filesize' => ini_get('upload_max_filesize'),
            'post_max_size' => ini_get('post_max_size'),
        ];
    }

    /**
     * Get system statistics
     */
    private function getSystemStatistics(): array
    {
        try {
            $db = $this->app()->getDatabase();

            // User statistics
            $users = $db->fetchOne("
                SELECT
                    COUNT(*) as total,
                    SUM(CASE WHEN deleted_at IS NULL THEN 1 ELSE 0 END) as active,
                    SUM(CASE WHEN deleted_at IS NOT NULL THEN 1 ELSE 0 END) as inactive
                FROM users
            ");

            // Course statistics
            $courses = $db->fetchOne("
                SELECT
                    COUNT(*) as total,
                    SUM(CASE WHEN published = 1 THEN 1 ELSE 0 END) as published,
                    SUM(CASE WHEN published = 0 THEN 1 ELSE 0 END) as draft
                FROM courses
                WHERE deleted_at IS NULL
            ");

            // Enrollment statistics
            $enrollments = $db->fetchOne("
                SELECT
                    COUNT(*) as total,
                    SUM(CASE WHEN status = 'in_progress' THEN 1 ELSE 0 END) as in_progress,
                    SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed
                FROM enrollments
            ");

            // Assessment statistics
            $assessments = $db->fetchOne("
                SELECT
                    COUNT(*) as total
                FROM assessments
                WHERE deleted_at IS NULL
            ");

            // Recent activity (last 24 hours)
            $recentActivity = $db->fetchOne("
                SELECT
                    COUNT(*) as new_users
                FROM users
                WHERE created_at >= DATE_SUB(NOW(), INTERVAL 24 HOUR)
            ");

            $recentEnrollments = $db->fetchOne("
                SELECT
                    COUNT(*) as new_enrollments
                FROM enrollments
                WHERE enrolled_at >= DATE_SUB(NOW(), INTERVAL 24 HOUR)
            ");

            return [
                'users' => $users ?? ['total' => 0, 'active' => 0, 'inactive' => 0],
                'courses' => $courses ?? ['total' => 0, 'published' => 0, 'draft' => 0],
                'enrollments' => $enrollments ?? ['total' => 0, 'in_progress' => 0, 'completed' => 0],
                'assessments' => $assessments ?? ['total' => 0],
                'recent_users' => $recentActivity['new_users'] ?? 0,
                'recent_enrollments' => $recentEnrollments['new_enrollments'] ?? 0,
            ];
        } catch (\Exception $e) {
            return [
                'error' => $e->getMessage(),
                'users' => ['total' => 0, 'active' => 0, 'inactive' => 0],
                'courses' => ['total' => 0, 'published' => 0, 'draft' => 0],
                'enrollments' => ['total' => 0, 'in_progress' => 0, 'completed' => 0],
                'assessments' => ['total' => 0],
                'recent_users' => 0,
                'recent_enrollments' => 0,
            ];
        }
    }

    /**
     * Get disk space information
     */
    private function getDiskSpace(): array
    {
        $path = $_SERVER['DOCUMENT_ROOT'] ?? '/var/www/html';

        return [
            'free' => disk_free_space($path),
            'total' => disk_total_space($path),
            'used' => disk_total_space($path) - disk_free_space($path),
            'percent_used' => round((disk_total_space($path) - disk_free_space($path)) / disk_total_space($path) * 100, 2),
        ];
    }

    /**
     * Get PHP configuration information
     */
    private function getPhpInfo(): array
    {
        $extensions = get_loaded_extensions();
        $requiredExtensions = [
            'mysqli', 'pdo', 'pdo_mysql', 'mbstring', 'curl',
            'gd', 'zip', 'xml', 'json', 'openssl'
        ];

        $extensionStatus = [];
        foreach ($requiredExtensions as $ext) {
            $extensionStatus[$ext] = extension_loaded($ext);
        }

        return [
            'version' => phpversion(),
            'sapi' => php_sapi_name(),
            'extensions' => $extensionStatus,
            'all_extensions_count' => count($extensions),
        ];
    }

    /**
     * API endpoint for real-time health data
     */
    public function apiStatus(): void
    {
        header('Content-Type: application/json');

        $data = [
            'database' => $this->getDatabaseHealth(),
            'statistics' => $this->getSystemStatistics(),
            'disk_space' => $this->getDiskSpace(),
            'timestamp' => date('Y-m-d H:i:s'),
        ];

        echo json_encode($data);
        exit;
    }
}
