<?php

namespace App\Services;

use App\Repositories\UserRepository;
use App\Core\Auth;
use App\Core\Session;
use App\Core\Request;
use App\Services\EmailService;

/**
 * Authentication Service
 *
 * Contains all business logic for authentication operations.
 * Handles login, registration, password reset, email verification.
 */
class AuthService
{
    private UserRepository $userRepository;
    private Session $session;
    private Auth $auth;
    private Request $request;
    private EmailService $emailService;

    public function __construct(
        UserRepository $userRepository,
        Session $session,
        Auth $auth,
        Request $request
    ) {
        $this->userRepository = $userRepository;
        $this->session = $session;
        $this->emailService = new EmailService();
        $this->auth = $auth;
        $this->request = $request;
    }

    /**
     * Attempt to log in a user
     *
     * @param string $email User's email
     * @param string $password User's password
     * @return array Result array with success status and message
     */
    public function login(string $email, string $password): array
    {
        // 1. Check rate limiting
        if (!$this->checkRateLimit($email)) {
            return [
                'success' => false,
                'message' => 'Too many login attempts. Please try again in 15 minutes.'
            ];
        }

        // 2. Find user by email
        $user = $this->userRepository->findByEmail($email);

        if (!$user) {
            $this->recordFailedLogin($email);
            return [
                'success' => false,
                'message' => 'Invalid email or password.'
            ];
        }

        // 3. Verify password
        if (!password_verify($password, $user['password'])) {
            $this->recordFailedLogin($email);
            return [
                'success' => false,
                'message' => 'Invalid email or password.'
            ];
        }

        // 4. Check account status (must be active)
        if ($user['status'] !== USER_STATUS_ACTIVE) {
            return [
                'success' => false,
                'message' => 'Your account is not active. Please contact support.'
            ];
        }

        // 5. Check if password needs rehashing (bcrypt cost changed)
        if (password_needs_rehash($user['password'], PASSWORD_BCRYPT, ['cost' => 12])) {
            $this->userRepository->update($user['id'], [
                'password' => $password // Will be hashed in repository
            ]);
        }

        // 6. Successful login
        $this->clearFailedLogins($email);
        $this->userRepository->updateLastLogin($user['id']);
        $this->auth->login($user);

        // Log successful login
        log_message("User {$user['id']} ({$user['email']}) logged in from IP: " . $this->request->getIp(), 'info');

        return [
            'success' => true,
            'user' => $user
        ];
    }

    /**
     * Register a new user
     *
     * @param array $data User registration data
     * @return array Result array with success status and message
     */
    public function register(array $data): array
    {
        // 1. Check if email already exists (validation should catch this, but double-check)
        if ($this->userRepository->emailExists($data['email'])) {
            return [
                'success' => false,
                'message' => 'An account with this email already exists.'
            ];
        }

        // 2. Create user (password will be hashed in repository)
        // Status is set to 'active' (auto-activate per user requirement)
        $userId = $this->userRepository->create([
            'email' => $data['email'],
            'password' => $data['password'],
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'phone' => $data['phone'] ?? null,
            'status' => USER_STATUS_ACTIVE
        ]);

        // 3. Assign default role (learner)
        $this->assignDefaultRole($userId);

        // 4. Get the created user
        $user = $this->userRepository->findById($userId);

        // Log registration
        log_message("New user registered: {$user['email']} (ID: {$userId})", 'info');

        return [
            'success' => true,
            'message' => 'Registration successful! You can now login.',
            'user_id' => $userId,
            'user' => $user
        ];
    }

    /**
     * Log out the current user
     */
    public function logout(): void
    {
        $user = $this->auth->user();

        if ($user) {
            log_message("User {$user['id']} ({$user['email']}) logged out", 'info');
        }

        $this->auth->logout();
    }

    /**
     * Request a password reset
     *
     * @param string $email User's email
     * @return array Result array with success status and message
     */
    public function requestPasswordReset(string $email): array
    {
        // Find user by email
        $user = $this->userRepository->findByEmail($email);

        // Always return success message for security (don't reveal if email exists)
        if (!$user) {
            log_message("Password reset requested for non-existent email: {$email}", 'info');

            return [
                'success' => true,
                'message' => 'If an account exists with this email, you will receive password reset instructions.'
            ];
        }

        // Generate reset token (64 hex characters)
        $token = bin2hex(random_bytes(32));

        // Set token expiration (1 hour from now)
        $expiresAt = date('Y-m-d H:i:s', strtotime('+1 hour'));

        // Save token to database
        $this->userRepository->setPasswordResetToken($user['id'], $token, $expiresAt);

        // Send password reset email
        $emailResult = $this->emailService->sendPasswordReset(
            $user['email'],
            $token,
            $user['first_name'] . ' ' . $user['last_name']
        );

        // Log the reset request
        log_message(
            "Password reset requested for {$user['email']}. Email sent: " . ($emailResult['success'] ? 'Yes' : 'No'),
            'info'
        );

        // Even if email fails, we return success to prevent email enumeration
        return [
            'success' => true,
            'message' => 'If an account exists with this email, you will receive password reset instructions.'
        ];
    }

    /**
     * Reset user's password with token
     *
     * @param string $token Password reset token
     * @param string $newPassword New password
     * @return array Result array with success status and message
     */
    public function resetPassword(string $token, string $newPassword): array
    {
        // Find user by reset token
        $user = $this->userRepository->findByPasswordResetToken($token);

        if (!$user) {
            return [
                'success' => false,
                'message' => 'Invalid or expired password reset token.'
            ];
        }

        // Update password (will be hashed in repository)
        $this->userRepository->update($user['id'], [
            'password' => $newPassword
        ]);

        // Clear reset token
        $this->userRepository->clearPasswordResetToken($user['id']);

        // Log password change
        log_message("Password reset successful for user {$user['id']} ({$user['email']})", 'info');

        return [
            'success' => true,
            'message' => 'Your password has been reset successfully. You can now login with your new password.'
        ];
    }

    /**
     * Verify user's email address
     *
     * @param string $token Email verification token
     * @return array Result array with success status and message
     */
    public function verifyEmail(string $token): array
    {
        // Find user by verification token
        $user = $this->userRepository->findByEmailVerificationToken($token);

        if (!$user) {
            return [
                'success' => false,
                'message' => 'Invalid verification token.'
            ];
        }

        // Mark email as verified
        $this->userRepository->markEmailVerified($user['id']);

        // Log email verification
        log_message("Email verified for user {$user['id']} ({$user['email']})", 'info');

        return [
            'success' => true,
            'message' => 'Your email has been verified successfully! You can now login.'
        ];
    }

    // ==================== Private Helper Methods ====================

    /**
     * Check if user has exceeded login rate limit
     *
     * @param string $email User's email
     * @return bool True if under limit, false if exceeded
     */
    private function checkRateLimit(string $email): bool
    {
        $key = 'login_attempts_' . md5($email . $this->request->getIp());
        $attempts = $this->session->get($key, []);

        // Filter out attempts older than the rate limit window (15 minutes)
        $now = time();
        $attempts = array_filter($attempts, function ($timestamp) use ($now) {
            return ($now - $timestamp) < RATE_LIMIT_LOGIN_WINDOW;
        });

        // Check if under limit
        return count($attempts) < RATE_LIMIT_LOGIN_ATTEMPTS;
    }

    /**
     * Record a failed login attempt
     *
     * @param string $email User's email
     */
    private function recordFailedLogin(string $email): void
    {
        $key = 'login_attempts_' . md5($email . $this->request->getIp());
        $attempts = $this->session->get($key, []);
        $attempts[] = time();
        $this->session->set($key, $attempts);

        log_message("Failed login attempt for {$email} from IP: " . $this->request->getIp(), 'warning');
    }

    /**
     * Clear failed login attempts for a user
     *
     * @param string $email User's email
     */
    private function clearFailedLogins(string $email): void
    {
        $key = 'login_attempts_' . md5($email . $this->request->getIp());
        $this->session->remove($key);
    }

    /**
     * Assign default role (learner) to a new user
     *
     * @param int $userId User ID
     */
    private function assignDefaultRole(int $userId): void
    {
        // Get the learner role
        $role = $this->userRepository->getRoleByName(ROLE_LEARNER);

        if ($role) {
            $this->userRepository->assignRole($userId, $role['id']);
        } else {
            log_message("Warning: Could not assign default role to user {$userId}. Learner role not found.", 'warning');
        }
    }
}
