<?php

// All includes are already loaded by public/index.php
// Only require the specific function files needed
require_once __DIR__ . '/../../functions/payment.php';
require_once __DIR__ . '/../../functions/cart.php';
require_once __DIR__ . '/../../functions/cart_session.php';

$method = request_method();
$uri = request_uri();

if ($uri === '/api/payment/momo/qrcode' && $method === 'GET') {
    try {
        require_once __DIR__ . '/../../includes/auth.php';
        
        $user = auth_check() ? auth_user() : null;
        $cartItems = [];
        $total = 0.0;
        
        if ($user !== null) {
            $cartItems = cart_find_by_user_id((int) $user['id']);
            $total = cart_calculate_total((int) $user['id']);
        } else {
            $cartItems = cart_session_get_with_products();
            $total = cart_session_calculate_total();
        }
        
        if (empty($cartItems)) {
            response_json(['success' => false, 'message' => 'Giỏ hàng đang trống'], 400);
        }
        
        $shippingFee = ($total >= 200000) ? 0 : 30000;
        $amount = $total + $shippingFee;
        
        // Tạo temporary order ID để lấy QR code (sẽ không lưu vào DB)
        // Format: MOMO + timestamp (giống ví dụ của user)
        $partnerCode = config_get('payment.momo.partner_code', 'MOMO');
        $tempOrderId = $partnerCode . time();
        $orderInfo = "Thanh toán đơn hàng - Fanimation";
        
        try {
            $paymentResult = payment_momo_create_request($tempOrderId, $amount, $orderInfo);
            
            response_json([
                'success' => true,
                'qrCodeUrl' => $paymentResult['qrCodeUrl'] ?? '',
                'payUrl' => $paymentResult['payUrl'] ?? '',
                'amount' => $amount,
                'shippingFee' => $shippingFee,
                'subtotal' => $total
            ]);
        } catch (Exception $e) {
            error_log("Error creating MoMo QR code: " . $e->getMessage());
            error_log("Stack trace: " . $e->getTraceAsString());
            
            // Nếu lỗi do localhost, trả về payUrl để user có thể click
            $errorMessage = $e->getMessage();
            if (strpos($errorMessage, 'localhost') !== false || strpos($errorMessage, 'HTTP 400') !== false) {
                // Thử tạo lại với URL khác hoặc trả về thông báo
                error_log("MoMo không chấp nhận localhost. Cần dùng URL công khai để test.");
                response_json([
                    'success' => false, 
                    'message' => 'MoMo test environment không hỗ trợ localhost. Vui lòng đặt hàng để thanh toán trực tiếp.',
                    'note' => 'Bạn có thể đặt hàng và sẽ được redirect đến trang thanh toán MoMo'
                ], 400);
            } else {
                $errorMessage = 'Không thể tạo mã QR thanh toán';
                if (config_get('app.debug', false)) {
                    $errorMessage .= ': ' . $e->getMessage();
                }
                response_json(['success' => false, 'message' => $errorMessage], 500);
            }
        }
    } catch (Throwable $e) {
        error_log("Error in payment/momo/qrcode: " . $e->getMessage());
        response_json(['success' => false, 'message' => 'Có lỗi xảy ra'], 500);
    }
}

response_not_found();

