#!/usr/bin/env php
<?php

/**
 * Database Seed Script
 *
 * Executes seed files to populate initial data
 *
 * Usage: php scripts/seed.php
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
echo "  Sci-Bono TMS - Database Seeding\n";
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

    // Connect to database
    echo "Connecting to database...\n";
    $dsn = "mysql:host=$host;port=$port;dbname=$database;charset=utf8mb4";
    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    echo "✓ Connected successfully\n\n";

    // Get seed files
    $seedsDir = ROOT_PATH . '/database/seeds';
    if (!is_dir($seedsDir)) {
        throw new Exception("Seeds directory not found: $seedsDir");
    }

    $seedFiles = glob($seedsDir . '/*.sql');
    if (empty($seedFiles)) {
        throw new Exception("No seed files found in: $seedsDir");
    }

    // Sort seed files by name (001_, 002_, etc.)
    sort($seedFiles);

    echo "Found " . count($seedFiles) . " seed file(s)\n\n";

    // Execute each seed file
    foreach ($seedFiles as $seedFile) {
        $filename = basename($seedFile);
        echo "Executing: $filename...\n";

        $sql = file_get_contents($seedFile);
        if ($sql === false) {
            throw new Exception("Failed to read seed file: $filename");
        }

        $pdo->exec($sql);
        echo "✓ $filename completed\n\n";
    }

    // Display summary
    echo "============================================\n";
    echo "  Seeding Summary\n";
    echo "============================================\n\n";

    // Count roles
    $roleCount = $pdo->query("SELECT COUNT(*) FROM roles")->fetchColumn();
    echo "Roles created: $roleCount\n";

    // List roles
    $roles = $pdo->query("SELECT name, display_name FROM roles ORDER BY id")->fetchAll();
    foreach ($roles as $role) {
        echo "  - {$role['display_name']} ({$role['name']})\n";
    }
    echo "\n";

    // Count permissions
    $permissionCount = $pdo->query("SELECT COUNT(*) FROM permissions")->fetchColumn();
    echo "Permissions created: $permissionCount\n";

    // List permissions by module
    $modules = $pdo->query("SELECT DISTINCT module FROM permissions ORDER BY module")->fetchAll(PDO::FETCH_COLUMN);
    foreach ($modules as $module) {
        $modulePermissions = $pdo->query(
            "SELECT COUNT(*) FROM permissions WHERE module = ?"
        )->execute([$module]);
        $count = $pdo->query(
            "SELECT COUNT(*) FROM permissions WHERE module = '$module'"
        )->fetchColumn();
        echo "  - $module: $count permissions\n";
    }
    echo "\n";

    // Count users
    $userCount = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
    echo "Users created: $userCount\n";

    // List users
    $users = $pdo->query(
        "SELECT email, first_name, last_name, status FROM users ORDER BY id"
    )->fetchAll();
    foreach ($users as $user) {
        echo "  - {$user['first_name']} {$user['last_name']} ({$user['email']}) - Status: {$user['status']}\n";
    }
    echo "\n";

    // Display default credentials
    echo "============================================\n";
    echo "  Default Administrator Credentials\n";
    echo "============================================\n\n";
    echo "Email:    admin@sci-bono.co.za\n";
    echo "Password: Admin@123\n\n";
    echo "⚠️  IMPORTANT: Change the default password after first login!\n\n";

    echo "============================================\n";
    echo "  Seeding completed successfully!\n";
    echo "============================================\n\n";

    echo "Next step: Test the application\n";
    echo "Visit: " . ($_ENV['APP_URL'] ?? 'http://localhost') . "\n\n";

    exit(0);

} catch (PDOException $e) {
    echo "\n✗ Database Error: " . $e->getMessage() . "\n\n";
    echo "Make sure you have run the migration first:\n";
    echo "Command: php scripts/migrate.php\n\n";
    exit(1);
} catch (Exception $e) {
    echo "\n✗ Error: " . $e->getMessage() . "\n\n";
    exit(1);
}
