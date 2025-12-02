<?php

namespace App\Middleware;

use App\Core\Auth;
use App\Core\Session;
use App\Core\Request;
use App\Core\Response;

/**
 * Role Middleware
 *
 * Restricts access to routes based on user roles.
 * Checks if the authenticated user has one of the required roles.
 */
class RoleMiddleware
{
    private Auth $auth;
    private Session $session;
    private array $requiredRoles;

    /**
     * @param Auth $auth
     * @param Session $session
     * @param array $requiredRoles Array of role names (e.g., ['admin', 'super_admin'])
     */
    public function __construct(Auth $auth, Session $session, array $requiredRoles = [])
    {
        $this->auth = $auth;
        $this->session = $session;
        $this->requiredRoles = $requiredRoles;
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
        // Check if user is authenticated first
        if ($this->auth->guest()) {
            // Store where the user wanted to go
            $this->session->set('intended_url', $request->getUrl());

            // Flash error message
            $this->session->error('Please login to access this page.');

            // Redirect to login
            $response->redirect('/auth/login');

            return false; // Stop execution
        }

        // Check if user has ANY of the required roles
        if (!empty($this->requiredRoles) && !$this->auth->hasRole($this->requiredRoles)) {
            // Log unauthorized access attempt
            $user = $this->auth->user();
            log_message(
                'Unauthorized access attempt by user ' . $user['id'] . ' (' . $user['email'] . ')' .
                ' to URL: ' . $request->getUrl() .
                ' (Required roles: ' . implode(', ', $this->requiredRoles) . ')',
                'warning'
            );

            // Flash error message
            $this->session->error('You do not have permission to access this page.');

            // Return 403 Forbidden
            $response->error(
                'You do not have permission to access this resource.',
                'FORBIDDEN',
                403
            );

            return false; // Stop execution
        }

        // User has required role, allow request to proceed
        return true;
    }
}
