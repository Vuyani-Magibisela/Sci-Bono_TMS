<?php

namespace App\Core;

/**
 * Router Class
 *
 * URL routing with regex pattern matching and parameter extraction
 * Handles route registration and dispatching
 */
class Router
{
    /**
     * Registered routes grouped by HTTP method
     *
     * @var array
     */
    private array $routes = [
        'GET' => [],
        'POST' => [],
        'PUT' => [],
        'DELETE' => [],
    ];

    /**
     * Named routes for URL generation
     *
     * @var array
     */
    private array $namedRoutes = [];

    /**
     * Current request
     *
     * @var Request
     */
    private Request $request;

    /**
     * Constructor
     */
    public function __construct()
    {
        $this->request = new Request();
    }

    /**
     * Register a route
     *
     * @param string $method HTTP method (GET, POST, PUT, DELETE)
     * @param string $path Route path (e.g., '/users/{id}')
     * @param mixed $handler Route handler (Controller@method or callable)
     * @param string|null $name Route name (for URL generation)
     * @return void
     */
    public function add(string $method, string $path, $handler, ?string $name = null): void
    {
        $method = strtoupper($method);

        $this->routes[$method][$path] = $handler;

        // Store named route
        if ($name !== null) {
            $this->namedRoutes[$name] = $path;
        }
    }

    /**
     * Register GET route
     *
     * @param string $path Route path
     * @param mixed $handler Route handler
     * @param string|null $name Route name
     * @return void
     */
    public function get(string $path, $handler, ?string $name = null): void
    {
        $this->add('GET', $path, $handler, $name);
    }

    /**
     * Register POST route
     *
     * @param string $path Route path
     * @param mixed $handler Route handler
     * @param string|null $name Route name
     * @return void
     */
    public function post(string $path, $handler, ?string $name = null): void
    {
        $this->add('POST', $path, $handler, $name);
    }

    /**
     * Register PUT route
     *
     * @param string $path Route path
     * @param mixed $handler Route handler
     * @param string|null $name Route name
     * @return void
     */
    public function put(string $path, $handler, ?string $name = null): void
    {
        $this->add('PUT', $path, $handler, $name);
    }

    /**
     * Register DELETE route
     *
     * @param string $path Route path
     * @param mixed $handler Route handler
     * @param string|null $name Route name
     * @return void
     */
    public function delete(string $path, $handler, ?string $name = null): void
    {
        $this->add('DELETE', $path, $handler, $name);
    }

    /**
     * Load routes from configuration
     *
     * @param array $routes Route configuration
     * @return void
     */
    public function loadRoutes(array $routes): void
    {
        // Load public routes
        if (isset($routes['public'])) {
            foreach ($routes['public'] as $method => $methodRoutes) {
                if (is_array($methodRoutes)) {
                    foreach ($methodRoutes as $path => $handler) {
                        $this->add($method, $path, $handler);
                    }
                } else {
                    // Handle 'METHOD:PATH' => 'Handler' format
                    $this->addFromString($method, $methodRoutes);
                }
            }
        }

        // Load authenticated routes (will be implemented with middleware)
        if (isset($routes['auth'])) {
            foreach ($routes['auth'] as $method => $methodRoutes) {
                if (is_array($methodRoutes)) {
                    foreach ($methodRoutes as $path => $handler) {
                        $this->add($method, $path, $handler);
                    }
                }
            }
        }

        // Load admin routes (will be implemented with middleware)
        if (isset($routes['admin'])) {
            foreach ($routes['admin'] as $method => $methodRoutes) {
                if (is_array($methodRoutes)) {
                    foreach ($methodRoutes as $path => $handler) {
                        $this->add($method, $path, $handler);
                    }
                }
            }
        }
    }

    /**
     * Add route from 'METHOD:PATH' string format
     *
     * @param string $methodPath Method and path (e.g., 'GET:/users')
     * @param mixed $handler Route handler
     * @return void
     */
    private function addFromString(string $methodPath, $handler): void
    {
        if (strpos($methodPath, ':') !== false) {
            [$method, $path] = explode(':', $methodPath, 2);
            $this->add($method, $path, $handler);
        }
    }

    /**
     * Dispatch request to matching route
     *
     * @param string $method HTTP method
     * @param string $uri Request URI
     * @return mixed Route handler result
     */
    public function dispatch(string $method, string $uri)
    {
        $method = strtoupper($method);

        // Normalize URI
        $uri = $this->normalizeUri($uri);

        // Get routes for this method
        if (!isset($this->routes[$method])) {
            return false;
        }

        // Try to match route
        foreach ($this->routes[$method] as $routePath => $handler) {
            $pattern = $this->convertPathToRegex($routePath);

            if (preg_match($pattern, $uri, $matches)) {
                // Extract route parameters
                array_shift($matches); // Remove full match
                $params = $matches;

                // Execute handler
                return $this->executeHandler($handler, $params);
            }
        }

        return false;
    }

    /**
     * Normalize URI (remove query string, trailing slash)
     *
     * @param string $uri Request URI
     * @return string
     */
    private function normalizeUri(string $uri): string
    {
        // Remove query string
        if (false !== $pos = strpos($uri, '?')) {
            $uri = substr($uri, 0, $pos);
        }

        // Remove trailing slash (except for root)
        if ($uri !== '/' && substr($uri, -1) === '/') {
            $uri = rtrim($uri, '/');
        }

        return $uri;
    }

    /**
     * Convert route path to regex pattern
     *
     * @param string $path Route path (e.g., '/users/{id}/posts/{slug}')
     * @return string Regex pattern
     */
    private function convertPathToRegex(string $path): string
    {
        // Escape special regex characters
        $pattern = preg_quote($path, '/');

        // Replace parameter placeholders with regex patterns
        $pattern = preg_replace_callback('/\\\\\{(\w+)\\\\\}/', function ($matches) {
            $param = $matches[1];

            // Define parameter patterns
            $patterns = [
                'id' => '([0-9]+)',           // Numeric ID
                'slug' => '([a-z0-9\-]+)',    // Lowercase alphanumeric with hyphens
                'uuid' => '([a-f0-9\-]{36})', // UUID
                'any' => '([^\/]+)',          // Any characters except slash
            ];

            return $patterns[$param] ?? $patterns['any'];
        }, $pattern);

        return '/^' . $pattern . '$/';
    }

    /**
     * Execute route handler
     *
     * @param mixed $handler Route handler (Controller@method or callable)
     * @param array $params Route parameters
     * @return mixed Handler result
     */
    private function executeHandler($handler, array $params = [])
    {
        // If handler is callable, execute directly
        if (is_callable($handler)) {
            return call_user_func_array($handler, $params);
        }

        // If handler is string (Controller@method format)
        if (is_string($handler) && strpos($handler, '@') !== false) {
            [$controllerName, $method] = explode('@', $handler);

            // Build full controller class name
            $controllerClass = "App\\Controllers\\{$controllerName}";

            // Check if controller exists
            if (!class_exists($controllerClass)) {
                throw new \Exception("Controller not found: $controllerClass");
            }

            // Instantiate controller
            $controller = new $controllerClass();

            // Check if method exists
            if (!method_exists($controller, $method)) {
                throw new \Exception("Method not found: {$controllerClass}@{$method}");
            }

            // Call controller method with parameters
            return call_user_func_array([$controller, $method], $params);
        }

        throw new \Exception("Invalid route handler");
    }

    /**
     * Generate URL for named route
     *
     * @param string $name Route name
     * @param array $params Route parameters
     * @return string Generated URL
     */
    public function url(string $name, array $params = []): string
    {
        if (!isset($this->namedRoutes[$name])) {
            throw new \Exception("Named route not found: $name");
        }

        $path = $this->namedRoutes[$name];

        // Replace parameters in path
        foreach ($params as $key => $value) {
            $path = str_replace('{' . $key . '}', $value, $path);
        }

        $baseUrl = rtrim(config('app.url', 'http://localhost'), '/');
        return $baseUrl . $path;
    }

    /**
     * Get all registered routes
     *
     * @return array
     */
    public function getRoutes(): array
    {
        return $this->routes;
    }

    /**
     * Get current request
     *
     * @return Request
     */
    public function getRequest(): Request
    {
        return $this->request;
    }
}
