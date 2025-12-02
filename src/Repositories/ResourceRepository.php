<?php

namespace App\Repositories;

use App\Core\Database;
use App\Models\Resource;

/**
 * Resource Repository
 *
 * Handles database operations for course resources.
 */
class ResourceRepository
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    /**
     * Find resource by ID
     */
    public function findById(int $id): ?array
    {
        $sql = "SELECT * FROM resources WHERE id = ?";
        $result = $this->db->fetchOne($sql, [$id]);
        return $result ?: null;
    }

    /**
     * Find all resources for a course
     */
    public function findByCourse(int $courseId): array
    {
        $sql = "SELECT * FROM resources
                WHERE course_id = ? AND lesson_id IS NULL
                ORDER BY created_at DESC";
        return $this->db->fetchAll($sql, [$courseId]);
    }

    /**
     * Find all resources for a lesson
     */
    public function findByLesson(int $lessonId): array
    {
        $sql = "SELECT * FROM resources
                WHERE lesson_id = ?
                ORDER BY created_at DESC";
        return $this->db->fetchAll($sql, [$lessonId]);
    }

    /**
     * Find all resources (course-level and lesson-level) for a course
     */
    public function findAllForCourse(int $courseId): array
    {
        $sql = "SELECT r.*, l.title as lesson_title, m.title as module_title
                FROM resources r
                LEFT JOIN lessons l ON r.lesson_id = l.id
                LEFT JOIN modules m ON l.module_id = m.id
                WHERE (r.course_id = ? OR l.id IN (
                    SELECT l2.id FROM lessons l2
                    JOIN modules m2 ON l2.module_id = m2.id
                    WHERE m2.course_id = ?
                ))
                ORDER BY r.created_at DESC";
        return $this->db->fetchAll($sql, [$courseId, $courseId]);
    }

    /**
     * Create new resource
     */
    public function create(array $data): int
    {
        if (!isset($data['created_at'])) {
            $data['created_at'] = date('Y-m-d H:i:s');
        }
        return $this->db->insert('resources', $data);
    }

    /**
     * Update resource
     */
    public function update(int $id, array $data): bool
    {
        $data['updated_at'] = date('Y-m-d H:i:s');
        return $this->db->update('resources', $data, 'id = ?', [$id]) > 0;
    }

    /**
     * Delete resource
     */
    public function delete(int $id): bool
    {
        $sql = "DELETE FROM resources WHERE id = ?";
        $this->db->query($sql, [$id]);
        return true;
    }

    /**
     * Increment download count for a resource
     */
    public function incrementDownloadCount(int $id): void
    {
        $sql = "UPDATE resources SET download_count = download_count + 1 WHERE id = ?";
        $this->db->query($sql, [$id]);
    }

    /**
     * Log a download
     */
    public function logDownload(int $resourceId, int $userId): void
    {
        $data = [
            'resource_id' => $resourceId,
            'user_id' => $userId,
            'downloaded_at' => date('Y-m-d H:i:s')
        ];
        $this->db->insert('resource_downloads', $data);
    }

    /**
     * Get download count for a resource
     */
    public function getDownloadCount(int $resourceId): int
    {
        $sql = "SELECT COUNT(*) FROM resource_downloads WHERE resource_id = ?";
        return (int) $this->db->fetchColumn($sql, [$resourceId]);
    }

    /**
     * Check if user has downloaded a resource
     */
    public function hasUserDownloaded(int $resourceId, int $userId): bool
    {
        $sql = "SELECT COUNT(*) FROM resource_downloads WHERE resource_id = ? AND user_id = ?";
        return $this->db->fetchColumn($sql, [$resourceId, $userId]) > 0;
    }
}
