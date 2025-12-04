<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Services\EnrollmentService;
use App\Services\ProgressService;
use App\Repositories\EnrollmentRepository;
use App\Repositories\ProgressRepository;
use App\Repositories\CourseRepository;
use App\Repositories\ModuleRepository;
use App\Repositories\LessonRepository;
use App\Repositories\ContentBlockRepository;
use App\Repositories\ResourceRepository;
use App\Repositories\UserRepository;

/**
 * Learn Controller
 *
 * Handles the course learning interface and lesson viewing
 */
class LearnController extends Controller
{
    private EnrollmentService $enrollmentService;
    private ProgressService $progressService;
    private EnrollmentRepository $enrollmentRepository;
    private CourseRepository $courseRepository;
    private ModuleRepository $moduleRepository;
    private LessonRepository $lessonRepository;
    private ContentBlockRepository $contentBlockRepository;
    private ResourceRepository $resourceRepository;

    public function __construct()
    {
        parent::__construct();

        $db = $this->app()->getDatabase();
        $auth = $this->auth();

        $this->enrollmentRepository = new EnrollmentRepository($db);
        $this->courseRepository = new CourseRepository($db);
        $this->moduleRepository = new ModuleRepository($db);
        $this->lessonRepository = new LessonRepository($db);
        $this->contentBlockRepository = new ContentBlockRepository($db);
        $this->resourceRepository = new ResourceRepository($db);
        $progressRepository = new ProgressRepository($db);
        $userRepository = new UserRepository($db);

        $this->enrollmentService = new EnrollmentService(
            $this->enrollmentRepository,
            $this->courseRepository,
            $userRepository,
            $progressRepository,
            $db,
            $auth
        );

        $this->progressService = new ProgressService(
            $progressRepository,
            $this->enrollmentRepository,
            $auth
        );
    }

    /**
     * Course learning interface
     */
    public function course(int $courseId): void
    {
        $userId = $this->auth()->id();

        // Check if user is enrolled
        $enrollment = $this->enrollmentRepository->findByUserAndCourse($userId, $courseId);
        
        if (!$enrollment) {
            $this->session()->error('You must be enrolled in this course to access it.');
            $this->redirect("/courses/$courseId");
            return;
        }

        // Check if enrollment allows access
        if (!in_array($enrollment['status'], ['active', 'completed'])) {
            $this->session()->error('Your enrollment is not active.');
            $this->redirect('/enrollments/my-courses');
            return;
        }

        // Get course details
        $course = $this->courseRepository->findById($courseId);
        
        if (!$course) {
            $this->session()->error('Course not found.');
            $this->redirect('/enrollments/my-courses');
            return;
        }

        // Get course structure (modules and lessons)
        $modules = $this->moduleRepository->findByCourseId($courseId);
        
        // Add lessons to each module
        foreach ($modules as &$module) {
            $module['lessons'] = $this->lessonRepository->findByModuleId($module['id']);
        }

        // Get progress data
        $progressData = $this->progressService->getEnrollmentProgress($enrollment['id']);

        // Get next lesson
        $nextLesson = $this->progressService->getNextLesson($enrollment['id']);

        // If there's a next lesson, redirect to it; otherwise show course overview
        if ($nextLesson) {
            $this->redirect("/learn/lesson/{$nextLesson['id']}");
        } else {
            // All lessons complete, show completion page
            $this->view('learn/complete', [
                'course' => $course,
                'enrollment' => $enrollment,
                'modules' => $modules,
                'progress' => $progressData,
                'page_title' => 'Course Complete - ' . $course['title']
            ]);
        }
    }

    /**
     * View a specific lesson
     */
    public function lesson(int $lessonId): void
    {
        $userId = $this->auth()->id();

        // Get lesson details
        $lesson = $this->lessonRepository->findById($lessonId);
        
        if (!$lesson) {
            $this->session()->error('Lesson not found.');
            $this->redirect('/enrollments/my-courses');
            return;
        }

        // Get module and course
        $module = $this->moduleRepository->findById($lesson['module_id']);
        $course = $this->courseRepository->findById($module['course_id']);

        // Check enrollment
        $enrollment = $this->enrollmentRepository->findByUserAndCourse($userId, $course['id']);
        
        if (!$enrollment || !in_array($enrollment['status'], ['active', 'completed'])) {
            $this->session()->error('You do not have access to this lesson.');
            $this->redirect('/enrollments/my-courses');
            return;
        }

        // Track lesson access
        $this->progressService->trackLessonAccess($enrollment['id'], $lessonId);

        // Get lesson content blocks
        $contentBlocks = $this->contentBlockRepository->findByLessonId($lessonId);

        // Get course structure for sidebar
        $modules = $this->moduleRepository->findByCourseId($course['id']);
        foreach ($modules as &$mod) {
            $mod['lessons'] = $this->lessonRepository->findByModuleId($mod['id']);
        }

        // Get lesson progress
        $lessonProgress = $this->progressService->getLessonProgress($enrollment['id'], $lessonId);

        // Get progress statistics
        $progressData = $this->progressService->getEnrollmentProgress($enrollment['id']);

        // Get lesson resources
        $lessonResources = $this->resourceRepository->findByLesson($lessonId);
        $courseResources = $this->resourceRepository->findByCourse($course['id']);

        // Get navigation (previous and next lessons)
        $navigation = $this->getLessonNavigation($course['id'], $lesson);

        $this->view('learn/lesson', [
            'course' => $course,
            'module' => $module,
            'lesson' => $lesson,
            'enrollment' => $enrollment,
            'contentBlocks' => $contentBlocks,
            'modules' => $modules,
            'lessonProgress' => $lessonProgress,
            'progressData' => $progressData,
            'lessonResources' => $lessonResources,
            'courseResources' => $courseResources,
            'navigation' => $navigation,
            'page_title' => $lesson['title'] . ' - ' . $course['title']
        ]);
    }

    /**
     * Get previous and next lessons for navigation
     */
    private function getLessonNavigation(int $courseId, array $currentLesson): array
    {
        // Get all lessons in order
        $sql = "SELECT l.*, m.order_index as module_order
                FROM lessons l
                INNER JOIN modules m ON l.module_id = m.id
                WHERE m.course_id = ?
                ORDER BY m.order_index ASC, l.order_index ASC";
        
        $db = $this->app()->getDatabase();
        $allLessons = $db->fetchAll($sql, [$courseId]);

        $currentIndex = null;
        foreach ($allLessons as $index => $lesson) {
            if ($lesson['id'] === $currentLesson['id']) {
                $currentIndex = $index;
                break;
            }
        }

        return [
            'previous' => $currentIndex > 0 ? $allLessons[$currentIndex - 1] : null,
            'next' => $currentIndex < count($allLessons) - 1 ? $allLessons[$currentIndex + 1] : null,
            'current_position' => $currentIndex + 1,
            'total_lessons' => count($allLessons)
        ];
    }

    /**
     * Course overview/dashboard
     */
    public function overview(int $courseId): void
    {
        $userId = $this->auth()->id();

        // Check enrollment
        $enrollment = $this->enrollmentRepository->findByUserAndCourse($userId, $courseId);
        
        if (!$enrollment) {
            $this->session()->error('You must be enrolled in this course.');
            $this->redirect("/courses/$courseId");
            return;
        }

        // Get course details
        $course = $this->courseRepository->findById($courseId);

        // Get course structure
        $modules = $this->moduleRepository->findByCourseId($courseId);
        foreach ($modules as &$module) {
            $module['lessons'] = $this->lessonRepository->findByModuleId($module['id']);
        }

        // Get progress
        $progressData = $this->progressService->getEnrollmentProgress($enrollment['id']);
        $completionReport = $this->progressService->getCompletionReport($enrollment['id']);

        // Get resources
        $courseResources = $this->resourceRepository->findByCourse($courseId);

        $this->view('learn/overview', [
            'course' => $course,
            'enrollment' => $enrollment,
            'modules' => $modules,
            'progressData' => $progressData,
            'completionReport' => $completionReport,
            'courseResources' => $courseResources,
            'page_title' => $course['title']
        ]);
    }
}
