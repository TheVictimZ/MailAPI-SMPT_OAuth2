<?php
/**
 * Outlook Service - Microsoft Graph API integration
 */

namespace App\Services;

class OutlookService
{
    private string $baseUrl = 'https://graph.microsoft.com/v1.0';
    private string $authUrl = 'https://login.microsoftonline.com';

    /**
     * Get authorization URL
     */
    public function getAuthUrl(): string
    {
        $params = http_build_query([
            'client_id' => MICROSOFT_CLIENT_ID,
            'redirect_uri' => MICROSOFT_REDIRECT_URI,
            'response_type' => 'code',
            'scope' => implode(' ', [
                'openid',
                'profile',
                'email',
                'offline_access',
                'Mail.Send',
                'Mail.Read',
            ]),
            'response_mode' => 'query',
        ]);

        $tenant = MICROSOFT_TENANT_ID;
        return "{$this->authUrl}/{$tenant}/oauth2/v2.0/authorize?{$params}";
    }

    /**
     * Exchange code for tokens
     */
    public function exchangeCode(string $code): array
    {
        $tenant = MICROSOFT_TENANT_ID;
        $response = $this->httpPost("{$this->authUrl}/{$tenant}/oauth2/v2.0/token", [
            'client_id' => MICROSOFT_CLIENT_ID,
            'client_secret' => MICROSOFT_CLIENT_SECRET,
            'code' => $code,
            'grant_type' => 'authorization_code',
            'redirect_uri' => MICROSOFT_REDIRECT_URI,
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
        $tenant = MICROSOFT_TENANT_ID;
        $response = $this->httpPost("{$this->authUrl}/{$tenant}/oauth2/v2.0/token", [
            'client_id' => MICROSOFT_CLIENT_ID,
            'client_secret' => MICROSOFT_CLIENT_SECRET,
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
            'refresh_token' => $response['refresh_token'] ?? $refreshToken,
            'expires_in' => $response['expires_in'],
        ];
    }

    /**
     * Get user info
     */
    public function getUserInfo(string $accessToken): ?array
    {
        $response = $this->httpGet("{$this->baseUrl}/me", $accessToken);
        return $response['error'] ?? null ? null : $response;
    }

    /**
     * Send email via Microsoft Graph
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
        }

        // Build message payload
        $message = [
            'message' => [
                'subject' => $options['subject'],
                'body' => [
                    'contentType' => ($options['html'] ?? true) ? 'HTML' : 'Text',
                    'content' => $options['body'],
                ],
                'toRecipients' => [
                    [
                        'emailAddress' => [
                            'address' => $options['to'],
                            'name' => $options['to_name'] ?? '',
                        ],
                    ],
                ],
            ],
            'saveToSentItems' => true,
        ];

        // Send via Graph API
        $response = $this->httpPost(
            "{$this->baseUrl}/me/sendMail",
            $message,
            $credentials['access_token'],
            true
        );

        // SendMail returns 202 Accepted with no body on success
        if (empty($response) || !isset($response['error'])) {
            return [
                'success' => true,
                'message_id' => uniqid('outlook_'),
            ];
        }

        return [
            'success' => false,
            'error' => $response['error']['message'] ?? 'Failed to send email',
        ];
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
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        // 202 Accepted with empty body is success for sendMail
        if ($httpCode === 202 && empty($response)) {
            return [];
        }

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
