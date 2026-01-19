<?php
/**
 * Mail Service - Core email sending abstraction
 */

namespace App\Services;

use App\Models\MailProvider;
use App\Models\EmailLog;

class MailService
{
    private MailProvider $providerModel;
    private EmailLog $logModel;

    public function __construct()
    {
        $this->providerModel = new MailProvider();
        $this->logModel = new EmailLog();
    }

    /**
     * Send email using specified or default provider
     */
    public function send(int $userId, array $options): array
    {
        $providerId = $options['provider_id'] ?? null;
        
        // Get provider
        if ($providerId) {
            $provider = $this->providerModel->find($providerId, $userId);
        } else {
            $provider = $this->providerModel->getDefault($userId);
        }

        if (!$provider) {
            return [
                'success' => false,
                'error' => 'No mail provider configured',
            ];
        }

        if ($provider['status'] !== 'active') {
            return [
                'success' => false,
                'error' => 'Mail provider is not active',
            ];
        }

        // Create log entry
        $logId = $this->logModel->create([
            'user_id' => $userId,
            'provider_id' => $provider['id'],
            'template_id' => $options['template_id'] ?? null,
            'api_key_id' => $options['api_key_id'] ?? null,
            'recipient_email' => $options['to'],
            'recipient_name' => $options['to_name'] ?? null,
            'subject' => $options['subject'],
            'body' => $options['body'] ?? null,
            'status' => 'pending',
            'sent_via' => $options['sent_via'] ?? 'web',
        ]);

        // Get appropriate service
        $service = $this->getService($provider);
        
        if (!$service) {
            $this->logModel->updateStatus($logId, 'failed', null, 'Unsupported provider type');
            return [
                'success' => false,
                'error' => 'Unsupported provider type',
            ];
        }

        // Get credentials
        $credentials = $this->providerModel->getCredentials($provider);

        // Attempt to send
        try {
            $result = $service->send([
                'from' => $provider['email'],
                'from_name' => $provider['name'],
                'to' => $options['to'],
                'to_name' => $options['to_name'] ?? null,
                'subject' => $options['subject'],
                'body' => $options['body'],
                'html' => $options['html'] ?? true,
            ], $credentials);

            if ($result['success']) {
                $this->logModel->updateStatus($logId, 'sent', $result['message_id'] ?? null);
                log_activity('email_sent', "Email sent to {$options['to']}");
            } else {
                $this->logModel->updateStatus($logId, 'failed', null, $result['error']);
            }

            return $result;
        } catch (\Exception $e) {
            $error = $e->getMessage();
            $this->logModel->updateStatus($logId, 'failed', null, $error);
            
            return [
                'success' => false,
                'error' => $error,
            ];
        }
    }

    /**
     * Send bulk emails
     */
    public function bulkSend(int $userId, array $recipients, array $options): array
    {
        $results = [
            'total' => count($recipients),
            'sent' => 0,
            'failed' => 0,
            'errors' => [],
        ];

        foreach ($recipients as $recipient) {
            $emailOptions = array_merge($options, [
                'to' => $recipient['email'],
                'to_name' => $recipient['name'] ?? null,
            ]);

            // Process template variables if present
            if (isset($options['body']) && isset($recipient['variables'])) {
                $emailOptions['body'] = $this->processVariables($options['body'], $recipient['variables']);
            }
            if (isset($options['subject']) && isset($recipient['variables'])) {
                $emailOptions['subject'] = $this->processVariables($options['subject'], $recipient['variables']);
            }

            $result = $this->send($userId, $emailOptions);

            if ($result['success']) {
                $results['sent']++;
            } else {
                $results['failed']++;
                $results['errors'][] = [
                    'email' => $recipient['email'],
                    'error' => $result['error'],
                ];
            }
        }

        return $results;
    }

    /**
     * Get appropriate mail service
     */
    private function getService(array $provider): ?object
    {
        switch ($provider['provider_type']) {
            case 'gmail':
                return new GmailService();
            case 'outlook':
                return new OutlookService();
            case 'smtp':
                return new SmtpService();
            default:
                return null;
        }
    }

    /**
     * Process template variables
     */
    private function processVariables(string $content, array $variables): string
    {
        foreach ($variables as $key => $value) {
            $content = str_replace('{{' . $key . '}}', $value, $content);
        }
        return $content;
    }
}
