<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đặt hàng thành công - Fanimation</title>
    <link rel="stylesheet" href="/assets/css/app.css">
    <style>
        body {
            padding-top: 0 !important;
            margin: 0 !important;
        }
        .success-container {
            max-width: 600px;
            margin: 4rem auto;
            padding: 2rem;
            text-align: center;
        }
        .success-icon {
            width: 80px;
            height: 80px;
            background: #10b981;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 2rem;
            color: white;
            font-size: 2.5rem;
        }
        .success-title {
            font-size: 2rem;
            color: #0b132b;
            margin-bottom: 1rem;
        }
        .success-message {
            color: #61708a;
            margin-bottom: 2rem;
            font-size: 1.1rem;
        }
        .order-id {
            background: #f5f7fb;
            padding: 1rem 2rem;
            border-radius: 12px;
            display: inline-block;
            font-size: 1.2rem;
            font-weight: 600;
            color: #0b5ed7;
            margin-bottom: 2rem;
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
            text-decoration: none;
            display: inline-block;
        }
        .btn-primary:hover {
            background: #0a4fc7;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(11, 94, 215, 0.3);
        }
    </style>
</head>
<body>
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
                    <div class="auth-buttons">
                        <a href="/login" class="btn btn-outline btn-sm">Đăng nhập</a>
                        <a href="/register" class="btn btn-primary btn-sm">Đăng ký</a>
                    </div>
                </div>
            </div>
        </header>
    </div>

    <div class="success-container">
        <div class="success-icon">✓</div>
        <h1 class="success-title">Đặt hàng thành công!</h1>
        <p class="success-message">
            Cảm ơn bạn đã đặt hàng. Chúng tôi sẽ liên hệ với bạn trong thời gian sớm nhất.
        </p>
        <?php if ($orderId > 0): ?>
            <div class="order-id">Mã đơn hàng: #<?= htmlspecialchars($orderId) ?></div>
        <?php endif; ?>
        <a href="/" class="btn-primary">Tiếp tục mua sắm</a>
    </div>
</body>
</html>

