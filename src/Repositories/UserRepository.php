<?php

namespace App\Repositories;

use App\Core\Database;

/**
 * User Repository
 *
 * Handles all database operations for the users table.
 * Follows the Repository pattern - NO business logic here.
 * All queries use prepared statements for security.
 */
class UserRepository
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    /**
     * Find a user by ID
     *
     * @param int $id User ID
     * @return array|null User data or null if not found
     */
    public function findById(int $id): ?array
    {
        $sql = "SELECT u.*, o.name as organization_name
                FROM users u
                LEFT JOIN organizations o ON u.organization_id = o.id
                WHERE u.id = ? AND u.deleted_at IS NULL";

        $user = $this->db->fetchOne($sql, [$id]);
        return $user ?: null;
    }

    /**
     * Find a user by email address
     *
     * @param string $email Email address
     * @return array|null User data or null if not found
     */
    public function findByEmail(string $email): ?array
    {
        $sql = "SELECT u.*, o.name as organization_name
                FROM users u
                LEFT JOIN organizations o ON u.organization_id = o.id
                WHERE u.email = ? AND u.deleted_at IS NULL";

        $user = $this->db->fetchOne($sql, [$email]);
        return $user ?: null;
    }

    /**
     * Find a user by password reset token
     *
     * @param string $token Reset token
     * @return array|null User data or null if not found
     */
    public function findByPasswordResetToken(string $token): ?array
    {
        $sql = "SELECT u.*
                FROM users u
                WHERE u.password_reset_token = ?
                  AND u.password_reset_expires_at > NOW()
                  AND u.deleted_at IS NULL";

        $user = $this->db->fetchOne($sql, [$token]);
        return $user ?: null;
    }

    /**
     * Find a user by email verification token
     *
     * @param string $token Verification token
     * @return array|null User data or null if not found
     */
    public function findByEmailVerificationToken(string $token): ?array
    {
        $sql = "SELECT u.*
                FROM users u
                WHERE u.email_verification_token = ?
                  AND u.deleted_at IS NULL";

        $user = $this->db->fetchOne($sql, [$token]);
        return $user ?: null;
    }

    /**
     * Create a new user
     *
     * @param array $data User data (email, password, first_name, last_name, etc.)
     * @return int Created user ID
     */
    public function create(array $data): int
    {
        // Hash password if provided
        if (isset($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT, ['cost' => 12]);
        }

        // Set default status to active (auto-activate per user requirement)
        $data['status'] = $data['status'] ?? USER_STATUS_ACTIVE;

        // Set timestamps
        $data['created_at'] = $data['created_at'] ?? date('Y-m-d H:i:s');
        $data['updated_at'] = $data['updated_at'] ?? date('Y-m-d H:i:s');

        return $this->db->insert('users', $data);
    }

    /**
     * Update a user
     *
     * @param int $id User ID
     * @param array $data Data to update
     * @return bool True on success
     */
    public function update(int $id, array $data): bool
    {
        // Hash password if being updated
        if (isset($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT, ['cost' => 12]);
        }

        // Update timestamp
        $data['updated_at'] = date('Y-m-d H:i:s');

        return $this->db->update('users', $data, 'id = ?', [$id]) > 0;
    }

    /**
     * Update user's last login timestamp
     *
     * @param int $id User ID
     * @return bool True on success
     */
    public function updateLastLogin(int $id): bool
    {
        return $this->update($id, ['last_login_at' => date('Y-m-d H:i:s')]);
    }

    /**
     * Mark user's email as verified
     *
     * @param int $id User ID
     * @return bool True on success
     */
    public function markEmailVerified(int $id): bool
    {
        return $this->update($id, [
            'email_verified_at' => date('Y-m-d H:i:s'),
            'email_verification_token' => null,
            'status' => USER_STATUS_ACTIVE
        ]);
    }

    /**
     * Set password reset token for a user
     *
     * @param int $id User ID
     * @param string $token Reset token
     * @param string $expiresAt Expiration datetime
     * @return bool True on success
     */
    public function setPasswordResetToken(int $id, string $token, string $expiresAt): bool
    {
        return $this->update($id, [
            'password_reset_token' => $token,
            'password_reset_expires_at' => $expiresAt
        ]);
    }

    /**
     * Clear password reset token
     *
     * @param int $id User ID
     * @return bool True on success
     */
    public function clearPasswordResetToken(int $id): bool
    {
        return $this->update($id, [
            'password_reset_token' => null,
            'password_reset_expires_at' => null
        ]);
    }

    /**
     * Get all roles for a user
     *
     * @param int $userId User ID
     * @return array Array of role data
     */
    public function getUserRoles(int $userId): array
    {
        $sql = "SELECT r.*
                FROM roles r
                INNER JOIN user_roles ur ON r.id = ur.role_id
                WHERE ur.user_id = ?";

        return $this->db->fetchAll($sql, [$userId]);
    }

    /**
     * Assign a role to a user by role name or ID
     *
     * @param int $userId User ID
     * @param string|int $role Role name (e.g., 'admin') or role ID
     * @param int|null $organizationId Optional organization ID for scoped roles
     * @return bool True on success
     */
    public function assignRole(int $userId, string|int $role, ?int $organizationId = null): bool
    {
        // If role is a string (role name), get the role ID
        if (is_string($role)) {
            $sql = "SELECT id FROM roles WHERE name = ?";
            $roleData = $this->db->fetchOne($sql, [$role]);
            if (!$roleData) {
                return false;
            }
            $roleId = $roleData['id'];
        } else {
            $roleId = $role;
        }

        $data = [
            'user_id' => $userId,
            'role_id' => $roleId,
            'organization_id' => $organizationId,
            'assigned_at' => date('Y-m-d H:i:s')
        ];

        try {
            $this->db->insert('user_roles', $data);
            return true;
        } catch (\Exception $e) {
            // Role might already be assigned (duplicate key)
            return false;
        }
    }

    /**
     * Remove a role from a user
     *
     * @param int $userId User ID
     * @param int $roleId Role ID
     * @return bool True on success
     */
    public function removeRole(int $userId, int $roleId): bool
    {
        return $this->db->delete('user_roles', 'user_id = ? AND role_id = ?', [$userId, $roleId]) > 0;
    }

    /**
     * Check if an email exists in the database
     *
     * @param string $email Email to check
     * @param int|null $excludeId User ID to exclude from check (for updates)
     * @return bool True if email exists
     */
    public function emailExists(string $email, ?int $excludeId = null): bool
    {
        $sql = "SELECT COUNT(*) FROM users WHERE email = ? AND deleted_at IS NULL";
        $params = [$email];

        if ($excludeId !== null) {
            $sql .= " AND id != ?";
            $params[] = $excludeId;
        }

        return $this->db->fetchColumn($sql, $params) > 0;
    }

    /**
     * Get a role by name
     *
     * @param string $name Role name (e.g., 'learner', 'admin')
     * @return array|null Role data or null if not found
     */
    public function getRoleByName(string $name): ?array
    {
        $sql = "SELECT * FROM roles WHERE name = ?";
        $role = $this->db->fetchOne($sql, [$name]);
        return $role ?: null;
    }

    /**
     * Soft delete a user
     *
     * @param int $id User ID
     * @return bool True on success
     */
    public function delete(int $id): bool
    {
        return $this->update($id, ['deleted_at' => date('Y-m-d H:i:s')]);
    }

    /**
     * Get all users (with optional filters)
     *
     * @param array $filters Optional filters (status, organization_id, etc.)
     * @param int $limit Number of records to return
     * @param int $offset Offset for pagination
     * @return array Array of users
     */
    public function findAll(array $filters = [], int $limit = 1000, int $offset = 0): array
    {
        $sql = "SELECT DISTINCT u.*, o.name as organization_name
                FROM users u
                LEFT JOIN organizations o ON u.organization_id = o.id
                LEFT JOIN user_roles ur ON u.id = ur.user_id
                LEFT JOIN roles r ON ur.role_id = r.id
                WHERE 1=1";

        $params = [];

        // Search filter
        if (!empty($filters['search'])) {
            $sql .= " AND (u.first_name LIKE ? OR u.last_name LIKE ? OR u.email LIKE ?)";
            $searchTerm = '%' . $filters['search'] . '%';
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }

        // Role filter
        if (!empty($filters['role'])) {
            $sql .= " AND r.name = ?";
            $params[] = $filters['role'];
        }

        // Organization filter
        if (!empty($filters['organization_id'])) {
            $sql .= " AND u.organization_id = ?";
            $params[] = $filters['organization_id'];
        }

        // Active/Inactive filter
        if (isset($filters['active_only']) && $filters['active_only']) {
            $sql .= " AND u.deleted_at IS NULL";
        } elseif (isset($filters['inactive_only']) && $filters['inactive_only']) {
            $sql .= " AND u.deleted_at IS NOT NULL";
        } else {
            // Default: show only active users
            $sql .= " AND u.deleted_at IS NULL";
        }

        $sql .= " ORDER BY u.created_at DESC";

        if ($limit > 0) {
            $sql .= " LIMIT ? OFFSET ?";
            $params[] = $limit;
            $params[] = $offset;
        }

        return $this->db->fetchAll($sql, $params);
    }

    /**
     * Count all users (with optional filters)
     *
     * @param array $filters Optional filters
     * @return int Total count
     */
    public function count(array $filters = []): int
    {
        $sql = "SELECT COUNT(*) FROM users WHERE deleted_at IS NULL";
        $params = [];

        if (!empty($filters['status'])) {
            $sql .= " AND status = ?";
            $params[] = $filters['status'];
        }

        if (!empty($filters['organization_id'])) {
            $sql .= " AND organization_id = ?";
            $params[] = $filters['organization_id'];
        }

        return (int) $this->db->fetchColumn($sql, $params);
    }

    /**
     * Remove all roles from a user
     *
     * @param int $userId User ID
     * @return bool True on success
     */
    public function removeAllRoles(int $userId): bool
    {
        return $this->db->delete('user_roles', 'user_id = ?', [$userId]) >= 0;
    }

    /**
     * Get count of enrollments for a user
     *
     * @param int $userId User ID
     * @return int Count of enrollments
     */
    public function getEnrollmentsCount(int $userId): int
    {
        $sql = "SELECT COUNT(*) FROM enrollments WHERE user_id = ? AND deleted_at IS NULL";
        return (int) $this->db->fetchColumn($sql, [$userId]);
    }

    /**
     * Get count of courses created by a user
     *
     * @param int $userId User ID
     * @return int Count of courses
     */
    public function getCoursesCreatedCount(int $userId): int
    {
        $sql = "SELECT COUNT(*) FROM courses WHERE created_by = ? AND deleted_at IS NULL";
        return (int) $this->db->fetchColumn($sql, [$userId]);
    }
}
