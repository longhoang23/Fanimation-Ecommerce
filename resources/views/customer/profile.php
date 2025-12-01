<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thông tin khách hàng - Fanimation</title>
    <link rel="stylesheet" href="/assets/css/app.css">
    <style>
        body {
            padding-top: 0;
            margin: 0;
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
        .profile-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }
        .profile-header {
            background: linear-gradient(135deg, #0b5ed7, #00a8e8);
            color: #fff;
            padding: 2rem;
            border-radius: 20px;
            margin-bottom: 2rem;
        }
        .profile-header h1 {
            margin: 0;
            font-size: 2rem;
        }
        .profile-content {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 2rem;
        }
        @media (max-width: 768px) {
            .profile-content {
                grid-template-columns: 1fr;
            }
        }
        .profile-card {
            background: #fff;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }
        .profile-card h2 {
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
        .btn-primary {
            background: #0b5ed7;
            color: #fff;
            border: none;
            padding: 0.75rem 2rem;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            background: #0a4fc7;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(11, 94, 215, 0.3);
        }
        .alert {
            padding: 1rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
        }
        .alert-success {
            background: rgba(34, 197, 94, 0.15);
            color: #047857;
        }
        .alert-error {
            background: rgba(239, 68, 68, 0.15);
            color: #b91c1c;
        }
        .orders-section {
            margin-top: 2rem;
        }
        .status-filter {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
            margin-bottom: 1.5rem;
        }
        .status-btn {
            padding: 0.5rem 1rem;
            border-radius: 999px;
            border: 1px solid rgba(11, 19, 43, 0.15);
            background: #fff;
            color: #405067;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 0.9rem;
        }
        .status-btn:hover,
        .status-btn.active {
            background: #0b5ed7;
            color: #fff;
            border-color: #0b5ed7;
        }
        .order-card {
            border: 1px solid rgba(11, 19, 43, 0.1);
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            transition: all 0.3s ease;
        }
        .order-card:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
            flex-wrap: wrap;
            gap: 1rem;
        }
        .order-id {
            font-weight: 600;
            color: #0b132b;
        }
        .order-status {
            padding: 0.25rem 0.75rem;
            border-radius: 999px;
            font-size: 0.85rem;
            font-weight: 600;
        }
        .order-status.pending { background: #fef3c7; color: #92400e; }
        .order-status.processing { background: #dbeafe; color: #1e40af; }
        .order-status.shipping { background: #e0e7ff; color: #3730a3; }
        .order-status.delivered { background: #d1fae5; color: #065f46; }
        .order-status.completed { background: #dcfce7; color: #166534; }
        .order-status.cancelled { background: #fee2e2; color: #991b1b; }
        .order-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 1rem;
        }
        .order-info-item {
            font-size: 0.9rem;
            color: #61708a;
        }
        .order-info-item strong {
            color: #0b132b;
        }
        .order-items {
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px solid rgba(11, 19, 43, 0.1);
        }
        .order-item {
            display: flex;
            gap: 1rem;
            margin-bottom: 1rem;
        }
        .order-item-image {
            width: 60px;
            height: 60px;
            border-radius: 8px;
            object-fit: cover;
            background: #f5f7fb;
        }
        .order-item-details {
            flex: 1;
        }
        .order-item-name {
            font-weight: 600;
            color: #0b132b;
            margin-bottom: 0.25rem;
        }
        .order-item-sku {
            font-size: 0.85rem;
            color: #61708a;
        }
        .order-item-price {
            font-weight: 600;
            color: #0b5ed7;
        }
        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #61708a;
        }
        .user-info-display {
            display: grid;
            gap: 1.5rem;
        }
        .info-row {
            display: grid;
            grid-template-columns: 150px 1fr;
            gap: 1rem;
            padding: 0.75rem 0;
            border-bottom: 1px solid rgba(11, 19, 43, 0.1);
        }
        .info-row:last-child {
            border-bottom: none;
        }
        .info-row strong {
            color: #405067;
            font-weight: 600;
        }
        .info-row span {
            color: #0b132b;
        }
    </style>
</head>
<body>
    <?php
    // Include header
    $user = auth_user();
    ?>
    <div class="app-shell">
        <header class="site-header">
            <div class="header-banner" aria-hidden="true"></div>
            <div class="header-inner">
                <div class="brand">
                    <a href="/" style="display: flex; align-items: center; gap: 0.75rem; text-decoration: none; color: inherit;">
                        <div class="brand-logo">F</div>
                        <div class="brand-text">
                            <span class="brand-title">Fanimation</span>
                            <span class="brand-tagline">Smart Living • Better Air</span>
                        </div>
                    </a>
                </div>
                <div class="header-actions">
                    <?php if ($user): ?>
                        <?php
                        $cartCount = 0;
                        try {
                            $cartCount = cart_count_items((int) $user['id']);
                        } catch (\Exception $e) {
                            // Ignore error
                        }
                        ?>
                        <a href="/checkout" class="cart-button" title="Giỏ hàng">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 3H6.28l-.31-1.243A1 1 0 005 1H3zM16 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM6.5 18a1.5 1.5 0 100-3 1.5 1.5 0 000 3z"/>
                            </svg>
                            <?php if ($cartCount > 0): ?>
                                <span id="cart-count" class="cart-badge"><?= $cartCount ?></span>
                            <?php else: ?>
                                <span id="cart-count" class="cart-badge" style="display: none;">0</span>
                            <?php endif; ?>
                        </a>
                        <div class="user-menu">
                            <div class="user-info-dropdown">
                                <div class="user-avatar">
                                    <span><?= strtoupper(substr($user['full_name'] ?? $user['username'], 0, 1)) ?></span>
                                </div>
                                <div class="user-details">
                                    <div class="user-name"><?= htmlspecialchars($user['full_name'] ?? $user['username']) ?></div>
                                    <div class="user-role"><?= htmlspecialchars($user['role'] === 'admin' ? 'Quản trị viên' : 'Khách hàng') ?></div>
                                </div>
                                <svg class="dropdown-arrow" width="16" height="16" viewBox="0 0 16 16" fill="currentColor">
                                    <path d="M8 11L3 6h10z"/>
                                </svg>
                            </div>
                            <div class="user-dropdown-menu">
                                <div class="dropdown-header">
                                    <div class="user-avatar-large">
                                        <span><?= strtoupper(substr($user['full_name'] ?? $user['username'], 0, 1)) ?></span>
                                    </div>
                                    <div>
                                        <div class="user-name-large"><?= htmlspecialchars($user['full_name'] ?? $user['username']) ?></div>
                                        <div class="user-email"><?= htmlspecialchars($user['email'] ?? '') ?></div>
                                    </div>
                                </div>
                                <div class="dropdown-divider"></div>
                                <?php if (auth_is_admin()): ?>
                                    <a href="/admin" class="dropdown-item">
                                        <svg width="18" height="18" viewBox="0 0 20 20" fill="currentColor">
                                            <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"/>
                                            <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"/>
                                        </svg>
                                        <span>Quản trị</span>
                                    </a>
                                <?php else: ?>
                                    <a href="/customer/profile" class="dropdown-item">
                                        <svg width="18" height="18" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                                        </svg>
                                        <span>Thông tin khách hàng</span>
                                    </a>
                                <?php endif; ?>
                                <a href="/logout" class="dropdown-item dropdown-item-danger">
                                    <svg width="18" height="18" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M3 3a1 1 0 00-1 1v12a1 1 0 001 1h12a1 1 0 001-1V4a1 1 0 00-1-1H3zm12 1H4v12h11V4z" clip-rule="evenodd"/>
                                        <path fill-rule="evenodd" d="M9 9a1 1 0 000 2h3a1 1 0 100-2H9z" clip-rule="evenodd"/>
                                        <path fill-rule="evenodd" d="M9 3a1 1 0 012 0v4a1 1 0 11-2 0V3z" clip-rule="evenodd"/>
                                    </svg>
                                    <span>Đăng xuất</span>
                                </a>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="auth-buttons">
                            <a href="/login" class="btn btn-outline btn-sm">Đăng nhập</a>
                            <a href="/register" class="btn btn-primary btn-sm">Đăng ký</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </header>
    </div>

    <div class="profile-container">
        <div class="profile-header">
            <h1>Thông tin khách hàng</h1>
        </div>

        <?php if ($success = session_flash('success')): ?>
            <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <?php if ($error = session_flash('error')): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <div class="profile-content">
            <!-- Thông tin khách hàng -->
            <div class="profile-card">
                <h2>Thông tin khách hàng</h2>
                <div class="user-info-display">
                    <div class="info-row">
                        <strong>Họ và tên:</strong>
                        <span><?= htmlspecialchars($user['full_name'] ?? '') ?></span>
                    </div>
                    <div class="info-row">
                        <strong>Email:</strong>
                        <span><?= htmlspecialchars($user['email'] ?? '') ?></span>
                    </div>
                    <div class="info-row">
                        <strong>Số điện thoại:</strong>
                        <span><?= htmlspecialchars($user['phone'] ?? 'Chưa cập nhật') ?></span>
                    </div>
                    <div class="info-row">
                        <strong>Địa chỉ:</strong>
                        <span><?= htmlspecialchars($user['address'] ?? 'Chưa cập nhật') ?></span>
                    </div>
                    <?php if (!empty($user['province_name']) || !empty($user['ward_name'])): ?>
                        <div class="info-row">
                            <strong>Tỉnh/Thành phố - Phường/Xã:</strong>
                            <span>
                                <?= htmlspecialchars(trim(($user['province_name'] ?? '') . ' - ' . ($user['ward_name'] ?? ''), ' - ')) ?>
                            </span>
                        </div>
                    <?php endif; ?>
                    <div class="info-row">
                        <strong>Vai trò:</strong>
                        <span><?= htmlspecialchars($user['role'] === 'admin' ? 'Quản trị viên' : 'Khách hàng') ?></span>
                    </div>
                </div>
                <div style="margin-top: 2rem;">
                    <a href="/customer/profile/edit" class="btn-primary" style="display: inline-block; text-decoration: none; text-align: center;">
                        Cập nhật thông tin
                    </a>
                </div>
            </div>

            <!-- Quản lý đơn hàng -->
            <div class="profile-card orders-section">
                <h2>Quản lý đơn hàng</h2>
                
                <div class="status-filter">
                    <a href="/customer/profile" class="status-btn <?= $currentStatus === null ? 'active' : '' ?>">Tất cả</a>
                    <?php foreach ($statuses as $key => $label): ?>
                        <a href="/customer/profile?status=<?= urlencode($key) ?>" class="status-btn <?= $currentStatus === $key ? 'active' : '' ?>">
                            <?= htmlspecialchars($label) ?>
                        </a>
                    <?php endforeach; ?>
                </div>

                <?php if (empty($orders)): ?>
                    <div class="empty-state">
                        <p>Bạn chưa có đơn hàng nào.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($orders as $order): ?>
                        <div class="order-card">
                            <div class="order-header">
                                <div>
                                    <div class="order-id">Đơn hàng #<?= htmlspecialchars($order['id']) ?></div>
                                    <div class="order-info-item" style="margin-top: 0.25rem;">
                                        Ngày đặt: <?= date('d/m/Y H:i', strtotime($order['created_at'])) ?>
                                    </div>
                                </div>
                                <span class="order-status <?= htmlspecialchars($order['status']) ?>">
                                    <?= htmlspecialchars($statuses[$order['status']] ?? $order['status']) ?>
                                </span>
                            </div>
                            
                            <div class="order-info">
                                <div class="order-info-item">
                                    <strong>Người nhận:</strong> <?= htmlspecialchars($order['receiver_name']) ?>
                                </div>
                                <div class="order-info-item">
                                    <strong>SĐT:</strong> <?= htmlspecialchars($order['receiver_phone']) ?>
                                </div>
                                <div class="order-info-item">
                                    <strong>Địa chỉ:</strong> <?= htmlspecialchars($order['shipping_address']) ?>
                                </div>
                                <div class="order-info-item">
                                    <strong>Phương thức:</strong> <?= htmlspecialchars($order['payment_method'] ?? 'Chưa chọn') ?>
                                </div>
                                <div class="order-info-item">
                                    <strong>Tổng tiền:</strong> 
                                    <span style="color: #0b5ed7; font-weight: 600;">
                                        <?= number_format((float) $order['total_price'], 0, ',', '.') ?> đ
                                    </span>
                                </div>
                            </div>

                            <?php if (!empty($order['items'])): ?>
                                <div class="order-items">
                                    <strong style="display: block; margin-bottom: 0.75rem;">Sản phẩm:</strong>
                                    <?php foreach ($order['items'] as $item): ?>
                                        <div class="order-item">
                                            <?php if (!empty($item['product_image'])): ?>
                                                <img src="<?= htmlspecialchars($item['product_image']) ?>" alt="<?= htmlspecialchars($item['product_name']) ?>" class="order-item-image">
                                            <?php else: ?>
                                                <div class="order-item-image"></div>
                                            <?php endif; ?>
                                            <div class="order-item-details">
                                                <div class="order-item-name"><?= htmlspecialchars($item['product_name'] ?? 'Sản phẩm') ?></div>
                                                <div class="order-item-sku">SKU: <?= htmlspecialchars($item['product_sku'] ?? '') ?></div>
                                                <div style="margin-top: 0.5rem;">
                                                    <span>Số lượng: <?= htmlspecialchars($item['quantity']) ?></span>
                                                    <span style="margin-left: 1rem;" class="order-item-price">
                                                        <?= number_format((float) ($item['sale_price'] ?? $item['price']) * (int) $item['quantity'], 0, ',', '.') ?> đ
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        // User dropdown menu
        document.addEventListener('DOMContentLoaded', function() {
            const userMenu = document.querySelector('.user-menu');
            if (userMenu) {
                const dropdownToggle = userMenu.querySelector('.user-info-dropdown');
                const dropdownMenu = userMenu.querySelector('.user-dropdown-menu');
                
                dropdownToggle.addEventListener('click', function(e) {
                    e.stopPropagation();
                    userMenu.classList.toggle('active');
                    
                    if (userMenu.classList.contains('active')) {
                        // Calculate position for fixed dropdown
                        const rect = dropdownToggle.getBoundingClientRect();
                        dropdownMenu.style.top = (rect.bottom + 8) + 'px';
                        dropdownMenu.style.right = (window.innerWidth - rect.right) + 'px';
                    }
                });
                
                // Close dropdown when clicking outside
                document.addEventListener('click', function(e) {
                    if (!userMenu.contains(e.target)) {
                        userMenu.classList.remove('active');
                    }
                });
                
                // Reposition on scroll
                window.addEventListener('scroll', function() {
                    if (userMenu.classList.contains('active')) {
                        const rect = dropdownToggle.getBoundingClientRect();
                        dropdownMenu.style.top = (rect.bottom + 8) + 'px';
                        dropdownMenu.style.right = (window.innerWidth - rect.right) + 'px';
                    }
                });
            }
        });
    </script>
</body>
</html>

