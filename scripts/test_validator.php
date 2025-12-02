<?php

// Ensure autoloader is loaded
require_once __DIR__ . '/../vendor/autoload.php';

// Define constants if not defined (in case config fails)
if (!defined('APP_ROOT')) {
    define('APP_ROOT', dirname(__DIR__));
}
if (!defined('ROOT_PATH')) {
    define('ROOT_PATH', dirname(__DIR__));
}

require_once __DIR__ . '/../src/Config/config.php';
require_once __DIR__ . '/../src/Core/Application.php';
require_once __DIR__ . '/../src/Core/Database.php';
require_once __DIR__ . '/../src/Core/Validator.php';

use App\Core\Application;
use App\Core\Validator;

// Initialize App (for DB connection)
try {
    $config = require __DIR__ . '/../src/Config/config.php';
    $app = new Application($config);
    $app->init(); // Initialize to setup DB connection
} catch (Throwable $e) {
    echo "⚠️ Warning: Application init failed: " . $e->getMessage() . "\n";
    // We might not need full app for Validator if we mock DB, but Validator uses App::getInstance()->getDatabase()
}

echo "Testing Validator::validateUnique...\n";

// Test Case 1: Unique rule with string parameter (simulating AuthController)
$data = ['email' => 'test@example.com'];
$rules = ['email' => 'unique:users,email'];

$validator = new Validator($data, $rules);

try {
    if ($validator->passes()) {
        echo "✅ Validation passed (or failed correctly without crashing).\n";
    } else {
        echo "✅ Validation ran without crashing. Errors: " . json_encode($validator->errors()) . "\n";
    }
} catch (TypeError $e) {
    echo "❌ TypeError caught: " . $e->getMessage() . "\n";
    exit(1);
} catch (Exception $e) {
    echo "❌ Exception caught: " . $e->getMessage() . "\n";
    exit(1);
}

echo "Test completed.\n";
