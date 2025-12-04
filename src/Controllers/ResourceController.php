<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Services\ResourceService;
use App\Repositories\CourseRepository;
use App\Repositories\ModuleRepository;
use App\Repositories\LessonRepository;
use App\Models\Course;
use App\Core\Validator;

/**
 * Resource Controller
 *
 * Handles resource file uploads, downloads, and management.
 */
class ResourceController extends Controller
{
    private ResourceService $resourceService;

    public function __construct()
    {
        parent::__construct();
        $this->resourceService = $this->container->get(ResourceService::class);
    }

    /**
     * Download a resource file
     * Route: GET /resources/{id}/download
     */
    public function download(int $id): void
    {
        // 1. Attempt download
        $result = $this->resourceService->downloadResource($id, $this->auth()->id());

        if (!$result['success']) {
            $this->session()->error($result['message']);
            $this->back();
            return;
        }

        // 2. Serve file
        $filePath = $result['file_path'];
        if (!file_exists($filePath)) {
            $this->session()->error('File not found.');
            $this->back();
            return;
        }

        // 3. Set headers and output file
        header('Content-Type: ' . $result['mime_type']);
        header('Content-Length: ' . $result['file_size']);
        header('Content-Disposition: attachment; filename="' . $result['original_name'] . '"');
        header('Cache-Control: no-cache, must-revalidate');
        header('Expires: 0');

        // Output file in chunks for large files
        $handle = fopen($filePath, 'rb');
        while (!feof($handle)) {
            echo fread($handle, 8192);
            flush();
        }
        fclose($handle);
        exit;
    }

    /**
     * Upload a new resource
     * Route: POST /resources
     */
    public function store(): void
    {
        // 1. Validate input
        $validator = new Validator($_POST, [
            'course_id' => 'required|numeric',
            'title' => 'required|min:3|max:255'
        ]);

        if ($validator->fails()) {
            $this->jsonError('Validation failed.', $validator->errors(), 400);
            return;
        }

        // 2. Check if file was uploaded
        if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
            $this->jsonError('No file uploaded or upload error.', null, 400);
            return;
        }

        // 3. Upload resource
        $courseId = (int) $_POST['course_id'];
        $lessonId = !empty($_POST['lesson_id']) ? (int) $_POST['lesson_id'] : null;
        $title = $_POST['title'];

        $result = $this->resourceService->uploadResource($_FILES['file'], $courseId, $lessonId, $title);

        if ($result['success']) {
            $this->jsonSuccess($result['resource'], 'Resource uploaded successfully.');
        } else {
            $this->jsonError($result['message'], null, 400);
        }
    }

    /**
     * Delete a resource
     * Route: POST /resources/{id}/delete
     */
    public function destroy(int $id): void
    {
        $result = $this->resourceService->deleteResource($id, $this->auth()->id());

        if ($result['success']) {
            $this->jsonSuccess(null, 'Resource deleted successfully.');
        } else {
            $this->jsonError($result['message'], null, 403);
        }
    }

    /**
     * Course resources page
     * Route: GET /courses/{id}/resources
     */
    public function coursePage(int $id): void
    {
        $db = $this->app()->getDatabase();
        $courseRepo = new CourseRepository($db);
        $course = $courseRepo->findById($id);

        if (!$course) {
            $this->session()->error('Course not found');
            $this->redirect('/courses');
            return;
        }

        $userId = $this->auth()->id();
        $canManage = $this->auth()->hasRole(['admin', 'super_admin']) ||
                     (int)$course['created_by'] === $userId;

        $resources = $this->resourceService->getAllCourseResources($id);

        // Get all lessons for upload form dropdown
        $moduleRepo = new ModuleRepository($db);
        $lessonRepo = new LessonRepository($db);

        $modules = $moduleRepo->findByCourseId($id);
        $lessons = [];
        foreach ($modules as $module) {
            $moduleLessons = $lessonRepo->findByModuleId($module['id']);
            foreach ($moduleLessons as $lesson) {
                $lesson['module_title'] = $module['title'];
                $lessons[] = $lesson;
            }
        }

        $this->view('resources/course-resources', [
            'title' => 'Resources - ' . $course['title'],
            'course' => new Course($course),
            'resources' => $resources,
            'lessons' => $lessons,
            'canManage' => $canManage
        ]);
    }

    /**
     * Get course resources (AJAX endpoint)
     * Route: GET /api/courses/{courseId}/resources
     */
    public function courseResources(int $courseId): void
    {
        $resources = $this->resourceService->getAllCourseResources($courseId);
        $this->jsonSuccess($resources);
    }

    /**
     * JSON success response helper
     */
    private function jsonSuccess($data = null, string $message = null): void
    {
        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'message' => $message,
            'data' => $data
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    /**
     * JSON error response helper
     */
    private function jsonError(string $message, $errors = null, int $code = 400): void
    {
        http_response_code($code);
        header('Content-Type: application/json');
        echo json_encode([
            'success' => false,
            'message' => $message,
            'errors' => $errors
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }
}
