<?php

namespace App\Core;

/**
 * Request Class
 *
 * HTTP request abstraction and input handling
 * Provides safe access to request data
 */
class Request
{
    /**
     * Request method
     *
     * @var string
     */
    private string $method;

    /**
     * Request URI
     *
     * @var string
     */
    private string $uri;

    /**
     * Request headers
     *
     * @var array
     */
    private array $headers;

    /**
     * GET parameters
     *
     * @var array
     */
    private array $get;

    /**
     * POST parameters
     *
     * @var array
     */
    private array $post;

    /**
     * Cached JSON body
     *
     * @var array|null
     */
    private ?array $jsonBody = null;

    /**
     * Uploaded files
     *
     * @var array
     */
    private array $files;

    /**
     * Server parameters
     *
     * @var array
     */
    private array $server;

    /**
     * Constructor
     */
    public function __construct()
    {
        $this->method = $this->determineMethod();
        $this->uri = $this->determineUri();
        $this->headers = $this->getHeaders();
        $this->get = $_GET ?? [];
        $this->post = $_POST ?? [];
        $this->files = $_FILES ?? [];
        $this->server = $_SERVER ?? [];
    }

    /**
     * Determine HTTP method (support method override)
     *
     * @return string
     */
    private function determineMethod(): string
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

        // Support _method override for PUT, DELETE via POST
        if ($method === 'POST' && isset($_POST['_method'])) {
            $method = strtoupper($_POST['_method']);
        }

        return strtoupper($method);
    }

    /**
     * Determine request URI
     *
     * @return string
     */
    private function determineUri(): string
    {
        $uri = $_SERVER['REQUEST_URI'] ?? '/';

        // Remove query string
        if (false !== $pos = strpos($uri, '?')) {
            $uri = substr($uri, 0, $pos);
        }

        // Remove base path (for subdirectory installations)
        $scriptName = dirname($_SERVER['SCRIPT_NAME'] ?? '');
        if ($scriptName && $scriptName !== '/' && strpos($uri, $scriptName) === 0) {
            $uri = substr($uri, strlen($scriptName));
        }

        // Ensure URI starts with /
        if (empty($uri) || $uri[0] !== '/') {
            $uri = '/' . $uri;
        }

        // Remove trailing slash (except for root)
        if ($uri !== '/' && substr($uri, -1) === '/') {
            $uri = rtrim($uri, '/');
        }

        // URL decode
        $uri = urldecode($uri);

        return $uri;
    }

    /**
     * Get HTTP method
     *
     * @return string
     */
    public function getMethod(): string
    {
        return $this->method;
    }

    /**
     * Get request URI
     *
     * @return string
     */
    public function getUri(): string
    {
        return $this->uri;
    }

    /**
     * Get all request headers
     *
     * @return array
     */
    private function getHeaders(): array
    {
        if (function_exists('getallheaders')) {
            return getallheaders() ?: [];
        }

        $headers = [];
        foreach ($_SERVER as $name => $value) {
            if (substr($name, 0, 5) === 'HTTP_') {
                $header = str_replace(' ', '-', ucwords(strtolower(str_replace('_', ' ', substr($name, 5)))));
                $headers[$header] = $value;
            }
        }

        return $headers;
    }

    /**
     * Get specific header
     *
     * @param string $name Header name
     * @param mixed $default Default value
     * @return mixed
     */
    public function getHeader(string $name, $default = null)
    {
        return $this->headers[$name] ?? $default;
    }

    /**
     * Get GET parameter
     *
     * @param string $key Parameter name
     * @param mixed $default Default value
     * @return mixed
     */
    public function get(string $key, $default = null)
    {
        return $this->get[$key] ?? $default;
    }

    /**
     * Get POST parameter
     *
     * @param string $key Parameter name
     * @param mixed $default Default value
     * @return mixed
     */
    public function post(string $key, $default = null)
    {
        return $this->post[$key] ?? $default;
    }

    /**
     * Get input parameter (GET, POST, or JSON body)
     *
     * @param string $key Parameter name
     * @param mixed $default Default value
     * @return mixed
     */
    public function input(string $key, $default = null)
    {
        // Check POST, then GET, then JSON body
        if (isset($this->post[$key])) {
            return $this->post[$key];
        }

        if (isset($this->get[$key])) {
            return $this->get[$key];
        }

        // Check JSON body for JSON requests
        if ($this->isJson()) {
            $jsonBody = $this->getJsonBody();
            if (isset($jsonBody[$key])) {
                return $jsonBody[$key];
            }
        }

        return $default;
    }

    /**
     * Get all input data (GET + POST merged)
     *
     * @return array
     */
    public function all(): array
    {
        // For JSON requests, merge JSON body data
        if ($this->isJson()) {
            return array_merge($this->get, $this->post, $this->getJsonBody());
        }

        return array_merge($this->get, $this->post);
    }

    /**
     * Get only specified keys from input
     *
     * @param array $keys Keys to retrieve
     * @return array
     */
    public function only(array $keys): array
    {
        $result = [];
        foreach ($keys as $key) {
            if ($this->has($key)) {
                $result[$key] = $this->input($key);
            }
        }
        return $result;
    }

    /**
     * Get all input except specified keys
     *
     * @param array $keys Keys to exclude
     * @return array
     */
    public function except(array $keys): array
    {
        $all = $this->all();
        foreach ($keys as $key) {
            unset($all[$key]);
        }
        return $all;
    }

    /**
     * Check if input key exists
     *
     * @param string $key Parameter name
     * @return bool
     */
    public function has(string $key): bool
    {
        return isset($this->post[$key]) || isset($this->get[$key]);
    }

    /**
     * Get uploaded file
     *
     * @param string $key File input name
     * @return array|null
     */
    public function file(string $key): ?array
    {
        return $this->files[$key] ?? null;
    }

    /**
     * Check if file was uploaded
     *
     * @param string $key File input name
     * @return bool
     */
    public function hasFile(string $key): bool
    {
        return isset($this->files[$key]) &&
               $this->files[$key]['error'] === UPLOAD_ERR_OK;
    }

    /**
     * Get client IP address
     *
     * @return string
     */
    public function getIp(): string
    {
        // Check for proxy headers
        $headers = [
            'HTTP_X_FORWARDED_FOR',
            'HTTP_CLIENT_IP',
            'HTTP_X_REAL_IP',
            'REMOTE_ADDR',
        ];

        foreach ($headers as $header) {
            if (!empty($this->server[$header])) {
                $ip = $this->server[$header];

                // Handle multiple IPs (from proxy chain)
                if (strpos($ip, ',') !== false) {
                    $ips = explode(',', $ip);
                    $ip = trim($ips[0]);
                }

                // Validate IP address
                if (filter_var($ip, FILTER_VALIDATE_IP)) {
                    return $ip;
                }
            }
        }

        return '0.0.0.0';
    }

    /**
     * Get user agent string
     *
     * @return string
     */
    public function getUserAgent(): string
    {
        return $this->server['HTTP_USER_AGENT'] ?? '';
    }

    /**
     * Check if request method is GET
     *
     * @return bool
     */
    public function isGet(): bool
    {
        return $this->method === 'GET';
    }

    /**
     * Check if request method is POST
     *
     * @return bool
     */
    public function isPost(): bool
    {
        return $this->method === 'POST';
    }

    /**
     * Check if request method is PUT
     *
     * @return bool
     */
    public function isPut(): bool
    {
        return $this->method === 'PUT';
    }

    /**
     * Check if request method is DELETE
     *
     * @return bool
     */
    public function isDelete(): bool
    {
        return $this->method === 'DELETE';
    }

    /**
     * Check if request is AJAX
     *
     * @return bool
     */
    public function isAjax(): bool
    {
        return (isset($this->server['HTTP_X_REQUESTED_WITH']) &&
                strtolower($this->server['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest');
    }

    /**
     * Check if request is JSON
     *
     * @return bool
     */
    public function isJson(): bool
    {
        return str_contains($this->getHeader('Content-Type', ''), 'application/json');
    }

    /**
     * Get request body for JSON requests
     *
     * @return array
     */
    public function getJsonBody(): array
    {
        // Cache the JSON body since php://input can only be read once
        if ($this->jsonBody === null) {
            $body = file_get_contents('php://input');
            $this->jsonBody = json_decode($body, true) ?? [];
        }

        return $this->jsonBody;
    }

    /**
     * Get full URL
     *
     * @return string
     */
    public function getUrl(): string
    {
        $scheme = $this->isSecure() ? 'https' : 'http';
        $host = $this->server['HTTP_HOST'] ?? 'localhost';
        return "$scheme://$host{$this->uri}";
    }

    /**
     * Check if request is secure (HTTPS)
     *
     * @return bool
     */
    public function isSecure(): bool
    {
        return (!empty($this->server['HTTPS']) && $this->server['HTTPS'] !== 'off') ||
               (!empty($this->server['HTTP_X_FORWARDED_PROTO']) && $this->server['HTTP_X_FORWARDED_PROTO'] === 'https');
    }

    /**
     * Get referer URL
     *
     * @param string|null $default Default value
     * @return string|null
     */
    public function getReferer(?string $default = null): ?string
    {
        return $this->server['HTTP_REFERER'] ?? $default;
    }
}
