<?php

namespace App\Models;

/**
 * Progress Model
 *
 * Represents lesson completion progress within an enrollment
 */
class Progress
{
    public int $id;
    public int $enrollment_id;
    public int $lesson_id;
    public bool $completed;
    public int $time_spent; // Time in seconds
    public ?string $last_accessed_at;
    public ?string $completed_at;
    public ?string $notes;
    public string $created_at;
    public string $updated_at;

    // Related data (loaded via joins)
    public ?array $lesson = null;
    public ?array $enrollment = null;

    /**
     * Check if lesson is completed
     */
    public function isCompleted(): bool
    {
        return (bool)$this->completed;
    }

    /**
     * Get formatted time spent
     */
    public function getFormattedTimeSpent(): string
    {
        $seconds = $this->time_spent;
        
        if ($seconds < 60) {
            return $seconds . ' seconds';
        }
        
        $minutes = floor($seconds / 60);
        if ($minutes < 60) {
            return $minutes . ' minute' . ($minutes !== 1 ? 's' : '');
        }
        
        $hours = floor($minutes / 60);
        $remainingMinutes = $minutes % 60;
        
        $result = $hours . ' hour' . ($hours !== 1 ? 's' : '');
        if ($remainingMinutes > 0) {
            $result .= ' ' . $remainingMinutes . ' minute' . ($remainingMinutes !== 1 ? 's' : '');
        }
        
        return $result;
    }

    /**
     * Get completion percentage (0 or 100)
     */
    public function getCompletionPercentage(): int
    {
        return $this->completed ? 100 : 0;
    }

    /**
     * Get days since last access
     */
    public function getDaysSinceLastAccess(): ?int
    {
        if (!$this->last_accessed_at) {
            return null;
        }
        
        $lastAccess = new \DateTime($this->last_accessed_at);
        $now = new \DateTime();
        return $now->diff($lastAccess)->days;
    }

    /**
     * Check if lesson was recently accessed (within 7 days)
     */
    public function isRecentlyAccessed(): bool
    {
        $days = $this->getDaysSinceLastAccess();
        return $days !== null && $days <= 7;
    }

    /**
     * Get status badge color
     */
    public function getStatusBadgeClass(): string
    {
        return $this->completed ? 'badge-success' : 'badge-warning';
    }

    /**
     * Get status display text
     */
    public function getStatusDisplay(): string
    {
        return $this->completed ? 'Completed' : 'In Progress';
    }
}
