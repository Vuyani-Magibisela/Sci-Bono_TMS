<?php

namespace App\Repositories;

use App\Core\Database;

/**
 * Assessment Submission Repository
 *
 * Handles database operations for student assessment attempts
 */
class AssessmentSubmissionRepository
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    /**
     * Find submission by ID
     */
    public function findById(int $id): ?array
    {
        $sql = "SELECT s.*,
                       a.title as assessment_title,
                       a.duration_minutes,
                       a.pass_percentage,
                       u.first_name,
                       u.last_name,
                       u.email
                FROM assessment_submissions s
                INNER JOIN assessments a ON s.assessment_id = a.id
                INNER JOIN users u ON s.user_id = u.id
                WHERE s.id = ?";
        $result = $this->db->fetchOne($sql, [$id]);
        return $result ?: null;
    }

    /**
     * Find current attempt for a user and assessment
     */
    public function findCurrentAttempt(int $userId, int $assessmentId): ?array
    {
        $sql = "SELECT * FROM assessment_submissions
                WHERE user_id = ? AND assessment_id = ?
                  AND status IN ('not_started', 'in_progress')
                ORDER BY created_at DESC
                LIMIT 1";
        $result = $this->db->fetchOne($sql, [$userId, $assessmentId]);
        return $result ?: null;
    }

    /**
     * Find all submissions for a user and assessment
     */
    public function findByUserAndAssessment(int $userId, int $assessmentId): array
    {
        $sql = "SELECT * FROM assessment_submissions
                WHERE user_id = ? AND assessment_id = ?
                ORDER BY attempt_number DESC";
        return $this->db->fetchAll($sql, [$userId, $assessmentId]);
    }

    /**
     * Get attempt count for user on an assessment
     */
    public function getAttemptCount(int $userId, int $assessmentId): int
    {
        $sql = "SELECT COUNT(*) FROM assessment_submissions
                WHERE user_id = ? AND assessment_id = ?
                  AND status != 'not_started'";
        return (int) $this->db->fetchColumn($sql, [$userId, $assessmentId]);
    }

    /**
     * Find all submissions for an assessment
     */
    public function findByAssessmentId(int $assessmentId, array $filters = []): array
    {
        $sql = "SELECT s.*,
                       u.first_name,
                       u.last_name,
                       u.email
                FROM assessment_submissions s
                INNER JOIN users u ON s.user_id = u.id
                WHERE s.assessment_id = ?";
        $params = [$assessmentId];

        if (isset($filters['status'])) {
            $sql .= " AND s.status = ?";
            $params[] = $filters['status'];
        }

        if (isset($filters['passed'])) {
            $sql .= " AND s.passed = ?";
            $params[] = $filters['passed'] ? 1 : 0;
        }

        if (isset($filters['needs_grading']) && $filters['needs_grading']) {
            $sql .= " AND s.status = 'submitted' AND s.graded_at IS NULL";
        }

        $sql .= " ORDER BY s.submitted_at DESC";

        return $this->db->fetchAll($sql, $params);
    }

    /**
     * Find submissions pending grading
     */
    public function getPendingGrading(int $assessmentId = null): array
    {
        $sql = "SELECT s.*,
                       a.title as assessment_title,
                       a.course_id,
                       c.title as course_title,
                       u.first_name,
                       u.last_name,
                       u.email
                FROM assessment_submissions s
                INNER JOIN assessments a ON s.assessment_id = a.id
                INNER JOIN courses c ON a.course_id = c.id
                INNER JOIN users u ON s.user_id = u.id
                WHERE s.status = 'submitted' AND s.graded_at IS NULL";
        $params = [];

        if ($assessmentId !== null) {
            $sql .= " AND s.assessment_id = ?";
            $params[] = $assessmentId;
        }

        $sql .= " ORDER BY s.submitted_at ASC";

        return $this->db->fetchAll($sql, $params);
    }

    /**
     * Get highest score for a user on an assessment
     */
    public function getHighestScore(int $userId, int $assessmentId): ?float
    {
        $sql = "SELECT MAX(percentage) FROM assessment_submissions
                WHERE user_id = ? AND assessment_id = ?
                  AND status = 'graded'";
        $result = $this->db->fetchColumn($sql, [$userId, $assessmentId]);
        return $result !== null ? (float) $result : null;
    }

    /**
     * Get latest score for a user on an assessment
     */
    public function getLatestScore(int $userId, int $assessmentId): ?array
    {
        $sql = "SELECT * FROM assessment_submissions
                WHERE user_id = ? AND assessment_id = ?
                  AND status = 'graded'
                ORDER BY submitted_at DESC
                LIMIT 1";
        $result = $this->db->fetchOne($sql, [$userId, $assessmentId]);
        return $result ?: null;
    }

    /**
     * Create new submission
     */
    public function create(array $data): int
    {
        if (!isset($data['created_at'])) {
            $data['created_at'] = date('Y-m-d H:i:s');
        }
        if (!isset($data['updated_at'])) {
            $data['updated_at'] = date('Y-m-d H:i:s');
        }

        return $this->db->insert('assessment_submissions', $data);
    }

    /**
     * Update submission
     */
    public function update(int $id, array $data): bool
    {
        $data['updated_at'] = date('Y-m-d H:i:s');
        return $this->db->update('assessment_submissions', $data, 'id = ?', [$id]) > 0;
    }

    /**
     * Mark submission as started
     */
    public function markStarted(int $id): bool
    {
        return $this->update($id, [
            'status' => 'in_progress',
            'started_at' => date('Y-m-d H:i:s')
        ]);
    }

    /**
     * Mark submission as submitted
     */
    public function markSubmitted(int $id): bool
    {
        return $this->update($id, [
            'status' => 'submitted',
            'submitted_at' => date('Y-m-d H:i:s')
        ]);
    }

    /**
     * Mark submission as graded
     */
    public function markGraded(int $id, float $scoreEarned, float $totalPoints): bool
    {
        $percentage = $totalPoints > 0 ? ($scoreEarned / $totalPoints) * 100 : 0;

        return $this->update($id, [
            'status' => 'graded',
            'score_earned' => $scoreEarned,
            'total_points' => $totalPoints,
            'percentage' => $percentage,
            'graded_at' => date('Y-m-d H:i:s')
        ]);
    }

    /**
     * Update submission score and pass status
     */
    public function updateScore(int $id, float $scoreEarned, float $totalPoints, float $passPercentage): bool
    {
        $percentage = $totalPoints > 0 ? ($scoreEarned / $totalPoints) * 100 : 0;
        $passed = $percentage >= $passPercentage;

        return $this->update($id, [
            'score_earned' => $scoreEarned,
            'total_points' => $totalPoints,
            'percentage' => $percentage,
            'passed' => $passed ? 1 : 0
        ]);
    }

    /**
     * Update time spent on submission
     */
    public function updateTimeSpent(int $id, int $seconds): bool
    {
        return $this->update($id, ['time_spent_seconds' => $seconds]);
    }

    /**
     * Get submission statistics for an assessment
     */
    public function getStatistics(int $assessmentId): array
    {
        $sql = "SELECT
                    COUNT(*) as total_submissions,
                    COUNT(CASE WHEN status = 'submitted' AND graded_at IS NULL THEN 1 END) as pending_grading,
                    COUNT(CASE WHEN status = 'graded' THEN 1 END) as graded,
                    COUNT(CASE WHEN status = 'in_progress' THEN 1 END) as in_progress,
                    AVG(CASE WHEN percentage IS NOT NULL THEN percentage ELSE NULL END) as avg_percentage,
                    MAX(percentage) as max_percentage,
                    MIN(percentage) as min_percentage,
                    COUNT(CASE WHEN passed = 1 THEN 1 END) as passed_count,
                    COUNT(CASE WHEN passed = 0 THEN 1 END) as failed_count,
                    AVG(time_spent_seconds) as avg_time_spent
                FROM assessment_submissions
                WHERE assessment_id = ?";
        $result = $this->db->fetchOne($sql, [$assessmentId]);
        return $result ?: [];
    }

    /**
     * Get user submission history across all assessments
     */
    public function getUserHistory(int $userId, int $courseId = null): array
    {
        $sql = "SELECT s.*,
                       a.title as assessment_title,
                       a.type as assessment_type,
                       c.title as course_title
                FROM assessment_submissions s
                INNER JOIN assessments a ON s.assessment_id = a.id
                INNER JOIN courses c ON a.course_id = c.id
                WHERE s.user_id = ? AND s.status != 'not_started'";
        $params = [$userId];

        if ($courseId !== null) {
            $sql .= " AND a.course_id = ?";
            $params[] = $courseId;
        }

        $sql .= " ORDER BY s.submitted_at DESC";

        return $this->db->fetchAll($sql, $params);
    }

    /**
     * Delete submission (hard delete)
     */
    public function delete(int $id): bool
    {
        $sql = "DELETE FROM assessment_submissions WHERE id = ?";
        $this->db->query($sql, [$id]);
        return true;
    }

    /**
     * Check if time limit exceeded
     */
    public function isTimeLimitExceeded(int $id): bool
    {
        $submission = $this->findById($id);
        if (!$submission || !$submission['duration_minutes'] || !$submission['started_at']) {
            return false;
        }

        $elapsed = time() - strtotime($submission['started_at']);
        $limit = $submission['duration_minutes'] * 60;

        return $elapsed > $limit;
    }

    /**
     * Get next attempt number for a user on an assessment
     */
    public function getNextAttemptNumber(int $userId, int $assessmentId): int
    {
        $sql = "SELECT MAX(attempt_number) FROM assessment_submissions
                WHERE user_id = ? AND assessment_id = ?";
        $result = $this->db->fetchColumn($sql, [$userId, $assessmentId]);
        return ((int) $result) + 1;
    }

    /**
     * Count submissions by status
     */
    public function countByStatus(int $assessmentId = null): array
    {
        $sql = "SELECT status, COUNT(*) as count
                FROM assessment_submissions";
        $params = [];

        if ($assessmentId !== null) {
            $sql .= " WHERE assessment_id = ?";
            $params[] = $assessmentId;
        }

        $sql .= " GROUP BY status";

        $results = $this->db->fetchAll($sql, $params);

        // Convert to associative array
        $counts = [];
        foreach ($results as $row) {
            $counts[$row['status']] = (int) $row['count'];
        }

        return $counts;
    }
}
