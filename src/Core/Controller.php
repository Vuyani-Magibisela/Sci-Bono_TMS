<?php

namespace App\Core;

/**
 * Base Controller Class
 *
 * Provides common functionality for all controllers
 */
abstract class Controller
{
    protected Application $app;
    protected Request $request;
    protected Response $response;
    protected Session $session;
    protected Auth $auth;

    public function __construct()
    {
        $this->app = Application::getInstance();
        $this->request = $this->app->getRequest();
        $this->response = $this->app->getResponse();
        $this->session = $this->app->getSession();
        $this->auth = new Auth($this->session, $this->app->getDatabase());
    }

    /**
     * Get application instance
     */
    protected function app(): Application
    {
        return $this->app;
    }

    /**
     * Get request instance
     */
    protected function request(): Request
    {
        return $this->request;
    }

    /**
     * Get response instance
     */
    protected function response(): Response
    {
        return $this->response;
    }

    /**
     * Get session instance
     */
    protected function session(): Session
    {
        return $this->session;
    }

    /**
     * Get auth instance
     */
    protected function auth(): Auth
    {
        return $this->auth;
    }

    /**
     * Render a view
     *
     * @param string $view View name (e.g., 'home/index')
     * @param array $data Data to pass to the view
     * @param string|null $layout Layout to use (default: 'layouts/main')
     * @return void
     */
    protected function view(string $view, array $data = [], ?string $layout = 'layouts/main'): void
    {
        $this->response->view($view, $data, $layout);
    }

    /**
     * Send JSON response
     *
     * @param mixed $data Data to encode as JSON
     * @param int $statusCode HTTP status code
     * @return void
     */
    protected function json($data, int $statusCode = 200): void
    {
        $this->response->json($data, $statusCode);
    }

    /**
     * Redirect to a URL
     *
     * @param string $url URL to redirect to
     * @param int $statusCode HTTP status code (default: 302)
     * @return void
     */
    protected function redirect(string $url, int $statusCode = 302): void
    {
        $this->response->redirect($url, $statusCode);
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
     * Validate request data
     *
     * @param array $rules Validation rules
     * @param array $messages Custom error messages
     * @return array Validated data
     */
    protected function validate(array $rules, array $messages = []): array
    {
        $validator = new Validator($this->request->all(), $rules, $messages);

        if ($validator->fails()) {
            $this->session->setFlash('errors', $validator->errors());
            $this->session->setFlash('old_input', $this->request->all());
            $this->redirect($this->request->getHeader('Referer') ?? '/');
            exit;
        }

        return $validator->validated();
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
     * Check if request method is POST
     *
     * @return bool
     */
    protected function isPost(): bool
    {
        return $this->request->getMethod() === 'POST';
    }

    /**
     * Check if request method is GET
     *
     * @return bool
     */
    protected function isGet(): bool
    {
        return $this->request->getMethod() === 'GET';
    }

    /**
     * Authorize user action
     *
     * @param string|array $roles Required roles
     * @param string $message Error message
     * @return void
     */
    protected function authorize($roles, string $message = 'Unauthorized action'): void
    {
        if (!$this->auth->hasRole($roles)) {
            if ($this->isAjax()) {
                $this->json([
                    'success' => false,
                    'message' => $message
                ], 403);
            } else {
                $this->session->error($message);
                $this->redirect('/');
            }
            exit;
        }
    }

    /**
     * Require authentication
     *
     * @param string $redirectTo Redirect URL if not authenticated
     * @return void
     */
    protected function requireAuth(string $redirectTo = '/auth/login'): void
    {
        if (!$this->auth->check()) {
            if ($this->isAjax()) {
                $this->json([
                    'success' => false,
                    'message' => 'Authentication required'
                ], 401);
            } else {
                $this->session->error('Please login to continue');
                $this->redirect($redirectTo);
            }
            exit;
        }
    }
}
