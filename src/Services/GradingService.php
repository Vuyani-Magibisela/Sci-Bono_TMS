<?php

namespace App\Services;

use App\Repositories\AssessmentSubmissionRepository;
use App\Repositories\QuestionAnswerRepository;
use App\Repositories\QuestionRepository;
use App\Repositories\QuestionOptionRepository;
use App\Repositories\AssessmentRepository;
use App\Core\Database;

/**
 * Grading Service
 *
 * Handles auto-grading and manual grading of assessment submissions
 */
class GradingService
{
    private AssessmentSubmissionRepository $submissionRepo;
    private QuestionAnswerRepository $answerRepo;
    private QuestionRepository $questionRepo;
    private QuestionOptionRepository $optionRepo;
    private AssessmentRepository $assessmentRepo;

    public function __construct(Database $db)
    {
        $this->submissionRepo = new AssessmentSubmissionRepository($db);
        $this->answerRepo = new QuestionAnswerRepository($db);
        $this->questionRepo = new QuestionRepository($db);
        $this->optionRepo = new QuestionOptionRepository($db);
        $this->assessmentRepo = new AssessmentRepository($db);
    }

    /**
     * Auto-grade entire submission (objective questions only)
     */
    public function autoGradeSubmission(int $submissionId): array
    {
        $submission = $this->submissionRepo->findById($submissionId);
        if (!$submission) {
            return [
                'success' => false,
                'message' => 'Submission not found'
            ];
        }

        $answers = $this->answerRepo->findBySubmissionWithQuestions($submissionId);
        $gradedCount = 0;

        foreach ($answers as $answer) {
            $question = [
                'id' => $answer['question_id'],
                'type' => $answer['question_type'],
                'points' => $answer['question_points'],
                'question_text' => $answer['question_text'],
                'options' => $answer['options']
            ];

            // Get settings if needed
            $fullQuestion = $this->questionRepo->findById($answer['question_id']);
            $question['settings'] = $fullQuestion['settings'] ? json_decode($fullQuestion['settings'], true) : [];

            // Auto-grade based on type
            $result = $this->autoGradeAnswer($answer, $question);

            if ($result !== null) {
                $this->answerRepo->updateGrading(
                    $answer['id'],
                    $result['is_correct'],
                    $result['points_earned']
                );
                $gradedCount++;
            }
        }

        return [
            'success' => true,
            'message' => "$gradedCount questions auto-graded",
            'data' => ['graded_count' => $gradedCount]
        ];
    }

    /**
     * Auto-grade single answer
     */
    public function autoGradeAnswer(array $answer, array $question): ?array
    {
        return match($question['type']) {
            'multiple_choice' => $this->gradeMultipleChoice($answer, $question),
            'multiple_select' => $this->gradeMultipleSelect($answer, $question),
            'true_false' => $this->gradeTrueFalse($answer, $question),
            'matching' => $this->gradeMatching($answer, $question),
            'fill_blank' => $this->gradeFillBlank($answer, $question),
            'short_answer' => $this->gradeShortAnswer($answer, $question),
            default => null // essay and file_upload require manual grading
        };
    }

    /**
     * Grade multiple choice question
     */
    private function gradeMultipleChoice(array $answer, array $question): array
    {
        $selectedIds = json_decode($answer['selected_option_ids'] ?? '[]', true) ?? [];

        if (empty($selectedIds)) {
            return [
                'is_correct' => false,
                'points_earned' => 0
            ];
        }

        // Get correct option ID
        $correctOption = null;
        foreach ($question['options'] as $option) {
            if ($option['is_correct']) {
                $correctOption = $option['id'];
                break;
            }
        }

        // Check if student selected the correct option (and only that option)
        $isCorrect = count($selectedIds) === 1 && in_array($correctOption, $selectedIds);

        return [
            'is_correct' => $isCorrect,
            'points_earned' => $isCorrect ? $question['points'] : 0
        ];
    }

    /**
     * Grade multiple select question with partial credit
     */
    private function gradeMultipleSelect(array $answer, array $question): array
    {
        $selectedIds = json_decode($answer['selected_option_ids'] ?? '[]', true) ?? [];

        // Get correct option IDs
        $correctIds = [];
        foreach ($question['options'] as $option) {
            if ($option['is_correct']) {
                $correctIds[] = $option['id'];
            }
        }

        if (empty($correctIds)) {
            return [
                'is_correct' => false,
                'points_earned' => 0
            ];
        }

        // Calculate partial credit
        $correctlySelected = count(array_intersect($selectedIds, $correctIds));
        $incorrectlySelected = count(array_diff($selectedIds, $correctIds));
        $totalCorrect = count($correctIds);

        // Partial credit formula: (correct - incorrect) / total_correct
        $score = max(0, ($correctlySelected - $incorrectlySelected) / $totalCorrect);
        $pointsEarned = $score * $question['points'];

        // Consider 100% correct only if all correct selected and no incorrect
        $isCorrect = $correctlySelected === $totalCorrect && $incorrectlySelected === 0;

        return [
            'is_correct' => $isCorrect,
            'points_earned' => $pointsEarned
        ];
    }

    /**
     * Grade true/false question
     */
    private function gradeTrueFalse(array $answer, array $question): array
    {
        $selectedIds = json_decode($answer['selected_option_ids'] ?? '[]', true) ?? [];

        if (empty($selectedIds)) {
            return [
                'is_correct' => false,
                'points_earned' => 0
            ];
        }

        // Get correct option
        $correctOption = null;
        foreach ($question['options'] as $option) {
            if ($option['is_correct']) {
                $correctOption = $option['id'];
                break;
            }
        }

        $isCorrect = count($selectedIds) === 1 && in_array($correctOption, $selectedIds);

        return [
            'is_correct' => $isCorrect,
            'points_earned' => $isCorrect ? $question['points'] : 0
        ];
    }

    /**
     * Grade matching question
     */
    private function gradeMatching(array $answer, array $question): array
    {
        $studentPairs = json_decode($answer['matching_pairs'] ?? '[]', true) ?? [];

        if (empty($studentPairs)) {
            return [
                'is_correct' => false,
                'points_earned' => 0
            ];
        }

        // Build correct pairs mapping
        $leftItems = [];
        $rightItems = [];

        foreach ($question['options'] as $option) {
            if ($option['match_pair'] === 'left') {
                $leftItems[$option['match_position']] = $option['id'];
            } elseif ($option['match_pair'] === 'right') {
                $rightItems[$option['match_position']] = $option['id'];
            }
        }

        // Correct pairs: left_id => right_id based on match_position
        $correctPairs = [];
        foreach ($leftItems as $position => $leftId) {
            if (isset($rightItems[$position])) {
                $correctPairs[$leftId] = $rightItems[$position];
            }
        }

        // Count correct matches
        $correctCount = 0;
        $totalPairs = count($correctPairs);

        foreach ($studentPairs as $leftId => $rightId) {
            if (isset($correctPairs[$leftId]) && $correctPairs[$leftId] == $rightId) {
                $correctCount++;
            }
        }

        // Calculate score based on correct matches
        $score = $totalPairs > 0 ? $correctCount / $totalPairs : 0;
        $pointsEarned = $score * $question['points'];
        $isCorrect = $correctCount === $totalPairs;

        return [
            'is_correct' => $isCorrect,
            'points_earned' => $pointsEarned
        ];
    }

    /**
     * Grade fill in the blank question
     */
    private function gradeFillBlank(array $answer, array $question): array
    {
        $answerText = $answer['answer_text'] ?? '';
        $settings = $question['settings'] ?? [];
        $blanks = $settings['blanks'] ?? [];

        if (empty($blanks)) {
            return [
                'is_correct' => false,
                'points_earned' => 0
            ];
        }

        // Parse student answers from answer_text
        // Expected format: JSON array of answers for each blank
        $studentAnswers = json_decode($answerText, true);
        if (!is_array($studentAnswers)) {
            // Fallback: split by delimiter
            $studentAnswers = explode('|||', $answerText);
        }

        $correctCount = 0;
        $totalBlanks = count($blanks);

        foreach ($blanks as $index => $blankConfig) {
            $studentAnswer = trim($studentAnswers[$index] ?? '');
            $acceptedAnswers = $blankConfig['accepted_answers'] ?? $blankConfig ?? [];

            if (!is_array($acceptedAnswers)) {
                $acceptedAnswers = [$acceptedAnswers];
            }

            $caseSensitive = $blankConfig['case_sensitive'] ?? false;

            // Check if student answer matches any accepted answer
            $isBlankCorrect = false;
            foreach ($acceptedAnswers as $accepted) {
                if ($caseSensitive) {
                    if ($studentAnswer === $accepted) {
                        $isBlankCorrect = true;
                        break;
                    }
                } else {
                    if (strcasecmp($studentAnswer, $accepted) === 0) {
                        $isBlankCorrect = true;
                        break;
                    }
                }
            }

            if ($isBlankCorrect) {
                $correctCount++;
            }
        }

        // Calculate score
        $score = $totalBlanks > 0 ? $correctCount / $totalBlanks : 0;
        $pointsEarned = $score * $question['points'];
        $isCorrect = $correctCount === $totalBlanks;

        return [
            'is_correct' => $isCorrect,
            'points_earned' => $pointsEarned
        ];
    }

    /**
     * Grade short answer question
     */
    private function gradeShortAnswer(array $answer, array $question): array
    {
        $answerText = trim($answer['answer_text'] ?? '');
        $settings = $question['settings'] ?? [];
        $acceptedAnswers = $settings['accepted_answers'] ?? [];
        $caseSensitive = $settings['case_sensitive'] ?? false;

        if (empty($answerText) || empty($acceptedAnswers)) {
            return [
                'is_correct' => false,
                'points_earned' => 0
            ];
        }

        // Check if answer matches any accepted answer
        $isCorrect = false;
        foreach ($acceptedAnswers as $accepted) {
            if ($caseSensitive) {
                if ($answerText === $accepted) {
                    $isCorrect = true;
                    break;
                }
            } else {
                if (strcasecmp($answerText, $accepted) === 0) {
                    $isCorrect = true;
                    break;
                }
            }
        }

        // Optional: fuzzy matching with Levenshtein distance
        if (!$isCorrect && isset($settings['fuzzy_match']) && $settings['fuzzy_match']) {
            $threshold = $settings['fuzzy_threshold'] ?? 2;
            foreach ($acceptedAnswers as $accepted) {
                if (levenshtein(strtolower($answerText), strtolower($accepted)) <= $threshold) {
                    $isCorrect = true;
                    break;
                }
            }
        }

        return [
            'is_correct' => $isCorrect,
            'points_earned' => $isCorrect ? $question['points'] : 0
        ];
    }

    /**
     * Manually grade answer
     */
    public function manuallyGradeAnswer(int $answerId, float $pointsEarned, ?string $feedback = null): array
    {
        $answer = $this->answerRepo->findById($answerId);
        if (!$answer) {
            return [
                'success' => false,
                'message' => 'Answer not found'
            ];
        }

        // Get question to validate points
        $question = $this->questionRepo->findById($answer['question_id']);
        if ($pointsEarned > $question['points']) {
            return [
                'success' => false,
                'message' => 'Points cannot exceed question maximum'
            ];
        }

        $isCorrect = $pointsEarned >= $question['points'];

        $this->answerRepo->updateGrading($answerId, $isCorrect, $pointsEarned, $feedback);

        return [
            'success' => true,
            'message' => 'Answer graded successfully'
        ];
    }

    /**
     * Bulk manual grading
     */
    public function bulkManualGrade(array $gradingData): array
    {
        $gradedCount = 0;
        $errors = [];

        foreach ($gradingData as $answerId => $grading) {
            $result = $this->manuallyGradeAnswer(
                (int)$answerId,
                $grading['points_earned'],
                $grading['feedback'] ?? null
            );

            if ($result['success']) {
                $gradedCount++;
            } else {
                $errors[$answerId] = $result['message'];
            }
        }

        return [
            'success' => empty($errors),
            'message' => "$gradedCount answers graded",
            'data' => [
                'graded_count' => $gradedCount,
                'errors' => $errors
            ]
        ];
    }

    /**
     * Calculate total score for submission
     */
    public function calculateSubmissionScore(int $submissionId): array
    {
        $submission = $this->submissionRepo->findById($submissionId);
        if (!$submission) {
            return [
                'success' => false,
                'message' => 'Submission not found'
            ];
        }

        $assessment = $this->assessmentRepo->findById($submission['assessment_id']);

        // Calculate score from answers
        $scoreData = $this->answerRepo->calculateScore($submissionId);

        // Update submission with score
        $this->submissionRepo->updateScore(
            $submissionId,
            $scoreData['score_earned'],
            $scoreData['total_points'],
            $assessment['pass_percentage']
        );

        // Mark as graded if all answers are graded
        if ($this->answerRepo->allGraded($submissionId)) {
            $this->submissionRepo->update($submissionId, [
                'status' => 'graded',
                'graded_at' => date('Y-m-d H:i:s')
            ]);
        }

        return [
            'success' => true,
            'message' => 'Score calculated successfully',
            'data' => $scoreData
        ];
    }

    /**
     * Apply late penalty to score
     */
    public function applyLatePenalty(float $score, float $penaltyPercent): float
    {
        $penalty = $score * ($penaltyPercent / 100);
        return max(0, $score - $penalty);
    }

    /**
     * Release grades to student
     */
    public function releaseGrades(int $submissionId): array
    {
        $submission = $this->submissionRepo->findById($submissionId);
        if (!$submission) {
            return [
                'success' => false,
                'message' => 'Submission not found'
            ];
        }

        if ($submission['status'] !== 'graded') {
            return [
                'success' => false,
                'message' => 'Submission must be graded before releasing'
            ];
        }

        $this->submissionRepo->update($submissionId, ['status' => 'returned']);

        return [
            'success' => true,
            'message' => 'Grades released successfully'
        ];
    }

    /**
     * Bulk release grades for assessment
     */
    public function bulkReleaseGrades(int $assessmentId): array
    {
        $submissions = $this->submissionRepo->findByAssessmentId($assessmentId, ['status' => 'graded']);

        $releasedCount = 0;
        foreach ($submissions as $submission) {
            $this->submissionRepo->update($submission['id'], ['status' => 'returned']);
            $releasedCount++;
        }

        return [
            'success' => true,
            'message' => "$releasedCount grades released",
            'data' => ['released_count' => $releasedCount]
        ];
    }

    /**
     * Get grading progress for assessment
     */
    public function getGradingProgress(int $assessmentId): array
    {
        $submissions = $this->submissionRepo->findByAssessmentId($assessmentId);

        $total = count($submissions);
        $graded = 0;
        $needsGrading = 0;
        $inProgress = 0;

        foreach ($submissions as $submission) {
            if ($submission['status'] === 'graded' || $submission['status'] === 'returned') {
                $graded++;
            } elseif ($submission['status'] === 'submitted') {
                $needsGrading++;
            } elseif ($submission['status'] === 'in_progress') {
                $inProgress++;
            }
        }

        return [
            'success' => true,
            'data' => [
                'total_submissions' => $total,
                'graded' => $graded,
                'needs_grading' => $needsGrading,
                'in_progress' => $inProgress,
                'grading_percentage' => $total > 0 ? ($graded / $total) * 100 : 0
            ]
        ];
    }
}
