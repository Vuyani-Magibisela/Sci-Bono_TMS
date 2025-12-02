<?php

namespace App\Repositories;

use App\Core\Database;
use App\Models\Lesson;

/**
 * Lesson Repository
 *
 * Handles database operations for lessons.
 */
class LessonRepository
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    /**
     * Find lesson by ID
     */
    public function findById(int $id): ?array
    {
        $sql = "SELECT * FROM lessons WHERE id = ?";
        $result = $this->db->fetchOne($sql, [$id]);
        return $result ?: null;
    }

    /**
     * Find all lessons for a module, ordered by index
     */
    public function findByModuleId(int $moduleId): array
    {
        $sql = "SELECT * FROM lessons WHERE module_id = ? ORDER BY order_index ASC";
        return $this->db->fetchAll($sql, [$moduleId]);
    }

    /**
     * Create new lesson
     */
    public function create(array $data): int
    {
        // Get next order index if not provided
        if (!isset($data['order_index'])) {
            $sql = "SELECT MAX(order_index) as max_order FROM lessons WHERE module_id = ?";
            $result = $this->db->fetchOne($sql, [$data['module_id']]);
            $data['order_index'] = ($result['max_order'] ?? -1) + 1;
        }

        return $this->db->insert('lessons', $data);
    }

    /**
     * Update lesson
     */
    public function update(int $id, array $data): bool
    {
        return $this->db->update('lessons', $data, 'id = ?', [$id]) > 0;
    }

    /**
     * Delete lesson
     */
    public function delete(int $id): bool
    {
        return $this->db->delete('lessons', 'id = ?', [$id]) > 0;
    }

    /**
     * Reorder lessons
     */
    public function reorder(int $moduleId, array $lessonIds): void
    {
        foreach ($lessonIds as $index => $lessonId) {
            $this->db->update('lessons', ['order_index' => $index], 'id = ? AND module_id = ?', [$lessonId, $moduleId]);
        }
    }
}
