<?php
$title = 'Quản lý Kho hàng';
$currentPage = 'inventory';
ob_start();
?>

<style>
.stock-card {
    background: #fff;
    padding: 1.5rem;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    margin-bottom: 1.5rem;
}
.stock-card h3 {
    margin: 0 0 1rem 0;
    color: #0b132b;
    font-size: 1.1rem;
}
.stock-low {
    color: #dc2626;
    font-weight: 600;
}
.stock-medium {
    color: #f59e0b;
    font-weight: 600;
}
.stock-high {
    color: #059669;
    font-weight: 600;
}
.transaction-type {
    display: inline-block;
    padding: 0.25rem 0.75rem;
    border-radius: 12px;
    font-size: 0.85rem;
    font-weight: 500;
}
.type-import {
    background: #d1fae5;
    color: #065f46;
}
.type-export {
    background: #fee2e2;
    color: #991b1b;
}
</style>

<div class="admin-header">
    <h1>Quản lý Kho hàng</h1>
    <div style="display: flex; gap: 0.75rem;">
        <a href="/admin/inventory/import" class="btn btn-primary">+ Nhập hàng</a>
        <a href="/admin/inventory/export" class="btn btn-outline">Xuất hàng</a>
    </div>
</div>

<div class="stock-card">
    <h3>Tồn kho sản phẩm</h3>
    <div class="admin-table">
        <table>
            <thead>
                <tr>
                    <th>SKU</th>
                    <th>Tên sản phẩm</th>
                    <th style="text-align: center;">Số lượng</th>
                    <th style="text-align: center;">Đơn vị</th>
                    <th style="width: 120px;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($stocks)): ?>
                <tr>
                    <td colspan="5" style="text-align: center; padding: 3rem; color: #64748b;">
                        Chưa có sản phẩm nào trong kho.
                    </td>
                </tr>
                <?php else: ?>
                    <?php foreach ($stocks as $stock): 
                        $stockQty = (int) ($stock['stock'] ?? 0);
                        $stockClass = $stockQty === 0 ? 'stock-low' : ($stockQty < 10 ? 'stock-medium' : 'stock-high');
                    ?>
                    <tr>
                        <td><code style="background: #f1f5f9; padding: 0.25rem 0.5rem; border-radius: 4px;"><?= htmlspecialchars($stock['sku'] ?? '') ?></code></td>
                        <td style="font-weight: 500;"><?= htmlspecialchars($stock['name'] ?? '') ?></td>
                        <td style="text-align: center;">
                            <span class="<?= $stockClass ?>">
                                <?= number_format($stockQty, 0, ',', '.') ?>
                            </span>
                        </td>
                        <td style="text-align: center;">cái</td>
                        <td>
                            <a href="/admin/inventory/import?product_id=<?= $stock['id'] ?? '' ?>" 
                               class="btn btn-outline btn-sm" 
                               style="width: 100%; text-align: center;">Nhập</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="stock-card">
    <h3>Lịch sử giao dịch gần đây</h3>
    <div class="admin-table">
        <table>
            <thead>
                <tr>
                    <th>Thời gian</th>
                    <th>Sản phẩm</th>
                    <th>Loại</th>
                    <th style="text-align: right;">Số lượng</th>
                    <th style="text-align: right;">Đơn giá</th>
                    <th>Ghi chú</th>
                    <th>Người thực hiện</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($transactions)): ?>
                <tr>
                    <td colspan="7" style="text-align: center; padding: 3rem; color: #64748b;">
                        Chưa có giao dịch nào.
                    </td>
                </tr>
                <?php else: ?>
                    <?php foreach ($transactions as $trans): ?>
                    <tr>
                        <td style="font-size: 0.9rem; color: #64748b;">
                            <?= date('d/m/Y H:i', strtotime($trans['created_at'] ?? '')) ?>
                        </td>
                        <td>
                            <div style="font-weight: 500;"><?= htmlspecialchars($trans['product_name'] ?? '') ?></div>
                            <div style="font-size: 0.85rem; color: #64748b;"><?= htmlspecialchars($trans['product_sku'] ?? '') ?></div>
                        </td>
                        <td>
                            <span class="transaction-type type-<?= htmlspecialchars($trans['type'] ?? '') ?>">
                                <?= ($trans['type'] ?? '') === 'import' ? 'Nhập' : 'Xuất' ?>
                            </span>
                        </td>
                        <td style="text-align: right; font-weight: 600;">
                            <?= number_format((int)($trans['quantity'] ?? 0), 0, ',', '.') ?> SP
                        </td>
                        <td style="text-align: right;">
                            <?= !empty($trans['unit_price']) ? number_format((float)$trans['unit_price'], 0, ',', '.') . ' đ' : '—' ?>
                        </td>
                        <td style="font-size: 0.9rem; color: #64748b;">
                            <?= htmlspecialchars($trans['note'] ?? '—') ?>
                        </td>
                        <td style="font-size: 0.9rem; color: #64748b;">
                            <?= htmlspecialchars($trans['created_by_name'] ?? 'Hệ thống') ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layout.php';
?>

