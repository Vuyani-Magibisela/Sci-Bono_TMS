<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Core\Session;
use App\Repositories\QuestionBankRepository;
use App\Core\Database;

/**
 * Question Bank Controller
 *
 * Handles question library management
 */
class QuestionBankController extends Controller
{
    private QuestionBankRepository $bankRepo;

    public function __construct()
    {
        parent::__construct();
        $db = Database::getInstance();
        $this->bankRepo = new QuestionBankRepository($db);
    }

    /**
     * List questions in bank for a course
     */
    public function index(int $courseId): void
    {
        Auth::requireRole(['Super Admin', 'Admin', 'Trainer']);

        $filters = [
            'type' => $_GET['type'] ?? null,
            'category' => $_GET['category'] ?? null,
            'difficulty' => $_GET['difficulty'] ?? null,
            'search' => $_GET['search'] ?? null
        ];

        $filters = array_filter($filters);

        $questions = $this->bankRepo->findByCourseId($courseId, $filters);
        $categories = $this->bankRepo->getCategories($courseId);
        $tags = $this->bankRepo->getTags($courseId);
        $statistics = $this->bankRepo->getStatistics($courseId);

        $this->render('question-bank/index', [
            'course_id' => $courseId,
            'questions' => $questions,
            'categories' => $categories,
            'tags' => $tags,
            'statistics' => $statistics,
            'filters' => $filters
        ]);
    }

    /**
     * Show create question form (modal/AJAX)
     */
    public function create(int $courseId): void
    {
        Auth::requireRole(['Super Admin', 'Admin', 'Trainer']);

        $this->render('question-bank/create', [
            'course_id' => $courseId
        ]);
    }

    /**
     * Store new question in bank
     */
    public function store(int $courseId): void
    {
        Auth::requireRole(['Super Admin', 'Admin', 'Trainer']);

        $data = [
            'course_id' => $courseId,
            'question_text' => $_POST['question_text'] ?? '',
            'question_image' => $_POST['question_image'] ?? null,
            'explanation' => $_POST['explanation'] ?? null,
            'type' => $_POST['type'] ?? 'multiple_choice',
            'default_points' => (float)($_POST['default_points'] ?? 1),
            'category' => $_POST['category'] ?? null,
            'difficulty' => $_POST['difficulty'] ?? null,
            'tags' => !empty($_POST['tags']) ? explode(',', $_POST['tags']) : null,
            'created_by' => Auth::id()
        ];

        // Handle settings based on type
        if (!empty($_POST['settings'])) {
            $data['settings'] = json_decode($_POST['settings'], true);
        }

        $questionId = $this->bankRepo->create($data);

        // Create options if provided
        if (!empty($_POST['options'])) {
            $options = json_decode($_POST['options'], true);
            foreach ($options as $index => $option) {
                $optionData = [
                    'question_bank_id' => $questionId,
                    'option_text' => $option['option_text'],
                    'option_image' => $option['option_image'] ?? null,
                    'is_correct' => $option['is_correct'] ?? 0,
                    'match_pair' => $option['match_pair'] ?? null,
                    'match_position' => $option['match_position'] ?? null,
                    'feedback' => $option['feedback'] ?? null,
                    'order_index' => $index
                ];
                $this->bankRepo->create($optionData);
            }
        }

        $this->jsonResponse([
            'success' => true,
            'message' => 'Question added to bank successfully',
            'data' => ['question_id' => $questionId]
        ]);
    }

    /**
     * Show edit form
     */
    public function edit(int $id): void
    {
        Auth::requireRole(['Super Admin', 'Admin', 'Trainer']);

        $question = $this->bankRepo->findWithOptions($id);

        if (!$question) {
            Session::setFlash('error', 'Question not found');
            $this->redirect('/dashboard');
        }

        $this->render('question-bank/edit', [
            'question' => $question
        ]);
    }

    /**
     * Update question
     */
    public function update(int $id): void
    {
        Auth::requireRole(['Super Admin', 'Admin', 'Trainer']);

        $data = [
            'question_text' => $_POST['question_text'] ?? '',
            'question_image' => $_POST['question_image'] ?? null,
            'explanation' => $_POST['explanation'] ?? null,
            'type' => $_POST['type'] ?? 'multiple_choice',
            'default_points' => (float)($_POST['default_points'] ?? 1),
            'category' => $_POST['category'] ?? null,
            'difficulty' => $_POST['difficulty'] ?? null,
            'tags' => !empty($_POST['tags']) ? explode(',', $_POST['tags']) : null
        ];

        $this->bankRepo->update($id, $data);

        $this->jsonResponse([
            'success' => true,
            'message' => 'Question updated successfully'
        ]);
    }

    /**
     * Delete question from bank
     */
    public function destroy(int $id): void
    {
        Auth::requireRole(['Super Admin', 'Admin', 'Trainer']);

        $this->bankRepo->delete($id);

        $this->jsonResponse([
            'success' => true,
            'message' => 'Question deleted from bank'
        ]);
    }

    /**
     * Duplicate question in bank
     */
    public function duplicate(int $id): void
    {
        Auth::requireRole(['Super Admin', 'Admin', 'Trainer']);

        $newQuestionId = $this->bankRepo->duplicate($id, Auth::id());

        if ($newQuestionId) {
            $this->jsonResponse([
                'success' => true,
                'message' => 'Question duplicated successfully',
                'data' => ['question_id' => $newQuestionId]
            ]);
        } else {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Failed to duplicate question'
            ]);
        }
    }

    /**
     * Get question details (AJAX)
     */
    public function show(int $id): void
    {
        Auth::requireRole(['Super Admin', 'Admin', 'Trainer']);

        $question = $this->bankRepo->findWithOptions($id);

        if ($question) {
            $this->jsonResponse([
                'success' => true,
                'data' => $question
            ]);
        } else {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Question not found'
            ]);
        }
    }

    /**
     * Browse questions for selection (used in assessment builder)
     */
    public function browse(int $courseId): void
    {
        Auth::requireRole(['Super Admin', 'Admin', 'Trainer']);

        $filters = [
            'type' => $_GET['type'] ?? null,
            'category' => $_GET['category'] ?? null,
            'difficulty' => $_GET['difficulty'] ?? null,
            'search' => $_GET['search'] ?? null
        ];

        $filters = array_filter($filters);

        $questions = $this->bankRepo->findByCourseId($courseId, $filters);

        $this->jsonResponse([
            'success' => true,
            'data' => $questions
        ]);
    }

    /**
     * Import questions from bank to assessment (AJAX)
     */
    public function importToAssessment(int $assessmentId): void
    {
        Auth::requireRole(['Super Admin', 'Admin', 'Trainer']);

        $input = json_decode(file_get_contents('php://input'), true);
        $questionIds = $input['question_ids'] ?? [];

        if (empty($questionIds)) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'No questions selected'
            ]);
            return;
        }

        try {
            $imported = 0;
            foreach ($questionIds as $bankQuestionId) {
                // Clone question from bank to assessment
                $result = $this->bankRepo->cloneToAssessment($bankQuestionId, $assessmentId);
                if ($result) {
                    $imported++;
                }
            }

            $this->jsonResponse([
                'success' => true,
                'message' => "Successfully imported {$imported} question(s)",
                'imported_count' => $imported
            ]);
        } catch (\Exception $e) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Failed to import questions: ' . $e->getMessage()
            ]);
        }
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
