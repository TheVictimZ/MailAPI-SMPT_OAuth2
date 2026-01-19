<?php
/**
 * Base Controller
 */

namespace App\Controllers;

use App\Middleware\AuthMiddleware;
use App\Middleware\CsrfMiddleware;

abstract class BaseController
{
    protected AuthMiddleware $authMiddleware;
    protected CsrfMiddleware $csrfMiddleware;

    public function __construct()
    {
        $this->authMiddleware = new AuthMiddleware();
        $this->csrfMiddleware = new CsrfMiddleware();
    }

    /**
     * Require authentication
     */
    protected function requireAuth(): void
    {
        $this->authMiddleware->handle();
    }

    /**
     * Require guest (not authenticated)
     */
    protected function requireGuest(): void
    {
        $this->authMiddleware->guest();
    }

    /**
     * Validate CSRF token
     */
    protected function validateCsrf(): void
    {
        $this->csrfMiddleware->handle();
    }

    /**
     * Render view with layout
     */
    protected function render(string $view, array $data = [], string $layout = 'app'): void
    {
        $data['content'] = $view;
        view("layouts/{$layout}", $data);
    }

    /**
     * Render view without layout
     */
    protected function view(string $view, array $data = []): void
    {
        view($view, $data);
    }

    /**
     * JSON response
     */
    protected function json(array $data, int $code = 200): void
    {
        json_response($data, $code);
    }

    /**
     * Success JSON response
     */
    protected function success(mixed $data = null, string $message = 'Success'): void
    {
        $this->json([
            'success' => true,
            'message' => $message,
            'data' => $data
        ]);
    }

    /**
     * Error JSON response
     */
    protected function error(string $message, int $code = 400, array $errors = []): void
    {
        $this->json([
            'success' => false,
            'message' => $message,
            'errors' => $errors
        ], $code);
    }

    /**
     * Redirect with flash message
     */
    protected function redirectWith(string $path, string $type, string $message): void
    {
        flash($type, $message);
        redirect_to($path);
    }

    /**
     * Redirect back
     */
    protected function back(): void
    {
        $referer = $_SERVER['HTTP_REFERER'] ?? base_url('dashboard');
        redirect($referer);
    }

    /**
     * Get validated input
     */
    protected function input(string $key, mixed $default = null): mixed
    {
        return input($key, $default);
    }

    /**
     * Get all input
     */
    protected function allInput(): array
    {
        return all_input();
    }
}
