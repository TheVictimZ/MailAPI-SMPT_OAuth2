<?php
/**
 * API Controller - RESTful API endpoints
 */

namespace App\Controllers;

use App\Models\EmailTemplate;
use App\Models\EmailLog;
use App\Services\MailService;

class ApiController extends BaseController
{
    private MailService $mailService;
    private EmailTemplate $templateModel;
    private EmailLog $logModel;

    public function __construct()
    {
        parent::__construct();
        $this->mailService = new MailService();
        $this->templateModel = new EmailTemplate();
        $this->logModel = new EmailLog();
    }

    /**
     * Get user ID from API request
     */
    private function getUserId(): int
    {
        return $_REQUEST['api_user_id'] ?? 0;
    }

    /**
     * Get API key ID from request
     */
    private function getApiKeyId(): ?int
    {
        return $_REQUEST['api_key_data']['id'] ?? null;
    }

    /**
     * Send single email
     * POST /api/v1/send
     */
    public function send(): void
    {
        $input = json_decode(file_get_contents('php://input'), true) ?? [];

        // Validate required fields
        if (empty($input['to']) || empty($input['subject']) || empty($input['body'])) {
            $this->json([
                'success' => false,
                'error' => 'Missing required fields: to, subject, body',
            ], 422);
            return;
        }

        // Validate email
        if (!filter_var($input['to'], FILTER_VALIDATE_EMAIL)) {
            $this->json([
                'success' => false,
                'error' => 'Invalid email address',
            ], 422);
            return;
        }

        // Process template if provided
        $body = $input['body'];
        $subject = $input['subject'];

        if (!empty($input['template_id'])) {
            $template = $this->templateModel->find((int)$input['template_id'], $this->getUserId());
            if ($template) {
                $body = $template['body'];
                $subject = $template['subject'];
                
                // Apply variables
                if (!empty($input['variables'])) {
                    $body = $this->templateModel->render($body, $input['variables']);
                    $subject = $this->templateModel->render($subject, $input['variables']);
                }
            }
        }

        $result = $this->mailService->send($this->getUserId(), [
            'to' => $input['to'],
            'to_name' => $input['to_name'] ?? null,
            'subject' => $subject,
            'body' => $body,
            'provider_id' => $input['provider_id'] ?? null,
            'template_id' => $input['template_id'] ?? null,
            'api_key_id' => $this->getApiKeyId(),
            'sent_via' => 'api',
        ]);

        $this->json([
            'success' => $result['success'],
            'message' => $result['success'] ? 'Email sent successfully' : null,
            'message_id' => $result['message_id'] ?? null,
            'error' => $result['error'] ?? null,
        ], $result['success'] ? 200 : 400);
    }

    /**
     * Send bulk emails
     * POST /api/v1/bulk-send
     */
    public function bulkSend(): void
    {
        $input = json_decode(file_get_contents('php://input'), true) ?? [];

        if (empty($input['recipients']) || !is_array($input['recipients'])) {
            $this->json([
                'success' => false,
                'error' => 'Missing or invalid recipients array',
            ], 422);
            return;
        }

        if (empty($input['subject']) || empty($input['body'])) {
            $this->json([
                'success' => false,
                'error' => 'Missing required fields: subject, body',
            ], 422);
            return;
        }

        // Limit bulk size
        if (count($input['recipients']) > 100) {
            $this->json([
                'success' => false,
                'error' => 'Maximum 100 recipients per request',
            ], 422);
            return;
        }

        $result = $this->mailService->bulkSend($this->getUserId(), $input['recipients'], [
            'subject' => $input['subject'],
            'body' => $input['body'],
            'provider_id' => $input['provider_id'] ?? null,
            'template_id' => $input['template_id'] ?? null,
            'api_key_id' => $this->getApiKeyId(),
            'sent_via' => 'api',
        ]);

        $this->json([
            'success' => true,
            'total' => $result['total'],
            'sent' => $result['sent'],
            'failed' => $result['failed'],
            'errors' => $result['errors'],
        ]);
    }

    /**
     * Get email status
     * GET /api/v1/status/{id}
     */
    public function status(string $id): void
    {
        $log = $this->logModel->find((int)$id, $this->getUserId());

        if (!$log) {
            $this->json([
                'success' => false,
                'error' => 'Email not found',
            ], 404);
            return;
        }

        $this->json([
            'success' => true,
            'data' => [
                'id' => $log['id'],
                'status' => $log['status'],
                'recipient' => $log['recipient_email'],
                'subject' => $log['subject'],
                'sent_at' => $log['sent_at'],
                'error' => $log['error_message'],
            ],
        ]);
    }

    /**
     * List templates
     * GET /api/v1/templates
     */
    public function templates(): void
    {
        $templates = $this->templateModel->getActive($this->getUserId());

        $data = array_map(function ($t) {
            return [
                'id' => $t['id'],
                'name' => $t['name'],
                'subject' => $t['subject'],
                'variables' => json_decode($t['variables'], true) ?? [],
                'category' => $t['category'],
            ];
        }, $templates);

        $this->json([
            'success' => true,
            'data' => $data,
        ]);
    }

    /**
     * Get email logs
     * GET /api/v1/logs
     */
    public function logs(): void
    {
        $limit = min((int)($_GET['limit'] ?? 50), 100);
        $offset = (int)($_GET['offset'] ?? 0);

        $logs = $this->logModel->getAllForUser($this->getUserId(), $limit, $offset);

        $data = array_map(function ($log) {
            return [
                'id' => $log['id'],
                'recipient' => $log['recipient_email'],
                'subject' => $log['subject'],
                'status' => $log['status'],
                'sent_at' => $log['sent_at'],
                'created_at' => $log['created_at'],
            ];
        }, $logs);

        $this->json([
            'success' => true,
            'data' => $data,
            'pagination' => [
                'limit' => $limit,
                'offset' => $offset,
            ],
        ]);
    }
}
