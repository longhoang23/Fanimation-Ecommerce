<?php

function response_json($data, $status = 200) {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function response_view($template, $data = [], $status = 200) {
    require_once __DIR__ . '/auth.php';
    require_once __DIR__ . '/session.php';
    require_once __DIR__ . '/database.php';
    require_once __DIR__ . '/../functions/cart.php';
    require_once __DIR__ . '/../functions/cart_session.php';
    
    http_response_code($status);
    extract($data, EXTR_SKIP);
    require __DIR__ . "/../resources/views/{$template}.php";
    exit;
}

function response_not_found() {
    response_json([
        'status' => 'error',
        'message' => 'Không tìm thấy tài nguyên.'
    ], 404);
}

function response_redirect($url) {
    header("Location: {$url}", true, 302);
    exit;
}

