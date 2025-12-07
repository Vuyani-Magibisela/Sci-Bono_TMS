<?php

namespace App\Models;

class Question
{
    public ?int $id = null;
    public int $assessment_id;
    public string $question_text;
    public ?string $question_image = null;
    public ?string $explanation = null;
    public string $type; // multiple_choice, multiple_select, true_false, short_answer, essay, file_upload, matching, fill_blank
    public float $points = 1.00;
    public ?array $settings = null; // JSON decoded
    public int $order_index = 0;
    public bool $is_required = true;
    public ?string $created_at = null;
    public ?string $updated_at = null;

    // Relationships
    public array $options = [];

    public function __construct(array $data = [])
    {
        foreach ($data as $key => $value) {
            if (property_exists($this, $key)) {
                if ($key === 'settings' && is_string($value)) {
                    $this->$key = json_decode($value, true) ?? [];
                } else {
                    $this->$key = $value;
                }
            }
        }
    }

    public function isObjective(): bool
    {
        return in_array($this->type, [
            'multiple_choice',
            'multiple_select',
            'true_false',
            'matching'
        ]);
    }

    public function requiresManualGrading(): bool
    {
        return in_array($this->type, ['essay', 'file_upload', 'short_answer']);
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

    public function getTypeIcon(): string
    {
        return match($this->type) {
            'multiple_choice' => '⊙',
            'multiple_select' => '☑',
            'true_false' => '✓✗',
            'short_answer' => '─',
            'essay' => '📝',
            'file_upload' => '📎',
            'matching' => '⇄',
            'fill_blank' => '___',
            default => '?'
        };
    }
}
