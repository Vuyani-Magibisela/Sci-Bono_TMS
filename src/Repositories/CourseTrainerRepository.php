<?php

namespace App\Repositories;

use App\Core\Database;
use App\Models\CourseTrainer;

/**
 * Course Trainer Repository
 *
 * Handles database operations for course trainer assignments
 */
class CourseTrainerRepository
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    /**
     * Find trainer assignment by ID
     */
    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare("
            SELECT * FROM course_trainers
            WHERE id = ? AND removed_at IS NULL
        ");
        $stmt->execute([$id]);
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);

        return $result ?: null;
    }

    /**
     * Check if a user is assigned as a trainer to a course
     */
    public function isTrainerAssignedToCourse(int $userId, int $courseId): bool
    {
        $stmt = $this->db->prepare("
            SELECT COUNT(*) as count
            FROM course_trainers
            WHERE user_id = ? AND course_id = ? AND removed_at IS NULL
        ");
        $stmt->execute([$userId, $courseId]);
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);

        return (int)$result['count'] > 0;
    }

    /**
     * Get all trainers assigned to a course
     */
    public function findByCourse(int $courseId): array
    {
        $stmt = $this->db->prepare("
            SELECT
                ct.*,
                u.first_name,
                u.last_name,
                u.email,
                assigned_by_user.first_name as assigned_by_first_name,
                assigned_by_user.last_name as assigned_by_last_name
            FROM course_trainers ct
            INNER JOIN users u ON ct.user_id = u.id
            LEFT JOIN users assigned_by_user ON ct.assigned_by = assigned_by_user.id
            WHERE ct.course_id = ? AND ct.removed_at IS NULL
            ORDER BY ct.assigned_at DESC
        ");
        $stmt->execute([$courseId]);

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Get all courses assigned to a trainer
     */
    public function findByTrainer(int $userId): array
    {
        $stmt = $this->db->prepare("
            SELECT
                ct.*,
                c.title as course_title,
                c.code as course_code,
                c.status as course_status
            FROM course_trainers ct
            INNER JOIN courses c ON ct.course_id = c.id
            WHERE ct.user_id = ? AND ct.removed_at IS NULL
            ORDER BY ct.assigned_at DESC
        ");
        $stmt->execute([$userId]);

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Assign a trainer to a course
     */
    public function assign(int $userId, int $courseId, int $assignedBy, string $role = 'trainer', ?array $permissions = null): int
    {
        // Check if already assigned
        if ($this->isTrainerAssignedToCourse($userId, $courseId)) {
            return 0; // Already assigned
        }

        $stmt = $this->db->prepare("
            INSERT INTO course_trainers (course_id, user_id, assigned_by, role, permissions)
            VALUES (?, ?, ?, ?, ?)
        ");

        $permissionsJson = $permissions ? json_encode($permissions) : null;

        $stmt->execute([
            $courseId,
            $userId,
            $assignedBy,
            $role,
            $permissionsJson
        ]);

        return (int)$this->db->lastInsertId();
    }

    /**
     * Unassign a trainer from a course (soft delete)
     */
    public function unassign(int $userId, int $courseId): bool
    {
        $stmt = $this->db->prepare("
            UPDATE course_trainers
            SET removed_at = NOW()
            WHERE user_id = ? AND course_id = ? AND removed_at IS NULL
        ");

        return $stmt->execute([$userId, $courseId]);
    }

    /**
     * Update trainer role or permissions
     */
    public function update(int $id, array $data): bool
    {
        $fields = [];
        $values = [];

        if (isset($data['role'])) {
            $fields[] = 'role = ?';
            $values[] = $data['role'];
        }

        if (isset($data['permissions'])) {
            $fields[] = 'permissions = ?';
            $values[] = is_array($data['permissions']) ? json_encode($data['permissions']) : $data['permissions'];
        }

        if (empty($fields)) {
            return false;
        }

        $values[] = $id;

        $stmt = $this->db->prepare("
            UPDATE course_trainers
            SET " . implode(', ', $fields) . "
            WHERE id = ?
        ");

        return $stmt->execute($values);
    }

    /**
     * Get trainer assignment details
     */
    public function getAssignment(int $userId, int $courseId): ?array
    {
        $stmt = $this->db->prepare("
            SELECT * FROM course_trainers
            WHERE user_id = ? AND course_id = ? AND removed_at IS NULL
        ");
        $stmt->execute([$userId, $courseId]);
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);

        return $result ?: null;
    }

    /**
     * Check if trainer has specific permission on a course
     */
    public function hasPermission(int $userId, int $courseId, string $permission): bool
    {
        $assignment = $this->getAssignment($userId, $courseId);

        if (!$assignment) {
            return false;
        }

        // If no permissions set, trainer has all permissions
        if (empty($assignment['permissions'])) {
            return true;
        }

        $permissions = json_decode($assignment['permissions'], true);
        return in_array($permission, $permissions);
    }

    /**
     * Bulk assign trainers to a course
     */
    public function bulkAssign(array $userIds, int $courseId, int $assignedBy, string $role = 'trainer'): int
    {
        $assigned = 0;

        foreach ($userIds as $userId) {
            if ($this->assign($userId, $courseId, $assignedBy, $role)) {
                $assigned++;
            }
        }

        return $assigned;
    }

    /**
     * Get statistics for trainer assignments
     */
    public function getStatistics(int $courseId): array
    {
        $stmt = $this->db->prepare("
            SELECT
                COUNT(DISTINCT user_id) as total_trainers,
                COUNT(CASE WHEN role = 'trainer' THEN 1 END) as trainers,
                COUNT(CASE WHEN role = 'co-trainer' THEN 1 END) as co_trainers,
                COUNT(CASE WHEN role = 'teaching_assistant' THEN 1 END) as assistants
            FROM course_trainers
            WHERE course_id = ? AND removed_at IS NULL
        ");
        $stmt->execute([$courseId]);

        return $stmt->fetch(\PDO::FETCH_ASSOC) ?: [
            'total_trainers' => 0,
            'trainers' => 0,
            'co_trainers' => 0,
            'assistants' => 0
        ];
    }
}
