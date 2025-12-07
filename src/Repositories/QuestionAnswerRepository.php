<?php

namespace App\Repositories;

use App\Core\Database;

/**
 * Question Answer Repository
 *
 * Handles database operations for student answers to assessment questions
 */
class QuestionAnswerRepository
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    /**
     * Find answer by ID
     */
    public function findById(int $id): ?array
    {
        $sql = "SELECT * FROM question_answers WHERE id = ?";
        $result = $this->db->fetchOne($sql, [$id]);
        return $result ?: null;
    }

    /**
     * Find answer for a specific question in a submission
     */
    public function findBySubmissionAndQuestion(int $submissionId, int $questionId): ?array
    {
        $sql = "SELECT * FROM question_answers
                WHERE submission_id = ? AND question_id = ?";
        $result = $this->db->fetchOne($sql, [$submissionId, $questionId]);
        return $result ?: null;
    }

    /**
     * Find all answers for a submission
     */
    public function findBySubmissionId(int $submissionId): array
    {
        $sql = "SELECT qa.*,
                       q.question_text,
                       q.type as question_type,
                       q.points as question_points
                FROM question_answers qa
                INNER JOIN questions q ON qa.question_id = q.id
                WHERE qa.submission_id = ?
                ORDER BY q.order_index ASC";
        return $this->db->fetchAll($sql, [$submissionId]);
    }

    /**
     * Find answers with full question details
     */
    public function findBySubmissionWithQuestions(int $submissionId): array
    {
        $sql = "SELECT qa.*,
                       q.question_text,
                       q.question_image,
                       q.type as question_type,
                       q.points as question_points,
                       q.explanation
                FROM question_answers qa
                INNER JOIN questions q ON qa.question_id = q.id
                WHERE qa.submission_id = ?
                ORDER BY q.order_index ASC";

        $answers = $this->db->fetchAll($sql, [$submissionId]);

        // Load options for each question
        foreach ($answers as &$answer) {
            $sql = "SELECT * FROM question_options
                    WHERE question_id = ?
                    ORDER BY order_index ASC";
            $answer['options'] = $this->db->fetchAll($sql, [$answer['question_id']]);
        }

        return $answers;
    }

    /**
     * Create new answer
     */
    public function create(array $data): int
    {
        // Convert arrays to JSON
        if (isset($data['selected_option_ids']) && is_array($data['selected_option_ids'])) {
            $data['selected_option_ids'] = json_encode($data['selected_option_ids']);
        }
        if (isset($data['matching_pairs']) && is_array($data['matching_pairs'])) {
            $data['matching_pairs'] = json_encode($data['matching_pairs']);
        }

        if (!isset($data['created_at'])) {
            $data['created_at'] = date('Y-m-d H:i:s');
        }
        if (!isset($data['updated_at'])) {
            $data['updated_at'] = date('Y-m-d H:i:s');
        }

        return $this->db->insert('question_answers', $data);
    }

    /**
     * Update answer
     */
    public function update(int $id, array $data): bool
    {
        // Convert arrays to JSON
        if (isset($data['selected_option_ids']) && is_array($data['selected_option_ids'])) {
            $data['selected_option_ids'] = json_encode($data['selected_option_ids']);
        }
        if (isset($data['matching_pairs']) && is_array($data['matching_pairs'])) {
            $data['matching_pairs'] = json_encode($data['matching_pairs']);
        }

        $data['updated_at'] = date('Y-m-d H:i:s');
        return $this->db->update('question_answers', $data, 'id = ?', [$id]) > 0;
    }

    /**
     * Save or update answer (upsert)
     */
    public function saveAnswer(int $submissionId, int $questionId, array $answerData): int
    {
        $existing = $this->findBySubmissionAndQuestion($submissionId, $questionId);

        $answerData['submission_id'] = $submissionId;
        $answerData['question_id'] = $questionId;

        if ($existing) {
            $this->update($existing['id'], $answerData);
            return $existing['id'];
        } else {
            return $this->create($answerData);
        }
    }

    /**
     * Bulk save answers for a submission
     */
    public function bulkSaveAnswers(int $submissionId, array $answers): void
    {
        foreach ($answers as $questionId => $answerData) {
            $this->saveAnswer($submissionId, (int)$questionId, $answerData);
        }
    }

    /**
     * Update answer grading
     */
    public function updateGrading(int $id, bool $isCorrect, float $pointsEarned, ?string $feedback = null): bool
    {
        $data = [
            'is_correct' => $isCorrect ? 1 : 0,
            'points_earned' => $pointsEarned,
            'graded_at' => date('Y-m-d H:i:s')
        ];

        if ($feedback !== null) {
            $data['instructor_feedback'] = $feedback;
        }

        return $this->update($id, $data);
    }

    /**
     * Bulk update grading for multiple answers
     */
    public function bulkUpdateGrading(array $gradingData): bool
    {
        foreach ($gradingData as $answerId => $grading) {
            $this->updateGrading(
                (int)$answerId,
                $grading['is_correct'],
                $grading['points_earned'],
                $grading['feedback'] ?? null
            );
        }
        return true;
    }

    /**
     * Delete answer
     */
    public function delete(int $id): bool
    {
        $sql = "DELETE FROM question_answers WHERE id = ?";
        $this->db->query($sql, [$id]);
        return true;
    }

    /**
     * Delete all answers for a submission
     */
    public function deleteBySubmissionId(int $submissionId): bool
    {
        $sql = "DELETE FROM question_answers WHERE submission_id = ?";
        $this->db->query($sql, [$submissionId]);
        return true;
    }

    /**
     * Calculate total score for a submission
     */
    public function calculateScore(int $submissionId): array
    {
        $sql = "SELECT
                    COUNT(*) as total_questions,
                    COUNT(CASE WHEN is_correct = 1 THEN 1 END) as correct_count,
                    SUM(points_earned) as score_earned,
                    SUM(q.points) as total_points
                FROM question_answers qa
                INNER JOIN questions q ON qa.question_id = q.id
                WHERE qa.submission_id = ?";

        $result = $this->db->fetchOne($sql, [$submissionId]);

        return [
            'total_questions' => (int) ($result['total_questions'] ?? 0),
            'correct_count' => (int) ($result['correct_count'] ?? 0),
            'score_earned' => (float) ($result['score_earned'] ?? 0),
            'total_points' => (float) ($result['total_points'] ?? 0),
            'percentage' => $result['total_points'] > 0
                ? ($result['score_earned'] / $result['total_points']) * 100
                : 0
        ];
    }

    /**
     * Get answers needing manual grading for a submission
     */
    public function getUngraded(int $submissionId): array
    {
        $sql = "SELECT qa.*,
                       q.question_text,
                       q.type as question_type,
                       q.points as question_points
                FROM question_answers qa
                INNER JOIN questions q ON qa.question_id = q.id
                WHERE qa.submission_id = ?
                  AND qa.graded_at IS NULL
                ORDER BY q.order_index ASC";
        return $this->db->fetchAll($sql, [$submissionId]);
    }

    /**
     * Check if all answers are graded for a submission
     */
    public function allGraded(int $submissionId): bool
    {
        $sql = "SELECT COUNT(*) FROM question_answers
                WHERE submission_id = ? AND graded_at IS NULL";
        $ungradedCount = (int) $this->db->fetchColumn($sql, [$submissionId]);
        return $ungradedCount === 0;
    }

    /**
     * Get answer statistics for a question across all submissions
     */
    public function getQuestionStatistics(int $questionId): array
    {
        $sql = "SELECT
                    COUNT(*) as total_answers,
                    COUNT(CASE WHEN is_correct = 1 THEN 1 END) as correct_count,
                    AVG(points_earned) as avg_points,
                    MIN(points_earned) as min_points,
                    MAX(points_earned) as max_points
                FROM question_answers
                WHERE question_id = ? AND graded_at IS NOT NULL";

        $result = $this->db->fetchOne($sql, [$questionId]);

        return [
            'total_answers' => (int) ($result['total_answers'] ?? 0),
            'correct_count' => (int) ($result['correct_count'] ?? 0),
            'avg_points' => (float) ($result['avg_points'] ?? 0),
            'min_points' => (float) ($result['min_points'] ?? 0),
            'max_points' => (float) ($result['max_points'] ?? 0),
            'success_rate' => $result['total_answers'] > 0
                ? ($result['correct_count'] / $result['total_answers']) * 100
                : 0
        ];
    }

    /**
     * Get selected option distribution for a multiple choice question
     */
    public function getOptionDistribution(int $questionId): array
    {
        $sql = "SELECT selected_option_ids FROM question_answers
                WHERE question_id = ?
                  AND selected_option_ids IS NOT NULL";

        $answers = $this->db->fetchAll($sql, [$questionId]);

        // Count selections for each option
        $distribution = [];
        foreach ($answers as $answer) {
            $selectedIds = json_decode($answer['selected_option_ids'], true) ?? [];
            foreach ($selectedIds as $optionId) {
                if (!isset($distribution[$optionId])) {
                    $distribution[$optionId] = 0;
                }
                $distribution[$optionId]++;
            }
        }

        return $distribution;
    }

    /**
     * Check if answer exists
     */
    public function exists(int $submissionId, int $questionId): bool
    {
        $sql = "SELECT COUNT(*) FROM question_answers
                WHERE submission_id = ? AND question_id = ?";
        $count = (int) $this->db->fetchColumn($sql, [$submissionId, $questionId]);
        return $count > 0;
    }

    /**
     * Count answers for a submission
     */
    public function count(int $submissionId): int
    {
        $sql = "SELECT COUNT(*) FROM question_answers WHERE submission_id = ?";
        return (int) $this->db->fetchColumn($sql, [$submissionId]);
    }
}
