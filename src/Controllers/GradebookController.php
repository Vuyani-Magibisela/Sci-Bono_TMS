<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Core\Session;
use App\Services\GradebookService;
use App\Core\Database;

/**
 * Gradebook Controller
 *
 * Handles gradebook views and grade reporting
 */
class GradebookController extends Controller
{
    private GradebookService $gradebookService;

    public function __construct()
    {
        parent::__construct();
        $db = Database::getInstance();
        $this->gradebookService = new GradebookService($db);
    }

    /**
     * Show course gradebook
     */
    public function courseGradebook(int $courseId): void
    {
        Auth::requireRole(['Super Admin', 'Admin', 'Trainer']);

        $result = $this->gradebookService->getCourseGradebook($courseId);

        if (!$result['success']) {
            Session::setFlash('error', $result['message']);
            $this->redirect('/dashboard');
        }

        $this->render('gradebook/course', [
            'course_id' => $courseId,
            'assessments' => $result['data']['assessments'],
            'students' => $result['data']['students']
        ]);
    }

    /**
     * Show assessment gradebook
     */
    public function assessmentGradebook(int $assessmentId): void
    {
        Auth::requireRole(['Super Admin', 'Admin', 'Trainer']);

        $result = $this->gradebookService->getAssessmentGradebook($assessmentId);

        if (!$result['success']) {
            Session::setFlash('error', $result['message']);
            $this->redirect('/dashboard');
        }

        // Get statistics
        $statsResult = $this->gradebookService->getGradeStatistics($assessmentId);
        $distributionResult = $this->gradebookService->getGradeDistribution($assessmentId);

        $this->render('gradebook/assessment', [
            'assessment' => $result['data']['assessment'],
            'students' => $result['data']['students'],
            'statistics' => $statsResult['data'],
            'distribution' => $distributionResult['data']
        ]);
    }

    /**
     * Show student gradebook (student view)
     */
    public function studentGradebook(int $courseId): void
    {
        $user = Auth::user();

        $result = $this->gradebookService->getUserGradebook($user['id'], $courseId);

        if (!$result['success']) {
            Session::setFlash('error', $result['message']);
            $this->redirect('/dashboard');
        }

        // Get performance summary
        $performanceResult = $this->gradebookService->getStudentPerformanceSummary($user['id'], $courseId);

        $this->render('gradebook/student', [
            'course_id' => $courseId,
            'user' => $result['data']['user'],
            'enrollment' => $result['data']['enrollment'],
            'grades' => $result['data']['grades'],
            'overall_grade' => $result['data']['overall_grade'],
            'performance' => $performanceResult['data']
        ]);
    }

    /**
     * Export gradebook to CSV
     */
    public function export(int $courseId): void
    {
        Auth::requireRole(['Super Admin', 'Admin', 'Trainer']);

        $result = $this->gradebookService->exportGradebookCsv($courseId);

        if (!$result['success']) {
            Session::setFlash('error', $result['message']);
            $this->redirect("/courses/$courseId/gradebook");
        }

        // Send CSV file
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $result['data']['filename'] . '"');
        echo $result['data']['csv'];
        exit;
    }

    /**
     * Get grade statistics (AJAX)
     */
    public function getStatistics(int $assessmentId): void
    {
        Auth::requireRole(['Super Admin', 'Admin', 'Trainer']);

        $result = $this->gradebookService->getGradeStatistics($assessmentId);

        $this->jsonResponse($result);
    }

    /**
     * Get grade distribution (AJAX)
     */
    public function getDistribution(int $assessmentId): void
    {
        Auth::requireRole(['Super Admin', 'Admin', 'Trainer']);

        $result = $this->gradebookService->getGradeDistribution($assessmentId);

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
