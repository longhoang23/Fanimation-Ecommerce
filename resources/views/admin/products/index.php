<?php
$title = 'Quản lý Sản phẩm';
$currentPage = 'products';
ob_start();
?>

<style>
.product-table-image {
    width: 60px;
    height: 60px;
    object-fit: cover;
    border-radius: 8px;
    border: 1px solid #e2e8f0;
}
.product-name-cell {
    max-width: 300px;
    font-weight: 500;
}
.price-cell {
    font-weight: 600;
    color: #0b5ed7;
}
</style>

<div class="admin-header">
    <h1>Quản lý Sản phẩm</h1>
    <a href="/admin/products/create" class="btn btn-primary">+ Thêm sản phẩm</a>
</div>

<div class="admin-table">
    <table>
        <thead>
            <tr>
                <th style="width: 80px;">Ảnh</th>
                <th>SKU</th>
                <th>Tên sản phẩm</th>
                <th>Danh mục</th>
                <th>Giá</th>
                <th>Giá KM</th>
                <th>Số lượng</th>
                <th style="width: 150px;">Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($products)): ?>
            <tr>
                <td colspan="8" style="text-align: center; padding: 3rem; color: #64748b;">
                    Chưa có sản phẩm nào. <a href="/admin/products/create">Thêm sản phẩm đầu tiên</a>
                </td>
            </tr>
            <?php else: ?>
                <?php foreach ($products as $product): 
                    $mainImage = !empty($product['images']) ? $product['images'][0] : '/assets/images/default-product.svg';
                ?>
                <tr>
                    <td>
                        <img src="<?= htmlspecialchars($mainImage) ?>" 
                             alt="<?= htmlspecialchars($product['name'] ?? '') ?>" 
                             class="product-table-image"
                             onerror="this.src='/assets/images/default-product.svg'">
                    </td>
                    <td><code style="background: #f1f5f9; padding: 0.25rem 0.5rem; border-radius: 4px;"><?= htmlspecialchars($product['sku'] ?? '') ?></code></td>
                    <td class="product-name-cell"><?= htmlspecialchars($product['name'] ?? '') ?></td>
                    <td>
                        <?php 
                        $catName = '';
                        foreach ($categories ?? [] as $cat) {
                            if ($cat['id'] == ($product['category_id'] ?? 0)) {
                                $catName = $cat['name'];
                                break;
                            }
                        }
                        echo htmlspecialchars($catName);
                        ?>
                    </td>
                    <td class="price-cell"><?= number_format((float)($product['price'] ?? 0), 0, ',', '.') ?> đ</td>
                    <td>
                        <?php if (!empty($product['sale_price'])): ?>
                            <span style="color: #dc2626; font-weight: 600;">
                                <?= number_format((float)$product['sale_price'], 0, ',', '.') ?> đ
                            </span>
                        <?php else: ?>
                            <span style="color: #94a3b8;">—</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php 
                        $stock = (int)($product['stock'] ?? 0);
                        $stockClass = $stock > 0 ? 'color: #059669; font-weight: 600;' : 'color: #dc2626; font-weight: 600;';
                        ?>
                        <span style="<?= $stockClass ?>">
                            <?= number_format($stock, 0, ',', '.') ?>
                        </span>
                    </td>
                    <td>
                        <div style="display: flex; gap: 0.5rem;">
                            <a href="/admin/products/edit?id=<?= $product['id'] ?? '' ?>" 
                               class="btn btn-outline btn-sm" 
                               style="flex: 1; text-align: center;">Sửa</a>
                            <form method="POST" 
                                  action="/admin/products/delete" 
                                  style="display: inline; flex: 1;" 
                                  onsubmit="return confirm('Bạn chắc chắn muốn xóa sản phẩm này?');">
                                <input type="hidden" name="id" value="<?= $product['id'] ?? '' ?>">
                                <button type="submit" 
                                        class="btn btn-outline btn-sm" 
                                        style="width: 100%; color: #dc2626; border-color: #dc2626;">
                                    Xóa
                                </button>
                            </form>
                        </div>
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

