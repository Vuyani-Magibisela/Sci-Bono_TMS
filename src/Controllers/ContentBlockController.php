<?php

namespace App\Controllers;

use App\Repositories\ContentBlockRepository;
use App\Core\Validator;

/**
 * ContentBlock Controller
 *
 * Handles HTTP requests for content blocks.
 */
class ContentBlockController extends Controller
{
    private ContentBlockRepository $blockRepository;

    public function __construct()
    {
        parent::__construct();
        $this->blockRepository = new ContentBlockRepository($this->db());
    }

    /**
     * Store new block
     */
    public function store(): void
    {
        $data = $this->all();
        
        $validator = new Validator($data, [
            'lesson_id' => 'required|numeric',
            'type' => 'required',
            'content' => 'required'
        ]);

        if ($validator->fails()) {
            $this->json(['success' => false, 'errors' => $validator->errors()], 422);
            return;
        }

        try {
            $blockId = $this->blockRepository->create([
                'lesson_id' => $data['lesson_id'],
                'type' => $data['type'],
                'content' => $data['content'] // Should be JSON string for complex types
            ]);

            $this->json([
                'success' => true, 
                'message' => 'Block created successfully.', 
                'block' => $this->blockRepository->findById($blockId)
            ]);
        } catch (\Exception $e) {
            $this->json(['success' => false, 'message' => 'Failed to create block: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Update block
     */
    public function update(int $id): void
    {
        $data = $this->all();
        
        $validator = new Validator($data, [
            'content' => 'required'
        ]);

        if ($validator->fails()) {
            $this->json(['success' => false, 'errors' => $validator->errors()], 422);
            return;
        }

        try {
            $this->blockRepository->update($id, [
                'content' => $data['content']
            ]);

            $this->json(['success' => true, 'message' => 'Block updated successfully.']);
        } catch (\Exception $e) {
            $this->json(['success' => false, 'message' => 'Failed to update block.'], 500);
        }
    }

    /**
     * Delete block
     */
    public function destroy(int $id): void
    {
        try {
            $this->blockRepository->delete($id);
            $this->json(['success' => true, 'message' => 'Block deleted successfully.']);
        } catch (\Exception $e) {
            $this->json(['success' => false, 'message' => 'Failed to delete block.'], 500);
        }
    }

    /**
     * Reorder blocks
     */
    public function reorder(): void
    {
        $lessonId = $this->input('lesson_id');
        $blockIds = $this->input('block_ids'); // Array of IDs in new order

        if (!$lessonId || !is_array($blockIds)) {
            $this->json(['success' => false, 'message' => 'Invalid data.'], 400);
            return;
        }

        try {
            $this->blockRepository->reorder($lessonId, $blockIds);
            $this->json(['success' => true, 'message' => 'Blocks reordered successfully.']);
        } catch (\Exception $e) {
            $this->json(['success' => false, 'message' => 'Failed to reorder blocks.'], 500);
        }
    }

    /**
     * Upload file for a block
     */
    public function upload(): void
    {
        if (!isset($_FILES['file'])) {
            $this->json(['success' => false, 'message' => 'No file uploaded.'], 400);
            return;
        }

        $fileService = new \App\Services\FileService();
        $result = $fileService->upload($_FILES['file'], 'lessons');

        if ($result['success']) {
            $this->json([
                'success' => true, 
                'url' => $result['path'],
                'filename' => $result['filename']
            ]);
        } else {
            $this->json(['success' => false, 'message' => $result['message']], 500);
        }
    }
}
