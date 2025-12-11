<?php
/**
 * Sprint 6 Database Migration Script
 *
 * Executes all Sprint 6 migrations:
 * - course_trainers table (trainer course assignments)
 * - audit_log table (comprehensive system logging)
 * - email_queue table (reliable email delivery)
 * - Performance indexes on existing tables
 *
 * Usage: php scripts/migrate_sprint6.php
 */

require_once __DIR__ . '/../vendor/autoload.php';

use App\Core\Database;

// Colors for terminal output
class Colors {
    public static $GREEN = "\033[0;32m";
    public static $RED = "\033[0;31m";
    public static $YELLOW = "\033[1;33m";
    public static $BLUE = "\033[0;34m";
    public static $NC = "\033[0m";
}

function log_info($message) {
    echo Colors::$BLUE . "[INFO] " . Colors::$NC . $message . "\n";
}

function log_success($message) {
    echo Colors::$GREEN . "✓ " . Colors::$NC . $message . "\n";
}

function log_error($message) {
    echo Colors::$RED . "✗ " . Colors::$NC . $message . "\n";
}

function log_warning($message) {
    echo Colors::$YELLOW . "⚠ " . Colors::$NC . $message . "\n";
}

echo "\n";
echo "==========================================\n";
echo "  Sprint 6 Database Migrations\n";
echo "==========================================\n";
echo "\n";

try {
    $db = Database::getInstance();
    $pdo = $db->getConnection();

    log_info("Connected to database successfully");

    // Start transaction
    $pdo->beginTransaction();

    // =========================================================================
    // Migration 1: course_trainers table
    // =========================================================================

    log_info("Migration 1: Creating course_trainers table...");

    $sql = "
    CREATE TABLE IF NOT EXISTS course_trainers (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        course_id INT UNSIGNED NOT NULL,
        user_id INT UNSIGNED NOT NULL,
        assigned_by INT UNSIGNED NOT NULL,
        role VARCHAR(50) DEFAULT 'trainer' COMMENT 'Role: trainer, co-trainer, assistant',
        permissions JSON DEFAULT NULL COMMENT 'Specific permissions: grade, edit_content, manage_enrollments',
        assigned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        removed_at TIMESTAMP NULL DEFAULT NULL,
        notes TEXT DEFAULT NULL COMMENT 'Assignment notes or reasons',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

        FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (assigned_by) REFERENCES users(id) ON DELETE CASCADE,

        INDEX idx_course_id (course_id),
        INDEX idx_user_id (user_id),
        INDEX idx_assigned_by (assigned_by),
        INDEX idx_removed_at (removed_at),

        UNIQUE KEY unique_active_assignment (course_id, user_id, removed_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ";

    $pdo->exec($sql);
    log_success("course_trainers table created");

    // =========================================================================
    // Migration 2: audit_log table
    // =========================================================================

    log_info("Migration 2: Creating audit_log table...");

    $sql = "
    CREATE TABLE IF NOT EXISTS audit_log (
        id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        user_id INT UNSIGNED NULL,
        action VARCHAR(100) NOT NULL COMMENT 'Action performed: login, logout, create, update, delete, view',
        entity_type VARCHAR(100) NOT NULL COMMENT 'Entity affected: user, course, enrollment, assessment, etc.',
        entity_id INT UNSIGNED NULL COMMENT 'ID of affected entity',
        description TEXT NULL COMMENT 'Human-readable description',
        old_values JSON NULL COMMENT 'Previous values (for updates)',
        new_values JSON NULL COMMENT 'New values (for creates/updates)',
        ip_address VARCHAR(45) NULL COMMENT 'IPv4 or IPv6 address',
        user_agent TEXT NULL COMMENT 'Browser/client user agent',
        severity ENUM('low', 'medium', 'high', 'critical') DEFAULT 'low',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,

        INDEX idx_user_id (user_id),
        INDEX idx_action (action),
        INDEX idx_entity (entity_type, entity_id),
        INDEX idx_severity (severity),
        INDEX idx_created_at (created_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ";

    $pdo->exec($sql);
    log_success("audit_log table created");

    // =========================================================================
    // Migration 3: email_queue table
    // =========================================================================

    log_info("Migration 3: Creating email_queue table...");

    $sql = "
    CREATE TABLE IF NOT EXISTS email_queue (
        id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        to_email VARCHAR(255) NOT NULL,
        to_name VARCHAR(255) NULL,
        from_email VARCHAR(255) NOT NULL,
        from_name VARCHAR(255) NULL,
        reply_to VARCHAR(255) NULL,
        subject VARCHAR(500) NOT NULL,
        body_html TEXT NOT NULL,
        body_text TEXT NULL,
        template VARCHAR(100) NULL COMMENT 'Template name used',
        template_data JSON NULL COMMENT 'Data passed to template',
        priority ENUM('low', 'normal', 'high', 'urgent') DEFAULT 'normal',
        status ENUM('pending', 'processing', 'sent', 'failed', 'cancelled') DEFAULT 'pending',
        attempts INT UNSIGNED DEFAULT 0 COMMENT 'Number of send attempts',
        max_attempts INT UNSIGNED DEFAULT 3,
        last_error TEXT NULL,
        scheduled_at TIMESTAMP NULL DEFAULT NULL COMMENT 'When to send (for delayed emails)',
        sent_at TIMESTAMP NULL DEFAULT NULL,
        failed_at TIMESTAMP NULL DEFAULT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

        INDEX idx_to_email (to_email),
        INDEX idx_status (status),
        INDEX idx_priority (priority),
        INDEX idx_scheduled_at (scheduled_at),
        INDEX idx_created_at (created_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ";

    $pdo->exec($sql);
    log_success("email_queue table created");

    // =========================================================================
    // Migration 4: Performance Indexes
    // =========================================================================

    log_info("Migration 4: Adding performance indexes...");

    // Check if indexes exist before creating
    $indexes = [
        ['table' => 'users', 'name' => 'idx_email_active', 'sql' => 'CREATE INDEX idx_email_active ON users(email, deleted_at)'],
        ['table' => 'users', 'name' => 'idx_org_role', 'sql' => 'CREATE INDEX idx_org_role ON users(organization_id, deleted_at)'],
        ['table' => 'courses', 'name' => 'idx_org_status', 'sql' => 'CREATE INDEX idx_org_status ON courses(organization_id, status, deleted_at)'],
        ['table' => 'courses', 'name' => 'idx_created_by', 'sql' => 'CREATE INDEX idx_created_by ON courses(created_by)'],
        ['table' => 'enrollments', 'name' => 'idx_user_status', 'sql' => 'CREATE INDEX idx_user_status ON enrollments(user_id, status, deleted_at)'],
        ['table' => 'enrollments', 'name' => 'idx_course_status', 'sql' => 'CREATE INDEX idx_course_status ON enrollments(course_id, status, deleted_at)'],
        ['table' => 'progress', 'name' => 'idx_enrollment_lesson', 'sql' => 'CREATE INDEX idx_enrollment_lesson ON progress(enrollment_id, lesson_id, completed)'],
        ['table' => 'progress', 'name' => 'idx_user_course', 'sql' => 'CREATE INDEX idx_user_course ON progress(user_id, course_id, completed)'],
        ['table' => 'assessment_submissions', 'name' => 'idx_user_assessment', 'sql' => 'CREATE INDEX idx_user_assessment ON assessment_submissions(user_id, assessment_id, status)'],
        ['table' => 'assessment_submissions', 'name' => 'idx_enrollment_assessment', 'sql' => 'CREATE INDEX idx_enrollment_assessment ON assessment_submissions(enrollment_id, assessment_id)'],
    ];

    $indexesCreated = 0;
    $indexesSkipped = 0;

    foreach ($indexes as $index) {
        // Check if index exists
        $stmt = $pdo->prepare("
            SELECT COUNT(*) as count FROM information_schema.statistics
            WHERE table_schema = DATABASE()
            AND table_name = ?
            AND index_name = ?
        ");
        $stmt->execute([$index['table'], $index['name']]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($result['count'] == 0) {
            try {
                $pdo->exec($index['sql']);
                log_success("Created index: {$index['name']} on {$index['table']}");
                $indexesCreated++;
            } catch (PDOException $e) {
                log_warning("Could not create index {$index['name']}: " . $e->getMessage());
            }
        } else {
            log_info("Index already exists: {$index['name']}");
            $indexesSkipped++;
        }
    }

    log_success("Performance indexes: $indexesCreated created, $indexesSkipped already existed");

    // =========================================================================
    // Migration 5: Add missing columns to existing tables
    // =========================================================================

    log_info("Migration 5: Adding missing columns to existing tables...");

    // Add last_login_at to users if not exists
    $stmt = $pdo->query("SHOW COLUMNS FROM users LIKE 'last_login_at'");
    if ($stmt->rowCount() == 0) {
        $pdo->exec("ALTER TABLE users ADD COLUMN last_login_at TIMESTAMP NULL DEFAULT NULL AFTER password");
        log_success("Added last_login_at column to users table");
    } else {
        log_info("Column last_login_at already exists in users table");
    }

    // Add last_login_ip to users if not exists
    $stmt = $pdo->query("SHOW COLUMNS FROM users LIKE 'last_login_ip'");
    if ($stmt->rowCount() == 0) {
        $pdo->exec("ALTER TABLE users ADD COLUMN last_login_ip VARCHAR(45) NULL DEFAULT NULL AFTER last_login_at");
        log_success("Added last_login_ip column to users table");
    } else {
        log_info("Column last_login_ip already exists in users table");
    }

    // Add enrollment_limit to courses if not exists
    $stmt = $pdo->query("SHOW COLUMNS FROM courses LIKE 'enrollment_limit'");
    if ($stmt->rowCount() == 0) {
        $pdo->exec("ALTER TABLE courses ADD COLUMN enrollment_limit INT UNSIGNED NULL DEFAULT NULL COMMENT 'Maximum enrollments (NULL = unlimited)' AFTER self_enrollment_enabled");
        log_success("Added enrollment_limit column to courses table");
    } else {
        log_info("Column enrollment_limit already exists in courses table");
    }

    // =========================================================================
    // Commit transaction
    // =========================================================================

    $pdo->commit();

    echo "\n";
    echo "==========================================\n";
    echo Colors::$GREEN . "  ✓ All migrations completed successfully\n" . Colors::$NC;
    echo "==========================================\n";

    // Display statistics
    log_info("Verifying database structure...");

    $tables = ['course_trainers', 'audit_log', 'email_queue'];
    foreach ($tables as $table) {
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM $table");
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        echo "  - $table: {$result['count']} records\n";
    }

    echo "\n";

} catch (PDOException $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }

    log_error("Migration failed: " . $e->getMessage());
    log_error("File: " . $e->getFile() . " Line: " . $e->getLine());
    echo "\n";
    exit(1);

} catch (Exception $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }

    log_error("Unexpected error: " . $e->getMessage());
    echo "\n";
    exit(1);
}

echo "Migration completed at: " . date('Y-m-d H:i:s') . "\n";
echo "\n";
