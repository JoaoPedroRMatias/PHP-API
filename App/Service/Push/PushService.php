<?php

namespace App\Service\Push;

use Predis\Client as Redis;
use DI\Attribute\Inject;

class PushService
{
    private const EXPO_PUSH_URL = 'https://exp.host/--/api/v2/push/send';
    private const TOKENS_KEY    = 'push_tokens';

    #[Inject]
    public Redis $redis;

    public function saveToken(string $userId, string $pushToken): void
    {
        $this->redis->hset(self::TOKENS_KEY, $userId, $pushToken);
    }

    public function sendToAll(string $title, string $body): void
    {
        $tokens = $this->redis->hvals(self::TOKENS_KEY);
        if (empty($tokens)) return;

        $messages = array_map(fn($token) => [
            'to'    => $token,
            'title' => $title,
            'body'  => $body,
            'sound' => 'default',
        ], $tokens);

        $ch = curl_init(self::EXPO_PUSH_URL);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => json_encode($messages),
            CURLOPT_HTTPHEADER     => [
                'Content-Type: application/json',
                'Accept: application/json',
            ],
        ]);
        curl_exec($ch);
        curl_close($ch);
    }
}