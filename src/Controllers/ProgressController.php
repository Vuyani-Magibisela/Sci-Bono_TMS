<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Services\ProgressService;
use App\Services\EnrollmentService;
use App\Repositories\ProgressRepository;
use App\Repositories\EnrollmentRepository;
use App\Repositories\CourseRepository;
use App\Repositories\UserRepository;

/**
 * Progress Controller
 *
 * Handles progress tracking API endpoints
 */
class ProgressController extends Controller
{
    private ProgressService $progressService;
    private EnrollmentService $enrollmentService;
    private ProgressRepository $progressRepository;
    private EnrollmentRepository $enrollmentRepository;

    public function __construct()
    {
        parent::__construct();

        $db = $this->app()->getDatabase();
        $auth = $this->auth();

        $this->progressRepository = new ProgressRepository($db);
        $this->enrollmentRepository = new EnrollmentRepository($db);
        $courseRepository = new CourseRepository($db);
        $userRepository = new UserRepository($db);

        $this->progressService = new ProgressService(
            $this->progressRepository,
            $this->enrollmentRepository,
            $auth
        );

        $this->enrollmentService = new EnrollmentService(
            $this->enrollmentRepository,
            $courseRepository,
            $userRepository,
            $this->progressRepository,
            $db,
            $auth
        );
    }

    /**
     * API: Mark lesson as complete
     */
    public function apiMarkComplete(): void
    {
        $enrollmentId = (int)$this->input('enrollment_id');
        $lessonId = (int)$this->input('lesson_id');

        if (!$enrollmentId || !$lessonId) {
            api_error('Missing required parameters: enrollment_id and lesson_id');
            return;
        }

        $result = $this->progressService->markLessonComplete($enrollmentId, $lessonId);

        if ($result['success']) {
            api_success($result, $result['message']);
        } else {
            api_error($result['message']);
        }
    }

    /**
     * API: Mark lesson as incomplete
     */
    public function apiMarkIncomplete(): void
    {
        $enrollmentId = (int)$this->input('enrollment_id');
        $lessonId = (int)$this->input('lesson_id');

        if (!$enrollmentId || !$lessonId) {
            api_error('Missing required parameters: enrollment_id and lesson_id');
            return;
        }

        $result = $this->progressService->markLessonIncomplete($enrollmentId, $lessonId);

        if ($result['success']) {
            api_success($result, $result['message']);
        } else {
            api_error($result['message']);
        }
    }

    /**
     * API: Track lesson access
     */
    public function apiTrackAccess(): void
    {
        $enrollmentId = (int)$this->input('enrollment_id');
        $lessonId = (int)$this->input('lesson_id');

        if (!$enrollmentId || !$lessonId) {
            api_error('Missing required parameters');
            return;
        }

        $result = $this->progressService->trackLessonAccess($enrollmentId, $lessonId);

        if ($result['success']) {
            api_success(null, $result['message']);
        } else {
            api_error($result['message']);
        }
    }

    /**
     * API: Update time spent
     */
    public function apiUpdateTime(): void
    {
        $enrollmentId = (int)$this->input('enrollment_id');
        $lessonId = (int)$this->input('lesson_id');
        $seconds = (int)$this->input('seconds');

        if (!$enrollmentId || !$lessonId || $seconds <= 0) {
            api_error('Invalid parameters');
            return;
        }

        $result = $this->progressService->updateTimeSpent($enrollmentId, $lessonId, $seconds);

        if ($result['success']) {
            api_success(null, $result['message']);
        } else {
            api_error($result['message']);
        }
    }

    /**
     * API: Save lesson notes
     */
    /**
     * Save lesson notes (Form submission)
     */
    public function saveNotes(): void
    {
        $enrollmentId = (int)$this->input('enrollment_id');
        $lessonId = (int)$this->input('lesson_id');
        $notes = $this->input('notes', '');

        if (!$enrollmentId || !$lessonId) {
            $this->session()->error('Missing required parameters.');
            $this->back();
            return;
        }

        $result = $this->progressService->saveNotes($enrollmentId, $lessonId, $notes);

        if ($result['success']) {
            $this->session()->success('Notes saved successfully!');
        } else {
            $this->session()->error($result['message']);
        }

        // Redirect back to the lesson page
        $this->redirect('/learn/lesson/' . $lessonId);
    }

    public function apiSaveNotes(): void
    {
        $enrollmentId = (int)$this->input('enrollment_id');
        $lessonId = (int)$this->input('lesson_id');
        $notes = $this->input('notes', '');

        if (!$enrollmentId || !$lessonId) {
            api_error('Missing required parameters');
            return;
        }

        $result = $this->progressService->saveNotes($enrollmentId, $lessonId, $notes);

        if ($result['success']) {
            api_success(null, $result['message']);
        } else {
            api_error($result['message']);
        }
    }

    /**
     * API: Get enrollment progress
     */
    public function apiGetProgress(int $enrollmentId): void
    {
        // Verify user has access to this enrollment
        $enrollment = $this->enrollmentRepository->findById($enrollmentId);
        
        if (!$enrollment) {
            api_not_found('Enrollment not found');
            return;
        }

        if ((int)$enrollment['user_id'] !== $this->auth()->id() && 
            !$this->auth()->hasRole(['super_admin', 'admin', 'trainer'])) {
            api_forbidden('Unauthorized access');
            return;
        }

        $progress = $this->progressService->getEnrollmentProgress($enrollmentId);

        api_success($progress);
    }

    /**
     * API: Get next lesson
     */
    public function apiGetNextLesson(int $enrollmentId): void
    {
        // Verify access
        $enrollment = $this->enrollmentRepository->findById($enrollmentId);
        
        if (!$enrollment) {
            api_not_found('Enrollment not found');
            return;
        }

        if ((int)$enrollment['user_id'] !== $this->auth()->id()) {
            api_forbidden('Unauthorized access');
            return;
        }

        $nextLesson = $this->progressService->getNextLesson($enrollmentId);

        api_success([
            'next_lesson' => $nextLesson
        ]);
    }

    /**
     * API: Get completion report
     */
    public function apiGetCompletionReport(int $enrollmentId): void
    {
        // Verify access
        $enrollment = $this->enrollmentRepository->findById($enrollmentId);
        
        if (!$enrollment) {
            api_not_found('Enrollment not found');
            return;
        }

        if ((int)$enrollment['user_id'] !== $this->auth()->id() && 
            !$this->auth()->hasRole(['super_admin', 'admin', 'trainer'])) {
            api_forbidden('Unauthorized access');
            return;
        }

        $report = $this->progressService->getCompletionReport($enrollmentId);

        api_success($report);
    }

    /**
     * API: Initialize progress for enrollment
     */
    public function apiInitializeProgress(): void
    {
        $enrollmentId = (int)$this->input('enrollment_id');

        if (!$enrollmentId) {
            api_error('Missing enrollment_id');
            return;
        }

        // Verify access
        $enrollment = $this->enrollmentRepository->findById($enrollmentId);
        
        if (!$enrollment) {
            api_not_found('Enrollment not found');
            return;
        }

        if ((int)$enrollment['user_id'] !== $this->auth()->id() && 
            !$this->auth()->hasRole(['super_admin', 'admin'])) {
            api_forbidden('Unauthorized access');
            return;
        }

        $result = $this->progressService->initializeEnrollment($enrollmentId);

        if ($result['success']) {
            api_success($result, $result['message']);
        } else {
            api_error($result['message']);
        }
    }

    /**
     * API: Bulk mark complete (admin/trainer only)
     */
    public function apiBulkMarkComplete(): void
    {
        $enrollmentId = (int)$this->input('enrollment_id');
        $lessonIds = $this->input('lesson_ids', []);

        if (!$enrollmentId || empty($lessonIds)) {
            api_error('Missing required parameters');
            return;
        }

        // Convert to array if string
        if (is_string($lessonIds)) {
            $lessonIds = json_decode($lessonIds, true) ?: [];
        }

        $result = $this->progressService->bulkMarkComplete($enrollmentId, $lessonIds);

        if ($result['success']) {
            api_success($result, $result['message']);
        } else {
            api_error($result['message']);
        }
    }

    /**
     * API: Reset progress (admin only)
     */
    public function apiResetProgress(): void
    {
        $enrollmentId = (int)$this->input('enrollment_id');

        if (!$enrollmentId) {
            api_error('Missing enrollment_id');
            return;
        }

        $result = $this->progressService->resetProgress($enrollmentId);

        if ($result['success']) {
            api_success(null, $result['message']);
        } else {
            api_error($result['message']);
        }
    }

    /**
     * View: Progress report page
     */
    public function viewReport(int $enrollmentId): void
    {
        // Verify access
        $enrollment = $this->enrollmentRepository->findById($enrollmentId);
        
        if (!$enrollment) {
            $this->session()->error('Enrollment not found.');
            $this->redirect('/enrollments/my-courses');
            return;
        }

        if ((int)$enrollment['user_id'] !== $this->auth()->id() && 
            !$this->auth()->hasRole(['super_admin', 'admin', 'trainer'])) {
            $this->session()->error('Unauthorized access.');
            $this->redirect('/enrollments/my-courses');
            return;
        }

        $report = $this->progressService->getCompletionReport($enrollmentId);

        $this->view('progress/report', [
            'enrollment' => $enrollment,
            'report' => $report,
            'page_title' => 'Progress Report - ' . $enrollment['course_title']
        ]);
    }
}
