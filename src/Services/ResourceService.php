<?php

namespace App\Services;

use App\Repositories\ResourceRepository;
use App\Repositories\CourseRepository;
use App\Repositories\EnrollmentRepository;
use App\Repositories\CourseTrainerRepository;
use App\Services\FileService;
use App\Core\Auth;
use App\Core\Database;

/**
 * Resource Service
 *
 * Handles business logic for resource management.
 */
class ResourceService
{
    private ResourceRepository $resourceRepository;
    private CourseRepository $courseRepository;
    private EnrollmentRepository $enrollmentRepository;
    private CourseTrainerRepository $courseTrainerRepository;
    private FileService $fileService;
    private Auth $auth;

    public function __construct(
        ResourceRepository $resourceRepository,
        CourseRepository $courseRepository,
        EnrollmentRepository $enrollmentRepository,
        FileService $fileService,
        Auth $auth
    ) {
        $this->resourceRepository = $resourceRepository;
        $this->courseRepository = $courseRepository;
        $this->enrollmentRepository = $enrollmentRepository;
        $this->fileService = $fileService;
        $this->auth = $auth;

        // Initialize CourseTrainerRepository
        $db = Database::getInstance();
        $this->courseTrainerRepository = new CourseTrainerRepository($db);
    }

    /**
     * Upload a resource file
     *
     * @param array $file File array from $_FILES
     * @param int $courseId Course ID
     * @param int|null $lessonId Optional lesson ID
     * @param string $title Resource title
     * @return array Result array with success status
     */
    public function uploadResource(array $file, int $courseId, ?int $lessonId = null, string $title): array
    {
        // 1. Validate course exists
        $course = $this->courseRepository->findById($courseId);
        if (!$course) {
            return ['success' => false, 'message' => 'Course not found.'];
        }

        // 2. Check permissions - user must be course creator or admin
        if (!$this->canManageCourseResources($this->auth->id(), $courseId)) {
            return ['success' => false, 'message' => 'You do not have permission to add resources to this course.'];
        }

        // 3. Validate and upload file
        try {
            $uploadResult = $this->fileService->upload($file, 'resources');

            if (!$uploadResult['success']) {
                return ['success' => false, 'message' => $uploadResult['message'] ?? 'File upload failed.'];
            }

            // 4. Create resource record
            $resourceData = [
                'course_id' => $courseId,
                'lesson_id' => $lessonId,
                'title' => $title,
                'file_name' => $uploadResult['filename'],
                'file_path' => $uploadResult['path'],
                'file_type' => $uploadResult['type'],
                'file_size' => $uploadResult['size'],
                'created_at' => date('Y-m-d H:i:s')
            ];

            $resourceId = $this->resourceRepository->create($resourceData);

            return [
                'success' => true,
                'message' => 'Resource uploaded successfully.',
                'resource_id' => $resourceId,
                'resource' => array_merge($resourceData, ['id' => $resourceId])
            ];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Failed to upload resource: ' . $e->getMessage()];
        }
    }

    /**
     * Delete a resource
     *
     * @param int $id Resource ID
     * @param int $userId User ID attempting deletion
     * @return array Result array
     */
    public function deleteResource(int $id, int $userId): array
    {
        // 1. Get resource
        $resource = $this->resourceRepository->findById($id);
        if (!$resource) {
            return ['success' => false, 'message' => 'Resource not found.'];
        }

        // 2. Check permissions
        if (!$this->canManageCourseResources($userId, $resource['course_id'])) {
            return ['success' => false, 'message' => 'You do not have permission to delete this resource.'];
        }

        // 3. Delete file from storage
        try {
            $filePath = storage_path('uploads/resources/' . $resource['file_name']);
            if (file_exists($filePath)) {
                unlink($filePath);
            }

            // 4. Soft delete database record
            $this->resourceRepository->delete($id);

            return ['success' => true, 'message' => 'Resource deleted successfully.'];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Failed to delete resource: ' . $e->getMessage()];
        }
    }

    /**
     * Check if user can access a resource (for download)
     *
     * @param int $userId User ID
     * @param int $resourceId Resource ID
     * @return array Result with can_access boolean and reason
     */
    public function canUserAccessResource(int $userId, int $resourceId): array
    {
        // 1. Get resource
        $resource = $this->resourceRepository->findById($resourceId);
        if (!$resource) {
            return ['can_access' => false, 'reason' => 'Resource not found.'];
        }

        // 2. Admins can access everything
        if ($this->auth->hasRole(['super_admin', 'admin'])) {
            return ['can_access' => true];
        }

        // 3. Course creators/instructors can access their course resources
        if ($this->canManageCourseResources($userId, $resource['course_id'])) {
            return ['can_access' => true];
        }

        // 4. Check if user is enrolled in the course
        $course = $this->courseRepository->findById($resource['course_id']);

        // Public courses allow resource access without enrollment
        if ($course && $course['visibility'] === 'public' && $course['status'] === 'published') {
            return ['can_access' => true];
        }

        // For non-public courses, check enrollment status
        $enrollment = $this->enrollmentRepository->findByUserAndCourse($userId, $resource['course_id']);
        if ($enrollment && $enrollment['status'] === 'active') {
            return ['can_access' => true];
        }

        return ['can_access' => false, 'reason' => 'You must be enrolled in this course to access resources.'];
    }

    /**
     * Download a resource
     *
     * @param int $resourceId Resource ID
     * @param int $userId User ID
     * @return array Result array with file information
     */
    public function downloadResource(int $resourceId, int $userId): array
    {
        // 1. Check access
        $accessCheck = $this->canUserAccessResource($userId, $resourceId);
        if (!$accessCheck['can_access']) {
            return ['success' => false, 'message' => $accessCheck['reason']];
        }

        // 2. Get resource
        $resource = $this->resourceRepository->findById($resourceId);

        // 3. Increment download count
        $this->resourceRepository->incrementDownloadCount($resourceId);

        // 4. Log download
        $this->resourceRepository->logDownload($resourceId, $userId);

        // 5. Return file information
        return [
            'success' => true,
            'file_path' => storage_path('uploads/resources/' . $resource['file_name']),
            'file_name' => $resource['file_name'],
            'original_name' => $resource['title'],
            'mime_type' => $resource['file_type'],
            'file_size' => $resource['file_size']
        ];
    }

    /**
     * Get resources for a course
     */
    public function getCourseResources(int $courseId): array
    {
        return $this->resourceRepository->findByCourse($courseId);
    }

    /**
     * Get resources for a lesson
     */
    public function getLessonResources(int $lessonId): array
    {
        return $this->resourceRepository->findByLesson($lessonId);
    }

    /**
     * Get all resources for a course (including lesson-level)
     */
    public function getAllCourseResources(int $courseId): array
    {
        return $this->resourceRepository->findAllForCourse($courseId);
    }

    /**
     * Check if user can manage course resources
     *
     * @param int $userId User ID
     * @param int $courseId Course ID
     * @return bool
     */
    private function canManageCourseResources(int $userId, int $courseId): bool
    {
        // Admin roles can manage all resources
        if ($this->auth->hasRole(['super_admin', 'admin'])) {
            return true;
        }

        // Check if user is course creator
        $course = $this->courseRepository->findById($courseId);
        if ($course && (int)$course['created_by'] === $userId) {
            return true;
        }

        // Check if user has trainer role and is assigned to this course
        if ($this->auth->hasRole(['trainer'])) {
            return $this->courseTrainerRepository->isTrainerAssignedToCourse($userId, $courseId);
        }

        return false;
    }
}
