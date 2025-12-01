<?php

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/request.php';
require_once __DIR__ . '/../includes/response.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../functions/products.php';

$products = products_all();
$filters = products_filters();

$content = render_view('pages/products', [
    'products' => $products,
    'filters' => $filters,
]);

response_view('layout', [
    'title' => 'Sản phẩm',
    'content' => $content,
    'initialData' => [
        'products' => $products,
    ],
]);

