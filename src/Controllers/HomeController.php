<?php

namespace App\Controllers;

/**
 * Home Controller
 *
 * Handles homepage and public pages
 */
class HomeController extends Controller
{
    /**
     * Display homepage
     *
     * @return void
     */
    public function index(): void
    {
        $data = [
            'title' => 'Welcome to Sci-Bono TMS',
            'systemName' => config('app.name', 'Sci-Bono Training Management System'),
            'version' => APP_VERSION,
            'environment' => config('app.env', 'production'),
        ];

        $this->view('home/index', $data, null);
    }

    /**
     * Test database connection
     *
     * Returns JSON with database statistics
     *
     * @return void
     */
    public function testDatabase(): void
    {
        try {
            $db = $this->db();

            // Test database connection by counting records
            $stats = [
                'roles' => $db->count('roles'),
                'permissions' => $db->count('permissions'),
                'users' => $db->count('users'),
                'organizations' => $db->count('organizations'),
            ];

            // Get roles list
            $roles = $db->fetchAll("SELECT name, display_name FROM roles ORDER BY id");

            // Get permissions grouped by module
            $permissionsByModule = [];
            $modules = $db->fetchAll("SELECT DISTINCT module FROM permissions ORDER BY module");

            foreach ($modules as $module) {
                $moduleName = $module['module'];
                $count = $db->count('permissions', 'module = ?', [$moduleName]);
                $permissionsByModule[$moduleName] = $count;
            }

            $this->success([
                'connection' => 'successful',
                'database' => config('database.database', 'sci_bono_tms'),
                'stats' => $stats,
                'roles' => $roles,
                'permissions_by_module' => $permissionsByModule,
            ], 'Database connection successful');

        } catch (\Exception $e) {
            $this->error(
                'Database connection failed: ' . $e->getMessage(),
                'DATABASE_ERROR',
                500
            );
        }
    }
}
