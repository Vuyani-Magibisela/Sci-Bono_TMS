<?php

namespace App\Controllers;

use App\Core\Validator;
use App\Services\AuthService;
use App\Repositories\UserRepository;
use App\Core\Auth;

/**
 * Authentication Controller
 *
 * Handles HTTP requests for authentication operations.
 * Thin controller - validates input, calls service, handles response.
 */
class AuthController extends Controller
{
    private AuthService $authService;
    private Auth $auth;

    public function __construct()
    {
        parent::__construct();

        // Manual dependency injection (until we have DI container)
        $userRepository = new UserRepository($this->db());
        $this->auth = new Auth($this->session(), $this->db());
        $this->authService = new AuthService(
            $userRepository,
            $this->session(),
            $this->auth,
            $this->request
        );
    }

    /**
     * Show login form
     */
    public function showLoginForm(): void
    {
        // Redirect if already logged in
        if ($this->auth->check()) {
            $this->redirect(url('/dashboard'));
            return;
        }

        $this->view('auth/login', ['title' => 'Login']);
    }

    /**
     * Handle login request
     */
    public function login(): void
    {
        // 1. Validate input
        $validator = new Validator($this->all(), [
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if ($validator->fails()) {
            $this->session()->flash('errors', $validator->errors());
            $this->session()->flashInput($this->all());
            $this->back();
            return;
        }

        // 2. Attempt login via service
        $result = $this->authService->login(
            $this->input('email'),
            $this->input('password')
        );

        // 3. Handle result
        if (!$result['success']) {
            $this->session()->error($result['message']);
            $this->session()->flashInput(['email' => $this->input('email')]);
            $this->back();
            return;
        }

        // 4. Success - redirect to intended URL or dashboard
        $this->session()->success('Welcome back, ' . $result['user']['first_name'] . '!');

        $intendedUrl = $this->session()->get('intended_url', '/dashboard');
        $this->session()->remove('intended_url');
        
        // Ensure intended URL is properly formatted
        if (strpos($intendedUrl, 'http') !== 0) {
            $intendedUrl = url($intendedUrl);
        }
        
        $this->redirect($intendedUrl);
    }

    /**
     * Show registration form
     */
    public function showRegisterForm(): void
    {
        // Redirect if already logged in
        if ($this->auth->check()) {
            $this->redirect(url('/dashboard'));
            return;
        }

        $this->view('auth/register', ['title' => 'Register']);
    }

    /**
     * Handle registration request
     */
    public function register(): void
    {
        // Validate with comprehensive rules
        $validator = new Validator($this->all(), [
            'first_name' => 'required|alpha|min:2|max:100',
            'last_name' => 'required|alpha|min:2|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|password',
            'password_confirmation' => 'required|same:password',
            'phone' => 'min:10|max:20'
        ]);

        if ($validator->fails()) {
            $this->session()->flash('errors', $validator->errors());
            // Don't flash passwords back
            $this->session()->flashInput($this->except(['password', 'password_confirmation']));
            $this->back();
            return;
        }

        // Attempt registration via service
        $result = $this->authService->register($this->all());

        if ($result['success']) {
            $this->session()->success($result['message']);
            $this->redirect(url('/auth/login'));
        } else {
            $this->session()->error($result['message']);
            $this->session()->flashInput($this->except(['password', 'password_confirmation']));
            $this->back();
        }
    }

    /**
     * Handle logout request
     */
    public function logout(): void
    {
        $this->authService->logout();
        $this->session()->success('You have been logged out successfully.');
        $this->redirect(url('/'));
    }

    /**
     * Show forgot password form
     */
    public function showForgotPasswordForm(): void
    {
        // Redirect if already logged in
        if ($this->auth->check()) {
            $this->redirect('/dashboard');
            return;
        }

        $this->view('auth/forgot-password', ['title' => 'Forgot Password']);
    }

    /**
     * Handle forgot password request
     */
    public function forgotPassword(): void
    {
        // Validate email
        $validator = new Validator($this->all(), [
            'email' => 'required|email'
        ]);

        if ($validator->fails()) {
            $this->session()->flash('errors', $validator->errors());
            $this->session()->flashInput($this->all());
            $this->back();
            return;
        }

        // Request password reset
        $result = $this->authService->requestPasswordReset($this->input('email'));

        // Always show success message (security best practice)
        $this->session()->success($result['message']);
        $this->back();
    }

    /**
     * Show reset password form (with token)
     */
    public function showResetPasswordForm(): void
    {
        $token = $this->input('token');

        if (!$token) {
            $this->session()->error('Invalid password reset link.');
            $this->redirect('/auth/forgot-password');
            return;
        }

        $this->view('auth/reset-password', [
            'title' => 'Reset Password',
            'token' => $token
        ]);
    }

    /**
     * Handle reset password request
     */
    public function resetPassword(): void
    {
        // Validate input
        $validator = new Validator($this->all(), [
            'token' => 'required',
            'password' => 'required|min:8|password',
            'password_confirmation' => 'required|same:password'
        ]);

        if ($validator->fails()) {
            $this->session()->flash('errors', $validator->errors());
            $this->back();
            return;
        }

        // Reset password via service
        $result = $this->authService->resetPassword(
            $this->input('token'),
            $this->input('password')
        );

        if ($result['success']) {
            $this->session()->success($result['message']);
            $this->redirect('/auth/login');
        } else {
            $this->session()->error($result['message']);
            $this->back();
        }
    }

    /**
     * Handle email verification (future feature)
     */
    public function verifyEmail(): void
    {
        $token = $this->input('token');

        if (!$token) {
            $this->session()->error('Invalid verification link.');
            $this->redirect('/');
            return;
        }

        $result = $this->authService->verifyEmail($token);

        if ($result['success']) {
            $this->session()->success($result['message']);
            $this->redirect('/auth/login');
        } else {
            $this->session()->error($result['message']);
            $this->redirect('/');
        }
    }
}
