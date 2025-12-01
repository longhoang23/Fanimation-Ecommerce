<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Admin Panel') ?> - Fanimation</title>
    <link rel="stylesheet" href="/assets/css/app.css">
    <style>
        .admin-layout {
            display: flex;
            min-height: 100vh;
        }
        .admin-sidebar {
            width: 260px;
            background: #041633;
            color: #b8c6dc;
            padding: 1.5rem 0;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
        }
        .admin-sidebar .brand {
            padding: 0 1.5rem;
            margin-bottom: 2rem;
            color: #fff;
            font-size: 1.2rem;
            font-weight: 700;
        }
        .admin-nav {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .admin-nav a {
            display: block;
            padding: 0.75rem 1.5rem;
            color: #b8c6dc;
            text-decoration: none;
            transition: background 0.2s, color 0.2s;
        }
        .admin-nav a:hover,
        .admin-nav a.active {
            background: rgba(11, 94, 215, 0.2);
            color: #fff;
        }
        .admin-content {
            flex: 1;
            margin-left: 260px;
            padding: 2rem;
            background: #f5f7fb;
        }
        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }
        .admin-header h1 {
            margin: 0;
            color: #0b132b;
        }
        .admin-user {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        .admin-table {
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }
        .admin-table table {
            width: 100%;
            border-collapse: collapse;
        }
        .admin-table th {
            background: #f0f6ff;
            padding: 1rem;
            text-align: left;
            font-weight: 600;
            color: #0b132b;
        }
        .admin-table td {
            padding: 1rem;
            border-top: 1px solid #e7f1ff;
        }
        .btn-sm {
            padding: 0.4rem 0.8rem;
            font-size: 0.85rem;
        }
    </style>
</head>
<body>
    <div class="admin-layout">
        <aside class="admin-sidebar">
            <div class="brand">Fanimation Admin</div>
            <nav>
                <ul class="admin-nav">
                    <li><a href="/admin" class="<?= ($currentPage ?? '') === 'dashboard' ? 'active' : '' ?>">Dashboard</a></li>
                    <li><a href="/admin/products" class="<?= ($currentPage ?? '') === 'products' ? 'active' : '' ?>">Sản phẩm</a></li>
                    <li><a href="/admin/brands" class="<?= ($currentPage ?? '') === 'brands' ? 'active' : '' ?>">Thương hiệu</a></li>
                    <li><a href="/admin/orders" class="<?= ($currentPage ?? '') === 'orders' ? 'active' : '' ?>">Đơn hàng</a></li>
                    <li><a href="/admin/inventory" class="<?= ($currentPage ?? '') === 'inventory' ? 'active' : '' ?>">Kho hàng</a></li>
                    <li><a href="/admin/users" class="<?= ($currentPage ?? '') === 'users' ? 'active' : '' ?>">Người dùng</a></li>
                    <li><a href="/admin/gallery" class="<?= ($currentPage ?? '') === 'gallery' ? 'active' : '' ?>">Thư viện</a></li>
                    <li><a href="/" target="_blank">Xem website</a></li>
                    <li><a href="/logout">Đăng xuất</a></li>
                </ul>
            </nav>
        </aside>
        <main class="admin-content">
            <?php if ($error = session_flash('error')): ?>
                <div class="alert alert-error" style="margin-bottom: 1rem;"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <?php if ($success = session_flash('success')): ?>
                <div class="alert alert-success" style="margin-bottom: 1rem;"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>
            <?= $content ?? '' ?>
        </main>
    </div>
</body>
</html>

