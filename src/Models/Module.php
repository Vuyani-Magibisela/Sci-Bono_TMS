<?php

namespace App\Models;

/**
 * Module Model
 *
 * Represents a section within a course.
 */
class Module
{
    public ?int $id = null;
    public int $course_id;
    public string $title;
    public ?string $description = null;
    public int $order_index = 0;
    public ?string $created_at = null;
    public ?string $updated_at = null;

    // Relationships
    public array $lessons = [];

    public function __construct(array $data = [])
    {
        foreach ($data as $key => $value) {
            if (property_exists($this, $key)) {
                $this->$key = $value;
            }
        }
    }
}
