<?php

namespace App\Repositories;

use App\Core\Database;

/**
 * Question Option Repository
 *
 * Handles database operations for question options (answer choices)
 */
class QuestionOptionRepository
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    /**
     * Find option by ID
     */
    public function findById(int $id): ?array
    {
        $sql = "SELECT * FROM question_options WHERE id = ?";
        $result = $this->db->fetchOne($sql, [$id]);
        return $result ?: null;
    }

    /**
     * Find all options for a question
     */
    public function findByQuestionId(int $questionId): array
    {
        $sql = "SELECT * FROM question_options WHERE question_id = ? ORDER BY order_index ASC";
        return $this->db->fetchAll($sql, [$questionId]);
    }

    /**
     * Create new option
     */
    public function create(array $data): int
    {
        // Get next order index if not provided
        if (!isset($data['order_index'])) {
            $sql = "SELECT MAX(order_index) as max_order FROM question_options WHERE question_id = ?";
            $result = $this->db->fetchOne($sql, [$data['question_id']]);
            $data['order_index'] = ($result['max_order'] ?? -1) + 1;
        }

        if (!isset($data['created_at'])) {
            $data['created_at'] = date('Y-m-d H:i:s');
        }
        if (!isset($data['updated_at'])) {
            $data['updated_at'] = date('Y-m-d H:i:s');
        }

        return $this->db->insert('question_options', $data);
    }

    /**
     * Bulk create options
     */
    public function bulkCreate(int $questionId, array $options): void
    {
        foreach ($options as $index => $option) {
            $option['question_id'] = $questionId;
            $option['order_index'] = $index;
            $this->create($option);
        }
    }

    /**
     * Update option
     */
    public function update(int $id, array $data): bool
    {
        $data['updated_at'] = date('Y-m-d H:i:s');
        return $this->db->update('question_options', $data, 'id = ?', [$id]) > 0;
    }

    /**
     * Delete option
     */
    public function delete(int $id): bool
    {
        $sql = "DELETE FROM question_options WHERE id = ?";
        $this->db->query($sql, [$id]);
        return true;
    }

    /**
     * Delete all options for a question
     */
    public function deleteByQuestionId(int $questionId): bool
    {
        $sql = "DELETE FROM question_options WHERE question_id = ?";
        $this->db->query($sql, [$questionId]);
        return true;
    }

    /**
     * Get correct options for a question
     */
    public function getCorrectOptions(int $questionId): array
    {
        $sql = "SELECT * FROM question_options WHERE question_id = ? AND is_correct = 1";
        return $this->db->fetchAll($sql, [$questionId]);
    }

    /**
     * Count options for a question
     */
    public function count(int $questionId): int
    {
        $sql = "SELECT COUNT(*) FROM question_options WHERE question_id = ?";
        return (int) $this->db->fetchColumn($sql, [$questionId]);
    }
}
