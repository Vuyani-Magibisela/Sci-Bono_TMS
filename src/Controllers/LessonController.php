<?php

namespace App\Controllers;

use App\Repositories\LessonRepository;
use App\Core\Validator;

/**
 * Lesson Controller
 *
 * Handles HTTP requests for lessons.
 */
class LessonController extends Controller
{
    private LessonRepository $lessonRepository;

    public function __construct()
    {
        parent::__construct();
        $this->lessonRepository = new LessonRepository($this->db());
    }

    /**
     * Store new lesson
     */
    public function store(): void
    {
        $data = $this->all();

        $validator = new Validator($data, [
            'module_id' => 'required|numeric',
            'title' => 'required|min:3|max:255',
            'type' => 'required'
        ]);

        if ($validator->fails()) {
            $this->session()->flash('errors', $validator->errors());
            $this->session()->error('Please fix the validation errors.');
            $this->back();
            return;
        }

        try {
            // Get module to find course_id for redirect
            $moduleRepo = new \App\Repositories\ModuleRepository($this->db());
            $module = $moduleRepo->findById($data['module_id']);

            if (!$module) {
                $this->session()->error('Module not found.');
                $this->back();
                return;
            }

            $slug = str_slug($data['title']) . '-' . time(); // Ensure unique slug

            $lessonId = $this->lessonRepository->create([
                'module_id' => $data['module_id'],
                'title' => $data['title'],
                'slug' => $slug,
                'type' => $data['type'],
                'is_preview' => isset($data['is_preview']) ? 1 : 0
            ]);

            $this->session()->success('Lesson created successfully.');
            $this->redirect('/courses/' . $module['course_id'] . '/builder');
        } catch (\Exception $e) {
            $this->session()->error('Failed to create lesson: ' . $e->getMessage());
            $this->back();
        }
    }

    /**
     * Update lesson
     */
    public function update(int $id): void
    {
        $data = $this->all();

        // Get lesson and module to find course_id for redirect
        $lesson = $this->lessonRepository->findById($id);
        if (!$lesson) {
            $this->session()->error('Lesson not found.');
            $this->back();
            return;
        }

        $moduleRepo = new \App\Repositories\ModuleRepository($this->db());
        $module = $moduleRepo->findById($lesson['module_id']);

        if (!$module) {
            $this->session()->error('Module not found.');
            $this->back();
            return;
        }

        $validator = new Validator($data, [
            'title' => 'required|min:3|max:255'
        ]);

        if ($validator->fails()) {
            $this->session()->flash('errors', $validator->errors());
            $this->session()->error('Please fix the validation errors.');
            $this->redirect('/courses/' . $module['course_id'] . '/builder');
            return;
        }

        try {
            $updateData = [
                'title' => $data['title'],
                'is_preview' => isset($data['is_preview']) ? 1 : 0
            ];

            if (isset($data['type'])) {
                $updateData['type'] = $data['type'];
            }

            $this->lessonRepository->update($id, $updateData);

            $this->session()->success('Lesson updated successfully.');
            $this->redirect('/courses/' . $module['course_id'] . '/builder');
        } catch (\Exception $e) {
            $this->session()->error('Failed to update lesson: ' . $e->getMessage());
            $this->redirect('/courses/' . $module['course_id'] . '/builder');
        }
    }

    /**
     * Delete lesson
     */
    public function destroy(int $id): void
    {
        // Get lesson and module to find course_id for redirect
        $lesson = $this->lessonRepository->findById($id);
        if (!$lesson) {
            $this->session()->error('Lesson not found.');
            $this->back();
            return;
        }

        $moduleRepo = new \App\Repositories\ModuleRepository($this->db());
        $module = $moduleRepo->findById($lesson['module_id']);

        if (!$module) {
            $this->session()->error('Module not found.');
            $this->back();
            return;
        }

        try {
            $this->lessonRepository->delete($id);
            $this->session()->success('Lesson deleted successfully.');
            $this->redirect('/courses/' . $module['course_id'] . '/builder');
        } catch (\Exception $e) {
            $this->session()->error('Failed to delete lesson: ' . $e->getMessage());
            $this->redirect('/courses/' . $module['course_id'] . '/builder');
        }
    }

    /**
     * Show lesson editor
     */
    public function edit(int $id): void
    {
        $lessonData = $this->lessonRepository->findById($id);
        
        if (!$lessonData) {
            $this->response->notFound('Lesson not found');
            return;
        }

        $lesson = new \App\Models\Lesson($lessonData);
        
        // Load blocks
        $blockRepo = new \App\Repositories\ContentBlockRepository($this->db());
        $blocksData = $blockRepo->findByLessonId($id);
        $lesson->content_blocks = array_map(fn($b) => new \App\Models\ContentBlock($b), $blocksData);

        // Load Course for navigation context
        $moduleRepo = new \App\Repositories\ModuleRepository($this->db());
        $module = $moduleRepo->findById($lesson->module_id);
        $courseRepo = new \App\Repositories\CourseRepository($this->db());
        $course = $courseRepo->findById($module['course_id']);

        $this->view('lessons/edit', [
            'title' => 'Edit Lesson: ' . $lesson->title,
            'lesson' => $lesson,
            'course' => new \App\Models\Course($course)
        ]);
    }

    /**
     * Reorder lessons
     */
    public function reorder(): void
    {
        $moduleId = $this->input('module_id');
        $lessonIds = $this->input('lesson_ids'); // Array of IDs in new order

        if (!$moduleId || !is_array($lessonIds)) {
            $this->json(['success' => false, 'message' => 'Invalid data.'], 400);
            return;
        }

        try {
            $this->lessonRepository->reorder($moduleId, $lessonIds);
            $this->json(['success' => true, 'message' => 'Lessons reordered successfully.']);
        } catch (\Exception $e) {
            $this->json(['success' => false, 'message' => 'Failed to reorder lessons.'], 500);
        }
    }
}
