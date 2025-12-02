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
            $this->json(['success' => false, 'errors' => $validator->errors()], 422);
            return;
        }

        try {
            $moduleId = $this->moduleRepository->create([
                'course_id' => $data['course_id'],
                'title' => $data['title'],
                'description' => $data['description'] ?? null
            ]);

            $this->json([
                'success' => true, 
                'message' => 'Module created successfully.', 
                'module' => $this->moduleRepository->findById($moduleId)
            ]);
        } catch (\Exception $e) {
            $this->json(['success' => false, 'message' => 'Failed to create module.'], 500);
        }
    }

    /**
     * Update module
     */
    public function update(int $id): void
    {
        $data = $this->all();
        
        $validator = new Validator($data, [
            'title' => 'required|min:3|max:255'
        ]);

        if ($validator->fails()) {
            $this->json(['success' => false, 'errors' => $validator->errors()], 422);
            return;
        }

        try {
            $this->moduleRepository->update($id, [
                'title' => $data['title'],
                'description' => $data['description'] ?? null
            ]);

            $this->json(['success' => true, 'message' => 'Module updated successfully.']);
        } catch (\Exception $e) {
            $this->json(['success' => false, 'message' => 'Failed to update module.'], 500);
        }
    }

    /**
     * Delete module
     */
    public function destroy(int $id): void
    {
        try {
            $this->moduleRepository->delete($id);
            $this->json(['success' => true, 'message' => 'Module deleted successfully.']);
        } catch (\Exception $e) {
            $this->json(['success' => false, 'message' => 'Failed to delete module.'], 500);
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
