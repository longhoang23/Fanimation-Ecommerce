<?php
$title = 'Quản lý Đơn hàng';
$currentPage = 'orders';
ob_start();
?>

<style>
.status-badge {
    display: inline-block;
    padding: 0.35rem 0.75rem;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 500;
}
.status-pending { background: #fef3c7; color: #92400e; }
.status-processing { background: #dbeafe; color: #1e40af; }
.status-shipping { background: #e0e7ff; color: #4338ca; }
.status-delivered { background: #d1fae5; color: #065f46; }
.status-completed { background: #dcfce7; color: #166534; }
.status-cancelled { background: #fee2e2; color: #991b1b; }
.payment-badge {
    display: inline-block;
    padding: 0.25rem 0.5rem;
    border-radius: 12px;
    font-size: 0.8rem;
    font-weight: 500;
}
.payment-pending { background: #fee2e2; color: #991b1b; }
.payment-paid { background: #d1fae5; color: #065f46; }
.payment-failed { background: #fee2e2; color: #991b1b; }
.payment-refunded { background: #fef3c7; color: #92400e; }
.filter-bar {
    background: #fff;
    padding: 1.5rem;
    border-radius: 12px;
    margin-bottom: 1.5rem;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
}
.filter-grid {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr auto;
    gap: 1rem;
    align-items: end;
}
.order-id {
    font-weight: 600;
    color: #0b5ed7;
}
.order-total {
    font-weight: 600;
    color: #0b132b;
}
</style>

<div class="admin-header">
    <h1>Quản lý Đơn hàng</h1>
</div>

<div class="filter-bar">
    <form method="GET" action="/admin/orders" class="filter-grid">
        <div>
            <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; font-size: 0.9rem;">Trạng thái</label>
            <select name="status" class="form-select" style="width: 100%; padding: 0.5rem; border: 1px solid #e2e8f0; border-radius: 6px;">
                <option value="">Tất cả</option>
                <?php foreach ($statuses as $key => $label): ?>
                    <option value="<?= $key ?>" <?= ($filters['status'] ?? '') === $key ? 'selected' : '' ?>>
                        <?= htmlspecialchars($label) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; font-size: 0.9rem;">Thanh toán</label>
            <select name="payment_status" class="form-select" style="width: 100%; padding: 0.5rem; border: 1px solid #e2e8f0; border-radius: 6px;">
                <option value="">Tất cả</option>
                <?php foreach ($paymentStatuses as $key => $label): ?>
                    <option value="<?= $key ?>" <?= ($filters['payment_status'] ?? '') === $key ? 'selected' : '' ?>>
                        <?= htmlspecialchars($label) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; font-size: 0.9rem;">Tìm kiếm</label>
            <input type="text" name="search" value="<?= htmlspecialchars($filters['search'] ?? '') ?>" 
                   placeholder="Tên, SĐT, Mã đơn" 
                   style="width: 100%; padding: 0.5rem; border: 1px solid #e2e8f0; border-radius: 6px;">
        </div>
        <div>
            <button type="submit" class="btn btn-primary" style="padding: 0.5rem 1.5rem;">Lọc</button>
            <a href="/admin/orders" class="btn btn-outline" style="padding: 0.5rem 1.5rem; margin-left: 0.5rem;">Xóa</a>
        </div>
    </form>
</div>

<div class="admin-table">
    <table>
        <thead>
            <tr>
                <th>Mã đơn</th>
                <th>Khách hàng</th>
                <th>Số điện thoại</th>
                <th>Tên hàng hóa</th>
                <th>Số lượng SP</th>
                <th>Tổng tiền</th>
                <th>Trạng thái</th>
                <th>Thanh toán</th>
                <th>Ngày đặt</th>
                <th style="width: 100px;">Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($orders)): ?>
            <tr>
                <td colspan="10" style="text-align: center; padding: 3rem; color: #64748b;">
                    Chưa có đơn hàng nào.
                </td>
            </tr>
            <?php else: ?>
                <?php foreach ($orders as $order): ?>
                <tr>
                    <td>
                        <span class="order-id">#<?= htmlspecialchars($order['id'] ?? '') ?></span>
                    </td>
                    <td>
                        <div style="font-weight: 500;"><?= htmlspecialchars($order['receiver_name'] ?? '') ?></div>
                        <?php if (!empty($order['user_name'])): ?>
                            <div style="font-size: 0.85rem; color: #64748b;"><?= htmlspecialchars($order['user_name']) ?></div>
                        <?php elseif (!empty($order['guest_email'])): ?>
                            <div style="font-size: 0.85rem; color: #64748b;"><?= htmlspecialchars($order['guest_email']) ?> (Khách)</div>
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($order['receiver_phone'] ?? '') ?></td>
                    <td style="max-width: 200px;">
                        <div style="font-size: 0.9rem; line-height: 1.4;">
                            <?php 
                            $productNames = $order['product_names'] ?? '';
                            if (!empty($productNames)) {
                                // Giới hạn hiển thị tối đa 100 ký tự
                                $displayNames = mb_strlen($productNames) > 100 
                                    ? mb_substr($productNames, 0, 100) . '...' 
                                    : $productNames;
                                echo htmlspecialchars($displayNames);
                            } else {
                                echo '—';
                            }
                            ?>
                        </div>
                    </td>
                    <td><?= htmlspecialchars($order['item_count'] ?? 0) ?> SP</td>
                    <td class="order-total">
                        <?= number_format((float)($order['total_price'] ?? 0), 0, ',', '.') ?> đ
                    </td>
                    <td>
                        <span class="status-badge status-<?= htmlspecialchars($order['status'] ?? 'pending') ?>">
                            <?= htmlspecialchars($statuses[$order['status'] ?? 'pending'] ?? 'N/A') ?>
                        </span>
                    </td>
                    <td>
                        <span class="payment-badge payment-<?= htmlspecialchars($order['payment_status'] ?? 'pending') ?>">
                            <?= htmlspecialchars($paymentStatuses[$order['payment_status'] ?? 'pending'] ?? 'N/A') ?>
                        </span>
                    </td>
                    <td style="font-size: 0.9rem; color: #64748b;">
                        <?= date('d/m/Y H:i', strtotime($order['created_at'] ?? '')) ?>
                    </td>
                    <td>
                        <a href="/admin/orders/detail?id=<?= $order['id'] ?? '' ?>" 
                           class="btn btn-outline btn-sm" 
                           style="width: 100%; text-align: center;">Xem</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layout.php';
?>

