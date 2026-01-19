<?php
/**
 * Auth Middleware
 * Protects routes that require authentication
 */

namespace App\Middleware;

class AuthMiddleware
{
    /**
     * Handle authentication check
     */
    public function handle(): void
    {
        if (!$this->isAuthenticated()) {
            if (is_ajax()) {
                json_response(['error' => 'Unauthorized'], 401);
            }
            
            // Store intended URL
            $_SESSION['intended_url'] = $_SERVER['REQUEST_URI'];
            
            flash('warning', 'Please login to continue.');
            redirect_to('login');
        }
    }

    /**
     * Check if user is authenticated
     */
    private function isAuthenticated(): bool
    {
        // Check session
        if (isset($_SESSION['user_id'])) {
            return true;
        }

        // Check remember me cookie
        if (isset($_COOKIE['remember_token'])) {
            return $this->authenticateFromCookie();
        }

        return false;
    }

    /**
     * Authenticate from remember me cookie
     */
    private function authenticateFromCookie(): bool
    {
        $token = $_COOKIE['remember_token'];
        
        $db = \App\Config\Database::getInstance();
        $user = $db->fetchOne(
            "SELECT * FROM users WHERE remember_token = ?",
            [$token]
        );

        if ($user) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_data'] = $user;
            return true;
        }

        // Invalid token, clear cookie
        setcookie('remember_token', '', time() - 3600, '/');
        return false;
    }

    /**
     * Check if user is a guest (not authenticated)
     */
    public function guest(): void
    {
        if (isset($_SESSION['user_id'])) {
            redirect_to('dashboard');
        }
    }
}
