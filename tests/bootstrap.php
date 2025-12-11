<?php

/**
 * PHPUnit Bootstrap File
 *
 * Sets up the testing environment for all test suites
 */

// Load Composer autoloader
require_once __DIR__ . '/../vendor/autoload.php';

// Define test environment constant
define('APP_ENV', 'testing');
define('BASE_PATH', dirname(__DIR__));

// Load environment variables from .env.testing if exists, otherwise .env
$envFile = BASE_PATH . '/.env.testing';
if (!file_exists($envFile)) {
    $envFile = BASE_PATH . '/.env';
}

if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) {
            continue;
        }

        list($name, $value) = explode('=', $line, 2);
        $name = trim($name);
        $value = trim($value);

        // Override with test database if it's a DB setting
        if ($name === 'DB_NAME') {
            $value = 'sci_bono_tms_test';
        }

        if (!array_key_exists($name, $_ENV)) {
            $_ENV[$name] = $value;
            putenv("$name=$value");
        }
    }
}

// Set test database
$_ENV['DB_NAME'] = 'sci_bono_tms_test';
putenv('DB_NAME=sci_bono_tms_test');

// Helper function to get environment variables
if (!function_exists('env')) {
    function env(string $key, $default = null)
    {
        $value = $_ENV[$key] ?? getenv($key);

        if ($value === false) {
            return $default;
        }

        // Convert string booleans
        switch (strtolower($value)) {
            case 'true':
            case '(true)':
                return true;
            case 'false':
            case '(false)':
                return false;
            case 'null':
            case '(null)':
                return null;
        }

        return $value;
    }
}

// Create test database if it doesn't exist
try {
    $pdo = new PDO(
        "mysql:host=" . env('DB_HOST', 'localhost'),
        env('DB_USER', 'root'),
        env('DB_PASS', '')
    );

    $pdo->exec("CREATE DATABASE IF NOT EXISTS sci_bono_tms_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

    echo "✓ Test database created/verified: sci_bono_tms_test\n";
} catch (PDOException $e) {
    echo "Warning: Could not create test database: " . $e->getMessage() . "\n";
}

// Initialize session handling for tests
if (!isset($_SESSION)) {
    $_SESSION = [];
}

echo "✓ PHPUnit Bootstrap Complete\n";
echo "  - Environment: " . APP_ENV . "\n";
echo "  - Database: " . env('DB_NAME') . "\n";
echo "  - Base Path: " . BASE_PATH . "\n\n";
