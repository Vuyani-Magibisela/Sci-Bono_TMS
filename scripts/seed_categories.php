#!/usr/bin/env php
<?php

/**
 * Seed Course Categories
 *
 * This script seeds the course_categories table with default categories.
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

try {
    echo "Seeding Course Categories...\n";
    echo str_repeat('-', 50) . "\n";

    // Initialize database connection with config
    $dbConfig = require __DIR__ . '/../src/Config/database.php';
    $db = new Database($dbConfig);

    // Read SQL seed file
    $sqlFile = __DIR__ . '/../database/seeds/003_course_categories.sql';

    if (!file_exists($sqlFile)) {
        throw new Exception("Seed file not found: $sqlFile");
    }

    $sql = file_get_contents($sqlFile);

    // Remove comments and split by semicolon
    $sql = preg_replace('/--.*$/m', '', $sql); // Remove single-line comments
    $sql = preg_replace('/\/\*.*?\*\//s', '', $sql); // Remove multi-line comments
    $statements = array_filter(array_map('trim', explode(';', $sql)));

    // Execute each statement
    $count = 0;
    foreach ($statements as $statement) {
        if (!empty($statement)) {
            $db->query($statement);
            $count++;
        }
    }

    echo "\n✓ Successfully seeded $count SQL statement(s)\n";

    // Verify inserted categories
    $categories = $db->fetchAll("SELECT * FROM course_categories ORDER BY name ASC");

    echo "\n" . str_repeat('-', 50) . "\n";
    echo "Existing Categories:\n";
    echo str_repeat('-', 50) . "\n";

    foreach ($categories as $category) {
        echo sprintf(
            "ID: %-3d | %-30s | Description: %-50s\n",
            $category['id'],
            $category['name'],
            substr($category['description'] ?? '', 0, 50)
        );
    }

    echo "\n✓ Total categories: " . count($categories) . "\n";
    echo "\nDone!\n";
} catch (Exception $e) {
    echo "\n✗ Error: " . $e->getMessage() . "\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
    exit(1);
}
