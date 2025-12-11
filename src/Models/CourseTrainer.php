<?php

namespace App\Models;

/**
 * Course Trainer Model
 *
 * Represents a trainer assignment to a course
 */
class CourseTrainer
{
    private int $id;
    private int $courseId;
    private int $userId;
    private int $assignedBy;
    private string $role;
    private ?array $permissions;
    private string $assignedAt;
    private ?string $removedAt;

    public function __construct(array $data)
    {
        $this->id = (int)$data['id'];
        $this->courseId = (int)$data['course_id'];
        $this->userId = (int)$data['user_id'];
        $this->assignedBy = (int)$data['assigned_by'];
        $this->role = $data['role'] ?? 'trainer';
        $this->permissions = !empty($data['permissions'])
            ? (is_string($data['permissions']) ? json_decode($data['permissions'], true) : $data['permissions'])
            : null;
        $this->assignedAt = $data['assigned_at'];
        $this->removedAt = $data['removed_at'] ?? null;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getCourseId(): int
    {
        return $this->courseId;
    }

    public function getUserId(): int
    {
        return $this->userId;
    }

    public function getAssignedBy(): int
    {
        return $this->assignedBy;
    }

    public function getRole(): string
    {
        return $this->role;
    }

    public function getPermissions(): ?array
    {
        return $this->permissions;
    }

    public function getAssignedAt(): string
    {
        return $this->assignedAt;
    }

    public function getRemovedAt(): ?string
    {
        return $this->removedAt;
    }

    public function isActive(): bool
    {
        return $this->removedAt === null;
    }

    /**
     * Check if trainer has a specific permission
     */
    public function hasPermission(string $permission): bool
    {
        if ($this->permissions === null) {
            return true; // No restrictions
        }

        return in_array($permission, $this->permissions);
    }

    /**
     * Convert to array
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'course_id' => $this->courseId,
            'user_id' => $this->userId,
            'assigned_by' => $this->assignedBy,
            'role' => $this->role,
            'permissions' => $this->permissions,
            'assigned_at' => $this->assignedAt,
            'removed_at' => $this->removedAt,
            'is_active' => $this->isActive()
        ];
    }
}
