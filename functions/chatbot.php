<?php

require_once __DIR__ . '/../includes/config.php';

function chatbot_ask($prompt, $context = []) {
    $secretPath = dirname(__DIR__, 1) . '/application-secret.properties';
    $secrets = [];
    if (file_exists($secretPath)) {
        $secrets = parse_ini_file($secretPath);
    }
    
    $apiKey = $secrets['openai.api.key'] ?? getenv('OPENAI_API_KEY') ?: '';
    
    if ($apiKey === '') {
        throw new RuntimeException('Chưa cấu hình OpenAI API key.');
    }
    
    require_once __DIR__ . '/../includes/services/ChatbotService.php';
    $chatbot = new \App\Support\ChatbotService($apiKey);
    return $chatbot->ask($prompt, $context);
}

