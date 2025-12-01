<?php

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/request.php';
require_once __DIR__ . '/../includes/response.php';
require_once __DIR__ . '/../includes/helpers.php';

require_once __DIR__ . '/../config/app.php';

session_start_once();

set_error_handler(function($severity, $message, $file, $line) {
    if (!(error_reporting() & $severity)) {
        return;
    }
    throw new ErrorException($message, 0, $severity, $file, $line);
});

set_exception_handler(function($e) {
    http_response_code(500);
    $log = sprintf(
        "[%s] %s in %s:%d\nTrace: %s\n\n",
        date('Y-m-d H:i:s'),
        $e->getMessage(),
        $e->getFile(),
        $e->getLine(),
        $e->getTraceAsString()
    );
    $logFile = __DIR__ . '/../storage/logs/app.log';
    $logDir = dirname($logFile);
    if (!is_dir($logDir)) {
        mkdir($logDir, 0777, true);
    }
    file_put_contents($logFile, $log, FILE_APPEND);
    
    $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $isApiRequest = strpos($uri, '/api/') === 0;
    
    if ($isApiRequest || !empty($_SERVER['HTTP_X_REQUESTED_WITH'])) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'status' => 'error',
            'message' => 'Đã xảy ra lỗi hệ thống. Vui lòng thử lại sau.',
            'error' => config_get('app.debug', false) ? $e->getMessage() : null
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }
    
    if (php_sapi_name() === 'cli-server') {
        echo 'Lỗi hệ thống: ' . htmlspecialchars($e->getMessage());
    } else {
        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'error',
            'message' => 'Đã xảy ra lỗi hệ thống. Vui lòng thử lại sau.'
        ], JSON_UNESCAPED_UNICODE);
    }
    exit;
});

$method = request_method();
$uri = request_uri();

// Log all requests for debugging
error_log("Request: {$method} {$uri}");

if ($uri === '/favicon.ico') {
    http_response_code(204);
    exit;
}

if (config_get('app.debug', false)) {
    error_log("Request: {$method} {$uri}");
}

$routes = [
    'GET' => [
        '/' => 'pages/home.php',
        '/about' => 'pages/about.php',
        '/products' => 'pages/products.php',
        '/gallery' => 'pages/gallery.php',
        '/reviews' => 'pages/reviews.php',
        '/contact' => 'pages/contact.php',
        '/sitemap' => 'pages/sitemap.php',
        '/login' => 'pages/auth.php',
        '/register' => 'pages/auth.php',
        '/logout' => 'pages/auth.php',
        '/forgot-password' => 'pages/auth.php',
        '/reset-password' => 'pages/auth.php',
        '/verify-otp' => 'pages/auth.php',
        '/verify-otp-password' => 'pages/auth.php',
        '/auth/google' => 'pages/auth.php',
        '/auth/google/callback' => 'pages/auth.php',
        '/auth/facebook' => 'pages/auth.php',
        '/auth/facebook/callback' => 'pages/auth.php',
        '/customer/profile' => 'pages/customer.php',
        '/customer/profile/edit' => 'pages/customer.php',
        '/checkout' => 'pages/cart.php',
        '/checkout/success' => 'pages/cart.php',
        '/checkout/confirm-order' => 'pages/cart.php',
        '/payment/momo/return' => 'pages/cart.php',
        '/admin' => 'pages/admin.php',
        '/admin/products' => 'pages/admin.php',
        '/admin/products/create' => 'pages/admin.php',
        '/admin/products/edit' => 'pages/admin.php',
        '/admin/users' => 'pages/admin.php',
        '/admin/users/create' => 'pages/admin.php',
        '/admin/users/edit' => 'pages/admin.php',
        '/admin/gallery' => 'pages/admin.php',
        '/admin/gallery/create' => 'pages/admin.php',
        '/admin/gallery/edit' => 'pages/admin.php',
        '/admin/orders' => 'pages/admin.php',
        '/admin/orders/detail' => 'pages/admin.php',
        '/admin/inventory' => 'pages/admin.php',
        '/admin/inventory/import' => 'pages/admin.php',
        '/admin/inventory/export' => 'pages/admin.php',
        '/admin/brands' => 'pages/admin.php',
        '/admin/brands/create' => 'pages/admin.php',
        '/admin/brands/edit' => 'pages/admin.php',
    ],
    'POST' => [
        '/login' => 'pages/auth.php',
        '/register' => 'pages/auth.php',
        '/forgot-password' => 'pages/auth.php',
        '/reset-password' => 'pages/auth.php',
        '/send-otp' => 'pages/auth.php',
        '/verify-otp' => 'pages/auth.php',
        '/verify-otp-password' => 'pages/auth.php',
        '/customer/profile/update' => 'pages/customer.php',
        '/checkout/send-otp' => 'pages/cart.php',
        '/checkout/verify-otp' => 'pages/cart.php',
        '/checkout/place-order' => 'pages/cart.php',
        '/payment/momo/notify' => 'pages/cart.php',
        '/admin/products' => 'pages/admin.php',
        '/admin/products/update' => 'pages/admin.php',
        '/admin/products/delete' => 'pages/admin.php',
        '/admin/users' => 'pages/admin.php',
        '/admin/users/update' => 'pages/admin.php',
        '/admin/users/delete' => 'pages/admin.php',
        '/admin/gallery' => 'pages/admin.php',
        '/admin/gallery/update' => 'pages/admin.php',
        '/admin/gallery/delete' => 'pages/admin.php',
        '/admin/orders/update-status' => 'pages/admin.php',
        '/admin/orders/update-payment-status' => 'pages/admin.php',
        '/admin/inventory/import' => 'pages/admin.php',
        '/admin/inventory/export' => 'pages/admin.php',
        '/admin/brands' => 'pages/admin.php',
        '/admin/brands/update' => 'pages/admin.php',
        '/admin/brands/delete' => 'pages/admin.php',
    ],
];

$apiRoutes = [
    'GET' => [
        '/api/products' => 'api/products.php',
        '/api/products/filters' => 'api/products.php',
        '/api/products/show' => 'api/products.php',
        '/api/gallery' => 'api/gallery.php',
        '/api/reviews' => 'api/reviews.php',
        '/api/reviews/check-purchase' => 'api/reviews.php',
        '/api/analytics/visit' => 'api/analytics.php',
        '/api/analytics/count' => 'api/analytics.php',
        '/api/cart/count' => 'api/cart.php',
        '/api/payment/momo/qrcode' => 'api/payment.php',
    ],
    'POST' => [
        '/api/reviews' => 'api/reviews.php',
        '/api/chat' => 'api/chat.php',
        '/api/cart/add' => 'api/cart.php',
        '/api/cart/update' => 'api/cart.php',
        '/api/cart/remove' => 'api/cart.php',
    ],
    'PUT' => [
        '/api/reviews' => 'api/reviews.php',
    ],
    'PATCH' => [
        '/api/reviews' => 'api/reviews.php',
    ],
];

if (strpos($uri, '/api/') === 0) {
    error_log("API Request: {$method} {$uri}");
    error_log("Raw REQUEST_URI: " . ($_SERVER['REQUEST_URI'] ?? 'N/A'));
    
    $handler = $apiRoutes[$method][$uri] ?? null;
    if ($handler === null) {
        error_log("API route not found: {$method} {$uri}");
        error_log("Available routes for {$method}: " . implode(', ', array_keys($apiRoutes[$method] ?? [])));
        error_log("All available methods: " . implode(', ', array_keys($apiRoutes)));
        response_not_found();
        exit;
    }
    
    $filePath = __DIR__ . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $handler);
    $realPath = realpath($filePath);
    error_log("Handler: {$handler}, FilePath: {$filePath}, RealPath: " . ($realPath ?: 'false'));
    if ($realPath === false || !file_exists($realPath)) {
        error_log("API handler not found: " . $filePath . " (realpath: " . ($realPath ?: 'false') . ", __DIR__: " . __DIR__ . ")");
        error_log("Handler value: " . $handler);
        response_not_found();
        exit;
    }
    
    error_log("Loading API handler: " . $realPath);
    require $realPath;
    exit;
}

$handler = $routes[$method][$uri] ?? null;
if ($handler) {
    require __DIR__ . '/../' . $handler;
    exit;
}

response_not_found();
