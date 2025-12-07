<?php

namespace App\Services;

use App\Repositories\AssessmentSubmissionRepository;
use App\Repositories\QuestionAnswerRepository;
use App\Repositories\AssessmentRepository;
use App\Repositories\QuestionRepository;
use App\Repositories\EnrollmentRepository;
use App\Core\Database;

/**
 * Submission Service
 *
 * Business logic for managing assessment submissions and quiz taking
 */
class SubmissionService
{
    private AssessmentSubmissionRepository $submissionRepo;
    private QuestionAnswerRepository $answerRepo;
    private AssessmentRepository $assessmentRepo;
    private QuestionRepository $questionRepo;
    private EnrollmentRepository $enrollmentRepo;
    private GradingService $gradingService;

    public function __construct(Database $db)
    {
        $this->submissionRepo = new AssessmentSubmissionRepository($db);
        $this->answerRepo = new QuestionAnswerRepository($db);
        $this->assessmentRepo = new AssessmentRepository($db);
        $this->questionRepo = new QuestionRepository($db);
        $this->enrollmentRepo = new EnrollmentRepository($db);
        $this->gradingService = new GradingService($db);
    }

    /**
     * Start new assessment attempt
     */
    public function startAttempt(int $userId, int $assessmentId, int $enrollmentId): array
    {
        $assessment = $this->assessmentRepo->findById($assessmentId);
        if (!$assessment) {
            return [
                'success' => false,
                'message' => 'Assessment not found'
            ];
        }

        // Check if user already has attempt in progress
        $currentAttempt = $this->submissionRepo->findCurrentAttempt($userId, $assessmentId);
        if ($currentAttempt) {
            return [
                'success' => false,
                'message' => 'You already have an attempt in progress',
                'data' => ['submission_id' => $currentAttempt['id']]
            ];
        }

        // Check attempt limit
        $attemptCount = $this->submissionRepo->getAttemptCount($userId, $assessmentId);
        if ($attemptCount >= $assessment['max_attempts']) {
            return [
                'success' => false,
                'message' => 'You have reached the maximum number of attempts'
            ];
        }

        // Get next attempt number
        $attemptNumber = $this->submissionRepo->getNextAttemptNumber($userId, $assessmentId);

        // Create submission
        $submissionData = [
            'user_id' => $userId,
            'assessment_id' => $assessmentId,
            'enrollment_id' => $enrollmentId,
            'attempt_number' => $attemptNumber,
            'status' => 'in_progress',
            'started_at' => date('Y-m-d H:i:s')
        ];

        $submissionId = $this->submissionRepo->create($submissionData);

        return [
            'success' => true,
            'message' => 'Assessment started successfully',
            'data' => $this->submissionRepo->findById($submissionId)
        ];
    }

    /**
     * Save answer for a question
     */
    public function saveAnswer(int $submissionId, int $questionId, array $answerData): array
    {
        $submission = $this->submissionRepo->findById($submissionId);
        if (!$submission) {
            return [
                'success' => false,
                'message' => 'Submission not found'
            ];
        }

        if ($submission['status'] !== 'in_progress') {
            return [
                'success' => false,
                'message' => 'This submission is no longer active'
            ];
        }

        // Check time limit
        if ($this->submissionRepo->isTimeLimitExceeded($submissionId)) {
            // Auto-submit
            $this->submitAssessment($submissionId);
            return [
                'success' => false,
                'message' => 'Time limit exceeded. Assessment has been submitted automatically.'
            ];
        }

        // Validate question belongs to assessment
        $question = $this->questionRepo->findById($questionId);
        if (!$question || $question['assessment_id'] != $submission['assessment_id']) {
            return [
                'success' => false,
                'message' => 'Invalid question'
            ];
        }

        // Save or update answer
        $answerId = $this->answerRepo->saveAnswer($submissionId, $questionId, $answerData);

        return [
            'success' => true,
            'message' => 'Answer saved successfully',
            'data' => ['answer_id' => $answerId]
        ];
    }

    /**
     * Auto-save progress (bulk save answers)
     */
    public function autoSaveProgress(int $submissionId, array $answers): array
    {
        $submission = $this->submissionRepo->findById($submissionId);
        if (!$submission) {
            return [
                'success' => false,
                'message' => 'Submission not found'
            ];
        }

        if ($submission['status'] !== 'in_progress') {
            return [
                'success' => false,
                'message' => 'This submission is no longer active'
            ];
        }

        // Check time limit
        if ($this->submissionRepo->isTimeLimitExceeded($submissionId)) {
            $this->submitAssessment($submissionId);
            return [
                'success' => false,
                'message' => 'Time limit exceeded. Assessment has been submitted automatically.'
            ];
        }

        // Bulk save answers
        $this->answerRepo->bulkSaveAnswers($submissionId, $answers);

        // Update time spent
        if ($submission['started_at']) {
            $timeSpent = time() - strtotime($submission['started_at']);
            $this->submissionRepo->updateTimeSpent($submissionId, $timeSpent);
        }

        return [
            'success' => true,
            'message' => 'Progress saved successfully'
        ];
    }

    /**
     * Submit assessment
     */
    public function submitAssessment(int $submissionId): array
    {
        $submission = $this->submissionRepo->findById($submissionId);
        if (!$submission) {
            return [
                'success' => false,
                'message' => 'Submission not found'
            ];
        }

        if ($submission['status'] !== 'in_progress') {
            return [
                'success' => false,
                'message' => 'This submission has already been submitted'
            ];
        }

        // Calculate time spent
        if ($submission['started_at']) {
            $timeSpent = time() - strtotime($submission['started_at']);
            $this->submissionRepo->updateTimeSpent($submissionId, $timeSpent);
        }

        // Mark as submitted
        $this->submissionRepo->markSubmitted($submissionId);

        // Auto-grade objective questions
        $this->gradingService->autoGradeSubmission($submissionId);

        // Check if all questions are auto-gradable
        $allGraded = $this->answerRepo->allGraded($submissionId);
        if ($allGraded) {
            // Calculate final score
            $this->gradingService->calculateSubmissionScore($submissionId);
        }

        return [
            'success' => true,
            'message' => 'Assessment submitted successfully',
            'data' => $this->submissionRepo->findById($submissionId)
        ];
    }

    /**
     * Get submission with answers
     */
    public function getSubmission(int $submissionId): array
    {
        $submission = $this->submissionRepo->findById($submissionId);
        if (!$submission) {
            return [
                'success' => false,
                'message' => 'Submission not found'
            ];
        }

        $answers = $this->answerRepo->findBySubmissionWithQuestions($submissionId);

        return [
            'success' => true,
            'data' => [
                'submission' => $submission,
                'answers' => $answers
            ]
        ];
    }

    /**
     * Get submission for review (student view)
     */
    public function getSubmissionForReview(int $submissionId, int $userId): array
    {
        $submission = $this->submissionRepo->findById($submissionId);
        if (!$submission) {
            return [
                'success' => false,
                'message' => 'Submission not found'
            ];
        }

        // Check ownership
        if ($submission['user_id'] != $userId) {
            return [
                'success' => false,
                'message' => 'You do not have permission to view this submission'
            ];
        }

        // Check if results should be shown
        $assessment = $this->assessmentRepo->findById($submission['assessment_id']);
        if ($assessment['show_results'] === 'never') {
            return [
                'success' => false,
                'message' => 'Results are not available for this assessment'
            ];
        }

        if ($assessment['show_results'] === 'after_deadline' && $assessment['available_until']) {
            if (time() < strtotime($assessment['available_until'])) {
                return [
                    'success' => false,
                    'message' => 'Results will be available after the deadline'
                ];
            }
        }

        $answers = $this->answerRepo->findBySubmissionWithQuestions($submissionId);

        // Remove sensitive data based on settings
        if (!$assessment['show_correct_answers']) {
            foreach ($answers as &$answer) {
                foreach ($answer['options'] as &$option) {
                    unset($option['is_correct']);
                }
            }
        }

        return [
            'success' => true,
            'data' => [
                'submission' => $submission,
                'assessment' => $assessment,
                'answers' => $answers
            ]
        ];
    }

    /**
     * Get user's submission history for an assessment
     */
    public function getUserAttempts(int $userId, int $assessmentId): array
    {
        $submissions = $this->submissionRepo->findByUserAndAssessment($userId, $assessmentId);

        return [
            'success' => true,
            'data' => $submissions
        ];
    }

    /**
     * Get current attempt for user
     */
    public function getCurrentAttempt(int $userId, int $assessmentId): array
    {
        $attempt = $this->submissionRepo->findCurrentAttempt($userId, $assessmentId);

        if (!$attempt) {
            return [
                'success' => false,
                'message' => 'No active attempt found'
            ];
        }

        return [
            'success' => true,
            'data' => $attempt
        ];
    }

    /**
     * Check time remaining for submission
     */
    public function getTimeRemaining(int $submissionId): array
    {
        $submission = $this->submissionRepo->findById($submissionId);
        if (!$submission) {
            return [
                'success' => false,
                'message' => 'Submission not found'
            ];
        }

        if (!$submission['duration_minutes'] || !$submission['started_at']) {
            return [
                'success' => true,
                'data' => ['has_time_limit' => false]
            ];
        }

        $elapsed = time() - strtotime($submission['started_at']);
        $limit = $submission['duration_minutes'] * 60;
        $remaining = max(0, $limit - $elapsed);

        return [
            'success' => true,
            'data' => [
                'has_time_limit' => true,
                'time_limit_seconds' => $limit,
                'time_elapsed_seconds' => $elapsed,
                'time_remaining_seconds' => $remaining,
                'is_expired' => $remaining === 0
            ]
        ];
    }

    /**
     * Delete submission (admin/trainer only)
     */
    public function deleteSubmission(int $submissionId): array
    {
        $submission = $this->submissionRepo->findById($submissionId);
        if (!$submission) {
            return [
                'success' => false,
                'message' => 'Submission not found'
            ];
        }

        // Delete answers first
        $this->answerRepo->deleteBySubmissionId($submissionId);

        // Delete submission
        $this->submissionRepo->delete($submissionId);

        return [
            'success' => true,
            'message' => 'Submission deleted successfully'
        ];
    }

    /**
     * Get pending submissions for grading
     */
    public function getPendingGrading(int $assessmentId = null): array
    {
        $submissions = $this->submissionRepo->getPendingGrading($assessmentId);

        return [
            'success' => true,
            'data' => $submissions
        ];
    }

    /**
     * Upload file answer
     */
    public function uploadFileAnswer(int $submissionId, int $questionId, string $filePath): array
    {
        $submission = $this->submissionRepo->findById($submissionId);
        if (!$submission || $submission['status'] !== 'in_progress') {
            return [
                'success' => false,
                'message' => 'Invalid submission'
            ];
        }

        $question = $this->questionRepo->findById($questionId);
        if (!$question || $question['type'] !== 'file_upload') {
            return [
                'success' => false,
                'message' => 'Invalid question type'
            ];
        }

        // Save answer with file path
        $answerData = [
            'uploaded_file_path' => $filePath
        ];

        $answerId = $this->answerRepo->saveAnswer($submissionId, $questionId, $answerData);

        return [
            'success' => true,
            'message' => 'File uploaded successfully',
            'data' => ['answer_id' => $answerId]
        ];
    }
}
