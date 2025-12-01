<?php
$title = 'Sửa hình ảnh';
$currentPage = 'gallery';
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
.image-upload-area {
    border: 2px dashed #cbd5e1;
    border-radius: 12px;
    padding: 2rem;
    text-align: center;
    background: #f8fafc;
    transition: all 0.2s;
    cursor: pointer;
}
.image-upload-area:hover {
    border-color: #0b5ed7;
    background: #f0f6ff;
}
.image-upload-area.dragover {
    border-color: #0b5ed7;
    background: #e0f2fe;
}
.current-image {
    margin-bottom: 1rem;
    padding: 1rem;
    background: #f8fafc;
    border-radius: 8px;
}
.current-image h4 {
    margin: 0 0 0.75rem 0;
    font-size: 0.9rem;
    color: #64748b;
}
.current-image-item {
    max-width: 400px;
    border-radius: 8px;
    overflow: hidden;
    border: 2px solid #e2e8f0;
}
.current-image-item img {
    width: 100%;
    height: auto;
    display: block;
}
.image-preview {
    margin-top: 1rem;
    display: none;
}
.image-preview.show {
    display: block;
}
.image-preview-item {
    position: relative;
    max-width: 400px;
    margin: 0 auto;
    border-radius: 12px;
    overflow: hidden;
    border: 2px solid #e2e8f0;
}
.image-preview-item img {
    width: 100%;
    height: auto;
    display: block;
}
.image-preview-item .remove-btn {
    position: absolute;
    top: 0.5rem;
    right: 0.5rem;
    background: rgba(220, 38, 38, 0.9);
    color: white;
    border: none;
    border-radius: 50%;
    width: 32px;
    height: 32px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    font-weight: bold;
}
</style>

<div class="admin-header">
    <h1>Sửa hình ảnh</h1>
    <a href="/admin/gallery" class="btn btn-outline">← Quay lại</a>
</div>

<form method="POST" action="/admin/gallery/update" enctype="multipart/form-data" style="background: #fff; padding: 2rem; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05);">
    <input type="hidden" name="id" value="<?= $item['id'] ?? '' ?>">
    <div style="display: grid; gap: 1.5rem;">
        <div class="form-group">
            <label class="form-label">Tiêu đề *</label>
            <input type="text" name="title" id="titleInput" value="<?= htmlspecialchars($item['title'] ?? '') ?>" required class="form-input" placeholder="Nhập tiêu đề hình ảnh">
            <small style="color: #64748b; font-size: 0.85rem;">Tiêu đề sẽ được dùng để tạo tên thư mục lưu ảnh</small>
        </div>

        <div class="form-group">
            <label class="form-label">Hình ảnh</label>
            
            <?php if (!empty($item['image'])): ?>
            <div class="current-image">
                <h4>Ảnh hiện tại:</h4>
                <div class="current-image-item">
                    <img src="<?= htmlspecialchars($item['image']) ?>" alt="Current" onerror="this.src='/assets/images/default-gallery.svg'">
                </div>
            </div>
            <?php endif; ?>

            <div class="image-upload-area" id="uploadArea">
                <input type="file" 
                       name="image" 
                       id="imageInput" 
                       accept="image/*" 
                       style="display: none;">
                <div style="pointer-events: none;">
                    <svg width="48" height="48" style="margin: 0 auto 1rem; display: block; color: #94a3b8;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    <p style="margin: 0; color: #64748b; font-weight: 500;">Thêm ảnh mới (tùy chọn)</p>
                    <p style="margin: 0.5rem 0 0; color: #94a3b8; font-size: 0.85rem;">Kéo thả hoặc click để chọn</p>
                </div>
            </div>
            <div class="image-preview" id="imagePreview">
                <div class="image-preview-item">
                    <img id="previewImage" src="" alt="Preview">
                    <button type="button" class="remove-btn" onclick="removeImage()">×</button>
                </div>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Mô tả</label>
            <textarea name="description" rows="4" class="form-textarea" placeholder="Nhập mô tả về hình ảnh"><?= htmlspecialchars($item['description'] ?? '') ?></textarea>
        </div>

        <div style="display: flex; gap: 1rem; justify-content: flex-end; padding-top: 1rem; border-top: 1px solid #e2e8f0;">
            <a href="/admin/gallery" class="btn btn-outline">Hủy</a>
            <button type="submit" class="btn btn-primary">Cập nhật</button>
        </div>
    </div>
</form>

<script>
const uploadArea = document.getElementById('uploadArea');
const imageInput = document.getElementById('imageInput');
const imagePreview = document.getElementById('imagePreview');
const previewImage = document.getElementById('previewImage');

uploadArea.addEventListener('click', () => imageInput.click());

uploadArea.addEventListener('dragover', (e) => {
    e.preventDefault();
    uploadArea.classList.add('dragover');
});

uploadArea.addEventListener('dragleave', () => {
    uploadArea.classList.remove('dragover');
});

uploadArea.addEventListener('drop', (e) => {
    e.preventDefault();
    uploadArea.classList.remove('dragover');
    const files = e.dataTransfer.files;
    if (files.length > 0 && files[0].type.startsWith('image/')) {
        imageInput.files = files;
        handleFile(files[0]);
    }
});

imageInput.addEventListener('change', (e) => {
    if (e.target.files.length > 0) {
        handleFile(e.target.files[0]);
    }
});

function handleFile(file) {
    const reader = new FileReader();
    reader.onload = (e) => {
        previewImage.src = e.target.result;
        imagePreview.classList.add('show');
    };
    reader.readAsDataURL(file);
}

function removeImage() {
    imageInput.value = '';
    imagePreview.classList.remove('show');
    previewImage.src = '';
}
</script>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layout.php';
?>
