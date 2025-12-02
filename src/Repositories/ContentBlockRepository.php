<?php

namespace App\Repositories;

use App\Core\Database;
use App\Models\ContentBlock;

/**
 * ContentBlock Repository
 *
 * Handles database operations for content blocks.
 */
class ContentBlockRepository
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    /**
     * Find block by ID
     */
    public function findById(int $id): ?array
    {
        $sql = "SELECT * FROM content_blocks WHERE id = ?";
        $result = $this->db->fetchOne($sql, [$id]);
        return $result ?: null;
    }

    /**
     * Find all blocks for a lesson, ordered by index
     */
    public function findByLessonId(int $lessonId): array
    {
        $sql = "SELECT * FROM content_blocks WHERE lesson_id = ? ORDER BY order_index ASC";
        return $this->db->fetchAll($sql, [$lessonId]);
    }

    /**
     * Create new block
     */
    public function create(array $data): int
    {
        // Get next order index if not provided
        if (!isset($data['order_index'])) {
            $sql = "SELECT MAX(order_index) as max_order FROM content_blocks WHERE lesson_id = ?";
            $result = $this->db->fetchOne($sql, [$data['lesson_id']]);
            $data['order_index'] = ($result['max_order'] ?? -1) + 1;
        }

        return $this->db->insert('content_blocks', $data);
    }

    /**
     * Update block
     */
    public function update(int $id, array $data): bool
    {
        return $this->db->update('content_blocks', $data, 'id = ?', [$id]) > 0;
    }

    /**
     * Delete block
     */
    public function delete(int $id): bool
    {
        return $this->db->delete('content_blocks', 'id = ?', [$id]) > 0;
    }

    /**
     * Reorder blocks
     */
    public function reorder(int $lessonId, array $blockIds): void
    {
        foreach ($blockIds as $index => $blockId) {
            $this->db->update('content_blocks', ['order_index' => $index], 'id = ? AND lesson_id = ?', [$blockId, $lessonId]);
        }
    }
}
