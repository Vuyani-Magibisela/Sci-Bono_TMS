<?php

namespace App\Controllers;

use App\Core\Controller;

/**
 * Reports & Analytics Controller
 *
 * Provides comprehensive reporting and analytics for admins
 */
class ReportsController extends Controller
{
    public function __construct()
    {
        parent::__construct();

        // Require admin role
        if (!$this->auth->hasRole(['super_admin', 'admin', 'organization_manager'])) {
            redirect('/dashboard');
            exit;
        }
    }

    /**
     * Display reports dashboard
     */
    public function index(): void
    {
        $data = [
            'page_title' => 'Reports & Analytics',
        ];

        $this->view('admin/reports/index', $data);
    }

    /**
     * User activity report
     */
    public function userActivity(): void
    {
        $db = $this->app()->getDatabase();

        // Date range filter
        $startDate = $_GET['start_date'] ?? date('Y-m-d', strtotime('-30 days'));
        $endDate = $_GET['end_date'] ?? date('Y-m-d');

        // Get user registration trends
        $registrations = $db->fetchAll("
            SELECT
                DATE(created_at) as date,
                COUNT(*) as count
            FROM users
            WHERE created_at BETWEEN ? AND ?
            GROUP BY DATE(created_at)
            ORDER BY date ASC
        ", [$startDate, $endDate]);

        // Get active users by role
        $usersByRole = $db->fetchAll("
            SELECT
                r.name as role_name,
                COUNT(DISTINCT u.id) as user_count
            FROM users u
            LEFT JOIN user_roles ur ON u.id = ur.user_id
            LEFT JOIN roles r ON ur.role_id = r.id
            WHERE u.deleted_at IS NULL
            GROUP BY r.name
            ORDER BY user_count DESC
        ");

        // Get user login activity (last 30 days)
        $loginActivity = $db->fetchAll("
            SELECT
                DATE(created_at) as date,
                COUNT(*) as login_count
            FROM users
            WHERE created_at BETWEEN ? AND ?
            GROUP BY DATE(created_at)
            ORDER BY date DESC
            LIMIT 30
        ", [$startDate, $endDate]);

        $data = [
            'page_title' => 'User Activity Report',
            'start_date' => $startDate,
            'end_date' => $endDate,
            'registrations' => $registrations,
            'users_by_role' => $usersByRole,
            'login_activity' => $loginActivity,
        ];

        $this->view('admin/reports/user-activity', $data);
    }

    /**
     * Course performance report
     */
    public function coursePerformance(): void
    {
        $db = $this->app()->getDatabase();

        // Get course enrollment statistics
        $courseStats = $db->fetchAll("
            SELECT
                c.id,
                c.title,
                c.slug,
                COUNT(DISTINCT e.id) as total_enrollments,
                SUM(CASE WHEN e.status = 'completed' THEN 1 ELSE 0 END) as completed_count,
                SUM(CASE WHEN e.status = 'in_progress' THEN 1 ELSE 0 END) as in_progress_count,
                AVG(e.progress_percentage) as avg_progress,
                COUNT(DISTINCT s.id) as total_submissions,
                AVG(s.score) as avg_score
            FROM courses c
            LEFT JOIN enrollments e ON c.id = e.course_id
            LEFT JOIN submissions s ON e.id = s.enrollment_id
            WHERE c.deleted_at IS NULL
            GROUP BY c.id
            ORDER BY total_enrollments DESC
        ");

        // Get completion rates by course
        $completionRates = [];
        foreach ($courseStats as $course) {
            if ($course['total_enrollments'] > 0) {
                $completionRates[] = [
                    'course' => $course['title'],
                    'rate' => round(($course['completed_count'] / $course['total_enrollments']) * 100, 2)
                ];
            }
        }

        $data = [
            'page_title' => 'Course Performance Report',
            'course_stats' => $courseStats,
            'completion_rates' => $completionRates,
        ];

        $this->view('admin/reports/course-performance', $data);
    }

    /**
     * Enrollment trends report
     */
    public function enrollmentTrends(): void
    {
        $db = $this->app()->getDatabase();

        // Date range filter
        $startDate = $_GET['start_date'] ?? date('Y-m-d', strtotime('-90 days'));
        $endDate = $_GET['end_date'] ?? date('Y-m-d');

        // Get enrollment trends
        $enrollmentTrends = $db->fetchAll("
            SELECT
                DATE(enrolled_at) as date,
                COUNT(*) as enrollment_count
            FROM enrollments
            WHERE enrolled_at BETWEEN ? AND ?
            GROUP BY DATE(enrolled_at)
            ORDER BY date ASC
        ", [$startDate, $endDate]);

        // Get enrollments by status
        $enrollmentsByStatus = $db->fetchOne("
            SELECT
                SUM(CASE WHEN status = 'enrolled' THEN 1 ELSE 0 END) as enrolled,
                SUM(CASE WHEN status = 'in_progress' THEN 1 ELSE 0 END) as in_progress,
                SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed,
                SUM(CASE WHEN status = 'dropped' THEN 1 ELSE 0 END) as dropped
            FROM enrollments
            WHERE enrolled_at BETWEEN ? AND ?
        ", [$startDate, $endDate]);

        // Get top courses by enrollment
        $topCourses = $db->fetchAll("
            SELECT
                c.title,
                COUNT(e.id) as enrollment_count
            FROM courses c
            INNER JOIN enrollments e ON c.id = e.course_id
            WHERE e.enrolled_at BETWEEN ? AND ?
            GROUP BY c.id
            ORDER BY enrollment_count DESC
            LIMIT 10
        ", [$startDate, $endDate]);

        $data = [
            'page_title' => 'Enrollment Trends Report',
            'start_date' => $startDate,
            'end_date' => $endDate,
            'enrollment_trends' => $enrollmentTrends,
            'enrollments_by_status' => $enrollmentsByStatus,
            'top_courses' => $topCourses,
        ];

        $this->view('admin/reports/enrollment-trends', $data);
    }

    /**
     * Assessment analytics report
     */
    public function assessmentAnalytics(): void
    {
        $db = $this->app()->getDatabase();

        // Get assessment statistics
        $assessmentStats = $db->fetchAll("
            SELECT
                a.id,
                a.title,
                c.title as course_title,
                COUNT(DISTINCT s.id) as total_submissions,
                AVG(s.score) as avg_score,
                MIN(s.score) as min_score,
                MAX(s.score) as max_score,
                SUM(CASE WHEN s.score >= a.passing_score THEN 1 ELSE 0 END) as passed_count,
                AVG(s.time_taken) as avg_time_taken
            FROM assessments a
            LEFT JOIN courses c ON a.course_id = c.id
            LEFT JOIN submissions s ON a.id = s.assessment_id AND s.status = 'graded'
            WHERE a.deleted_at IS NULL
            GROUP BY a.id
            ORDER BY total_submissions DESC
        ");

        // Get question type distribution
        $questionTypes = $db->fetchAll("
            SELECT
                type,
                COUNT(*) as count
            FROM questions
            WHERE deleted_at IS NULL
            GROUP BY type
            ORDER BY count DESC
        ");

        // Get grading statistics
        $gradingStats = $db->fetchOne("
            SELECT
                COUNT(*) as total_submissions,
                SUM(CASE WHEN status = 'graded' THEN 1 ELSE 0 END) as graded,
                SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
                SUM(CASE WHEN status = 'in_progress' THEN 1 ELSE 0 END) as in_progress
            FROM submissions
        ");

        $data = [
            'page_title' => 'Assessment Analytics Report',
            'assessment_stats' => $assessmentStats,
            'question_types' => $questionTypes,
            'grading_stats' => $gradingStats,
        ];

        $this->view('admin/reports/assessment-analytics', $data);
    }

    /**
     * Organization report (for admins)
     */
    public function organizationReport(): void
    {
        $db = $this->app()->getDatabase();

        // Get organization statistics
        $orgStats = $db->fetchAll("
            SELECT
                o.id,
                o.code,
                o.name,
                o.type,
                o.status,
                COUNT(DISTINCT u.id) as user_count,
                COUNT(DISTINCT e.id) as enrollment_count,
                SUM(CASE WHEN e.status = 'completed' THEN 1 ELSE 0 END) as completed_enrollments
            FROM organizations o
            LEFT JOIN users u ON o.id = u.organization_id AND u.deleted_at IS NULL
            LEFT JOIN enrollments e ON u.id = e.user_id
            WHERE o.deleted_at IS NULL
            GROUP BY o.id
            ORDER BY user_count DESC
        ");

        // Get organization types distribution
        $orgTypeDistribution = $db->fetchAll("
            SELECT
                type,
                COUNT(*) as count
            FROM organizations
            WHERE deleted_at IS NULL
            GROUP BY type
            ORDER BY count DESC
        ");

        $data = [
            'page_title' => 'Organization Report',
            'org_stats' => $orgStats,
            'org_type_distribution' => $orgTypeDistribution,
        ];

        $this->view('admin/reports/organization-report', $data);
    }

    /**
     * Export report to CSV
     */
    public function export(): void
    {
        $reportType = $_GET['type'] ?? 'users';
        $db = $this->app()->getDatabase();

        // Set headers for CSV download
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $reportType . '_report_' . date('Y-m-d') . '.csv"');

        $output = fopen('php://output', 'w');

        switch ($reportType) {
            case 'users':
                fputcsv($output, ['ID', 'Name', 'Email', 'Organization', 'Role', 'Status', 'Created At']);
                $data = $db->fetchAll("
                    SELECT
                        u.id,
                        CONCAT(u.first_name, ' ', u.last_name) as name,
                        u.email,
                        o.name as organization,
                        r.name as role,
                        CASE WHEN u.deleted_at IS NULL THEN 'Active' ELSE 'Inactive' END as status,
                        u.created_at
                    FROM users u
                    LEFT JOIN organizations o ON u.organization_id = o.id
                    LEFT JOIN user_roles ur ON u.id = ur.user_id
                    LEFT JOIN roles r ON ur.role_id = r.id
                    ORDER BY u.created_at DESC
                ");
                foreach ($data as $row) {
                    fputcsv($output, $row);
                }
                break;

            case 'enrollments':
                fputcsv($output, ['Enrollment ID', 'User', 'Course', 'Status', 'Progress', 'Enrolled Date', 'Completed Date']);
                $data = $db->fetchAll("
                    SELECT
                        e.id,
                        CONCAT(u.first_name, ' ', u.last_name) as user_name,
                        c.title as course,
                        e.status,
                        CONCAT(e.progress_percentage, '%') as progress,
                        e.enrolled_at,
                        e.completed_at
                    FROM enrollments e
                    INNER JOIN users u ON e.user_id = u.id
                    INNER JOIN courses c ON e.course_id = c.id
                    ORDER BY e.enrolled_at DESC
                ");
                foreach ($data as $row) {
                    fputcsv($output, $row);
                }
                break;

            case 'courses':
                fputcsv($output, ['Course ID', 'Title', 'Published', 'Enrollments', 'Avg Progress', 'Created Date']);
                $data = $db->fetchAll("
                    SELECT
                        c.id,
                        c.title,
                        CASE WHEN c.published = 1 THEN 'Yes' ELSE 'No' END as published,
                        COUNT(e.id) as enrollments,
                        CONCAT(ROUND(AVG(e.progress_percentage), 2), '%') as avg_progress,
                        c.created_at
                    FROM courses c
                    LEFT JOIN enrollments e ON c.id = e.course_id
                    WHERE c.deleted_at IS NULL
                    GROUP BY c.id
                    ORDER BY enrollments DESC
                ");
                foreach ($data as $row) {
                    fputcsv($output, $row);
                }
                break;
        }

        fclose($output);
        exit;
    }
}
