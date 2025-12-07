<?php

namespace App\Models;

class Assessment
{
    public ?int $id = null;
    public int $course_id;
    public ?int $module_id = null;
    public ?int $lesson_id = null;
    public string $title;
    public ?string $description = null;
    public ?string $instructions = null;
    public string $type = 'quiz'; // quiz, assignment, exam, survey

    // Timing
    public ?int $duration_minutes = null;
    public ?string $available_from = null;
    public ?string $available_until = null;

    // Attempts
    public int $max_attempts = 1;

    // Scoring
    public float $pass_percentage = 50.00;
    public float $total_points = 0.00;

    // Display settings
    public bool $shuffle_questions = false;
    public bool $shuffle_answers = false;
    public string $show_results = 'after_submit';
    public bool $show_correct_answers = true;
    public bool $show_score = true;

    // Submission
    public bool $late_submission_allowed = false;
    public float $late_penalty_percent = 0.00;
    public bool $require_all_questions = true;

    // Status
    public string $status = 'draft';

    // Audit
    public int $created_by;
    public ?string $created_at = null;
    public ?string $updated_at = null;
    public ?string $deleted_at = null;

    // Related data (loaded via joins or relationships)
    public ?string $course_title = null;
    public ?string $module_title = null;
    public int $questions_count = 0;
    public int $submissions_count = 0;

    public function __construct(array $data = [])
    {
        foreach ($data as $key => $value) {
            if (property_exists($this, $key)) {
                $this->$key = $value;
            }
        }
    }

    public function isPublished(): bool
    {
        return $this->status === 'published';
    }

    public function isAvailable(): bool
    {
        if ($this->status !== 'published') {
            return false;
        }

        $now = time();

        if ($this->available_from && strtotime($this->available_from) > $now) {
            return false;
        }

        if ($this->available_until && strtotime($this->available_until) < $now) {
            return false;
        }

        return true;
    }

    public function hasTimeLimit(): bool
    {
        return $this->duration_minutes !== null && $this->duration_minutes > 0;
    }

    public function allowsMultipleAttempts(): bool
    {
        return $this->max_attempts > 1;
    }

    public function getTypeLabel(): string
    {
        return match($this->type) {
            'quiz' => 'Quiz',
            'assignment' => 'Assignment',
            'exam' => 'Exam',
            'survey' => 'Survey',
            default => ucfirst($this->type)
        };
    }

    public function getStatusBadgeClass(): string
    {
        return match($this->status) {
            'published' => 'badge-success',
            'draft' => 'badge-warning',
            'archived' => 'badge-secondary',
            default => 'badge-light'
        };
    }
}
