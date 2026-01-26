<?php

namespace App\Controllers;

use App\Repositories\ModuleRepository;
use App\Core\Validator;

/**
 * Module Controller
 *
 * Handles HTTP requests for course modules.
 */
class ModuleController extends Controller
{
    private ModuleRepository $moduleRepository;

    public function __construct()
    {
        parent::__construct();
        $this->moduleRepository = new ModuleRepository($this->db());
    }

    /**
     * Store new module
     */
    public function store(): void
    {
        $data = $this->all();

        $validator = new Validator($data, [
            'course_id' => 'required|numeric',
            'title' => 'required|min:3|max:255'
        ]);

        if ($validator->fails()) {
            $this->session()->flash('errors', $validator->errors());
            $this->session()->error('Please fix the validation errors.');
            $this->redirect('/courses/' . $data['course_id'] . '/builder');
            return;
        }

        try {
            $moduleId = $this->moduleRepository->create([
                'course_id' => $data['course_id'],
                'title' => $data['title'],
                'description' => $data['description'] ?? null
            ]);

            $this->session()->success('Module created successfully.');
            $this->redirect('/courses/' . $data['course_id'] . '/builder');
        } catch (\Exception $e) {
            $this->session()->error('Failed to create module: ' . $e->getMessage());
            $this->redirect('/courses/' . $data['course_id'] . '/builder');
        }
    }

    /**
     * Update module
     */
    public function update(int $id): void
    {
        $data = $this->all();

        // Get the module to find course_id for redirect
        $module = $this->moduleRepository->findById($id);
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
            $this->moduleRepository->update($id, [
                'title' => $data['title'],
                'description' => $data['description'] ?? null
            ]);

            $this->session()->success('Module updated successfully.');
            $this->redirect('/courses/' . $module['course_id'] . '/builder');
        } catch (\Exception $e) {
            $this->session()->error('Failed to update module: ' . $e->getMessage());
            $this->redirect('/courses/' . $module['course_id'] . '/builder');
        }
    }

    /**
     * Delete module
     */
    public function destroy(int $id): void
    {
        // Get the module to find course_id for redirect
        $module = $this->moduleRepository->findById($id);
        if (!$module) {
            $this->session()->error('Module not found.');
            $this->back();
            return;
        }

        try {
            $this->moduleRepository->delete($id);
            $this->session()->success('Module deleted successfully.');
            $this->redirect('/courses/' . $module['course_id'] . '/builder');
        } catch (\Exception $e) {
            $this->session()->error('Failed to delete module: ' . $e->getMessage());
            $this->redirect('/courses/' . $module['course_id'] . '/builder');
        }
    }

    /**
     * Reorder modules
     */
    public function reorder(): void
    {
        $courseId = $this->input('course_id');
        $moduleIds = $this->input('module_ids'); // Array of IDs in new order

        if (!$courseId || !is_array($moduleIds)) {
            $this->json(['success' => false, 'message' => 'Invalid data.'], 400);
            return;
        }

        try {
            $this->moduleRepository->reorder($courseId, $moduleIds);
            $this->json(['success' => true, 'message' => 'Modules reordered successfully.']);
        } catch (\Exception $e) {
            $this->json(['success' => false, 'message' => 'Failed to reorder modules.'], 500);
        }
    }
}
