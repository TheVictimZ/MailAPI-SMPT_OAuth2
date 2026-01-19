<?php
/**
 * User Model
 */

namespace App\Models;

use App\Config\Database;

class User
{
    private Database $db;
    protected string $table = 'users';

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Find user by ID
     */
    public function find(int $id): ?array
    {
        return $this->db->fetchOne(
            "SELECT * FROM {$this->table} WHERE id = ?",
            [$id]
        );
    }

    /**
     * Find user by email
     */
    public function findByEmail(string $email): ?array
    {
        return $this->db->fetchOne(
            "SELECT * FROM {$this->table} WHERE email = ?",
            [$email]
        );
    }

    /**
     * Find user by UUID
     */
    public function findByUuid(string $uuid): ?array
    {
        return $this->db->fetchOne(
            "SELECT * FROM {$this->table} WHERE uuid = ?",
            [$uuid]
        );
    }

    /**
     * Find user by remember token
     */
    public function findByRememberToken(string $token): ?array
    {
        return $this->db->fetchOne(
            "SELECT * FROM {$this->table} WHERE remember_token = ?",
            [$token]
        );
    }

    /**
     * Create new user
     */
    public function create(array $data): int|false
    {
        $data['uuid'] = uuid();
        $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT);
        $data['created_at'] = date('Y-m-d H:i:s');
        
        $id = $this->db->insert($this->table, $data);
        
        if ($id) {
            // Create default user settings
            $this->db->insert('user_settings', [
                'user_id' => $id,
                'theme' => 'dark',
                'timezone' => 'Asia/Jakarta'
            ]);
        }
        
        return $id;
    }

    /**
     * Update user
     */
    public function update(int $id, array $data): bool
    {
        if (isset($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT);
        }
        
        return $this->db->update($this->table, $data, 'id = ?', [$id]) > 0;
    }

    /**
     * Delete user
     */
    public function delete(int $id): bool
    {
        return $this->db->delete($this->table, 'id = ?', [$id]) > 0;
    }

    /**
     * Verify password
     */
    public function verifyPassword(string $password, string $hash): bool
    {
        return password_verify($password, $hash);
    }

    /**
     * Update remember token
     */
    public function updateRememberToken(int $id, ?string $token): bool
    {
        return $this->db->update($this->table, [
            'remember_token' => $token
        ], 'id = ?', [$id]) > 0;
    }

    /**
     * Update last login
     */
    public function updateLastLogin(int $id): bool
    {
        return $this->db->update($this->table, [
            'updated_at' => date('Y-m-d H:i:s')
        ], 'id = ?', [$id]) > 0;
    }

    /**
     * Get user settings
     */
    public function getSettings(int $userId): ?array
    {
        return $this->db->fetchOne(
            "SELECT * FROM user_settings WHERE user_id = ?",
            [$userId]
        );
    }

    /**
     * Update user settings
     */
    public function updateSettings(int $userId, array $data): bool
    {
        return $this->db->update('user_settings', $data, 'user_id = ?', [$userId]) > 0;
    }

    /**
     * Check if email exists
     */
    public function emailExists(string $email, ?int $exceptId = null): bool
    {
        $sql = "SELECT id FROM {$this->table} WHERE email = ?";
        $params = [$email];
        
        if ($exceptId) {
            $sql .= " AND id != ?";
            $params[] = $exceptId;
        }
        
        return $this->db->fetchOne($sql, $params) !== null;
    }
}
