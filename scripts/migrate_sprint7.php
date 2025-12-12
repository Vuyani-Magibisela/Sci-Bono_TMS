<?php
/**
 * Sprint 7 Database Migration Script
 *
 * Executes all Sprint 7 migrations:
 * - training_sessions table (session scheduling)
 * - session_attendance table (attendance tracking)
 * - session_reminders table (email reminder queue)
 *
 * Usage: php scripts/migrate_sprint7.php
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
echo "  Sprint 7 Database Migrations\n";
echo "  Session Scheduling System\n";
echo "==========================================\n";
echo "\n";

try {
    $db = Database::getInstance();
    $pdo = $db->getConnection();

    log_info("Connected to database successfully");

    // Start transaction
    $pdo->beginTransaction();

    // =========================================================================
    // Migration 1: training_sessions table
    // =========================================================================

    log_info("Migration 1: Creating training_sessions table...");

    $sql = "
    CREATE TABLE IF NOT EXISTS training_sessions (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        course_id INT UNSIGNED NOT NULL,
        cohort_id INT UNSIGNED NULL COMMENT 'Nullable - for future cohort implementation',
        trainer_id INT UNSIGNED NOT NULL,
        title VARCHAR(255) NOT NULL,
        description TEXT,
        type ENUM('face_to_face', 'online', 'hybrid') NOT NULL,
        location VARCHAR(255) COMMENT 'Physical location for face-to-face/hybrid sessions',
        meeting_link VARCHAR(500) COMMENT 'Zoom/Teams link for online/hybrid sessions',
        meeting_id VARCHAR(100) COMMENT 'Meeting ID for online sessions',
        meeting_password VARCHAR(100) COMMENT 'Meeting password if required',
        session_date DATE NOT NULL,
        start_time TIME NOT NULL,
        end_time TIME NOT NULL,
        capacity INT UNSIGNED COMMENT 'Max participants (NULL = unlimited)',
        recurring_pattern ENUM('none', 'daily', 'weekly', 'monthly') DEFAULT 'none',
        recurring_until DATE NULL COMMENT 'End date for recurring sessions',
        parent_session_id INT UNSIGNED NULL COMMENT 'Reference to parent for recurring sessions',
        status ENUM('scheduled', 'in_progress', 'completed', 'cancelled') DEFAULT 'scheduled',
        notes TEXT COMMENT 'Trainer notes or special instructions',
        created_by INT UNSIGNED,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        deleted_at TIMESTAMP NULL COMMENT 'Soft delete timestamp',

        FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
        FOREIGN KEY (trainer_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (parent_session_id) REFERENCES training_sessions(id) ON DELETE SET NULL,
        FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,

        INDEX idx_date (session_date),
        INDEX idx_trainer (trainer_id),
        INDEX idx_course (course_id),
        INDEX idx_status (status),
        INDEX idx_parent (parent_session_id),
        INDEX idx_deleted (deleted_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ";

    $pdo->exec($sql);
    log_success("training_sessions table created");

    // =========================================================================
    // Migration 2: session_attendance table
    // =========================================================================

    log_info("Migration 2: Creating session_attendance table...");

    $sql = "
    CREATE TABLE IF NOT EXISTS session_attendance (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        session_id INT UNSIGNED NOT NULL,
        user_id INT UNSIGNED NOT NULL,
        enrollment_id INT UNSIGNED NOT NULL COMMENT 'Link to enrollment for validation',
        status ENUM('present', 'absent', 'late', 'excused') DEFAULT 'absent',
        check_in_time TIMESTAMP NULL COMMENT 'Actual check-in time',
        check_out_time TIMESTAMP NULL COMMENT 'Actual check-out time',
        notes TEXT COMMENT 'Attendance notes (reason for absence, etc.)',
        marked_by INT UNSIGNED COMMENT 'Trainer who marked attendance',
        marked_at TIMESTAMP NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        deleted_at TIMESTAMP NULL COMMENT 'Soft delete timestamp',

        FOREIGN KEY (session_id) REFERENCES training_sessions(id) ON DELETE CASCADE,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (enrollment_id) REFERENCES enrollments(id) ON DELETE CASCADE,
        FOREIGN KEY (marked_by) REFERENCES users(id) ON DELETE SET NULL,

        UNIQUE KEY unique_attendance (session_id, user_id),
        INDEX idx_session (session_id),
        INDEX idx_user (user_id),
        INDEX idx_enrollment (enrollment_id),
        INDEX idx_status (status),
        INDEX idx_deleted (deleted_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ";

    $pdo->exec($sql);
    log_success("session_attendance table created");

    // =========================================================================
    // Migration 3: session_reminders table
    // =========================================================================

    log_info("Migration 3: Creating session_reminders table...");

    $sql = "
    CREATE TABLE IF NOT EXISTS session_reminders (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        session_id INT UNSIGNED NOT NULL,
        user_id INT UNSIGNED NOT NULL,
        reminder_type ENUM('24_hours', '1_hour', '15_minutes') NOT NULL,
        scheduled_for TIMESTAMP NOT NULL COMMENT 'When to send this reminder',
        sent_at TIMESTAMP NULL COMMENT 'When reminder was actually sent',
        status ENUM('pending', 'sent', 'failed') DEFAULT 'pending',
        error_message TEXT NULL COMMENT 'Error details if sending failed',
        attempts TINYINT UNSIGNED DEFAULT 0 COMMENT 'Number of send attempts',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

        FOREIGN KEY (session_id) REFERENCES training_sessions(id) ON DELETE CASCADE,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,

        UNIQUE KEY unique_reminder (session_id, user_id, reminder_type),
        INDEX idx_scheduled (scheduled_for, status) COMMENT 'Optimized for cron job queries',
        INDEX idx_status (status),
        INDEX idx_session (session_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ";

    $pdo->exec($sql);
    log_success("session_reminders table created");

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

    $tables = ['training_sessions', 'session_attendance', 'session_reminders'];
    foreach ($tables as $table) {
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM $table");
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        echo "  - $table: {$result['count']} records\n";
    }

    echo "\n";
    log_success("Sprint 7 database schema ready!");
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
