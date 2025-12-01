<?php

// All includes are already loaded by public/index.php
// Only require the specific function file needed
require_once __DIR__ . '/../../functions/reviews.php';

$method = request_method();
$uri = request_uri();

if ($uri === '/api/reviews' && $method === 'GET') {
    $sku = (string) request_query('sku');
    $reviews = reviews_for_product($sku);
    response_json(['data' => $reviews]);
}

if ($uri === '/api/reviews' && $method === 'POST') {
    if (!auth_check()) {
        response_json(['message' => 'Vui lòng đăng nhập để đánh giá sản phẩm'], 401);
    }
    
    $user = auth_user();
    if ($user === null) {
        response_json(['message' => 'Không tìm thấy thông tin người dùng'], 401);
    }
    
    $sku = (string) request_input('sku');
    $rating = (int) request_input('rating', 5);
    $comment = trim((string) request_input('comment', ''));
    
    if ($sku === '' || $comment === '' || $rating < 1 || $rating > 5) {
        response_json(['message' => 'Dữ liệu không hợp lệ'], 422);
    }
    
    try {
        $result = reviews_create($sku, (int) $user['id'], $rating, $comment);
        $statusCode = isset($result['updated_at']) ? 200 : 201;
        response_json(['data' => $result, 'message' => isset($result['updated_at']) ? 'Đã cập nhật đánh giá' : 'Đã thêm đánh giá'], $statusCode);
    } catch (Throwable $e) {
        response_json(['message' => $e->getMessage()], 400);
    }
}

if ($uri === '/api/reviews' && ($method === 'PUT' || $method === 'PATCH')) {
    if (!auth_check()) {
        response_json(['message' => 'Vui lòng đăng nhập để sửa đánh giá'], 401);
    }
    
    $user = auth_user();
    if ($user === null) {
        response_json(['message' => 'Không tìm thấy thông tin người dùng'], 401);
    }
    
    $reviewId = (int) request_input('review_id', 0);
    $rating = (int) request_input('rating', 5);
    $comment = trim((string) request_input('comment', ''));
    
    if ($reviewId <= 0 || $comment === '' || $rating < 1 || $rating > 5) {
        response_json(['message' => 'Dữ liệu không hợp lệ'], 422);
    }
    
    try {
        $updated = reviews_update($reviewId, (int) $user['id'], $rating, $comment);
        response_json(['data' => $updated, 'message' => 'Đã cập nhật đánh giá'], 200);
    } catch (Throwable $e) {
        response_json(['message' => $e->getMessage()], 400);
    }
}

if ($uri === '/api/reviews/check-purchase' && $method === 'GET') {
    if (!auth_check()) {
        response_json(['can_review' => false, 'message' => 'Vui lòng đăng nhập'], 200);
        exit;
    }
    
    $user = auth_user();
    if ($user === null) {
        response_json(['can_review' => false, 'message' => 'Không tìm thấy thông tin người dùng'], 200);
        exit;
    }
    
    $sku = (string) request_query('sku', '');
    if (empty($sku)) {
        response_json(['can_review' => false, 'message' => 'SKU không hợp lệ'], 200);
        exit;
    }
    
    try {
        $purchase = reviews_has_user_purchased((int) $user['id'], $sku);
        $existingReview = reviews_find_by_user_and_sku((int) $user['id'], $sku);
        response_json([
            'can_review' => $purchase !== null,
            'has_review' => $existingReview !== null,
            'review_id' => $existingReview['id'] ?? null,
            'message' => $purchase !== null ? 'Bạn có thể đánh giá sản phẩm này' : 'Bạn cần mua sản phẩm này và nhận hàng thành công trước khi đánh giá'
        ], 200);
        exit;
    } catch (Throwable $e) {
        error_log("Error in check-purchase: " . $e->getMessage());
        response_json(['can_review' => false, 'message' => 'Có lỗi xảy ra khi kiểm tra quyền đánh giá'], 200);
        exit;
    }
}

response_not_found();

