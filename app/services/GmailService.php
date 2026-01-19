<?php
/**
 * Gmail Service - Gmail API integration
 */

namespace App\Services;

class GmailService
{
    /**
     * Get authorization URL
     */
    public function getAuthUrl(): string
    {
        $params = http_build_query([
            'client_id' => GOOGLE_CLIENT_ID,
            'redirect_uri' => GOOGLE_REDIRECT_URI,
            'response_type' => 'code',
            'scope' => implode(' ', [
                'https://www.googleapis.com/auth/gmail.send',
                'https://www.googleapis.com/auth/gmail.readonly',
                'https://www.googleapis.com/auth/userinfo.email',
                'https://www.googleapis.com/auth/userinfo.profile',
            ]),
            'access_type' => 'offline',
            'prompt' => 'consent',
        ]);

        return 'https://accounts.google.com/o/oauth2/v2/auth?' . $params;
    }

    /**
     * Exchange code for tokens
     */
    public function exchangeCode(string $code): array
    {
        $response = $this->httpPost('https://oauth2.googleapis.com/token', [
            'client_id' => GOOGLE_CLIENT_ID,
            'client_secret' => GOOGLE_CLIENT_SECRET,
            'code' => $code,
            'grant_type' => 'authorization_code',
            'redirect_uri' => GOOGLE_REDIRECT_URI,
        ]);

        if (isset($response['error'])) {
            return [
                'success' => false,
                'error' => $response['error_description'] ?? $response['error'],
            ];
        }

        return [
            'success' => true,
            'access_token' => $response['access_token'],
            'refresh_token' => $response['refresh_token'] ?? null,
            'expires_in' => $response['expires_in'],
        ];
    }

    /**
     * Refresh access token
     */
    public function refreshToken(string $refreshToken): array
    {
        $response = $this->httpPost('https://oauth2.googleapis.com/token', [
            'client_id' => GOOGLE_CLIENT_ID,
            'client_secret' => GOOGLE_CLIENT_SECRET,
            'refresh_token' => $refreshToken,
            'grant_type' => 'refresh_token',
        ]);

        if (isset($response['error'])) {
            return [
                'success' => false,
                'error' => $response['error_description'] ?? $response['error'],
            ];
        }

        return [
            'success' => true,
            'access_token' => $response['access_token'],
            'expires_in' => $response['expires_in'],
        ];
    }

    /**
     * Get user info
     */
    public function getUserInfo(string $accessToken): ?array
    {
        $response = $this->httpGet(
            'https://www.googleapis.com/oauth2/v2/userinfo',
            $accessToken
        );

        return $response['error'] ?? null ? null : $response;
    }

    /**
     * Send email via Gmail API
     */
    public function send(array $options, array $credentials): array
    {
        // Check if token needs refresh
        if ($this->isTokenExpired($credentials)) {
            $refreshed = $this->refreshToken($credentials['refresh_token']);
            if (!$refreshed['success']) {
                return [
                    'success' => false,
                    'error' => 'Failed to refresh access token',
                ];
            }
            $credentials['access_token'] = $refreshed['access_token'];
            // TODO: Update stored credentials
        }

        // Build email message
        $message = $this->buildMessage($options);
        
        // Encode for Gmail API
        $encodedMessage = rtrim(strtr(base64_encode($message), '+/', '-_'), '=');

        // Send via Gmail API
        $response = $this->httpPost(
            'https://www.googleapis.com/gmail/v1/users/me/messages/send',
            ['raw' => $encodedMessage],
            $credentials['access_token'],
            true
        );

        if (isset($response['error'])) {
            return [
                'success' => false,
                'error' => $response['error']['message'] ?? 'Failed to send email',
            ];
        }

        return [
            'success' => true,
            'message_id' => $response['id'] ?? null,
        ];
    }

    /**
     * Build MIME message
     */
    private function buildMessage(array $options): string
    {
        $boundary = uniqid('boundary_');
        
        $headers = [
            'From: ' . ($options['from_name'] ? "\"{$options['from_name']}\" <{$options['from']}>" : $options['from']),
            'To: ' . ($options['to_name'] ? "\"{$options['to_name']}\" <{$options['to']}>" : $options['to']),
            'Subject: =?UTF-8?B?' . base64_encode($options['subject']) . '?=',
            'MIME-Version: 1.0',
            'Content-Type: text/html; charset=UTF-8',
        ];

        return implode("\r\n", $headers) . "\r\n\r\n" . $options['body'];
    }

    /**
     * Check if token is expired
     */
    private function isTokenExpired(array $credentials): bool
    {
        if (!isset($credentials['expires_at'])) {
            return false;
        }
        return time() >= $credentials['expires_at'];
    }

    /**
     * HTTP POST request
     */
    private function httpPost(string $url, array $data, ?string $accessToken = null, bool $json = false): array
    {
        $ch = curl_init($url);
        
        $headers = [];
        if ($accessToken) {
            $headers[] = 'Authorization: Bearer ' . $accessToken;
        }
        
        if ($json) {
            $headers[] = 'Content-Type: application/json';
            $postFields = json_encode($data);
        } else {
            $postFields = http_build_query($data);
        }

        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $postFields,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => $headers,
        ]);

        $response = curl_exec($ch);
        curl_close($ch);

        return json_decode($response, true) ?? [];
    }

    /**
     * HTTP GET request
     */
    private function httpGet(string $url, string $accessToken): array
    {
        $ch = curl_init($url);
        
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $accessToken,
            ],
        ]);

        $response = curl_exec($ch);
        curl_close($ch);

        return json_decode($response, true) ?? [];
    }
}
