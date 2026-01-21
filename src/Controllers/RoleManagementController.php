<?php

namespace App\Controllers;

use App\Controllers\Controller;
use App\Services\RoleService;
use App\Services\PermissionService;

/**
 * Role Management Controller
 * Admin interface for managing roles and permissions
 */
class RoleManagementController extends Controller
{
    private RoleService $roleService;
    private PermissionService $permissionService;

    public function __construct()
    {
        parent::__construct();
        $this->roleService = new RoleService();
        $this->permissionService = new PermissionService();
    }

    /**
     * List all roles
     */
    public function index(): void
    {
        $result = $this->roleService->getAllRoles();

        $this->view('admin/roles/index', [
            'roles' => $result['data'] ?? [],
            'page_title' => 'Role Management'
        ]);
    }

    /**
     * Show role creation form
     */
    public function create(): void
    {
        $permissions = $this->permissionService->getAllPermissions()['data'] ?? [];

        $this->view('admin/roles/create', [
            'permissions' => $permissions,
            'page_title' => 'Create Role'
        ]);
    }

    /**
     * Store new role
     */
    public function store(): void
    {
        try {
            $required = ['name'];
            foreach ($required as $field) {
                if (empty($this->input($field))) {
                    $this->session()->error("The {$field} field is required.");
                    $this->redirect('/admin/roles/create');
                    return;
                }
            }

            $roleData = [
                'name' => $this->input('name'),
                'description' => $this->input('description')
            ];

            $result = $this->roleService->createRole($roleData);

            if (!$result['success']) {
                $this->session()->error($result['message']);
                $this->redirect('/admin/roles/create');
                return;
            }

            $roleId = $result['data']['role_id'];

            // Assign permissions if provided
            $permissionIds = $this->input('permissions') ?? [];
            if (!empty($permissionIds) && is_array($permissionIds)) {
                foreach ($permissionIds as $permissionId) {
                    $this->permissionService->assignPermissionToRole($roleId, (int)$permissionId);
                }
            }

            $this->session()->success('Role created successfully.');
            $this->redirect('/admin/roles/' . $roleId);

        } catch (\Exception $e) {
            error_log("Role creation error: " . $e->getMessage());
            $this->session()->error('Failed to create role: ' . $e->getMessage());
            $this->redirect('/admin/roles/create');
        }
    }

    /**
     * Show single role details
     */
    public function show(int $id): void
    {
        $result = $this->roleService->getRoleById($id);

        if (!$result['success']) {
            $this->session()->error('Role not found.');
            $this->redirect('/admin/roles');
            return;
        }

        $role = $result['data'];
        $permissions = $this->permissionService->getRolePermissions($id)['data'] ?? [];
        $users = $this->roleService->getRoleUsers($id)['data'] ?? [];

        $this->view('admin/roles/show', [
            'role' => $role,
            'permissions' => $permissions,
            'users' => $users,
            'page_title' => 'Role Details - ' . $role['name']
        ]);
    }

    /**
     * Show role edit form
     */
    public function edit(int $id): void
    {
        $result = $this->roleService->getRoleById($id);

        if (!$result['success']) {
            $this->session()->error('Role not found.');
            $this->redirect('/admin/roles');
            return;
        }

        $role = $result['data'];
        $allPermissions = $this->permissionService->getAllPermissions()['data'] ?? [];
        $rolePermissions = $this->permissionService->getRolePermissions($id)['data'] ?? [];
        $rolePermissionIds = array_column($rolePermissions, 'id');

        $this->view('admin/roles/edit', [
            'role' => $role,
            'all_permissions' => $allPermissions,
            'role_permission_ids' => $rolePermissionIds,
            'page_title' => 'Edit Role - ' . $role['name']
        ]);
    }

    /**
     * Update role
     */
    public function update(int $id): void
    {
        try {
            $required = ['name'];
            foreach ($required as $field) {
                if (empty($this->input($field))) {
                    $this->session()->error("The {$field} field is required.");
                    $this->redirect('/admin/roles/' . $id . '/edit');
                    return;
                }
            }

            $updateData = [
                'name' => $this->input('name'),
                'description' => $this->input('description')
            ];

            $result = $this->roleService->updateRole($id, $updateData);

            if (!$result['success']) {
                $this->session()->error($result['message']);
                $this->redirect('/admin/roles/' . $id . '/edit');
                return;
            }

            // Update permissions
            $permissionIds = $this->input('permissions') ?? [];

            // Remove all existing permissions
            $existingPermissions = $this->permissionService->getRolePermissions($id)['data'] ?? [];
            foreach ($existingPermissions as $permission) {
                $this->permissionService->removePermissionFromRole($id, $permission['id']);
            }

            // Assign new permissions
            if (!empty($permissionIds) && is_array($permissionIds)) {
                foreach ($permissionIds as $permissionId) {
                    $this->permissionService->assignPermissionToRole($id, (int)$permissionId);
                }
            }

            $this->session()->success('Role updated successfully.');
            $this->redirect('/admin/roles/' . $id);

        } catch (\Exception $e) {
            error_log("Role update error: " . $e->getMessage());
            $this->session()->error('Failed to update role: ' . $e->getMessage());
            $this->redirect('/admin/roles/' . $id . '/edit');
        }
    }

    /**
     * Delete role
     */
    public function delete(int $id): void
    {
        try {
            // Prevent deletion of system roles
            $systemRoles = ['Super Admin', 'Admin', 'Trainer', 'Learner'];
            $roleResult = $this->roleService->getRoleById($id);

            if ($roleResult['success'] && in_array($roleResult['data']['name'], $systemRoles)) {
                $this->session()->error('Cannot delete system roles.');
                $this->redirect('/admin/roles/' . $id);
                return;
            }

            $result = $this->roleService->deleteRole($id);

            if (!$result['success']) {
                $this->session()->error($result['message']);
            } else {
                $this->session()->success('Role deleted successfully.');
            }

            $this->redirect('/admin/roles');

        } catch (\Exception $e) {
            error_log("Role deletion error: " . $e->getMessage());
            $this->session()->error('Failed to delete role: ' . $e->getMessage());
            $this->redirect('/admin/roles/' . $id);
        }
    }
}
