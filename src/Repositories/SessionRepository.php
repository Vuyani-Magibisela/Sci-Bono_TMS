<?php

namespace App\Repositories;

use App\Core\Database;

/**
 * Session Repository
 *
 * Handles database operations for training sessions
 */
class SessionRepository
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    /**
     * Find session by ID
     */
    public function findById(int $id, bool $withRelations = false): ?array
    {
        if ($withRelations) {
            $sql = "SELECT
                        ts.*,
                        c.title as course_title, c.code as course_code,
                        u.first_name as trainer_first_name, u.last_name as trainer_last_name, u.email as trainer_email,
                        creator.first_name as creator_first_name, creator.last_name as creator_last_name
                    FROM training_sessions ts
                    LEFT JOIN courses c ON ts.course_id = c.id
                    LEFT JOIN users u ON ts.trainer_id = u.id
                    LEFT JOIN users creator ON ts.created_by = creator.id
                    WHERE ts.id = ? AND ts.deleted_at IS NULL";
        } else {
            $sql = "SELECT * FROM training_sessions WHERE id = ? AND deleted_at IS NULL";
        }

        $result = $this->db->fetchOne($sql, [$id]);
        return $result ?: null;
    }

    /**
     * Find all sessions with optional filters
     */
    public function findAll(array $filters = []): array
    {
        $sql = "SELECT
                    ts.*,
                    c.title as course_title,
                    u.first_name as trainer_first_name, u.last_name as trainer_last_name
                FROM training_sessions ts
                LEFT JOIN courses c ON ts.course_id = c.id
                LEFT JOIN users u ON ts.trainer_id = u.id
                WHERE ts.deleted_at IS NULL";

        $params = [];

        if (isset($filters['status'])) {
            $sql .= " AND ts.status = ?";
            $params[] = $filters['status'];
        }

        if (isset($filters['type'])) {
            $sql .= " AND ts.type = ?";
            $params[] = $filters['type'];
        }

        if (isset($filters['course_id'])) {
            $sql .= " AND ts.course_id = ?";
            $params[] = $filters['course_id'];
        }

        if (isset($filters['trainer_id'])) {
            $sql .= " AND ts.trainer_id = ?";
            $params[] = $filters['trainer_id'];
        }

        $sql .= " ORDER BY ts.session_date DESC, ts.start_time DESC";

        if (isset($filters['limit'])) {
            $sql .= " LIMIT ?";
            $params[] = $filters['limit'];
        }

        return $this->db->fetchAll($sql, $params);
    }

    /**
     * Find sessions by course ID
     */
    public function findByCourse(int $courseId, string $status = null): array
    {
        $sql = "SELECT
                    ts.*,
                    u.first_name as trainer_first_name, u.last_name as trainer_last_name
                FROM training_sessions ts
                LEFT JOIN users u ON ts.trainer_id = u.id
                WHERE ts.course_id = ? AND ts.deleted_at IS NULL";

        $params = [$courseId];

        if ($status !== null) {
            $sql .= " AND ts.status = ?";
            $params[] = $status;
        }

        $sql .= " ORDER BY ts.session_date ASC, ts.start_time ASC";

        return $this->db->fetchAll($sql, $params);
    }

    /**
     * Find sessions by trainer ID
     */
    public function findByTrainer(int $trainerId, string $status = null): array
    {
        $sql = "SELECT
                    ts.*,
                    c.title as course_title, c.code as course_code
                FROM training_sessions ts
                LEFT JOIN courses c ON ts.course_id = c.id
                WHERE ts.trainer_id = ? AND ts.deleted_at IS NULL";

        $params = [$trainerId];

        if ($status !== null) {
            $sql .= " AND ts.status = ?";
            $params[] = $status;
        }

        $sql .= " ORDER BY ts.session_date DESC, ts.start_time DESC";

        return $this->db->fetchAll($sql, $params);
    }

    /**
     * Find sessions by date range
     */
    public function findByDateRange(string $startDate, string $endDate, array $filters = []): array
    {
        $sql = "SELECT
                    ts.*,
                    c.title as course_title,
                    u.first_name as trainer_first_name, u.last_name as trainer_last_name
                FROM training_sessions ts
                LEFT JOIN courses c ON ts.course_id = c.id
                LEFT JOIN users u ON ts.trainer_id = u.id
                WHERE ts.session_date BETWEEN ? AND ?
                AND ts.deleted_at IS NULL";

        $params = [$startDate, $endDate];

        if (isset($filters['trainer_id'])) {
            $sql .= " AND ts.trainer_id = ?";
            $params[] = $filters['trainer_id'];
        }

        if (isset($filters['course_id'])) {
            $sql .= " AND ts.course_id = ?";
            $params[] = $filters['course_id'];
        }

        if (isset($filters['status'])) {
            $sql .= " AND ts.status = ?";
            $params[] = $filters['status'];
        }

        if (isset($filters['type'])) {
            $sql .= " AND ts.type = ?";
            $params[] = $filters['type'];
        }

        $sql .= " ORDER BY ts.session_date ASC, ts.start_time ASC";

        return $this->db->fetchAll($sql, $params);
    }

    /**
     * Find upcoming sessions
     */
    public function findUpcoming(int $limit = 10, array $filters = []): array
    {
        $sql = "SELECT
                    ts.*,
                    c.title as course_title,
                    u.first_name as trainer_first_name, u.last_name as trainer_last_name
                FROM training_sessions ts
                LEFT JOIN courses c ON ts.course_id = c.id
                LEFT JOIN users u ON ts.trainer_id = u.id
                WHERE ts.session_date >= CURDATE()
                AND ts.status IN ('scheduled', 'in_progress')
                AND ts.deleted_at IS NULL";

        $params = [];

        if (isset($filters['trainer_id'])) {
            $sql .= " AND ts.trainer_id = ?";
            $params[] = $filters['trainer_id'];
        }

        if (isset($filters['course_id'])) {
            $sql .= " AND ts.course_id = ?";
            $params[] = $filters['course_id'];
        }

        $sql .= " ORDER BY ts.session_date ASC, ts.start_time ASC LIMIT ?";
        $params[] = $limit;

        return $this->db->fetchAll($sql, $params);
    }

    /**
     * Find past sessions
     */
    public function findPast(int $limit = 10, array $filters = []): array
    {
        $sql = "SELECT
                    ts.*,
                    c.title as course_title,
                    u.first_name as trainer_first_name, u.last_name as trainer_last_name
                FROM training_sessions ts
                LEFT JOIN courses c ON ts.course_id = c.id
                LEFT JOIN users u ON ts.trainer_id = u.id
                WHERE ts.session_date < CURDATE()
                AND ts.deleted_at IS NULL";

        $params = [];

        if (isset($filters['trainer_id'])) {
            $sql .= " AND ts.trainer_id = ?";
            $params[] = $filters['trainer_id'];
        }

        if (isset($filters['course_id'])) {
            $sql .= " AND ts.course_id = ?";
            $params[] = $filters['course_id'];
        }

        if (isset($filters['status'])) {
            $sql .= " AND ts.status = ?";
            $params[] = $filters['status'];
        }

        $sql .= " ORDER BY ts.session_date DESC, ts.start_time DESC LIMIT ?";
        $params[] = $limit;

        return $this->db->fetchAll($sql, $params);
    }

    /**
     * Find child sessions (for recurring sessions)
     */
    public function findChildSessions(int $parentId): array
    {
        $sql = "SELECT
                    ts.*,
                    c.title as course_title
                FROM training_sessions ts
                LEFT JOIN courses c ON ts.course_id = c.id
                WHERE ts.parent_session_id = ?
                AND ts.deleted_at IS NULL
                ORDER BY ts.session_date ASC, ts.start_time ASC";

        return $this->db->fetchAll($sql, [$parentId]);
    }

    /**
     * Find sessions for a user (based on enrollments)
     */
    public function findByUser(int $userId): array
    {
        $sql = "SELECT
                    ts.*,
                    c.title as course_title,
                    u.first_name as trainer_first_name, u.last_name as trainer_last_name,
                    sa.status as attendance_status
                FROM training_sessions ts
                INNER JOIN courses c ON ts.course_id = c.id
                INNER JOIN enrollments e ON e.course_id = c.id AND e.user_id = ?
                LEFT JOIN users u ON ts.trainer_id = u.id
                LEFT JOIN session_attendance sa ON sa.session_id = ts.id AND sa.user_id = ?
                WHERE ts.deleted_at IS NULL
                ORDER BY ts.session_date DESC, ts.start_time DESC";

        return $this->db->fetchAll($sql, [$userId, $userId]);
    }

    /**
     * Create new session
     */
    public function create(array $data): int
    {
        // Set defaults
        if (!isset($data['status'])) {
            $data['status'] = 'scheduled';
        }
        if (!isset($data['recurring_pattern'])) {
            $data['recurring_pattern'] = 'none';
        }
        if (!isset($data['created_at'])) {
            $data['created_at'] = date('Y-m-d H:i:s');
        }

        return $this->db->insert('training_sessions', $data);
    }

    /**
     * Create child session (for recurring sessions)
     */
    public function createChildSession(int $parentId, string $sessionDate): int
    {
        // Get parent session data
        $parent = $this->findById($parentId);

        if (!$parent) {
            throw new \Exception("Parent session not found");
        }

        // Create child session with parent's data
        $childData = [
            'course_id' => $parent['course_id'],
            'cohort_id' => $parent['cohort_id'],
            'trainer_id' => $parent['trainer_id'],
            'title' => $parent['title'],
            'description' => $parent['description'],
            'type' => $parent['type'],
            'location' => $parent['location'],
            'meeting_link' => $parent['meeting_link'],
            'meeting_id' => $parent['meeting_id'],
            'meeting_password' => $parent['meeting_password'],
            'session_date' => $sessionDate,
            'start_time' => $parent['start_time'],
            'end_time' => $parent['end_time'],
            'capacity' => $parent['capacity'],
            'recurring_pattern' => 'none', // Children are not recurring
            'parent_session_id' => $parentId,
            'status' => 'scheduled',
            'created_by' => $parent['created_by'],
        ];

        return $this->create($childData);
    }

    /**
     * Update session
     */
    public function update(int $id, array $data): bool
    {
        $data['updated_at'] = date('Y-m-d H:i:s');
        return $this->db->update('training_sessions', $data, 'id = ?', [$id]) > 0;
    }

    /**
     * Delete session (soft delete)
     */
    public function delete(int $id): bool
    {
        return $this->update($id, ['deleted_at' => date('Y-m-d H:i:s')]);
    }

    /**
     * Hard delete session
     */
    public function hardDelete(int $id): bool
    {
        $sql = "DELETE FROM training_sessions WHERE id = ?";
        $this->db->query($sql, [$id]);
        return true;
    }

    /**
     * Get session statistics
     */
    public function getSessionStatistics(int $sessionId): array
    {
        $sql = "SELECT
                    COUNT(DISTINCT sa.id) as total_marked,
                    COUNT(DISTINCT e.id) as total_enrolled,
                    SUM(CASE WHEN sa.status = 'present' THEN 1 ELSE 0 END) as present_count,
                    SUM(CASE WHEN sa.status = 'absent' THEN 1 ELSE 0 END) as absent_count,
                    SUM(CASE WHEN sa.status = 'late' THEN 1 ELSE 0 END) as late_count,
                    SUM(CASE WHEN sa.status = 'excused' THEN 1 ELSE 0 END) as excused_count
                FROM training_sessions ts
                LEFT JOIN enrollments e ON e.course_id = ts.course_id AND e.status = 'active'
                LEFT JOIN session_attendance sa ON sa.session_id = ts.id
                WHERE ts.id = ?
                GROUP BY ts.id";

        $result = $this->db->fetchOne($sql, [$sessionId]);
        return $result ?: [
            'total_marked' => 0,
            'total_enrolled' => 0,
            'present_count' => 0,
            'absent_count' => 0,
            'late_count' => 0,
            'excused_count' => 0
        ];
    }

    /**
     * Get course session statistics
     */
    public function getCourseSessionStatistics(int $courseId): array
    {
        $sql = "SELECT
                    COUNT(*) as total_sessions,
                    SUM(CASE WHEN status = 'scheduled' THEN 1 ELSE 0 END) as scheduled_count,
                    SUM(CASE WHEN status = 'in_progress' THEN 1 ELSE 0 END) as in_progress_count,
                    SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_count,
                    SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled_count,
                    SUM(CASE WHEN type = 'online' THEN 1 ELSE 0 END) as online_count,
                    SUM(CASE WHEN type = 'face_to_face' THEN 1 ELSE 0 END) as face_to_face_count,
                    SUM(CASE WHEN type = 'hybrid' THEN 1 ELSE 0 END) as hybrid_count
                FROM training_sessions
                WHERE course_id = ? AND deleted_at IS NULL";

        $result = $this->db->fetchOne($sql, [$courseId]);
        return $result ?: [
            'total_sessions' => 0,
            'scheduled_count' => 0,
            'in_progress_count' => 0,
            'completed_count' => 0,
            'cancelled_count' => 0,
            'online_count' => 0,
            'face_to_face_count' => 0,
            'hybrid_count' => 0
        ];
    }

    /**
     * Get trainer session statistics
     */
    public function getTrainerSessionStatistics(int $trainerId): array
    {
        $sql = "SELECT
                    COUNT(*) as total_sessions,
                    SUM(CASE WHEN status = 'scheduled' AND session_date >= CURDATE() THEN 1 ELSE 0 END) as upcoming_count,
                    SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_count,
                    SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled_count
                FROM training_sessions
                WHERE trainer_id = ? AND deleted_at IS NULL";

        $result = $this->db->fetchOne($sql, [$trainerId]);
        return $result ?: [
            'total_sessions' => 0,
            'upcoming_count' => 0,
            'completed_count' => 0,
            'cancelled_count' => 0
        ];
    }

    /**
     * Check if session exists
     */
    public function exists(int $id): bool
    {
        $sql = "SELECT COUNT(*) FROM training_sessions WHERE id = ? AND deleted_at IS NULL";
        $count = $this->db->fetchColumn($sql, [$id]);
        return $count > 0;
    }

    /**
     * Count sessions by filters
     */
    public function count(array $filters = []): int
    {
        $sql = "SELECT COUNT(*) FROM training_sessions WHERE deleted_at IS NULL";
        $params = [];

        if (isset($filters['course_id'])) {
            $sql .= " AND course_id = ?";
            $params[] = $filters['course_id'];
        }

        if (isset($filters['trainer_id'])) {
            $sql .= " AND trainer_id = ?";
            $params[] = $filters['trainer_id'];
        }

        if (isset($filters['status'])) {
            $sql .= " AND status = ?";
            $params[] = $filters['status'];
        }

        return (int) $this->db->fetchColumn($sql, $params);
    }
}
