<?php

namespace App\Services;

use App\Repositories\AssessmentRepository;
use App\Repositories\QuestionRepository;
use App\Repositories\AssessmentSubmissionRepository;
use App\Repositories\EnrollmentRepository;
use App\Core\Database;

/**
 * Assessment Service
 *
 * Business logic for managing assessments (quizzes, exams, assignments)
 */
class AssessmentService
{
    private AssessmentRepository $assessmentRepo;
    private QuestionRepository $questionRepo;
    private AssessmentSubmissionRepository $submissionRepo;
    private EnrollmentRepository $enrollmentRepo;

    public function __construct(Database $db)
    {
        $this->assessmentRepo = new AssessmentRepository($db);
        $this->questionRepo = new QuestionRepository($db);
        $this->submissionRepo = new AssessmentSubmissionRepository($db);
        $this->enrollmentRepo = new EnrollmentRepository($db);
    }

    /**
     * Create new assessment
     */
    public function createAssessment(array $data, int $userId): array
    {
        // Validate required fields
        $validation = $this->validateAssessmentData($data);
        if (!$validation['success']) {
            return $validation;
        }

        // Set creator
        $data['created_by'] = $userId;

        // Set defaults
        if (!isset($data['status'])) {
            $data['status'] = 'draft';
        }
        if (!isset($data['max_attempts'])) {
            $data['max_attempts'] = 1;
        }
        if (!isset($data['pass_percentage'])) {
            $data['pass_percentage'] = 50.00;
        }
        if (!isset($data['shuffle_questions'])) {
            $data['shuffle_questions'] = 0;
        }

        $assessmentId = $this->assessmentRepo->create($data);

        return [
            'success' => true,
            'message' => 'Assessment created successfully',
            'data' => $this->assessmentRepo->findById($assessmentId)
        ];
    }

    /**
     * Update assessment
     */
    public function updateAssessment(int $id, array $data): array
    {
        $assessment = $this->assessmentRepo->findById($id);
        if (!$assessment) {
            return [
                'success' => false,
                'message' => 'Assessment not found'
            ];
        }

        // Don't allow updating published assessments with submissions
        if ($assessment['status'] === 'published' && $assessment['submissions_count'] > 0) {
            // Only allow updating certain fields
            $allowedFields = ['title', 'description', 'instructions', 'available_until', 'show_results'];
            $data = array_intersect_key($data, array_flip($allowedFields));
        }

        $validation = $this->validateAssessmentData($data, $id);
        if (!$validation['success']) {
            return $validation;
        }

        $this->assessmentRepo->update($id, $data);

        return [
            'success' => true,
            'message' => 'Assessment updated successfully',
            'data' => $this->assessmentRepo->findById($id)
        ];
    }

    /**
     * Publish assessment
     */
    public function publishAssessment(int $id): array
    {
        $assessment = $this->assessmentRepo->findById($id);
        if (!$assessment) {
            return [
                'success' => false,
                'message' => 'Assessment not found'
            ];
        }

        if ($assessment['status'] === 'published') {
            return [
                'success' => false,
                'message' => 'Assessment is already published'
            ];
        }

        // Validate assessment is ready to publish
        $validation = $this->validateForPublishing($id);
        if (!$validation['success']) {
            return $validation;
        }

        $this->assessmentRepo->update($id, ['status' => 'published']);

        return [
            'success' => true,
            'message' => 'Assessment published successfully',
            'data' => $this->assessmentRepo->findById($id)
        ];
    }

    /**
     * Archive assessment
     */
    public function archiveAssessment(int $id): array
    {
        $assessment = $this->assessmentRepo->findById($id);
        if (!$assessment) {
            return [
                'success' => false,
                'message' => 'Assessment not found'
            ];
        }

        $this->assessmentRepo->update($id, ['status' => 'archived']);

        return [
            'success' => true,
            'message' => 'Assessment archived successfully'
        ];
    }

    /**
     * Delete assessment
     */
    public function deleteAssessment(int $id): array
    {
        $assessment = $this->assessmentRepo->findById($id);
        if (!$assessment) {
            return [
                'success' => false,
                'message' => 'Assessment not found'
            ];
        }

        // Don't allow deleting assessments with submissions
        if ($assessment['submissions_count'] > 0) {
            return [
                'success' => false,
                'message' => 'Cannot delete assessment with existing submissions. Archive it instead.'
            ];
        }

        $this->assessmentRepo->delete($id);

        return [
            'success' => true,
            'message' => 'Assessment deleted successfully'
        ];
    }

    /**
     * Duplicate assessment
     */
    public function duplicateAssessment(int $id, int $userId): array
    {
        $assessment = $this->assessmentRepo->findById($id);
        if (!$assessment) {
            return [
                'success' => false,
                'message' => 'Assessment not found'
            ];
        }

        $newAssessmentId = $this->assessmentRepo->duplicate($id, $userId);
        if (!$newAssessmentId) {
            return [
                'success' => false,
                'message' => 'Failed to duplicate assessment'
            ];
        }

        // Copy all questions
        $questions = $this->questionRepo->findByAssessmentId($id);
        foreach ($questions as $question) {
            $this->questionRepo->cloneQuestion($question['id'], $newAssessmentId);
        }

        // Update total points
        $this->assessmentRepo->updateTotalPoints($newAssessmentId);

        return [
            'success' => true,
            'message' => 'Assessment duplicated successfully',
            'data' => $this->assessmentRepo->findById($newAssessmentId)
        ];
    }

    /**
     * Get assessment with full details
     */
    public function getAssessment(int $id): array
    {
        $assessment = $this->assessmentRepo->findById($id);
        if (!$assessment) {
            return [
                'success' => false,
                'message' => 'Assessment not found'
            ];
        }

        return [
            'success' => true,
            'data' => $assessment
        ];
    }

    /**
     * Get assessment with statistics
     */
    public function getAssessmentWithStatistics(int $id): array
    {
        $assessment = $this->assessmentRepo->getWithStatistics($id);
        if (!$assessment) {
            return [
                'success' => false,
                'message' => 'Assessment not found'
            ];
        }

        return [
            'success' => true,
            'data' => $assessment
        ];
    }

    /**
     * Get assessments for a course
     */
    public function getCourseAssessments(int $courseId, array $filters = []): array
    {
        $assessments = $this->assessmentRepo->findByCourseId($courseId, $filters);

        return [
            'success' => true,
            'data' => $assessments
        ];
    }

    /**
     * Get available assessments for a user
     */
    public function getAvailableAssessments(int $userId, int $courseId): array
    {
        // Check if user is enrolled
        $enrollment = $this->enrollmentRepo->findByUserAndCourse($userId, $courseId);
        if (!$enrollment) {
            return [
                'success' => false,
                'message' => 'User is not enrolled in this course'
            ];
        }

        $assessments = $this->assessmentRepo->getAvailableForUser($userId, $courseId);

        return [
            'success' => true,
            'data' => $assessments
        ];
    }

    /**
     * Check if user can access assessment
     */
    public function canUserAccessAssessment(int $userId, int $assessmentId): array
    {
        $assessment = $this->assessmentRepo->findById($assessmentId);
        if (!$assessment) {
            return [
                'success' => false,
                'message' => 'Assessment not found'
            ];
        }

        // Check enrollment
        $enrollment = $this->enrollmentRepo->findByUserAndCourse($userId, $assessment['course_id']);
        if (!$enrollment) {
            return [
                'success' => false,
                'message' => 'You are not enrolled in this course'
            ];
        }

        // Check if published
        if ($assessment['status'] !== 'published') {
            return [
                'success' => false,
                'message' => 'This assessment is not available'
            ];
        }

        // Check availability dates
        $now = time();
        if ($assessment['available_from'] && strtotime($assessment['available_from']) > $now) {
            return [
                'success' => false,
                'message' => 'This assessment is not yet available'
            ];
        }

        if ($assessment['available_until'] && strtotime($assessment['available_until']) < $now) {
            return [
                'success' => false,
                'message' => 'This assessment is no longer available'
            ];
        }

        return [
            'success' => true,
            'message' => 'Access granted'
        ];
    }

    /**
     * Check if user can start new attempt
     */
    public function canUserStartAttempt(int $userId, int $assessmentId): array
    {
        // First check access
        $accessCheck = $this->canUserAccessAssessment($userId, $assessmentId);
        if (!$accessCheck['success']) {
            return $accessCheck;
        }

        $assessment = $this->assessmentRepo->findById($assessmentId);

        // Check if user has current attempt in progress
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
                'message' => 'You have reached the maximum number of attempts for this assessment'
            ];
        }

        return [
            'success' => true,
            'message' => 'You can start a new attempt',
            'data' => [
                'attempts_used' => $attemptCount,
                'max_attempts' => $assessment['max_attempts']
            ]
        ];
    }

    /**
     * Validate assessment data
     */
    private function validateAssessmentData(array $data, int $id = null): array
    {
        $errors = [];

        // Required fields (for create)
        if ($id === null) {
            if (empty($data['course_id'])) {
                $errors['course_id'] = 'Course is required';
            }
            if (empty($data['title'])) {
                $errors['title'] = 'Title is required';
            }
            if (empty($data['type'])) {
                $errors['type'] = 'Type is required';
            }
        }

        // Validate type
        if (isset($data['type']) && !in_array($data['type'], ['quiz', 'assignment', 'exam', 'survey'])) {
            $errors['type'] = 'Invalid assessment type';
        }

        // Validate percentages
        if (isset($data['pass_percentage']) && ($data['pass_percentage'] < 0 || $data['pass_percentage'] > 100)) {
            $errors['pass_percentage'] = 'Pass percentage must be between 0 and 100';
        }

        // Validate attempts
        if (isset($data['max_attempts']) && $data['max_attempts'] < 1) {
            $errors['max_attempts'] = 'Maximum attempts must be at least 1';
        }

        // Validate duration
        if (isset($data['duration_minutes']) && $data['duration_minutes'] !== null && $data['duration_minutes'] < 1) {
            $errors['duration_minutes'] = 'Duration must be at least 1 minute';
        }

        // Validate dates
        if (isset($data['available_from']) && isset($data['available_until'])) {
            if (strtotime($data['available_from']) > strtotime($data['available_until'])) {
                $errors['available_until'] = 'End date must be after start date';
            }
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

    /**
     * Validate assessment is ready for publishing
     */
    private function validateForPublishing(int $assessmentId): array
    {
        $assessment = $this->assessmentRepo->findById($assessmentId);
        $errors = [];

        // Must have at least one question
        $questionCount = $this->questionRepo->count($assessmentId);
        if ($questionCount === 0) {
            $errors['questions'] = 'Assessment must have at least one question';
        }

        // Must have title
        if (empty($assessment['title'])) {
            $errors['title'] = 'Title is required';
        }

        if (!empty($errors)) {
            return [
                'success' => false,
                'message' => 'Assessment is not ready to publish',
                'errors' => $errors
            ];
        }

        return ['success' => true];
    }
}
