<?php
$title = 'Quản lý Thương hiệu';
$currentPage = 'brands';
ob_start();
?>

<div class="admin-header">
    <h1>Quản lý Thương hiệu</h1>
    <a href="/admin/brands/create" class="btn btn-primary">+ Thêm thương hiệu</a>
</div>

<div class="admin-table">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Tên thương hiệu</th>
                <th>Slug</th>
                <th>Mô tả</th>
                <th style="width: 150px;">Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($brands)): ?>
            <tr>
                <td colspan="5" style="text-align: center; padding: 3rem; color: #64748b;">
                    Chưa có thương hiệu nào. <a href="/admin/brands/create">Thêm thương hiệu đầu tiên</a>
                </td>
            </tr>
            <?php else: ?>
                <?php foreach ($brands as $brand): ?>
                <tr>
                    <td><?= htmlspecialchars($brand['id'] ?? '') ?></td>
                    <td style="font-weight: 600; color: #0b132b;"><?= htmlspecialchars($brand['name'] ?? '') ?></td>
                    <td><code style="background: #f1f5f9; padding: 0.25rem 0.5rem; border-radius: 4px;"><?= htmlspecialchars($brand['slug'] ?? '') ?></code></td>
                    <td style="color: #64748b; font-size: 0.9rem;">
                        <?= !empty($brand['description']) ? htmlspecialchars(mb_substr($brand['description'], 0, 50)) . '...' : '—' ?>
                    </td>
                    <td>
                        <div style="display: flex; gap: 0.5rem;">
                            <a href="/admin/brands/edit?id=<?= $brand['id'] ?? '' ?>" 
                               class="btn btn-outline btn-sm">Sửa</a>
                            <form method="POST" action="/admin/brands/delete" style="display: inline;" 
                                  onsubmit="return confirm('Bạn có chắc muốn xóa thương hiệu này?');">
                                <input type="hidden" name="id" value="<?= $brand['id'] ?? '' ?>">
                                <button type="submit" class="btn btn-outline btn-sm" style="color: #dc2626; border-color: #dc2626;">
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

