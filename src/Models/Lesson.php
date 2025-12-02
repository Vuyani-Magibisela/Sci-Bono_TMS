<?php

namespace App\Models;

/**
 * Lesson Model
 *
 * Represents a learning unit within a module.
 */
class Lesson
{
    public ?int $id = null;
    public int $module_id;
    public string $title;
    public string $slug;
    public string $type = 'text'; // text, video, quiz, assignment
    public ?string $content = null;
    public int $duration = 0; // minutes
    public int $order_index = 0;
    public bool $is_preview = false;
    public ?string $created_at = null;
    public ?string $updated_at = null;

    // Relationships
    public array $content_blocks = [];
    public array $resources = [];

    public function __construct(array $data = [])
    {
        foreach ($data as $key => $value) {
            if (property_exists($this, $key)) {
                $this->$key = $value;
            }
        }
    }

    /**
     * Get icon based on type
     */
    public function getIcon(): string
    {
        switch ($this->type) {
            case 'video':
                return 'play-circle';
            case 'quiz':
                return 'help-circle';
            case 'assignment':
                return 'file-text';
            default:
                return 'book-open';
        }
    }
}
