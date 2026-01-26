<?php

namespace App\Controllers;

use App\Repositories\CourseRepository;
use App\Services\CourseService;
use App\Services\FileService;
use App\Core\Auth;
use App\Models\Course;

/**
 * Course Controller
 *
 * Handles HTTP requests for course management.
 */
class CourseController extends Controller
{
    private CourseRepository $courseRepository;
    private CourseService $courseService;
    private FileService $fileService;
    private Auth $auth;

    public function __construct()
    {
        parent::__construct();

        // Manual DI
        $this->courseRepository = new CourseRepository($this->db());
        $this->auth = new Auth($this->session(), $this->db());
        $this->courseService = new CourseService($this->courseRepository, $this->auth);
        $this->fileService = new FileService();
    }

    /**
     * List all courses
     */
    public function index(): void
    {
        $page = (int) $this->input('page', 1);
        $limit = 12; // Grid layout
        $offset = ($page - 1) * $limit;

        $filters = [
            'status' => $this->input('status'),
            'category_id' => $this->input('category'),
            'search' => $this->input('q')
        ];

        $userId = $this->auth->id();

        $coursesData = $this->courseRepository->findAll($filters, $limit, $offset, $userId);
        $totalCourses = $this->courseRepository->count($filters);
        $categories = $this->courseRepository->getCategories();

        // Convert arrays to Course objects
        $courses = array_map(fn($c) => new Course($c), $coursesData);

        $this->view('courses/index', [
            'title' => 'Courses',
            'courses' => $courses,
            'categories' => $categories,
            'filters' => $filters,
            'pagination' => [
                'current_page' => $page,
                'total_pages' => ceil($totalCourses / $limit),
                'total_items' => $totalCourses
            ]
        ]);
    }

    /**
     * Show create course form
     */
    public function create(): void
    {
        // Check if user has permission to create courses
        if (!$this->auth->hasRole(['super_admin', 'admin', 'program_manager', 'trainer'])) {
            $this->session()->error('You do not have permission to create courses.');
            $this->redirect('/courses');
            return;
        }

        $categories = $this->courseRepository->getCategories();

        $this->view('courses/create', [
            'title' => 'Create New Course',
            'categories' => $categories
        ]);
    }

    /**
     * Store new course
     */
    public function store(): void
    {
        $data = $this->all();

        // Handle thumbnail upload
        if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] === UPLOAD_ERR_OK) {
            $uploadResult = $this->fileService->upload($_FILES['thumbnail'], 'courses/thumbnails');

            if ($uploadResult['success']) {
                $data['thumbnail'] = $uploadResult['path'];
            } else {
                $this->session()->error('Thumbnail upload failed: ' . $uploadResult['message']);
                $this->session()->flashInput($this->all());
                $this->back();
                return;
            }
        }

        $result = $this->courseService->createCourse($data);

        if ($result['success']) {
            $this->session()->success($result['message']);
            $this->redirect('/courses/' . $result['course_id'] . '/edit'); // Redirect to builder/edit
        } else {
            if (isset($result['errors'])) {
                $this->session()->flash('errors', $result['errors']);
            } else {
                $this->session()->error($result['message']);
            }
            $this->session()->flashInput($this->all());
            $this->back();
        }
    }

    /**
     * Show single course details
     */
    public function show(int $id): void
    {
        $courseData = $this->courseRepository->findById($id);

        if (!$courseData) {
            $this->response->notFound('Course not found');
            return;
        }

        $course = new Course($courseData);

        // Load modules and lessons for course overview
        $moduleRepo = new \App\Repositories\ModuleRepository($this->db());
        $lessonRepo = new \App\Repositories\LessonRepository($this->db());

        $modulesData = $moduleRepo->findByCourseId($id);
        $modules = [];

        foreach ($modulesData as $m) {
            $module = new \App\Models\Module($m);
            $lessonsData = $lessonRepo->findByModuleId($module->id);
            $module->lessons = array_map(fn($l) => new \App\Models\Lesson($l), $lessonsData);
            $modules[] = $module;
        }

        // Check if user is enrolled (if authenticated)
        $isEnrolled = false;
        $canEnroll = true;

        if ($this->auth->check()) {
            $userId = $this->auth->user()['id'];
            $enrollmentRepo = new \App\Repositories\EnrollmentRepository($this->db());
            $enrollment = $enrollmentRepo->findByUserAndCourse($userId, $id);
            $isEnrolled = ($enrollment !== null);
        }

        $this->view('courses/show', [
            'title' => $course->title,
            'course' => $course,
            'modules' => $modules,
            'isEnrolled' => $isEnrolled,
            'canEnroll' => $canEnroll
        ]);
    }

    /**
     * Show edit course form
     */
    public function edit(int $id): void
    {
        $courseData = $this->courseRepository->findById($id);

        if (!$courseData) {
            $this->response->notFound('Course not found');
            return;
        }

        $course = new Course($courseData);
        $categories = $this->courseRepository->getCategories();

        $this->view('courses/edit', [
            'title' => 'Edit Course: ' . $course->title,
            'course' => $course,
            'categories' => $categories
        ]);
    }

    /**
     * Update course
     */
    public function update(int $id): void
    {
        $data = $this->all();

        // Handle thumbnail upload
        if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] === UPLOAD_ERR_OK) {
            $uploadResult = $this->fileService->upload($_FILES['thumbnail'], 'courses/thumbnails');

            if ($uploadResult['success']) {
                // Delete old thumbnail if exists
                $course = $this->courseRepository->findById($id);
                if ($course && !empty($course['thumbnail'])) {
                    $this->fileService->delete($course['thumbnail']);
                }

                $data['thumbnail'] = $uploadResult['path'];
            } else {
                $this->session()->error('Thumbnail upload failed: ' . $uploadResult['message']);
                $this->back();
                return;
            }
        }

        $result = $this->courseService->updateCourse($id, $data);

        if ($result['success']) {
            $this->session()->success($result['message']);
            $this->redirect('/courses/' . $id);
        } else {
            if (isset($result['errors'])) {
                $this->session()->flash('errors', $result['errors']);
            } else {
                $this->session()->error($result['message']);
            }
            $this->back();
        }
    }

    /**
     * Delete course
     */
    /**
     * Delete course
     */
    public function destroy(int $id): void
    {
        $result = $this->courseService->deleteCourse($id);

        if ($result['success']) {
            $this->session()->success($result['message']);
            $this->redirect('/courses');
        } else {
            $this->session()->error($result['message']);
            $this->back();
        }
    }

    /**
     * Publish course
     */
    public function publish(int $id): void
    {
        // Check authorization
        if (!$this->auth->hasRole(['super_admin', 'admin', 'program_manager', 'trainer'])) {
            $this->session()->error('You do not have permission to publish courses.');
            $this->redirect('/courses/' . $id);
            return;
        }

        $result = $this->courseService->publishCourse($id);

        if ($result['success']) {
            $this->session()->success($result['message']);
        } else {
            $this->session()->error($result['message']);
        }

        $this->redirect('/courses/' . $id);
    }

    /**
     * Show course builder
     */
    public function builder(int $id): void
    {
        $courseData = $this->courseRepository->findById($id);
        
        if (!$courseData) {
            $this->response->notFound('Course not found');
            return;
        }

        $course = new Course($courseData);
        
        // Load modules and lessons
        $moduleRepo = new \App\Repositories\ModuleRepository($this->db());
        $lessonRepo = new \App\Repositories\LessonRepository($this->db());
        
        $modulesData = $moduleRepo->findByCourseId($id);
        $modules = [];
        
        foreach ($modulesData as $m) {
            $module = new \App\Models\Module($m);
            $lessonsData = $lessonRepo->findByModuleId($module->id);
            $module->lessons = array_map(fn($l) => new \App\Models\Lesson($l), $lessonsData);
            $modules[] = $module;
        }

        $this->view('courses/builder', [
            'title' => 'Course Builder: ' . $course->title,
            'course' => $course,
            'modules' => $modules
        ]);
    }
}
