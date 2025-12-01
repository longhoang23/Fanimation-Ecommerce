<?php
$title = 'Xuất hàng';
$currentPage = 'inventory';
ob_start();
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
.stock-info {
    padding: 0.75rem;
    background: #f0f6ff;
    border-radius: 8px;
    margin-top: 0.5rem;
    font-size: 0.9rem;
}
.stock-info strong {
    color: #0b5ed7;
}
</style>

<div class="admin-header">
    <h1>Xuất hàng khỏi kho</h1>
    <a href="/admin/inventory" class="btn btn-outline">← Quay lại</a>
</div>

<form method="POST" action="/admin/inventory/export" style="background: #fff; padding: 2rem; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05);">
    <div style="display: grid; gap: 1.5rem;">
        <div class="form-group">
            <label class="form-label">Sản phẩm *</label>
            <select name="product_id" id="product_id" required class="form-select" onchange="updateStockInfo()">
                <option value="">-- Chọn sản phẩm --</option>
                <?php foreach ($products as $product): 
                    $productStock = $stocks[$product['id'] ?? 0] ?? 0;
                ?>
                    <option value="<?= $product['id'] ?? '' ?>" 
                            data-stock="<?= $productStock ?>">
                        <?= htmlspecialchars($product['sku'] ?? '') ?> - <?= htmlspecialchars($product['name'] ?? '') ?>
                        <?php if ($productStock > 0): ?>
                            (Tồn: <?= number_format($productStock, 0, ',', '.') ?>)
                        <?php endif; ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <div class="stock-info" id="stockInfo" style="display: none;">
                Tồn kho hiện tại: <strong id="stockValue">0</strong> sản phẩm
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Số lượng xuất *</label>
            <input type="number" name="quantity" id="quantityInput" required class="form-input" min="1" placeholder="Nhập số lượng" oninput="checkStock()">
            <div id="stockWarning" style="display: none; margin-top: 0.5rem; padding: 0.75rem; background: #fee2e2; color: #991b1b; border-radius: 8px; font-size: 0.9rem;">
                ⚠️ Số lượng xuất vượt quá tồn kho!
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Ghi chú</label>
            <textarea name="note" rows="3" class="form-textarea" placeholder="Lý do xuất hàng (VD: Bán hàng, Trả lại nhà cung cấp, Hỏng hóc...)"></textarea>
        </div>

        <div style="display: flex; gap: 1rem; justify-content: flex-end; padding-top: 1rem; border-top: 1px solid #e2e8f0;">
            <a href="/admin/inventory" class="btn btn-outline">Hủy</a>
            <button type="submit" class="btn btn-primary" id="submitBtn">Xuất hàng</button>
        </div>
    </div>
</form>

<script>
function updateStockInfo() {
    const select = document.getElementById('product_id');
    const selectedOption = select.options[select.selectedIndex];
    const stockInfo = document.getElementById('stockInfo');
    const stockValue = document.getElementById('stockValue');
    
    if (selectedOption && selectedOption.value) {
        const stock = parseInt(selectedOption.getAttribute('data-stock') || '0');
        stockValue.textContent = stock.toLocaleString('vi-VN');
        stockInfo.style.display = 'block';
        checkStock();
    } else {
        stockInfo.style.display = 'none';
    }
}

function checkStock() {
    const select = document.getElementById('product_id');
    const quantityInput = document.getElementById('quantityInput');
    const warning = document.getElementById('stockWarning');
    const submitBtn = document.getElementById('submitBtn');
    
    if (!select.value) {
        warning.style.display = 'none';
        submitBtn.disabled = false;
        return;
    }
    
    const selectedOption = select.options[select.selectedIndex];
    const stock = parseInt(selectedOption.getAttribute('data-stock') || '0');
    const quantity = parseInt(quantityInput.value || '0');
    
    if (quantity > stock) {
        warning.style.display = 'block';
        submitBtn.disabled = true;
    } else {
        warning.style.display = 'none';
        submitBtn.disabled = false;
    }
}
</script>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layout.php';
?>

