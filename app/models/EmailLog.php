<?php
/**
 * Email Log Model
 */

namespace App\Models;

use App\Config\Database;

class EmailLog
{
    private Database $db;
    protected string $table = 'email_logs';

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
            "SELECT el.*, mp.name as provider_name, et.name as template_name 
             FROM {$this->table} el
             LEFT JOIN mail_providers mp ON el.provider_id = mp.id
             LEFT JOIN email_templates et ON el.template_id = et.id
             WHERE el.id = ? AND el.user_id = ?",
            [$id, $userId]
        );
    }

    /**
     * Get all logs for user with pagination
     */
    public function getAllForUser(int $userId, int $limit = 50, int $offset = 0): array
    {
        return $this->db->fetchAll(
            "SELECT el.*, mp.name as provider_name, et.name as template_name 
             FROM {$this->table} el
             LEFT JOIN mail_providers mp ON el.provider_id = mp.id
             LEFT JOIN email_templates et ON el.template_id = et.id
             WHERE el.user_id = ? 
             ORDER BY el.created_at DESC 
             LIMIT ? OFFSET ?",
            [$userId, $limit, $offset]
        );
    }

    /**
     * Get logs by status
     */
    public function getByStatus(int $userId, string $status, int $limit = 50): array
    {
        return $this->db->fetchAll(
            "SELECT * FROM {$this->table} WHERE user_id = ? AND status = ? ORDER BY created_at DESC LIMIT ?",
            [$userId, $status, $limit]
        );
    }

    /**
     * Create new log entry
     */
    public function create(array $data): int|false
    {
        return $this->db->insert($this->table, $data);
    }

    /**
     * Update log status
     */
    public function updateStatus(int $id, string $status, ?string $messageId = null, ?string $errorMessage = null): bool
    {
        $data = ['status' => $status];
        
        if ($status === 'sent') {
            $data['sent_at'] = date('Y-m-d H:i:s');
        }
        
        if ($messageId) {
            $data['message_id'] = $messageId;
        }
        
        if ($errorMessage) {
            $data['error_message'] = $errorMessage;
        }

        return $this->db->update($this->table, $data, 'id = ?', [$id]) > 0;
    }

    /**
     * Get statistics for user
     */
    public function getStats(int $userId): array
    {
        $sent = $this->db->fetchOne(
            "SELECT COUNT(*) as count FROM {$this->table} WHERE user_id = ? AND status = 'sent'",
            [$userId]
        )['count'] ?? 0;

        $failed = $this->db->fetchOne(
            "SELECT COUNT(*) as count FROM {$this->table} WHERE user_id = ? AND status = 'failed'",
            [$userId]
        )['count'] ?? 0;

        $pending = $this->db->fetchOne(
            "SELECT COUNT(*) as count FROM {$this->table} WHERE user_id = ? AND status = 'pending'",
            [$userId]
        )['count'] ?? 0;

        return [
            'sent' => $sent,
            'failed' => $failed,
            'pending' => $pending,
            'total' => $sent + $failed + $pending,
        ];
    }

    /**
     * Count for user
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
