<?php

// All includes are already loaded by public/index.php
// Only require the specific function files needed
require_once __DIR__ . '/../../functions/cart.php';
require_once __DIR__ . '/../../functions/cart_session.php';
require_once __DIR__ . '/../../functions/products.php';

$method = request_method();
$uri = request_uri();

error_log("Cart API called: {$method} {$uri}");
error_log("Raw REQUEST_URI in cart.php: " . ($_SERVER['REQUEST_URI'] ?? 'N/A'));
error_log("SCRIPT_NAME: " . ($_SERVER['SCRIPT_NAME'] ?? 'N/A'));
error_log("PHP_SAPI: " . php_sapi_name());

if ($uri === '/api/cart/add' && $method === 'POST') {
    try {
        $sku = trim((string) request_input('sku', ''));
        $productIdInput = request_input('product_id');
        $productId = null;
        
        // Xử lý product_id: có thể là số, string số, hoặc null/undefined
        if ($productIdInput !== null && $productIdInput !== '') {
            $productId = filter_var($productIdInput, FILTER_VALIDATE_INT);
            if ($productId === false) {
                $productId = null;
            }
        }
        
        $quantity = max(1, (int) request_input('quantity', 1));
        
        if (config_get('app.debug', false)) {
            error_log("Cart add - SKU: {$sku}, ProductID: " . ($productId ?? 'null') . ", Quantity: {$quantity}, Auth: " . (auth_check() ? 'YES' : 'NO'));
        }
        
        // Xác định product_id từ productId hoặc SKU (dùng chung cho cả user và guest)
        $finalProductId = null;
        if ($productId !== null && $productId > 0) {
            // Kiểm tra sản phẩm có tồn tại không
            $product = products_find_by_id($productId);
            if ($product === null) {
                error_log("Product not found by ID: {$productId}");
                // Thử tìm bằng SKU nếu có
                if (!empty($sku)) {
                    $product = products_find_by_sku($sku);
                    if ($product !== null) {
                        $finalProductId = (int) $product['id'];
                    }
                }
                if ($finalProductId === null) {
                    response_json(['success' => false, 'message' => 'Không tìm thấy sản phẩm'], 404);
                }
            } else {
                $finalProductId = $productId;
            }
        } else {
            if (empty($sku)) {
                response_json(['success' => false, 'message' => 'SKU sản phẩm hoặc Product ID không hợp lệ'], 400);
            }
            
            $product = products_find_by_sku($sku);
            if ($product === null) {
                error_log("Product not found by SKU: {$sku}");
                response_json(['success' => false, 'message' => 'Không tìm thấy sản phẩm với SKU: ' . htmlspecialchars($sku)], 404);
            }
            $finalProductId = (int) $product['id'];
        }
        
        if ($finalProductId <= 0) {
            response_json(['success' => false, 'message' => 'ID sản phẩm không hợp lệ'], 400);
        }
        
        if (auth_check()) {
            $user = auth_user();
            if ($user === null) {
                response_json(['success' => false, 'message' => 'Không tìm thấy thông tin người dùng'], 401);
            }
            
            // Thêm sản phẩm vào giỏ hàng
            if (cart_add_item((int) $user['id'], $finalProductId, $quantity)) {
                $count = cart_count_items((int) $user['id']);
                response_json([
                    'success' => true,
                    'message' => 'Đã thêm sản phẩm vào giỏ hàng',
                    'cart_count' => $count
                ]);
            } else {
                error_log("Failed to add item to cart for user {$user['id']}, product {$finalProductId}");
                response_json(['success' => false, 'message' => 'Không thể thêm sản phẩm vào giỏ hàng'], 500);
            }
        } else {
            // Thêm sản phẩm vào giỏ hàng session
            cart_session_add_item($finalProductId, $quantity);
            $count = cart_session_count_items();
            response_json([
                'success' => true,
                'message' => 'Đã thêm sản phẩm vào giỏ hàng',
                'cart_count' => $count
            ]);
        }
    } catch (Throwable $e) {
        error_log("Error in cart/add: " . $e->getMessage() . " in " . $e->getFile() . ":" . $e->getLine());
        error_log("Stack trace: " . $e->getTraceAsString());
        response_json(['success' => false, 'message' => 'Có lỗi xảy ra: ' . $e->getMessage()], 500);
    }
}

if ($uri === '/api/cart/count' && $method === 'GET') {
    try {
        if (auth_check()) {
            $user = auth_user();
            if ($user !== null) {
                $count = cart_count_items((int) $user['id']);
                response_json(['count' => $count]);
            }
        }
        
        $count = cart_session_count_items();
        response_json(['count' => $count]);
    } catch (Throwable $e) {
        error_log("Error in cart/count: " . $e->getMessage() . " in " . $e->getFile() . ":" . $e->getLine());
        response_json(['count' => 0, 'error' => 'Có lỗi xảy ra'], 200);
    }
}

if ($uri === '/api/cart/update' && $method === 'POST') {
    try {
        $productId = (int) request_input('product_id', 0);
        $quantity = (int) request_input('quantity', 1);
        
        if ($productId <= 0) {
            response_json(['success' => false, 'message' => 'ID sản phẩm không hợp lệ'], 400);
        }
        
        if (auth_check()) {
            $cartId = (int) request_input('cart_id', 0);
            if ($cartId <= 0) {
                response_json(['success' => false, 'message' => 'ID giỏ hàng không hợp lệ'], 400);
            }
            
            if (cart_update_quantity($cartId, $quantity)) {
                $user = auth_user();
                $total = cart_calculate_total((int) $user['id']);
                response_json(['success' => true, 'total' => $total]);
            } else {
                response_json(['success' => false, 'message' => 'Không thể cập nhật số lượng'], 500);
            }
        } else {
            cart_session_update_quantity($productId, $quantity);
            $total = cart_session_calculate_total();
            response_json(['success' => true, 'total' => $total]);
        }
    } catch (Throwable $e) {
        error_log("Error in cart/update: " . $e->getMessage() . " in " . $e->getFile() . ":" . $e->getLine());
        response_json(['success' => false, 'message' => 'Có lỗi xảy ra: ' . $e->getMessage()], 500);
    }
}

if ($uri === '/api/cart/remove' && $method === 'POST') {
    try {
        $productId = (int) request_input('product_id', 0);
        
        if ($productId <= 0) {
            response_json(['success' => false, 'message' => 'ID sản phẩm không hợp lệ'], 400);
        }
        
        if (auth_check()) {
            $cartId = (int) request_input('cart_id', 0);
            if ($cartId <= 0) {
                response_json(['success' => false, 'message' => 'ID giỏ hàng không hợp lệ'], 400);
            }
            
            if (cart_remove_item($cartId)) {
                $user = auth_user();
                $total = cart_calculate_total((int) $user['id']);
                $count = cart_count_items((int) $user['id']);
                response_json(['success' => true, 'total' => $total, 'count' => $count]);
            } else {
                response_json(['success' => false, 'message' => 'Không thể xóa sản phẩm'], 500);
            }
        } else {
            cart_session_remove_item($productId);
            $total = cart_session_calculate_total();
            $count = cart_session_count_items();
            response_json(['success' => true, 'total' => $total, 'count' => $count]);
        }
    } catch (Throwable $e) {
        error_log("Error in cart/remove: " . $e->getMessage() . " in " . $e->getFile() . ":" . $e->getLine());
        response_json(['success' => false, 'message' => 'Có lỗi xảy ra: ' . $e->getMessage()], 500);
    }
}

response_not_found();

