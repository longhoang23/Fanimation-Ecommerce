<?php
$title = 'Thêm sản phẩm';
$currentPage = 'products';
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
.form-grid {
    display: grid;
    gap: 1rem;
}
.form-grid-2 {
    grid-template-columns: 1fr 1fr;
}
.form-grid-3 {
    grid-template-columns: 1fr 1fr 1fr;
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
.image-preview-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
    gap: 1rem;
    margin-top: 1rem;
}
.image-preview-item {
    position: relative;
    aspect-ratio: 1;
    border-radius: 8px;
    overflow: hidden;
    border: 2px solid #e2e8f0;
}
.image-preview-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.image-preview-item .remove-btn {
    position: absolute;
    top: 0.5rem;
    right: 0.5rem;
    background: rgba(220, 38, 38, 0.9);
    color: white;
    border: none;
    border-radius: 50%;
    width: 24px;
    height: 24px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
}
</style>

<div class="admin-header">
    <h1>Thêm sản phẩm</h1>
    <a href="/admin/products" class="btn btn-outline">← Quay lại</a>
</div>

<form method="POST" action="/admin/products" enctype="multipart/form-data" style="background: #fff; padding: 2rem; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05);">
    <div style="display: grid; gap: 1.5rem;">
        <div class="form-group">
            <label class="form-label">Tên sản phẩm *</label>
            <input type="text" name="name" required class="form-input" placeholder="Nhập tên sản phẩm">
        </div>

        <div class="form-group">
            <label class="form-label">SKU *</label>
            <input type="text" name="sku" required class="form-input" placeholder="VD: CF-001" pattern="[A-Z0-9-]+">
            <small style="color: #64748b; font-size: 0.85rem;">Mã SKU duy nhất (chữ in hoa, số, dấu gạch ngang)</small>
        </div>

        <div class="form-grid form-grid-2">
            <div class="form-group">
                <label class="form-label">Danh mục *</label>
                <select name="category_id" required class="form-select">
                    <option value="">-- Chọn danh mục --</option>
                    <?php foreach ($categories ?? [] as $cat): ?>
                        <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Loại sản phẩm *</label>
                <input type="text" name="product_type" required class="form-input" placeholder="VD: Smart, Premium, Standard">
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Thương hiệu *</label>
            <select name="brand_id" required class="form-select">
                <option value="">-- Chọn thương hiệu --</option>
                <?php foreach ($brands ?? [] as $brand): ?>
                    <option value="<?= $brand['id'] ?>"><?= htmlspecialchars($brand['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-grid form-grid-3">
            <div class="form-group">
                <label class="form-label">Giá *</label>
                <input type="number" name="price" step="0.01" required class="form-input" placeholder="0" min="0">
            </div>
            <div class="form-group">
                <label class="form-label">Giá khuyến mãi</label>
                <input type="number" name="sale_price" step="0.01" class="form-input" placeholder="0" min="0">
            </div>
            <div class="form-group">
                <label class="form-label">Đánh giá</label>
                <input type="number" name="rating" step="0.1" class="form-input" placeholder="0.0" min="0" max="5" value="0">
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Số lượng</label>
            <input type="number" name="stock" class="form-input" placeholder="0" min="0" value="0">
        </div>

        <div class="form-group">
            <label class="form-label">Màu sắc</label>
            <div style="margin-bottom: 0.75rem;">
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 0.75rem; margin-bottom: 0.75rem;">
                    <?php 
                    $commonColors = [
                        'Trắng', 'Đen', 'Xám', 'Xám bạc', 'Bạc', 'Vàng', 'Vàng champagne',
                        'Đỏ', 'Xanh dương', 'Xanh lá', 'Nâu', 'Nâu gỗ'
                    ];
                    foreach ($commonColors as $color): 
                    ?>
                    <label style="display: flex; align-items: center; gap: 0.5rem; padding: 0.5rem; border: 1px solid #e2e8f0; border-radius: 6px; cursor: pointer; transition: all 0.2s; user-select: none;" 
                           onmouseover="this.style.background='#f8fafc'" 
                           onmouseout="this.style.background='transparent'">
                        <input type="checkbox" 
                               class="color-checkbox" 
                               value="<?= htmlspecialchars($color) ?>"
                               onchange="updateColorsInput()">
                        <span style="font-size: 0.9rem;"><?= htmlspecialchars($color) ?></span>
                    </label>
                    <?php endforeach; ?>
                </div>
                <input type="text" 
                       name="colors" 
                       id="colorsInput" 
                       class="form-input" 
                       placeholder="Hoặc nhập màu khác (ngăn cách bằng dấu phẩy)"
                       oninput="syncColorsFromInput()">
                <small style="color: #64748b; font-size: 0.85rem; display: block; margin-top: 0.5rem;">
                    Chọn màu từ danh sách hoặc nhập màu tùy chỉnh. Các màu sẽ được tự động kết hợp.
                </small>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Tính năng</label>
            <textarea name="features" rows="3" class="form-textarea" placeholder="VD: Điều khiển qua app, Cảm biến nhiệt, Động cơ DC (ngăn cách bằng dấu phẩy)"></textarea>
        </div>

        <div class="form-group">
            <label class="form-label">Mô tả</label>
            <textarea name="description" rows="5" class="form-textarea" placeholder="Nhập mô tả chi tiết về sản phẩm"></textarea>
        </div>

        <div class="form-group">
            <label class="form-label">Ảnh sản phẩm *</label>
            <div class="image-upload-area" id="uploadArea">
                <input type="file" 
                       name="images[]" 
                       id="imageInput" 
                       multiple 
                       accept="image/*" 
                       style="display: none;"
                       required>
                <div style="pointer-events: none;">
                    <svg width="48" height="48" style="margin: 0 auto 1rem; display: block; color: #94a3b8;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    <p style="margin: 0; color: #64748b; font-weight: 500;">Kéo thả ảnh vào đây hoặc click để chọn</p>
                    <p style="margin: 0.5rem 0 0; color: #94a3b8; font-size: 0.85rem;">Hỗ trợ: JPG, PNG, WEBP (Ảnh đầu tiên sẽ là ảnh đại diện)</p>
                </div>
            </div>
            <div class="image-preview-grid" id="imagePreview"></div>
        </div>

        <div style="display: flex; gap: 1rem; justify-content: flex-end; padding-top: 1rem; border-top: 1px solid #e2e8f0;">
            <a href="/admin/products" class="btn btn-outline">Hủy</a>
            <button type="submit" class="btn btn-primary">Tạo sản phẩm</button>
        </div>
    </div>
</form>

<script>
const uploadArea = document.getElementById('uploadArea');
const imageInput = document.getElementById('imageInput');
const imagePreview = document.getElementById('imagePreview');
let selectedFiles = [];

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
    const files = Array.from(e.dataTransfer.files).filter(f => f.type.startsWith('image/'));
    handleFiles(files);
});

imageInput.addEventListener('change', (e) => {
    handleFiles(Array.from(e.target.files));
});

function handleFiles(files) {
    files.forEach(file => {
        if (!selectedFiles.find(f => f.name === file.name && f.size === file.size)) {
            selectedFiles.push(file);
            const reader = new FileReader();
            reader.onload = (e) => {
                const div = document.createElement('div');
                div.className = 'image-preview-item';
                div.innerHTML = `
                    <img src="${e.target.result}" alt="${file.name}">
                    <button type="button" class="remove-btn" onclick="removeImage('${file.name}', ${file.size})">×</button>
                `;
                imagePreview.appendChild(div);
            };
            reader.readAsDataURL(file);
        }
    });
    updateFileInput();
}

function removeImage(name, size) {
    selectedFiles = selectedFiles.filter(f => !(f.name === name && f.size === size));
    updateFileInput();
    updatePreview();
}

function updateFileInput() {
    const dt = new DataTransfer();
    selectedFiles.forEach(file => dt.items.add(file));
    imageInput.files = dt.files;
}

function updatePreview() {
    imagePreview.innerHTML = '';
    selectedFiles.forEach(file => {
        const reader = new FileReader();
        reader.onload = (e) => {
            const div = document.createElement('div');
            div.className = 'image-preview-item';
            div.innerHTML = `
                <img src="${e.target.result}" alt="${file.name}">
                <button type="button" class="remove-btn" onclick="removeImage('${file.name}', ${file.size})">×</button>
            `;
            imagePreview.appendChild(div);
        };
        reader.readAsDataURL(file);
    });
}

// Color management functions
function updateColorsInput() {
    const checkboxes = document.querySelectorAll('.color-checkbox:checked');
    const selectedColors = Array.from(checkboxes).map(cb => cb.value);
    const input = document.getElementById('colorsInput');
    const inputValue = input.value.trim();
    
    // Lấy các màu từ input (nếu có)
    const inputColors = inputValue ? inputValue.split(',').map(c => c.trim()).filter(c => c) : [];
    
    // Kết hợp màu từ checkbox và input, loại bỏ trùng lặp
    const allColors = [...new Set([...selectedColors, ...inputColors])];
    
    input.value = allColors.join(', ');
}

function syncColorsFromInput() {
    const input = document.getElementById('colorsInput');
    const inputValue = input.value.trim();
    const inputColors = inputValue ? inputValue.split(',').map(c => c.trim()).filter(c => c) : [];
    
    // Cập nhật checkbox dựa trên input
    const checkboxes = document.querySelectorAll('.color-checkbox');
    checkboxes.forEach(cb => {
        cb.checked = inputColors.includes(cb.value);
    });
}
</script>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layout.php';
?>

