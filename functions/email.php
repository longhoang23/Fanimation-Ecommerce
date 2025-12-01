<?php

require_once __DIR__ . '/../includes/config.php';

function email_send_otp($to, $otp) {
    $subject = 'Mã OTP xác nhận - Fanimation';
    $message = email_build_otp($otp);
    return email_send($to, $subject, $message);
}

function email_send_password_reset($to, $resetToken) {
    $subject = 'Đặt lại mật khẩu - Fanimation';
    $url = config_get('app.url', 'http://localhost:8000') . '/reset-password?token=' . urlencode($resetToken);
    $message = email_build_password_reset($url);
    return email_send($to, $subject, $message);
}

function email_send_order_confirmation($to, $confirmationUrl, $orderId) {
    $subject = 'Xác nhận đơn hàng #' . $orderId . ' - Fanimation';
    $message = email_build_order_confirmation($confirmationUrl, $orderId);
    return email_send($to, $subject, $message);
}

function email_send_order_success($to, $orderId, $orderDetails) {
    $subject = 'Đặt hàng thành công #' . $orderId . ' - Fanimation';
    $message = email_build_order_success($orderId, $orderDetails);
    return email_send($to, $subject, $message);
}

function email_send($to, $subject, $message) {
    $config = config_get('mail', []);
    
    $logMessage = sprintf(
        "=== EMAIL SENT ===\nTO: %s\nSUBJECT: %s\nMESSAGE:\n%s\n==================\n",
        $to,
        $subject,
        strip_tags($message)
    );
    error_log($logMessage);
    
    if (!empty($config['host']) && !empty($config['username']) && !empty($config['password'])) {
        try {
            require_once __DIR__ . '/../includes/services/SMTPClient.php';
            $smtp = new \App\Support\SMTPClient(
                $config['host'],
                $config['port'] ?? 587,
                $config['username'],
                $config['password'],
                true
            );
            
            $fromEmail = $config['from']['email'] ?? $config['username'];
            $fromName = $config['from']['name'] ?? 'Fanimation';
            
            return $smtp->send($to, $subject, $message, $fromEmail, $fromName);
        } catch (Throwable $e) {
            error_log("Failed to send email via SMTP: " . $e->getMessage());
        }
    }
    
    return true;
}

function email_build_otp($otp) {
    return "
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset='UTF-8'>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .otp-box { background: #f0f6ff; border: 2px solid #0b5ed7; border-radius: 12px; padding: 20px; text-align: center; margin: 20px 0; }
            .otp-code { font-size: 32px; font-weight: bold; color: #0b5ed7; letter-spacing: 8px; }
        </style>
    </head>
    <body>
        <div class='container'>
            <h2>Mã OTP xác nhận</h2>
            <p>Xin chào,</p>
            <p>Mã OTP của bạn là:</p>
            <div class='otp-box'>
                <div class='otp-code'>{$otp}</div>
            </div>
            <p>Mã này có hiệu lực trong 10 phút.</p>
            <p>Nếu bạn không yêu cầu mã này, vui lòng bỏ qua email này.</p>
            <p>Trân trọng,<br>Đội ngũ Fanimation</p>
        </div>
    </body>
    </html>
    ";
}

function email_build_password_reset($resetUrl) {
    return "
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset='UTF-8'>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .button { display: inline-block; padding: 12px 24px; background: #0b5ed7; color: #fff; text-decoration: none; border-radius: 8px; margin: 20px 0; }
        </style>
    </head>
    <body>
        <div class='container'>
            <h2>Đặt lại mật khẩu</h2>
            <p>Xin chào,</p>
            <p>Bạn đã yêu cầu đặt lại mật khẩu. Vui lòng click vào nút bên dưới:</p>
            <a href='{$resetUrl}' class='button'>Đặt lại mật khẩu</a>
            <p>Hoặc copy link sau vào trình duyệt:</p>
            <p>{$resetUrl}</p>
            <p>Link này có hiệu lực trong 1 giờ.</p>
            <p>Nếu bạn không yêu cầu đặt lại mật khẩu, vui lòng bỏ qua email này.</p>
            <p>Trân trọng,<br>Đội ngũ Fanimation</p>
        </div>
    </body>
    </html>
    ";
}

function email_build_order_confirmation($confirmationUrl, $orderId) {
    return "
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset='UTF-8'>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .button { display: inline-block; padding: 14px 28px; background: #0b5ed7; color: #fff; text-decoration: none; border-radius: 8px; margin: 20px 0; font-weight: 600; }
            .order-info { background: #f5f7fb; padding: 15px; border-radius: 8px; margin: 20px 0; }
        </style>
    </head>
    <body>
        <div class='container'>
            <h2>Xác nhận đơn hàng</h2>
            <p>Xin chào,</p>
            <p>Cảm ơn bạn đã đặt hàng tại Fanimation!</p>
            <div class='order-info'>
                <p><strong>Mã đơn hàng:</strong> #{$orderId}</p>
            </div>
            <p>Vui lòng click vào nút bên dưới để xác nhận đơn hàng của bạn:</p>
            <a href='{$confirmationUrl}' class='button'>Xác nhận đơn hàng</a>
            <p>Hoặc copy link sau vào trình duyệt:</p>
            <p style='word-break: break-all; color: #0b5ed7;'>{$confirmationUrl}</p>
            <p><strong>Lưu ý:</strong> Link này có hiệu lực trong 24 giờ.</p>
            <p>Trân trọng,<br>Đội ngũ Fanimation</p>
        </div>
    </body>
    </html>
    ";
}

function email_build_order_success($orderId, $orderDetails) {
    $itemsHtml = '';
    if (!empty($orderDetails['items'])) {
        $itemsHtml = '<table style="width: 100%; border-collapse: collapse; margin: 15px 0;">';
        $itemsHtml .= '<tr style="background: #f5f7fb;"><th style="padding: 10px; text-align: left; border-bottom: 1px solid #ddd;">Sản phẩm</th><th style="padding: 10px; text-align: right; border-bottom: 1px solid #ddd;">Số lượng</th><th style="padding: 10px; text-align: right; border-bottom: 1px solid #ddd;">Thành tiền</th></tr>';
        foreach ($orderDetails['items'] as $item) {
            $itemPrice = $item['sale_price'] ?? $item['price'] ?? 0;
            $itemTotal = $itemPrice * ($item['quantity'] ?? 1);
            $itemsHtml .= '<tr><td style="padding: 10px; border-bottom: 1px solid #eee;">' . htmlspecialchars($item['product_name'] ?? 'Sản phẩm') . '</td><td style="padding: 10px; text-align: right; border-bottom: 1px solid #eee;">' . ($item['quantity'] ?? 1) . '</td><td style="padding: 10px; text-align: right; border-bottom: 1px solid #eee;">' . number_format($itemTotal, 0, ',', '.') . ' đ</td></tr>';
        }
        $itemsHtml .= '</table>';
    }
    
    $totalPrice = number_format($orderDetails['total_price'] ?? 0, 0, ',', '.');
    $shippingFee = number_format($orderDetails['shipping_fee'] ?? 0, 0, ',', '.');
    
    return "
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset='UTF-8'>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .success-box { background: #d1fae5; border: 2px solid #10b981; border-radius: 12px; padding: 20px; margin: 20px 0; text-align: center; }
            .order-info { background: #f5f7fb; padding: 15px; border-radius: 8px; margin: 20px 0; }
            .total-row { font-weight: 700; font-size: 1.1em; padding-top: 10px; border-top: 2px solid #ddd; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='success-box'>
                <h2 style='margin: 0; color: #047857;'>Đặt hàng thành công!</h2>
            </div>
            <h2>Cảm ơn bạn đã đặt hàng</h2>
            <p>Xin chào,</p>
            <p>Đơn hàng của bạn đã được tiếp nhận và đang được xử lý.</p>
            <div class='order-info'>
                <p><strong>Mã đơn hàng:</strong> #{$orderId}</p>
                <p><strong>Người nhận:</strong> " . htmlspecialchars($orderDetails['receiver_name'] ?? '') . "</p>
                <p><strong>Số điện thoại:</strong> " . htmlspecialchars($orderDetails['receiver_phone'] ?? '') . "</p>
                <p><strong>Địa chỉ giao hàng:</strong> " . htmlspecialchars($orderDetails['shipping_address'] ?? '') . "</p>
            </div>
            <h3>Chi tiết đơn hàng:</h3>
            {$itemsHtml}
            <div style='text-align: right; margin-top: 15px;'>
                <p>Tạm tính: {$totalPrice} đ</p>
                <p>Phí vận chuyển: {$shippingFee} đ</p>
                <p class='total-row'>Tổng cộng: {$totalPrice} đ</p>
            </div>
            <p>Trân trọng,<br>Đội ngũ Fanimation</p>
        </div>
    </body>
    </html>
    ";
}

