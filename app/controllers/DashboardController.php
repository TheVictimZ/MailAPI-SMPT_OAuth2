<?php
/**
 * Dashboard Controller
 */

namespace App\Controllers;

use App\Config\Database;

class DashboardController extends BaseController
{
    private Database $db;

    public function __construct()
    {
        parent::__construct();
        $this->db = Database::getInstance();
    }

    /**
     * Show dashboard
     */
    public function index(): void
    {
        $this->requireAuth();

        $userId = user_id();

        // Get email statistics
        $stats = $this->getEmailStats($userId);
        
        // Get recent activity
        $recentActivity = $this->getRecentActivity($userId);
        
        // Get chart data
        $chartData = $this->getChartData($userId);
        
        // Get providers status
        $providers = $this->getProviders($userId);

        $this->render('dashboard/index', [
            'title' => 'Dashboard',
            'stats' => $stats,
            'recentActivity' => $recentActivity,
            'chartData' => $chartData,
            'providers' => $providers,
        ]);
    }

    /**
     * Get email statistics
     */
    private function getEmailStats(int $userId): array
    {
        // Total emails sent
        $totalSent = $this->db->fetchOne(
            "SELECT COUNT(*) as count FROM email_logs WHERE user_id = ? AND status = 'sent'",
            [$userId]
        )['count'] ?? 0;

        // Total failed
        $totalFailed = $this->db->fetchOne(
            "SELECT COUNT(*) as count FROM email_logs WHERE user_id = ? AND status = 'failed'",
            [$userId]
        )['count'] ?? 0;

        // Total pending
        $totalPending = $this->db->fetchOne(
            "SELECT COUNT(*) as count FROM email_logs WHERE user_id = ? AND status = 'pending'",
            [$userId]
        )['count'] ?? 0;

        // Sent today
        $sentToday = $this->db->fetchOne(
            "SELECT COUNT(*) as count FROM email_logs WHERE user_id = ? AND status = 'sent' AND DATE(sent_at) = CURDATE()",
            [$userId]
        )['count'] ?? 0;

        // Calculate success rate
        $total = $totalSent + $totalFailed;
        $successRate = $total > 0 ? round(($totalSent / $total) * 100, 1) : 0;

        return [
            'total_sent' => $totalSent,
            'total_failed' => $totalFailed,
            'total_pending' => $totalPending,
            'sent_today' => $sentToday,
            'success_rate' => $successRate,
        ];
    }

    /**
     * Get recent activity
     */
    private function getRecentActivity(int $userId, int $limit = 10): array
    {
        return $this->db->fetchAll(
            "SELECT * FROM activity_logs WHERE user_id = ? ORDER BY created_at DESC LIMIT ?",
            [$userId, $limit]
        );
    }

    /**
     * Get chart data for last 7 days
     */
    private function getChartData(int $userId): array
    {
        $labels = [];
        $sent = [];
        $failed = [];

        // Get data for last 7 days
        for ($i = 6; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-{$i} days"));
            $labels[] = date('M d', strtotime($date));

            $sentCount = $this->db->fetchOne(
                "SELECT COUNT(*) as count FROM email_logs WHERE user_id = ? AND status = 'sent' AND DATE(sent_at) = ?",
                [$userId, $date]
            )['count'] ?? 0;

            $failedCount = $this->db->fetchOne(
                "SELECT COUNT(*) as count FROM email_logs WHERE user_id = ? AND status = 'failed' AND DATE(created_at) = ?",
                [$userId, $date]
            )['count'] ?? 0;

            $sent[] = $sentCount;
            $failed[] = $failedCount;
        }

        return [
            'labels' => $labels,
            'sent' => $sent,
            'failed' => $failed,
        ];
    }

    /**
     * Get mail providers
     */
    private function getProviders(int $userId): array
    {
        return $this->db->fetchAll(
            "SELECT * FROM mail_providers WHERE user_id = ? ORDER BY is_default DESC, created_at DESC",
            [$userId]
        );
    }

    /**
     * Get stats as JSON (for AJAX refresh)
     */
    public function getStats(): void
    {
        $this->requireAuth();
        
        $stats = $this->getEmailStats(user_id());
        $chartData = $this->getChartData(user_id());
        
        $this->json([
            'success' => true,
            'stats' => $stats,
            'chart' => $chartData,
        ]);
    }
}
