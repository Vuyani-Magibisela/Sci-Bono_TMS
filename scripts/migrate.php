#!/usr/bin/env php
<?php

/**
 * Database Migration Script
 *
 * Executes the database schema file to create all tables
 *
 * Usage: php scripts/migrate.php
 */

// Define paths
define('ROOT_PATH', dirname(__DIR__));

// Load Composer autoloader and environment
require ROOT_PATH . '/vendor/autoload.php';

use Dotenv\Dotenv;

// Load environment variables
$dotenv = Dotenv::createImmutable(ROOT_PATH);
$dotenv->load();

// Display header
echo "============================================\n";
echo "  Sci-Bono TMS - Database Migration\n";
echo "============================================\n\n";

try {
    // Get database configuration
    $host = $_ENV['DB_HOST'] ?? 'localhost';
    $port = $_ENV['DB_PORT'] ?? 3306;
    $database = $_ENV['DB_DATABASE'] ?? 'sci_bono_tms';
    $username = $_ENV['DB_USERNAME'] ?? 'root';
    $password = $_ENV['DB_PASSWORD'] ?? '';

    echo "Database Configuration:\n";
    echo "  Host: $host:$port\n";
    echo "  Database: $database\n";
    echo "  Username: $username\n\n";

    // Connect to MySQL server (without selecting database)
    echo "Connecting to MySQL server...\n";
    $dsn = "mysql:host=$host;port=$port;charset=utf8mb4";
    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    echo "✓ Connected successfully\n\n";

    // Create database if it doesn't exist
    echo "Creating database if not exists...\n";
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$database` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "✓ Database '$database' ready\n\n";

    // Select the database
    $pdo->exec("USE `$database`");

    // Read schema file
    $schemaFile = ROOT_PATH . '/database/schema.sql';
    if (!file_exists($schemaFile)) {
        throw new Exception("Schema file not found: $schemaFile");
    }

    echo "Reading schema file...\n";
    $schema = file_get_contents($schemaFile);
    echo "✓ Schema file loaded\n\n";

    // Execute schema
    echo "Executing schema...\n";
    $pdo->exec($schema);
    echo "✓ Schema executed successfully\n\n";

    // Verify tables created
    echo "Verifying tables...\n";
    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);

    if (empty($tables)) {
        throw new Exception("No tables were created!");
    }

    echo "✓ Created " . count($tables) . " tables:\n";
    foreach ($tables as $table) {
        echo "  - $table\n";
    }

    echo "\n============================================\n";
    echo "  Migration completed successfully!\n";
    echo "============================================\n\n";

    echo "Next step: Run seed script to populate initial data\n";
    echo "Command: php scripts/seed.php\n\n";

    exit(0);

} catch (PDOException $e) {
    echo "\n✗ Database Error: " . $e->getMessage() . "\n\n";
    echo "Please check your database configuration in .env file\n\n";
    exit(1);
} catch (Exception $e) {
    echo "\n✗ Error: " . $e->getMessage() . "\n\n";
    exit(1);
}
