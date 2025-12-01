<?php
$title = 'Quản lý Thư viện';
$currentPage = 'gallery';
ob_start();
?>

<style>
.gallery-image {
    width: 120px;
    height: 120px;
    object-fit: cover;
    border-radius: 8px;
    border: 1px solid #e2e8f0;
}
.gallery-title {
    font-weight: 500;
    color: #0b132b;
    margin-bottom: 0.25rem;
}
.gallery-description {
    color: #64748b;
    font-size: 0.85rem;
    max-width: 300px;
    overflow: hidden;
    text-overflow: ellipsis;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
}
</style>

<div class="admin-header">
    <h1>Quản lý Thư viện</h1>
    <a href="/admin/gallery/create" class="btn btn-primary">+ Thêm hình ảnh</a>
</div>

<div class="admin-table">
    <table>
        <thead>
            <tr>
                <th style="width: 140px;">Hình ảnh</th>
                <th>Tiêu đề</th>
                <th>Mô tả</th>
                <th style="width: 150px;">Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($gallery)): ?>
            <tr>
                <td colspan="4" style="text-align: center; padding: 3rem; color: #64748b;">
                    Chưa có hình ảnh nào. <a href="/admin/gallery/create">Thêm hình ảnh đầu tiên</a>
                </td>
            </tr>
            <?php else: ?>
                <?php foreach ($gallery as $item): ?>
                <tr>
                    <td>
                        <img src="<?= htmlspecialchars($item['image'] ?? '/assets/images/default-gallery.svg') ?>" 
                             alt="<?= htmlspecialchars($item['title'] ?? '') ?>" 
                             class="gallery-image"
                             onerror="this.src='/assets/images/default-gallery.svg'">
                    </td>
                    <td>
                        <div class="gallery-title"><?= htmlspecialchars($item['title'] ?? '') ?></div>
                        <div style="color: #94a3b8; font-size: 0.8rem;">ID: <?= htmlspecialchars($item['id'] ?? '') ?></div>
                    </td>
                    <td>
                        <div class="gallery-description">
                            <?= htmlspecialchars($item['description'] ?? '—') ?>
                        </div>
                    </td>
                    <td>
                        <div style="display: flex; gap: 0.5rem;">
                            <a href="/admin/gallery/edit?id=<?= $item['id'] ?? '' ?>" 
                               class="btn btn-outline btn-sm" 
                               style="flex: 1; text-align: center;">Sửa</a>
                            <form method="POST" 
                                  action="/admin/gallery/delete" 
                                  style="display: inline; flex: 1;" 
                                  onsubmit="return confirm('Bạn chắc chắn muốn xóa hình ảnh này?');">
                                <input type="hidden" name="id" value="<?= $item['id'] ?? '' ?>">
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
