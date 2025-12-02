<?php

namespace App\Models;

/**
 * Enrollment Model
 *
 * Represents a user's enrollment in a course
 */
class Enrollment
{
    public int $id;
    public int $user_id;
    public int $course_id;
    public string $status; // active, completed, dropped, suspended
    public string $enrolled_at;
    public ?string $completed_at;
    public float $progress_percentage;
    public ?string $last_accessed_at;
    public bool $certificate_issued;
    public string $created_at;
    public string $updated_at;

    // Related data (loaded via joins)
    public ?array $user = null;
    public ?array $course = null;

    /**
     * Check if enrollment is active
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Check if enrollment is completed
     */
    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    /**
     * Check if user has access to course content
     */
    public function hasAccess(): bool
    {
        return in_array($this->status, ['active', 'completed']);
    }

    /**
     * Get formatted progress percentage
     */
    public function getFormattedProgress(): string
    {
        return number_format($this->progress_percentage, 1) . '%';
    }

    /**
     * Get days since enrollment
     */
    public function getDaysSinceEnrollment(): int
    {
        $enrolled = new \DateTime($this->enrolled_at);
        $now = new \DateTime();
        return $now->diff($enrolled)->days;
    }

    /**
     * Get status badge color
     */
    public function getStatusBadgeClass(): string
    {
        return match($this->status) {
            'active' => 'badge-primary',
            'completed' => 'badge-success',
            'dropped' => 'badge-secondary',
            'suspended' => 'badge-warning',
            default => 'badge-secondary'
        };
    }

    /**
     * Get status display name
     */
    public function getStatusDisplay(): string
    {
        return ucfirst($this->status);
    }
}
