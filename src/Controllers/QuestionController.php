<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Core\Session;
use App\Services\QuestionService;
use App\Core\Database;

/**
 * Question Controller
 *
 * Handles question CRUD operations within assessments
 */
class QuestionController extends Controller
{
    private QuestionService $questionService;

    public function __construct()
    {
        parent::__construct();
        $db = Database::getInstance();
        $this->questionService = new QuestionService($db);
    }

    /**
     * Store new question
     */
    public function store(int $assessmentId): void
    {
        Auth::requireRole(['Super Admin', 'Admin', 'Trainer']);

        $type = $_POST['type'] ?? '';
        $questionData = [
            'question_text' => $_POST['question_text'] ?? '',
            'question_image' => $_POST['question_image'] ?? null,
            'explanation' => $_POST['explanation'] ?? null,
            'points' => (float)($_POST['points'] ?? 1)
        ];

        $result = null;

        // Handle different question types
        switch ($type) {
            case 'multiple_choice':
                $options = $this->parseOptions($_POST['options'] ?? []);
                $result = $this->questionService->createMultipleChoice($assessmentId, $questionData, $options);
                break;

            case 'multiple_select':
                $options = $this->parseOptions($_POST['options'] ?? []);
                $result = $this->questionService->createMultipleSelect($assessmentId, $questionData, $options);
                break;

            case 'true_false':
                $correctAnswer = ($_POST['correct_answer'] ?? 'true') === 'true';
                $result = $this->questionService->createTrueFalse($assessmentId, $questionData, $correctAnswer);
                break;

            case 'short_answer':
                $acceptedAnswers = array_filter(explode("\n", $_POST['accepted_answers'] ?? ''));
                $caseSensitive = isset($_POST['case_sensitive']);
                $result = $this->questionService->createShortAnswer($assessmentId, $questionData, $acceptedAnswers, $caseSensitive);
                break;

            case 'essay':
                $maxWords = !empty($_POST['max_words']) ? (int)$_POST['max_words'] : null;
                $result = $this->questionService->createEssay($assessmentId, $questionData, $maxWords);
                break;

            case 'file_upload':
                $allowedTypes = !empty($_POST['allowed_types']) ? explode(',', $_POST['allowed_types']) : [];
                $maxSizeMb = !empty($_POST['max_size_mb']) ? (int)$_POST['max_size_mb'] : null;
                $result = $this->questionService->createFileUpload($assessmentId, $questionData, $allowedTypes, $maxSizeMb);
                break;

            case 'matching':
                $leftItems = array_filter(explode("\n", $_POST['left_items'] ?? ''));
                $rightItems = array_filter(explode("\n", $_POST['right_items'] ?? ''));
                $result = $this->questionService->createMatching($assessmentId, $questionData, $leftItems, $rightItems);
                break;

            case 'fill_blank':
                $blanks = $this->parseBlanks($_POST['blanks'] ?? []);
                $result = $this->questionService->createFillBlank($assessmentId, $questionData, $blanks);
                break;

            default:
                $result = [
                    'success' => false,
                    'message' => 'Invalid question type'
                ];
        }

        $this->jsonResponse($result);
    }

    /**
     * Update question
     */
    public function update(int $id): void
    {
        Auth::requireRole(['Super Admin', 'Admin', 'Trainer']);

        $type = $_POST['type'] ?? '';
        $questionData = [
            'question_text' => $_POST['question_text'] ?? '',
            'question_image' => $_POST['question_image'] ?? null,
            'explanation' => $_POST['explanation'] ?? null,
            'points' => (float)($_POST['points'] ?? 1)
        ];

        $options = null;

        // Parse options based on type
        if (in_array($type, ['multiple_choice', 'multiple_select', 'true_false'])) {
            $options = $this->parseOptions($_POST['options'] ?? []);
        } elseif ($type === 'matching') {
            $leftItems = array_filter(explode("\n", $_POST['left_items'] ?? ''));
            $rightItems = array_filter(explode("\n", $_POST['right_items'] ?? ''));
            $options = $this->parseMatchingOptions($leftItems, $rightItems);
        }

        // Update settings for specific types
        if ($type === 'short_answer') {
            $acceptedAnswers = array_filter(explode("\n", $_POST['accepted_answers'] ?? ''));
            $caseSensitive = isset($_POST['case_sensitive']);
            $questionData['settings'] = json_encode([
                'accepted_answers' => $acceptedAnswers,
                'case_sensitive' => $caseSensitive
            ]);
        } elseif ($type === 'essay') {
            $maxWords = !empty($_POST['max_words']) ? (int)$_POST['max_words'] : null;
            if ($maxWords) {
                $questionData['settings'] = json_encode(['max_words' => $maxWords]);
            }
        } elseif ($type === 'file_upload') {
            $allowedTypes = !empty($_POST['allowed_types']) ? explode(',', $_POST['allowed_types']) : [];
            $maxSizeMb = !empty($_POST['max_size_mb']) ? (int)$_POST['max_size_mb'] : null;
            $questionData['settings'] = json_encode([
                'allowed_types' => $allowedTypes,
                'max_size_mb' => $maxSizeMb
            ]);
        } elseif ($type === 'fill_blank') {
            $blanks = $this->parseBlanks($_POST['blanks'] ?? []);
            $questionData['settings'] = json_encode(['blanks' => $blanks]);
        }

        $result = $this->questionService->updateQuestion($id, $questionData, $options);

        $this->jsonResponse($result);
    }

    /**
     * Delete question
     */
    public function destroy(int $id): void
    {
        Auth::requireRole(['Super Admin', 'Admin', 'Trainer']);

        $result = $this->questionService->deleteQuestion($id);

        $this->jsonResponse($result);
    }

    /**
     * Reorder questions
     */
    public function reorder(): void
    {
        Auth::requireRole(['Super Admin', 'Admin', 'Trainer']);

        $assessmentId = (int)($_POST['assessment_id'] ?? 0);
        $questionOrder = $_POST['question_order'] ?? [];

        $result = $this->questionService->reorderQuestions($assessmentId, $questionOrder);

        $this->jsonResponse($result);
    }

    /**
     * Clone question
     */
    public function clone(int $id): void
    {
        Auth::requireRole(['Super Admin', 'Admin', 'Trainer']);

        $result = $this->questionService->cloneQuestion($id);

        $this->jsonResponse($result);
    }

    /**
     * Import questions from bank
     */
    public function importFromBank(int $assessmentId): void
    {
        Auth::requireRole(['Super Admin', 'Admin', 'Trainer']);

        $questionBankIds = $_POST['question_bank_ids'] ?? [];

        $result = $this->questionService->importFromBank($assessmentId, $questionBankIds);

        $this->jsonResponse($result);
    }

    /**
     * Export question to bank
     */
    public function exportToBank(int $id): void
    {
        Auth::requireRole(['Super Admin', 'Admin', 'Trainer']);

        $category = $_POST['category'] ?? null;
        $difficulty = $_POST['difficulty'] ?? null;

        $result = $this->questionService->exportToBank($id, Auth::id(), $category, $difficulty);

        $this->jsonResponse($result);
    }

    /**
     * Parse options from POST data
     */
    private function parseOptions(array $optionsData): array
    {
        $options = [];

        foreach ($optionsData as $index => $optionData) {
            if (empty($optionData['option_text'])) {
                continue;
            }

            $options[] = [
                'option_text' => $optionData['option_text'],
                'option_image' => $optionData['option_image'] ?? null,
                'is_correct' => !empty($optionData['is_correct']) ? 1 : 0,
                'feedback' => $optionData['feedback'] ?? null
            ];
        }

        return $options;
    }

    /**
     * Parse matching options
     */
    private function parseMatchingOptions(array $leftItems, array $rightItems): array
    {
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

        return $options;
    }

    /**
     * Parse blanks from POST data
     */
    private function parseBlanks(array $blanksData): array
    {
        $blanks = [];

        foreach ($blanksData as $blankData) {
            if (empty($blankData['accepted_answers'])) {
                continue;
            }

            $acceptedAnswers = is_array($blankData['accepted_answers'])
                ? $blankData['accepted_answers']
                : array_filter(explode(',', $blankData['accepted_answers']));

            $blanks[] = [
                'accepted_answers' => $acceptedAnswers,
                'case_sensitive' => !empty($blankData['case_sensitive'])
            ];
        }

        return $blanks;
    }

    /**
     * Get question data for editing (AJAX)
     */
    public function edit(int $questionId): void
    {
        Auth::requireRole(['Super Admin', 'Admin', 'Trainer']);

        $result = $this->questionService->getQuestionWithOptions($questionId);

        if ($result['success']) {
            $this->jsonResponse([
                'success' => true,
                'question' => $result['data']
            ]);
        } else {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Question not found'
            ]);
        }
    }

    /**
     * Update existing question
     */
    public function update(int $questionId): void
    {
        Auth::requireRole(['Super Admin', 'Admin', 'Trainer']);

        // Get the question to determine its type
        $existingQuestion = $this->questionService->getQuestionWithOptions($questionId);
        if (!$existingQuestion['success']) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Question not found'
            ]);
            return;
        }

        $type = $existingQuestion['data']['type'];
        $questionData = [
            'question_text' => $_POST['question_text'] ?? '',
            'question_image' => $_POST['question_image'] ?? null,
            'explanation' => $_POST['explanation'] ?? null,
            'points' => (float)($_POST['points'] ?? 1)
        ];

        $result = null;

        // Handle different question types
        switch ($type) {
            case 'multiple_choice':
            case 'multiple_select':
                $options = $this->parseOptions($_POST['options'] ?? []);
                $result = $this->questionService->updateQuestionWithOptions(
                    $questionId,
                    $questionData,
                    $options
                );
                break;

            case 'true_false':
                $settings = [
                    'correct_answer' => $_POST['correct_answer'] ?? 'true'
                ];
                $questionData['settings'] = json_encode($settings);
                $result = $this->questionService->updateQuestion($questionId, $questionData);
                break;

            case 'short_answer':
                $settings = [
                    'accepted_answers' => array_filter(explode(',', $_POST['accepted_answers'] ?? '')),
                    'case_sensitive' => isset($_POST['case_sensitive'])
                ];
                $questionData['settings'] = json_encode($settings);
                $result = $this->questionService->updateQuestion($questionId, $questionData);
                break;

            case 'essay':
                $settings = [
                    'min_words' => (int)($_POST['min_words'] ?? 0),
                    'max_words' => (int)($_POST['max_words'] ?? 0)
                ];
                $questionData['settings'] = json_encode($settings);
                $result = $this->questionService->updateQuestion($questionId, $questionData);
                break;

            case 'file_upload':
                $settings = [
                    'allowed_types' => array_filter(explode(',', $_POST['allowed_types'] ?? 'pdf,doc,docx')),
                    'max_size' => (int)($_POST['max_size'] ?? 10)
                ];
                $questionData['settings'] = json_encode($settings);
                $result = $this->questionService->updateQuestion($questionId, $questionData);
                break;

            case 'matching':
                $leftItems = $_POST['left_items'] ?? [];
                $rightItems = $_POST['right_items'] ?? [];
                $options = $this->parseMatchingOptions($leftItems, $rightItems);
                $result = $this->questionService->updateQuestionWithOptions(
                    $questionId,
                    $questionData,
                    $options
                );
                break;

            case 'fill_blank':
                $blanks = $this->parseBlanks($_POST['blanks'] ?? []);
                $questionData['settings'] = json_encode(['blanks' => $blanks]);
                $result = $this->questionService->updateQuestion($questionId, $questionData);
                break;

            default:
                $this->jsonResponse([
                    'success' => false,
                    'message' => 'Invalid question type'
                ]);
                return;
        }

        $this->jsonResponse($result);
    }

    /**
     * Send JSON response
     */
    private function jsonResponse(array $data): void
    {
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
}
