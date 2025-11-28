<?php

/**
 * Front Controller
 *
 * Entry point for all requests to the Sci-Bono Training Management System
 * Bootstraps the application and dispatches requests through the router
 */

// Define root path constant
define('ROOT_PATH', dirname(__DIR__));

// Composer autoloader
require ROOT_PATH . '/vendor/autoload.php';

// Load configuration
$config = require ROOT_PATH . '/src/Config/config.php';

// Bootstrap and run application
use App\Core\Application;

try {
    $app = new Application($config);
    $app->init();
    $app->run();
} catch (Throwable $e) {
    // Fallback error handler if application fails to bootstrap
    http_response_code(500);

    // Check if debug mode
    $debug = ($config['app']['debug'] ?? false);

    if ($debug) {
        // Show detailed error in debug mode
        echo "<h1>Application Error</h1>";
        echo "<p><strong>Message:</strong> " . htmlspecialchars($e->getMessage()) . "</p>";
        echo "<p><strong>File:</strong> " . htmlspecialchars($e->getFile()) . "</p>";
        echo "<p><strong>Line:</strong> " . $e->getLine() . "</p>";
        echo "<h2>Stack Trace:</h2>";
        echo "<pre>" . htmlspecialchars($e->getTraceAsString()) . "</pre>";
    } else {
        // Show generic error in production
        echo "<!DOCTYPE html>";
        echo "<html><head><title>Error</title></head><body>";
        echo "<h1>Application Error</h1>";
        echo "<p>An unexpected error occurred. Please try again later.</p>";
        echo "</body></html>";
    }

    // Log error
    $logFile = ROOT_PATH . '/storage/logs/critical.log';
    $timestamp = date('Y-m-d H:i:s');
    $logMessage = "[$timestamp] CRITICAL: " . $e->getMessage() . " in " . $e->getFile() . " on line " . $e->getLine() . PHP_EOL;
    @file_put_contents($logFile, $logMessage, FILE_APPEND);

    exit(1);
}
