<?php

namespace App\Models;

class QuestionAnswer
{
    public ?int $id = null;
    public int $submission_id;
    public int $question_id;
    public ?string $answer_text = null;
    public ?array $selected_option_ids = null; // JSON decoded
    public ?array $matching_pairs = null; // JSON decoded
    public ?string $uploaded_file_path = null;
    public ?string $uploaded_file_name = null;
    public ?int $uploaded_file_size = null;
    public ?bool $is_correct = null;
    public ?float $points_earned = null;
    public ?float $points_possible = null;
    public ?string $instructor_feedback = null;
    public bool $manually_graded = false;
    public ?string $answered_at = null;
    public ?string $graded_at = null;

    // Related data
    public ?string $question_text = null;
    public ?string $question_type = null;

    public function __construct(array $data = [])
    {
        foreach ($data as $key => $value) {
            if (property_exists($this, $key)) {
                if (in_array($key, ['selected_option_ids', 'matching_pairs']) && is_string($value)) {
                    $this->$key = json_decode($value, true) ?? [];
                } else {
                    $this->$key = $value;
                }
            }
        }
    }

    public function isGraded(): bool
    {
        return $this->graded_at !== null;
    }

    public function getScorePercentage(): ?float
    {
        if ($this->points_possible === null || $this->points_possible == 0) {
            return null;
        }
        return ($this->points_earned / $this->points_possible) * 100;
    }
}
