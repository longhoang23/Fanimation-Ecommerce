<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/config.php';

$secretPath = __DIR__ . '/../application-secret.properties';
$secrets = [];
if (file_exists($secretPath)) {
    $secrets = parse_ini_file($secretPath);
}

config_set([
    'chatbot' => [
        'api_key' => $secrets['openai.api.key'] ?? getenv('OPENAI_API_KEY') ?: '',
        'model' => 'gpt-3.5-turbo-0125'
    ]
]);

