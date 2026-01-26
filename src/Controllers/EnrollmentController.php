<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Services\EnrollmentService;
use App\Services\CourseService;
use App\Repositories\EnrollmentRepository;
use App\Repositories\CourseRepository;
use App\Repositories\UserRepository;
use App\Repositories\ProgressRepository;
use App\Models\Course;

/**
 * Enrollment Controller
 *
 * Handles enrollment operations and user course management
 */
class EnrollmentController extends Controller
{
    private EnrollmentService $enrollmentService;
    private CourseService $courseService;
    private EnrollmentRepository $enrollmentRepository;
    private CourseRepository $courseRepository;

    public function __construct()
    {
        parent::__construct();

        $db = $this->app()->getDatabase();
        $auth = $this->auth();

        $this->enrollmentRepository = new EnrollmentRepository($db);
        $this->courseRepository = new CourseRepository($db);
        $userRepository = new UserRepository($db);
        $progressRepository = new ProgressRepository($db);

        $this->courseService = new CourseService($this->courseRepository, $auth);
        $this->enrollmentService = new EnrollmentService(
            $this->enrollmentRepository,
            $this->courseRepository,
            $userRepository,
            $progressRepository,
            $db,
            $auth
        );
    }

    /**
     * Enroll current user in a course
     */
    public function enroll(): void
    {
        $courseId = (int)$this->input('course_id');
        $userId = $this->auth()->id();

        $result = $this->enrollmentService->enrollUser($userId, $courseId);

        if ($result['success']) {
            $this->session()->success($result['message']);
            $this->redirect('/enrollments/my-courses');
        } else {
            $this->session()->error($result['message']);
            $this->redirect('/courses/' . $courseId);
        }
    }

    /**
     * Show learner's enrolled courses
     */
    public function myEnrollments(): void
    {
        $userId = $this->auth()->id();
        $enrollments = $this->enrollmentService->getUserEnrollments($userId);
        $statistics = $this->enrollmentService->getUserStatistics($userId);

        $this->view('enrollments/my-courses', [
            'enrollments' => $enrollments,
            'statistics' => $statistics,
            'page_title' => 'My Courses'
        ]);
    }

    /**
     * Show course roster (enrolled learners)
     */
    public function courseRoster(int $courseId): void
    {
        // Check permission - only course creator, trainers, or admins can view roster
        $course = $this->courseRepository->findById($courseId);
        
        if (!$course) {
            $this->session()->error('Course not found.');
            $this->redirect('/courses');
            return;
        }

        $canView = $this->auth()->hasRole(['super_admin', 'admin', 'trainer']) ||
                   (int)$course['created_by'] === $this->auth()->id();

        if (!$canView) {
            $this->session()->error('You do not have permission to view this roster.');
            $this->redirect('/courses');
            return;
        }

        $enrollments = $this->enrollmentService->getCourseRoster($courseId);
        $statistics = $this->enrollmentService->getCourseStatistics($courseId);

        $this->view('enrollments/course-roster', [
            'course' => $course,
            'enrollments' => $enrollments,
            'statistics' => $statistics,
            'page_title' => 'Course Roster - ' . $course['title']
        ]);
    }

    /**
     * Unenroll from course
     */
    public function unenroll(): void
    {
        $courseId = (int)$this->input('course_id');
        $userId = $this->auth()->id();

        $result = $this->enrollmentService->unenroll($userId, $courseId);

        if ($result['success']) {
            $this->session()->success($result['message']);
        } else {
            $this->session()->error($result['message']);
        }

        $this->redirect('/enrollments/my-courses');
    }

    /**
     * Show bulk enrollment form
     */
    public function bulkEnrollForm(int $courseId): void
    {
        $course = $this->courseRepository->findById($courseId);

        if (!$course) {
            $this->session()->error('Course not found.');
            $this->redirect('/courses');
            return;
        }

        // Check permission
        $canManage = $this->auth()->hasRole(['super_admin', 'admin', 'trainer']) ||
                     (int)$course['created_by'] === $this->auth()->id();

        if (!$canManage) {
            $this->session()->error('You do not have permission to bulk enroll users.');
            $this->redirect('/courses/' . $courseId);
            return;
        }

        // Get all users (learners) for multi-select
        $db = $this->app()->getDatabase();
        $userRepo = new UserRepository($db);
        $users = $userRepo->findAll([], 1000, 0);

        // Get already enrolled user IDs
        $enrollments = $this->enrollmentRepository->findByCourse($courseId);
        $enrolledUserIds = array_column($enrollments, 'user_id');

        $this->view('enrollments/bulk-enroll', [
            'title' => 'Bulk Enrollment - ' . $course['title'],
            'course' => new Course($course),
            'users' => $users,
            'enrolledUserIds' => $enrolledUserIds,
            'page_title' => 'Bulk Enrollment - ' . $course['title']
        ]);
    }

    /**
     * Process bulk enrollment
     */
    public function bulkEnroll(): void
    {
        $courseId = (int)$this->input('course_id');
        $method = $this->input('method', 'select');

        // Check which method: 'select' (multi-select) or 'csv' (file upload)
        if ($method === 'csv') {
            $this->bulkEnrollFromCsv($courseId);
            return;
        }

        // Multi-select method
        $userIds = $this->input('user_ids', []);

        // If user_ids is a string (comma-separated), convert to array
        if (is_string($userIds)) {
            $userIds = array_map('trim', explode(',', $userIds));
            $userIds = array_filter($userIds); // Remove empty values
        }

        if (empty($userIds)) {
            $this->session()->error('No users selected for enrollment.');
            $this->redirect("/enrollments/bulk-enroll/$courseId");
            return;
        }

        $result = $this->enrollmentService->bulkEnroll($userIds, $courseId);

        if ($result['success']) {
            $this->session()->success($result['message']);
        } else {
            $this->session()->error($result['message']);
        }

        $this->redirect("/enrollments/course-roster/$courseId");
    }

    /**
     * Process bulk enrollment from CSV file
     */
    private function bulkEnrollFromCsv(int $courseId): void
    {
        // Check if file was uploaded
        if (!isset($_FILES['csv_file']) || $_FILES['csv_file']['error'] !== UPLOAD_ERR_OK) {
            $this->session()->error('Please upload a valid CSV file.');
            $this->redirect("/enrollments/bulk-enroll/$courseId");
            return;
        }

        $file = $_FILES['csv_file'];
        $createAccounts = (bool)$this->input('create_accounts', false);

        // Validate file type
        $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if ($fileExt !== 'csv') {
            $this->session()->error('Only CSV files are allowed.');
            $this->redirect("/enrollments/bulk-enroll/$courseId");
            return;
        }

        // Parse CSV file
        $csvData = [];
        if (($handle = fopen($file['tmp_name'], 'r')) !== false) {
            // Read header row
            $headers = fgetcsv($handle);
            if (!$headers) {
                $this->session()->error('CSV file is empty or invalid.');
                fclose($handle);
                $this->redirect("/enrollments/bulk-enroll/$courseId");
                return;
            }

            // Normalize headers (lowercase, trim)
            $headers = array_map(fn($h) => strtolower(trim($h)), $headers);

            // Validate required columns
            $requiredColumns = ['email', 'first_name', 'last_name'];
            $missingColumns = array_diff($requiredColumns, $headers);
            if (!empty($missingColumns)) {
                $this->session()->error('CSV missing required columns: ' . implode(', ', $missingColumns));
                fclose($handle);
                $this->redirect("/enrollments/bulk-enroll/$courseId");
                return;
            }

            // Read data rows
            while (($row = fgetcsv($handle)) !== false) {
                if (count($row) === count($headers)) {
                    $csvData[] = array_combine($headers, $row);
                }
            }
            fclose($handle);
        } else {
            $this->session()->error('Failed to read CSV file.');
            $this->redirect("/enrollments/bulk-enroll/$courseId");
            return;
        }

        if (empty($csvData)) {
            $this->session()->error('No valid data found in CSV file.');
            $this->redirect("/enrollments/bulk-enroll/$courseId");
            return;
        }

        // Process enrollments
        $db = $this->app()->getDatabase();
        $userRepo = new UserRepository($db);

        $enrolled = 0;
        $created = 0;
        $skipped = 0;
        $errors = [];

        foreach ($csvData as $index => $row) {
            $rowNum = $index + 2; // +2 because: +1 for header, +1 for 1-based indexing
            $email = trim($row['email'] ?? '');
            $firstName = trim($row['first_name'] ?? '');
            $lastName = trim($row['last_name'] ?? '');

            // Validate row data
            if (empty($email) || empty($firstName) || empty($lastName)) {
                $errors[] = "Row $rowNum: Missing required fields";
                continue;
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = "Row $rowNum: Invalid email address: $email";
                continue;
            }

            // Find or create user
            $user = $userRepo->findByEmail($email);

            if (!$user && $createAccounts) {
                // Create new user account
                try {
                    // Generate random password
                    $password = bin2hex(random_bytes(8));

                    $userId = $userRepo->create([
                        'email' => $email,
                        'first_name' => $firstName,
                        'last_name' => $lastName,
                        'password' => password_hash($password, PASSWORD_DEFAULT),
                        'status' => 'active'
                    ]);

                    // TODO: Send welcome email with password (when SMTP is configured)
                    // For now, just log that account was created
                    $created++;

                    // Enroll the new user
                    $result = $this->enrollmentService->enrollUser($userId, $courseId, true);
                    if ($result['success']) {
                        $enrolled++;
                    } else {
                        $errors[] = "Row $rowNum ($email): " . $result['message'];
                    }
                } catch (\Exception $e) {
                    $errors[] = "Row $rowNum ($email): Failed to create account - " . $e->getMessage();
                }
            } elseif ($user) {
                // Enroll existing user
                $result = $this->enrollmentService->enrollUser($user['id'], $courseId, true);
                if ($result['success']) {
                    $enrolled++;
                } else {
                    if (str_contains($result['message'], 'already enrolled')) {
                        $skipped++;
                    } else {
                        $errors[] = "Row $rowNum ($email): " . $result['message'];
                    }
                }
            } else {
                // User doesn't exist and create_accounts is false
                $errors[] = "Row $rowNum ($email): User not found. Check 'Create accounts' to auto-create users.";
            }
        }

        // Build success message
        $message = "CSV processed: Enrolled $enrolled users";
        if ($created > 0) {
            $message .= ", Created $created new accounts";
        }
        if ($skipped > 0) {
            $message .= ", Skipped $skipped (already enrolled)";
        }
        if (!empty($errors)) {
            $message .= ". " . count($errors) . " errors occurred.";
            // Store errors in session for display
            $this->session()->set('csv_errors', $errors);
        }

        $this->session()->success($message);
        $this->redirect("/enrollments/course-roster/$courseId");
    }

    /**
     * Download CSV template for bulk enrollment
     */
    public function csvTemplate(): void
    {
        $csv = "email,first_name,last_name\n";
        $csv .= "john.doe@example.com,John,Doe\n";
        $csv .= "jane.smith@example.com,Jane,Smith\n";

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="enrollment-template.csv"');
        echo $csv;
        exit;
    }

    /**
     * API: Get user's enrollments (JSON)
     */
    public function apiMyEnrollments(): void
    {
        $userId = $this->auth()->id();
        $enrollments = $this->enrollmentService->getUserEnrollments($userId);

        api_success($enrollments);
    }

    /**
     * API: Get course roster (JSON)
     */
    public function apiCourseRoster(int $courseId): void
    {
        // Check permission
        $course = $this->courseRepository->findById($courseId);
        
        if (!$course) {
            api_not_found('Course not found.');
            return;
        }

        $canView = $this->auth()->hasRole(['super_admin', 'admin', 'trainer']) ||
                   (int)$course['created_by'] === $this->auth()->id();

        if (!$canView) {
            api_forbidden('You do not have permission to view this roster.');
            return;
        }

        $enrollments = $this->enrollmentService->getCourseRoster($courseId);
        $statistics = $this->enrollmentService->getCourseStatistics($courseId);

        api_success([
            'enrollments' => $enrollments,
            'statistics' => $statistics
        ]);
    }

    /**
     * API: Enroll user (JSON)
     */
    public function apiEnroll(): void
    {
        $courseId = (int)$this->input('course_id');
        $userId = $this->auth()->id();

        $result = $this->enrollmentService->enrollUser($userId, $courseId);

        if ($result['success']) {
            api_success($result, $result['message']);
        } else {
            api_error($result['message']);
        }
    }

    /**
     * API: Check enrollment status
     */
    public function apiCheckEnrollment(int $courseId): void
    {
        $userId = $this->auth()->id();
        $enrollment = $this->enrollmentRepository->findByUserAndCourse($userId, $courseId);

        api_success([
            'enrolled' => $enrollment !== null,
            'enrollment' => $enrollment
        ]);
    }

    /**
     * API: Get detailed progress for an enrollment
     */
    public function apiGetProgress(int $enrollmentId): void
    {
        $enrollment = $this->enrollmentRepository->findById($enrollmentId);

        if (!$enrollment) {
            api_not_found('Enrollment not found.');
            return;
        }

        // Check permission - must be course owner, trainer, admin, or the enrolled user
        $course = $this->courseRepository->findById($enrollment['course_id']);
        $canView = $this->auth()->hasRole(['super_admin', 'admin', 'trainer']) ||
                   (int)$course['created_by'] === $this->auth()->id() ||
                   (int)$enrollment['user_id'] === $this->auth()->id();

        if (!$canView) {
            api_forbidden('You do not have permission to view this enrollment.');
            return;
        }

        // Get detailed progress information
        $db = $this->app()->getDatabase();
        $progressRepo = new ProgressRepository($db);

        $progress = $progressRepo->findByCourseAndUser(
            $enrollment['course_id'],
            $enrollment['user_id']
        );

        // Get course modules and lessons for completion statistics
        $stmt = $db->prepare("
            SELECT
                m.id as module_id,
                m.title as module_title,
                COUNT(l.id) as total_lessons,
                SUM(CASE WHEN p.completed = 1 THEN 1 ELSE 0 END) as completed_lessons
            FROM modules m
            LEFT JOIN lessons l ON l.module_id = m.id
            LEFT JOIN progress p ON p.lesson_id = l.id AND p.user_id = ?
            WHERE m.course_id = ?
            GROUP BY m.id, m.title
            ORDER BY m.order_index
        ");
        $stmt->execute([$enrollment['user_id'], $enrollment['course_id']]);
        $moduleProgress = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        // Get assessment scores
        $stmt = $db->prepare("
            SELECT
                a.id,
                a.title,
                s.score,
                s.max_score,
                s.percentage,
                s.status,
                s.submitted_at
            FROM assessments a
            LEFT JOIN assessment_submissions s ON s.assessment_id = a.id AND s.user_id = ?
            WHERE a.course_id = ?
            ORDER BY a.order_index
        ");
        $stmt->execute([$enrollment['user_id'], $enrollment['course_id']]);
        $assessments = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        // Calculate time spent
        $stmt = $db->prepare("
            SELECT SUM(time_spent) as total_time
            FROM progress
            WHERE user_id = ? AND course_id = ?
        ");
        $stmt->execute([$enrollment['user_id'], $enrollment['course_id']]);
        $timeData = $stmt->fetch(\PDO::FETCH_ASSOC);
        $totalTimeMinutes = (int)($timeData['total_time'] ?? 0);

        // Get last activity
        $stmt = $db->prepare("
            SELECT MAX(last_accessed) as last_activity
            FROM progress
            WHERE user_id = ? AND course_id = ?
        ");
        $stmt->execute([$enrollment['user_id'], $enrollment['course_id']]);
        $activityData = $stmt->fetch(\PDO::FETCH_ASSOC);

        api_success([
            'enrollment' => $enrollment,
            'module_progress' => $moduleProgress,
            'assessments' => $assessments,
            'total_time_minutes' => $totalTimeMinutes,
            'total_time_hours' => round($totalTimeMinutes / 60, 1),
            'last_activity' => $activityData['last_activity'],
            'progress_percentage' => (float)($enrollment['progress_percentage'] ?? 0)
        ]);
    }

    /**
     * API: Delete enrollment (unenroll user)
     */
    public function apiDeleteEnrollment(int $enrollmentId): void
    {
        $enrollment = $this->enrollmentRepository->findById($enrollmentId);

        if (!$enrollment) {
            api_not_found('Enrollment not found.');
            return;
        }

        // Check permission - must be course owner, trainer, or admin
        $course = $this->courseRepository->findById($enrollment['course_id']);
        $canDelete = $this->auth()->hasRole(['super_admin', 'admin', 'trainer']) ||
                     (int)$course['created_by'] === $this->auth()->id();

        if (!$canDelete) {
            api_forbidden('You do not have permission to remove this enrollment.');
            return;
        }

        // Soft delete enrollment
        $result = $this->enrollmentRepository->delete($enrollmentId);

        if ($result) {
            api_success([
                'enrollment_id' => $enrollmentId
            ], 'Enrollment removed successfully.');
        } else {
            api_error('Failed to remove enrollment.');
        }
    }
}
