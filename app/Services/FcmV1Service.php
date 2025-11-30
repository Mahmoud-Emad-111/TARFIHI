<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class FcmV1Service
{
    protected $serviceAccount;
    protected $projectId;
    protected $tokenUri;
    protected $clientEmail;
    protected $privateKey;

    public function __construct()
    {
        $json = env('FIREBASE_SERVICE_ACCOUNT_JSON');
        $path = env('FIREBASE_SERVICE_ACCOUNT_PATH');

        if ($json) {
            $this->serviceAccount = json_decode($json, true);
        } elseif ($path && file_exists($path)) {
            $this->serviceAccount = json_decode(file_get_contents($path), true);
        } else {
            $this->serviceAccount = null;
        }

        if ($this->serviceAccount) {
            $this->projectId = $this->serviceAccount['project_id'] ?? null;
            $this->tokenUri = $this->serviceAccount['token_uri'] ?? 'https://oauth2.googleapis.com/token';
            $this->clientEmail = $this->serviceAccount['client_email'] ?? null;
            $this->privateKey = $this->serviceAccount['private_key'] ?? null;
        }
    }

    /**
     * Get OAuth2 access token using JWT assertion (service account)
     * Cached for the token lifetime.
     * @return array ['success'=>bool,'token'=>string|null,'expires_in'=>int|null,'error'=>string|null]
     */
    public function getAccessToken()
    {
        if (! $this->serviceAccount || ! $this->privateKey || ! $this->clientEmail) {
            return ['success' => false, 'token' => null, 'error' => 'Service account not configured'];
        }

        $cacheKey = 'fcm_v1_access_token_' . ($this->clientEmail);
        $cached = Cache::get($cacheKey);
        if ($cached && ! empty($cached['access_token']) && isset($cached['expires_at']) && $cached['expires_at'] > time()) {
            return ['success' => true, 'token' => $cached['access_token'], 'expires_in' => $cached['expires_at'] - time()];
        }

        $now = time();
        $header = ['alg' => 'RS256', 'typ' => 'JWT'];
        $scope = 'https://www.googleapis.com/auth/firebase.messaging';
        $payload = [
            'iss' => $this->clientEmail,
            'scope' => $scope,
            'aud' => $this->tokenUri,
            'iat' => $now,
            'exp' => $now + 3600,
        ];

        $base64UrlEncode = function ($data) {
            return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
        };

        $jwtHeader = $base64UrlEncode(json_encode($header));
        $jwtPayload = $base64UrlEncode(json_encode($payload));
        $unsigned = $jwtHeader . '.' . $jwtPayload;

        $signature = null;
        $ok = openssl_sign($unsigned, $signature, $this->privateKey, OPENSSL_ALGO_SHA256);
        if (! $ok) {
            return ['success' => false, 'token' => null, 'error' => 'Failed to sign JWT assertion'];
        }

        $jwt = $unsigned . '.' . $base64UrlEncode($signature);

        // Exchange JWT for access token
        $resp = Http::asForm()->post($this->tokenUri, [
            'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
            'assertion' => $jwt,
        ]);

        if ($resp->failed()) {
            return ['success' => false, 'token' => null, 'error' => $resp->body()];
        }

        $json = $resp->json();
        if (empty($json['access_token'])) {
            return ['success' => false, 'token' => null, 'error' => json_encode($json)];
        }

        $expiresIn = isset($json['expires_in']) ? intval($json['expires_in']) : 3600;
        $cachePayload = ['access_token' => $json['access_token'], 'expires_at' => time() + $expiresIn - 60];
        Cache::put($cacheKey, $cachePayload, $expiresIn - 60);

        return ['success' => true, 'token' => $json['access_token'], 'expires_in' => $expiresIn];
    }

    /**
     * Send message via FCM HTTP v1 to single token
     */
    public function sendToTokenV1(string $token, string $title, string $body, array $data = [])
    {
        $access = $this->getAccessToken();
        if (! $access['success']) return $access;

        $url = "https://fcm.googleapis.com/v1/projects/{$this->projectId}/messages:send";
        $payload = ['message' => ['token' => $token, 'notification' => ['title' => $title, 'body' => $body], 'data' => $data]];

        $resp = Http::withToken($access['token'])->post($url, $payload);
        if ($resp->failed()) {
            return ['success' => false, 'response' => $resp->body()];
        }
        return ['success' => true, 'response' => $resp->json()];
    }

    /**
     * Send to many tokens (simple loop). For large sends use batch/queue.
     */
    public function sendToTokensV1(array $tokens, string $title, string $body, array $data = [])
    {
        $results = [];
        foreach ($tokens as $t) {
            $results[] = $this->sendToTokenV1($t, $title, $body, $data);
        }
        return $results;
    }
}
