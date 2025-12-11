<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Core\Session;
use App\Services\SubmissionService;
use App\Services\AssessmentService;
use App\Services\QuestionService;
use App\Services\FileService;
use App\Repositories\EnrollmentRepository;
use App\Repositories\QuestionRepository;
use App\Core\Database;

/**
 * Submission Controller
 *
 * Handles quiz taking, submission, and review
 */
class SubmissionController extends Controller
{
    private SubmissionService $submissionService;
    private AssessmentService $assessmentService;
    private QuestionService $questionService;
    private FileService $fileService;
    private EnrollmentRepository $enrollmentRepo;
    private QuestionRepository $questionRepo;

    public function __construct()
    {
        parent::__construct();
        $db = Database::getInstance();
        $this->submissionService = new SubmissionService($db);
        $this->assessmentService = new AssessmentService($db);
        $this->questionService = new QuestionService($db);
        $this->fileService = new FileService();
        $this->enrollmentRepo = new EnrollmentRepository($db);
        $this->questionRepo = new QuestionRepository($db);
    }

    /**
     * Start new assessment attempt
     */
    public function startAttempt(int $assessmentId): void
    {
        $user = Auth::user();

        // Get assessment
        $assessmentResult = $this->assessmentService->getAssessment($assessmentId);
        if (!$assessmentResult['success']) {
            $this->jsonResponse($assessmentResult);
            return;
        }

        $assessment = $assessmentResult['data'];

        // Get enrollment
        $enrollment = $this->enrollmentRepo->findByUserAndCourse($user['id'], $assessment['course_id']);
        if (!$enrollment) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'You are not enrolled in this course'
            ]);
            return;
        }

        // Check if can start
        $canStart = $this->assessmentService->canUserStartAttempt($user['id'], $assessmentId);
        if (!$canStart['success']) {
            // Check if there's an in-progress attempt
            if (isset($canStart['data']['submission_id'])) {
                $this->jsonResponse([
                    'success' => true,
                    'redirect' => "/submissions/{$canStart['data']['submission_id']}/take"
                ]);
                return;
            }

            $this->jsonResponse($canStart);
            return;
        }

        // Start attempt
        $result = $this->submissionService->startAttempt($user['id'], $assessmentId, $enrollment['id']);

        if ($result['success']) {
            $result['redirect'] = "/submissions/{$result['data']['id']}/take";
        }

        $this->jsonResponse($result);
    }

    /**
     * Take assessment (main quiz interface)
     */
    public function take(int $submissionId): void
    {
        $user = Auth::user();

        // Get submission
        $result = $this->submissionService->getSubmission($submissionId);

        if (!$result['success']) {
            Session::setFlash('error', $result['message']);
            $this->redirect('/dashboard');
        }

        $submission = $result['data']['submission'];
        $answers = $result['data']['answers'];

        // Check ownership
        if ($submission['user_id'] != $user['id']) {
            Session::setFlash('error', 'Access denied');
            $this->redirect('/dashboard');
        }

        // Check if submission is in progress
        if ($submission['status'] !== 'in_progress') {
            Session::setFlash('error', 'This assessment has already been submitted');
            $this->redirect("/submissions/$submissionId/review");
        }

        // Get questions with options (for taking)
        $questionsResult = $this->questionService->getQuestionsForTaking($submission['assessment_id'], false);
        $questions = $questionsResult['data'];

        // Get time remaining
        $timeResult = $this->submissionService->getTimeRemaining($submissionId);
        $timeData = $timeResult['data'] ?? [];

        $this->render('submissions/take', [
            'submission' => $submission,
            'questions' => $questions,
            'answers' => $answers,
            'time_data' => $timeData
        ]);
    }

    /**
     * Save answer (AJAX)
     */
    public function saveAnswer(int $submissionId): void
    {
        $user = Auth::user();

        // Validate ownership
        $result = $this->submissionService->getSubmission($submissionId);
        if (!$result['success'] || $result['data']['submission']['user_id'] != $user['id']) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Access denied'
            ]);
            return;
        }

        $questionId = (int)($_POST['question_id'] ?? 0);
        $answerData = $this->parseAnswerData($_POST);

        $result = $this->submissionService->saveAnswer($submissionId, $questionId, $answerData);

        $this->jsonResponse($result);
    }

    /**
     * Auto-save progress (bulk save - AJAX)
     */
    public function saveProgress(int $submissionId): void
    {
        $user = Auth::user();

        // Validate ownership
        $result = $this->submissionService->getSubmission($submissionId);
        if (!$result['success'] || $result['data']['submission']['user_id'] != $user['id']) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Access denied'
            ]);
            return;
        }

        $answers = $_POST['answers'] ?? [];
        $parsedAnswers = [];

        foreach ($answers as $questionId => $answerData) {
            $parsedAnswers[$questionId] = $this->parseAnswerData($answerData);
        }

        $result = $this->submissionService->autoSaveProgress($submissionId, $parsedAnswers);

        $this->jsonResponse($result);
    }

    /**
     * Submit assessment
     */
    public function submit(int $submissionId): void
    {
        $user = Auth::user();

        // Validate ownership
        $result = $this->submissionService->getSubmission($submissionId);
        if (!$result['success'] || $result['data']['submission']['user_id'] != $user['id']) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Access denied'
            ]);
            return;
        }

        $result = $this->submissionService->submitAssessment($submissionId);

        if ($result['success']) {
            $result['redirect'] = "/submissions/$submissionId/review";
        }

        $this->jsonResponse($result);
    }

    /**
     * Review submission (student view)
     */
    public function review(int $submissionId): void
    {
        $user = Auth::user();

        $result = $this->submissionService->getSubmissionForReview($submissionId, $user['id']);

        if (!$result['success']) {
            Session::setFlash('error', $result['message']);
            $this->redirect('/dashboard');
        }

        $this->render('submissions/review', [
            'submission' => $result['data']['submission'],
            'assessment' => $result['data']['assessment'],
            'answers' => $result['data']['answers']
        ]);
    }

    /**
     * Upload file for file_upload question
     */
    public function uploadFile(int $submissionId): void
    {
        $user = Auth::user();

        // Validate ownership
        $result = $this->submissionService->getSubmission($submissionId);
        if (!$result['success'] || $result['data']['submission']['user_id'] != $user['id']) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Access denied'
            ]);
            return;
        }

        if (!isset($_FILES['file'])) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'No file uploaded'
            ]);
            return;
        }

        $questionId = (int)($_POST['question_id'] ?? 0);
        $file = $_FILES['file'];

        // Get question settings for file validation
        $question = $this->questionRepo->findById($questionId);
        if (!$question) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Question not found'
            ]);
            return;
        }

        // Parse settings JSON (contains allowed_types and max_size for file uploads)
        $settings = json_decode($question['settings'] ?? '{}', true);
        $allowedTypes = $settings['allowed_types'] ?? ['pdf', 'doc', 'docx', 'txt'];
        $maxSizeMB = $settings['max_size'] ?? 10; // Default 10MB
        $maxSizeBytes = $maxSizeMB * 1024 * 1024;

        // Validate file with comprehensive security checks
        $validation = $this->fileService->validateSubmissionFile($file, $allowedTypes, $maxSizeBytes);

        if (!$validation['valid']) {
            $this->jsonResponse([
                'success' => false,
                'message' => $validation['message'],
                'details' => $validation['details'] ?? []
            ]);
            return;
        }

        // Secure file storage
        $uploadDir = __DIR__ . '/../../storage/uploads/submissions/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        // Use secure filename generation (not predictable uniqid)
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $fileName = $this->fileService->generateSecureFilename($ext);
        $filePath = $uploadDir . $fileName;

        // Move uploaded file
        if (!move_uploaded_file($file['tmp_name'], $filePath)) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Failed to save file'
            ]);
            return;
        }

        // Save answer with file path
        $result = $this->submissionService->uploadFileAnswer(
            $submissionId,
            $questionId,
            'uploads/submissions/' . $fileName
        );

        $this->jsonResponse($result);
    }

    /**
     * Get time remaining (AJAX)
     */
    public function getTimeRemaining(int $submissionId): void
    {
        $user = Auth::user();

        // Validate ownership
        $result = $this->submissionService->getSubmission($submissionId);
        if (!$result['success'] || $result['data']['submission']['user_id'] != $user['id']) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Access denied'
            ]);
            return;
        }

        $result = $this->submissionService->getTimeRemaining($submissionId);

        $this->jsonResponse($result);
    }

    /**
     * View submission history
     */
    public function history(int $userId, int $assessmentId): void
    {
        $currentUser = Auth::user();

        // Check permission (own history or trainer/admin)
        if ($currentUser['id'] != $userId && !Auth::hasRole(['Super Admin', 'Admin', 'Trainer'])) {
            Session::setFlash('error', 'Access denied');
            $this->redirect('/dashboard');
        }

        $result = $this->submissionService->getUserAttempts($userId, $assessmentId);

        $this->render('submissions/history', [
            'user_id' => $userId,
            'assessment_id' => $assessmentId,
            'submissions' => $result['data']
        ]);
    }

    /**
     * Parse answer data from POST
     */
    private function parseAnswerData(array $data): array
    {
        $answerData = [];

        // Text answer
        if (isset($data['answer_text'])) {
            $answerData['answer_text'] = $data['answer_text'];
        }

        // Selected options (MCQ, MSQ, T/F)
        if (isset($data['selected_option_ids'])) {
            $answerData['selected_option_ids'] = is_array($data['selected_option_ids'])
                ? $data['selected_option_ids']
                : [$data['selected_option_ids']];
        }

        // Matching pairs
        if (isset($data['matching_pairs'])) {
            $answerData['matching_pairs'] = $data['matching_pairs'];
        }

        // File path (handled separately in uploadFile)
        if (isset($data['uploaded_file_path'])) {
            $answerData['uploaded_file_path'] = $data['uploaded_file_path'];
        }

        return $answerData;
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
