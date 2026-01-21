<?php

namespace App\Controllers;

use App\Controllers\Controller;
use App\Repositories\UserRepository;
use App\Repositories\OrganizationRepository;

/**
 * User Management Controller
 * Admin interface for managing system users
 */
class UserManagementController extends Controller
{
    private UserRepository $userRepository;
    private OrganizationRepository $organizationRepository;

    public function __construct()
    {
        parent::__construct();

        $this->userRepository = new UserRepository($this->db());
        $this->organizationRepository = new OrganizationRepository($this->db());
    }

    /**
     * List all users with filtering and search
     */
    public function index(): void
    {
        // Get filter parameters
        $search = $this->input('search') ?? '';
        $organization = $this->input('organization') ?? '';
        $status = $this->input('status') ?? '';

        // Get all users (simplified - no pagination for now)
        $users = $this->userRepository->findAll();

        // Fetch roles for each user
        $db = $this->app->getDatabase();
        foreach ($users as &$user) {
            $user['roles'] = $db->fetchAll("
                SELECT r.id, r.name, r.display_name
                FROM roles r
                INNER JOIN user_roles ur ON ur.role_id = r.id
                WHERE ur.user_id = :user_id
                AND (ur.expires_at IS NULL OR ur.expires_at > NOW())
                ORDER BY r.name
            ", ['user_id' => $user['id']]);
        }
        unset($user); // Break reference

        // Apply filters if needed
        if ($search) {
            $users = array_filter($users, function($user) use ($search) {
                $searchLower = strtolower($search);
                return stripos($user['first_name'], $search) !== false ||
                       stripos($user['last_name'], $search) !== false ||
                       stripos($user['email'], $search) !== false;
            });
        }

        if ($organization) {
            $users = array_filter($users, function($user) use ($organization) {
                return $user['organization_id'] == $organization;
            });
        }

        if ($status) {
            $users = array_filter($users, function($user) use ($status) {
                return $user['status'] === $status;
            });
        }

        // Get organizations for filter dropdown
        $organizations = $this->organizationRepository->findAll();

        // Load roles from database for filter dropdown
        $db = $this->app->getDatabase();
        $allRoles = $db->fetchAll("SELECT name, display_name FROM roles ORDER BY display_name");
        $roles = [];
        foreach ($allRoles as $role) {
            $roles[$role['name']] = $role['display_name'];
        }

        $this->view('admin/users/index', [
            'users' => $users,
            'total_users' => count($users),
            'roles' => $roles,
            'organizations' => $organizations,
            'filters' => [
                'search' => $search,
                'organization' => $organization,
                'status' => $status
            ],
            'pagination' => [
                'current_page' => 1,
                'total_pages' => 1,
                'total_records' => count($users),
                'per_page' => count($users),
                'total_users' => count($users)
            ],
            'page_title' => 'User Management'
        ]);
    }

    /**
     * Show user creation form
     */
    public function create(): void
    {
        // Get all organizations for the dropdown
        $organizations = $this->organizationRepository->findAll();

        // Load all roles from database
        $db = $this->app->getDatabase();
        $allRoles = $db->fetchAll("SELECT name, display_name FROM roles ORDER BY display_name");
        $roles = [];
        foreach ($allRoles as $role) {
            $roles[$role['name']] = $role['display_name'];
        }

        $this->view('admin/users/create', [
            'roles' => $roles,
            'organizations' => $organizations,
            'old' => [], // For form repopulation on error
            'page_title' => 'Create User'
        ]);
    }

    /**
     * Store new user
     */
    public function store(): void
    {
        try {
            // Validate required fields
            $required = ['first_name', 'last_name', 'email', 'password'];
            foreach ($required as $field) {
                if (empty($this->input($field))) {
                    $this->session()->error("The {$field} field is required.");
                    $this->redirect('/admin/users/create');
                    return;
                }
            }

            // Validate email format
            $email = $this->input('email');
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $this->session()->error('Please provide a valid email address.');
                $this->redirect('/admin/users/create');
                return;
            }

            // Validate password strength
            $password = $this->input('password');
            if (strlen($password) < 8) {
                $this->session()->error('Password must be at least 8 characters long.');
                $this->redirect('/admin/users/create');
                return;
            }

            // Confirm password match
            if ($password !== $this->input('confirm_password')) {
                $this->session()->error('Passwords do not match.');
                $this->redirect('/admin/users/create');
                return;
            }

            // Prepare user data
            $userData = [
                'first_name' => $this->input('first_name'),
                'last_name' => $this->input('last_name'),
                'email' => $email,
                'password' => $password,
                'phone' => $this->input('phone'),
                'organization_id' => $this->input('organization_id') ?: null,
                'status' => $this->input('status') ?? 'active'
            ];

            // Create user using repository
            $userId = $this->userRepository->create($userData);

            if (!$userId) {
                $this->session()->error('Failed to create user. Please try again.');
                $this->redirect('/admin/users/create');
                return;
            }

            // Assign role if provided
            $selectedRole = $this->input('role');
            if ($selectedRole && $userId) {
                $db = $this->app->getDatabase();

                // Get the role ID
                $role = $db->fetchOne("SELECT id FROM roles WHERE name = :name", ['name' => $selectedRole]);

                if ($role) {
                    // Insert role assignment
                    $db->query("
                        INSERT INTO user_roles (user_id, role_id, assigned_by, assigned_at)
                        VALUES (:user_id, :role_id, :assigned_by, NOW())
                    ", [
                        'user_id' => $userId,
                        'role_id' => $role['id'],
                        'assigned_by' => $this->session()->getUserId()
                    ]);
                }
            }

            $this->session()->success('User created successfully.');
            $this->redirect('/admin/users');

        } catch (\Exception $e) {
            error_log("User creation error: " . $e->getMessage());
            $this->session()->error('Failed to create user: ' . $e->getMessage());
            $this->redirect('/admin/users/create');
        }
    }

    /**
     * Show single user details
     */
    public function show(int $id): void
    {
        $user = $this->userRepository->findById($id);

        if (!$user) {
            $this->session()->error('User not found.');
            $this->redirect('/admin/users');
            return;
        }

        // Get user's roles
        $db = $this->app->getDatabase();
        $roles = $db->fetchAll("
            SELECT r.id, r.name, r.display_name
            FROM roles r
            INNER JOIN user_roles ur ON ur.role_id = r.id
            WHERE ur.user_id = :user_id
            AND (ur.expires_at IS NULL OR ur.expires_at > NOW())
            ORDER BY r.name
        ", ['user_id' => $id]);

        // Get enrollment count
        $enrollmentResult = $db->fetchOne("
            SELECT COUNT(*) as count
            FROM enrollments
            WHERE user_id = :user_id
            AND status != 'dropped'
        ", ['user_id' => $id]);
        $enrollments_count = $enrollmentResult['count'] ?? 0;

        // Get courses created count
        $coursesResult = $db->fetchOne("
            SELECT COUNT(*) as count
            FROM courses
            WHERE created_by = :user_id
            AND deleted_at IS NULL
        ", ['user_id' => $id]);
        $courses_created_count = $coursesResult['count'] ?? 0;

        // TODO: Get user's enrollments details for display
        $enrollments = [];

        // TODO: Get user's activity stats
        $stats = [];

        $this->view('admin/users/show', [
            'user' => $user,
            'roles' => $roles,
            'enrollments' => $enrollments,
            'enrollments_count' => $enrollments_count,
            'courses_created_count' => $courses_created_count,
            'stats' => $stats,
            'page_title' => 'User Details - ' . $user['first_name'] . ' ' . $user['last_name']
        ]);
    }

    /**
     * Show user edit form
     */
    public function edit(int $id): void
    {
        $user = $this->userRepository->findById($id);

        if (!$user) {
            $this->session()->error('User not found.');
            $this->redirect('/admin/users');
            return;
        }

        // Load all roles from database
        $db = $this->app->getDatabase();
        $allRoles = $db->fetchAll("SELECT id, name, display_name FROM roles ORDER BY name");

        // Convert to key-value array for the form
        $roles = [];
        foreach ($allRoles as $role) {
            $roles[$role['name']] = $role['display_name'];
        }

        // Get user's current roles
        $user_roles = $db->fetchAll("
            SELECT r.id, r.name, r.display_name
            FROM roles r
            INNER JOIN user_roles ur ON ur.role_id = r.id
            WHERE ur.user_id = :user_id
            AND (ur.expires_at IS NULL OR ur.expires_at > NOW())
            ORDER BY r.name
        ", ['user_id' => $id]);

        $organizations = $this->organizationRepository->findAll();

        $this->view('admin/users/edit', [
            'user' => $user,
            'roles' => $roles,
            'user_roles' => $user_roles,
            'organizations' => $organizations,
            'page_title' => 'Edit User - ' . $user['first_name'] . ' ' . $user['last_name']
        ]);
    }

    /**
     * Update user
     */
    public function update(int $id): void
    {
        try {
            // Validate required fields
            $required = ['first_name', 'last_name', 'email'];
            foreach ($required as $field) {
                if (empty($this->input($field))) {
                    $this->session()->error("The {$field} field is required.");
                    $this->redirect('/admin/users/' . $id . '/edit');
                    return;
                }
            }

            // Validate email format
            $email = $this->input('email');
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $this->session()->error('Please provide a valid email address.');
                $this->redirect('/admin/users/' . $id . '/edit');
                return;
            }

            // Prepare update data
            $updateData = [
                'first_name' => $this->input('first_name'),
                'last_name' => $this->input('last_name'),
                'email' => $email,
                'phone' => $this->input('phone'),
                'organization_id' => $this->input('organization_id') ?: null,
                'status' => $this->input('status') ?? 'active'
            ];

            // Handle password update if provided
            $password = $this->input('password');
            if (!empty($password)) {
                if (strlen($password) < 8) {
                    $this->session()->error('Password must be at least 8 characters long.');
                    $this->redirect('/admin/users/' . $id . '/edit');
                    return;
                }

                if ($password !== $this->input('confirm_password')) {
                    $this->session()->error('Passwords do not match.');
                    $this->redirect('/admin/users/' . $id . '/edit');
                    return;
                }

                $updateData['password'] = $password;
            }

            // Update user
            $success = $this->userRepository->update($id, $updateData);

            if (!$success) {
                $this->session()->error('Failed to update user. Please try again.');
                $this->redirect('/admin/users/' . $id . '/edit');
                return;
            }

            // Update user role
            $selectedRole = $this->input('role');
            if ($selectedRole) {
                $db = $this->app->getDatabase();

                // Get the role ID
                $role = $db->fetchOne("SELECT id FROM roles WHERE name = :name", ['name' => $selectedRole]);

                if ($role) {
                    // Delete existing roles for this user
                    $db->query("DELETE FROM user_roles WHERE user_id = :user_id", ['user_id' => $id]);

                    // Insert new role
                    $db->query("
                        INSERT INTO user_roles (user_id, role_id, assigned_by, assigned_at)
                        VALUES (:user_id, :role_id, :assigned_by, NOW())
                    ", [
                        'user_id' => $id,
                        'role_id' => $role['id'],
                        'assigned_by' => $this->session()->getUserId()
                    ]);
                }
            }

            $this->session()->success('User updated successfully.');
            $this->redirect('/admin/users/' . $id);

        } catch (\Exception $e) {
            error_log("User update error: " . $e->getMessage());
            $this->session()->error('Failed to update user: ' . $e->getMessage());
            $this->redirect('/admin/users/' . $id . '/edit');
        }
    }

    /**
     * Delete user (soft delete)
     */
    public function delete(int $id): void
    {
        try {
            // Prevent deleting yourself
            if ($id === $this->session()->getUserId()) {
                $this->session()->error('You cannot delete your own account.');
                $this->redirect('/admin/users/' . $id);
                return;
            }

            $success = $this->userRepository->delete($id);

            if (!$success) {
                $this->session()->error('Failed to delete user.');
            } else {
                $this->session()->success('User deleted successfully.');
            }

            $this->redirect('/admin/users');

        } catch (\Exception $e) {
            error_log("User deletion error: " . $e->getMessage());
            $this->session()->error('Failed to delete user: ' . $e->getMessage());
            $this->redirect('/admin/users/' . $id);
        }
    }

    /**
     * Restore soft-deleted user
     */
    public function restore(int $id): void
    {
        try {
            // TODO: Implement restore functionality in UserRepository
            // For now, update deleted_at to null
            $success = $this->userRepository->update($id, ['deleted_at' => null]);

            if (!$success) {
                $this->session()->error('Failed to restore user.');
            } else {
                $this->session()->success('User restored successfully.');
            }

            $this->redirect('/admin/users/' . $id);

        } catch (\Exception $e) {
            error_log("User restoration error: " . $e->getMessage());
            $this->session()->error('Failed to restore user: ' . $e->getMessage());
            $this->redirect('/admin/users');
        }
    }

    /**
     * Show bulk import form
     */
    public function bulkImportForm(): void
    {
        $organizations = $this->organizationRepository->findAll();

        $this->view('admin/users/bulk-import', [
            'organizations' => $organizations,
            'page_title' => 'Bulk Import Users'
        ]);
    }

    /**
     * Process bulk import
     */
    public function bulkImport(): void
    {
        try {
            // Handle CSV file upload
            if (!isset($_FILES['csv_file']) || $_FILES['csv_file']['error'] !== UPLOAD_ERR_OK) {
                $this->session()->error('Please upload a valid CSV file.');
                $this->redirect('/admin/users/bulk-import');
                return;
            }

            // TODO: Implement bulk import functionality
            // For now, just show a message
            $this->session()->error('Bulk import functionality is not yet implemented.');
            $this->redirect('/admin/users/bulk-import');

        } catch (\Exception $e) {
            error_log("Bulk import error: " . $e->getMessage());
            $this->session()->error('Failed to import users: ' . $e->getMessage());
            $this->redirect('/admin/users/bulk-import');
        }
    }

    /**
     * Export users to CSV
     */
    public function export(): void
    {
        try {
            // TODO: Implement export functionality
            // For now, just redirect with a message
            $this->session()->error('Export functionality is not yet implemented.');
            $this->redirect('/admin/users');

        } catch (\Exception $e) {
            error_log("Export error: " . $e->getMessage());
            $this->session()->error('Failed to export users: ' . $e->getMessage());
            $this->redirect('/admin/users');
        }
    }

    /**
     * Toggle user status (active/inactive)
     */
    public function toggleStatus(int $id): void
    {
        try {
            $user = $this->userRepository->findById($id);

            if (!$user) {
                $this->session()->error('User not found.');
                $this->redirect('/admin/users');
                return;
            }

            // Toggle status
            $newStatus = $user['status'] === 'active' ? 'inactive' : 'active';
            $success = $this->userRepository->update($id, ['status' => $newStatus]);

            if (!$success) {
                $this->session()->error('Failed to toggle user status.');
            } else {
                $this->session()->success("User status changed to {$newStatus}.");
            }

            $this->redirect('/admin/users/' . $id);

        } catch (\Exception $e) {
            error_log("Status toggle error: " . $e->getMessage());
            $this->session()->error('Failed to toggle user status: ' . $e->getMessage());
            $this->redirect('/admin/users/' . $id);
        }
    }
}
