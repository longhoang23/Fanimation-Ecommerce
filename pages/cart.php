<?php

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/request.php';
require_once __DIR__ . '/../includes/response.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../functions/cart.php';
require_once __DIR__ . '/../functions/cart_session.php';
require_once __DIR__ . '/../functions/orders.php';
require_once __DIR__ . '/../functions/email.php';
require_once __DIR__ . '/../functions/order_confirmation.php';
require_once __DIR__ . '/../functions/payment.php';

$method = request_method();
$uri = request_uri();

if ($uri === '/checkout' && $method === 'GET') {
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
    
    response_view('cart/checkout', [
        'user' => $user,
        'cartItems' => $cartItems,
        'total' => $total,
        'isGuest' => $user === null,
    ]);
}

if ($uri === '/checkout/place-order' && $method === 'POST') {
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
        session_flash('error', 'Giỏ hàng của bạn đang trống');
        response_redirect('/checkout');
    }
    
    $receiverName = trim((string) request_input('receiver_name', ''));
    $receiverPhone = trim((string) request_input('receiver_phone', ''));
    $shippingAddress = trim((string) request_input('shipping_address', ''));
    $paymentMethod = trim((string) request_input('payment_method', ''));
    $guestEmail = trim((string) request_input('guest_email', ''));
    
    if (empty($receiverName) || empty($receiverPhone) || empty($shippingAddress) || empty($paymentMethod)) {
        session_flash('error', 'Vui lòng điền đầy đủ thông tin');
        response_redirect('/checkout');
    }
    
    if ($user === null && empty($guestEmail)) {
        session_flash('error', 'Vui lòng nhập email để nhận thông tin đơn hàng');
        response_redirect('/checkout');
    }
    
    $shippingFee = ($total >= 200000) ? 0 : 30000;
    $conn = db_connect();
    
    try {
        if ($conn === null) {
            throw new RuntimeException('Database connection không khả dụng');
        }
        
        $conn->beginTransaction();
        
        $paymentStatus = 'pending';
        if ($paymentMethod === 'online') {
            $paymentStatus = 'paid';
        } elseif ($paymentMethod === 'momo') {
            $paymentStatus = 'pending'; // Sẽ được cập nhật sau khi thanh toán thành công
        }
        
        $stmt = $conn->prepare(
            "INSERT INTO orders (receiver_name, receiver_phone, shipping_address, user_id, status, payment_method, payment_status, total_price, shipping_fee, guest_email, created_at, updated_at) 
             VALUES (:receiver_name, :receiver_phone, :shipping_address, :user_id, 'pending', :payment_method, :payment_status, :total_price, :shipping_fee, :guest_email, NOW(), NOW())"
        );
        
        $stmt->execute([
            'receiver_name' => $receiverName,
            'receiver_phone' => $receiverPhone,
            'shipping_address' => $shippingAddress,
            'user_id' => $user ? $user['id'] : null,
            'payment_method' => $paymentMethod,
            'payment_status' => $paymentStatus,
            'total_price' => $total + $shippingFee,
            'shipping_fee' => $shippingFee,
            'guest_email' => $user === null ? $guestEmail : null,
        ]);
        
        $orderId = (int) $conn->lastInsertId();
        
        // Xử lý thanh toán MoMo
        if ($paymentMethod === 'momo') {
            $orderInfo = "Thanh toán đơn hàng #{$orderId} - Fanimation";
            $amount = $total + $shippingFee;
            
            try {
                $paymentResult = payment_momo_create_request($orderId, $amount, $orderInfo);
                $conn->commit();
                
                // Redirect đến trang thanh toán MoMo
                if (!empty($paymentResult['payUrl'])) {
                    header('Location: ' . $paymentResult['payUrl']);
                    exit;
                } else {
                    throw new RuntimeException('Không nhận được URL thanh toán từ MoMo');
                }
            } catch (Exception $e) {
                $conn->rollBack();
                session_flash('error', 'Lỗi khi tạo yêu cầu thanh toán MoMo: ' . $e->getMessage());
                response_redirect('/checkout');
            }
        }
        
        $itemStmt = $conn->prepare(
            "INSERT INTO order_items (order_id, product_id, quantity, price, sale_price) 
             VALUES (:order_id, :product_id, :quantity, :price, :sale_price)"
        );
        
        foreach ($cartItems as $item) {
            $itemStmt->execute([
                'order_id' => $orderId,
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                'price' => $item['product_price'] ?? 0,
                'sale_price' => $item['product_sale_price'] ?? null,
            ]);
        }
        
        $orderDetails = [
            'receiver_name' => $receiverName,
            'receiver_phone' => $receiverPhone,
            'shipping_address' => $shippingAddress,
            'payment_method' => $paymentMethod,
            'total_price' => $total + $shippingFee,
            'shipping_fee' => $shippingFee,
            'items' => [],
        ];
        
        foreach ($cartItems as $item) {
            $orderDetails['items'][] = [
                'product_name' => $item['product_name'] ?? 'Sản phẩm',
                'quantity' => $item['quantity'],
                'price' => $item['product_price'] ?? 0,
                'sale_price' => $item['product_sale_price'] ?? null,
            ];
        }
        
        $emailTo = $user ? ($user['email'] ?? '') : $guestEmail;
        
        if (!empty($emailTo)) {
            if ($paymentMethod === 'cod') {
                $token = order_confirmation_create_token($orderId, $emailTo);
                $confirmationUrl = order_confirmation_get_url($token);
                email_send_order_confirmation($emailTo, $confirmationUrl, $orderId);
            } else {
                email_send_order_success($emailTo, $orderId, $orderDetails);
            }
        }
        
        if ($user !== null) {
            cart_clear((int) $user['id']);
        } else {
            cart_session_clear();
        }
        
        $conn->commit();
        
        $message = 'Đặt hàng thành công! Mã đơn hàng: #' . $orderId;
        if ($paymentMethod === 'cod') {
            $message .= '. Vui lòng kiểm tra email để xác nhận đơn hàng.';
        } else {
            $message .= '. Chúng tôi đã gửi thông tin đơn hàng đến email của bạn.';
        }
        session_flash('success', $message);
        
        if ($user !== null) {
            response_redirect('/customer/profile?status=pending');
        } else {
            response_redirect('/checkout/success?order_id=' . $orderId);
        }
    } catch (Exception $e) {
        if ($conn && $conn->inTransaction()) {
            $conn->rollBack();
        }
        session_flash('error', 'Có lỗi xảy ra khi đặt hàng: ' . $e->getMessage());
        response_redirect('/checkout');
    }
}

if ($uri === '/checkout/confirm-order' && $method === 'GET') {
    $token = trim((string) request_query('token', ''));
    
    if (empty($token)) {
        session_flash('error', 'Token xác nhận không hợp lệ');
        response_redirect('/');
    }
    
    try {
        $confirmation = order_confirmation_confirm($token);
        
        if ($confirmation === null) {
            session_flash('error', 'Link xác nhận không hợp lệ hoặc đã hết hạn');
            response_redirect('/');
        }
        
        session_flash('success', 'Xác nhận đơn hàng thành công! Đơn hàng #' . $confirmation['order_id'] . ' đã được xác nhận và đang được xử lý.');
        response_redirect('/checkout/success?order_id=' . $confirmation['order_id']);
    } catch (Exception $e) {
        session_flash('error', 'Có lỗi xảy ra khi xác nhận đơn hàng: ' . $e->getMessage());
        response_redirect('/');
    }
}

if ($uri === '/checkout/success' && $method === 'GET') {
    $orderId = (int) request_query('order_id', 0);
    response_view('cart/checkout-success', [
        'orderId' => $orderId,
    ]);
}

if ($uri === '/checkout/send-otp' && $method === 'POST') {
    response_json(['success' => false, 'message' => 'Phương thức này không còn được sử dụng'], 400);
}

if ($uri === '/checkout/verify-otp' && $method === 'POST') {
    response_json(['success' => false, 'message' => 'Phương thức này không còn được sử dụng'], 400);
}

// MoMo Payment Callback
if ($uri === '/payment/momo/return' && $method === 'GET') {
    $resultCode = (int) request_query('resultCode', -1);
    $orderId = (int) request_query('orderId', 0);
    
    if ($orderId > 0) {
        if ($resultCode === 0) {
            session_flash('success', 'Thanh toán thành công! Đơn hàng #' . $orderId . ' đã được thanh toán.');
        } else {
            session_flash('error', 'Thanh toán không thành công. Vui lòng thử lại.');
        }
        response_redirect('/checkout/success?order_id=' . $orderId);
    } else {
        session_flash('error', 'Thông tin đơn hàng không hợp lệ');
        response_redirect('/checkout');
    }
}

if ($uri === '/payment/momo/notify' && $method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if ($data === null) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Invalid JSON']);
        exit;
    }
    
    try {
        $result = payment_momo_process_result($data);
        
        if ($result['success']) {
            $conn = db_connect();
            if ($conn !== null) {
                $stmt = $conn->prepare(
                    "UPDATE orders SET payment_status = 'paid', updated_at = NOW() WHERE id = :order_id"
                );
                $stmt->execute(['order_id' => $result['order_id']]);
            }
        }
        
        http_response_code(200);
        echo json_encode(['status' => 'success']);
    } catch (Exception $e) {
        error_log("MoMo notify error: " . $e->getMessage());
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
    exit;
}

response_not_found();

