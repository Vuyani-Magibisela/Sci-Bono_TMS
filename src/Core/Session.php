<?php

namespace App\Core;

/**
 * Session Class
 *
 * Session management with security features
 * Handles session lifecycle, flash messages, and CSRF tokens
 */
class Session
{
    /**
     * Session started flag
     *
     * @var bool
     */
    private static bool $started = false;

    /**
     * Session configuration
     *
     * @var array
     */
    private array $config;

    /**
     * Constructor
     *
     * @param array $config Session configuration
     */
    public function __construct(array $config = [])
    {
        $this->config = $config;
    }

    /**
     * Start session with security settings
     *
     * @return void
     */
    public function start(): void
    {
        if (self::$started || session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        // Configure session parameters
        $this->configure();

        // Start session
        session_start();
        self::$started = true;

        // Check for session expiration due to inactivity
        if ($this->has('user_id') && $this->has('_last_activity')) {
            $lifetime = $this->config['lifetime'] ?? ini_get('session.gc_maxlifetime');
            if (time() - $this->get('_last_activity') > $lifetime) {
                $this->invalidate();
                $this->error('Your session has expired due to inactivity. Please login again.');
                // Important: Return here to prevent further processing on the expired session
                return;
            }
        }

        // Update last activity timestamp
        $this->set('_last_activity', time());

        // Handle flash messages (mark for deletion on next request)
        $this->ageFlashData();

        // Regenerate session ID periodically for security
        $this->regeneratePeriodically();
    }

    /**
     * Configure session parameters
     *
     * @return void
     */
    private function configure(): void
    {
        $lifetime = $this->config['lifetime'] ?? SESSION_LIFETIME;
        $path = $this->config['path'] ?? 'storage/sessions';
        $domain = $this->config['domain'] ?? '';
        $secure = $this->config['secure'] ?? false;
        $httpOnly = $this->config['http_only'] ?? true;
        $sameSite = $this->config['same_site'] ?? 'Lax';

        // Set session cookie parameters
        session_set_cookie_params([
            'lifetime' => $lifetime,
            'path' => '/',
            'domain' => $domain,
            'secure' => $secure,
            'httponly' => $httpOnly,
            'samesite' => $sameSite,
        ]);

        // Set session save path
        if (!is_dir(ROOT_PATH . '/' . $path)) {
            @mkdir(ROOT_PATH . '/' . $path, 0775, true);
        }
        session_save_path(ROOT_PATH . '/' . $path);

        // Set session name
        session_name('sci_bono_tms_session');

        // Set garbage collection
        ini_set('session.gc_probability', 1);
        ini_set('session.gc_divisor', 100);
        ini_set('session.gc_maxlifetime', $lifetime);
    }

    /**
     * Set session value
     *
     * @param string $key Session key
     * @param mixed $value Session value
     * @return void
     */
    public function set(string $key, $value): void
    {
        $_SESSION[$key] = $value;
    }

    /**
     * Get session value
     *
     * @param string $key Session key
     * @param mixed $default Default value if not found
     * @return mixed
     */
    public function get(string $key, $default = null)
    {
        return $_SESSION[$key] ?? $default;
    }

    /**
     * Check if session key exists
     *
     * @param string $key Session key
     * @return bool
     */
    public function has(string $key): bool
    {
        return isset($_SESSION[$key]);
    }

    /**
     * Remove session value
     *
     * @param string $key Session key
     * @return void
     */
    public function remove(string $key): void
    {
        unset($_SESSION[$key]);
    }

    /**
     * Store flash message (available only on next request)
     *
     * @param string $key Flash key
     * @param mixed $value Flash value
     * @return void
     */
    public function flash(string $key, $value): void
    {
        $_SESSION['_flash'][$key] = [
            'value' => $value,
            'age' => 0,
        ];
    }

    /**
     * Get flash message
     *
     * @param string $key Flash key
     * @param mixed $default Default value if not found
     * @return mixed
     */
    public function getFlash(string $key, $default = null)
    {
        if (isset($_SESSION['_flash'][$key])) {
            return $_SESSION['_flash'][$key]['value'];
        }

        return $default;
    }

    /**
     * Check if flash message exists
     *
     * @param string $key Flash key
     * @return bool
     */
    public function hasFlash(string $key): bool
    {
        return isset($_SESSION['_flash'][$key]);
    }

    /**
     * Age flash data (increment age and remove old flashes)
     *
     * @return void
     */
    private function ageFlashData(): void
    {
        if (!isset($_SESSION['_flash'])) {
            return;
        }

        foreach ($_SESSION['_flash'] as $key => $data) {
            // Increment age
            $_SESSION['_flash'][$key]['age']++;

            // Remove flash data after 1 request
            if ($_SESSION['_flash'][$key]['age'] > 1) {
                unset($_SESSION['_flash'][$key]);
            }
        }

        // Clean up empty flash array
        if (empty($_SESSION['_flash'])) {
            unset($_SESSION['_flash']);
        }
    }

    /**
     * Generate CSRF token
     *
     * @return string
     */
    public function generateCsrfToken(): string
    {
        if (!$this->has('_csrf_token')) {
            $token = bin2hex(random_bytes(32));
            $this->set('_csrf_token', $token);
        }

        return $this->get('_csrf_token');
    }

    /**
     * Verify CSRF token
     *
     * @param string $token Token to verify
     * @return bool
     */
    public function verifyCsrfToken(string $token): bool
    {
        $sessionToken = $this->get('_csrf_token');

        if (!$sessionToken) {
            return false;
        }

        return hash_equals($sessionToken, $token);
    }

    /**
     * Regenerate session ID (prevent session fixation)
     *
     * @param bool $deleteOldSession Delete old session data
     * @return bool
     */
    public function regenerate(bool $deleteOldSession = true): bool
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            return false;
        }

        // Store regeneration timestamp
        $this->set('_last_regeneration', time());

        return session_regenerate_id($deleteOldSession);
    }

    /**
     * Regenerate session ID periodically for security
     *
     * @return void
     */
    private function regeneratePeriodically(): void
    {
        $lastRegeneration = $this->get('_last_regeneration', 0);
        $interval = SESSION_REGENERATE_AFTER ?? 300; // 5 minutes

        if (time() - $lastRegeneration > $interval) {
            $this->regenerate();
        }
    }

    /**
     * Destroy session completely
     *
     * @return void
     */
    public function destroy(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            // Clear session data
            $_SESSION = [];

            // Delete session cookie
            if (ini_get('session.use_cookies')) {
                $params = session_get_cookie_params();
                setcookie(
                    session_name(),
                    '',
                    time() - 42000,
                    $params['path'],
                    $params['domain'],
                    $params['secure'],
                    $params['httponly']
                );
            }

            // Destroy session
            session_destroy();
            self::$started = false;
        }
    }

    /**
     * Invalidate the current session by logging the user out and clearing sensitive data.
     * Keeps the session active for flash messages.
     *
     * @return void
     */
    public function invalidate(): void
    {
        $this->remove('user_id');
        $this->remove('_last_activity');
        $this->remove('_last_regeneration');
        $this->regenerate();
    }

    /**
     * Get all session data
     *
     * @return array
     */
    public function all(): array
    {
        return $_SESSION ?? [];
    }

    /**
     * Clear all session data (but keep session active)
     *
     * @return void
     */
    public function clear(): void
    {
        $_SESSION = [];
    }

    /**
     * Get session ID
     *
     * @return string
     */
    public function getId(): string
    {
        return session_id();
    }

    /**
     * Set session ID
     *
     * @param string $id Session ID
     * @return void
     */
    public function setId(string $id): void
    {
        session_id($id);
    }

    /**
     * Store old input data for form repopulation
     *
     * @param array $input Input data
     * @return void
     */
    public function flashInput(array $input): void
    {
        $this->set('_old_input', $input);
    }

    /**
     * Get old input value
     *
     * @param string $key Input key
     * @param mixed $default Default value
     * @return mixed
     */
    public function getOldInput(string $key, $default = null)
    {
        $oldInput = $this->get('_old_input', []);
        return $oldInput[$key] ?? $default;
    }

    /**
     * Store user ID in session (login)
     *
     * @param int $userId User ID
     * @return void
     */
    public function setUserId(int $userId): void
    {
        $this->set('user_id', $userId);
        $this->regenerate(); // Regenerate session ID on login for security
    }

    /**
     * Get user ID from session
     *
     * @return int|null
     */
    public function getUserId(): ?int
    {
        $userId = $this->get('user_id');
        return $userId ? (int) $userId : null;
    }

    /**
     * Remove user ID from session (logout)
     *
     * @return void
     */
    public function removeUserId(): void
    {
        $this->remove('user_id');
    }

    /**
     * Check if user is logged in
     *
     * @return bool
     */
    public function isLoggedIn(): bool
    {
        return $this->has('user_id');
    }

    /**
     * Store success message
     *
     * @param string $message Success message
     * @return void
     */
    public function success(string $message): void
    {
        $this->flash('success', $message);
    }

    /**
     * Store error message
     *
     * @param string $message Error message
     * @return void
     */
    public function error(string $message): void
    {
        $this->flash('error', $message);
    }

    /**
     * Store warning message
     *
     * @param string $message Warning message
     * @return void
     */
    public function warning(string $message): void
    {
        $this->flash('warning', $message);
    }

    /**
     * Store info message
     *
     * @param string $message Info message
     * @return void
     */
    public function info(string $message): void
    {
        $this->flash('info', $message);
    }
}
