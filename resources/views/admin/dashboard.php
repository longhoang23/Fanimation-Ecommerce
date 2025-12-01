<?php
$title = 'Dashboard';
$currentPage = 'dashboard';
ob_start();
?>

<div class="admin-header">
    <h1>Dashboard</h1>
    <div class="admin-user">
        <span>Xin chào, <?= htmlspecialchars(auth_user()['full_name'] ?? 'Admin') ?></span>
    </div>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
    <div style="background: #fff; padding: 1.5rem; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05);">
        <div style="color: #61708a; font-size: 0.9rem; margin-bottom: 0.5rem;">Tổng sản phẩm</div>
        <div style="font-size: 2rem; font-weight: 700; color: #0b5ed7;"><?= count($products ?? []) ?></div>
    </div>
    <div style="background: #fff; padding: 1.5rem; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05);">
        <div style="color: #61708a; font-size: 0.9rem; margin-bottom: 0.5rem;">Tổng người dùng</div>
        <div style="font-size: 2rem; font-weight: 700; color: #0b5ed7;"><?= count($users ?? []) ?></div>
    </div>
    <div style="background: #fff; padding: 1.5rem; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05);">
        <div style="color: #61708a; font-size: 0.9rem; margin-bottom: 0.5rem;">Hình ảnh thư viện</div>
        <div style="font-size: 2rem; font-weight: 700; color: #0b5ed7;"><?= count($gallery ?? []) ?></div>
    </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/layout.php';
?>

