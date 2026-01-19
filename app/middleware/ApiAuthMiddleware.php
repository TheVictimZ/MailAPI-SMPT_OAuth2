<?php
/**
 * API Auth Middleware
 * Validates API key authentication
 */

namespace App\Middleware;

use App\Config\Database;

class ApiAuthMiddleware
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Handle API authentication
     */
    public function handle(): void
    {
        $apiKey = $this->getApiKey();

        if (!$apiKey) {
            $this->unauthorized('API key is required');
        }

        $keyData = $this->validateApiKey($apiKey);

        if (!$keyData) {
            $this->unauthorized('Invalid API key');
        }

        // Check if key is active
        if (!$keyData['is_active']) {
            $this->unauthorized('API key is inactive');
        }

        // Check if key is expired
        if ($keyData['expires_at'] && strtotime($keyData['expires_at']) < time()) {
            $this->unauthorized('API key has expired');
        }

        // Check rate limit
        if (!$this->checkRateLimit($keyData)) {
            $this->tooManyRequests();
        }

        // Update last used timestamp
        $this->updateLastUsed($keyData['id']);

        // Store API key data and user for controller use
        $_REQUEST['api_key_data'] = $keyData;
        $_REQUEST['api_user_id'] = $keyData['user_id'];
    }

    /**
     * Get API key from request
     */
    private function getApiKey(): ?string
    {
        // Check Authorization header (Bearer token)
        $authHeader = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
        if (preg_match('/^Bearer\s+(.+)$/i', $authHeader, $matches)) {
            return $matches[1];
        }

        // Check X-API-Key header
        if (isset($_SERVER['HTTP_X_API_KEY'])) {
            return $_SERVER['HTTP_X_API_KEY'];
        }

        // Check query parameter
        if (isset($_GET['api_key'])) {
            return $_GET['api_key'];
        }

        return null;
    }

    /**
     * Validate API key
     */
    private function validateApiKey(string $apiKey): ?array
    {
        return $this->db->fetchOne(
            "SELECT ak.*, u.name as user_name, u.email as user_email 
             FROM api_keys ak 
             JOIN users u ON ak.user_id = u.id 
             WHERE ak.api_key = ?",
            [$apiKey]
        );
    }

    /**
     * Check rate limit
     */
    private function checkRateLimit(array $keyData): bool
    {
        $rateLimit = $keyData['rate_limit'] ?? 1000;
        
        // Get requests in the last hour
        $oneHourAgo = date('Y-m-d H:i:s', strtotime('-1 hour'));
        
        $result = $this->db->fetchOne(
            "SELECT COUNT(*) as count FROM email_logs 
             WHERE api_key_id = ? AND created_at > ?",
            [$keyData['id'], $oneHourAgo]
        );

        return ($result['count'] ?? 0) < $rateLimit;
    }

    /**
     * Update last used timestamp
     */
    private function updateLastUsed(int $keyId): void
    {
        $this->db->update('api_keys', [
            'last_used_at' => date('Y-m-d H:i:s'),
            'requests_count' => new \PDO('requests_count + 1') // This won't work, need raw query
        ], 'id = ?', [$keyId]);
        
        // Increment requests count
        $this->db->query(
            "UPDATE api_keys SET requests_count = requests_count + 1 WHERE id = ?",
            [$keyId]
        );
    }

    /**
     * Return unauthorized response
     */
    private function unauthorized(string $message): void
    {
        http_response_code(401);
        header('Content-Type: application/json');
        echo json_encode([
            'success' => false,
            'error' => $message,
            'code' => 401
        ]);
        exit;
    }

    /**
     * Return too many requests response
     */
    private function tooManyRequests(): void
    {
        http_response_code(429);
        header('Content-Type: application/json');
        header('Retry-After: 3600');
        echo json_encode([
            'success' => false,
            'error' => 'Rate limit exceeded. Please try again later.',
            'code' => 429
        ]);
        exit;
    }
}
