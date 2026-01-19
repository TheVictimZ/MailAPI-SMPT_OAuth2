<?php
/**
 * Mail Provider Model
 */

namespace App\Models;

use App\Config\Database;

class MailProvider
{
    private Database $db;
    protected string $table = 'mail_providers';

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
     * Get all providers for user
     */
    public function getAllForUser(int $userId): array
    {
        return $this->db->fetchAll(
            "SELECT * FROM {$this->table} WHERE user_id = ? ORDER BY is_default DESC, created_at DESC",
            [$userId]
        );
    }

    /**
     * Get default provider for user
     */
    public function getDefault(int $userId): ?array
    {
        return $this->db->fetchOne(
            "SELECT * FROM {$this->table} WHERE user_id = ? AND is_default = 1 AND status = 'active'",
            [$userId]
        );
    }

    /**
     * Get providers by type
     */
    public function getByType(int $userId, string $type): array
    {
        return $this->db->fetchAll(
            "SELECT * FROM {$this->table} WHERE user_id = ? AND provider_type = ?",
            [$userId, $type]
        );
    }

    /**
     * Create new provider
     */
    public function create(array $data): int|false
    {
        // Encrypt credentials
        if (isset($data['credentials'])) {
            $data['credentials'] = encrypt(json_encode($data['credentials']));
        }

        return $this->db->insert($this->table, $data);
    }

    /**
     * Update provider
     */
    public function update(int $id, int $userId, array $data): bool
    {
        // Encrypt credentials if present
        if (isset($data['credentials'])) {
            $data['credentials'] = encrypt(json_encode($data['credentials']));
        }

        return $this->db->update($this->table, $data, 'id = ? AND user_id = ?', [$id, $userId]) > 0;
    }

    /**
     * Delete provider
     */
    public function delete(int $id, int $userId): bool
    {
        return $this->db->delete($this->table, 'id = ? AND user_id = ?', [$id, $userId]) > 0;
    }

    /**
     * Set as default provider
     */
    public function setDefault(int $id, int $userId): bool
    {
        // Remove current default
        $this->db->update($this->table, ['is_default' => 0], 'user_id = ? AND is_default = 1', [$userId]);
        
        // Set new default
        return $this->db->update($this->table, ['is_default' => 1], 'id = ? AND user_id = ?', [$id, $userId]) > 0;
    }

    /**
     * Update status
     */
    public function updateStatus(int $id, int $userId, string $status, ?string $errorMessage = null): bool
    {
        $data = ['status' => $status];
        
        if ($status === 'active') {
            $data['last_sync_at'] = date('Y-m-d H:i:s');
        }

        return $this->db->update($this->table, $data, 'id = ? AND user_id = ?', [$id, $userId]) > 0;
    }

    /**
     * Get decrypted credentials
     */
    public function getCredentials(array $provider): ?array
    {
        if (empty($provider['credentials'])) return null;
        
        $decrypted = decrypt($provider['credentials']);
        if ($decrypted === false) return null;
        
        return json_decode($decrypted, true);
    }

    /**
     * Check if email exists for user
     */
    public function emailExists(int $userId, string $email, ?int $exceptId = null): bool
    {
        $sql = "SELECT id FROM {$this->table} WHERE user_id = ? AND email = ?";
        $params = [$userId, $email];
        
        if ($exceptId) {
            $sql .= " AND id != ?";
            $params[] = $exceptId;
        }
        
        return $this->db->fetchOne($sql, $params) !== null;
    }

    /**
     * Count providers for user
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
