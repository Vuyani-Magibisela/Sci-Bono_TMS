<?php

namespace App\Middleware;

use App\Core\Auth;
use App\Core\Session;
use App\Core\Request;
use App\Core\Response;

/**
 * Authentication Middleware
 *
 * Protects routes by ensuring users are authenticated.
 * Redirects unauthenticated users to the login page.
 * Stores the intended URL for redirection after login.
 */
class AuthMiddleware
{
    private Auth $auth;
    private Session $session;

    public function __construct(Auth $auth, Session $session)
    {
        $this->auth = $auth;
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
        // Check if user is authenticated
        if ($this->auth->guest()) {
            // Store where the user wanted to go
            $this->session->set('intended_url', $request->getUrl());

            // Flash error message
            $this->session->error('Please login to access this page.');

            // Redirect to login
            $response->redirect('/auth/login');

            return false; // Stop execution
        }

        // User is authenticated, allow request to proceed
        return true;
    }
}
