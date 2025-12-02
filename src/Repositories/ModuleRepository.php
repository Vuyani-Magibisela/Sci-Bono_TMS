<?php

namespace App\Repositories;

use App\Core\Database;
use App\Models\Module;

/**
 * Module Repository
 *
 * Handles database operations for course modules.
 */
class ModuleRepository
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    /**
     * Find module by ID
     */
    public function findById(int $id): ?array
    {
        $sql = "SELECT * FROM modules WHERE id = ?";
        $result = $this->db->fetchOne($sql, [$id]);
        return $result ?: null;
    }

    /**
     * Find all modules for a course, ordered by index
     */
    public function findByCourseId(int $courseId): array
    {
        $sql = "SELECT * FROM modules WHERE course_id = ? ORDER BY order_index ASC";
        return $this->db->fetchAll($sql, [$courseId]);
    }

    /**
     * Create new module
     */
    public function create(array $data): int
    {
        // Get next order index if not provided
        if (!isset($data['order_index'])) {
            $sql = "SELECT MAX(order_index) as max_order FROM modules WHERE course_id = ?";
            $result = $this->db->fetchOne($sql, [$data['course_id']]);
            $data['order_index'] = ($result['max_order'] ?? -1) + 1;
        }

        return $this->db->insert('modules', $data);
    }

    /**
     * Update module
     */
    public function update(int $id, array $data): bool
    {
        return $this->db->update('modules', $data, 'id = ?', [$id]) > 0;
    }

    /**
     * Delete module
     */
    public function delete(int $id): bool
    {
        return $this->db->delete('modules', 'id = ?', [$id]) > 0;
    }

    /**
     * Reorder modules
     */
    public function reorder(int $courseId, array $moduleIds): void
    {
        foreach ($moduleIds as $index => $moduleId) {
            $this->db->update('modules', ['order_index' => $index], 'id = ? AND course_id = ?', [$moduleId, $courseId]);
        }
    }
}
