<?php

namespace App\Repositories;

use App\Core\Database;

/**
 * Session Reminder Repository
 *
 * Handles database operations for session reminder queue
 */
class SessionReminderRepository
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    /**
     * Find reminder by ID
     */
    public function findById(int $id): ?array
    {
        $sql = "SELECT
                    sr.*,
                    ts.title as session_title, ts.session_date, ts.start_time, ts.type as session_type,
                    u.first_name, u.last_name, u.email
                FROM session_reminders sr
                LEFT JOIN training_sessions ts ON sr.session_id = ts.id
                LEFT JOIN users u ON sr.user_id = u.id
                WHERE sr.id = ?";

        $result = $this->db->fetchOne($sql, [$id]);
        return $result ?: null;
    }

    /**
     * Find reminders by session ID
     */
    public function findBySession(int $sessionId): array
    {
        $sql = "SELECT
                    sr.*,
                    u.first_name, u.last_name, u.email
                FROM session_reminders sr
                LEFT JOIN users u ON sr.user_id = u.id
                WHERE sr.session_id = ?
                ORDER BY sr.scheduled_for ASC";

        return $this->db->fetchAll($sql, [$sessionId]);
    }

    /**
     * Find reminders by user ID
     */
    public function findByUser(int $userId, string $status = null): array
    {
        $sql = "SELECT
                    sr.*,
                    ts.title as session_title, ts.session_date, ts.start_time
                FROM session_reminders sr
                LEFT JOIN training_sessions ts ON sr.session_id = ts.id
                WHERE sr.user_id = ?";

        $params = [$userId];

        if ($status !== null) {
            $sql .= " AND sr.status = ?";
            $params[] = $status;
        }

        $sql .= " ORDER BY sr.scheduled_for ASC";

        return $this->db->fetchAll($sql, $params);
    }

    /**
     * Get pending reminders (scheduled for now or earlier)
     */
    public function getPendingReminders(string $currentTime = null): array
    {
        if ($currentTime === null) {
            $currentTime = date('Y-m-d H:i:s');
        }

        $sql = "SELECT
                    sr.*,
                    ts.title as session_title, ts.session_date, ts.start_time, ts.end_time,
                    ts.type as session_type, ts.location, ts.meeting_link, ts.meeting_id, ts.meeting_password,
                    c.title as course_title,
                    u.first_name, u.last_name, u.email
                FROM session_reminders sr
                INNER JOIN training_sessions ts ON sr.session_id = ts.id
                INNER JOIN courses c ON ts.course_id = c.id
                INNER JOIN users u ON sr.user_id = u.id
                WHERE sr.status = 'pending'
                AND sr.scheduled_for <= ?
                AND sr.attempts < 3
                AND ts.status IN ('scheduled', 'in_progress')
                AND ts.deleted_at IS NULL
                ORDER BY sr.scheduled_for ASC
                LIMIT 100";

        return $this->db->fetchAll($sql, [$currentTime]);
    }

    /**
     * Create reminder
     */
    public function create(array $data): int
    {
        if (!isset($data['status'])) {
            $data['status'] = 'pending';
        }
        if (!isset($data['attempts'])) {
            $data['attempts'] = 0;
        }
        if (!isset($data['created_at'])) {
            $data['created_at'] = date('Y-m-d H:i:s');
        }

        return $this->db->insert('session_reminders', $data);
    }

    /**
     * Update reminder
     */
    public function update(int $id, array $data): bool
    {
        $data['updated_at'] = date('Y-m-d H:i:s');
        return $this->db->update('session_reminders', $data, 'id = ?', [$id]) > 0;
    }

    /**
     * Mark reminder as sent
     */
    public function markAsSent(int $id): bool
    {
        return $this->update($id, [
            'status' => 'sent',
            'sent_at' => date('Y-m-d H:i:s')
        ]);
    }

    /**
     * Mark reminder as failed
     */
    public function markAsFailed(int $id, string $errorMessage): bool
    {
        $reminder = $this->findById($id);

        if (!$reminder) {
            return false;
        }

        $attempts = ($reminder['attempts'] ?? 0) + 1;

        return $this->update($id, [
            'status' => 'failed',
            'attempts' => $attempts,
            'error_message' => $errorMessage
        ]);
    }

    /**
     * Increment attempt count
     */
    public function incrementAttempts(int $id): bool
    {
        $sql = "UPDATE session_reminders
                SET attempts = attempts + 1,
                    updated_at = ?
                WHERE id = ?";

        $this->db->query($sql, [date('Y-m-d H:i:s'), $id]);
        return true;
    }

    /**
     * Cancel all reminders for a session
     */
    public function cancelRemindersBySession(int $sessionId): int
    {
        $sql = "UPDATE session_reminders
                SET status = 'cancelled',
                    updated_at = ?
                WHERE session_id = ?
                AND status = 'pending'";

        $this->db->query($sql, [date('Y-m-d H:i:s'), $sessionId]);
        return $this->db->getConnection()->rowCount();
    }

    /**
     * Cancel specific reminder
     */
    public function cancelReminder(int $id): bool
    {
        return $this->update($id, ['status' => 'cancelled']);
    }

    /**
     * Check if reminder exists for session, user, and type
     */
    public function exists(int $sessionId, int $userId, string $reminderType): bool
    {
        $sql = "SELECT COUNT(*) FROM session_reminders
                WHERE session_id = ? AND user_id = ? AND reminder_type = ?";
        $count = $this->db->fetchColumn($sql, [$sessionId, $userId, $reminderType]);
        return $count > 0;
    }

    /**
     * Delete old reminders (cleanup)
     */
    public function deleteOldReminders(int $daysOld = 30): int
    {
        $cutoffDate = date('Y-m-d H:i:s', strtotime("-$daysOld days"));

        $sql = "DELETE FROM session_reminders
                WHERE status IN ('sent', 'cancelled')
                AND (sent_at < ? OR updated_at < ?)";

        $this->db->query($sql, [$cutoffDate, $cutoffDate]);
        return $this->db->getConnection()->rowCount();
    }

    /**
     * Get reminder statistics
     */
    public function getReminderStatistics(int $sessionId = null): array
    {
        $sql = "SELECT
                    COUNT(*) as total,
                    SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_count,
                    SUM(CASE WHEN status = 'sent' THEN 1 ELSE 0 END) as sent_count,
                    SUM(CASE WHEN status = 'failed' THEN 1 ELSE 0 END) as failed_count,
                    SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled_count
                FROM session_reminders";

        $params = [];

        if ($sessionId !== null) {
            $sql .= " WHERE session_id = ?";
            $params[] = $sessionId;
        }

        $result = $this->db->fetchOne($sql, $params);
        return $result ?: [
            'total' => 0,
            'pending_count' => 0,
            'sent_count' => 0,
            'failed_count' => 0,
            'cancelled_count' => 0
        ];
    }

    /**
     * Get failed reminders for retry
     */
    public function getFailedRemindersForRetry(): array
    {
        $sql = "SELECT
                    sr.*,
                    ts.title as session_title, ts.session_date, ts.start_time,
                    u.first_name, u.last_name, u.email
                FROM session_reminders sr
                INNER JOIN training_sessions ts ON sr.session_id = ts.id
                INNER JOIN users u ON sr.user_id = u.id
                WHERE sr.status = 'failed'
                AND sr.attempts < 3
                AND ts.session_date >= CURDATE()
                AND ts.status IN ('scheduled', 'in_progress')
                AND ts.deleted_at IS NULL
                ORDER BY sr.scheduled_for ASC
                LIMIT 50";

        return $this->db->fetchAll($sql, []);
    }

    /**
     * Reset reminder for retry
     */
    public function resetForRetry(int $id): bool
    {
        return $this->update($id, [
            'status' => 'pending',
            'error_message' => null
        ]);
    }

    /**
     * Count reminders by filters
     */
    public function count(array $filters = []): int
    {
        $sql = "SELECT COUNT(*) FROM session_reminders WHERE 1=1";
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

        if (isset($filters['reminder_type'])) {
            $sql .= " AND reminder_type = ?";
            $params[] = $filters['reminder_type'];
        }

        return (int) $this->db->fetchColumn($sql, $params);
    }
}
