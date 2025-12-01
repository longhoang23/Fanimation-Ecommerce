<?php
$title = 'Chi tiết Đơn hàng';
$currentPage = 'orders';
ob_start();
?>

<style>
.order-detail-card {
    background: #fff;
    padding: 2rem;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    margin-bottom: 1.5rem;
}
.order-detail-card h3 {
    margin: 0 0 1.5rem 0;
    color: #0b132b;
    font-size: 1.2rem;
    padding-bottom: 1rem;
    border-bottom: 2px solid #e2e8f0;
}
.info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1.5rem;
}
.info-item {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
}
.info-label {
    font-size: 0.85rem;
    color: #64748b;
    font-weight: 500;
}
.info-value {
    font-size: 1rem;
    color: #0b132b;
    font-weight: 500;
}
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
.order-item-image {
    width: 60px;
    height: 60px;
    object-fit: cover;
    border-radius: 8px;
    border: 1px solid #e2e8f0;
}
.action-form {
    display: inline-block;
    margin-right: 0.5rem;
}
</style>

<div class="admin-header">
    <h1>Chi tiết Đơn hàng #<?= htmlspecialchars($order['id'] ?? '') ?></h1>
    <a href="/admin/orders" class="btn btn-outline">← Quay lại</a>
</div>

<div class="order-detail-card">
    <h3>Thông tin đơn hàng</h3>
    <div class="info-grid">
        <div class="info-item">
            <span class="info-label">Mã đơn hàng</span>
            <span class="info-value">#<?= htmlspecialchars($order['id'] ?? '') ?></span>
        </div>
        <div class="info-item">
            <span class="info-label">Ngày đặt</span>
            <span class="info-value"><?= date('d/m/Y H:i:s', strtotime($order['created_at'] ?? '')) ?></span>
        </div>
        <div class="info-item">
            <span class="info-label">Trạng thái</span>
            <span>
                <span class="status-badge status-<?= htmlspecialchars($order['status'] ?? 'pending') ?>">
                    <?= htmlspecialchars($statuses[$order['status'] ?? 'pending'] ?? 'N/A') ?>
                </span>
            </span>
        </div>
        <div class="info-item">
            <span class="info-label">Thanh toán</span>
            <span>
                <span class="payment-badge payment-<?= htmlspecialchars($order['payment_status'] ?? 'pending') ?>">
                    <?= htmlspecialchars($paymentStatuses[$order['payment_status'] ?? 'pending'] ?? 'N/A') ?>
                </span>
            </span>
        </div>
    </div>
</div>

<div class="order-detail-card">
    <h3>Thông tin khách hàng</h3>
    <div class="info-grid">
        <div class="info-item">
            <span class="info-label">Tên người nhận</span>
            <span class="info-value"><?= htmlspecialchars($order['receiver_name'] ?? '') ?></span>
        </div>
        <div class="info-item">
            <span class="info-label">Số điện thoại</span>
            <span class="info-value"><?= htmlspecialchars($order['receiver_phone'] ?? '') ?></span>
        </div>
        <div class="info-item">
            <span class="info-label">Email</span>
            <span class="info-value">
                <?php if (!empty($order['user_email'])): ?>
                    <?= htmlspecialchars($order['user_email']) ?>
                <?php elseif (!empty($order['guest_email'])): ?>
                    <?= htmlspecialchars($order['guest_email']) ?> <span style="color: #64748b;">(Khách)</span>
                <?php else: ?>
                    —
                <?php endif; ?>
            </span>
        </div>
        <div class="info-item">
            <span class="info-label">Địa chỉ giao hàng</span>
            <span class="info-value"><?= htmlspecialchars($order['shipping_address'] ?? '') ?></span>
        </div>
    </div>
</div>

<div class="order-detail-card">
    <h3>Sản phẩm trong đơn</h3>
    <div class="admin-table">
        <table>
            <thead>
                <tr>
                    <th style="width: 80px;">Ảnh</th>
                    <th>Sản phẩm</th>
                    <th>SKU</th>
                    <th>Số lượng</th>
                    <th>Đơn giá</th>
                    <th>Thành tiền</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($order['items'])): ?>
                <tr>
                    <td colspan="6" style="text-align: center; padding: 2rem; color: #64748b;">
                        Không có sản phẩm nào
                    </td>
                </tr>
                <?php else: ?>
                    <?php 
                    $subtotal = 0;
                    foreach ($order['items'] as $item): 
                        $itemPrice = (float) ($item['sale_price'] ?? $item['price'] ?? 0);
                        $itemTotal = $itemPrice * (int) ($item['quantity'] ?? 0);
                        $subtotal += $itemTotal;
                    ?>
                    <tr>
                        <td>
                            <img src="<?= htmlspecialchars($item['product_image'] ?? '/assets/images/default-product.svg') ?>" 
                                 alt="<?= htmlspecialchars($item['product_name'] ?? '') ?>" 
                                 class="order-item-image"
                                 onerror="this.src='/assets/images/default-product.svg'">
                        </td>
                        <td>
                            <div style="font-weight: 500;"><?= htmlspecialchars($item['product_name'] ?? '') ?></div>
                        </td>
                        <td><code style="background: #f1f5f9; padding: 0.25rem 0.5rem; border-radius: 4px;"><?= htmlspecialchars($item['product_sku'] ?? '') ?></code></td>
                        <td><?= htmlspecialchars($item['quantity'] ?? 0) ?></td>
                        <td><?= number_format($itemPrice, 0, ',', '.') ?> đ</td>
                        <td style="font-weight: 600;"><?= number_format($itemTotal, 0, ',', '.') ?> đ</td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="5" style="text-align: right; font-weight: 600; padding: 1rem;">Tạm tính:</td>
                    <td style="font-weight: 600; padding: 1rem;"><?= number_format($subtotal, 0, ',', '.') ?> đ</td>
                </tr>
                <tr>
                    <td colspan="5" style="text-align: right; font-weight: 600; padding: 1rem;">Phí vận chuyển:</td>
                    <td style="font-weight: 600; padding: 1rem;"><?= number_format((float)($order['shipping_fee'] ?? 0), 0, ',', '.') ?> đ</td>
                </tr>
                <tr style="background: #f0f6ff;">
                    <td colspan="5" style="text-align: right; font-weight: 700; padding: 1rem; font-size: 1.1rem;">Tổng cộng:</td>
                    <td style="font-weight: 700; padding: 1rem; font-size: 1.1rem; color: #0b5ed7;">
                        <?= number_format((float)($order['total_price'] ?? 0), 0, ',', '.') ?> đ
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<div class="order-detail-card">
    <h3>Cập nhật trạng thái</h3>
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
        <div>
            <label style="display: block; font-weight: 600; margin-bottom: 0.5rem;">Trạng thái đơn hàng</label>
            <form method="POST" action="/admin/orders/update-status" class="action-form">
                <input type="hidden" name="id" value="<?= $order['id'] ?? '' ?>">
                <div style="display: flex; gap: 0.5rem;">
                    <select name="status" required style="flex: 1; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px;">
                        <?php 
                        $currentStatus = $order['status'] ?? '';
                        $selectedStatus = ($currentStatus === 'completed') ? 'delivered' : $currentStatus;
                        foreach ($statuses as $key => $label): ?>
                            <?php if ($key !== 'completed'): ?>
                                <option value="<?= $key ?>" <?= ($selectedStatus === $key) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($label) ?>
                                </option>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="btn btn-primary">Cập nhật</button>
                </div>
            </form>
        </div>
        <div>
            <label style="display: block; font-weight: 600; margin-bottom: 0.5rem;">Trạng thái thanh toán</label>
            <form method="POST" action="/admin/orders/update-payment-status" class="action-form">
                <input type="hidden" name="id" value="<?= $order['id'] ?? '' ?>">
                <div style="display: flex; gap: 0.5rem;">
                    <select name="payment_status" required style="flex: 1; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px;">
                        <?php foreach ($paymentStatuses as $key => $label): ?>
                            <option value="<?= $key ?>" <?= ($order['payment_status'] ?? '') === $key ? 'selected' : '' ?>>
                                <?= htmlspecialchars($label) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="btn btn-primary">Cập nhật</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layout.php';
?>

