#!/usr/bin/env php
<?php

/**
 * Sprint 4 Database Migration Script
 *
 * Creates enrollments, progress, and enrollment_requests tables
 */

// Define paths
define('ROOT_PATH', dirname(__DIR__));

// Load Composer autoloader
require ROOT_PATH . '/vendor/autoload.php';

use App\Core\Database;
use Dotenv\Dotenv;

// Load environment variables
$dotenv = Dotenv::createImmutable(ROOT_PATH);
$dotenv->load();

echo "\n";
echo "╔════════════════════════════════════════════════════════════╗\n";
echo "║         Sprint 4 Database Migration                        ║\n";
echo "║         Enrollments & Progress Tracking                    ║\n";
echo "╚════════════════════════════════════════════════════════════╝\n";
echo "\n";

try {
    // Load database configuration
    $dbConfig = require ROOT_PATH . '/src/Config/database.php';
    $db = new Database($dbConfig);

    echo "✓ Database connection established\n\n";

    // Read migration file
    $migrationFile = ROOT_PATH . '/database/migrations/004_create_enrollments_progress_tables.sql';

    if (!file_exists($migrationFile)) {
        throw new Exception("Migration file not found: $migrationFile");
    }

    $sql = file_get_contents($migrationFile);

    // Split SQL file by semicolons to execute individual statements
    $statements = array_filter(
        array_map('trim', explode(';', $sql)),
        function($stmt) {
            // Filter out empty statements and comments
            return !empty($stmt) && !str_starts_with($stmt, '--');
        }
    );

    echo "Running migrations...\n\n";

    $successCount = 0;
    foreach ($statements as $statement) {
        if (empty(trim($statement))) {
            continue;
        }

        try {
            $db->query($statement);

            // Extract table name from CREATE TABLE statement
            if (preg_match('/CREATE\s+TABLE\s+(?:IF\s+NOT\s+EXISTS\s+)?`?(\w+)`?/i', $statement, $matches)) {
                echo "✓ Created table: {$matches[1]}\n";
                $successCount++;
            } elseif (preg_match('/CREATE\s+(?:UNIQUE\s+)?INDEX\s+`?(\w+)`?/i', $statement, $matches)) {
                echo "✓ Created index: {$matches[1]}\n";
                $successCount++;
            }
        } catch (Exception $e) {
            // Check if it's a "table already exists" error
            if (str_contains($e->getMessage(), 'already exists')) {
                if (preg_match('/CREATE\s+TABLE\s+(?:IF\s+NOT\s+EXISTS\s+)?`?(\w+)`?/i', $statement, $matches)) {
                    echo "• Table already exists: {$matches[1]}\n";
                }
            } elseif (str_contains($e->getMessage(), 'Duplicate key name')) {
                if (preg_match('/CREATE\s+(?:UNIQUE\s+)?INDEX\s+`?(\w+)`?/i', $statement, $matches)) {
                    echo "• Index already exists: {$matches[1]}\n";
                }
            } else {
                throw $e;
            }
        }
    }

    echo "\n";
    echo "╔════════════════════════════════════════════════════════════╗\n";
    echo "║                   Migration Summary                        ║\n";
    echo "╚════════════════════════════════════════════════════════════╝\n";
    echo "\n";

    // Verify tables exist
    $tables = ['enrollments', 'progress', 'enrollment_requests'];
    echo "Verifying tables:\n\n";

    foreach ($tables as $table) {
        $result = $db->fetchOne("SHOW TABLES LIKE '$table'");
        if ($result) {
            $count = $db->fetchColumn("SELECT COUNT(*) FROM $table");
            echo "✓ $table (Records: $count)\n";
        } else {
            echo "✗ $table NOT FOUND\n";
        }
    }

    echo "\n";
    echo "✓ Sprint 4 migration completed successfully!\n";
    echo "\n";

} catch (Exception $e) {
    echo "\n";
    echo "✗ Migration failed: " . $e->getMessage() . "\n";
    echo "\n";
    echo "Stack trace:\n";
    echo $e->getTraceAsString() . "\n";
    echo "\n";
    exit(1);
}
