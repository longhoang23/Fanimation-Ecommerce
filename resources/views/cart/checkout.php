<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thanh toán - Fanimation</title>
    <link rel="stylesheet" href="/assets/css/app.css">
    <script src="/assets/js/app.js" type="module" defer></script>
    <style>
        body {
            padding-top: 0 !important;
            margin: 0 !important;
        }
        .app-shell {
            padding-top: 0 !important;
            padding-bottom: 0 !important;
            min-height: auto !important;
        }
        .site-header {
            margin-bottom: 0 !important;
            position: relative !important;
        }
        .checkout-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }
        .checkout-header {
            background: linear-gradient(135deg, #0b5ed7, #00a8e8);
            color: #fff;
            padding: 2rem;
            border-radius: 20px;
            margin-bottom: 2rem;
        }
        .checkout-header h1 {
            margin: 0;
            font-size: 2rem;
        }
        .checkout-content {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 2rem;
        }
        @media (max-width: 768px) {
            .checkout-content {
                grid-template-columns: 1fr;
            }
        }
        .checkout-card {
            background: #fff;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }
        .checkout-card h2 {
            margin: 0 0 1.5rem;
            color: #0b132b;
            font-size: 1.5rem;
        }
        .form-group {
            margin-bottom: 1.5rem;
        }
        .form-group label {
            display: block;
            font-weight: 600;
            color: #405067;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }
        .form-group input,
        .form-group select {
            width: 100%;
            padding: 0.75rem 1rem;
            border-radius: 12px;
            border: 1px solid rgba(11, 19, 43, 0.15);
            font-size: 1rem;
        }
        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #0b5ed7;
            box-shadow: 0 0 0 3px rgba(11, 94, 215, 0.1);
        }
        .cart-item {
            display: flex;
            gap: 1rem;
            padding: 1rem 0;
            border-bottom: 1px solid rgba(11, 19, 43, 0.1);
        }
        .cart-item:last-child {
            border-bottom: none;
        }
        .cart-item-image {
            width: 80px;
            height: 80px;
            border-radius: 8px;
            object-fit: cover;
            background: #f5f7fb;
        }
        .cart-item-details {
            flex: 1;
        }
        .cart-item-name {
            font-weight: 600;
            color: #0b132b;
            margin-bottom: 0.25rem;
        }
        .cart-item-sku {
            font-size: 0.85rem;
            color: #61708a;
            margin-bottom: 0.5rem;
        }
        .cart-item-controls {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-top: 0.5rem;
        }
        .quantity-control {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .quantity-btn {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            border: 1px solid rgba(11, 19, 43, 0.15);
            background: #fff;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }
        .quantity-btn:hover {
            background: #f5f7fb;
        }
        .quantity-input {
            width: 50px;
            text-align: center;
            padding: 0.25rem;
            border: 1px solid rgba(11, 19, 43, 0.15);
            border-radius: 8px;
        }
        .cart-item-price {
            font-weight: 600;
            color: #0b5ed7;
            font-size: 1.1rem;
        }
        .remove-item-btn {
            background: none;
            border: none;
            color: #ef4444;
            cursor: pointer;
            padding: 0.25rem;
            font-size: 0.9rem;
        }
        .remove-item-btn:hover {
            text-decoration: underline;
        }
        .order-summary {
            background: #f5f7fb;
            border-radius: 12px;
            padding: 1.5rem;
        }
        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 1rem;
            color: #61708a;
        }
        .summary-row.total {
            font-size: 1.2rem;
            font-weight: 700;
            color: #0b132b;
            padding-top: 1rem;
            border-top: 2px solid rgba(11, 19, 43, 0.1);
            margin-top: 1rem;
        }
        .btn-primary {
            background: #0b5ed7;
            color: #fff;
            border: none;
            padding: 1rem 2rem;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
            font-size: 1rem;
        }
        .btn-primary:hover {
            background: #0a4fc7;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(11, 94, 215, 0.3);
        }
        .btn-primary:disabled {
            background: #9ca3af;
            cursor: not-allowed;
            transform: none;
        }
        .empty-cart {
            text-align: center;
            padding: 3rem;
            color: #61708a;
        }
        .payment-methods {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }
        .payment-method-option {
            border: 2px solid rgba(11, 19, 43, 0.15);
            border-radius: 12px;
            padding: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        .payment-method-option:hover {
            border-color: #0b5ed7;
            background: rgba(11, 94, 215, 0.05);
        }
        .payment-method-option input[type="radio"] {
            width: 20px;
            height: 20px;
            cursor: pointer;
        }
        .payment-method-option input[type="radio"]:checked + .payment-method-content {
            color: #0b5ed7;
        }
        .payment-method-content {
            flex: 1;
        }
        .payment-method-title {
            font-weight: 600;
            margin-bottom: 0.25rem;
        }
        .payment-method-description {
            font-size: 0.9rem;
            color: #61708a;
        }
        .qr-code-section {
            margin-top: 1.5rem;
            padding: 1.5rem;
            background: #f5f7fb;
            border-radius: 12px;
            text-align: center;
            display: none;
        }
        .qr-code-section.active {
            display: block;
        }
        .qr-code-section img {
            max-width: 250px;
            width: 100%;
            height: auto;
            border-radius: 12px;
            margin: 1rem 0;
        }
        .qr-code-section p {
            margin: 0.5rem 0;
            color: #61708a;
            font-size: 0.9rem;
        }
        .bank-account-info {
            margin-top: 1.5rem;
            padding: 1.25rem;
            background: #fff;
            border-radius: 12px;
            border: 1px solid rgba(11, 19, 43, 0.1);
            text-align: left;
        }
        .bank-account-info h4 {
            margin: 0 0 1rem 0;
            color: #0b132b;
            font-size: 1rem;
            font-weight: 600;
            text-align: center;
        }
        .bank-info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.75rem 0;
            border-bottom: 1px solid rgba(11, 19, 43, 0.05);
        }
        .bank-info-row:last-child {
            border-bottom: none;
        }
        .bank-info-label {
            color: #61708a;
            font-size: 0.9rem;
            font-weight: 500;
        }
        .bank-info-value {
            color: #0b132b;
            font-size: 0.95rem;
            font-weight: 600;
            text-align: right;
        }
        .bank-info-value.copyable {
            cursor: pointer;
            color: #0b5ed7;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            justify-content: flex-end;
        }
        .bank-info-value.copyable:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="app-shell">
        <?php include __DIR__ . '/../partials/header.php'; ?>
    </div>

    <div class="checkout-container">
        <div class="checkout-header">
            <h1>Thanh toán</h1>
        </div>

        <?php if ($error = session_flash('error')): ?>
            <div class="alert alert-error" style="background: rgba(239, 68, 68, 0.15); color: #b91c1c; padding: 1rem; border-radius: 12px; margin-bottom: 1.5rem;">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <?php if (empty($cartItems)): ?>
            <div class="checkout-card">
                <div class="empty-cart">
                    <p>Giỏ hàng của bạn đang trống.</p>
                    <a href="/" class="btn-primary" style="display: inline-block; margin-top: 1rem; text-decoration: none; text-align: center;">
                        Tiếp tục mua sắm
                    </a>
                </div>
            </div>
        <?php else: ?>
            <div class="checkout-content">
                <!-- Form thông tin giao hàng -->
                <div class="checkout-card">
                    <h2>Thông tin giao hàng</h2>
                    <?php if ($isGuest): ?>
                        <!-- Form cho khách hàng không đăng nhập -->
                        <form method="POST" action="/checkout/place-order" id="checkoutForm">
                            <div class="form-group">
                                <label for="guest_name">Họ và tên người nhận *</label>
                                <input type="text" id="guest_name" name="receiver_name" required>
                            </div>
                            <div class="form-group">
                                <label for="guest_phone">Số điện thoại *</label>
                                <input type="tel" id="guest_phone" name="receiver_phone" required>
                            </div>
                            <div class="form-group">
                                <label for="guest_email">Email *</label>
                                <input type="email" id="guest_email" name="guest_email" required>
                            </div>
                            <div class="form-group">
                                <label for="guest_address">Địa chỉ giao hàng *</label>
                                <textarea id="guest_address" name="shipping_address" rows="3" required style="width: 100%; padding: 0.75rem 1rem; border-radius: 12px; border: 1px solid rgba(11, 19, 43, 0.15); font-size: 1rem; font-family: inherit;"></textarea>
                            </div>
                            <div class="form-group">
                                <label style="margin-bottom: 1rem; display: block;">Phương thức thanh toán *</label>
                                <div class="payment-methods">
                                    <label class="payment-method-option">
                                        <input type="radio" name="payment_method" value="cod" required>
                                        <div class="payment-method-content">
                                            <div class="payment-method-title">Thanh toán khi nhận hàng (COD)</div>
                                            <div class="payment-method-description">Thanh toán bằng tiền mặt khi nhận được hàng. Bạn sẽ nhận link xác nhận qua email.</div>
                                        </div>
                                    </label>
                                    <label class="payment-method-option">
                                        <input type="radio" name="payment_method" value="bank_transfer" required>
                                        <div class="payment-method-content">
                                            <div class="payment-method-title">Chuyển khoản ngân hàng</div>
                                            <div class="payment-method-description">Quét mã QR để chuyển khoản</div>
                                        </div>
                                    </label>
                                    <label class="payment-method-option">
                                        <input type="radio" name="payment_method" value="momo" required>
                                        <div class="payment-method-content">
                                            <div class="payment-method-title">Ví điện tử MoMo</div>
                                            <div class="payment-method-description">Thanh toán nhanh chóng và an toàn qua ví điện tử MoMo</div>
                                        </div>
                                    </label>
                                </div>
                                <div class="qr-code-section" id="qrCodeSection">
                                    <p style="font-weight: 600; color: #0b132b; margin-bottom: 0.5rem;">Quét mã QR để thanh toán</p>
                                    <img src="/assets/images/QRCode.png" alt="QR Code thanh toán">
                                    <p>Vui lòng quét mã QR bằng ứng dụng ngân hàng của bạn</p>
                                    
                                    <div class="bank-account-info">
                                        <h4>Thông tin tài khoản</h4>
                                        <div class="bank-info-row">
                                            <span class="bank-info-label">Số tài khoản:</span>
                                            <span class="bank-info-value copyable" onclick="copyToClipboard('1234567890', this)">
                                                1234567890
                                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                                                    <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                                                </svg>
                                            </span>
                                        </div>
                                        <div class="bank-info-row">
                                            <span class="bank-info-label">Chủ tài khoản:</span>
                                            <span class="bank-info-value">CÔNG TY TNHH FANIMATION</span>
                                        </div>
                                        <div class="bank-info-row">
                                            <span class="bank-info-label">Ngân hàng:</span>
                                            <span class="bank-info-value">Vietcombank</span>
                                        </div>
                                    </div>
                                    
                                    <p style="font-size: 0.85rem; color: #61708a; margin-top: 1rem;">Sau khi chuyển khoản thành công, đơn hàng sẽ được xử lý trong vòng 24 giờ</p>
                                </div>
                                <div class="qr-code-section" id="momoQrSection">
                                    <p style="font-weight: 600; color: #0b132b; margin-bottom: 0.5rem;">Quét mã QR MoMo để thanh toán</p>
                                    <div id="momoQrCodeContainer" style="min-height: 200px; display: flex; align-items: center; justify-content: center;">
                                        <p style="color: #61708a;">Đang tải mã QR...</p>
                                    </div>
                                    <div id="momoAmountInfo" style="margin-top: 1rem; padding: 1rem; background: #fff; border-radius: 8px; display: none;">
                                        <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                                            <span style="color: #61708a;">Tạm tính:</span>
                                            <span id="momoSubtotal" style="font-weight: 600; color: #0b132b;"></span>
                                        </div>
                                        <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                                            <span style="color: #61708a;">Phí vận chuyển:</span>
                                            <span id="momoShippingFee" style="font-weight: 600; color: #0b132b;"></span>
                                        </div>
                                        <div style="display: flex; justify-content: space-between; padding-top: 0.5rem; border-top: 1px solid rgba(11, 19, 43, 0.1);">
                                            <span style="color: #0b132b; font-weight: 600;">Tổng cộng:</span>
                                            <span id="momoTotal" style="font-weight: 700; color: #0b5ed7; font-size: 1.1rem;"></span>
                                        </div>
                                    </div>
                                    <p style="font-size: 0.85rem; color: #61708a; margin-top: 1rem;">Quét mã QR bằng ứng dụng MoMo để thanh toán</p>
                                </div>
                            </div>
                        </form>
                    <?php else: ?>
                        <!-- Form cho khách hàng đã đăng nhập -->
                        <form method="POST" action="/checkout/place-order" id="checkoutForm">
                            <div class="form-group">
                                <label for="receiver_name">Họ và tên người nhận *</label>
                                <input type="text" id="receiver_name" name="receiver_name" value="<?= htmlspecialchars($user['full_name'] ?? '') ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="receiver_phone">Số điện thoại *</label>
                                <input type="tel" id="receiver_phone" name="receiver_phone" value="<?= htmlspecialchars($user['phone'] ?? '') ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="shipping_address">Địa chỉ giao hàng *</label>
                                <textarea id="shipping_address" name="shipping_address" rows="3" required style="width: 100%; padding: 0.75rem 1rem; border-radius: 12px; border: 1px solid rgba(11, 19, 43, 0.15); font-size: 1rem; font-family: inherit;"><?= htmlspecialchars($user['address'] ?? '') ?></textarea>
                            </div>
                            <div class="form-group">
                                <label style="margin-bottom: 1rem; display: block;">Phương thức thanh toán *</label>
                                <div class="payment-methods">
                                    <label class="payment-method-option">
                                        <input type="radio" name="payment_method" value="cod" required>
                                        <div class="payment-method-content">
                                            <div class="payment-method-title">Thanh toán khi nhận hàng (COD)</div>
                                            <div class="payment-method-description">Thanh toán bằng tiền mặt khi nhận được hàng. Bạn sẽ nhận link xác nhận qua email.</div>
                                        </div>
                                    </label>
                                    <label class="payment-method-option">
                                        <input type="radio" name="payment_method" value="bank_transfer" required>
                                        <div class="payment-method-content">
                                            <div class="payment-method-title">Chuyển khoản ngân hàng</div>
                                            <div class="payment-method-description">Quét mã QR để chuyển khoản</div>
                                        </div>
                                    </label>
                                    <label class="payment-method-option">
                                        <input type="radio" name="payment_method" value="momo" required>
                                        <div class="payment-method-content">
                                            <div class="payment-method-title">Ví điện tử MoMo</div>
                                            <div class="payment-method-description">Thanh toán nhanh chóng và an toàn qua ví điện tử MoMo</div>
                                        </div>
                                    </label>
                                </div>
                                <div class="qr-code-section" id="qrCodeSectionLoggedIn">
                                    <p style="font-weight: 600; color: #0b132b; margin-bottom: 0.5rem;">Quét mã QR để thanh toán</p>
                                    <img src="/assets/images/QRCode.png" alt="QR Code thanh toán">
                                    <p>Vui lòng quét mã QR bằng ứng dụng ngân hàng của bạn</p>
                                    
                                    <div class="bank-account-info">
                                        <h4>Thông tin tài khoản</h4>
                                        <div class="bank-info-row">
                                            <span class="bank-info-label">Số tài khoản:</span>
                                            <span class="bank-info-value copyable" onclick="copyToClipboard('1234567890', this)">
                                                1234567890
                                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                                                    <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                                                </svg>
                                            </span>
                                        </div>
                                        <div class="bank-info-row">
                                            <span class="bank-info-label">Chủ tài khoản:</span>
                                            <span class="bank-info-value">CÔNG TY TNHH FANIMATION</span>
                                        </div>
                                        <div class="bank-info-row">
                                            <span class="bank-info-label">Ngân hàng:</span>
                                            <span class="bank-info-value">Vietcombank</span>
                                        </div>
                                    </div>
                                    
                                    <p style="font-size: 0.85rem; color: #61708a; margin-top: 1rem;">Sau khi chuyển khoản thành công, đơn hàng sẽ được xử lý trong vòng 24 giờ</p>
                                </div>
                                <div class="qr-code-section" id="momoQrSectionLoggedIn">
                                    <p style="font-weight: 600; color: #0b132b; margin-bottom: 0.5rem;">Quét mã QR MoMo để thanh toán</p>
                                    <div id="momoQrCodeContainerLoggedIn" style="min-height: 200px; display: flex; align-items: center; justify-content: center;">
                                        <p style="color: #61708a;">Đang tải mã QR...</p>
                                    </div>
                                    <div id="momoAmountInfoLoggedIn" style="margin-top: 1rem; padding: 1rem; background: #fff; border-radius: 8px; display: none;">
                                        <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                                            <span style="color: #61708a;">Tạm tính:</span>
                                            <span id="momoSubtotalLoggedIn" style="font-weight: 600; color: #0b132b;"></span>
                                        </div>
                                        <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                                            <span style="color: #61708a;">Phí vận chuyển:</span>
                                            <span id="momoShippingFeeLoggedIn" style="font-weight: 600; color: #0b132b;"></span>
                                        </div>
                                        <div style="display: flex; justify-content: space-between; padding-top: 0.5rem; border-top: 1px solid rgba(11, 19, 43, 0.1);">
                                            <span style="color: #0b132b; font-weight: 600;">Tổng cộng:</span>
                                            <span id="momoTotalLoggedIn" style="font-weight: 700; color: #0b5ed7; font-size: 1.1rem;"></span>
                                        </div>
                                    </div>
                                    <p style="font-size: 0.85rem; color: #61708a; margin-top: 1rem;">Quét mã QR bằng ứng dụng MoMo để thanh toán</p>
                                </div>
                            </div>
                        </form>
                    <?php endif; ?>
                </div>

                <!-- Tóm tắt đơn hàng -->
                <div class="checkout-card">
                    <h2>Đơn hàng của bạn</h2>
                    <div id="cart-items">
                        <?php foreach ($cartItems as $item): ?>
                            <div class="cart-item" data-cart-id="<?= htmlspecialchars($item['id'] ?? '') ?>" data-product-id="<?= htmlspecialchars($item['product_id']) ?>">
                                <?php if (!empty($item['product_image'])): ?>
                                    <img src="<?= htmlspecialchars($item['product_image']) ?>" alt="<?= htmlspecialchars($item['product_name']) ?>" class="cart-item-image">
                                <?php else: ?>
                                    <div class="cart-item-image"></div>
                                <?php endif; ?>
                                <div class="cart-item-details">
                                    <div class="cart-item-name"><?= htmlspecialchars($item['product_name'] ?? 'Sản phẩm') ?></div>
                                    <div class="cart-item-sku">SKU: <?= htmlspecialchars($item['product_sku'] ?? '') ?></div>
                                    <div class="cart-item-controls">
                                        <div class="quantity-control">
                                            <button type="button" class="quantity-btn" data-action="decrease">-</button>
                                            <input type="number" class="quantity-input" value="<?= htmlspecialchars($item['quantity']) ?>" min="1" data-cart-id="<?= htmlspecialchars($item['id'] ?? '') ?>" data-product-id="<?= htmlspecialchars($item['product_id']) ?>">
                                            <button type="button" class="quantity-btn" data-action="increase">+</button>
                                        </div>
                                        <button type="button" class="remove-item-btn" data-cart-id="<?= htmlspecialchars($item['id'] ?? '') ?>" data-product-id="<?= htmlspecialchars($item['product_id']) ?>">Xóa</button>
                                    </div>
                                </div>
                                <div class="cart-item-price">
                                    <?= number_format((float) ($item['product_sale_price'] ?? $item['product_price'] ?? 0) * (int) $item['quantity'], 0, ',', '.') ?> đ
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="order-summary" data-subtotal="<?= $total ?>">
                        <div class="summary-row">
                            <span>Tạm tính:</span>
                            <span id="subtotal"><?= number_format($total, 0, ',', '.') ?> đ</span>
                        </div>
                        <div class="summary-row">
                            <span>Phí vận chuyển:</span>
                            <span id="shipping-fee">
                                <?php 
                                $shippingFee = ($total >= 200000) ? 0 : 30000;
                                if ($shippingFee == 0) {
                                    echo '<span style="color: #059669; font-weight: 600;">Miễn phí</span>';
                                } else {
                                    echo number_format($shippingFee, 0, ',', '.') . ' đ';
                                }
                                ?>
                            </span>
                        </div>
                        <div id="free-shipping-notice" class="summary-row" style="font-size: 0.85rem; color: #059669; font-weight: 500; <?= ($total >= 200000) ? 'display: none;' : '' ?>">
                            <span>💡 Mua thêm <span id="remaining-amount"><?= number_format(200000 - $total, 0, ',', '.') ?></span> đ để được miễn phí vận chuyển</span>
                        </div>
                        <div class="summary-row total">
                            <span>Tổng cộng:</span>
                            <span id="total-price"><?= number_format($total + $shippingFee, 0, ',', '.') ?> đ</span>
                        </div>
                    </div>
                    <button type="submit" form="checkoutForm" class="btn-primary" style="margin-top: 1.5rem;">
                        Đặt hàng
                    </button>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <script>
        // Cart quantity controls
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.quantity-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const input = this.parentElement.querySelector('.quantity-input');
                    const cartId = input.dataset.cartId;
                    const productId = input.dataset.productId;
                    let quantity = parseInt(input.value) || 1;
                    
                    if (this.dataset.action === 'increase') {
                        quantity++;
                    } else if (this.dataset.action === 'decrease') {
                        quantity = Math.max(1, quantity - 1);
                    }
                    
                    updateQuantity(cartId, productId, quantity);
                });
            });

            // Remove item
            document.querySelectorAll('.remove-item-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const cartId = this.dataset.cartId;
                    const productId = this.dataset.productId;
                    if (confirm('Bạn có chắc muốn xóa sản phẩm này khỏi giỏ hàng?')) {
                        removeItem(cartId, productId);
                    }
                });
            });
        });

        async function updateQuantity(cartId, productId, quantity) {
            try {
                const response = await fetch('/api/cart/update', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ cart_id: cartId || 0, product_id: productId, quantity: quantity })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    location.reload(); // Reload để cập nhật UI
                } else {
                    alert(data.message || 'Không thể cập nhật số lượng');
                }
            } catch (error) {
                console.error('Error updating quantity:', error);
                alert('Có lỗi xảy ra, vui lòng thử lại');
            }
        }

        async function removeItem(cartId, productId) {
            try {
                const response = await fetch('/api/cart/remove', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ cart_id: cartId || 0, product_id: productId })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    location.reload(); // Reload để cập nhật UI
                } else {
                    alert(data.message || 'Không thể xóa sản phẩm');
                }
            } catch (error) {
                console.error('Error removing item:', error);
                alert('Có lỗi xảy ra, vui lòng thử lại');
            }
        }

        // Payment method change handler
        document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
            radio.addEventListener('change', function() {
                const qrSection = document.getElementById('qrCodeSection') || document.getElementById('qrCodeSectionLoggedIn');
                const momoQrSection = document.getElementById('momoQrSection') || document.getElementById('momoQrSectionLoggedIn');
                
                // Hide all QR sections first
                if (qrSection) {
                    qrSection.classList.remove('active');
                }
                if (momoQrSection) {
                    momoQrSection.classList.remove('active');
                }
                
                // Show appropriate QR section
                if (this.value === 'bank_transfer' && qrSection) {
                    qrSection.classList.add('active');
                } else if (this.value === 'momo' && momoQrSection) {
                    momoQrSection.classList.add('active');
                    loadMoMoQRCode();
                }
            });
        });
        
        // Load MoMo QR Code
        async function loadMoMoQRCode() {
            const container = document.getElementById('momoQrCodeContainer') || document.getElementById('momoQrCodeContainerLoggedIn');
            const amountInfo = document.getElementById('momoAmountInfo') || document.getElementById('momoAmountInfoLoggedIn');
            const isLoggedIn = !!document.getElementById('momoQrCodeContainerLoggedIn');
            
            if (!container) return;
            
            container.innerHTML = '<p style="color: #61708a;">Đang tải mã QR...</p>';
            if (amountInfo) {
                amountInfo.style.display = 'none';
            }
            
            try {
                const response = await fetch('/api/payment/momo/qrcode');
                const data = await response.json();
                
                if (data.success && data.qrCodeUrl) {
                    container.innerHTML = `<img src="${data.qrCodeUrl}" alt="QR Code MoMo" style="max-width: 300px; width: 100%; height: auto; border-radius: 12px;">`;
                    
                    // Display amount info
                    if (data.amount && amountInfo) {
                        const subtotal = data.subtotal || 0;
                        const shippingFee = data.shippingFee || 0;
                        const total = data.amount;
                        
                        const subtotalEl = document.getElementById(isLoggedIn ? 'momoSubtotalLoggedIn' : 'momoSubtotal');
                        const shippingFeeEl = document.getElementById(isLoggedIn ? 'momoShippingFeeLoggedIn' : 'momoShippingFee');
                        const totalEl = document.getElementById(isLoggedIn ? 'momoTotalLoggedIn' : 'momoTotal');
                        
                        if (subtotalEl) subtotalEl.textContent = formatCurrency(subtotal);
                        if (shippingFeeEl) shippingFeeEl.textContent = formatCurrency(shippingFee);
                        if (totalEl) totalEl.textContent = formatCurrency(total);
                        amountInfo.style.display = 'block';
                    }
                } else {
                    const errorMsg = data.message || 'Không thể tải mã QR. Vui lòng thử lại.';
                    let errorHtml = `<p style="color: #dc3545; margin-bottom: 0.5rem;">${errorMsg}</p>`;
                    if (data.note) {
                        errorHtml += `<p style="color: #61708a; font-size: 0.9rem;">${data.note}</p>`;
                    }
                    container.innerHTML = errorHtml;
                }
            } catch (error) {
                console.error('Error loading MoMo QR code:', error);
                container.innerHTML = '<p style="color: #dc3545;">Có lỗi xảy ra khi tải mã QR.</p><p style="color: #61708a; font-size: 0.9rem; margin-top: 0.5rem;">Bạn vẫn có thể đặt hàng và sẽ được chuyển đến trang thanh toán MoMo.</p>';
            }
        }
        
        // Format currency
        function formatCurrency(amount) {
            return new Intl.NumberFormat('vi-VN', {
                style: 'currency',
                currency: 'VND'
            }).format(amount);
        }

        // Copy to clipboard function
        function copyToClipboard(text, element) {
            navigator.clipboard.writeText(text).then(function() {
                const originalText = element.innerHTML;
                element.innerHTML = 'Đã copy! <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"></polyline></svg>';
                element.style.color = '#059669';
                setTimeout(function() {
                    element.innerHTML = originalText;
                    element.style.color = '#0b5ed7';
                }, 2000);
            }).catch(function(err) {
                console.error('Failed to copy:', err);
                alert('Không thể copy, vui lòng copy thủ công: ' + text);
            });
        }
    </script>
</body>
</html>

