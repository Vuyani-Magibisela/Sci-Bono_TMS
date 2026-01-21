<?php

namespace App\Controllers;

use App\Controllers\Controller;
use App\Services\OrganizationService;
use App\Services\UserService;

/**
 * Organization Management Controller
 * Admin interface for managing organizations
 */
class OrganizationManagementController extends Controller
{
    private OrganizationService $organizationService;
    private UserService $userService;

    public function __construct()
    {
        parent::__construct();
        $this->organizationService = new OrganizationService();
        $this->userService = new UserService();
    }

    /**
     * List all organizations
     */
    public function index(): void
    {
        $search = $this->input('search') ?? '';
        $type = $this->input('type') ?? '';
        $status = $this->input('status') ?? '';
        $page = (int)($this->input('page') ?? 1);
        $perPage = 20;

        $filters = [];
        if ($search) $filters['search'] = $search;
        if ($type) $filters['type'] = $type;
        if ($status) $filters['status'] = $status;

        $result = $this->organizationService->getAllOrganizations($filters, $page, $perPage);

        $this->view('admin/organizations/index', [
            'organizations' => $result['data'] ?? [],
            'pagination' => $result['pagination'] ?? [],
            'filters' => $filters,
            'page_title' => 'Organization Management'
        ]);
    }

    /**
     * Show organization creation form
     */
    public function create(): void
    {
        $this->view('admin/organizations/create', [
            'page_title' => 'Create Organization'
        ]);
    }

    /**
     * Store new organization
     */
    public function store(): void
    {
        try {
            $required = ['name', 'type'];
            foreach ($required as $field) {
                if (empty($this->input($field))) {
                    $this->session()->error("The {$field} field is required.");
                    $this->redirect('/admin/organizations/create');
                    return;
                }
            }

            $organizationData = [
                'name' => $this->input('name'),
                'type' => $this->input('type'),
                'description' => $this->input('description'),
                'contact_person' => $this->input('contact_person'),
                'contact_email' => $this->input('contact_email'),
                'contact_phone' => $this->input('contact_phone'),
                'address' => $this->input('address'),
                'city' => $this->input('city'),
                'province' => $this->input('province'),
                'postal_code' => $this->input('postal_code'),
                'country' => $this->input('country') ?? 'South Africa',
                'website' => $this->input('website'),
                'status' => $this->input('status') ?? 'active'
            ];

            $result = $this->organizationService->createOrganization($organizationData);

            if (!$result['success']) {
                $this->session()->error($result['message']);
                $this->redirect('/admin/organizations/create');
                return;
            }

            $this->session()->success('Organization created successfully.');
            $this->redirect('/admin/organizations/' . $result['data']['organization_id']);

        } catch (\Exception $e) {
            error_log("Organization creation error: " . $e->getMessage());
            $this->session()->error('Failed to create organization: ' . $e->getMessage());
            $this->redirect('/admin/organizations/create');
        }
    }

    /**
     * Show single organization details
     */
    public function show(int $id): void
    {
        $result = $this->organizationService->getOrganizationById($id);

        if (!$result['success']) {
            $this->session()->error('Organization not found.');
            $this->redirect('/admin/organizations');
            return;
        }

        $organization = $result['data'];

        // Get organization members
        $members = $this->organizationService->getOrganizationMembers($id)['data'] ?? [];

        // Get organization stats
        $stats = $this->organizationService->getOrganizationStats($id)['data'] ?? [];

        $this->view('admin/organizations/show', [
            'organization' => $organization,
            'members' => $members,
            'stats' => $stats,
            'page_title' => 'Organization Details - ' . $organization['name']
        ]);
    }

    /**
     * Show organization edit form
     */
    public function edit(int $id): void
    {
        $result = $this->organizationService->getOrganizationById($id);

        if (!$result['success']) {
            $this->session()->error('Organization not found.');
            $this->redirect('/admin/organizations');
            return;
        }

        $this->view('admin/organizations/edit', [
            'organization' => $result['data'],
            'page_title' => 'Edit Organization - ' . $result['data']['name']
        ]);
    }

    /**
     * Update organization
     */
    public function update(int $id): void
    {
        try {
            $required = ['name', 'type'];
            foreach ($required as $field) {
                if (empty($this->input($field))) {
                    $this->session()->error("The {$field} field is required.");
                    $this->redirect('/admin/organizations/' . $id . '/edit');
                    return;
                }
            }

            $updateData = [
                'name' => $this->input('name'),
                'type' => $this->input('type'),
                'description' => $this->input('description'),
                'contact_person' => $this->input('contact_person'),
                'contact_email' => $this->input('contact_email'),
                'contact_phone' => $this->input('contact_phone'),
                'address' => $this->input('address'),
                'city' => $this->input('city'),
                'province' => $this->input('province'),
                'postal_code' => $this->input('postal_code'),
                'country' => $this->input('country'),
                'website' => $this->input('website'),
                'status' => $this->input('status')
            ];

            $result = $this->organizationService->updateOrganization($id, $updateData);

            if (!$result['success']) {
                $this->session()->error($result['message']);
                $this->redirect('/admin/organizations/' . $id . '/edit');
                return;
            }

            $this->session()->success('Organization updated successfully.');
            $this->redirect('/admin/organizations/' . $id);

        } catch (\Exception $e) {
            error_log("Organization update error: " . $e->getMessage());
            $this->session()->error('Failed to update organization: ' . $e->getMessage());
            $this->redirect('/admin/organizations/' . $id . '/edit');
        }
    }

    /**
     * Delete organization
     */
    public function delete(int $id): void
    {
        try {
            $result = $this->organizationService->deleteOrganization($id);

            if (!$result['success']) {
                $this->session()->error($result['message']);
            } else {
                $this->session()->success('Organization deleted successfully.');
            }

            $this->redirect('/admin/organizations');

        } catch (\Exception $e) {
            error_log("Organization deletion error: " . $e->getMessage());
            $this->session()->error('Failed to delete organization: ' . $e->getMessage());
            $this->redirect('/admin/organizations/' . $id);
        }
    }
}
