<?php

namespace App\Repositories;

use App\Core\Database;

/**
 * Enrollment Repository
 *
 * Handles database operations for course enrollments
 */
class EnrollmentRepository
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    /**
     * Find enrollment by ID
     */
    public function findById(int $id): ?array
    {
        $sql = "SELECT e.*, 
                       u.first_name, u.last_name, u.email,
                       c.title as course_title, c.code as course_code
                FROM enrollments e
                LEFT JOIN users u ON e.user_id = u.id
                LEFT JOIN courses c ON e.course_id = c.id
                WHERE e.id = ?";
        $result = $this->db->fetchOne($sql, [$id]);
        return $result ?: null;
    }

    /**
     * Find enrollments by user ID
     */
    public function findByUser(int $userId): array
    {
        $sql = "SELECT e.*,
                       c.title, c.code, c.thumbnail, c.description, c.category_id
                FROM enrollments e
                INNER JOIN courses c ON e.course_id = c.id
                WHERE e.user_id = ?
                ORDER BY e.enrolled_at DESC";
        return $this->db->fetchAll($sql, [$userId]);
    }

    /**
     * Find enrollments by user ID with limit
     */
    public function findByUserId(int $userId, int $limit = null): array
    {
        $sql = "SELECT e.*,
                       c.title as course_title, c.code as course_code, c.thumbnail, c.id as course_id
                FROM enrollments e
                INNER JOIN courses c ON e.course_id = c.id
                WHERE e.user_id = ?
                ORDER BY e.last_accessed_at DESC, e.enrolled_at DESC";

        if ($limit !== null) {
            $sql .= " LIMIT ?";
            return $this->db->fetchAll($sql, [$userId, $limit]);
        }

        return $this->db->fetchAll($sql, [$userId]);
    }

    /**
     * Find enrollments by course ID
     */
    public function findByCourse(int $courseId): array
    {
        $sql = "SELECT e.*, 
                       u.first_name, u.last_name, u.email, u.profile_photo
                FROM enrollments e
                INNER JOIN users u ON e.user_id = u.id
                WHERE e.course_id = ?
                ORDER BY e.enrolled_at DESC";
        return $this->db->fetchAll($sql, [$courseId]);
    }

    /**
     * Check if user is enrolled in course
     */
    public function checkEnrollment(int $userId, int $courseId): bool
    {
        $sql = "SELECT COUNT(*) FROM enrollments 
                WHERE user_id = ? AND course_id = ?";
        $count = $this->db->fetchColumn($sql, [$userId, $courseId]);
        return $count > 0;
    }

    /**
     * Get enrollment by user and course
     */
    public function findByUserAndCourse(int $userId, int $courseId): ?array
    {
        $sql = "SELECT * FROM enrollments 
                WHERE user_id = ? AND course_id = ?";
        $result = $this->db->fetchOne($sql, [$userId, $courseId]);
        return $result ?: null;
    }

    /**
     * Create new enrollment
     */
    public function create(array $data): int
    {
        if (!isset($data['enrolled_at'])) {
            $data['enrolled_at'] = date('Y-m-d H:i:s');
        }
        if (!isset($data['status'])) {
            $data['status'] = 'active';
        }
        if (!isset($data['progress_percentage'])) {
            $data['progress_percentage'] = 0.00;
        }
        if (!isset($data['certificate_issued'])) {
            $data['certificate_issued'] = 0;
        }
        if (!isset($data['created_at'])) {
            $data['created_at'] = date('Y-m-d H:i:s');
        }

        return $this->db->insert('enrollments', $data);
    }

    /**
     * Update enrollment
     */
    public function update(int $id, array $data): bool
    {
        $data['updated_at'] = date('Y-m-d H:i:s');
        return $this->db->update('enrollments', $data, 'id = ?', [$id]) > 0;
    }

    /**
     * Delete enrollment
     */
    public function delete(int $id): bool
    {
        $sql = "DELETE FROM enrollments WHERE id = ?";
        $this->db->query($sql, [$id]);
        return true;
    }

    /**
     * Update progress percentage
     */
    public function updateProgress(int $id, float $percentage): bool
    {
        return $this->update($id, [
            'progress_percentage' => $percentage,
            'last_accessed_at' => date('Y-m-d H:i:s')
        ]);
    }

    /**
     * Mark enrollment as completed
     */
    public function markAsCompleted(int $id): bool
    {
        return $this->update($id, [
            'status' => 'completed',
            'completed_at' => date('Y-m-d H:i:s'),
            'progress_percentage' => 100.00
        ]);
    }

    /**
     * Update last accessed timestamp
     */
    public function updateLastAccessed(int $id): bool
    {
        return $this->update($id, [
            'last_accessed_at' => date('Y-m-d H:i:s')
        ]);
    }

    /**
     * Get enrollment statistics for a course
     */
    public function getCourseStatistics(int $courseId): array
    {
        $sql = "SELECT 
                    COUNT(*) as total_enrollments,
                    SUM(CASE WHEN status = 'active' THEN 1 ELSE 0 END) as active_count,
                    SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_count,
                    SUM(CASE WHEN status = 'dropped' THEN 1 ELSE 0 END) as dropped_count,
                    AVG(progress_percentage) as average_progress
                FROM enrollments
                WHERE course_id = ?";
        
        $result = $this->db->fetchOne($sql, [$courseId]);
        return $result ?: [
            'total_enrollments' => 0,
            'active_count' => 0,
            'completed_count' => 0,
            'dropped_count' => 0,
            'average_progress' => 0
        ];
    }

    /**
     * Get user's enrollment statistics
     */
    public function getUserStatistics(int $userId): array
    {
        $sql = "SELECT 
                    COUNT(*) as total_enrollments,
                    SUM(CASE WHEN status = 'active' THEN 1 ELSE 0 END) as active_count,
                    SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_count,
                    SUM(CASE WHEN certificate_issued = 1 THEN 1 ELSE 0 END) as certificates_earned,
                    AVG(progress_percentage) as average_progress
                FROM enrollments
                WHERE user_id = ?";
        
        $result = $this->db->fetchOne($sql, [$userId]);
        return $result ?: [
            'total_enrollments' => 0,
            'active_count' => 0,
            'completed_count' => 0,
            'certificates_earned' => 0,
            'average_progress' => 0
        ];
    }

    /**
     * Get recent enrollments (for dashboard)
     */
    public function getRecentEnrollments(int $limit = 10): array
    {
        $sql = "SELECT e.*, 
                       u.first_name, u.last_name, u.email,
                       c.title as course_title, c.code as course_code
                FROM enrollments e
                INNER JOIN users u ON e.user_id = u.id
                INNER JOIN courses c ON e.course_id = c.id
                ORDER BY e.enrolled_at DESC
                LIMIT ?";
        return $this->db->fetchAll($sql, [$limit]);
    }

    /**
     * Bulk enroll users
     */
    public function bulkEnroll(array $userIds, int $courseId): int
    {
        $count = 0;
        foreach ($userIds as $userId) {
            // Check if already enrolled
            if (!$this->checkEnrollment($userId, $courseId)) {
                $this->create([
                    'user_id' => $userId,
                    'course_id' => $courseId
                ]);
                $count++;
            }
        }
        return $count;
    }

    /**
     * Count enrollments with optional filters
     */
    public function count(array $filters = []): int
    {
        $sql = "SELECT COUNT(*) FROM enrollments WHERE 1=1";
        $params = [];

        if (isset($filters['user_id'])) {
            $sql .= " AND user_id = ?";
            $params[] = $filters['user_id'];
        }

        if (isset($filters['course_id'])) {
            $sql .= " AND course_id = ?";
            $params[] = $filters['course_id'];
        }

        if (isset($filters['status'])) {
            $sql .= " AND status = ?";
            $params[] = $filters['status'];
        }

        if (isset($filters['certificate_issued'])) {
            $sql .= " AND certificate_issued = ?";
            $params[] = $filters['certificate_issued'];
        }

        return (int) $this->db->fetchColumn($sql, $params);
    }
}
