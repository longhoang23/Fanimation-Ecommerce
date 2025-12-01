<?php

declare(strict_types=1);

namespace App\Support;

use RuntimeException;

final class ChatbotService
{
    private const API_URL = 'https://api.openai.com/v1/chat/completions';

    public function __construct(
        private string $apiKey,
        private string $model = 'gpt-3.5-turbo-0125'
    ) {
    }

    public function ask(string $prompt, array $context = []): string
    {
        if ($this->apiKey === '') {
            throw new RuntimeException('Chưa cấu hình OpenAI API key.');
        }

        $messages = array_merge(
            [
                [
                    'role' => 'system',
                    'content' => 'Bạn là trợ lý AI của Fanimation, hỗ trợ khách hàng về sản phẩm quạt, ưu đãi và công nghệ làm mát.'
                ],
            ],
            $context,
            [
                [
                    'role' => 'user',
                    'content' => $prompt
                ],
            ]
        );

        $payload = [
            'model' => $this->model,
            'messages' => $messages,
            'temperature' => 0.7,
            'max_tokens' => 600,
        ];

        $response = $this->request($payload);

        if (!isset($response['choices'][0]['message']['content'])) {
            throw new RuntimeException('API OpenAI trả về dữ liệu không hợp lệ.');
        }

        return trim($response['choices'][0]['message']['content']);
    }

    private function request(array $payload): array
    {
        $ch = curl_init(self::API_URL);

        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Authorization: Bearer ' . $this->apiKey,
            ],
            CURLOPT_TIMEOUT => 30,
            CURLOPT_POSTFIELDS => json_encode($payload, JSON_UNESCAPED_UNICODE),
        ]);

        $body = curl_exec($ch);

        if ($body === false) {
            $error = curl_error($ch);
            curl_close($ch);
            throw new RuntimeException('Không thể kết nối OpenAI: ' . $error);
        }

        $statusCode = curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        curl_close($ch);

        $decoded = json_decode($body, true);

        if ($statusCode >= 400) {
            $message = $decoded['error']['message'] ?? 'API OpenAI trả về lỗi.';
            throw new RuntimeException($message);
        }

        if (!is_array($decoded)) {
            throw new RuntimeException('Không thể giải mã phản hồi từ OpenAI.');
        }

        return $decoded;
    }
}

