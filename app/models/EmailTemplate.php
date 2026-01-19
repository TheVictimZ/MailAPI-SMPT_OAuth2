<?php
/**
 * Email Template Model
 */

namespace App\Models;

use App\Config\Database;

class EmailTemplate
{
    private Database $db;
    protected string $table = 'email_templates';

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
     * Get all templates for user
     */
    public function getAllForUser(int $userId): array
    {
        return $this->db->fetchAll(
            "SELECT * FROM {$this->table} WHERE user_id = ? ORDER BY created_at DESC",
            [$userId]
        );
    }

    /**
     * Get by category
     */
    public function getByCategory(int $userId, string $category): array
    {
        return $this->db->fetchAll(
            "SELECT * FROM {$this->table} WHERE user_id = ? AND category = ? AND is_active = 1",
            [$userId, $category]
        );
    }

    /**
     * Get active templates only
     */
    public function getActive(int $userId): array
    {
        return $this->db->fetchAll(
            "SELECT * FROM {$this->table} WHERE user_id = ? AND is_active = 1 ORDER BY name",
            [$userId]
        );
    }

    /**
     * Create new template
     */
    public function create(array $data): int|false
    {
        if (isset($data['variables']) && is_array($data['variables'])) {
            $data['variables'] = json_encode($data['variables']);
        }
        
        return $this->db->insert($this->table, $data);
    }

    /**
     * Update template
     */
    public function update(int $id, int $userId, array $data): bool
    {
        if (isset($data['variables']) && is_array($data['variables'])) {
            $data['variables'] = json_encode($data['variables']);
        }
        
        return $this->db->update($this->table, $data, 'id = ? AND user_id = ?', [$id, $userId]) > 0;
    }

    /**
     * Delete template
     */
    public function delete(int $id, int $userId): bool
    {
        return $this->db->delete($this->table, 'id = ? AND user_id = ?', [$id, $userId]) > 0;
    }

    /**
     * Extract variables from template body
     */
    public function extractVariables(string $body): array
    {
        preg_match_all('/\{\{(\w+)\}\}/', $body, $matches);
        return array_unique($matches[1] ?? []);
    }

    /**
     * Render template with variables
     */
    public function render(string $body, array $variables): string
    {
        foreach ($variables as $key => $value) {
            $body = str_replace('{{' . $key . '}}', $value, $body);
        }
        return $body;
    }

    /**
     * Count templates for user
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
