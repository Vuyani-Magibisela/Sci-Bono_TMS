<?php

namespace App\Repositories;

use App\Core\Database;

/**
 * Question Bank Repository
 *
 * Handles database operations for the reusable question library
 */
class QuestionBankRepository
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
        $sql = "SELECT qb.*,
                       c.title as course_title,
                       u.first_name as creator_first_name,
                       u.last_name as creator_last_name
                FROM question_bank qb
                LEFT JOIN courses c ON qb.course_id = c.id
                LEFT JOIN users u ON qb.created_by = u.id
                WHERE qb.id = ? AND qb.deleted_at IS NULL";
        $result = $this->db->fetchOne($sql, [$id]);
        return $result ?: null;
    }

    /**
     * Find question with options
     */
    public function findWithOptions(int $id): ?array
    {
        $question = $this->findById($id);
        if (!$question) {
            return null;
        }

        $sql = "SELECT * FROM question_bank_options
                WHERE question_bank_id = ?
                ORDER BY order_index ASC";
        $question['options'] = $this->db->fetchAll($sql, [$id]);

        return $question;
    }

    /**
     * Find all questions for a course
     */
    public function findByCourseId(int $courseId, array $filters = []): array
    {
        $sql = "SELECT qb.*,
                       u.first_name as creator_first_name,
                       u.last_name as creator_last_name
                FROM question_bank qb
                LEFT JOIN users u ON qb.created_by = u.id
                WHERE qb.course_id = ? AND qb.deleted_at IS NULL";
        $params = [$courseId];

        if (isset($filters['type'])) {
            $sql .= " AND qb.type = ?";
            $params[] = $filters['type'];
        }

        if (isset($filters['category'])) {
            $sql .= " AND qb.category = ?";
            $params[] = $filters['category'];
        }

        if (isset($filters['difficulty'])) {
            $sql .= " AND qb.difficulty = ?";
            $params[] = $filters['difficulty'];
        }

        if (isset($filters['search'])) {
            $sql .= " AND (qb.question_text LIKE ? OR qb.category LIKE ?)";
            $searchTerm = '%' . $filters['search'] . '%';
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }

        $sql .= " ORDER BY qb.created_at DESC";

        return $this->db->fetchAll($sql, $params);
    }

    /**
     * Find questions by type
     */
    public function findByType(int $courseId, string $type): array
    {
        $sql = "SELECT * FROM question_bank
                WHERE course_id = ? AND type = ? AND deleted_at IS NULL
                ORDER BY created_at DESC";
        return $this->db->fetchAll($sql, [$courseId, $type]);
    }

    /**
     * Find questions by category
     */
    public function findByCategory(int $courseId, string $category): array
    {
        $sql = "SELECT * FROM question_bank
                WHERE course_id = ? AND category = ? AND deleted_at IS NULL
                ORDER BY created_at DESC";
        return $this->db->fetchAll($sql, [$courseId, $category]);
    }

    /**
     * Find questions by difficulty
     */
    public function findByDifficulty(int $courseId, string $difficulty): array
    {
        $sql = "SELECT * FROM question_bank
                WHERE course_id = ? AND difficulty = ? AND deleted_at IS NULL
                ORDER BY created_at DESC";
        return $this->db->fetchAll($sql, [$courseId, $difficulty]);
    }

    /**
     * Search questions by tag
     */
    public function findByTag(int $courseId, string $tag): array
    {
        $sql = "SELECT * FROM question_bank
                WHERE course_id = ?
                  AND deleted_at IS NULL
                  AND JSON_CONTAINS(tags, ?)
                ORDER BY created_at DESC";
        return $this->db->fetchAll($sql, [$courseId, json_encode($tag)]);
    }

    /**
     * Get all unique categories for a course
     */
    public function getCategories(int $courseId): array
    {
        $sql = "SELECT DISTINCT category FROM question_bank
                WHERE course_id = ?
                  AND category IS NOT NULL
                  AND deleted_at IS NULL
                ORDER BY category ASC";
        $results = $this->db->fetchAll($sql, [$courseId]);
        return array_column($results, 'category');
    }

    /**
     * Get all unique tags for a course
     */
    public function getTags(int $courseId): array
    {
        $sql = "SELECT tags FROM question_bank
                WHERE course_id = ?
                  AND tags IS NOT NULL
                  AND deleted_at IS NULL";
        $results = $this->db->fetchAll($sql, [$courseId]);

        $allTags = [];
        foreach ($results as $row) {
            $tags = json_decode($row['tags'], true) ?? [];
            $allTags = array_merge($allTags, $tags);
        }

        return array_unique($allTags);
    }

    /**
     * Create new question in bank
     */
    public function create(array $data): int
    {
        // Convert arrays to JSON
        if (isset($data['settings']) && is_array($data['settings'])) {
            $data['settings'] = json_encode($data['settings']);
        }
        if (isset($data['tags']) && is_array($data['tags'])) {
            $data['tags'] = json_encode($data['tags']);
        }

        if (!isset($data['created_at'])) {
            $data['created_at'] = date('Y-m-d H:i:s');
        }
        if (!isset($data['updated_at'])) {
            $data['updated_at'] = date('Y-m-d H:i:s');
        }

        return $this->db->insert('question_bank', $data);
    }

    /**
     * Update question in bank
     */
    public function update(int $id, array $data): bool
    {
        // Convert arrays to JSON
        if (isset($data['settings']) && is_array($data['settings'])) {
            $data['settings'] = json_encode($data['settings']);
        }
        if (isset($data['tags']) && is_array($data['tags'])) {
            $data['tags'] = json_encode($data['tags']);
        }

        $data['updated_at'] = date('Y-m-d H:i:s');
        return $this->db->update('question_bank', $data, 'id = ?', [$id]) > 0;
    }

    /**
     * Soft delete question from bank
     */
    public function delete(int $id): bool
    {
        return $this->update($id, ['deleted_at' => date('Y-m-d H:i:s')]);
    }

    /**
     * Permanently delete question
     */
    public function hardDelete(int $id): bool
    {
        // First delete options
        $sql = "DELETE FROM question_bank_options WHERE question_bank_id = ?";
        $this->db->query($sql, [$id]);

        // Then delete question
        $sql = "DELETE FROM question_bank WHERE id = ?";
        $this->db->query($sql, [$id]);
        return true;
    }

    /**
     * Add question from bank to assessment
     */
    public function addToAssessment(int $questionBankId, int $assessmentId): int
    {
        $bankQuestion = $this->findWithOptions($questionBankId);
        if (!$bankQuestion) {
            throw new \Exception('Question not found in bank');
        }

        // Get next order index for assessment
        $sql = "SELECT MAX(order_index) as max_order FROM questions WHERE assessment_id = ?";
        $result = $this->db->fetchOne($sql, [$assessmentId]);
        $orderIndex = ($result['max_order'] ?? -1) + 1;

        // Create question in assessment
        $questionData = [
            'assessment_id' => $assessmentId,
            'question_text' => $bankQuestion['question_text'],
            'question_image' => $bankQuestion['question_image'],
            'explanation' => $bankQuestion['explanation'],
            'type' => $bankQuestion['type'],
            'points' => $bankQuestion['default_points'],
            'settings' => $bankQuestion['settings'],
            'order_index' => $orderIndex,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        $questionId = $this->db->insert('questions', $questionData);

        // Copy options
        foreach ($bankQuestion['options'] as $option) {
            $optionData = [
                'question_id' => $questionId,
                'option_text' => $option['option_text'],
                'option_image' => $option['option_image'],
                'is_correct' => $option['is_correct'],
                'match_pair' => $option['match_pair'],
                'match_position' => $option['match_position'],
                'feedback' => $option['feedback'],
                'order_index' => $option['order_index'],
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ];
            $this->db->insert('question_options', $optionData);
        }

        // Increment times_used counter
        $this->incrementTimesUsed($questionBankId);

        return $questionId;
    }

    /**
     * Bulk add questions to assessment
     */
    public function bulkAddToAssessment(array $questionBankIds, int $assessmentId): array
    {
        $addedQuestionIds = [];
        foreach ($questionBankIds as $bankId) {
            $addedQuestionIds[] = $this->addToAssessment((int)$bankId, $assessmentId);
        }
        return $addedQuestionIds;
    }

    /**
     * Increment times_used counter
     */
    public function incrementTimesUsed(int $id): bool
    {
        $sql = "UPDATE question_bank SET times_used = times_used + 1 WHERE id = ?";
        $this->db->query($sql, [$id]);
        return true;
    }

    /**
     * Duplicate question within bank
     */
    public function duplicate(int $id, int $userId): ?int
    {
        $original = $this->findWithOptions($id);
        if (!$original) {
            return null;
        }

        // Remove ID and update metadata
        unset($original['id']);
        $original['question_text'] = $original['question_text'] . ' (Copy)';
        $original['created_by'] = $userId;
        $original['times_used'] = 0;
        $original['created_at'] = date('Y-m-d H:i:s');
        $original['updated_at'] = date('Y-m-d H:i:s');

        // Remove joined fields
        unset($original['course_title'], $original['creator_first_name'], $original['creator_last_name']);

        // Store options separately
        $options = $original['options'];
        unset($original['options']);

        // Create new question
        $newQuestionId = $this->create($original);

        // Clone options
        foreach ($options as $option) {
            unset($option['id']);
            $option['question_bank_id'] = $newQuestionId;
            $option['created_at'] = date('Y-m-d H:i:s');
            $option['updated_at'] = date('Y-m-d H:i:s');
            $this->db->insert('question_bank_options', $option);
        }

        return $newQuestionId;
    }

    /**
     * Import question from assessment to bank
     */
    public function importFromAssessment(int $questionId, int $courseId, int $userId): int
    {
        // Get question with options
        $sql = "SELECT * FROM questions WHERE id = ?";
        $question = $this->db->fetchOne($sql, [$questionId]);
        if (!$question) {
            throw new \Exception('Question not found');
        }

        $sql = "SELECT * FROM question_options WHERE question_id = ? ORDER BY order_index ASC";
        $options = $this->db->fetchAll($sql, [$questionId]);

        // Create in bank
        $bankData = [
            'course_id' => $courseId,
            'question_text' => $question['question_text'],
            'question_image' => $question['question_image'],
            'explanation' => $question['explanation'],
            'type' => $question['type'],
            'default_points' => $question['points'],
            'settings' => $question['settings'],
            'created_by' => $userId,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        $bankQuestionId = $this->create($bankData);

        // Create options
        foreach ($options as $option) {
            $optionData = [
                'question_bank_id' => $bankQuestionId,
                'option_text' => $option['option_text'],
                'option_image' => $option['option_image'],
                'is_correct' => $option['is_correct'],
                'match_pair' => $option['match_pair'],
                'match_position' => $option['match_position'],
                'feedback' => $option['feedback'],
                'order_index' => $option['order_index'],
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ];
            $this->db->insert('question_bank_options', $optionData);
        }

        return $bankQuestionId;
    }

    /**
     * Count questions in bank
     */
    public function count(int $courseId, array $filters = []): int
    {
        $sql = "SELECT COUNT(*) FROM question_bank WHERE course_id = ? AND deleted_at IS NULL";
        $params = [$courseId];

        if (isset($filters['type'])) {
            $sql .= " AND type = ?";
            $params[] = $filters['type'];
        }

        if (isset($filters['category'])) {
            $sql .= " AND category = ?";
            $params[] = $filters['category'];
        }

        if (isset($filters['difficulty'])) {
            $sql .= " AND difficulty = ?";
            $params[] = $filters['difficulty'];
        }

        return (int) $this->db->fetchColumn($sql, $params);
    }

    /**
     * Get most used questions
     */
    public function getMostUsed(int $courseId, int $limit = 10): array
    {
        $sql = "SELECT * FROM question_bank
                WHERE course_id = ? AND deleted_at IS NULL
                ORDER BY times_used DESC, created_at DESC
                LIMIT ?";
        return $this->db->fetchAll($sql, [$courseId, $limit]);
    }

    /**
     * Get recently added questions
     */
    public function getRecent(int $courseId, int $limit = 10): array
    {
        $sql = "SELECT * FROM question_bank
                WHERE course_id = ? AND deleted_at IS NULL
                ORDER BY created_at DESC
                LIMIT ?";
        return $this->db->fetchAll($sql, [$courseId, $limit]);
    }

    /**
     * Get statistics for question bank
     */
    public function getStatistics(int $courseId): array
    {
        $sql = "SELECT
                    COUNT(*) as total_questions,
                    COUNT(CASE WHEN difficulty = 'easy' THEN 1 END) as easy_count,
                    COUNT(CASE WHEN difficulty = 'medium' THEN 1 END) as medium_count,
                    COUNT(CASE WHEN difficulty = 'hard' THEN 1 END) as hard_count,
                    COUNT(DISTINCT category) as category_count,
                    AVG(times_used) as avg_times_used
                FROM question_bank
                WHERE course_id = ? AND deleted_at IS NULL";

        $result = $this->db->fetchOne($sql, [$courseId]);

        // Get type distribution
        $sql = "SELECT type, COUNT(*) as count FROM question_bank
                WHERE course_id = ? AND deleted_at IS NULL
                GROUP BY type";
        $typeDistribution = $this->db->fetchAll($sql, [$courseId]);

        return [
            'total_questions' => (int) ($result['total_questions'] ?? 0),
            'easy_count' => (int) ($result['easy_count'] ?? 0),
            'medium_count' => (int) ($result['medium_count'] ?? 0),
            'hard_count' => (int) ($result['hard_count'] ?? 0),
            'category_count' => (int) ($result['category_count'] ?? 0),
            'avg_times_used' => (float) ($result['avg_times_used'] ?? 0),
            'type_distribution' => $typeDistribution
        ];
    }
}
