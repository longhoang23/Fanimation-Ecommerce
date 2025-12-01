<?php

// All includes are already loaded by public/index.php
// Only require the specific function file needed
require_once __DIR__ . '/../../functions/chatbot.php';

$message = trim((string) request_input('message', ''));

if ($message === '') {
    response_json(['message' => 'Vui lòng nhập nội dung câu hỏi'], 422);
}

try {
    $reply = chatbot_ask($message);
    response_json(['reply' => $reply]);
} catch (Throwable $e) {
    response_json(['message' => $e->getMessage()], 400);
}

