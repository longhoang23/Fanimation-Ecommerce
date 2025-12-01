<?php

function request_method() {
    return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
}

function request_uri() {
    // Lấy URI từ REQUEST_URI
    $uri = $_SERVER['REQUEST_URI'] ?? '/';
    
    // Loại bỏ query string
    $uri = strtok($uri, '?');
    
    // Xử lý với built-in server
    if (php_sapi_name() === 'cli-server') {
        // Nếu có SCRIPT_NAME, loại bỏ nó khỏi URI
        $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
        if ($scriptName && strpos($uri, $scriptName) === 0) {
            $uri = substr($uri, strlen($scriptName));
        }
    }
    
    // Đảm bảo URI bắt đầu bằng /
    if ($uri === '' || $uri[0] !== '/') {
        $uri = '/' . $uri;
    }
    
    // Loại bỏ trailing slash (trừ root)
    $uri = rtrim($uri, '/') ?: '/';
    
    return $uri;
}

function request_query($key = null, $default = null) {
    if ($key === null) {
        return $_GET;
    }
    return $_GET[$key] ?? $default;
}

function request_input($key = null, $default = null) {
    $body = $_POST;
    
    $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
    if (str_contains($contentType, 'application/json')) {
        $raw = file_get_contents('php://input');
        $decoded = json_decode($raw, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            $body = $decoded;
        }
    }
    
    if ($key === null) {
        return $body;
    }
    return $body[$key] ?? $default;
}

