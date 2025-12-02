<?php

namespace App\Models;

/**
 * ContentBlock Model
 *
 * Represents a granular piece of content within a lesson.
 */
class ContentBlock
{
    public ?int $id = null;
    public int $lesson_id;
    public string $type; // text, video, image, file, quiz_link, embed
    public ?string $content = null; // JSON or HTML
    public int $order_index = 0;
    public ?string $created_at = null;
    public ?string $updated_at = null;

    public function __construct(array $data = [])
    {
        foreach ($data as $key => $value) {
            if (property_exists($this, $key)) {
                $this->$key = $value;
            }
        }
    }

    /**
     * Get decoded content if JSON
     */
    public function getContent()
    {
        if (in_array($this->type, ['video', 'image', 'file', 'quiz_link', 'embed'])) {
            return json_decode($this->content, true) ?? $this->content;
        }
        return $this->content;
    }
}
