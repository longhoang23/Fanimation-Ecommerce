<?php

// All includes are already loaded by public/index.php
// Only require the specific function file needed
require_once __DIR__ . '/../../functions/products.php';

$uri = request_uri();

if ($uri === '/api/products') {
    $filters = [
        'category' => request_query('category'),
        'type' => request_query('type'),
        'brand' => request_query('brand'),
        'min_price' => request_query('min_price'),
        'max_price' => request_query('max_price'),
        'search' => request_query('search'),
    ];
    $products = products_all(array_filter($filters));
    response_json(['data' => $products]);
}

if ($uri === '/api/products/filters') {
    $filters = products_filters();
    response_json(['data' => $filters]);
}

if ($uri === '/api/products/show') {
    $sku = (string) request_query('sku');
    $product = products_find_by_sku($sku);
    if ($product === null) {
        response_json(['message' => 'Không tìm thấy sản phẩm'], 404);
    }
    response_json(['data' => $product]);
}

response_not_found();

