<?php

namespace App\Middleware;

use App\Core\Session;

/**
 * Rate Limit Middleware
 *
 * Prevents abuse by limiting the number of requests per time window
 */
class RateLimitMiddleware
{
    /**
     * Rate limit configurations by type
     * Format: [requests => max requests, window => time window in seconds]
     */
    private array $limits = [
        'api' => ['requests' => 60, 'window' => 60],          // 60 requests per minute
        'auth' => ['requests' => 5, 'window' => 300],         // 5 requests per 5 minutes
        'submission' => ['requests' => 30, 'window' => 60],   // 30 requests per minute
        'upload' => ['requests' => 10, 'window' => 60],       // 10 uploads per minute
        'password_reset' => ['requests' => 3, 'window' => 600] // 3 requests per 10 minutes
    ];

    /**
     * Handle rate limiting
     *
     * @param string $type Rate limit type (api, auth, submission, upload, password_reset)
     * @return bool True if request allowed, false if rate limit exceeded
     */
    public function handle(string $type = 'api'): bool
    {
        // Get rate limit config for this type
        $config = $this->limits[$type] ?? $this->limits['api'];
        $maxRequests = $config['requests'];
        $window = $config['window'];

        // Generate unique key for this user/IP and type
        $key = $this->getRateLimitKey($type);

        // Get current request data from session
        $rateLimitData = Session::get("rate_limit_{$key}", [
            'requests' => [],
            'blocked_until' => null
        ]);

        $now = time();

        // Check if user is currently blocked
        if ($rateLimitData['blocked_until'] && $now < $rateLimitData['blocked_until']) {
            $remainingTime = $rateLimitData['blocked_until'] - $now;
            $this->logRateLimitViolation($key, $type, $remainingTime);
            return false;
        }

        // Remove old requests outside the time window
        $rateLimitData['requests'] = array_filter(
            $rateLimitData['requests'],
            function ($timestamp) use ($now, $window) {
                return ($now - $timestamp) < $window;
            }
        );

        // Check if limit exceeded
        if (count($rateLimitData['requests']) >= $maxRequests) {
            // Block user for the window duration
            $rateLimitData['blocked_until'] = $now + $window;
            Session::set("rate_limit_{$key}", $rateLimitData);

            $this->logRateLimitViolation($key, $type, $window);
            return false;
        }

        // Add current request timestamp
        $rateLimitData['requests'][] = $now;
        $rateLimitData['blocked_until'] = null;

        // Save updated data
        Session::set("rate_limit_{$key}", $rateLimitData);

        return true;
    }

    /**
     * Get remaining requests for a given type
     *
     * @param string $type Rate limit type
     * @return array ['remaining' => int, 'reset_in' => int (seconds)]
     */
    public function getRemaining(string $type = 'api'): array
    {
        $config = $this->limits[$type] ?? $this->limits['api'];
        $maxRequests = $config['requests'];
        $window = $config['window'];

        $key = $this->getRateLimitKey($type);
        $rateLimitData = Session::get("rate_limit_{$key}", ['requests' => []]);

        $now = time();

        // Filter recent requests
        $recentRequests = array_filter(
            $rateLimitData['requests'],
            function ($timestamp) use ($now, $window) {
                return ($now - $timestamp) < $window;
            }
        );

        $remaining = max(0, $maxRequests - count($recentRequests));

        // Calculate reset time (oldest request + window)
        $oldestRequest = !empty($recentRequests) ? min($recentRequests) : $now;
        $resetIn = max(0, ($oldestRequest + $window) - $now);

        return [
            'remaining' => $remaining,
            'reset_in' => $resetIn
        ];
    }

    /**
     * Generate rate limit key based on user ID or IP address
     *
     * @param string $type Rate limit type
     * @return string Unique key
     */
    private function getRateLimitKey(string $type): string
    {
        // Prefer user ID if authenticated
        $userId = Session::get('user_id');
        if ($userId) {
            return "user_{$userId}_{$type}";
        }

        // Fall back to IP address
        $ip = $this->getClientIp();
        return "ip_{$ip}_{$type}";
    }

    /**
     * Get client IP address
     *
     * @return string IP address
     */
    private function getClientIp(): string
    {
        // Check for proxy headers
        $headers = [
            'HTTP_CF_CONNECTING_IP',    // Cloudflare
            'HTTP_X_FORWARDED_FOR',     // Standard proxy header
            'HTTP_X_REAL_IP',           // Nginx proxy
            'REMOTE_ADDR'               // Direct connection
        ];

        foreach ($headers as $header) {
            if (!empty($_SERVER[$header])) {
                $ip = $_SERVER[$header];

                // Handle comma-separated IPs (X-Forwarded-For can have multiple)
                if (strpos($ip, ',') !== false) {
                    $ips = explode(',', $ip);
                    $ip = trim($ips[0]);
                }

                // Validate IP address
                if (filter_var($ip, FILTER_VALIDATE_IP)) {
                    return $ip;
                }
            }
        }

        return '0.0.0.0';
    }

    /**
     * Log rate limit violation
     *
     * @param string $key Rate limit key
     * @param string $type Rate limit type
     * @param int $blockedFor Duration blocked in seconds
     */
    private function logRateLimitViolation(string $key, string $type, int $blockedFor): void
    {
        $ip = $this->getClientIp();
        $userId = Session::get('user_id', 'guest');
        $url = $_SERVER['REQUEST_URI'] ?? 'unknown';

        $message = "Rate limit exceeded - Key: {$key}, Type: {$type}, IP: {$ip}, " .
                   "User: {$userId}, URL: {$url}, Blocked for: {$blockedFor}s";

        log_message($message, 'warning');
    }

    /**
     * Check rate limit and return JSON error if exceeded
     *
     * @param string $type Rate limit type
     * @return bool True if allowed, exits with JSON error if blocked
     */
    public function checkOrFail(string $type = 'api'): bool
    {
        if (!$this->handle($type)) {
            $remaining = $this->getRemaining($type);

            http_response_code(429);
            header('Content-Type: application/json');
            header('Retry-After: ' . $remaining['reset_in']);

            echo json_encode([
                'success' => false,
                'error' => 'Too Many Requests',
                'message' => 'Rate limit exceeded. Please try again later.',
                'retry_after' => $remaining['reset_in']
            ]);

            exit;
        }

        return true;
    }

    /**
     * Reset rate limit for a user (admin function)
     *
     * @param int $userId User ID to reset
     * @param string $type Rate limit type (optional, null = all types)
     */
    public static function resetForUser(int $userId, ?string $type = null): void
    {
        if ($type) {
            Session::delete("rate_limit_user_{$userId}_{$type}");
        } else {
            // Reset all types for this user
            foreach (['api', 'auth', 'submission', 'upload', 'password_reset'] as $limitType) {
                Session::delete("rate_limit_user_{$userId}_{$limitType}");
            }
        }
    }

    /**
     * Get rate limit headers for API responses
     *
     * @param string $type Rate limit type
     * @return array Headers to add to response
     */
    public function getRateLimitHeaders(string $type = 'api'): array
    {
        $config = $this->limits[$type] ?? $this->limits['api'];
        $remaining = $this->getRemaining($type);

        return [
            'X-RateLimit-Limit' => $config['requests'],
            'X-RateLimit-Remaining' => $remaining['remaining'],
            'X-RateLimit-Reset' => time() + $remaining['reset_in']
        ];
    }
}
