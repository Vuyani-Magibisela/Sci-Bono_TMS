<?php

namespace App\Core;

/**
 * Application Class
 *
 * Main application bootstrap and orchestrator
 * Handles initialization, error handling, routing, and request dispatching
 */
class Application
{
    /**
     * Application instance (singleton)
     *
     * @var Application|null
     */
    private static ?Application $instance = null;

    /**
     * Application configuration
     *
     * @var array
     */
    private array $config;

    /**
     * Database instance
     *
     * @var Database|null
     */
    private ?Database $database = null;

    /**
     * Router instance
     *
     * @var Router|null
     */
    private ?Router $router = null;

    /**
     * Session instance
     *
     * @var Session|null
     */
    private ?Session $session = null;

    /**
     * Request instance
     *
     * @var Request|null
     */
    private ?Request $request = null;

    /**
     * Response instance
     *
     * @var Response|null
     */
    private ?Response $response = null;

    /**
     * Constructor
     *
     * @param array $config Application configuration
     */
    public function __construct(array $config)
    {
        $this->config = $config;
        self::$instance = $this;

        // Set timezone
        $timezone = $this->config['app']['timezone'] ?? 'Africa/Johannesburg';
        date_default_timezone_set($timezone);
    }

    /**
     * Get application instance
     *
     * @return Application
     */
    public static function getInstance(): Application
    {
        return self::$instance;
    }

    /**
     * Initialize application
     *
     * @return void
     */
    public function init(): void
    {
        // Set up error handling
        $this->setupErrorHandling();

        // Start session
        $this->startSession();

        // Initialize database
        $this->initDatabase();

        // Initialize router
        $this->initRouter();

        // Initialize request and response
        $this->request = new Request();
        $this->response = new Response();
    }

    /**
     * Set up error and exception handling
     *
     * @return void
     */
    private function setupErrorHandling(): void
    {
        $debug = $this->config['app']['debug'] ?? false;

        // Set error reporting
        if ($debug) {
            error_reporting(E_ALL);
            ini_set('display_errors', '1');
            ini_set('display_startup_errors', '1');
        } else {
            error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED & ~E_STRICT);
            ini_set('display_errors', '0');
            ini_set('display_startup_errors', '0');
        }

        // Set custom error handler
        set_error_handler([$this, 'handleError']);

        // Set custom exception handler
        set_exception_handler([$this, 'handleException']);

        // Set shutdown function for fatal errors
        register_shutdown_function([$this, 'handleShutdown']);
    }

    /**
     * Custom error handler
     *
     * @param int $errno Error level
     * @param string $errstr Error message
     * @param string $errfile Error file
     * @param int $errline Error line
     * @return bool
     */
    public function handleError(int $errno, string $errstr, string $errfile, int $errline): bool
    {
        // Log error
        $errorType = $this->getErrorType($errno);
        $message = "[$errorType] $errstr in $errfile on line $errline";
        $this->logError($message);

        // If debug mode, let PHP handle it
        if ($this->config['app']['debug'] ?? false) {
            return false;
        }

        // Display error page
        if ($this->response) {
            $this->response->serverError('An error occurred while processing your request');
        }

        return true;
    }

    /**
     * Custom exception handler
     *
     * @param \Throwable $exception Exception object
     * @return void
     */
    public function handleException(\Throwable $exception): void
    {
        // Log exception
        $message = sprintf(
            "[EXCEPTION] %s: %s in %s on line %d\nStack trace:\n%s",
            get_class($exception),
            $exception->getMessage(),
            $exception->getFile(),
            $exception->getLine(),
            $exception->getTraceAsString()
        );
        $this->logError($message);

        // Display error page
        if ($this->response) {
            $debug = $this->config['app']['debug'] ?? false;
            $errorMessage = $debug ? $exception->getMessage() : 'An unexpected error occurred';
            $this->response->serverError($errorMessage);
        } else {
            // Fallback if response not available
            http_response_code(500);
            if ($this->config['app']['debug'] ?? false) {
                echo "<h1>Error</h1>";
                echo "<p>" . htmlspecialchars($exception->getMessage()) . "</p>";
                echo "<pre>" . htmlspecialchars($exception->getTraceAsString()) . "</pre>";
            } else {
                echo "An unexpected error occurred. Please try again later.";
            }
        }
    }

    /**
     * Handle fatal errors on shutdown
     *
     * @return void
     */
    public function handleShutdown(): void
    {
        $error = error_get_last();

        if ($error !== null && in_array($error['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR])) {
            $this->logError(
                sprintf(
                    "[FATAL] %s in %s on line %d",
                    $error['message'],
                    $error['file'],
                    $error['line']
                )
            );
        }
    }

    /**
     * Log error message to file
     *
     * @param string $message Error message
     * @return void
     */
    private function logError(string $message): void
    {
        $logFile = $this->config['logging']['file'] ?? 'storage/logs/error.log';
        $logPath = ROOT_PATH . '/' . $logFile;

        // Create logs directory if it doesn't exist
        $logDir = dirname($logPath);
        if (!is_dir($logDir)) {
            @mkdir($logDir, 0775, true);
        }

        // Format log entry
        $timestamp = date('Y-m-d H:i:s');
        $logEntry = "[$timestamp] $message" . PHP_EOL;

        // Write to log file
        @file_put_contents($logPath, $logEntry, FILE_APPEND);
    }

    /**
     * Get error type name
     *
     * @param int $type Error type constant
     * @return string
     */
    private function getErrorType(int $type): string
    {
        $types = [
            E_ERROR => 'ERROR',
            E_WARNING => 'WARNING',
            E_PARSE => 'PARSE',
            E_NOTICE => 'NOTICE',
            E_CORE_ERROR => 'CORE_ERROR',
            E_CORE_WARNING => 'CORE_WARNING',
            E_COMPILE_ERROR => 'COMPILE_ERROR',
            E_COMPILE_WARNING => 'COMPILE_WARNING',
            E_USER_ERROR => 'USER_ERROR',
            E_USER_WARNING => 'USER_WARNING',
            E_USER_NOTICE => 'USER_NOTICE',
            E_STRICT => 'STRICT',
            E_RECOVERABLE_ERROR => 'RECOVERABLE_ERROR',
            E_DEPRECATED => 'DEPRECATED',
            E_USER_DEPRECATED => 'USER_DEPRECATED',
        ];

        return $types[$type] ?? 'UNKNOWN';
    }

    /**
     * Start session
     *
     * @return void
     */
    private function startSession(): void
    {
        $sessionConfig = $this->config['session'] ?? [];
        $this->session = new Session($sessionConfig);
        $this->session->start();
    }

    /**
     * Initialize database connection
     *
     * @return void
     */
    private function initDatabase(): void
    {
        try {
            $databaseConfig = $this->config['database'] ?? [];
            $this->database = new Database($databaseConfig);
        } catch (\Exception $e) {
            $this->logError("Database initialization failed: " . $e->getMessage());

            // If database is critical, show error
            if (!($this->config['app']['debug'] ?? false)) {
                throw new \Exception("Database connection failed. Please contact support.");
            }
            throw $e;
        }
    }

    /**
     * Initialize router and load routes
     *
     * @return void
     */
    private function initRouter(): void
    {
        $this->router = new Router();

        // Load routes from configuration
        $routes = require ROOT_PATH . '/src/Config/routes.php';
        $this->router->loadRoutes($routes);
    }

    /**
     * Run application
     *
     * Dispatch request through router and handle response
     *
     * @return void
     */
    public function run(): void
    {
        try {
            $method = $this->request->getMethod();
            $uri = $this->request->getUri();

            // Dispatch request through router
            $result = $this->router->dispatch($method, $uri);

            // If no route matched, show 404
            if ($result === false) {
                $this->response->notFound("The page you requested could not be found.");
            }

        } catch (\Exception $e) {
            $this->handleException($e);
        }
    }

    /**
     * Get database instance
     *
     * @return Database
     */
    public function getDatabase(): Database
    {
        return $this->database;
    }

    /**
     * Get router instance
     *
     * @return Router
     */
    public function getRouter(): Router
    {
        return $this->router;
    }

    /**
     * Get session instance
     *
     * @return Session
     */
    public function getSession(): Session
    {
        return $this->session;
    }

    /**
     * Get request instance
     *
     * @return Request
     */
    public function getRequest(): Request
    {
        return $this->request;
    }

    /**
     * Get response instance
     *
     * @return Response
     */
    public function getResponse(): Response
    {
        return $this->response;
    }

    /**
     * Get configuration value
     *
     * @param string $key Configuration key (dot notation)
     * @param mixed $default Default value
     * @return mixed
     */
    public function getConfig(string $key, $default = null)
    {
        return array_get($this->config, $key, $default);
    }

    /**
     * Get all configuration
     *
     * @return array
     */
    public function getAllConfig(): array
    {
        return $this->config;
    }
}
