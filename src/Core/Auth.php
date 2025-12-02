<?php

namespace App\Core;

/**
 * Authentication State Manager
 *
 * Manages user authentication state using the Session class.
 * Provides methods to check authentication, get current user, login/logout.
 * Caches user data to prevent repeated database queries.
 */
class Auth
{
    private Session $session;
    private Database $db;
    private ?array $user = null;
    private bool $userLoaded = false;

    public function __construct(Session $session, Database $db)
    {
        $this->session = $session;
        $this->db = $db;
    }

    /**
     * Check if user is authenticated
     */
    public function check(): bool
    {
        return $this->session->isLoggedIn();
    }

    /**
     * Check if user is NOT authenticated (guest)
     */
    public function guest(): bool
    {
        return !$this->check();
    }

    /**
     * Get the authenticated user's ID
     */
    public function id(): ?int
    {
        return $this->session->getUserId();
    }

    /**
     * Get the authenticated user's full data (cached)
     *
     * @return array|null User data or null if not authenticated
     */
    public function user(): ?array
    {
        if (!$this->check()) {
            return null;
        }

        // Lazy load user data (cache for request lifetime)
        if (!$this->userLoaded) {
            $userId = $this->id();

            $sql = "SELECT u.*,
                           o.name as organization_name,
                           GROUP_CONCAT(r.name) as roles
                    FROM users u
                    LEFT JOIN organizations o ON u.organization_id = o.id
                    LEFT JOIN user_roles ur ON u.id = ur.user_id
                    LEFT JOIN roles r ON ur.role_id = r.id
                    WHERE u.id = ? AND u.deleted_at IS NULL
                    GROUP BY u.id";

            $this->user = $this->db->fetchOne($sql, [$userId]);
            $this->userLoaded = true;
        }

        return $this->user ?: null;
    }

    /**
     * Log in a user (sets authentication state)
     *
     * @param array $user User data from database
     */
    public function login(array $user): void
    {
        // Set user ID in session (automatically regenerates session ID for security)
        $this->session->setUserId((int)$user['id']);

        // Cache user data
        $this->user = $user;
        $this->userLoaded = true;
    }

    /**
     * Log out the current user (destroys session)
     */
    public function logout(): void
    {
        $this->session->destroy();
        $this->user = null;
        $this->userLoaded = false;
    }

    /**
     * Check if the authenticated user has a specific role
     *
     * @param string|array $roles Role name(s) to check
     * @return bool True if user has ANY of the specified roles
     */
    public function hasRole($roles): bool
    {
        $user = $this->user();

        if (!$user || empty($user['roles'])) {
            return false;
        }

        $userRoles = explode(',', $user['roles']);
        $roles = (array) $roles;

        foreach ($roles as $role) {
            if (in_array($role, $userRoles)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Get the current user's roles as an array
     *
     * @return array Array of role names
     */
    public function roles(): array
    {
        $user = $this->user();

        if (!$user || empty($user['roles'])) {
            return [];
        }

        return explode(',', $user['roles']);
    }

    /**
     * Check if user is a super admin
     */
    public function isSuperAdmin(): bool
    {
        return $this->hasRole(ROLE_SUPER_ADMIN);
    }

    /**
     * Check if user is an admin (super admin or admin)
     */
    public function isAdmin(): bool
    {
        return $this->hasRole([ROLE_SUPER_ADMIN, ROLE_ADMIN]);
    }

    /**
     * Check if user is a trainer
     */
    public function isTrainer(): bool
    {
        return $this->hasRole(ROLE_TRAINER);
    }

    /**
     * Check if user is a learner
     */
    public function isLearner(): bool
    {
        return $this->hasRole(ROLE_LEARNER);
    }

    /**
     * Get the authenticated user's full name
     */
    public function name(): ?string
    {
        $user = $this->user();

        if (!$user) {
            return null;
        }

        return trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? ''));
    }

    /**
     * Get the authenticated user's email
     */
    public function email(): ?string
    {
        $user = $this->user();
        return $user['email'] ?? null;
    }
}
