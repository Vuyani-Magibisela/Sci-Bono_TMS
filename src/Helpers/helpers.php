<?php

/**
 * Global Helper Functions
 *
 * Utility functions available throughout the application
 */

if (!function_exists('env')) {
    /**
     * Get environment variable value
     *
     * @param string $key Environment variable name
     * @param mixed $default Default value if not found
     * @return mixed
     */
    function env(string $key, $default = null)
    {
        return $_ENV[$key] ?? $default;
    }
}

if (!function_exists('config')) {
    /**
     * Get configuration value using dot notation
     *
     * @param string $key Configuration key (e.g., 'app.name', 'database.host')
     * @param mixed $default Default value if not found
     * @return mixed
     */
    function config(string $key, $default = null)
    {
        static $config = null;

        if ($config === null) {
            $config = require ROOT_PATH . '/src/Config/config.php';
        }

        $keys = explode('.', $key);
        $value = $config;

        foreach ($keys as $segment) {
            if (!is_array($value) || !array_key_exists($segment, $value)) {
                return $default;
            }
            $value = $value[$segment];
        }

        return $value;
    }
}

if (!function_exists('dd')) {
    /**
     * Dump and die - dump variable and exit
     *
     * @param mixed ...$vars Variables to dump
     * @return void
     */
    function dd(...$vars)
    {
        echo '<pre>';
        foreach ($vars as $var) {
            var_dump($var);
        }
        echo '</pre>';
        die(1);
    }
}

if (!function_exists('e')) {
    /**
     * Escape HTML entities
     *
     * @param string $value Value to escape
     * @return string
     */
    function e(?string $value): string
    {
        return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8', false);
    }
}

if (!function_exists('csrf_token')) {
    /**
     * Get CSRF token from session
     *
     * @return string
     */
    function csrf_token(): string
    {
        if (!isset($_SESSION['_csrf_token'])) {
            $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_csrf_token'];
    }
}

if (!function_exists('csrf_field')) {
    /**
     * Generate CSRF token hidden input field
     *
     * @return string
     */
    function csrf_field(): string
    {
        $token = csrf_token();
        return '<input type="hidden" name="_csrf_token" value="' . $token . '">';
    }
}

if (!function_exists('old')) {
    /**
     * Get old input value from flash data
     *
     * @param string $key Input name
     * @param mixed $default Default value
     * @return mixed
     */
    function old(string $key, $default = null)
    {
        return $_SESSION['_old_input'][$key] ?? $default;
    }
}

if (!function_exists('redirect')) {
    /**
     * Create redirect response
     *
     * @param string $url URL to redirect to
     * @return void
     */
    function redirect(string $url): void
    {
        header("Location: $url");
        exit;
    }
}

if (!function_exists('back')) {
    /**
     * Redirect to previous page
     *
     * @return void
     */
    function back(): void
    {
        $referer = $_SERVER['HTTP_REFERER'] ?? '/';
        redirect($referer);
    }
}

if (!function_exists('asset')) {
    /**
     * Generate asset URL
     *
     * @param string $path Asset path (e.g., 'css/main.css')
     * @return string
     */
    function asset(string $path): string
    {
        $baseUrl = rtrim(config('app.url', 'http://localhost'), '/');
        $path = ltrim($path, '/');
        return "$baseUrl/assets/$path";
    }
}

if (!function_exists('url')) {
    /**
     * Generate full URL
     *
     * @param string $path Path (e.g., '/users/profile')
     * @return string
     */
    function url(string $path = ''): string
    {
        $baseUrl = rtrim(config('app.url', 'http://localhost'), '/');
        $path = '/' . ltrim($path, '/');
        return "$baseUrl$path";
    }
}

if (!function_exists('now')) {
    /**
     * Get current timestamp
     *
     * @param string $format Date format (default: Y-m-d H:i:s)
     * @return string
     */
    function now(string $format = 'Y-m-d H:i:s'): string
    {
        return date($format);
    }
}

if (!function_exists('formatBytes')) {
    /**
     * Format bytes to human-readable size
     *
     * @param int $bytes Number of bytes
     * @param int $precision Decimal precision
     * @return string
     */
    function formatBytes(int $bytes, int $precision = 2): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];

        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }

        return round($bytes, $precision) . ' ' . $units[$i];
    }
}

if (!function_exists('str_slug')) {
    /**
     * Generate URL-friendly slug from string
     *
     * @param string $string Input string
     * @param string $separator Separator character
     * @return string
     */
    function str_slug(string $string, string $separator = '-'): string
    {
        $string = mb_strtolower($string);
        $string = preg_replace('/[^a-z0-9]+/', $separator, $string);
        $string = trim($string, $separator);
        return $string;
    }
}

if (!function_exists('str_limit')) {
    /**
     * Limit string length
     *
     * @param string $string Input string
     * @param int $limit Character limit
     * @param string $end Ending string
     * @return string
     */
    function str_limit(string $string, int $limit = 100, string $end = '...'): string
    {
        if (mb_strlen($string) <= $limit) {
            return $string;
        }

        return mb_substr($string, 0, $limit) . $end;
    }
}

if (!function_exists('array_get')) {
    /**
     * Get value from array using dot notation
     *
     * @param array $array Input array
     * @param string $key Key in dot notation
     * @param mixed $default Default value
     * @return mixed
     */
    function array_get(array $array, string $key, $default = null)
    {
        $keys = explode('.', $key);
        $value = $array;

        foreach ($keys as $segment) {
            if (!is_array($value) || !array_key_exists($segment, $value)) {
                return $default;
            }
            $value = $value[$segment];
        }

        return $value;
    }
}

if (!function_exists('view_path')) {
    /**
     * Get full path to view file
     *
     * @param string $view View name (e.g., 'home/index' or 'layouts/main')
     * @return string
     */
    function view_path(string $view): string
    {
        $view = str_replace('.', '/', $view);
        return ROOT_PATH . '/src/Views/' . $view . '.php';
    }
}

if (!function_exists('storage_path')) {
    /**
     * Get full path to storage directory
     *
     * @param string $path Path within storage directory
     * @return string
     */
    function storage_path(string $path = ''): string
    {
        $path = ltrim($path, '/');
        return ROOT_PATH . '/storage/' . $path;
    }
}

if (!function_exists('log_message')) {
    /**
     * Log message to file
     *
     * @param string $message Log message
     * @param string $level Log level (debug, info, warning, error)
     * @return void
     */
    function log_message(string $message, string $level = 'info'): void
    {
        $logFile = storage_path('logs/app.log');
        $timestamp = now();
        $logEntry = "[$timestamp] $level: $message" . PHP_EOL;

        @file_put_contents($logFile, $logEntry, FILE_APPEND);
    }
}

if (!function_exists('auth')) {
    /**
     * Get Auth instance from Application
     *
     * @return \App\Core\Auth
     */
    function auth(): \App\Core\Auth
    {
        static $auth = null;

        if ($auth === null) {
            $app = \App\Core\Application::getInstance();
            $session = $app->getSession();
            $db = $app->getDatabase();
            $auth = new \App\Core\Auth($session, $db);
        }

        return $auth;
    }
}
