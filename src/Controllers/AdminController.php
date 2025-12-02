<?php

namespace App\Controllers;

/**
 * Admin Controller
 *
 * Handles admin-specific pages
 */
class AdminController extends Controller
{
    /**
     * Display development status page
     *
     * @return void
     */
    public function devStatus(): void
    {
        $data = [
            'title' => 'Development Status',
            'systemName' => config('app.name', 'Sci-Bono Training Management System'),
            'version' => APP_VERSION,
            'environment' => config('app.env', 'production'),
        ];

        $this->view('admin/dev_status', $data);
    }
}
