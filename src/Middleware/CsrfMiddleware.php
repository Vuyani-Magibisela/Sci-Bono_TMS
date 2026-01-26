<?php

namespace App\Middleware;

use App\Core\Session;
use App\Core\Request;
use App\Core\Response;

/**
 * CSRF Middleware
 *
 * Protects against Cross-Site Request Forgery attacks.
 * Verifies CSRF tokens on POST, PUT, and DELETE requests.
 */
class CsrfMiddleware
{
    private Session $session;

    public function __construct(Session $session)
    {
        $this->session = $session;
    }

    /**
     * Handle the middleware logic
     *
     * @param Request $request
     * @param Response $response
     * @return bool True to continue, false to stop execution
     */
    public function handle(Request $request, Response $response): bool
    {
        // Skip CSRF verification for safe methods (GET, HEAD, OPTIONS)
        if (in_array($request->getMethod(), ['GET', 'HEAD', 'OPTIONS'])) {
            return true;
        }

        // Skip CSRF verification for API routes (using session-based auth is sufficient)
        $path = $request->getPath();
        if (strpos($path, '/api/') === 0 || strpos($path, '/api/') !== false) {
            return true;
        }

        // Get CSRF token from request (check POST body first, then header)
        $token = $request->input('_csrf_token');
        if (!$token) {
            // Check for X-CSRF-TOKEN header
            $token = $request->getHeader('X-CSRF-TOKEN');
        }
        if (!$token) {
            // Check for X-CSRF-Token header (different case)
            $token = $request->getHeader('X-CSRF-Token');
        }

        // Verify token
        if (!$token || !$this->session->verifyCsrfToken($token)) {
            // Log the attempt
            log_message(
                'CSRF token mismatch from IP: ' . $request->getIp() .
                ' for URL: ' . $request->getUrl(),
                'warning'
            );

            // Return 403 Forbidden
            $response->error('CSRF token mismatch. Please try again.', 'CSRF_ERROR', 403);

            return false; // Stop execution
        }

        // Token is valid, allow request to proceed
        return true;
    }
}
