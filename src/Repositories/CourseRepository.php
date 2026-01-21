<?php

namespace App\Repositories;

use App\Core\Database;
use App\Models\Course;

/**
 * Course Repository
 *
 * Handles database operations for courses.
 */
class CourseRepository
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    /**
     * Find course by ID
     */
    public function findById(int $id): ?array
    {
        $sql = "SELECT c.*, cat.name as category_name, 
                       CONCAT(u.first_name, ' ', u.last_name) as instructor_name,
                       (SELECT COUNT(*) FROM modules m WHERE m.course_id = c.id) as modules_count,
                       (SELECT COUNT(*) FROM lessons l JOIN modules m ON l.module_id = m.id WHERE m.course_id = c.id) as lessons_count
                FROM courses c
                LEFT JOIN course_categories cat ON c.category_id = cat.id
                LEFT JOIN users u ON c.created_by = u.id
                WHERE c.id = ? AND c.deleted_at IS NULL";

        $result = $this->db->fetchOne($sql, [$id]);
        return $result ?: null;
    }

    /**
     * Find all courses with pagination and filters
     */
    public function findAll(array $filters = [], int $limit = 20, int $offset = 0, ?int $userId = null): array
    {
        $sql = "SELECT c.*, cat.name as category_name, 
                       CONCAT(u.first_name, ' ', u.last_name) as instructor_name";

        $params = [];

        if ($userId) {
            $sql .= ", (e.id IS NOT NULL) as is_enrolled ";
        }

        $sql .= " FROM courses c
                  LEFT JOIN course_categories cat ON c.category_id = cat.id
                  LEFT JOIN users u ON c.created_by = u.id";
        
        if ($userId) {
            $sql .= " LEFT JOIN enrollments e ON e.course_id = c.id AND e.user_id = ? ";
            $params[] = $userId;
        }

        $sql .= " WHERE c.deleted_at IS NULL";

        if (!empty($filters['status'])) {
            $sql .= " AND c.status = ?";
            $params[] = $filters['status'];
        }

        if (!empty($filters['visibility'])) {
            $sql .= " AND c.visibility = ?";
            $params[] = $filters['visibility'];
        }

        if (!empty($filters['category_id'])) {
            $sql .= " AND c.category_id = ?";
            $params[] = $filters['category_id'];
        }

        if (!empty($filters['search'])) {
            $sql .= " AND (c.title LIKE ? OR c.description LIKE ? OR c.code LIKE ?)";
            $searchTerm = '%' . $filters['search'] . '%';
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }

        $sql .= " ORDER BY c.created_at DESC LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;

        return $this->db->fetchAll($sql, $params);
    }

    /**
     * Create new course
     */
    public function create(array $data): int
    {
        return $this->db->insert('courses', $data);
    }

    /**
     * Update course
     */
    public function update(int $id, array $data): bool
    {
        return $this->db->update('courses', $data, 'id = ?', [$id]) > 0;
    }

    /**
     * Soft delete course
     */
    public function delete(int $id): bool
    {
        return $this->db->update('courses', ['deleted_at' => date('Y-m-d H:i:s')], 'id = ?', [$id]) > 0;
    }

    /**
     * Count total courses
     */
    public function count(array $filters = []): int
    {
        $sql = "SELECT COUNT(*) FROM courses c WHERE c.deleted_at IS NULL";
        $params = [];

        if (!empty($filters['status'])) {
            $sql .= " AND c.status = ?";
            $params[] = $filters['status'];
        }

        if (!empty($filters['visibility'])) {
            $sql .= " AND c.visibility = ?";
            $params[] = $filters['visibility'];
        }

        if (!empty($filters['category_id'])) {
            $sql .= " AND c.category_id = ?";
            $params[] = $filters['category_id'];
        }

        if (!empty($filters['search'])) {
            $sql .= " AND (c.title LIKE ? OR c.description LIKE ? OR c.code LIKE ?)";
            $searchTerm = '%' . $filters['search'] . '%';
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }

        return (int) $this->db->fetchColumn($sql, $params);
    }

    /**
     * Get all categories
     */
    public function getCategories(): array
    {
        return $this->db->fetchAll("SELECT * FROM course_categories ORDER BY name ASC");
    }
}
