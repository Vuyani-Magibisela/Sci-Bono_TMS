<?php

namespace App\Models;

/**
 * Course Model
 *
 * Represents a course entity.
 * This is a simple data transfer object (DTO) with some helper methods.
 */
class Course
{
    public ?int $id = null;
    public ?int $category_id = null;
    public string $title;
    public string $slug;
    public ?string $code = null;
    public ?string $description = null;
    public ?string $thumbnail = null;
    public string $visibility = 'private';
    public string $status = 'draft';
    public int $created_by;
    public ?string $created_at = null;
    public ?string $updated_at = null;
    public ?string $deleted_at = null;

    // Additional properties for display
    public ?string $category_name = null;
    public ?string $instructor_name = null;
    public int $modules_count = 0;
    public int $lessons_count = 0;
    public ?int $duration = null; // Duration in hours
    public ?bool $is_enrolled = false;

    public function __construct(array $data = [])
    {
        foreach ($data as $key => $value) {
            if (property_exists($this, $key)) {
                $this->$key = $value;
            }
        }
    }

    /**
     * Check if course is published
     */
    public function isPublished(): bool
    {
        return $this->status === 'published';
    }

    /**
     * Check if course is public
     */
    public function isPublic(): bool
    {
        return $this->visibility === 'public';
    }

    /**
     * Get thumbnail URL or default placeholder
     */
    public function getThumbnailUrl(): string
    {
        if ($this->thumbnail && file_exists(ROOT_PATH . '/public/uploads/courses/' . $this->thumbnail)) {
            return asset('uploads/courses/' . $this->thumbnail);
        }
        return asset('images/course-placeholder.jpg');
    }
}
