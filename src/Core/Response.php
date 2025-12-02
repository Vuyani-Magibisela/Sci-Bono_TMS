<?php

namespace App\Core;

/**
 * Response Class
 *
 * HTTP response handling and content rendering
 * Provides methods for sending responses (JSON, HTML, redirects)
 */
class Response
{
    /**
     * HTTP status code
     *
     * @var int
     */
    private int $statusCode = 200;

    /**
     * Response headers
     *
     * @var array
     */
    private array $headers = [];

    /**
     * Response content
     *
     * @var string
     */
    private string $content = '';

    /**
     * Set HTTP status code
     *
     * @param int $code HTTP status code
     * @return self
     */
    public function setStatusCode(int $code): self
    {
        $this->statusCode = $code;
        return $this;
    }

    /**
     * Set response header
     *
     * @param string $name Header name
     * @param string $value Header value
     * @return self
     */
    public function setHeader(string $name, string $value): self
    {
        $this->headers[$name] = $value;
        return $this;
    }

    /**
     * Set content
     *
     * @param string $content Response content
     * @return self
     */
    public function setContent(string $content): self
    {
        $this->content = $content;
        return $this;
    }

    /**
     * Send JSON response
     *
     * @param mixed $data Data to encode as JSON
     * @param int $statusCode HTTP status code
     * @return void
     */
    public function json($data, int $statusCode = 200): void
    {
        $this->setStatusCode($statusCode);
        $this->setHeader('Content-Type', 'application/json; charset=utf-8');
        $this->setContent(json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
        $this->send();
    }

    /**
     * Send success JSON response
     *
     * @param mixed $data Response data
     * @param string|null $message Success message
     * @param array $meta Additional metadata
     * @return void
     */
    public function success($data, ?string $message = null, array $meta = []): void
    {
        $response = [
            'success' => true,
            'data' => $data,
        ];

        if ($message !== null) {
            $response['message'] = $message;
        }

        if (!empty($meta)) {
            $response['meta'] = $meta;
        }

        $this->json($response);
    }

    /**
     * Send error JSON response
     *
     * @param string $message Error message
     * @param string|null $code Error code
     * @param int $statusCode HTTP status code
     * @param array $details Additional error details
     * @return void
     */
    public function error(string $message, ?string $code = null, int $statusCode = 400, array $details = []): void
    {
        $response = [
            'success' => false,
            'error' => [
                'message' => $message,
            ],
        ];

        if ($code !== null) {
            $response['error']['code'] = $code;
        }

        if (!empty($details)) {
            $response['error']['details'] = $details;
        }

        $this->json($response, $statusCode);
    }

    /**
     * Render PHP view template
     *
     * @param string $viewPath View file path (e.g., 'home/index')
     * @param array $data Data to pass to view
     * @param string|null $layout Layout file (null for no layout)
     * @return void
     */
    public function view(string $viewPath, array $data = [], ?string $layout = 'layouts/main'): void
    {
        // Extract data array to variables
        extract($data);

        // Start output buffering
        ob_start();

        // Include the view file
        $viewFile = view_path($viewPath);

        if (!file_exists($viewFile)) {
            throw new \Exception("View not found: $viewPath (looked in: $viewFile)");
        }

        include $viewFile;

        // Get view content
        $content = ob_get_clean();

        // If layout is specified, wrap content in layout
        if ($layout !== null) {
            $layoutFile = view_path($layout);

            if (!file_exists($layoutFile)) {
                throw new \Exception("Layout not found: $layout (looked in: $layoutFile)");
            }

            // Start output buffering again for layout
            ob_start();
            include $layoutFile;
            $content = ob_get_clean();
        }

        // Set content and send
        $this->setHeader('Content-Type', 'text/html; charset=utf-8');
        $this->setContent($content);
        $this->send();
    }

    /**
     * Redirect to URL
     *
     * @param string $url URL to redirect to (relative paths will be converted to full URLs)
     * @param int $statusCode HTTP status code (302 = temporary, 301 = permanent)
     * @return void
     */
    public function redirect(string $url, int $statusCode = 302): void
    {
        // Convert relative paths to full URLs
        if (strpos($url, 'http://') !== 0 && strpos($url, 'https://') !== 0) {
            $url = url($url);
        }

        $this->setStatusCode($statusCode);
        $this->setHeader('Location', $url);
        $this->send();
        exit;
    }

    /**
     * Redirect back to previous page
     *
     * @return void
     */
    public function back(): void
    {
        $referer = $_SERVER['HTTP_REFERER'] ?? '/';
        $this->redirect($referer);
    }

    /**
     * Send plain text response
     *
     * @param string $content Text content
     * @param int $statusCode HTTP status code
     * @return void
     */
    public function text(string $content, int $statusCode = 200): void
    {
        $this->setStatusCode($statusCode);
        $this->setHeader('Content-Type', 'text/plain; charset=utf-8');
        $this->setContent($content);
        $this->send();
    }

    /**
     * Send HTML response
     *
     * @param string $content HTML content
     * @param int $statusCode HTTP status code
     * @return void
     */
    public function html(string $content, int $statusCode = 200): void
    {
        $this->setStatusCode($statusCode);
        $this->setHeader('Content-Type', 'text/html; charset=utf-8');
        $this->setContent($content);
        $this->send();
    }

    /**
     * Send file download response
     *
     * @param string $filePath Path to file
     * @param string|null $downloadName Download filename (null = use original name)
     * @return void
     */
    public function download(string $filePath, ?string $downloadName = null): void
    {
        if (!file_exists($filePath)) {
            throw new \Exception("File not found: $filePath");
        }

        $filename = $downloadName ?? basename($filePath);
        $mimeType = mime_content_type($filePath) ?: 'application/octet-stream';

        $this->setHeader('Content-Type', $mimeType);
        $this->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"');
        $this->setHeader('Content-Length', (string) filesize($filePath));
        $this->setHeader('Cache-Control', 'must-revalidate');

        // Send headers
        $this->sendHeaders();

        // Read and output file
        readfile($filePath);
        exit;
    }

    /**
     * Send 404 Not Found response
     *
     * @param string $message Error message
     * @return void
     */
    public function notFound(string $message = 'Page not found'): void
    {
        $this->setStatusCode(404);

        // If AJAX request, return JSON
        if ($this->isAjaxRequest()) {
            $this->error($message, 'NOT_FOUND', 404);
        } else {
            // Otherwise, show HTML error page
            $this->setHeader('Content-Type', 'text/html; charset=utf-8');
            $content = $this->render404Page($message);
            $this->setContent($content);
            $this->send();
        }
    }

    /**
     * Send 500 Internal Server Error response
     *
     * @param string $message Error message
     * @return void
     */
    public function serverError(string $message = 'Internal server error'): void
    {
        $this->setStatusCode(500);

        // If AJAX request, return JSON
        if ($this->isAjaxRequest()) {
            $this->error($message, 'SERVER_ERROR', 500);
        } else {
            // Otherwise, show HTML error page
            $this->setHeader('Content-Type', 'text/html; charset=utf-8');
            $content = $this->render500Page($message);
            $this->setContent($content);
            $this->send();
        }
    }

    /**
     * Send headers and content
     *
     * @return void
     */
    public function send(): void
    {
        // Send HTTP status code
        http_response_code($this->statusCode);

        // Send headers
        $this->sendHeaders();

        // Send content
        echo $this->content;
    }

    /**
     * Send headers only
     *
     * @return void
     */
    private function sendHeaders(): void
    {
        foreach ($this->headers as $name => $value) {
            header("$name: $value");
        }
    }

    /**
     * Check if request is AJAX
     *
     * @return bool
     */
    private function isAjaxRequest(): bool
    {
        return isset($_SERVER['HTTP_X_REQUESTED_WITH']) &&
               strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }

    /**
     * Render 404 error page
     *
     * @param string $message Error message
     * @return string
     */
    private function render404Page(string $message): string
    {
        return <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Page Not Found</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; background: #f8f9fa; color: #1a2332; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
        .error-container { text-align: center; max-width: 600px; padding: 2rem; }
        .error-code { font-size: 8rem; font-weight: 700; color: #00b5e2; margin-bottom: 1rem; }
        .error-message { font-size: 1.5rem; color: #1a2332; margin-bottom: 1rem; }
        .error-description { color: #6c757d; margin-bottom: 2rem; }
        .btn { display: inline-block; padding: 0.75rem 1.5rem; background: #00b5e2; color: white; text-decoration: none; border-radius: 4px; transition: background 0.3s; }
        .btn:hover { background: #0099c7; }
    </style>
</head>
<body>
    <div class="error-container">
        <div class="error-code">404</div>
        <h1 class="error-message">Page Not Found</h1>
        <p class="error-description">{$message}</p>
        <a href="/" class="btn">Go Home</a>
    </div>
</body>
</html>
HTML;
    }

    /**
     * Render 500 error page
     *
     * @param string $message Error message
     * @return string
     */
    private function render500Page(string $message): string
    {
        // In debug mode, show detailed error
        $debug = config('app.debug', false);
        $details = $debug ? "<p class='error-description'>{$message}</p>" : '';

        return <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>500 - Server Error</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; background: #f8f9fa; color: #1a2332; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
        .error-container { text-align: center; max-width: 600px; padding: 2rem; }
        .error-code { font-size: 8rem; font-weight: 700; color: #ff6b35; margin-bottom: 1rem; }
        .error-message { font-size: 1.5rem; color: #1a2332; margin-bottom: 1rem; }
        .error-description { color: #6c757d; margin-bottom: 2rem; font-size: 0.9rem; }
        .btn { display: inline-block; padding: 0.75rem 1.5rem; background: #ff6b35; color: white; text-decoration: none; border-radius: 4px; transition: background 0.3s; }
        .btn:hover { background: #e55a2b; }
    </style>
</head>
<body>
    <div class="error-container">
        <div class="error-code">500</div>
        <h1 class="error-message">Internal Server Error</h1>
        {$details}
        <a href="/" class="btn">Go Home</a>
    </div>
</body>
</html>
HTML;
    }
    /**
     * Get session instance
     *
     * @return Session
     */
    public function session(): Session
    {
        return Application::getInstance()->getSession();
    }
}
