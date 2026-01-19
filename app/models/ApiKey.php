<?php
/**
 * API Key Model
 */

namespace App\Models;

use App\Config\Database;

class ApiKey
{
    private Database $db;
    protected string $table = 'api_keys';

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Find by ID (with user isolation)
     */
    public function find(int $id, int $userId): ?array
    {
        return $this->db->fetchOne(
            "SELECT * FROM {$this->table} WHERE id = ? AND user_id = ?",
            [$id, $userId]
        );
    }

    /**
     * Find by API key
     */
    public function findByKey(string $apiKey): ?array
    {
        return $this->db->fetchOne(
            "SELECT * FROM {$this->table} WHERE api_key = ?",
            [$apiKey]
        );
    }

    /**
     * Get all keys for user
     */
    public function getAllForUser(int $userId): array
    {
        return $this->db->fetchAll(
            "SELECT * FROM {$this->table} WHERE user_id = ? ORDER BY created_at DESC",
            [$userId]
        );
    }

    /**
     * Generate new API key
     */
    public function generate(int $userId, array $data): array|false
    {
        $apiKey = $this->generateKey();
        $secretKey = $this->generateSecret();

        $id = $this->db->insert($this->table, [
            'user_id' => $userId,
            'name' => $data['name'],
            'api_key' => $apiKey,
            'secret_key' => encrypt($secretKey),
            'permissions' => json_encode($data['permissions'] ?? ['send']),
            'rate_limit' => $data['rate_limit'] ?? 1000,
            'expires_at' => $data['expires_at'] ?? null,
        ]);

        if (!$id) return false;

        return [
            'id' => $id,
            'api_key' => $apiKey,
            'secret_key' => $secretKey, // Only shown once!
        ];
    }

    /**
     * Regenerate API key
     */
    public function regenerate(int $id, int $userId): array|false
    {
        $apiKey = $this->generateKey();
        $secretKey = $this->generateSecret();

        $updated = $this->db->update($this->table, [
            'api_key' => $apiKey,
            'secret_key' => encrypt($secretKey),
        ], 'id = ? AND user_id = ?', [$id, $userId]);

        if (!$updated) return false;

        return [
            'api_key' => $apiKey,
            'secret_key' => $secretKey,
        ];
    }

    /**
     * Update API key
     */
    public function update(int $id, int $userId, array $data): bool
    {
        if (isset($data['permissions']) && is_array($data['permissions'])) {
            $data['permissions'] = json_encode($data['permissions']);
        }
        
        return $this->db->update($this->table, $data, 'id = ? AND user_id = ?', [$id, $userId]) > 0;
    }

    /**
     * Delete API key
     */
    public function delete(int $id, int $userId): bool
    {
        return $this->db->delete($this->table, 'id = ? AND user_id = ?', [$id, $userId]) > 0;
    }

    /**
     * Toggle active status
     */
    public function toggleActive(int $id, int $userId): bool
    {
        $key = $this->find($id, $userId);
        if (!$key) return false;

        return $this->db->update($this->table, [
            'is_active' => !$key['is_active']
        ], 'id = ? AND user_id = ?', [$id, $userId]) > 0;
    }

    /**
     * Update last used
     */
    public function updateLastUsed(int $id): bool
    {
        return $this->db->query(
            "UPDATE {$this->table} SET last_used_at = NOW(), requests_count = requests_count + 1 WHERE id = ?",
            [$id]
        ) !== false;
    }

    /**
     * Generate random API key
     */
    private function generateKey(): string
    {
        return 'ms_' . bin2hex(random_bytes(24));
    }

    /**
     * Generate random secret key
     */
    private function generateSecret(): string
    {
        return 'sk_' . bin2hex(random_bytes(32));
    }

    /**
     * Count keys for user
     */
    public function countForUser(int $userId): int
    {
        $result = $this->db->fetchOne(
            "SELECT COUNT(*) as count FROM {$this->table} WHERE user_id = ?",
            [$userId]
        );
        return $result['count'] ?? 0;
    }
}
