<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Core\Session;
use App\Services\AssessmentService;
use App\Services\QuestionService;
use App\Core\Database;

/**
 * Assessment Controller
 *
 * Handles assessment management (CRUD, publishing, builder)
 */
class AssessmentController extends Controller
{
    private AssessmentService $assessmentService;
    private QuestionService $questionService;

    public function __construct()
    {
        parent::__construct();
        $db = Database::getInstance();
        $this->assessmentService = new AssessmentService($db);
        $this->questionService = new QuestionService($db);
    }

    /**
     * List assessments for a course
     */
    public function index(int $courseId): void
    {
        $user = Auth::user();

        // Get assessments based on role
        if (Auth::hasRole(['Super Admin', 'Admin', 'Trainer'])) {
            $result = $this->assessmentService->getCourseAssessments($courseId);
        } else {
            $result = $this->assessmentService->getAvailableAssessments($user['id'], $courseId);
        }

        if (!$result['success']) {
            Session::setFlash('error', $result['message']);
            $this->redirect("/courses/$courseId");
        }

        $this->render('assessments/index', [
            'course_id' => $courseId,
            'assessments' => $result['data'],
            'user' => $user
        ]);
    }

    /**
     * Show create assessment form
     */
    public function create(int $courseId): void
    {
        Auth::requireRole(['Super Admin', 'Admin', 'Trainer']);

        $this->render('assessments/create', [
            'course_id' => $courseId
        ]);
    }

    /**
     * Store new assessment
     */
    public function store(int $courseId): void
    {
        Auth::requireRole(['Super Admin', 'Admin', 'Trainer']);

        $data = [
            'course_id' => $courseId,
            'title' => $_POST['title'] ?? '',
            'description' => $_POST['description'] ?? '',
            'instructions' => $_POST['instructions'] ?? '',
            'type' => $_POST['type'] ?? 'quiz',
            'duration_minutes' => !empty($_POST['duration_minutes']) ? (int)$_POST['duration_minutes'] : null,
            'max_attempts' => (int)($_POST['max_attempts'] ?? 1),
            'pass_percentage' => (float)($_POST['pass_percentage'] ?? 50),
            'shuffle_questions' => isset($_POST['shuffle_questions']) ? 1 : 0,
            'shuffle_options' => isset($_POST['shuffle_options']) ? 1 : 0,
            'show_results' => $_POST['show_results'] ?? 'after_submit',
            'show_correct_answers' => isset($_POST['show_correct_answers']) ? 1 : 0,
            'available_from' => !empty($_POST['available_from']) ? $_POST['available_from'] : null,
            'available_until' => !empty($_POST['available_until']) ? $_POST['available_until'] : null,
            'module_id' => !empty($_POST['module_id']) ? (int)$_POST['module_id'] : null,
            'lesson_id' => !empty($_POST['lesson_id']) ? (int)$_POST['lesson_id'] : null
        ];

        $result = $this->assessmentService->createAssessment($data, Auth::id());

        if ($result['success']) {
            Session::setFlash('success', $result['message']);
            $this->redirect("/assessments/{$result['data']['id']}/builder");
        } else {
            Session::setFlash('error', $result['message']);
            Session::set('form_data', $_POST);
            Session::set('form_errors', $result['errors'] ?? []);
            $this->redirect("/courses/$courseId/assessments/create");
        }
    }

    /**
     * Show edit assessment form
     */
    public function edit(int $id): void
    {
        Auth::requireRole(['Super Admin', 'Admin', 'Trainer']);

        $result = $this->assessmentService->getAssessment($id);

        if (!$result['success']) {
            Session::setFlash('error', $result['message']);
            $this->redirect('/dashboard');
        }

        $this->render('assessments/edit', [
            'assessment' => $result['data']
        ]);
    }

    /**
     * Update assessment
     */
    public function update(int $id): void
    {
        Auth::requireRole(['Super Admin', 'Admin', 'Trainer']);

        $data = [
            'title' => $_POST['title'] ?? '',
            'description' => $_POST['description'] ?? '',
            'instructions' => $_POST['instructions'] ?? '',
            'type' => $_POST['type'] ?? 'quiz',
            'duration_minutes' => !empty($_POST['duration_minutes']) ? (int)$_POST['duration_minutes'] : null,
            'max_attempts' => (int)($_POST['max_attempts'] ?? 1),
            'pass_percentage' => (float)($_POST['pass_percentage'] ?? 50),
            'shuffle_questions' => isset($_POST['shuffle_questions']) ? 1 : 0,
            'shuffle_options' => isset($_POST['shuffle_options']) ? 1 : 0,
            'show_results' => $_POST['show_results'] ?? 'after_submit',
            'show_correct_answers' => isset($_POST['show_correct_answers']) ? 1 : 0,
            'available_from' => !empty($_POST['available_from']) ? $_POST['available_from'] : null,
            'available_until' => !empty($_POST['available_until']) ? $_POST['available_until'] : null
        ];

        $result = $this->assessmentService->updateAssessment($id, $data);

        if ($result['success']) {
            Session::setFlash('success', $result['message']);
            $this->redirect("/assessments/$id/edit");
        } else {
            Session::setFlash('error', $result['message']);
            Session::set('form_errors', $result['errors'] ?? []);
            $this->redirect("/assessments/$id/edit");
        }
    }

    /**
     * Delete assessment
     */
    public function destroy(int $id): void
    {
        Auth::requireRole(['Super Admin', 'Admin', 'Trainer']);

        $result = $this->assessmentService->deleteAssessment($id);

        if ($result['success']) {
            Session::setFlash('success', $result['message']);
        } else {
            Session::setFlash('error', $result['message']);
        }

        // Get assessment to find course_id for redirect
        $assessment = $this->assessmentService->getAssessment($id);
        $courseId = $assessment['data']['course_id'] ?? null;

        if ($courseId) {
            $this->redirect("/courses/$courseId/assessments");
        } else {
            $this->redirect('/dashboard');
        }
    }

    /**
     * Show assessment builder (question management)
     */
    public function builder(int $id): void
    {
        Auth::requireRole(['Super Admin', 'Admin', 'Trainer']);

        $result = $this->assessmentService->getAssessment($id);

        if (!$result['success']) {
            Session::setFlash('error', $result['message']);
            $this->redirect('/dashboard');
        }

        $assessment = $result['data'];

        // Get questions
        $questionsResult = $this->questionService->getQuestionsForTaking($id, false);
        $questions = $questionsResult['success'] ? $questionsResult['data'] : [];

        $this->render('assessments/builder', [
            'assessment' => $assessment,
            'questions' => $questions
        ]);
    }

    /**
     * Publish assessment
     */
    public function publish(int $id): void
    {
        Auth::requireRole(['Super Admin', 'Admin', 'Trainer']);

        $result = $this->assessmentService->publishAssessment($id);

        if ($result['success']) {
            Session::setFlash('success', $result['message']);
        } else {
            Session::setFlash('error', $result['message']);
        }

        $this->redirect("/assessments/$id/builder");
    }

    /**
     * Archive assessment
     */
    public function archive(int $id): void
    {
        Auth::requireRole(['Super Admin', 'Admin', 'Trainer']);

        $result = $this->assessmentService->archiveAssessment($id);

        if ($result['success']) {
            Session::setFlash('success', $result['message']);
        } else {
            Session::setFlash('error', $result['message']);
        }

        $this->redirect("/assessments/$id/edit");
    }

    /**
     * Duplicate assessment
     */
    public function duplicate(int $id): void
    {
        Auth::requireRole(['Super Admin', 'Admin', 'Trainer']);

        $result = $this->assessmentService->duplicateAssessment($id, Auth::id());

        if ($result['success']) {
            Session::setFlash('success', $result['message']);
            $this->redirect("/assessments/{$result['data']['id']}/builder");
        } else {
            Session::setFlash('error', $result['message']);
            $this->redirect("/assessments/$id/builder");
        }
    }

    /**
     * Show assessment instructions (pre-quiz page)
     */
    public function instructions(int $id): void
    {
        $user = Auth::user();

        // Check access
        $accessCheck = $this->assessmentService->canUserAccessAssessment($user['id'], $id);
        if (!$accessCheck['success']) {
            Session::setFlash('error', $accessCheck['message']);
            $this->redirect('/dashboard');
        }

        $result = $this->assessmentService->getAssessmentWithStatistics($id);
        $assessment = $result['data'];

        // Check if can start new attempt
        $canStart = $this->assessmentService->canUserStartAttempt($user['id'], $id);

        $this->render('assessments/instructions', [
            'assessment' => $assessment,
            'can_start' => $canStart['success'],
            'start_message' => $canStart['message'],
            'attempts_data' => $canStart['data'] ?? null
        ]);
    }

    /**
     * Show assessment results
     */
    public function results(int $assessmentId, int $submissionId): void
    {
        $user = Auth::user();

        // This will be handled by SubmissionController
        $this->redirect("/submissions/$submissionId/review");
    }

    /**
     * View assessment statistics (trainer/admin)
     */
    public function statistics(int $id): void
    {
        Auth::requireRole(['Super Admin', 'Admin', 'Trainer']);

        $result = $this->assessmentService->getAssessmentWithStatistics($id);

        if (!$result['success']) {
            Session::setFlash('error', $result['message']);
            $this->redirect('/dashboard');
        }

        $this->render('assessments/statistics', [
            'assessment' => $result['data']
        ]);
    }
}
