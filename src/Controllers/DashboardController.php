<?php

namespace App\Controllers;

use App\Core\Auth;

/**
 * Dashboard Controller
 *
 * Handles the main dashboard view for authenticated users.
 * This is a placeholder implementation for Sprint 2.
 */
class DashboardController extends Controller
{
    private Auth $auth;

    public function __construct()
    {
        parent::__construct();
        $this->auth = new Auth($this->session(), $this->db());
    }

    /**
     * Show the dashboard (placeholder)
     */
    public function index(): void
    {
        // Get current user data
        $user = $this->auth->user();

        $this->view('dashboard/index', [
            'title' => 'Dashboard',
            'user' => $user
        ]);
    }
}
