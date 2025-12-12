<?php

namespace App\Models;

/**
 * TrainingSession Model
 *
 * Represents a scheduled training session for a course
 */
class TrainingSession
{
    public int $id;
    public int $course_id;
    public ?int $cohort_id;
    public int $trainer_id;
    public string $title;
    public ?string $description;
    public string $type; // face_to_face, online, hybrid
    public ?string $location;
    public ?string $meeting_link;
    public ?string $meeting_id;
    public ?string $meeting_password;
    public string $session_date;
    public string $start_time;
    public string $end_time;
    public ?int $capacity;
    public string $recurring_pattern; // none, daily, weekly, monthly
    public ?string $recurring_until;
    public ?int $parent_session_id;
    public string $status; // scheduled, in_progress, completed, cancelled
    public ?string $notes;
    public ?int $created_by;
    public string $created_at;
    public string $updated_at;
    public ?string $deleted_at;

    // Related data (loaded via joins)
    public ?array $course = null;
    public ?array $trainer = null;
    public ?array $parent_session = null;
    public array $child_sessions = [];
    public ?int $attendance_count = null;
    public ?int $enrolled_count = null;

    /**
     * Check if session is scheduled
     */
    public function isScheduled(): bool
    {
        return $this->status === 'scheduled';
    }

    /**
     * Check if session is in progress
     */
    public function isInProgress(): bool
    {
        return $this->status === 'in_progress';
    }

    /**
     * Check if session is completed
     */
    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    /**
     * Check if session is cancelled
     */
    public function isCancelled(): bool
    {
        return $this->status === 'cancelled';
    }

    /**
     * Check if session is online
     */
    public function isOnline(): bool
    {
        return $this->type === 'online';
    }

    /**
     * Check if session is face-to-face
     */
    public function isFaceToFace(): bool
    {
        return $this->type === 'face_to_face';
    }

    /**
     * Check if session is hybrid
     */
    public function isHybrid(): bool
    {
        return $this->type === 'hybrid';
    }

    /**
     * Check if session is recurring
     */
    public function isRecurring(): bool
    {
        return $this->recurring_pattern !== 'none';
    }

    /**
     * Check if this is a parent session (has children)
     */
    public function isParent(): bool
    {
        return $this->isRecurring() && $this->parent_session_id === null;
    }

    /**
     * Check if this is a child session (part of recurring series)
     */
    public function isChild(): bool
    {
        return $this->parent_session_id !== null;
    }

    /**
     * Check if session is in the past
     */
    public function isPast(): bool
    {
        $sessionDateTime = new \DateTime($this->session_date . ' ' . $this->end_time);
        $now = new \DateTime();
        return $sessionDateTime < $now;
    }

    /**
     * Check if session is upcoming (in the future)
     */
    public function isUpcoming(): bool
    {
        $sessionDateTime = new \DateTime($this->session_date . ' ' . $this->start_time);
        $now = new \DateTime();
        return $sessionDateTime > $now;
    }

    /**
     * Check if session is today
     */
    public function isToday(): bool
    {
        return $this->session_date === date('Y-m-d');
    }

    /**
     * Get session duration in minutes
     */
    public function getDurationMinutes(): int
    {
        $start = new \DateTime($this->start_time);
        $end = new \DateTime($this->end_time);
        return (int) (($end->getTimestamp() - $start->getTimestamp()) / 60);
    }

    /**
     * Get formatted session date (DD/MM/YYYY)
     */
    public function getFormattedDate(): string
    {
        return date('d/m/Y', strtotime($this->session_date));
    }

    /**
     * Get formatted time range
     */
    public function getFormattedTimeRange(): string
    {
        $start = date('H:i', strtotime($this->start_time));
        $end = date('H:i', strtotime($this->end_time));
        return "$start - $end";
    }

    /**
     * Get full datetime string
     */
    public function getFullDateTime(): string
    {
        return $this->getFormattedDate() . ' ' . $this->getFormattedTimeRange();
    }

    /**
     * Get status badge color class
     */
    public function getStatusBadgeClass(): string
    {
        return match($this->status) {
            'scheduled' => 'badge-primary',
            'in_progress' => 'badge-warning',
            'completed' => 'badge-success',
            'cancelled' => 'badge-danger',
            default => 'badge-secondary'
        };
    }

    /**
     * Get type badge color class
     */
    public function getTypeBadgeClass(): string
    {
        return match($this->type) {
            'online' => 'badge-info',
            'face_to_face' => 'badge-primary',
            'hybrid' => 'badge-success',
            default => 'badge-secondary'
        };
    }

    /**
     * Get type icon
     */
    public function getTypeIcon(): string
    {
        return match($this->type) {
            'online' => 'fa-video',
            'face_to_face' => 'fa-users',
            'hybrid' => 'fa-layer-group',
            default => 'fa-calendar'
        };
    }

    /**
     * Get attendance percentage
     */
    public function getAttendancePercentage(): float
    {
        if ($this->enrolled_count === null || $this->enrolled_count === 0) {
            return 0.0;
        }

        return ($this->attendance_count / $this->enrolled_count) * 100;
    }

    /**
     * Get formatted attendance percentage
     */
    public function getFormattedAttendancePercentage(): string
    {
        return number_format($this->getAttendancePercentage(), 1) . '%';
    }

    /**
     * Check if session has capacity available
     */
    public function hasCapacityAvailable(): bool
    {
        if ($this->capacity === null) {
            return true; // Unlimited capacity
        }

        if ($this->enrolled_count === null) {
            return true;
        }

        return $this->enrolled_count < $this->capacity;
    }

    /**
     * Get remaining capacity
     */
    public function getRemainingCapacity(): ?int
    {
        if ($this->capacity === null) {
            return null; // Unlimited
        }

        if ($this->enrolled_count === null) {
            return $this->capacity;
        }

        return max(0, $this->capacity - $this->enrolled_count);
    }

    /**
     * Get time until session starts (in human-readable format)
     */
    public function getTimeUntilStart(): string
    {
        $sessionDateTime = new \DateTime($this->session_date . ' ' . $this->start_time);
        $now = new \DateTime();

        if ($sessionDateTime < $now) {
            return 'Started';
        }

        $diff = $now->diff($sessionDateTime);

        if ($diff->days > 0) {
            return $diff->days . ' day' . ($diff->days > 1 ? 's' : '');
        }

        if ($diff->h > 0) {
            return $diff->h . ' hour' . ($diff->h > 1 ? 's' : '');
        }

        if ($diff->i > 0) {
            return $diff->i . ' minute' . ($diff->i > 1 ? 's' : '');
        }

        return 'Starting soon';
    }

    /**
     * Get calendar event color based on type
     */
    public function getCalendarColor(): string
    {
        return match($this->type) {
            'online' => '#00b5e2',       // Electric Cyan (secondary color)
            'face_to_face' => '#1a2332', // Deep Blue (primary color)
            'hybrid' => '#ff6b35',       // Vibrant Orange (accent color)
            default => '#6c757d'
        };
    }
}
