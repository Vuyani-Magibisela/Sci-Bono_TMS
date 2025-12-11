<?php

namespace App\Controllers;

use App\Core\Controller;

/**
 * Admin Controller
 *
 * Handles admin-specific pages
 */
class AdminController extends Controller
{
    public function __construct()
    {
        parent::__construct();

        // Require admin role for all admin controller methods
        if (!$this->auth->hasRole(['super_admin', 'admin'])) {
            redirect('/dashboard');
            exit;
        }
    }

    /**
     * Display development status page
     *
     * @return void
     */
    public function devStatus(): void
    {
        $data = [
            'page_title' => 'Development Status',
            'title' => 'Development Status',
            'systemName' => config('app.name', 'Sci-Bono Training Management System'),
            'version' => '1.4.0',
            'environment' => config('app.env', 'development'),
        ];

        $this->view('admin/dev_status', $data);
    }
}
