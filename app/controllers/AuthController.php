<?php
/**
 * Authentication Controller
 */

namespace App\Controllers;

use App\Models\User;
use App\Helpers\Validator;

class AuthController extends BaseController
{
    private User $userModel;

    public function __construct()
    {
        parent::__construct();
        $this->userModel = new User();
    }

    /**
     * Show login page
     */
    public function showLogin(): void
    {
        $this->requireGuest();
        $this->view('auth/login', [
            'title' => 'Login'
        ]);
    }

    /**
     * Handle login
     */
    public function login(): void
    {
        $this->requireGuest();
        $this->validateCsrf();

        $email = $this->input('email');
        $password = $this->input('password');
        $remember = $this->input('remember') === 'on';

        // Validate input
        $validator = new Validator(['email' => $email, 'password' => $password]);
        $validator->required('email')->email('email');
        $validator->required('password');

        if ($validator->fails()) {
            set_old_input(['email' => $email]);
            $validator->storeErrors();
            $this->redirectWith('login', 'error', $validator->firstError());
            return;
        }

        // Find user
        $user = $this->userModel->findByEmail($email);

        if (!$user || !$this->userModel->verifyPassword($password, $user['password'])) {
            set_old_input(['email' => $email]);
            $this->redirectWith('login', 'error', 'Invalid email or password.');
            return;
        }

        // Login user
        $this->authenticate($user, $remember);

        // Log activity
        log_activity('login', 'User logged in');

        // Redirect to intended URL or dashboard
        $intendedUrl = $_SESSION['intended_url'] ?? null;
        unset($_SESSION['intended_url']);

        flash('success', 'Welcome back, ' . $user['name'] . '!');
        redirect($intendedUrl ?? base_url('dashboard'));
    }

    /**
     * Show register page
     */
    public function showRegister(): void
    {
        $this->requireGuest();
        $this->view('auth/register', [
            'title' => 'Create Account'
        ]);
    }

    /**
     * Handle registration
     */
    public function register(): void
    {
        $this->requireGuest();
        $this->validateCsrf();

        $data = [
            'name' => $this->input('name'),
            'email' => $this->input('email'),
            'password' => $this->input('password'),
            'password_confirmation' => $this->input('password_confirmation'),
        ];

        // Validate input
        $validator = new Validator($data);
        $validator
            ->required('name')->min('name', 2)->max('name', 100)
            ->required('email')->email('email')->unique('email', 'users')
            ->required('password')->min('password', 8)
            ->required('password_confirmation')->match('password_confirmation', 'password', 'Passwords do not match.');

        if ($validator->fails()) {
            set_old_input(['name' => $data['name'], 'email' => $data['email']]);
            $validator->storeErrors();
            $this->redirectWith('register', 'error', $validator->firstError());
            return;
        }

        // Create user
        $userId = $this->userModel->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
        ]);

        if (!$userId) {
            $this->redirectWith('register', 'error', 'Failed to create account. Please try again.');
            return;
        }

        // Log user in
        $user = $this->userModel->find($userId);
        $this->authenticate($user);

        // Log activity
        log_activity('register', 'User registered');

        flash('success', 'Welcome to ' . APP_NAME . '! Your account has been created.');
        redirect_to('dashboard');
    }

    /**
     * Logout
     */
    public function logout(): void
    {
        if (auth()) {
            log_activity('logout', 'User logged out');
        }

        // Clear remember token
        if (isset($_SESSION['user_id'])) {
            $this->userModel->updateRememberToken($_SESSION['user_id'], null);
        }

        // Destroy session
        session_destroy();

        // Clear remember cookie
        if (isset($_COOKIE['remember_token'])) {
            setcookie('remember_token', '', time() - 3600, '/');
        }

        flash('info', 'You have been logged out.');
        redirect_to('login');
    }

    /**
     * Show forgot password page
     */
    public function showForgotPassword(): void
    {
        $this->requireGuest();
        $this->view('auth/forgot-password', [
            'title' => 'Forgot Password'
        ]);
    }

    /**
     * Handle forgot password request
     */
    public function forgotPassword(): void
    {
        $this->requireGuest();
        $this->validateCsrf();

        $email = $this->input('email');

        $validator = new Validator(['email' => $email]);
        $validator->required('email')->email('email');

        if ($validator->fails()) {
            set_old_input(['email' => $email]);
            $this->redirectWith('forgot-password', 'error', $validator->firstError());
            return;
        }

        $user = $this->userModel->findByEmail($email);

        // Always show success message to prevent email enumeration
        flash('success', 'If an account with that email exists, we have sent a password reset link.');
        redirect_to('forgot-password');
    }

    /**
     * Google OAuth callback
     */
    public function googleCallback(): void
    {
        // TODO: Implement Google OAuth callback
        flash('info', 'Google OAuth integration coming soon.');
        redirect_to('login');
    }

    /**
     * Microsoft OAuth callback
     */
    public function microsoftCallback(): void
    {
        // TODO: Implement Microsoft OAuth callback
        flash('info', 'Microsoft OAuth integration coming soon.');
        redirect_to('login');
    }

    /**
     * Authenticate user
     */
    private function authenticate(array $user, bool $remember = false): void
    {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_data'] = $user;

        // Update last login
        $this->userModel->updateLastLogin($user['id']);

        // Set remember cookie
        if ($remember) {
            $token = random_string(64);
            $this->userModel->updateRememberToken($user['id'], $token);
            setcookie('remember_token', $token, time() + (86400 * 30), '/'); // 30 days
        }
    }
}
