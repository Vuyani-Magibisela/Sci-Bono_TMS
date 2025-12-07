<?php

namespace App\Services;

use App\Repositories\QuestionRepository;
use App\Repositories\QuestionOptionRepository;
use App\Repositories\AssessmentRepository;
use App\Repositories\QuestionBankRepository;
use App\Core\Database;

/**
 * Question Service
 *
 * Business logic for managing assessment questions
 */
class QuestionService
{
    private QuestionRepository $questionRepo;
    private QuestionOptionRepository $optionRepo;
    private AssessmentRepository $assessmentRepo;
    private QuestionBankRepository $bankRepo;

    public function __construct(Database $db)
    {
        $this->questionRepo = new QuestionRepository($db);
        $this->optionRepo = new QuestionOptionRepository($db);
        $this->assessmentRepo = new AssessmentRepository($db);
        $this->bankRepo = new QuestionBankRepository($db);
    }

    /**
     * Create question with options
     */
    public function createQuestion(int $assessmentId, array $questionData, array $options = []): array
    {
        // Validate assessment exists
        $assessment = $this->assessmentRepo->findById($assessmentId);
        if (!$assessment) {
            return [
                'success' => false,
                'message' => 'Assessment not found'
            ];
        }

        // Validate question data
        $validation = $this->validateQuestionData($questionData);
        if (!$validation['success']) {
            return $validation;
        }

        // Set assessment ID
        $questionData['assessment_id'] = $assessmentId;

        // Create question
        $questionId = $this->questionRepo->create($questionData);

        // Create options if provided
        if (!empty($options)) {
            $this->optionRepo->bulkCreate($questionId, $options);
        }

        // Update assessment total points
        $this->assessmentRepo->updateTotalPoints($assessmentId);

        return [
            'success' => true,
            'message' => 'Question created successfully',
            'data' => $this->questionRepo->findWithOptions($questionId)
        ];
    }

    /**
     * Create multiple choice question
     */
    public function createMultipleChoice(int $assessmentId, array $questionData, array $options): array
    {
        $questionData['type'] = 'multiple_choice';

        // Validate at least 2 options
        if (count($options) < 2) {
            return [
                'success' => false,
                'message' => 'Multiple choice questions must have at least 2 options'
            ];
        }

        // Validate exactly one correct answer
        $correctCount = count(array_filter($options, fn($opt) => !empty($opt['is_correct'])));
        if ($correctCount !== 1) {
            return [
                'success' => false,
                'message' => 'Multiple choice questions must have exactly one correct answer'
            ];
        }

        return $this->createQuestion($assessmentId, $questionData, $options);
    }

    /**
     * Create multiple select question
     */
    public function createMultipleSelect(int $assessmentId, array $questionData, array $options): array
    {
        $questionData['type'] = 'multiple_select';

        // Validate at least 2 options
        if (count($options) < 2) {
            return [
                'success' => false,
                'message' => 'Multiple select questions must have at least 2 options'
            ];
        }

        // Validate at least one correct answer
        $correctCount = count(array_filter($options, fn($opt) => !empty($opt['is_correct'])));
        if ($correctCount < 1) {
            return [
                'success' => false,
                'message' => 'Multiple select questions must have at least one correct answer'
            ];
        }

        return $this->createQuestion($assessmentId, $questionData, $options);
    }

    /**
     * Create true/false question
     */
    public function createTrueFalse(int $assessmentId, array $questionData, bool $correctAnswer): array
    {
        $questionData['type'] = 'true_false';

        $options = [
            ['option_text' => 'True', 'is_correct' => $correctAnswer ? 1 : 0],
            ['option_text' => 'False', 'is_correct' => !$correctAnswer ? 1 : 0]
        ];

        return $this->createQuestion($assessmentId, $questionData, $options);
    }

    /**
     * Create short answer question
     */
    public function createShortAnswer(int $assessmentId, array $questionData, array $acceptedAnswers, bool $caseSensitive = false): array
    {
        $questionData['type'] = 'short_answer';
        $questionData['settings'] = json_encode([
            'accepted_answers' => $acceptedAnswers,
            'case_sensitive' => $caseSensitive
        ]);

        return $this->createQuestion($assessmentId, $questionData);
    }

    /**
     * Create essay question
     */
    public function createEssay(int $assessmentId, array $questionData, ?int $maxWords = null): array
    {
        $questionData['type'] = 'essay';

        if ($maxWords !== null) {
            $questionData['settings'] = json_encode(['max_words' => $maxWords]);
        }

        return $this->createQuestion($assessmentId, $questionData);
    }

    /**
     * Create file upload question
     */
    public function createFileUpload(int $assessmentId, array $questionData, array $allowedTypes = [], ?int $maxSizeMb = null): array
    {
        $questionData['type'] = 'file_upload';
        $questionData['settings'] = json_encode([
            'allowed_types' => !empty($allowedTypes) ? $allowedTypes : ['pdf', 'doc', 'docx'],
            'max_size_mb' => $maxSizeMb ?? 10
        ]);

        return $this->createQuestion($assessmentId, $questionData);
    }

    /**
     * Create matching question
     */
    public function createMatching(int $assessmentId, array $questionData, array $leftItems, array $rightItems): array
    {
        $questionData['type'] = 'matching';

        if (count($leftItems) !== count($rightItems)) {
            return [
                'success' => false,
                'message' => 'Left and right items must have equal count'
            ];
        }

        if (count($leftItems) < 2) {
            return [
                'success' => false,
                'message' => 'Matching questions must have at least 2 pairs'
            ];
        }

        // Create options for left and right items
        $options = [];
        foreach ($leftItems as $index => $leftText) {
            $options[] = [
                'option_text' => $leftText,
                'match_pair' => 'left',
                'match_position' => $index,
                'is_correct' => 1
            ];
        }
        foreach ($rightItems as $index => $rightText) {
            $options[] = [
                'option_text' => $rightText,
                'match_pair' => 'right',
                'match_position' => $index,
                'is_correct' => 1
            ];
        }

        return $this->createQuestion($assessmentId, $questionData, $options);
    }

    /**
     * Create fill in the blank question
     */
    public function createFillBlank(int $assessmentId, array $questionData, array $blanks): array
    {
        $questionData['type'] = 'fill_blank';

        // Validate question text has [blank] markers
        $blankCount = substr_count($questionData['question_text'], '[blank');
        if ($blankCount === 0) {
            return [
                'success' => false,
                'message' => 'Question text must contain [blank] markers'
            ];
        }

        if ($blankCount !== count($blanks)) {
            return [
                'success' => false,
                'message' => 'Number of blanks must match number of [blank] markers in question'
            ];
        }

        $questionData['settings'] = json_encode(['blanks' => $blanks]);

        return $this->createQuestion($assessmentId, $questionData);
    }

    /**
     * Update question
     */
    public function updateQuestion(int $questionId, array $questionData, ?array $options = null): array
    {
        $question = $this->questionRepo->findById($questionId);
        if (!$question) {
            return [
                'success' => false,
                'message' => 'Question not found'
            ];
        }

        // Validate question data
        if (!empty($questionData)) {
            $validation = $this->validateQuestionData($questionData, $questionId);
            if (!$validation['success']) {
                return $validation;
            }

            $this->questionRepo->update($questionId, $questionData);
        }

        // Update options if provided
        if ($options !== null) {
            // Delete existing options
            $this->optionRepo->deleteByQuestionId($questionId);
            // Create new options
            if (!empty($options)) {
                $this->optionRepo->bulkCreate($questionId, $options);
            }
        }

        // Update assessment total points
        $this->assessmentRepo->updateTotalPoints($question['assessment_id']);

        return [
            'success' => true,
            'message' => 'Question updated successfully',
            'data' => $this->questionRepo->findWithOptions($questionId)
        ];
    }

    /**
     * Delete question
     */
    public function deleteQuestion(int $questionId): array
    {
        $question = $this->questionRepo->findById($questionId);
        if (!$question) {
            return [
                'success' => false,
                'message' => 'Question not found'
            ];
        }

        $assessmentId = $question['assessment_id'];

        // Delete options first
        $this->optionRepo->deleteByQuestionId($questionId);

        // Delete question
        $this->questionRepo->delete($questionId);

        // Update assessment total points
        $this->assessmentRepo->updateTotalPoints($assessmentId);

        return [
            'success' => true,
            'message' => 'Question deleted successfully'
        ];
    }

    /**
     * Reorder questions in assessment
     */
    public function reorderQuestions(int $assessmentId, array $questionOrder): array
    {
        $assessment = $this->assessmentRepo->findById($assessmentId);
        if (!$assessment) {
            return [
                'success' => false,
                'message' => 'Assessment not found'
            ];
        }

        $this->questionRepo->reorder($assessmentId, $questionOrder);

        return [
            'success' => true,
            'message' => 'Questions reordered successfully'
        ];
    }

    /**
     * Clone question within same assessment
     */
    public function cloneQuestion(int $questionId): array
    {
        $question = $this->questionRepo->findById($questionId);
        if (!$question) {
            return [
                'success' => false,
                'message' => 'Question not found'
            ];
        }

        $newQuestionId = $this->questionRepo->cloneQuestion($questionId, $question['assessment_id']);

        // Update assessment total points
        $this->assessmentRepo->updateTotalPoints($question['assessment_id']);

        return [
            'success' => true,
            'message' => 'Question cloned successfully',
            'data' => $this->questionRepo->findWithOptions($newQuestionId)
        ];
    }

    /**
     * Import questions from question bank
     */
    public function importFromBank(int $assessmentId, array $questionBankIds): array
    {
        $assessment = $this->assessmentRepo->findById($assessmentId);
        if (!$assessment) {
            return [
                'success' => false,
                'message' => 'Assessment not found'
            ];
        }

        $importedIds = $this->bankRepo->bulkAddToAssessment($questionBankIds, $assessmentId);

        // Update assessment total points
        $this->assessmentRepo->updateTotalPoints($assessmentId);

        return [
            'success' => true,
            'message' => count($importedIds) . ' questions imported successfully',
            'data' => ['imported_ids' => $importedIds]
        ];
    }

    /**
     * Export question to bank
     */
    public function exportToBank(int $questionId, int $userId, ?string $category = null, ?string $difficulty = null): array
    {
        $question = $this->questionRepo->findById($questionId);
        if (!$question) {
            return [
                'success' => false,
                'message' => 'Question not found'
            ];
        }

        // Get course from assessment
        $assessment = $this->assessmentRepo->findById($question['assessment_id']);

        $bankQuestionId = $this->bankRepo->importFromAssessment(
            $questionId,
            $assessment['course_id'],
            $userId
        );

        // Update category and difficulty if provided
        if ($category || $difficulty) {
            $updateData = [];
            if ($category) $updateData['category'] = $category;
            if ($difficulty) $updateData['difficulty'] = $difficulty;
            $this->bankRepo->update($bankQuestionId, $updateData);
        }

        return [
            'success' => true,
            'message' => 'Question exported to bank successfully',
            'data' => ['bank_question_id' => $bankQuestionId]
        ];
    }

    /**
     * Get questions for assessment (for quiz taking)
     */
    public function getQuestionsForTaking(int $assessmentId, bool $shuffled = false): array
    {
        $assessment = $this->assessmentRepo->findById($assessmentId);
        if (!$assessment) {
            return [
                'success' => false,
                'message' => 'Assessment not found'
            ];
        }

        $questions = $this->questionRepo->findByAssessmentWithOptions(
            $assessmentId,
            $shuffled || $assessment['shuffle_questions']
        );

        // Remove correct answer indicators from options (for security)
        foreach ($questions as &$question) {
            foreach ($question['options'] as &$option) {
                unset($option['is_correct']);
            }
        }

        return [
            'success' => true,
            'data' => $questions
        ];
    }

    /**
     * Validate question data
     */
    private function validateQuestionData(array $data, int $id = null): array
    {
        $errors = [];

        // Required fields (for create)
        if ($id === null) {
            if (empty($data['question_text'])) {
                $errors['question_text'] = 'Question text is required';
            }
            if (empty($data['type'])) {
                $errors['type'] = 'Question type is required';
            }
        }

        // Validate type
        $validTypes = [
            'multiple_choice', 'multiple_select', 'true_false',
            'short_answer', 'essay', 'file_upload', 'matching', 'fill_blank'
        ];
        if (isset($data['type']) && !in_array($data['type'], $validTypes)) {
            $errors['type'] = 'Invalid question type';
        }

        // Validate points
        if (isset($data['points']) && $data['points'] <= 0) {
            $errors['points'] = 'Points must be greater than 0';
        }

        if (!empty($errors)) {
            return [
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $errors
            ];
        }

        return ['success' => true];
    }
}
