<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Repositories\OrganizationRepository;
use App\Repositories\UserRepository;

/**
 * Organization Management Controller
 *
 * Handles admin organization management operations
 */
class OrganizationManagementController extends Controller
{
    private OrganizationRepository $organizationRepository;
    private UserRepository $userRepository;

    public function __construct()
    {
        parent::__construct();

        // Require admin role
        if (!$this->auth->hasRole(['super_admin', 'admin'])) {
            redirect('/dashboard');
            exit;
        }

        $db = $this->app()->getDatabase();
        $this->organizationRepository = new OrganizationRepository($db);
        $this->userRepository = new UserRepository($db);
    }

    /**
     * Display organization listing
     */
    public function index(): void
    {
        // Get filter parameters
        $search = $_GET['search'] ?? '';
        $type = $_GET['type'] ?? '';
        $status = $_GET['status'] ?? '';
        $page = (int)($_GET['page'] ?? 1);
        $perPage = 20;

        // Build query conditions
        $conditions = [];
        if ($search) {
            $conditions['search'] = $search;
        }
        if ($type) {
            $conditions['type'] = $type;
        }
        if ($status) {
            $conditions['status'] = $status;
        }

        // Get organizations
        $organizations = $this->organizationRepository->findAll($conditions);

        // Get user count for each organization
        foreach ($organizations as &$org) {
            $org['user_count'] = $this->organizationRepository->getUserCount($org['id']);
        }
        unset($org); // Break reference

        // Pagination
        $total = count($organizations);
        $totalPages = ceil($total / $perPage);
        $offset = ($page - 1) * $perPage;
        $organizations = array_slice($organizations, $offset, $perPage);

        // Organization types
        $types = [
            'internal' => 'Internal',
            'school' => 'School',
            'corporate' => 'Corporate',
            'ngo' => 'NGO',
            'government' => 'Government'
        ];

        // Statuses
        $statuses = [
            'active' => 'Active',
            'inactive' => 'Inactive',
            'suspended' => 'Suspended'
        ];

        $data = [
            'page_title' => 'Organization Management',
            'organizations' => $organizations,
            'types' => $types,
            'statuses' => $statuses,
            'filters' => [
                'search' => $search,
                'type' => $type,
                'status' => $status,
            ],
            'pagination' => [
                'current_page' => $page,
                'total_pages' => $totalPages,
                'total_organizations' => $total,
                'per_page' => $perPage,
            ],
        ];

        $this->view('admin/organizations/index', $data);
    }

    /**
     * Show create organization form
     */
    public function create(): void
    {
        $types = [
            'internal' => 'Internal',
            'school' => 'School',
            'corporate' => 'Corporate',
            'ngo' => 'NGO',
            'government' => 'Government'
        ];

        $data = [
            'page_title' => 'Create Organization',
            'types' => $types,
        ];

        $this->view('admin/organizations/create', $data);
    }

    /**
     * Store new organization
     */
    public function store(): void
    {
        // Validate input
        $errors = [];

        $code = trim($_POST['code'] ?? '');
        $name = trim($_POST['name'] ?? '');
        $type = $_POST['type'] ?? '';
        $contactPerson = trim($_POST['contact_person'] ?? '');
        $contactEmail = trim($_POST['contact_email'] ?? '');
        $contactPhone = trim($_POST['contact_phone'] ?? '');
        $website = trim($_POST['website'] ?? '');
        $address = trim($_POST['address'] ?? '');
        $city = trim($_POST['city'] ?? '');
        $province = trim($_POST['province'] ?? '');
        $postalCode = trim($_POST['postal_code'] ?? '');
        $country = trim($_POST['country'] ?? 'South Africa');

        if (empty($code)) {
            $errors['code'] = 'Organization code is required';
        } elseif ($this->organizationRepository->findByCode($code)) {
            $errors['code'] = 'Organization code already exists';
        }
        if (empty($name)) {
            $errors['name'] = 'Organization name is required';
        }
        if (empty($type)) {
            $errors['type'] = 'Organization type is required';
        }
        if (!empty($contactEmail) && !filter_var($contactEmail, FILTER_VALIDATE_EMAIL)) {
            $errors['contact_email'] = 'Invalid email format';
        }
        if (!empty($website) && !filter_var($website, FILTER_VALIDATE_URL)) {
            $errors['website'] = 'Invalid website URL';
        }

        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old'] = $_POST;
            redirect('/admin/organizations/create');
            return;
        }

        // Create organization
        $orgData = [
            'code' => $code,
            'name' => $name,
            'type' => $type,
            'contact_person' => $contactPerson ?: null,
            'contact_email' => $contactEmail ?: null,
            'contact_phone' => $contactPhone ?: null,
            'website' => $website ?: null,
            'address' => $address ?: null,
            'city' => $city ?: null,
            'province' => $province ?: null,
            'postal_code' => $postalCode ?: null,
            'country' => $country,
            'status' => 'active',
        ];

        $orgId = $this->organizationRepository->create($orgData);

        if ($orgId) {
            $_SESSION['success'] = 'Organization created successfully';
            redirect('/admin/organizations');
        } else {
            $_SESSION['error'] = 'Failed to create organization';
            redirect('/admin/organizations/create');
        }
    }

    /**
     * Show organization details
     */
    public function show(int $id): void
    {
        $organization = $this->organizationRepository->findById($id);

        if (!$organization) {
            $_SESSION['error'] = 'Organization not found';
            redirect('/admin/organizations');
            return;
        }

        // Get organization's users
        $users = $this->userRepository->findAll(['organization_id' => $id]);

        // Get user count by role
        $userCounts = [
            'total' => count($users),
            'active' => count(array_filter($users, fn($u) => !$u['deleted_at'])),
            'inactive' => count(array_filter($users, fn($u) => $u['deleted_at'])),
        ];

        $data = [
            'page_title' => $organization['name'],
            'organization' => $organization,
            'users' => $users,
            'user_counts' => $userCounts,
        ];

        $this->view('admin/organizations/show', $data);
    }

    /**
     * Show edit organization form
     */
    public function edit(int $id): void
    {
        $organization = $this->organizationRepository->findById($id);

        if (!$organization) {
            $_SESSION['error'] = 'Organization not found';
            redirect('/admin/organizations');
            return;
        }

        $types = [
            'internal' => 'Internal',
            'school' => 'School',
            'corporate' => 'Corporate',
            'ngo' => 'NGO',
            'government' => 'Government'
        ];

        $statuses = [
            'active' => 'Active',
            'inactive' => 'Inactive',
            'suspended' => 'Suspended'
        ];

        $data = [
            'page_title' => 'Edit Organization',
            'organization' => $organization,
            'types' => $types,
            'statuses' => $statuses,
        ];

        $this->view('admin/organizations/edit', $data);
    }

    /**
     * Update organization
     */
    public function update(int $id): void
    {
        $organization = $this->organizationRepository->findById($id);

        if (!$organization) {
            $_SESSION['error'] = 'Organization not found';
            redirect('/admin/organizations');
            return;
        }

        // Validate input
        $errors = [];

        $code = trim($_POST['code'] ?? '');
        $name = trim($_POST['name'] ?? '');
        $type = $_POST['type'] ?? '';
        $status = $_POST['status'] ?? 'active';
        $contactPerson = trim($_POST['contact_person'] ?? '');
        $contactEmail = trim($_POST['contact_email'] ?? '');
        $contactPhone = trim($_POST['contact_phone'] ?? '');
        $website = trim($_POST['website'] ?? '');
        $address = trim($_POST['address'] ?? '');
        $city = trim($_POST['city'] ?? '');
        $province = trim($_POST['province'] ?? '');
        $postalCode = trim($_POST['postal_code'] ?? '');
        $country = trim($_POST['country'] ?? 'South Africa');

        if (empty($code)) {
            $errors['code'] = 'Organization code is required';
        } else {
            // Check if code exists for another organization
            $existingOrg = $this->organizationRepository->findByCode($code);
            if ($existingOrg && $existingOrg['id'] != $id) {
                $errors['code'] = 'Organization code already exists';
            }
        }
        if (empty($name)) {
            $errors['name'] = 'Organization name is required';
        }
        if (empty($type)) {
            $errors['type'] = 'Organization type is required';
        }
        if (!empty($contactEmail) && !filter_var($contactEmail, FILTER_VALIDATE_EMAIL)) {
            $errors['contact_email'] = 'Invalid email format';
        }
        if (!empty($website) && !filter_var($website, FILTER_VALIDATE_URL)) {
            $errors['website'] = 'Invalid website URL';
        }

        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old'] = $_POST;
            redirect("/admin/organizations/{$id}/edit");
            return;
        }

        // Update organization
        $orgData = [
            'code' => $code,
            'name' => $name,
            'type' => $type,
            'status' => $status,
            'contact_person' => $contactPerson ?: null,
            'contact_email' => $contactEmail ?: null,
            'contact_phone' => $contactPhone ?: null,
            'website' => $website ?: null,
            'address' => $address ?: null,
            'city' => $city ?: null,
            'province' => $province ?: null,
            'postal_code' => $postalCode ?: null,
            'country' => $country,
        ];

        $updated = $this->organizationRepository->update($id, $orgData);

        if ($updated) {
            $_SESSION['success'] = 'Organization updated successfully';
            redirect("/admin/organizations/{$id}");
        } else {
            $_SESSION['error'] = 'Failed to update organization';
            redirect("/admin/organizations/{$id}/edit");
        }
    }

    /**
     * Delete organization (soft delete)
     */
    public function destroy(int $id): void
    {
        $organization = $this->organizationRepository->findById($id);

        if (!$organization) {
            $_SESSION['error'] = 'Organization not found';
            redirect('/admin/organizations');
            return;
        }

        // Check if organization has users
        $userCount = $this->organizationRepository->getUserCount($id);
        if ($userCount > 0) {
            $_SESSION['error'] = "Cannot delete organization with {$userCount} active users";
            redirect('/admin/organizations');
            return;
        }

        $deleted = $this->organizationRepository->delete($id);

        if ($deleted) {
            $_SESSION['success'] = 'Organization deleted successfully';
        } else {
            $_SESSION['error'] = 'Failed to delete organization';
        }

        redirect('/admin/organizations');
    }
}
