<?php

namespace Tests;

use PHPUnit\Framework\TestCase as BaseTestCase;
use App\Core\Database;
use PDO;

/**
 * Base Test Case
 *
 * Provides common functionality for all test classes
 */
abstract class TestCase extends BaseTestCase
{
    protected Database $db;
    protected PDO $pdo;

    /**
     * Set up test environment before each test
     */
    protected function setUp(): void
    {
        parent::setUp();

        // Initialize database connection
        $this->db = Database::getInstance();
        $this->pdo = $this->db->getConnection();

        // Start transaction for test isolation
        $this->pdo->beginTransaction();

        // Clear session
        $_SESSION = [];
    }

    /**
     * Clean up after each test
     */
    protected function tearDown(): void
    {
        // Rollback transaction to keep database clean
        if ($this->pdo->inTransaction()) {
            $this->pdo->rollBack();
        }

        parent::tearDown();
    }

    /**
     * Create a test user in the database
     *
     * @param array $overrides Custom user data
     * @return array User data
     */
    protected function createTestUser(array $overrides = []): array
    {
        $defaults = [
            'email' => 'test.user.' . uniqid() . '@example.com',
            'password' => password_hash('password123', PASSWORD_BCRYPT),
            'first_name' => 'Test',
            'last_name' => 'User',
            'role' => 'learner',
            'status' => 'active',
            'email_verified' => 1,
            'created_at' => date('Y-m-d H:i:s')
        ];

        $userData = array_merge($defaults, $overrides);

        $stmt = $this->pdo->prepare("
            INSERT INTO users (email, password, first_name, last_name, role, status, email_verified, created_at)
            VALUES (:email, :password, :first_name, :last_name, :role, :status, :email_verified, :created_at)
        ");

        $stmt->execute($userData);
        $userData['id'] = (int)$this->pdo->lastInsertId();

        return $userData;
    }

    /**
     * Create a test course
     *
     * @param array $overrides Custom course data
     * @return array Course data
     */
    protected function createTestCourse(array $overrides = []): array
    {
        $defaults = [
            'title' => 'Test Course ' . uniqid(),
            'code' => 'TEST-' . strtoupper(substr(uniqid(), -6)),
            'description' => 'This is a test course',
            'status' => 'published',
            'duration_hours' => 10,
            'created_by' => 1,
            'created_at' => date('Y-m-d H:i:s')
        ];

        $courseData = array_merge($defaults, $overrides);

        $stmt = $this->pdo->prepare("
            INSERT INTO courses (title, code, description, status, duration_hours, created_by, created_at)
            VALUES (:title, :code, :description, :status, :duration_hours, :created_by, :created_at)
        ");

        $stmt->execute($courseData);
        $courseData['id'] = (int)$this->pdo->lastInsertId();

        return $courseData;
    }

    /**
     * Create a test module
     *
     * @param int $courseId
     * @param array $overrides
     * @return array Module data
     */
    protected function createTestModule(int $courseId, array $overrides = []): array
    {
        $defaults = [
            'course_id' => $courseId,
            'title' => 'Test Module ' . uniqid(),
            'description' => 'Test module description',
            'order_index' => 0,
            'created_at' => date('Y-m-d H:i:s')
        ];

        $moduleData = array_merge($defaults, $overrides);

        $stmt = $this->pdo->prepare("
            INSERT INTO modules (course_id, title, description, order_index, created_at)
            VALUES (:course_id, :title, :description, :order_index, :created_at)
        ");

        $stmt->execute($moduleData);
        $moduleData['id'] = (int)$this->pdo->lastInsertId();

        return $moduleData;
    }

    /**
     * Create a test lesson
     *
     * @param int $moduleId
     * @param array $overrides
     * @return array Lesson data
     */
    protected function createTestLesson(int $moduleId, array $overrides = []): array
    {
        $defaults = [
            'module_id' => $moduleId,
            'title' => 'Test Lesson ' . uniqid(),
            'content' => 'Test lesson content',
            'lesson_type' => 'text',
            'order_index' => 0,
            'created_at' => date('Y-m-d H:i:s')
        ];

        $lessonData = array_merge($defaults, $overrides);

        $stmt = $this->pdo->prepare("
            INSERT INTO lessons (module_id, title, content, lesson_type, order_index, created_at)
            VALUES (:module_id, :title, :content, :lesson_type, :order_index, :created_at)
        ");

        $stmt->execute($lessonData);
        $lessonData['id'] = (int)$this->pdo->lastInsertId();

        return $lessonData;
    }

    /**
     * Create a test enrollment
     *
     * @param int $userId
     * @param int $courseId
     * @param array $overrides
     * @return array Enrollment data
     */
    protected function createTestEnrollment(int $userId, int $courseId, array $overrides = []): array
    {
        $defaults = [
            'user_id' => $userId,
            'course_id' => $courseId,
            'status' => 'active',
            'enrolled_at' => date('Y-m-d H:i:s')
        ];

        $enrollmentData = array_merge($defaults, $overrides);

        $stmt = $this->pdo->prepare("
            INSERT INTO enrollments (user_id, course_id, status, enrolled_at)
            VALUES (:user_id, :course_id, :status, :enrolled_at)
        ");

        $stmt->execute($enrollmentData);
        $enrollmentData['id'] = (int)$this->pdo->lastInsertId();

        return $enrollmentData;
    }

    /**
     * Create a test assessment
     *
     * @param int $courseId
     * @param array $overrides
     * @return array Assessment data
     */
    protected function createTestAssessment(int $courseId, array $overrides = []): array
    {
        $defaults = [
            'course_id' => $courseId,
            'title' => 'Test Assessment ' . uniqid(),
            'description' => 'Test assessment description',
            'type' => 'quiz',
            'max_attempts' => 3,
            'time_limit' => 60,
            'passing_score' => 70,
            'status' => 'published',
            'created_by' => 1,
            'created_at' => date('Y-m-d H:i:s')
        ];

        $assessmentData = array_merge($defaults, $overrides);

        $stmt = $this->pdo->prepare("
            INSERT INTO assessments (course_id, title, description, type, max_attempts, time_limit, passing_score, status, created_by, created_at)
            VALUES (:course_id, :title, :description, :type, :max_attempts, :time_limit, :passing_score, :status, :created_by, :created_at)
        ");

        $stmt->execute($assessmentData);
        $assessmentData['id'] = (int)$this->pdo->lastInsertId();

        return $assessmentData;
    }

    /**
     * Assert that a database table has a specific number of rows
     *
     * @param string $table Table name
     * @param int $expected Expected count
     * @param string $message Custom message
     */
    protected function assertDatabaseCount(string $table, int $expected, string $message = ''): void
    {
        $stmt = $this->pdo->query("SELECT COUNT(*) as count FROM {$table}");
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        $actual = (int)$result['count'];

        $message = $message ?: "Failed asserting that table '{$table}' has {$expected} rows.";

        $this->assertEquals($expected, $actual, $message);
    }

    /**
     * Assert that a database table has a row matching the conditions
     *
     * @param string $table Table name
     * @param array $conditions Key-value pairs
     */
    protected function assertDatabaseHas(string $table, array $conditions): void
    {
        $where = [];
        $values = [];

        foreach ($conditions as $column => $value) {
            $where[] = "{$column} = ?";
            $values[] = $value;
        }

        $sql = "SELECT COUNT(*) as count FROM {$table} WHERE " . implode(' AND ', $where);
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($values);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        $this->assertGreaterThan(
            0,
            (int)$result['count'],
            "Failed asserting that table '{$table}' has matching row: " . json_encode($conditions)
        );
    }

    /**
     * Assert that a database table does NOT have a row matching the conditions
     *
     * @param string $table Table name
     * @param array $conditions Key-value pairs
     */
    protected function assertDatabaseMissing(string $table, array $conditions): void
    {
        $where = [];
        $values = [];

        foreach ($conditions as $column => $value) {
            $where[] = "{$column} = ?";
            $values[] = $value;
        }

        $sql = "SELECT COUNT(*) as count FROM {$table} WHERE " . implode(' AND ', $where);
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($values);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        $this->assertEquals(
            0,
            (int)$result['count'],
            "Failed asserting that table '{$table}' does not have matching row: " . json_encode($conditions)
        );
    }

    /**
     * Truncate a database table
     *
     * @param string $table Table name
     */
    protected function truncateTable(string $table): void
    {
        $this->pdo->exec("TRUNCATE TABLE {$table}");
    }

    /**
     * Mock authentication for a user
     *
     * @param array $user User data
     */
    protected function actingAs(array $user): void
    {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['user_email'] = $user['email'];
    }

    /**
     * Clear authentication
     */
    protected function logout(): void
    {
        $_SESSION = [];
    }
}
