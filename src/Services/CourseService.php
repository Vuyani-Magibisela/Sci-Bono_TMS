<?php

namespace App\Services;

use App\Repositories\CourseRepository;
use App\Core\Auth;
use App\Core\Validator;

/**
 * Course Service
 *
 * Handles business logic for course management.
 */
class CourseService
{
    private CourseRepository $courseRepository;
    private Auth $auth;

    public function __construct(CourseRepository $courseRepository, Auth $auth)
    {
        $this->courseRepository = $courseRepository;
        $this->auth = $auth;
    }

    /**
     * Create a new course
     */
    public function createCourse(array $data): array
    {
        // 1. Validate input
        $validator = new Validator($data, [
            'title' => 'required|min:3|max:255',
            'code' => 'required|min:2|max:50',
            'category_id' => 'required|numeric',
            'visibility' => 'required'
        ]);

        if ($validator->fails()) {
            return ['success' => false, 'errors' => $validator->errors()];
        }

        // 2. Prepare data
        $slug = str_slug($data['title']);
        
        // Ensure slug is unique (simple implementation for now)
        // In a real app, we'd check DB and append number if needed
        
        $courseData = [
            'title' => $data['title'],
            'slug' => $slug,
            'code' => strtoupper($data['code']),
            'description' => $data['description'] ?? null,
            'category_id' => $data['category_id'],
            'visibility' => $data['visibility'],
            'status' => 'draft', // Always start as draft
            'created_by' => $this->auth->id(),
            'created_at' => date('Y-m-d H:i:s'),
            'thumbnail' => $data['thumbnail'] ?? null
        ];

        // 3. Create course
        try {
            $courseId = $this->courseRepository->create($courseData);
            return ['success' => true, 'message' => 'Course created successfully.', 'course_id' => $courseId];
        } catch (\Exception $e) {
            // Handle duplicate entry (e.g., code or slug)
            if (strpos($e->getMessage(), 'Duplicate entry') !== false) {
                return ['success' => false, 'message' => 'Course code or title already exists.'];
            }
            return ['success' => false, 'message' => 'Failed to create course: ' . $e->getMessage()];
        }
    }

    /**
     * Update a course
     */
    public function updateCourse(int $id, array $data): array
    {
        // 1. Check ownership or permission (simplified)
        $course = $this->courseRepository->findById($id);
        if (!$course) {
            return ['success' => false, 'message' => 'Course not found.'];
        }

        // 2. Validate input (only validate fields that are being updated)
        $rules = [];
        if (isset($data['title'])) {
            $rules['title'] = 'min:3|max:255';
        }
        if (isset($data['code'])) {
            $rules['code'] = 'min:2|max:50';
        }
        if (isset($data['category_id'])) {
            $rules['category_id'] = 'numeric';
        }

        if (!empty($rules)) {
            $validator = new Validator($data, $rules);
            if ($validator->fails()) {
                return ['success' => false, 'errors' => $validator->errors(), 'message' => 'Validation failed'];
            }
        }

        // 3. Prepare data (only include fields that were provided)
        $updateData = [];
        if (isset($data['title'])) {
            $updateData['title'] = $data['title'];
        }
        if (isset($data['code'])) {
            $updateData['code'] = strtoupper($data['code']);
        }
        if (isset($data['description'])) {
            $updateData['description'] = $data['description'];
        }
        if (isset($data['category_id'])) {
            $updateData['category_id'] = $data['category_id'];
        }
        if (isset($data['visibility'])) {
            $updateData['visibility'] = $data['visibility'];
        }
        if (isset($data['status'])) {
            $updateData['status'] = $data['status'];
        }
        if (isset($data['thumbnail'])) {
            $updateData['thumbnail'] = $data['thumbnail'];
        }

        // Only update slug if title changed significantly (optional, skipping for stability)

        // 4. Update course
        try {
            $this->courseRepository->update($id, $updateData);
            return ['success' => true, 'message' => 'Course updated successfully.'];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Failed to update course: ' . $e->getMessage()];
        }
    }

    /**
     * Delete a course
     */
    public function deleteCourse(int $id): array
    {
        $course = $this->courseRepository->findById($id);
        if (!$course) {
            return ['success' => false, 'message' => 'Course not found.'];
        }

        if ($this->courseRepository->delete($id)) {
            return ['success' => true, 'message' => 'Course deleted successfully.'];
        }

        return ['success' => false, 'message' => 'Failed to delete course.'];
    }

    /**
     * Get course by ID
     */
    public function getCourse(int $id): ?array
    {
        return $this->courseRepository->findById($id);
    }

    /**
     * Publish a course
     */
    public function publishCourse(int $id): array
    {
        // 1. Get course
        $course = $this->courseRepository->findById($id);
        if (!$course) {
            return ['success' => false, 'message' => 'Course not found.'];
        }

        // 2. Check if already published
        if ($course['status'] === 'published') {
            return ['success' => false, 'message' => 'Course is already published.'];
        }

        // 3. Validate completeness (should have at least one module and one lesson)
        if ($course['modules_count'] == 0) {
            return ['success' => false, 'message' => 'Cannot publish course without modules.'];
        }

        if ($course['lessons_count'] == 0) {
            return ['success' => false, 'message' => 'Cannot publish course without lessons.'];
        }

        // 4. Update status to published
        try {
            $this->courseRepository->update($id, [
                'status' => 'published'
            ]);
            return ['success' => true, 'message' => 'Course published successfully.'];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Failed to publish course: ' . $e->getMessage()];
        }
    }

    /**
     * Duplicate a course with all modules, lessons, and content blocks
     */
    public function duplicateCourse(int $id): array
    {
        // 1. Get original course
        $originalCourse = $this->courseRepository->findById($id);
        if (!$originalCourse) {
            return ['success' => false, 'message' => 'Course not found.'];
        }

        try {
            // 2. Create duplicate course
            $duplicateData = [
                'title' => $originalCourse['title'] . ' (Copy)',
                'slug' => $originalCourse['slug'] . '-copy-' . time(),
                'code' => $originalCourse['code'] . '-COPY',
                'description' => $originalCourse['description'],
                'category_id' => $originalCourse['category_id'],
                'visibility' => $originalCourse['visibility'],
                'status' => 'draft', // Always start as draft
                'thumbnail' => $originalCourse['thumbnail'] ?? null,
                'created_by' => $this->auth->id(),
                'created_at' => date('Y-m-d H:i:s')
            ];

            $newCourseId = $this->courseRepository->create($duplicateData);

            // 3. Get modules with their repositories
            $db = $this->courseRepository->db ?? null;
            if (!$db) {
                // Get database instance from CourseRepository
                $reflection = new \ReflectionClass($this->courseRepository);
                $property = $reflection->getProperty('db');
                $property->setAccessible(true);
                $db = $property->getValue($this->courseRepository);
            }

            $moduleRepo = new \App\Repositories\ModuleRepository($db);
            $lessonRepo = new \App\Repositories\LessonRepository($db);
            $blockRepo = new \App\Repositories\ContentBlockRepository($db);

            // 4. Duplicate modules
            $modules = $moduleRepo->findByCourseId($id);
            foreach ($modules as $module) {
                $newModuleData = [
                    'course_id' => $newCourseId,
                    'title' => $module['title'],
                    'description' => $module['description'],
                    'order_index' => $module['order_index'],
                    'created_at' => date('Y-m-d H:i:s')
                ];
                $newModuleId = $moduleRepo->create($newModuleData);

                // 5. Duplicate lessons for this module
                $lessons = $lessonRepo->findByModuleId($module['id']);
                foreach ($lessons as $lesson) {
                    $newLessonData = [
                        'module_id' => $newModuleId,
                        'title' => $lesson['title'],
                        'slug' => $lesson['slug'] . '-copy-' . time(),
                        'type' => $lesson['type'],
                        'content' => $lesson['content'],
                        'duration' => $lesson['duration'] ?? 0,
                        'order_index' => $lesson['order_index'],
                        'is_preview' => $lesson['is_preview'] ?? 0,
                        'created_at' => date('Y-m-d H:i:s')
                    ];
                    $newLessonId = $lessonRepo->create($newLessonData);

                    // 6. Duplicate content blocks for this lesson
                    $blocks = $blockRepo->findByLessonId($lesson['id']);
                    foreach ($blocks as $block) {
                        $newBlockData = [
                            'lesson_id' => $newLessonId,
                            'type' => $block['type'],
                            'content' => $block['content'],
                            'order_index' => $block['order_index'],
                            'created_at' => date('Y-m-d H:i:s')
                        ];
                        $blockRepo->create($newBlockData);
                    }
                }
            }

            return [
                'success' => true,
                'message' => 'Course duplicated successfully.',
                'course_id' => $newCourseId
            ];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Failed to duplicate course: ' . $e->getMessage()];
        }
    }

    /**
     * Check if user can edit course
     */
    public function canUserEditCourse(int $userId, int $courseId): bool
    {
        // 1. Check if user has admin role
        if ($this->auth->hasRole(['super_admin', 'admin'])) {
            return true;
        }

        // 2. Check if user is the course creator
        $course = $this->courseRepository->findById($courseId);
        if (!$course) {
            return false;
        }

        return (int)$course['created_by'] === $userId;
    }
}
