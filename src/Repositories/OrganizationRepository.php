<?php

namespace App\Repositories;

use App\Core\Database;

/**
 * Organization Repository
 *
 * Handles all database operations for the organizations table
 */
class OrganizationRepository
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    /**
     * Find all organizations with optional filters
     *
     * @param array $filters Optional filters (search, type, status)
     * @return array
     */
    public function findAll(array $filters = []): array
    {
        $sql = "SELECT * FROM organizations WHERE deleted_at IS NULL";
        $params = [];

        // Search filter
        if (!empty($filters['search'])) {
            $sql .= " AND (name LIKE ? OR code LIKE ? OR contact_person LIKE ?)";
            $searchTerm = '%' . $filters['search'] . '%';
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }

        // Type filter
        if (!empty($filters['type'])) {
            $sql .= " AND type = ?";
            $params[] = $filters['type'];
        }

        // Status filter
        if (!empty($filters['status'])) {
            $sql .= " AND status = ?";
            $params[] = $filters['status'];
        }

        $sql .= " ORDER BY name ASC";

        return $this->db->fetchAll($sql, $params);
    }

    /**
     * Find organization by ID
     *
     * @param int $id
     * @return array|null
     */
    public function findById(int $id): ?array
    {
        $sql = "SELECT * FROM organizations WHERE id = ?";
        $result = $this->db->fetchOne($sql, [$id]);
        return $result ?: null;
    }

    /**
     * Find organization by code
     *
     * @param string $code
     * @return array|null
     */
    public function findByCode(string $code): ?array
    {
        $sql = "SELECT * FROM organizations WHERE code = ? AND deleted_at IS NULL";
        $result = $this->db->fetchOne($sql, [$code]);
        return $result ?: null;
    }

    /**
     * Get user count for organization
     *
     * @param int $organizationId
     * @return int
     */
    public function getUserCount(int $organizationId): int
    {
        $sql = "SELECT COUNT(*) as count FROM users WHERE organization_id = ? AND deleted_at IS NULL";
        $result = $this->db->fetchOne($sql, [$organizationId]);
        return (int)($result['count'] ?? 0);
    }

    /**
     * Create new organization
     *
     * @param array $data
     * @return int|false
     */
    public function create(array $data)
    {
        $insertData = [
            'code' => $data['code'],
            'name' => $data['name'],
            'type' => $data['type'],
            'logo' => $data['logo'] ?? null,
            'address' => $data['address'] ?? null,
            'city' => $data['city'] ?? null,
            'province' => $data['province'] ?? null,
            'postal_code' => $data['postal_code'] ?? null,
            'country' => $data['country'] ?? 'South Africa',
            'contact_person' => $data['contact_person'] ?? null,
            'contact_email' => $data['contact_email'] ?? null,
            'contact_phone' => $data['contact_phone'] ?? null,
            'website' => $data['website'] ?? null,
            'status' => $data['status'] ?? 'active',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        return $this->db->insert('organizations', $insertData);
    }

    /**
     * Update organization
     *
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function update(int $id, array $data): bool
    {
        $updateData = [];

        // Only include fields that are provided
        $allowedFields = [
            'code', 'name', 'type', 'logo', 'address', 'city', 'province',
            'postal_code', 'country', 'contact_person', 'contact_email',
            'contact_phone', 'website', 'status'
        ];

        foreach ($allowedFields as $field) {
            if (array_key_exists($field, $data)) {
                $updateData[$field] = $data[$field];
            }
        }

        $updateData['updated_at'] = date('Y-m-d H:i:s');

        return $this->db->update('organizations', $updateData, 'id = ?', [$id]) > 0;
    }

    /**
     * Soft delete organization
     *
     * @param int $id
     * @return bool
     */
    public function delete(int $id): bool
    {
        return $this->db->update('organizations', ['deleted_at' => date('Y-m-d H:i:s')], 'id = ?', [$id]) > 0;
    }

    /**
     * Activate organization (remove soft delete)
     *
     * @param int $id
     * @return bool
     */
    public function activate(int $id): bool
    {
        return $this->db->update('organizations', ['deleted_at' => null, 'status' => 'active'], 'id = ?', [$id]) > 0;
    }

    /**
     * Change organization status
     *
     * @param int $id
     * @param string $status
     * @return bool
     */
    public function changeStatus(int $id, string $status): bool
    {
        if (!in_array($status, ['active', 'inactive', 'suspended'])) {
            return false;
        }

        return $this->db->update('organizations', ['status' => $status], 'id = ?', [$id]) > 0;
    }
}
