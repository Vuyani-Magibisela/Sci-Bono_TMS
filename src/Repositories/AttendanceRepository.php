<?php

namespace App\Repositories;

use App\Core\Database;

/**
 * Attendance Repository
 *
 * Handles database operations for session attendance
 */
class AttendanceRepository
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    /**
     * Find attendance record by ID
     */
    public function findById(int $id): ?array
    {
        $sql = "SELECT
                    sa.*,
                    u.first_name, u.last_name, u.email,
                    ts.title as session_title, ts.session_date, ts.start_time, ts.end_time,
                    marker.first_name as marker_first_name, marker.last_name as marker_last_name
                FROM session_attendance sa
                LEFT JOIN users u ON sa.user_id = u.id
                LEFT JOIN training_sessions ts ON sa.session_id = ts.id
                LEFT JOIN users marker ON sa.marked_by = marker.id
                WHERE sa.id = ? AND sa.deleted_at IS NULL";

        $result = $this->db->fetchOne($sql, [$id]);
        return $result ?: null;
    }

    /**
     * Find attendance records by session ID
     */
    public function findBySession(int $sessionId): array
    {
        $sql = "SELECT
                    sa.*,
                    u.first_name, u.last_name, u.email, u.profile_photo,
                    e.enrolled_at
                FROM session_attendance sa
                LEFT JOIN users u ON sa.user_id = u.id
                LEFT JOIN enrollments e ON sa.enrollment_id = e.id
                WHERE sa.session_id = ? AND sa.deleted_at IS NULL
                ORDER BY u.last_name ASC, u.first_name ASC";

        return $this->db->fetchAll($sql, [$sessionId]);
    }

    /**
     * Find attendance records by user ID
     */
    public function findByUser(int $userId, int $limit = null): array
    {
        $sql = "SELECT
                    sa.*,
                    ts.title as session_title, ts.session_date, ts.start_time, ts.end_time,
                    c.title as course_title
                FROM session_attendance sa
                LEFT JOIN training_sessions ts ON sa.session_id = ts.id
                LEFT JOIN courses c ON ts.course_id = c.id
                WHERE sa.user_id = ? AND sa.deleted_at IS NULL
                ORDER BY ts.session_date DESC, ts.start_time DESC";

        if ($limit !== null) {
            $sql .= " LIMIT ?";
            return $this->db->fetchAll($sql, [$userId, $limit]);
        }

        return $this->db->fetchAll($sql, [$userId]);
    }

    /**
     * Find attendance by session and user
     */
    public function findBySessionAndUser(int $sessionId, int $userId): ?array
    {
        $sql = "SELECT * FROM session_attendance
                WHERE session_id = ? AND user_id = ? AND deleted_at IS NULL";

        $result = $this->db->fetchOne($sql, [$sessionId, $userId]);
        return $result ?: null;
    }

    /**
     * Find attendance by enrollment
     */
    public function findByEnrollment(int $enrollmentId): array
    {
        $sql = "SELECT
                    sa.*,
                    ts.title as session_title, ts.session_date, ts.start_time, ts.end_time
                FROM session_attendance sa
                LEFT JOIN training_sessions ts ON sa.session_id = ts.id
                WHERE sa.enrollment_id = ? AND sa.deleted_at IS NULL
                ORDER BY ts.session_date DESC, ts.start_time DESC";

        return $this->db->fetchAll($sql, [$enrollmentId]);
    }

    /**
     * Create attendance record
     */
    public function create(array $data): int
    {
        // Set defaults
        if (!isset($data['status'])) {
            $data['status'] = 'absent';
        }
        if (!isset($data['created_at'])) {
            $data['created_at'] = date('Y-m-d H:i:s');
        }

        return $this->db->insert('session_attendance', $data);
    }

    /**
     * Update attendance record
     */
    public function update(int $id, array $data): bool
    {
        $data['updated_at'] = date('Y-m-d H:i:s');
        return $this->db->update('session_attendance', $data, 'id = ?', [$id]) > 0;
    }

    /**
     * Update attendance by session and user
     */
    public function updateBySessionAndUser(int $sessionId, int $userId, array $data): bool
    {
        $data['updated_at'] = date('Y-m-d H:i:s');
        return $this->db->update(
            'session_attendance',
            $data,
            'session_id = ? AND user_id = ?',
            [$sessionId, $userId]
        ) > 0;
    }

    /**
     * Delete attendance record (soft delete)
     */
    public function delete(int $id): bool
    {
        return $this->update($id, ['deleted_at' => date('Y-m-d H:i:s')]);
    }

    /**
     * Initialize attendance for a session (create records for all enrolled users)
     */
    public function initializeAttendanceForSession(int $sessionId): int
    {
        // Get course ID from session
        $sessionSql = "SELECT course_id FROM training_sessions WHERE id = ?";
        $session = $this->db->fetchOne($sessionSql, [$sessionId]);

        if (!$session) {
            return 0;
        }

        // Get all active enrollments for this course
        $enrollmentsSql = "SELECT e.id as enrollment_id, e.user_id
                           FROM enrollments e
                           WHERE e.course_id = ? AND e.status = 'active'";
        $enrollments = $this->db->fetchAll($enrollmentsSql, [$session['course_id']]);

        $count = 0;
        foreach ($enrollments as $enrollment) {
            // Check if attendance record already exists
            $existing = $this->findBySessionAndUser($sessionId, $enrollment['user_id']);

            if (!$existing) {
                $this->create([
                    'session_id' => $sessionId,
                    'user_id' => $enrollment['user_id'],
                    'enrollment_id' => $enrollment['enrollment_id'],
                    'status' => 'absent'
                ]);
                $count++;
            }
        }

        return $count;
    }

    /**
     * Bulk mark attendance
     */
    public function bulkMarkAttendance(array $attendanceData, int $markedBy): array
    {
        $results = [
            'success' => 0,
            'failed' => 0,
            'errors' => []
        ];

        foreach ($attendanceData as $data) {
            try {
                if (!isset($data['session_id']) || !isset($data['user_id'])) {
                    $results['failed']++;
                    $results['errors'][] = "Missing session_id or user_id";
                    continue;
                }

                $updateData = [
                    'status' => $data['status'] ?? 'absent',
                    'marked_by' => $markedBy,
                    'marked_at' => date('Y-m-d H:i:s')
                ];

                if (isset($data['notes'])) {
                    $updateData['notes'] = $data['notes'];
                }

                if (isset($data['check_in_time'])) {
                    $updateData['check_in_time'] = $data['check_in_time'];
                }

                if (isset($data['check_out_time'])) {
                    $updateData['check_out_time'] = $data['check_out_time'];
                }

                $success = $this->updateBySessionAndUser(
                    $data['session_id'],
                    $data['user_id'],
                    $updateData
                );

                if ($success) {
                    $results['success']++;
                } else {
                    $results['failed']++;
                    $results['errors'][] = "Failed to update attendance for user {$data['user_id']}";
                }

            } catch (\Exception $e) {
                $results['failed']++;
                $results['errors'][] = $e->getMessage();
            }
        }

        return $results;
    }

    /**
     * Mark all as present for a session
     */
    public function markAllPresent(int $sessionId, int $markedBy): int
    {
        $sql = "UPDATE session_attendance
                SET status = 'present',
                    marked_by = ?,
                    marked_at = ?,
                    check_in_time = ?,
                    updated_at = ?
                WHERE session_id = ? AND deleted_at IS NULL";

        $now = date('Y-m-d H:i:s');

        $this->db->query($sql, [
            $markedBy,
            $now,
            $now,
            $now,
            $sessionId
        ]);

        return $this->db->getConnection()->rowCount();
    }

    /**
     * Mark all as absent for a session
     */
    public function markAllAbsent(int $sessionId, int $markedBy): int
    {
        $sql = "UPDATE session_attendance
                SET status = 'absent',
                    marked_by = ?,
                    marked_at = ?,
                    updated_at = ?
                WHERE session_id = ? AND deleted_at IS NULL";

        $now = date('Y-m-d H:i:s');

        $this->db->query($sql, [
            $markedBy,
            $now,
            $now,
            $sessionId
        ]);

        return $this->db->getConnection()->rowCount();
    }

    /**
     * Get attendance statistics for a session
     */
    public function getAttendanceStatistics(int $sessionId): array
    {
        $sql = "SELECT
                    COUNT(*) as total,
                    SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) as present_count,
                    SUM(CASE WHEN status = 'absent' THEN 1 ELSE 0 END) as absent_count,
                    SUM(CASE WHEN status = 'late' THEN 1 ELSE 0 END) as late_count,
                    SUM(CASE WHEN status = 'excused' THEN 1 ELSE 0 END) as excused_count,
                    SUM(CASE WHEN marked_at IS NOT NULL THEN 1 ELSE 0 END) as marked_count
                FROM session_attendance
                WHERE session_id = ? AND deleted_at IS NULL";

        $result = $this->db->fetchOne($sql, [$sessionId]);
        return $result ?: [
            'total' => 0,
            'present_count' => 0,
            'absent_count' => 0,
            'late_count' => 0,
            'excused_count' => 0,
            'marked_count' => 0
        ];
    }

    /**
     * Get user attendance statistics (for a specific course or all courses)
     */
    public function getUserAttendanceStatistics(int $userId, int $courseId = null): array
    {
        $sql = "SELECT
                    COUNT(*) as total_sessions,
                    SUM(CASE WHEN sa.status = 'present' THEN 1 ELSE 0 END) as present_count,
                    SUM(CASE WHEN sa.status = 'absent' THEN 1 ELSE 0 END) as absent_count,
                    SUM(CASE WHEN sa.status = 'late' THEN 1 ELSE 0 END) as late_count,
                    SUM(CASE WHEN sa.status = 'excused' THEN 1 ELSE 0 END) as excused_count
                FROM session_attendance sa
                LEFT JOIN training_sessions ts ON sa.session_id = ts.id
                WHERE sa.user_id = ? AND sa.deleted_at IS NULL";

        $params = [$userId];

        if ($courseId !== null) {
            $sql .= " AND ts.course_id = ?";
            $params[] = $courseId;
        }

        $result = $this->db->fetchOne($sql, $params);
        return $result ?: [
            'total_sessions' => 0,
            'present_count' => 0,
            'absent_count' => 0,
            'late_count' => 0,
            'excused_count' => 0
        ];
    }

    /**
     * Get attendance rate for a user
     */
    public function getUserAttendanceRate(int $userId, int $courseId = null): float
    {
        $stats = $this->getUserAttendanceStatistics($userId, $courseId);

        if ($stats['total_sessions'] == 0) {
            return 0.0;
        }

        // Present + Late count as attended
        $attended = $stats['present_count'] + $stats['late_count'];

        return ($attended / $stats['total_sessions']) * 100;
    }

    /**
     * Check if user attendance record exists for a session
     */
    public function exists(int $sessionId, int $userId): bool
    {
        $sql = "SELECT COUNT(*) FROM session_attendance
                WHERE session_id = ? AND user_id = ? AND deleted_at IS NULL";
        $count = $this->db->fetchColumn($sql, [$sessionId, $userId]);
        return $count > 0;
    }

    /**
     * Count attendance records by filters
     */
    public function count(array $filters = []): int
    {
        $sql = "SELECT COUNT(*) FROM session_attendance WHERE deleted_at IS NULL";
        $params = [];

        if (isset($filters['session_id'])) {
            $sql .= " AND session_id = ?";
            $params[] = $filters['session_id'];
        }

        if (isset($filters['user_id'])) {
            $sql .= " AND user_id = ?";
            $params[] = $filters['user_id'];
        }

        if (isset($filters['status'])) {
            $sql .= " AND status = ?";
            $params[] = $filters['status'];
        }

        return (int) $this->db->fetchColumn($sql, $params);
    }
}
