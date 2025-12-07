<?php

namespace App\Repositories;

use App\Core\Database;

/**
 * Assessment Repository
 *
 * Handles database operations for assessments
 */
class AssessmentRepository
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    /**
     * Find assessment by ID
     */
    public function findById(int $id): ?array
    {
        $sql = "SELECT a.*,
                       c.title as course_title,
                       m.title as module_title,
                       l.title as lesson_title,
                       u.first_name as creator_first_name,
                       u.last_name as creator_last_name,
                       (SELECT COUNT(*) FROM questions WHERE assessment_id = a.id) as questions_count,
                       (SELECT COUNT(*) FROM assessment_submissions WHERE assessment_id = a.id) as submissions_count
                FROM assessments a
                LEFT JOIN courses c ON a.course_id = c.id
                LEFT JOIN modules m ON a.module_id = m.id
                LEFT JOIN lessons l ON a.lesson_id = l.id
                LEFT JOIN users u ON a.created_by = u.id
                WHERE a.id = ? AND a.deleted_at IS NULL";
        $result = $this->db->fetchOne($sql, [$id]);
        return $result ?: null;
    }

    /**
     * Find all assessments for a course
     */
    public function findByCourseId(int $courseId, array $filters = []): array
    {
        $sql = "SELECT a.*,
                       (SELECT COUNT(*) FROM questions WHERE assessment_id = a.id) as questions_count,
                       (SELECT COUNT(*) FROM assessment_submissions WHERE assessment_id = a.id) as submissions_count
                FROM assessments a
                WHERE a.course_id = ? AND a.deleted_at IS NULL";
        $params = [$courseId];

        if (isset($filters['status'])) {
            $sql .= " AND a.status = ?";
            $params[] = $filters['status'];
        }

        if (isset($filters['type'])) {
            $sql .= " AND a.type = ?";
            $params[] = $filters['type'];
        }

        $sql .= " ORDER BY a.created_at DESC";

        return $this->db->fetchAll($sql, $params);
    }

    /**
     * Find assessments by module ID
     */
    public function findByModuleId(int $moduleId): array
    {
        $sql = "SELECT a.*,
                       (SELECT COUNT(*) FROM questions WHERE assessment_id = a.id) as questions_count
                FROM assessments a
                WHERE a.module_id = ? AND a.deleted_at IS NULL
                ORDER BY a.created_at ASC";
        return $this->db->fetchAll($sql, [$moduleId]);
    }

    /**
     * Find assessment by lesson ID
     */
    public function findByLessonId(int $lessonId): ?array
    {
        $sql = "SELECT a.* FROM assessments a
                WHERE a.lesson_id = ? AND a.deleted_at IS NULL
                LIMIT 1";
        $result = $this->db->fetchOne($sql, [$lessonId]);
        return $result ?: null;
    }

    /**
     * Create new assessment
     */
    public function create(array $data): int
    {
        if (!isset($data['created_at'])) {
            $data['created_at'] = date('Y-m-d H:i:s');
        }
        if (!isset($data['updated_at'])) {
            $data['updated_at'] = date('Y-m-d H:i:s');
        }

        return $this->db->insert('assessments', $data);
    }

    /**
     * Update assessment
     */
    public function update(int $id, array $data): bool
    {
        $data['updated_at'] = date('Y-m-d H:i:s');
        return $this->db->update('assessments', $data, 'id = ?', [$id]) > 0;
    }

    /**
     * Soft delete assessment
     */
    public function delete(int $id): bool
    {
        return $this->update($id, ['deleted_at' => date('Y-m-d H:i:s')]);
    }

    /**
     * Get available assessments for a user (published and within date range)
     */
    public function getAvailableForUser(int $userId, int $courseId): array
    {
        $sql = "SELECT a.*,
                       (SELECT COUNT(*) FROM questions WHERE assessment_id = a.id) as questions_count,
                       (SELECT COUNT(*) FROM assessment_submissions
                        WHERE assessment_id = a.id AND user_id = ?) as user_attempts
                FROM assessments a
                WHERE a.course_id = ?
                  AND a.status = 'published'
                  AND a.deleted_at IS NULL
                  AND (a.available_from IS NULL OR a.available_from <= NOW())
                  AND (a.available_until IS NULL OR a.available_until >= NOW())
                ORDER BY a.created_at ASC";
        return $this->db->fetchAll($sql, [$userId, $courseId]);
    }

    /**
     * Get assessment with statistics
     */
    public function getWithStatistics(int $assessmentId): ?array
    {
        $assessment = $this->findById($assessmentId);
        if (!$assessment) {
            return null;
        }

        // Get submission statistics
        $sql = "SELECT
                    COUNT(*) as total_submissions,
                    COUNT(CASE WHEN status = 'submitted' AND graded_at IS NULL THEN 1 END) as pending_grading,
                    COUNT(CASE WHEN status = 'graded' THEN 1 END) as graded,
                    AVG(CASE WHEN percentage IS NOT NULL THEN percentage ELSE NULL END) as avg_percentage,
                    MAX(percentage) as max_percentage,
                    MIN(percentage) as min_percentage,
                    COUNT(CASE WHEN passed = 1 THEN 1 END) as passed_count,
                    COUNT(CASE WHEN passed = 0 THEN 1 END) as failed_count
                FROM assessment_submissions
                WHERE assessment_id = ?";
        $stats = $this->db->fetchOne($sql, [$assessmentId]);

        $assessment['statistics'] = $stats;
        return $assessment;
    }

    /**
     * Count assessments
     */
    public function count(array $filters = []): int
    {
        $sql = "SELECT COUNT(*) FROM assessments WHERE deleted_at IS NULL";
        $params = [];

        if (isset($filters['course_id'])) {
            $sql .= " AND course_id = ?";
            $params[] = $filters['course_id'];
        }

        if (isset($filters['status'])) {
            $sql .= " AND status = ?";
            $params[] = $filters['status'];
        }

        return (int) $this->db->fetchColumn($sql, $params);
    }

    /**
     * Update total points for an assessment
     */
    public function updateTotalPoints(int $assessmentId): bool
    {
        $sql = "UPDATE assessments
                SET total_points = (
                    SELECT COALESCE(SUM(points), 0)
                    FROM questions
                    WHERE assessment_id = ?
                )
                WHERE id = ?";
        $this->db->query($sql, [$assessmentId, $assessmentId]);
        return true;
    }

    /**
     * Duplicate an assessment
     */
    public function duplicate(int $assessmentId, int $userId): ?int
    {
        $original = $this->findById($assessmentId);
        if (!$original) {
            return null;
        }

        // Remove ID and update metadata
        unset($original['id']);
        $original['title'] = $original['title'] . ' (Copy)';
        $original['status'] = 'draft';
        $original['created_by'] = $userId;
        $original['created_at'] = date('Y-m-d H:i:s');
        $original['updated_at'] = date('Y-m-d H:i:s');

        // Remove joined fields
        unset($original['course_title'], $original['module_title'], $original['lesson_title']);
        unset($original['creator_first_name'], $original['creator_last_name']);
        unset($original['questions_count'], $original['submissions_count']);

        return $this->create($original);
    }
}
