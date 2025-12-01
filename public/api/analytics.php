<?php

// All includes are already loaded by public/index.php
// Only require the specific function file needed
require_once __DIR__ . '/../../functions/analytics.php';

$method = request_method();
$uri = request_uri();

try {
    if ($uri === '/api/analytics/visit' && $method === 'GET') {
        $data = analytics_increment_visit();
        response_json(['data' => $data]);
    }
    
    if ($uri === '/api/analytics/count' && $method === 'GET') {
        $data = analytics_get_visit_count();
        response_json(['data' => $data]);
    }
    
    response_not_found();
} catch (Throwable $e) {
    error_log("Error in analytics API: " . $e->getMessage() . " in " . $e->getFile() . ":" . $e->getLine());
    response_json(['status' => 'error', 'message' => 'Có lỗi xảy ra khi xử lý yêu cầu'], 500);
}

