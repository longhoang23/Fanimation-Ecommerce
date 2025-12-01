<?php
$title = 'Sửa Thương hiệu';
$currentPage = 'brands';
ob_start();
?>

<div class="admin-header">
    <h1>Sửa Thương hiệu</h1>
    <a href="/admin/brands" class="btn btn-outline">← Quay lại</a>
</div>

<div class="checkout-card" style="max-width: 800px;">
    <form method="POST" action="/admin/brands/update">
        <input type="hidden" name="id" value="<?= htmlspecialchars($brand['id'] ?? '') ?>">
        
        <div class="form-group">
            <label class="form-label">Tên thương hiệu *</label>
            <input type="text" name="name" value="<?= htmlspecialchars($brand['name'] ?? '') ?>" required class="form-input">
        </div>

        <div class="form-group">
            <label class="form-label">Slug *</label>
            <input type="text" name="slug" value="<?= htmlspecialchars($brand['slug'] ?? '') ?>" required class="form-input">
        </div>

        <div class="form-group">
            <label class="form-label">Mô tả</label>
            <textarea name="description" rows="4" class="form-input"><?= htmlspecialchars($brand['description'] ?? '') ?></textarea>
        </div>

        <div class="form-group">
            <label class="form-label">Logo (URL)</label>
            <input type="url" name="logo" value="<?= htmlspecialchars($brand['logo'] ?? '') ?>" class="form-input" placeholder="https://example.com/logo.png">
            <?php if (!empty($brand['logo'])): ?>
                <div style="margin-top: 0.5rem;">
                    <img src="<?= htmlspecialchars($brand['logo']) ?>" alt="Logo" style="max-width: 200px; max-height: 100px; border-radius: 8px; border: 1px solid #e2e8f0;" onerror="this.style.display='none'">
                </div>
            <?php endif; ?>
        </div>

        <div style="display: flex; gap: 1rem; margin-top: 2rem;">
            <button type="submit" class="btn btn-primary">Cập nhật</button>
            <a href="/admin/brands" class="btn btn-outline">Hủy</a>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const nameInput = document.querySelector('input[name="name"]');
    const slugInput = document.querySelector('input[name="slug"]');
    
    // Tự động tạo slug từ tên khi thay đổi
    nameInput.addEventListener('input', function() {
        if (confirm('Bạn có muốn tự động cập nhật slug từ tên mới không?')) {
            const slug = this.value
                .toLowerCase()
                .trim()
                .replace(/\s+/g, '-')
                .replace(/[^a-z0-9\-]/g, '')
                .replace(/-+/g, '-')
                .replace(/^-|-$/g, '');
            slugInput.value = slug;
        }
    });
});
</script>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layout.php';
?>

