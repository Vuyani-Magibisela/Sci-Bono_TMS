<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Core\Session;
use App\Services\GradingService;
use App\Services\SubmissionService;
use App\Core\Database;

/**
 * Grading Controller
 *
 * Handles manual grading interface and operations
 */
class GradingController extends Controller
{
    private GradingService $gradingService;
    private SubmissionService $submissionService;

    public function __construct()
    {
        parent::__construct();
        $db = Database::getInstance();
        $this->gradingService = new GradingService($db);
        $this->submissionService = new SubmissionService($db);
    }

    /**
     * List submissions needing grading
     */
    public function index(int $assessmentId = null): void
    {
        Auth::requireRole(['Super Admin', 'Admin', 'Trainer']);

        $result = $this->submissionService->getPendingGrading($assessmentId);

        $this->render('grading/index', [
            'assessment_id' => $assessmentId,
            'submissions' => $result['data']
        ]);
    }

    /**
     * Show grading interface for specific submission
     */
    public function gradeView(int $submissionId): void
    {
        Auth::requireRole(['Super Admin', 'Admin', 'Trainer']);

        $result = $this->submissionService->getSubmission($submissionId);

        if (!$result['success']) {
            Session::setFlash('error', $result['message']);
            $this->redirect('/grading');
        }

        $this->render('grading/grade', [
            'submission' => $result['data']['submission'],
            'answers' => $result['data']['answers']
        ]);
    }

    /**
     * Save grades for submission
     */
    public function saveGrades(int $submissionId): void
    {
        Auth::requireRole(['Super Admin', 'Admin', 'Trainer']);

        $gradingData = $_POST['grades'] ?? [];

        $result = $this->gradingService->bulkManualGrade($gradingData);

        if ($result['success']) {
            // Calculate final score
            $this->gradingService->calculateSubmissionScore($submissionId);

            Session::setFlash('success', 'Grades saved successfully');
        } else {
            Session::setFlash('error', $result['message']);
        }

        $this->redirect("/submissions/$submissionId/grade");
    }

    /**
     * Grade single answer (AJAX)
     */
    public function gradeAnswer(int $answerId): void
    {
        Auth::requireRole(['Super Admin', 'Admin', 'Trainer']);

        $pointsEarned = (float)($_POST['points_earned'] ?? 0);
        $feedback = $_POST['feedback'] ?? null;

        $result = $this->gradingService->manuallyGradeAnswer($answerId, $pointsEarned, $feedback);

        $this->jsonResponse($result);
    }

    /**
     * Release grades for assessment
     */
    public function releaseGrades(int $assessmentId): void
    {
        Auth::requireRole(['Super Admin', 'Admin', 'Trainer']);

        $result = $this->gradingService->bulkReleaseGrades($assessmentId);

        if ($result['success']) {
            Session::setFlash('success', $result['message']);
        } else {
            Session::setFlash('error', $result['message']);
        }

        $this->redirect("/assessments/$assessmentId/grading");
    }

    /**
     * Release single submission grade
     */
    public function releaseGrade(int $submissionId): void
    {
        Auth::requireRole(['Super Admin', 'Admin', 'Trainer']);

        $result = $this->gradingService->releaseGrades($submissionId);

        if ($result['success']) {
            Session::setFlash('success', $result['message']);
        } else {
            Session::setFlash('error', $result['message']);
        }

        $this->redirect("/submissions/$submissionId/grade");
    }

    /**
     * Get grading progress (AJAX)
     */
    public function getProgress(int $assessmentId): void
    {
        Auth::requireRole(['Super Admin', 'Admin', 'Trainer']);

        $result = $this->gradingService->getGradingProgress($assessmentId);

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
