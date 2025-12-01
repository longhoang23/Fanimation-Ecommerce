<?php
$title = 'Nhập hàng';
$currentPage = 'inventory';
ob_start();

$selectedProductId = $_GET['product_id'] ?? null;
?>

<style>
.form-group {
    margin-bottom: 1.5rem;
}
.form-label {
    display: block;
    font-weight: 600;
    margin-bottom: 0.5rem;
    color: #0b132b;
}
.form-input, .form-select, .form-textarea {
    width: 100%;
    padding: 0.75rem;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    font-size: 0.95rem;
    transition: border-color 0.2s;
}
.form-input:focus, .form-select:focus, .form-textarea:focus {
    outline: none;
    border-color: #0b5ed7;
    box-shadow: 0 0 0 3px rgba(11, 94, 215, 0.1);
}
.form-grid {
    display: grid;
    gap: 1rem;
}
.form-grid-2 {
    grid-template-columns: 1fr 1fr;
}
</style>

<div class="admin-header">
    <h1>Nhập hàng vào kho</h1>
    <a href="/admin/inventory" class="btn btn-outline">← Quay lại</a>
</div>

<form method="POST" action="/admin/inventory/import" style="background: #fff; padding: 2rem; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05);">
    <div style="display: grid; gap: 1.5rem;">
        <div class="form-group">
            <label class="form-label">Sản phẩm *</label>
            <select name="product_id" id="product_id" required class="form-select">
                <option value="">-- Chọn sản phẩm --</option>
                <?php foreach ($products as $product): ?>
                    <option value="<?= $product['id'] ?? '' ?>" 
                            <?= ($selectedProductId && (int)$selectedProductId === (int)($product['id'] ?? 0)) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($product['sku'] ?? '') ?> - <?= htmlspecialchars($product['name'] ?? '') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-grid form-grid-2">
            <div class="form-group">
                <label class="form-label">Số lượng nhập *</label>
                <input type="number" name="quantity" required class="form-input" min="1" placeholder="Nhập số lượng">
            </div>
            <div class="form-group">
                <label class="form-label">Đơn giá (tùy chọn)</label>
                <input type="number" name="unit_price" step="0.01" class="form-input" min="0" placeholder="Giá nhập">
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Ghi chú</label>
            <textarea name="note" rows="3" class="form-textarea" placeholder="Ghi chú về lần nhập hàng này"></textarea>
        </div>

        <div style="display: flex; gap: 1rem; justify-content: flex-end; padding-top: 1rem; border-top: 1px solid #e2e8f0;">
            <a href="/admin/inventory" class="btn btn-outline">Hủy</a>
            <button type="submit" class="btn btn-primary">Nhập hàng</button>
        </div>
    </div>
</form>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layout.php';
?>

