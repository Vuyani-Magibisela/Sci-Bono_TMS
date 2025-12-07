<?php

namespace App\Models;

class AssessmentSubmission
{
    public ?int $id = null;
    public int $assessment_id;
    public int $user_id;
    public int $enrollment_id;
    public int $attempt_number = 1;
    public string $status = 'in_progress';
    public ?string $started_at = null;
    public ?string $submitted_at = null;
    public int $time_spent_seconds = 0;
    public bool $is_late = false;
    public ?string $graded_at = null;
    public ?int $graded_by = null;
    public ?float $score = null;
    public ?float $max_score = null;
    public ?float $percentage = null;
    public ?bool $passed = null;
    public ?string $instructor_feedback = null;
    public int $questions_answered = 0;
    public int $questions_required = 0;
    public ?string $created_at = null;
    public ?string $updated_at = null;

    // Related data
    public ?string $user_name = null;
    public ?string $assessment_title = null;
    public ?string $grader_name = null;
    public array $answers = [];

    public function __construct(array $data = [])
    {
        foreach ($data as $key => $value) {
            if (property_exists($this, $key)) {
                $this->$key = $value;
            }
        }
    }

    public function isInProgress(): bool
    {
        return $this->status === 'in_progress';
    }

    public function isSubmitted(): bool
    {
        return in_array($this->status, ['submitted', 'graded', 'returned']);
    }

    public function isGraded(): bool
    {
        return $this->status === 'graded' || $this->status === 'returned';
    }

    public function needsGrading(): bool
    {
        return $this->status === 'submitted' && $this->graded_at === null;
    }

    public function getFormattedTimeSpent(): string
    {
        $seconds = $this->time_spent_seconds;

        if ($seconds < 60) {
            return $seconds . 's';
        }

        $minutes = floor($seconds / 60);
        if ($minutes < 60) {
            return $minutes . 'm';
        }

        $hours = floor($minutes / 60);
        $remainingMinutes = $minutes % 60;
        return $hours . 'h ' . $remainingMinutes . 'm';
    }

    public function getStatusBadgeClass(): string
    {
        return match($this->status) {
            'in_progress' => 'badge-warning',
            'submitted' => 'badge-info',
            'graded' => $this->passed ? 'badge-success' : 'badge-danger',
            'returned' => 'badge-secondary',
            default => 'badge-light'
        };
    }

    public function getStatusLabel(): string
    {
        return match($this->status) {
            'not_started' => 'Not Started',
            'in_progress' => 'In Progress',
            'submitted' => 'Submitted',
            'graded' => 'Graded',
            'returned' => 'Returned',
            default => ucfirst($this->status)
        };
    }
}
