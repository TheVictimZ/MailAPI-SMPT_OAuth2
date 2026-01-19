<?php
/**
 * CSRF Middleware
 * Protects against Cross-Site Request Forgery
 */

namespace App\Middleware;

class CsrfMiddleware
{
    /**
     * Handle CSRF verification
     */
    public function handle(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $token = $_POST['_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null;
            
            if (!$this->verifyToken($token)) {
                if (is_ajax()) {
                    json_response(['error' => 'CSRF token mismatch'], 403);
                }
                
                flash('error', 'Session expired. Please try again.');
                redirect_to($_SERVER['HTTP_REFERER'] ?? 'login');
            }
        }
    }

    /**
     * Verify CSRF token
     */
    private function verifyToken(?string $token): bool
    {
        if ($token === null) {
            return false;
        }

        if (!isset($_SESSION['csrf_token'])) {
            return false;
        }

        return hash_equals($_SESSION['csrf_token'], $token);
    }

    /**
     * Regenerate CSRF token
     */
    public static function regenerate(): string
    {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        return $_SESSION['csrf_token'];
    }
}
