<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class FcmService
{
    protected $serverKey;

    public function __construct()
    {
        $this->serverKey = config('services.firebase.server_key') ?: env('FIREBASE_SERVER_KEY');
    }

    public function sendToToken(string $token, string $title, string $body, array $data = [])
    {
        return $this->send(['to' => $token, 'notification' => ['title' => $title, 'body' => $body], 'data' => $data]);
    }

    public function sendToTokens(array $tokens, string $title, string $body, array $data = [])
    {
        $payload = ['registration_ids' => array_values($tokens), 'notification' => ['title' => $title, 'body' => $body], 'data' => $data];
        return $this->send($payload);
    }

    protected function send(array $payload)
    {
        if (empty($this->serverKey)) {
            return ['success' => false, 'message' => 'FIREBASE_SERVER_KEY not configured'];
        }

        $headers = [
            'Authorization' => 'key=' . $this->serverKey,
            'Content-Type' => 'application/json',
        ];

        $response = Http::withHeaders($headers)
            ->timeout(10)
            ->post('https://fcm.googleapis.com/fcm/send', $payload);

        if ($response->failed()) {
            return ['success' => false, 'status' => $response->status(), 'body' => $response->body()];
        }

        return ['success' => true, 'status' => $response->status(), 'body' => $response->json()];
    }
}
