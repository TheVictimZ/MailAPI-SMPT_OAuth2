<?php
/**
 * Contact Model
 */

namespace App\Models;

use App\Config\Database;

class Contact
{
    private Database $db;
    protected string $table = 'contacts';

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
     * Get all contacts for user
     */
    public function getAllForUser(int $userId, int $limit = 100, int $offset = 0): array
    {
        return $this->db->fetchAll(
            "SELECT * FROM {$this->table} WHERE user_id = ? ORDER BY name ASC LIMIT ? OFFSET ?",
            [$userId, $limit, $offset]
        );
    }

    /**
     * Search contacts
     */
    public function search(int $userId, string $query): array
    {
        $query = "%{$query}%";
        return $this->db->fetchAll(
            "SELECT * FROM {$this->table} 
             WHERE user_id = ? AND (name LIKE ? OR email LIKE ? OR company LIKE ?)
             ORDER BY name ASC LIMIT 50",
            [$userId, $query, $query, $query]
        );
    }

    /**
     * Get by tag
     */
    public function getByTag(int $userId, string $tag): array
    {
        return $this->db->fetchAll(
            "SELECT * FROM {$this->table} WHERE user_id = ? AND JSON_CONTAINS(tags, ?)",
            [$userId, json_encode($tag)]
        );
    }

    /**
     * Create new contact
     */
    public function create(array $data): int|false
    {
        if (isset($data['tags']) && is_array($data['tags'])) {
            $data['tags'] = json_encode($data['tags']);
        }
        if (isset($data['metadata']) && is_array($data['metadata'])) {
            $data['metadata'] = json_encode($data['metadata']);
        }
        
        return $this->db->insert($this->table, $data);
    }

    /**
     * Update contact
     */
    public function update(int $id, int $userId, array $data): bool
    {
        if (isset($data['tags']) && is_array($data['tags'])) {
            $data['tags'] = json_encode($data['tags']);
        }
        if (isset($data['metadata']) && is_array($data['metadata'])) {
            $data['metadata'] = json_encode($data['metadata']);
        }
        
        return $this->db->update($this->table, $data, 'id = ? AND user_id = ?', [$id, $userId]) > 0;
    }

    /**
     * Delete contact
     */
    public function delete(int $id, int $userId): bool
    {
        return $this->db->delete($this->table, 'id = ? AND user_id = ?', [$id, $userId]) > 0;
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
     * Count contacts for user
     */
    public function countForUser(int $userId): int
    {
        $result = $this->db->fetchOne(
            "SELECT COUNT(*) as count FROM {$this->table} WHERE user_id = ?",
            [$userId]
        );
        return $result['count'] ?? 0;
    }

    /**
     * Import contacts from array
     */
    public function import(int $userId, array $contacts): array
    {
        $imported = 0;
        $failed = 0;

        foreach ($contacts as $contact) {
            $contact['user_id'] = $userId;
            
            if ($this->emailExists($userId, $contact['email'])) {
                $failed++;
                continue;
            }

            if ($this->create($contact)) {
                $imported++;
            } else {
                $failed++;
            }
        }

        return [
            'imported' => $imported,
            'failed' => $failed,
        ];
    }
}
