<?php

namespace App\Repositories;

use App\Core\Database;

/**
 * Progress Repository
 *
 * Handles database operations for lesson progress tracking
 */
class ProgressRepository
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    /**
     * Find progress by ID
     */
    public function findById(int $id): ?array
    {
        $sql = "SELECT p.*, 
                       l.title as lesson_title, l.type as lesson_type,
                       e.user_id, e.course_id
                FROM progress p
                LEFT JOIN lessons l ON p.lesson_id = l.id
                LEFT JOIN enrollments e ON p.enrollment_id = e.id
                WHERE p.id = ?";
        $result = $this->db->fetchOne($sql, [$id]);
        return $result ?: null;
    }

    /**
     * Find progress by enrollment ID
     */
    public function findByEnrollment(int $enrollmentId): array
    {
        $sql = "SELECT p.*, 
                       l.title as lesson_title, l.type as lesson_type, l.duration,
                       m.title as module_title, m.order_index as module_order
                FROM progress p
                INNER JOIN lessons l ON p.lesson_id = l.id
                INNER JOIN modules m ON l.module_id = m.id
                ORDER BY m.order_index ASC, l.order_index ASC";
        return $this->db->fetchAll($sql, [$enrollmentId]);
    }

    /**
     * Find progress for a specific lesson in an enrollment
     */
    public function findByEnrollmentAndLesson(int $enrollmentId, int $lessonId): ?array
    {
        $sql = "SELECT * FROM progress 
                WHERE enrollment_id = ? AND lesson_id = ?";
        $result = $this->db->fetchOne($sql, [$enrollmentId, $lessonId]);
        return $result ?: null;
    }

    /**
     * Get all progress for a user's course enrollment with lesson details
     */
    public function getEnrollmentProgressWithDetails(int $enrollmentId): array
    {
        $sql = "SELECT p.*, 
                       l.id as lesson_id,
                       l.title as lesson_title, 
                       l.slug as lesson_slug,
                       l.type as lesson_type, 
                       l.duration as lesson_duration,
                       l.order_index as lesson_order,
                       m.id as module_id,
                       m.title as module_title,
                       m.order_index as module_order
                FROM progress p
                INNER JOIN lessons l ON p.lesson_id = l.id
                INNER JOIN modules m ON l.module_id = m.id
                WHERE p.enrollment_id = ?
                ORDER BY m.order_index ASC, l.order_index ASC";
        return $this->db->fetchAll($sql, [$enrollmentId]);
    }

    /**
     * Create new progress record
     */
    public function create(array $data): int
    {
        if (!isset($data['completed'])) {
            $data['completed'] = 0;
        }
        if (!isset($data['time_spent'])) {
            $data['time_spent'] = 0;
        }
        if (!isset($data['created_at'])) {
            $data['created_at'] = date('Y-m-d H:i:s');
        }

        return $this->db->insert('progress', $data);
    }

    /**
     * Update progress record
     */
    public function update(int $id, array $data): bool
    {
        $data['updated_at'] = date('Y-m-d H:i:s');
        return $this->db->update('progress', $data, 'id = ?', [$id]) > 0;
    }

    /**
     * Delete progress record
     */
    public function delete(int $id): bool
    {
        $sql = "DELETE FROM progress WHERE id = ?";
        $this->db->query($sql, [$id]);
        return true;
    }

    /**
     * Mark lesson as complete
     */
    public function markAsComplete(int $enrollmentId, int $lessonId): bool
    {
        // Find or create progress record
        $progress = $this->findByEnrollmentAndLesson($enrollmentId, $lessonId);
        
        if ($progress) {
            // Update existing record
            return $this->update($progress['id'], [
                'completed' => 1,
                'completed_at' => date('Y-m-d H:i:s'),
                'last_accessed_at' => date('Y-m-d H:i:s')
            ]);
        } else {
            // Create new record
            $this->create([
                'enrollment_id' => $enrollmentId,
                'lesson_id' => $lessonId,
                'completed' => 1,
                'completed_at' => date('Y-m-d H:i:s'),
                'last_accessed_at' => date('Y-m-d H:i:s')
            ]);
            return true;
        }
    }

    /**
     * Mark lesson as incomplete
     */
    public function markAsIncomplete(int $enrollmentId, int $lessonId): bool
    {
        $progress = $this->findByEnrollmentAndLesson($enrollmentId, $lessonId);
        
        if ($progress) {
            return $this->update($progress['id'], [
                'completed' => 0,
                'completed_at' => null
            ]);
        }
        
        return false;
    }

    /**
     * Update last accessed timestamp
     */
    public function updateLastAccessed(int $enrollmentId, int $lessonId): bool
    {
        $progress = $this->findByEnrollmentAndLesson($enrollmentId, $lessonId);
        
        if ($progress) {
            return $this->update($progress['id'], [
                'last_accessed_at' => date('Y-m-d H:i:s')
            ]);
        } else {
            // Create new record with last accessed
            $this->create([
                'enrollment_id' => $enrollmentId,
                'lesson_id' => $lessonId,
                'last_accessed_at' => date('Y-m-d H:i:s')
            ]);
            return true;
        }
    }

    /**
     * Update time spent on lesson
     */
    public function updateTimeSpent(int $enrollmentId, int $lessonId, int $seconds): bool
    {
        $progress = $this->findByEnrollmentAndLesson($enrollmentId, $lessonId);
        
        if ($progress) {
            $newTimeSpent = (int)$progress['time_spent'] + $seconds;
            return $this->update($progress['id'], [
                'time_spent' => $newTimeSpent,
                'last_accessed_at' => date('Y-m-d H:i:s')
            ]);
        } else {
            // Create new record
            $this->create([
                'enrollment_id' => $enrollmentId,
                'lesson_id' => $lessonId,
                'time_spent' => $seconds,
                'last_accessed_at' => date('Y-m-d H:i:s')
            ]);
            return true;
        }
    }

    /**
     * Save learner notes for a lesson
     */
    public function saveNotes(int $enrollmentId, int $lessonId, string $notes): bool
    {
        $progress = $this->findByEnrollmentAndLesson($enrollmentId, $lessonId);
        
        if ($progress) {
            return $this->update($progress['id'], [
                'notes' => $notes
            ]);
        } else {
            // Create new record with notes
            $this->create([
                'enrollment_id' => $enrollmentId,
                'lesson_id' => $lessonId,
                'notes' => $notes
            ]);
            return true;
        }
    }

    /**
     * Get count of completed lessons for an enrollment
     */
    public function getCompletedLessonsCount(int $enrollmentId): int
    {
        $sql = "SELECT COUNT(*) as count FROM progress
                WHERE enrollment_id = ? AND completed = 1";
        $result = $this->db->fetchOne($sql, [$enrollmentId]);
        return (int)($result['count'] ?? 0);
    }

    /**
     * Get completion statistics for an enrollment
     */
    public function getEnrollmentStatistics(int $enrollmentId): array
    {
        $sql = "SELECT
                    COUNT(l.id) as total_lessons,
                    SUM(CASE WHEN p.completed = 1 THEN 1 ELSE 0 END) as completed_lessons,
                    SUM(CASE WHEN p.last_accessed_at IS NOT NULL THEN 1 ELSE 0 END) as accessed_lessons,
                    SUM(COALESCE(p.time_spent, 0)) as total_time_spent
                FROM lessons l
                INNER JOIN modules m ON l.module_id = m.id
                INNER JOIN enrollments e ON m.course_id = e.course_id
                LEFT JOIN progress p ON p.lesson_id = l.id AND p.enrollment_id = e.id
                WHERE e.id = ?";

        $result = $this->db->fetchOne($sql, [$enrollmentId]);

        if (!$result) {
            return [
                'total_lessons' => 0,
                'completed_lessons' => 0,
                'accessed_lessons' => 0,
                'total_time_spent' => 0,
                'completion_percentage' => 0
            ];
        }

        $totalLessons = (int)$result['total_lessons'];
        $completedLessons = (int)$result['completed_lessons'];

        $result['completion_percentage'] = $totalLessons > 0
            ? round(($completedLessons / $totalLessons) * 100, 2)
            : 0;

        return $result;
    }

    /**
     * Get next incomplete lesson for an enrollment
     */
    public function getNextLesson(int $enrollmentId): ?array
    {
        $sql = "SELECT l.*, m.title as module_title, m.order_index as module_order
                FROM lessons l
                INNER JOIN modules m ON l.module_id = m.id
                INNER JOIN enrollments e ON m.course_id = e.course_id
                LEFT JOIN progress p ON p.lesson_id = l.id AND p.enrollment_id = e.id
                WHERE e.id = ? AND (p.completed IS NULL OR p.completed = 0)
                ORDER BY m.order_index ASC, l.order_index ASC
                LIMIT 1";
        
        $result = $this->db->fetchOne($sql, [$enrollmentId]);
        return $result ?: null;
    }

    /**
     * Get recently accessed lessons for an enrollment
     */
    public function getRecentLessons(int $enrollmentId, int $limit = 5): array
    {
        $sql = "SELECT p.*, 
                       l.title as lesson_title, l.type as lesson_type,
                       m.title as module_title
                FROM progress p
                INNER JOIN lessons l ON p.lesson_id = l.id
                INNER JOIN modules m ON l.module_id = m.id
                WHERE p.enrollment_id = ? AND p.last_accessed_at IS NOT NULL
                ORDER BY p.last_accessed_at DESC
                LIMIT ?";
        
        return $this->db->fetchAll($sql, [$enrollmentId, $limit]);
    }

    /**
     * Initialize progress records for all lessons in a course
     */
    public function initializeEnrollmentProgress(int $enrollmentId): int
    {
        // Get all lessons for this enrollment's course
        $sql = "SELECT l.id
                FROM lessons l
                INNER JOIN modules m ON l.module_id = m.id
                INNER JOIN enrollments e ON m.course_id = e.course_id
                WHERE e.id = ?
                ORDER BY m.order_index ASC, l.order_index ASC";
        
        $lessons = $this->db->fetchAll($sql, [$enrollmentId]);
        $count = 0;
        
        foreach ($lessons as $lesson) {
            // Check if progress record already exists
            $exists = $this->findByEnrollmentAndLesson($enrollmentId, $lesson['id']);
            if (!$exists) {
                $this->create([
                    'enrollment_id' => $enrollmentId,
                    'lesson_id' => $lesson['id']
                ]);
                $count++;
            }
        }
        
        return $count;
    }
}
