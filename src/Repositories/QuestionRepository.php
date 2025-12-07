<?php

namespace App\Repositories;

use App\Core\Database;

/**
 * Question Repository
 *
 * Handles database operations for assessment questions
 */
class QuestionRepository
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    /**
     * Find question by ID
     */
    public function findById(int $id): ?array
    {
        $sql = "SELECT * FROM questions WHERE id = ?";
        $result = $this->db->fetchOne($sql, [$id]);
        return $result ?: null;
    }

    /**
     * Find all questions for an assessment
     */
    public function findByAssessmentId(int $assessmentId, bool $shuffled = false): array
    {
        $sql = "SELECT * FROM questions WHERE assessment_id = ?";

        if ($shuffled) {
            $sql .= " ORDER BY RAND()";
        } else {
            $sql .= " ORDER BY order_index ASC";
        }

        return $this->db->fetchAll($sql, [$assessmentId]);
    }

    /**
     * Find question with its options
     */
    public function findWithOptions(int $questionId): ?array
    {
        $question = $this->findById($questionId);
        if (!$question) {
            return null;
        }

        $sql = "SELECT * FROM question_options WHERE question_id = ? ORDER BY order_index ASC";
        $question['options'] = $this->db->fetchAll($sql, [$questionId]);

        return $question;
    }

    /**
     * Get all questions with options for an assessment
     */
    public function findByAssessmentWithOptions(int $assessmentId, bool $shuffled = false): array
    {
        $questions = $this->findByAssessmentId($assessmentId, $shuffled);

        foreach ($questions as &$question) {
            $sql = "SELECT * FROM question_options
                    WHERE question_id = ?
                    ORDER BY " . ($shuffled ? "RAND()" : "order_index ASC");
            $question['options'] = $this->db->fetchAll($sql, [$question['id']]);
        }

        return $questions;
    }

    /**
     * Create new question
     */
    public function create(array $data): int
    {
        // Get next order index if not provided
        if (!isset($data['order_index'])) {
            $sql = "SELECT MAX(order_index) as max_order FROM questions WHERE assessment_id = ?";
            $result = $this->db->fetchOne($sql, [$data['assessment_id']]);
            $data['order_index'] = ($result['max_order'] ?? -1) + 1;
        }

        if (!isset($data['created_at'])) {
            $data['created_at'] = date('Y-m-d H:i:s');
        }
        if (!isset($data['updated_at'])) {
            $data['updated_at'] = date('Y-m-d H:i:s');
        }

        // Convert settings array to JSON if needed
        if (isset($data['settings']) && is_array($data['settings'])) {
            $data['settings'] = json_encode($data['settings']);
        }

        return $this->db->insert('questions', $data);
    }

    /**
     * Update question
     */
    public function update(int $id, array $data): bool
    {
        $data['updated_at'] = date('Y-m-d H:i:s');

        // Convert settings array to JSON if needed
        if (isset($data['settings']) && is_array($data['settings'])) {
            $data['settings'] = json_encode($data['settings']);
        }

        return $this->db->update('questions', $data, 'id = ?', [$id]) > 0;
    }

    /**
     * Delete question
     */
    public function delete(int $id): bool
    {
        $sql = "DELETE FROM questions WHERE id = ?";
        $this->db->query($sql, [$id]);
        return true;
    }

    /**
     * Reorder questions in an assessment
     */
    public function reorder(int $assessmentId, array $questionIds): bool
    {
        foreach ($questionIds as $index => $questionId) {
            $this->update((int)$questionId, ['order_index' => $index]);
        }
        return true;
    }

    /**
     * Clone/duplicate a question
     */
    public function cloneQuestion(int $questionId, int $targetAssessmentId): int
    {
        $original = $this->findWithOptions($questionId);
        if (!$original) {
            throw new \Exception('Question not found');
        }

        // Remove ID and update assessment_id
        unset($original['id']);
        $original['assessment_id'] = $targetAssessmentId;

        // Store options separately
        $options = $original['options'];
        unset($original['options']);

        // Create new question
        $newQuestionId = $this->create($original);

        // Clone options
        foreach ($options as $option) {
            unset($option['id']);
            $option['question_id'] = $newQuestionId;
            $this->db->insert('question_options', $option);
        }

        return $newQuestionId;
    }

    /**
     * Calculate total points for an assessment
     */
    public function calculateTotalPoints(int $assessmentId): float
    {
        $sql = "SELECT COALESCE(SUM(points), 0) as total FROM questions WHERE assessment_id = ?";
        $result = $this->db->fetchOne($sql, [$assessmentId]);
        return (float)$result['total'];
    }

    /**
     * Count questions in assessment
     */
    public function count(int $assessmentId): int
    {
        $sql = "SELECT COUNT(*) FROM questions WHERE assessment_id = ?";
        return (int) $this->db->fetchColumn($sql, [$assessmentId]);
    }

    /**
     * Get questions by type
     */
    public function findByType(int $assessmentId, string $type): array
    {
        $sql = "SELECT * FROM questions WHERE assessment_id = ? AND type = ? ORDER BY order_index ASC";
        return $this->db->fetchAll($sql, [$assessmentId, $type]);
    }
}
