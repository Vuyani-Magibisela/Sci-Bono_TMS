#!/usr/bin/env php
<?php

/**
 * Sprint 5 Database Migration Script
 *
 * Creates assessment system tables
 */

define('ROOT_PATH', dirname(__DIR__));
require ROOT_PATH . '/vendor/autoload.php';

use App\Core\Database;
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(ROOT_PATH);
$dotenv->load();

echo "\n";
echo "╔════════════════════════════════════════════════════════════╗\n";
echo "║         Sprint 5 Database Migration                        ║\n";
echo "║         Assessment System                                  ║\n";
echo "╚════════════════════════════════════════════════════════════╝\n";
echo "\n";

try {
    $dbConfig = require ROOT_PATH . '/src/Config/database.php';
    $db = new Database($dbConfig);
    echo "✓ Database connection established\n\n";

    $migrationFile = ROOT_PATH . '/database/migrations/005_create_assessment_tables.sql';

    if (!file_exists($migrationFile)) {
        throw new Exception("Migration file not found: $migrationFile");
    }

    $sql = file_get_contents($migrationFile);

    // Remove comments
    $sql = preg_replace('/^--.*$/m', '', $sql);

    // Split by semicolon but preserve multi-line statements
    $statements = explode(';', $sql);

    echo "Running migrations...\n\n";

    foreach ($statements as $statement) {
        $statement = trim($statement);
        if (empty($statement)) continue;

        try {
            $db->query($statement . ';');

            if (preg_match('/CREATE\s+TABLE\s+(?:IF\s+NOT\s+EXISTS\s+)?`?(\w+)`?/i', $statement, $matches)) {
                echo "✓ Created table: {$matches[1]}\n";
            } elseif (preg_match('/CREATE\s+(?:UNIQUE\s+)?INDEX\s+`?(\w+)`?/i', $statement, $matches)) {
                echo "✓ Created index: {$matches[1]}\n";
            }
        } catch (Exception $e) {
            if (str_contains($e->getMessage(), 'already exists')) {
                if (preg_match('/CREATE\s+TABLE\s+(?:IF\s+NOT\s+EXISTS\s+)?`?(\w+)`?/i', $statement, $matches)) {
                    echo "• Table already exists: {$matches[1]}\n";
                }
            } else {
                echo "✗ Error executing statement:\n";
                echo substr($statement, 0, 100) . "...\n";
                throw $e;
            }
        }
    }

    echo "\n";
    echo "Verifying tables:\n\n";

    $tables = [
        'assessments',
        'questions',
        'question_options',
        'assessment_submissions',
        'question_answers',
        'question_bank',
        'question_bank_options'
    ];

    foreach ($tables as $table) {
        $result = $db->fetchOne("SHOW TABLES LIKE '$table'");
        if ($result) {
            $count = $db->fetchColumn("SELECT COUNT(*) FROM $table");
            echo "✓ $table (Records: $count)\n";
        } else {
            echo "✗ $table NOT FOUND\n";
        }
    }

    echo "\n✓ Sprint 5 migration completed successfully!\n\n";

} catch (Exception $e) {
    echo "\n✗ Migration failed: " . $e->getMessage() . "\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n\n";
    exit(1);
}
