<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Repositories\UserRepository;
use App\Repositories\OrganizationRepository;

/**
 * User Management Controller
 *
 * Handles admin user management operations
 */
class UserManagementController extends Controller
{
    private UserRepository $userRepository;
    private OrganizationRepository $organizationRepository;

    public function __construct()
    {
        parent::__construct();

        // Require admin role
        if (!$this->auth->hasRole(['super_admin', 'admin'])) {
            redirect('/dashboard');
            exit;
        }

        $db = $this->app()->getDatabase();
        $this->userRepository = new UserRepository($db);
        $this->organizationRepository = new OrganizationRepository($db);
    }

    /**
     * Display user listing
     */
    public function index(): void
    {
        // Get filter parameters
        $search = $_GET['search'] ?? '';
        $role = $_GET['role'] ?? '';
        $organization = $_GET['organization'] ?? '';
        $status = $_GET['status'] ?? '';
        $page = (int)($_GET['page'] ?? 1);
        $perPage = 20;

        // Build query conditions
        $conditions = [];
        if ($search) {
            $conditions['search'] = $search;
        }
        if ($role) {
            $conditions['role'] = $role;
        }
        if ($organization) {
            $conditions['organization_id'] = $organization;
        }
        if ($status === 'active') {
            $conditions['active_only'] = true;
        } elseif ($status === 'inactive') {
            $conditions['inactive_only'] = true;
        }

        // Get users
        $users = $this->userRepository->findAll($conditions);

        // Get roles for each user
        foreach ($users as &$user) {
            $user['roles'] = $this->userRepository->getUserRoles($user['id']);
        }
        unset($user); // Break reference

        // Pagination
        $total = count($users);
        $totalPages = ceil($total / $perPage);
        $offset = ($page - 1) * $perPage;
        $users = array_slice($users, $offset, $perPage);

        // Get organizations for filter
        $organizations = $this->organizationRepository->findAll();

        // Get available roles
        $roles = [
            'super_admin' => 'Super Admin',
            'admin' => 'Admin',
            'organization_manager' => 'Organization Manager',
            'trainer' => 'Trainer',
            'learner' => 'Learner'
        ];

        $data = [
            'page_title' => 'User Management',
            'users' => $users,
            'organizations' => $organizations,
            'roles' => $roles,
            'filters' => [
                'search' => $search,
                'role' => $role,
                'organization' => $organization,
                'status' => $status,
            ],
            'pagination' => [
                'current_page' => $page,
                'total_pages' => $totalPages,
                'total_users' => $total,
                'per_page' => $perPage,
            ],
        ];

        $this->view('admin/users/index', $data);
    }

    /**
     * Show create user form
     */
    public function create(): void
    {
        $organizations = $this->organizationRepository->findAll();

        $roles = [
            'super_admin' => 'Super Admin',
            'admin' => 'Admin',
            'organization_manager' => 'Organization Manager',
            'trainer' => 'Trainer',
            'learner' => 'Learner'
        ];

        $data = [
            'page_title' => 'Create User',
            'organizations' => $organizations,
            'roles' => $roles,
        ];

        $this->view('admin/users/create', $data);
    }

    /**
     * Store new user
     */
    public function store(): void
    {
        // Validate input
        $errors = [];

        $firstName = trim($_POST['first_name'] ?? '');
        $lastName = trim($_POST['last_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        $role = $_POST['role'] ?? 'learner';
        $organizationId = !empty($_POST['organization_id']) ? (int)$_POST['organization_id'] : null;

        if (empty($firstName)) {
            $errors['first_name'] = 'First name is required';
        }
        if (empty($lastName)) {
            $errors['last_name'] = 'Last name is required';
        }
        if (empty($email)) {
            $errors['email'] = 'Email is required';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Invalid email format';
        } elseif ($this->userRepository->findByEmail($email)) {
            $errors['email'] = 'Email already exists';
        }
        if (empty($password)) {
            $errors['password'] = 'Password is required';
        } elseif (strlen($password) < 8) {
            $errors['password'] = 'Password must be at least 8 characters';
        }
        if ($password !== $confirmPassword) {
            $errors['confirm_password'] = 'Passwords do not match';
        }

        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old'] = $_POST;
            redirect('/admin/users/create');
            return;
        }

        // Create user
        $userData = [
            'first_name' => $firstName,
            'last_name' => $lastName,
            'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'organization_id' => $organizationId,
            'email_verified' => true,
            'email_verified_at' => date('Y-m-d H:i:s'),
        ];

        $userId = $this->userRepository->create($userData);

        // Assign role
        if ($userId) {
            $this->userRepository->assignRole($userId, $role);

            $_SESSION['success'] = 'User created successfully';
            redirect('/admin/users');
        } else {
            $_SESSION['error'] = 'Failed to create user';
            redirect('/admin/users/create');
        }
    }

    /**
     * Show user details
     */
    public function show(int $id): void
    {
        $user = $this->userRepository->findById($id);

        if (!$user) {
            $_SESSION['error'] = 'User not found';
            redirect('/admin/users');
            return;
        }

        // Get user roles
        $userRoles = $this->userRepository->getUserRoles($id);

        // Get user's enrollments count
        $enrollmentsCount = $this->userRepository->getEnrollmentsCount($id);

        // Get user's courses created count (if trainer)
        $coursesCreatedCount = $this->userRepository->getCoursesCreatedCount($id);

        $data = [
            'page_title' => $user['first_name'] . ' ' . $user['last_name'],
            'user' => $user,
            'roles' => $userRoles,
            'enrollments_count' => $enrollmentsCount,
            'courses_created_count' => $coursesCreatedCount,
        ];

        $this->view('admin/users/show', $data);
    }

    /**
     * Show edit user form
     */
    public function edit(int $id): void
    {
        $user = $this->userRepository->findById($id);

        if (!$user) {
            $_SESSION['error'] = 'User not found';
            redirect('/admin/users');
            return;
        }

        $organizations = $this->organizationRepository->findAll();

        $roles = [
            'super_admin' => 'Super Admin',
            'admin' => 'Admin',
            'organization_manager' => 'Organization Manager',
            'trainer' => 'Trainer',
            'learner' => 'Learner'
        ];

        // Get user's current roles
        $userRoles = $this->userRepository->getUserRoles($id);

        $data = [
            'page_title' => 'Edit User',
            'user' => $user,
            'organizations' => $organizations,
            'roles' => $roles,
            'user_roles' => $userRoles,
        ];

        $this->view('admin/users/edit', $data);
    }

    /**
     * Update user
     */
    public function update(int $id): void
    {
        $user = $this->userRepository->findById($id);

        if (!$user) {
            $_SESSION['error'] = 'User not found';
            redirect('/admin/users');
            return;
        }

        // Validate input
        $errors = [];

        $firstName = trim($_POST['first_name'] ?? '');
        $lastName = trim($_POST['last_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        $role = $_POST['role'] ?? 'learner';
        $organizationId = !empty($_POST['organization_id']) ? (int)$_POST['organization_id'] : null;

        if (empty($firstName)) {
            $errors['first_name'] = 'First name is required';
        }
        if (empty($lastName)) {
            $errors['last_name'] = 'Last name is required';
        }
        if (empty($email)) {
            $errors['email'] = 'Email is required';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Invalid email format';
        } else {
            // Check if email exists for another user
            $existingUser = $this->userRepository->findByEmail($email);
            if ($existingUser && $existingUser['id'] != $id) {
                $errors['email'] = 'Email already exists';
            }
        }

        // Password is optional for updates
        if (!empty($password)) {
            if (strlen($password) < 8) {
                $errors['password'] = 'Password must be at least 8 characters';
            }
            if ($password !== $confirmPassword) {
                $errors['confirm_password'] = 'Passwords do not match';
            }
        }

        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old'] = $_POST;
            redirect("/admin/users/{$id}/edit");
            return;
        }

        // Update user
        $userData = [
            'first_name' => $firstName,
            'last_name' => $lastName,
            'email' => $email,
            'organization_id' => $organizationId,
        ];

        // Only update password if provided
        if (!empty($password)) {
            $userData['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $updated = $this->userRepository->update($id, $userData);

        if ($updated) {
            // Update role
            $this->userRepository->removeAllRoles($id);
            $this->userRepository->assignRole($id, $role);

            $_SESSION['success'] = 'User updated successfully';
            redirect("/admin/users/{$id}");
        } else {
            $_SESSION['error'] = 'Failed to update user';
            redirect("/admin/users/{$id}/edit");
        }
    }

    /**
     * Delete user (soft delete)
     */
    public function destroy(int $id): void
    {
        // Cannot delete yourself
        if ($id == $this->auth->id()) {
            $_SESSION['error'] = 'You cannot delete yourself';
            redirect('/admin/users');
            return;
        }

        $deleted = $this->userRepository->delete($id);

        if ($deleted) {
            $_SESSION['success'] = 'User deleted successfully';
        } else {
            $_SESSION['error'] = 'Failed to delete user';
        }

        redirect('/admin/users');
    }

    /**
     * Activate user
     */
    public function activate(int $id): void
    {
        $updated = $this->userRepository->update($id, ['deleted_at' => null]);

        if ($updated) {
            $_SESSION['success'] = 'User activated successfully';
        } else {
            $_SESSION['error'] = 'Failed to activate user';
        }

        redirect('/admin/users');
    }

    /**
     * Deactivate user
     */
    public function deactivate(int $id): void
    {
        // Cannot deactivate yourself
        if ($id == $this->auth->id()) {
            $_SESSION['error'] = 'You cannot deactivate yourself';
            redirect('/admin/users');
            return;
        }

        $deleted = $this->userRepository->delete($id);

        if ($deleted) {
            $_SESSION['success'] = 'User deactivated successfully';
        } else {
            $_SESSION['error'] = 'Failed to deactivate user';
        }

        redirect('/admin/users');
    }

    /**
     * Show bulk import form
     */
    public function bulkImportForm(): void
    {
        $organizations = $this->organizationRepository->findAll();

        $data = [
            'page_title' => 'Bulk Import Users',
            'organizations' => $organizations,
        ];

        $this->view('admin/users/bulk-import', $data);
    }

    /**
     * Process bulk import
     */
    public function bulkImport(): void
    {
        // Check if file was uploaded
        if (!isset($_FILES['csv_file']) || $_FILES['csv_file']['error'] !== UPLOAD_ERR_OK) {
            $_SESSION['error'] = 'Please upload a CSV file';
            redirect('/admin/users/bulk-import');
            return;
        }

        $file = $_FILES['csv_file'];
        $defaultRole = $_POST['default_role'] ?? 'learner';
        $defaultOrgId = !empty($_POST['default_organization_id']) ? (int)$_POST['default_organization_id'] : null;

        // Read CSV file
        $handle = fopen($file['tmp_name'], 'r');
        if (!$handle) {
            $_SESSION['error'] = 'Failed to read CSV file';
            redirect('/admin/users/bulk-import');
            return;
        }

        $imported = 0;
        $errors = [];
        $lineNumber = 0;

        // Skip header row
        fgetcsv($handle);

        while (($row = fgetcsv($handle)) !== false) {
            $lineNumber++;

            if (count($row) < 3) {
                $errors[] = "Line {$lineNumber}: Insufficient columns";
                continue;
            }

            [$firstName, $lastName, $email, $role, $orgId] = array_pad($row, 5, '');

            // Use defaults if not provided
            $role = !empty($role) ? trim($role) : $defaultRole;
            $orgId = !empty($orgId) ? (int)$orgId : $defaultOrgId;

            // Validate
            if (empty($firstName) || empty($lastName) || empty($email)) {
                $errors[] = "Line {$lineNumber}: Missing required fields";
                continue;
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = "Line {$lineNumber}: Invalid email: {$email}";
                continue;
            }

            // Check if user exists
            if ($this->userRepository->findByEmail($email)) {
                $errors[] = "Line {$lineNumber}: Email already exists: {$email}";
                continue;
            }

            // Create user
            $userData = [
                'first_name' => trim($firstName),
                'last_name' => trim($lastName),
                'email' => trim($email),
                'password' => password_hash('ChangeMe123!', PASSWORD_DEFAULT), // Default password
                'organization_id' => $orgId,
                'email_verified' => false,
            ];

            $userId = $this->userRepository->create($userData);

            if ($userId) {
                $this->userRepository->assignRole($userId, $role);
                $imported++;
            } else {
                $errors[] = "Line {$lineNumber}: Failed to create user: {$email}";
            }
        }

        fclose($handle);

        $_SESSION['success'] = "Successfully imported {$imported} users";
        if (!empty($errors)) {
            $_SESSION['warning'] = "Errors: " . implode(', ', array_slice($errors, 0, 5));
        }

        redirect('/admin/users');
    }

    /**
     * Export users to CSV
     */
    public function export(): void
    {
        $users = $this->userRepository->findAll();

        // Set headers for CSV download
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="users_' . date('Y-m-d') . '.csv"');

        $output = fopen('php://output', 'w');

        // Write header row
        fputcsv($output, ['ID', 'First Name', 'Last Name', 'Email', 'Organization', 'Roles', 'Status', 'Created At']);

        // Write data rows
        foreach ($users as $user) {
            $roles = $this->userRepository->getUserRoles($user['id']);
            $roleNames = array_column($roles, 'name');

            fputcsv($output, [
                $user['id'],
                $user['first_name'],
                $user['last_name'],
                $user['email'],
                $user['organization_name'] ?? 'N/A',
                implode(', ', $roleNames),
                $user['deleted_at'] ? 'Inactive' : 'Active',
                $user['created_at'],
            ]);
        }

        fclose($output);
        exit;
    }

    /**
     * Bulk action on multiple users
     */
    public function bulkAction(): void
    {
        $action = $_POST['action'] ?? '';
        $userIds = $_POST['user_ids'] ?? [];

        if (empty($userIds) || !is_array($userIds)) {
            $_SESSION['error'] = 'No users selected';
            redirect('/admin/users');
            return;
        }

        $count = 0;

        foreach ($userIds as $userId) {
            $userId = (int)$userId;

            // Skip current user
            if ($userId == $this->auth->id()) {
                continue;
            }

            switch ($action) {
                case 'activate':
                    if ($this->userRepository->update($userId, ['deleted_at' => null])) {
                        $count++;
                    }
                    break;

                case 'deactivate':
                    if ($this->userRepository->delete($userId)) {
                        $count++;
                    }
                    break;

                case 'delete':
                    if ($this->userRepository->delete($userId)) {
                        $count++;
                    }
                    break;
            }
        }

        $_SESSION['success'] = "Action completed on {$count} users";
        redirect('/admin/users');
    }
}
