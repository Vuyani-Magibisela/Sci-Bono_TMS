<?php

namespace App\Models;

class QuestionBank
{
    public ?int $id = null;
    public int $course_id;
    public string $question_text;
    public ?string $question_image = null;
    public ?string $explanation = null;
    public string $type; // Same types as Question
    public float $default_points = 1.00;
    public ?array $settings = null; // JSON decoded
    public ?string $category = null;
    public ?array $tags = null; // JSON decoded
    public ?string $difficulty = null; // easy, medium, hard
    public int $times_used = 0;
    public int $created_by;
    public ?string $created_at = null;
    public ?string $updated_at = null;
    public ?string $deleted_at = null;

    // Relationships
    public array $options = [];

    public function __construct(array $data = [])
    {
        foreach ($data as $key => $value) {
            if (property_exists($this, $key)) {
                if ($key === 'settings' && is_string($value)) {
                    $this->$key = json_decode($value, true) ?? [];
                } elseif ($key === 'tags' && is_string($value)) {
                    $this->$key = json_decode($value, true) ?? [];
                } else {
                    $this->$key = $value;
                }
            }
        }
    }

    public function getTypeLabel(): string
    {
        return match($this->type) {
            'multiple_choice' => 'Multiple Choice',
            'multiple_select' => 'Multiple Select',
            'true_false' => 'True/False',
            'short_answer' => 'Short Answer',
            'essay' => 'Essay',
            'file_upload' => 'File Upload',
            'matching' => 'Matching',
            'fill_blank' => 'Fill in the Blank',
            default => 'Unknown'
        };
    }

    public function getDifficultyBadgeClass(): string
    {
        return match($this->difficulty) {
            'easy' => 'badge-success',
            'medium' => 'badge-warning',
            'hard' => 'badge-danger',
            default => 'badge-light'
        };
    }
}
