<?php

namespace App\Services;

use App\Repositories\AssessmentSubmissionRepository;
use App\Repositories\AssessmentRepository;
use App\Repositories\EnrollmentRepository;
use App\Repositories\UserRepository;
use App\Core\Database;

/**
 * Gradebook Service
 *
 * Business logic for gradebook views and grade calculations
 */
class GradebookService
{
    private AssessmentSubmissionRepository $submissionRepo;
    private AssessmentRepository $assessmentRepo;
    private EnrollmentRepository $enrollmentRepo;
    private UserRepository $userRepo;

    public function __construct(Database $db)
    {
        $this->submissionRepo = new AssessmentSubmissionRepository($db);
        $this->assessmentRepo = new AssessmentRepository($db);
        $this->enrollmentRepo = new EnrollmentRepository($db);
        $this->userRepo = new UserRepository($db);
    }

    /**
     * Get complete gradebook for a course
     */
    public function getCourseGradebook(int $courseId): array
    {
        // Get all assessments
        $assessments = $this->assessmentRepo->findByCourseId($courseId, ['status' => 'published']);

        // Get all enrolled students
        $enrollments = $this->enrollmentRepo->findByCourse($courseId);

        $gradebook = [];
        foreach ($enrollments as $enrollment) {
            $userId = $enrollment['user_id'];
            $user = $this->userRepo->findById($userId);

            $studentData = [
                'user_id' => $userId,
                'first_name' => $user['first_name'],
                'last_name' => $user['last_name'],
                'email' => $user['email'],
                'enrollment_id' => $enrollment['id'],
                'grades' => []
            ];

            // Get grade for each assessment
            foreach ($assessments as $assessment) {
                $grade = $this->getStudentGradeForAssessment($userId, $assessment['id']);
                $studentData['grades'][$assessment['id']] = $grade;
            }

            // Calculate overall grade
            $studentData['overall_grade'] = $this->calculateOverallGrade($studentData['grades']);

            $gradebook[] = $studentData;
        }

        return [
            'success' => true,
            'data' => [
                'assessments' => $assessments,
                'students' => $gradebook
            ]
        ];
    }

    /**
     * Get gradebook for single assessment
     */
    public function getAssessmentGradebook(int $assessmentId): array
    {
        $assessment = $this->assessmentRepo->getWithStatistics($assessmentId);
        if (!$assessment) {
            return [
                'success' => false,
                'message' => 'Assessment not found'
            ];
        }

        $submissions = $this->submissionRepo->findByAssessmentId($assessmentId);

        // Group by user (get best attempt if multiple)
        $studentGrades = [];
        foreach ($submissions as $submission) {
            $userId = $submission['user_id'];

            if (!isset($studentGrades[$userId])) {
                $studentGrades[$userId] = [
                    'user_id' => $userId,
                    'first_name' => $submission['first_name'],
                    'last_name' => $submission['last_name'],
                    'email' => $submission['email'],
                    'attempts' => [],
                    'best_score' => null,
                    'latest_score' => null
                ];
            }

            $studentGrades[$userId]['attempts'][] = $submission;

            // Track best score
            if ($submission['status'] === 'graded' || $submission['status'] === 'returned') {
                if ($studentGrades[$userId]['best_score'] === null ||
                    $submission['percentage'] > $studentGrades[$userId]['best_score']['percentage']) {
                    $studentGrades[$userId]['best_score'] = $submission;
                }
                $studentGrades[$userId]['latest_score'] = $submission;
            }
        }

        return [
            'success' => true,
            'data' => [
                'assessment' => $assessment,
                'students' => array_values($studentGrades)
            ]
        ];
    }

    /**
     * Get gradebook for individual student
     */
    public function getUserGradebook(int $userId, int $courseId): array
    {
        $user = $this->userRepo->findById($userId);
        if (!$user) {
            return [
                'success' => false,
                'message' => 'User not found'
            ];
        }

        $enrollment = $this->enrollmentRepo->findByUserAndCourse($userId, $courseId);
        if (!$enrollment) {
            return [
                'success' => false,
                'message' => 'User is not enrolled in this course'
            ];
        }

        // Get all assessments
        $assessments = $this->assessmentRepo->findByCourseId($courseId, ['status' => 'published']);

        $grades = [];
        foreach ($assessments as $assessment) {
            $grade = $this->getStudentGradeForAssessment($userId, $assessment['id']);
            $grades[] = [
                'assessment' => $assessment,
                'grade' => $grade
            ];
        }

        $overallGrade = $this->calculateCourseGrade($userId, $courseId);

        return [
            'success' => true,
            'data' => [
                'user' => $user,
                'enrollment' => $enrollment,
                'grades' => $grades,
                'overall_grade' => $overallGrade
            ]
        ];
    }

    /**
     * Get student's grade for specific assessment
     */
    private function getStudentGradeForAssessment(int $userId, int $assessmentId): ?array
    {
        // Get best score (or latest if configured)
        $highestScore = $this->submissionRepo->getHighestScore($userId, $assessmentId);
        $latestScore = $this->submissionRepo->getLatestScore($userId, $assessmentId);

        if ($highestScore === null) {
            return [
                'status' => 'not_attempted',
                'percentage' => null,
                'score' => null,
                'passed' => null
            ];
        }

        // Use latest score data for full details
        if ($latestScore) {
            return [
                'status' => 'completed',
                'percentage' => $latestScore['percentage'],
                'score' => $latestScore['score_earned'],
                'total_points' => $latestScore['total_points'],
                'passed' => $latestScore['passed'],
                'attempt_number' => $latestScore['attempt_number'],
                'submitted_at' => $latestScore['submitted_at'],
                'graded_at' => $latestScore['graded_at']
            ];
        }

        return [
            'status' => 'completed',
            'percentage' => $highestScore,
            'score' => null,
            'passed' => null
        ];
    }

    /**
     * Calculate overall grade from individual grades
     */
    private function calculateOverallGrade(array $grades): array
    {
        $totalPoints = 0;
        $earnedPoints = 0;
        $completedCount = 0;
        $passedCount = 0;

        foreach ($grades as $grade) {
            if ($grade && isset($grade['total_points']) && $grade['total_points'] > 0) {
                $totalPoints += $grade['total_points'];
                $earnedPoints += $grade['score'];
                $completedCount++;

                if ($grade['passed']) {
                    $passedCount++;
                }
            }
        }

        $percentage = $totalPoints > 0 ? ($earnedPoints / $totalPoints) * 100 : null;

        return [
            'percentage' => $percentage,
            'score' => $earnedPoints,
            'total_points' => $totalPoints,
            'completed' => $completedCount,
            'total_assessments' => count($grades),
            'passed_assessments' => $passedCount
        ];
    }

    /**
     * Calculate course grade for student
     */
    public function calculateCourseGrade(int $userId, int $courseId): array
    {
        $assessments = $this->assessmentRepo->findByCourseId($courseId, ['status' => 'published']);

        $grades = [];
        foreach ($assessments as $assessment) {
            $grades[] = $this->getStudentGradeForAssessment($userId, $assessment['id']);
        }

        return $this->calculateOverallGrade($grades);
    }

    /**
     * Export gradebook to CSV
     */
    public function exportGradebookCsv(int $courseId): array
    {
        $gradebook = $this->getCourseGradebook($courseId);

        if (!$gradebook['success']) {
            return $gradebook;
        }

        $assessments = $gradebook['data']['assessments'];
        $students = $gradebook['data']['students'];

        // Build CSV
        $csv = [];

        // Header row
        $header = ['Student Name', 'Email'];
        foreach ($assessments as $assessment) {
            $header[] = $assessment['title'];
        }
        $header[] = 'Overall %';
        $csv[] = $header;

        // Student rows
        foreach ($students as $student) {
            $row = [
                $student['first_name'] . ' ' . $student['last_name'],
                $student['email']
            ];

            foreach ($assessments as $assessment) {
                $grade = $student['grades'][$assessment['id']] ?? null;
                $row[] = $grade && isset($grade['percentage'])
                    ? number_format($grade['percentage'], 2) . '%'
                    : 'N/A';
            }

            $row[] = $student['overall_grade']['percentage'] !== null
                ? number_format($student['overall_grade']['percentage'], 2) . '%'
                : 'N/A';

            $csv[] = $row;
        }

        // Convert to CSV string
        $csvString = '';
        foreach ($csv as $row) {
            $csvString .= implode(',', array_map(function($field) {
                return '"' . str_replace('"', '""', $field) . '"';
            }, $row)) . "\n";
        }

        return [
            'success' => true,
            'data' => [
                'csv' => $csvString,
                'filename' => 'gradebook_course_' . $courseId . '_' . date('Y-m-d') . '.csv'
            ]
        ];
    }

    /**
     * Get grade distribution for assessment
     */
    public function getGradeDistribution(int $assessmentId): array
    {
        $submissions = $this->submissionRepo->findByAssessmentId($assessmentId, ['status' => 'graded']);

        $distribution = [
            'A' => 0,  // 90-100%
            'B' => 0,  // 80-89%
            'C' => 0,  // 70-79%
            'D' => 0,  // 60-69%
            'F' => 0   // <60%
        ];

        foreach ($submissions as $submission) {
            $percentage = $submission['percentage'] ?? 0;

            if ($percentage >= 90) {
                $distribution['A']++;
            } elseif ($percentage >= 80) {
                $distribution['B']++;
            } elseif ($percentage >= 70) {
                $distribution['C']++;
            } elseif ($percentage >= 60) {
                $distribution['D']++;
            } else {
                $distribution['F']++;
            }
        }

        return [
            'success' => true,
            'data' => $distribution
        ];
    }

    /**
     * Get grade statistics for assessment
     */
    public function getGradeStatistics(int $assessmentId): array
    {
        $stats = $this->submissionRepo->getStatistics($assessmentId);

        return [
            'success' => true,
            'data' => [
                'total_submissions' => (int) ($stats['total_submissions'] ?? 0),
                'graded' => (int) ($stats['graded'] ?? 0),
                'pending_grading' => (int) ($stats['pending_grading'] ?? 0),
                'in_progress' => (int) ($stats['in_progress'] ?? 0),
                'average_percentage' => $stats['avg_percentage'] ? round($stats['avg_percentage'], 2) : null,
                'max_percentage' => $stats['max_percentage'] ? round($stats['max_percentage'], 2) : null,
                'min_percentage' => $stats['min_percentage'] ? round($stats['min_percentage'], 2) : null,
                'passed_count' => (int) ($stats['passed_count'] ?? 0),
                'failed_count' => (int) ($stats['failed_count'] ?? 0),
                'average_time_spent' => $stats['avg_time_spent'] ? round($stats['avg_time_spent']) : null
            ]
        ];
    }

    /**
     * Get student performance summary
     */
    public function getStudentPerformanceSummary(int $userId, int $courseId): array
    {
        $history = $this->submissionRepo->getUserHistory($userId, $courseId);

        $totalAssessments = 0;
        $completedAssessments = 0;
        $passedAssessments = 0;
        $totalScore = 0;
        $totalPossible = 0;

        foreach ($history as $submission) {
            if ($submission['status'] === 'graded' || $submission['status'] === 'returned') {
                $totalAssessments++;
                $completedAssessments++;

                if ($submission['passed']) {
                    $passedAssessments++;
                }

                if ($submission['score_earned'] !== null) {
                    $totalScore += $submission['score_earned'];
                    $totalPossible += $submission['total_points'];
                }
            }
        }

        $overallPercentage = $totalPossible > 0 ? ($totalScore / $totalPossible) * 100 : null;

        return [
            'success' => true,
            'data' => [
                'total_assessments' => $totalAssessments,
                'completed_assessments' => $completedAssessments,
                'passed_assessments' => $passedAssessments,
                'overall_percentage' => $overallPercentage ? round($overallPercentage, 2) : null,
                'pass_rate' => $completedAssessments > 0
                    ? round(($passedAssessments / $completedAssessments) * 100, 2)
                    : null
            ]
        ];
    }
}
