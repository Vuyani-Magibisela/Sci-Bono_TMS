<?php

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Core\Application;

/**
 * Base Controller
 *
 * Parent class for all controllers
 * Provides common functionality and helper methods
 */
abstract class Controller
{
    /**
     * Request instance
     *
     * @var Request
     */
    protected Request $request;

    /**
     * Response instance
     *
     * @var Response
     */
    protected Response $response;

    /**
     * Application instance
     *
     * @var Application
     */
    protected Application $app;

    /**
     * Constructor
     */
    public function __construct()
    {
        $this->app = Application::getInstance();
        $this->request = $this->app->getRequest();
        $this->response = $this->app->getResponse();
    }

    /**
     * Render view template
     *
     * @param string $path View path (e.g., 'home/index')
     * @param array $data Data to pass to view
     * @param string|null $layout Layout template (null for no layout)
     * @return void
     */
    protected function view(string $path, array $data = [], ?string $layout = 'layouts/main'): void
    {
        $this->response->view($path, $data, $layout);
    }

    /**
     * Send JSON response
     *
     * @param mixed $data Response data
     * @param int $statusCode HTTP status code
     * @return void
     */
    protected function json($data, int $statusCode = 200): void
    {
        $this->response->json($data, $statusCode);
    }

    /**
     * Send success JSON response
     *
     * @param mixed $data Response data
     * @param string|null $message Success message
     * @param array $meta Additional metadata
     * @return void
     */
    protected function success($data, ?string $message = null, array $meta = []): void
    {
        $this->response->success($data, $message, $meta);
    }

    /**
     * Send error JSON response
     *
     * @param string $message Error message
     * @param string|null $code Error code
     * @param int $statusCode HTTP status code
     * @param array $details Error details
     * @return void
     */
    protected function error(string $message, ?string $code = null, int $statusCode = 400, array $details = []): void
    {
        $this->response->error($message, $code, $statusCode, $details);
    }

    /**
     * Redirect to URL
     *
     * @param string $url Destination URL
     * @param int $statusCode HTTP status code
     * @return void
     */
    protected function redirect(string $url, int $statusCode = 302): void
    {
        $this->response->redirect($url, $statusCode);
    }

    /**
     * Redirect back to previous page
     *
     * @return void
     */
    protected function back(): void
    {
        $this->response->back();
    }

    /**
     * Get database instance
     *
     * @return \App\Core\Database
     */
    protected function db()
    {
        return $this->app->getDatabase();
    }

    /**
     * Get session instance
     *
     * @return \App\Core\Session
     */
    protected function session()
    {
        return $this->app->getSession();
    }

    /**
     * Get input value from request
     *
     * @param string $key Input key
     * @param mixed $default Default value
     * @return mixed
     */
    protected function input(string $key, $default = null)
    {
        return $this->request->input($key, $default);
    }

    /**
     * Get all input data
     *
     * @return array
     */
    protected function all(): array
    {
        return $this->request->all();
    }

    /**
     * Check if request is AJAX
     *
     * @return bool
     */
    protected function isAjax(): bool
    {
        return $this->request->isAjax();
    }

    /**
     * Check if request is POST
     *
     * @return bool
     */
    protected function isPost(): bool
    {
        return $this->request->isPost();
    }

    /**
     * Get configuration value
     *
     * @param string $key Configuration key
     * @param mixed $default Default value
     * @return mixed
     */
    protected function config(string $key, $default = null)
    {
        return $this->app->getConfig($key, $default);
    }
}
