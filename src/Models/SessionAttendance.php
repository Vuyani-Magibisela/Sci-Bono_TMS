<?php

namespace App\Models;

/**
 * SessionAttendance Model
 *
 * Represents a learner's attendance record for a training session
 */
class SessionAttendance
{
    public int $id;
    public int $session_id;
    public int $user_id;
    public int $enrollment_id;
    public string $status; // present, absent, late, excused
    public ?string $check_in_time;
    public ?string $check_out_time;
    public ?string $notes;
    public ?int $marked_by;
    public ?string $marked_at;
    public string $created_at;
    public string $updated_at;
    public ?string $deleted_at;

    // Related data (loaded via joins)
    public ?array $session = null;
    public ?array $user = null;
    public ?array $enrollment = null;
    public ?array $marker = null; // The trainer who marked attendance

    /**
     * Check if learner was present
     */
    public function isPresent(): bool
    {
        return $this->status === 'present';
    }

    /**
     * Check if learner was absent
     */
    public function isAbsent(): bool
    {
        return $this->status === 'absent';
    }

    /**
     * Check if learner was late
     */
    public function isLate(): bool
    {
        return $this->status === 'late';
    }

    /**
     * Check if absence was excused
     */
    public function isExcused(): bool
    {
        return $this->status === 'excused';
    }

    /**
     * Check if attendance has been marked
     */
    public function isMarked(): bool
    {
        return $this->marked_at !== null;
    }

    /**
     * Check if learner checked in
     */
    public function hasCheckedIn(): bool
    {
        return $this->check_in_time !== null;
    }

    /**
     * Check if learner checked out
     */
    public function hasCheckedOut(): bool
    {
        return $this->check_out_time !== null;
    }

    /**
     * Get duration of attendance in minutes
     */
    public function getAttendanceDuration(): ?int
    {
        if (!$this->check_in_time || !$this->check_out_time) {
            return null;
        }

        $checkIn = new \DateTime($this->check_in_time);
        $checkOut = new \DateTime($this->check_out_time);

        return (int) (($checkOut->getTimestamp() - $checkIn->getTimestamp()) / 60);
    }

    /**
     * Get formatted attendance duration
     */
    public function getFormattedDuration(): string
    {
        $duration = $this->getAttendanceDuration();

        if ($duration === null) {
            return 'N/A';
        }

        $hours = floor($duration / 60);
        $minutes = $duration % 60;

        if ($hours > 0) {
            return sprintf('%dh %02dm', $hours, $minutes);
        }

        return sprintf('%dm', $minutes);
    }

    /**
     * Get formatted check-in time
     */
    public function getFormattedCheckInTime(): ?string
    {
        if (!$this->check_in_time) {
            return null;
        }

        return date('H:i', strtotime($this->check_in_time));
    }

    /**
     * Get formatted check-out time
     */
    public function getFormattedCheckOutTime(): ?string
    {
        if (!$this->check_out_time) {
            return null;
        }

        return date('H:i', strtotime($this->check_out_time));
    }

    /**
     * Get status badge color class
     */
    public function getStatusBadgeClass(): string
    {
        return match($this->status) {
            'present' => 'badge-success',
            'late' => 'badge-warning',
            'absent' => 'badge-danger',
            'excused' => 'badge-info',
            default => 'badge-secondary'
        };
    }

    /**
     * Get status icon
     */
    public function getStatusIcon(): string
    {
        return match($this->status) {
            'present' => 'fa-check-circle',
            'late' => 'fa-clock',
            'absent' => 'fa-times-circle',
            'excused' => 'fa-info-circle',
            default => 'fa-question-circle'
        };
    }

    /**
     * Get status display text
     */
    public function getStatusText(): string
    {
        return match($this->status) {
            'present' => 'Present',
            'late' => 'Late',
            'absent' => 'Absent',
            'excused' => 'Excused',
            default => 'Unknown'
        };
    }

    /**
     * Check if learner was on time
     */
    public function wasOnTime(): ?bool
    {
        if (!$this->check_in_time || !isset($this->session['start_time'])) {
            return null;
        }

        $checkIn = new \DateTime($this->check_in_time);
        $sessionStart = new \DateTime($this->session['session_date'] . ' ' . $this->session['start_time']);

        return $checkIn <= $sessionStart;
    }

    /**
     * Get minutes late (negative if early)
     */
    public function getMinutesLate(): ?int
    {
        if (!$this->check_in_time || !isset($this->session['start_time'])) {
            return null;
        }

        $checkIn = new \DateTime($this->check_in_time);
        $sessionStart = new \DateTime($this->session['session_date'] . ' ' . $this->session['start_time']);

        $diff = ($checkIn->getTimestamp() - $sessionStart->getTimestamp()) / 60;

        return (int) round($diff);
    }

    /**
     * Get formatted lateness
     */
    public function getFormattedLateness(): string
    {
        $minutes = $this->getMinutesLate();

        if ($minutes === null) {
            return 'N/A';
        }

        if ($minutes <= 0) {
            return 'On time';
        }

        if ($minutes < 60) {
            return "$minutes minute" . ($minutes > 1 ? 's' : '') . " late";
        }

        $hours = floor($minutes / 60);
        $remainingMinutes = $minutes % 60;

        return sprintf('%dh %02dm late', $hours, $remainingMinutes);
    }

    /**
     * Check if attendance counts as participation
     * (present or late counts, absent and excused don't)
     */
    public function countsAsParticipation(): bool
    {
        return in_array($this->status, ['present', 'late']);
    }

    /**
     * Get attendance points (for grading purposes)
     * Present: 100%, Late: 80%, Excused: 50%, Absent: 0%
     */
    public function getAttendancePoints(): float
    {
        return match($this->status) {
            'present' => 100.0,
            'late' => 80.0,
            'excused' => 50.0,
            'absent' => 0.0,
            default => 0.0
        };
    }
}
