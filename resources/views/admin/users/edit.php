<?php
$title = 'Sửa người dùng';
$currentPage = 'users';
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
.password-toggle {
    position: relative;
}
.password-toggle-btn {
    position: absolute;
    right: 0.75rem;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    color: #64748b;
    cursor: pointer;
    font-size: 0.9rem;
    padding: 0.25rem 0.5rem;
}
.password-toggle-btn:hover {
    color: #0b5ed7;
}
.user-info-header {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1.5rem;
    background: #f8fafc;
    border-radius: 12px;
    margin-bottom: 2rem;
}
.user-avatar-large {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 600;
    font-size: 1.8rem;
    text-transform: uppercase;
}
.user-info-text h3 {
    margin: 0 0 0.25rem 0;
    color: #0b132b;
}
.user-info-text p {
    margin: 0;
    color: #64748b;
    font-size: 0.9rem;
}
</style>

<div class="admin-header">
    <h1>Sửa người dùng</h1>
    <a href="/admin/users" class="btn btn-outline">← Quay lại</a>
</div>

<?php
$initials = '';
$nameParts = explode(' ', $user['full_name'] ?? '');
if (count($nameParts) >= 2) {
    $initials = mb_substr($nameParts[0], 0, 1) . mb_substr($nameParts[count($nameParts) - 1], 0, 1);
} else {
    $initials = mb_substr($user['full_name'] ?? 'U', 0, 2);
}
$initials = mb_strtoupper($initials);
?>

<div style="background: #fff; padding: 2rem; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05);">
    <div class="user-info-header">
        <div class="user-avatar-large">
            <?= htmlspecialchars($initials) ?>
        </div>
        <div class="user-info-text">
            <h3><?= htmlspecialchars($user['full_name'] ?? '') ?></h3>
            <p><?= htmlspecialchars($user['email'] ?? '') ?></p>
            <p style="margin-top: 0.25rem;">
                <span style="display: inline-block; padding: 0.25rem 0.75rem; background: <?= ($user['role'] ?? 'customer') === 'admin' ? '#fee2e2' : '#dbeafe' ?>; color: <?= ($user['role'] ?? 'customer') === 'admin' ? '#dc2626' : '#0b5ed7' ?>; border-radius: 12px; font-size: 0.85rem; font-weight: 500;">
                    <?= ($user['role'] ?? 'customer') === 'admin' ? 'Quản trị viên' : 'Khách hàng' ?>
                </span>
            </p>
        </div>
    </div>

    <form method="POST" action="/admin/users/update">
        <input type="hidden" name="id" value="<?= $user['id'] ?? '' ?>">
        <div style="display: grid; gap: 1.5rem;">
            <div class="form-group">
                <label class="form-label">Họ và tên *</label>
                <input type="text" name="full_name" value="<?= htmlspecialchars($user['full_name'] ?? '') ?>" required class="form-input">
            </div>

            <div class="form-grid form-grid-2">
                <div class="form-group">
                    <label class="form-label">Email *</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($user['email'] ?? '') ?>" required class="form-input">
                </div>
                <div class="form-group">
                    <label class="form-label">Số điện thoại</label>
                    <input type="tel" name="phone" value="<?= htmlspecialchars($user['phone'] ?? '') ?>" class="form-input" placeholder="VD: 0901234567">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Địa chỉ</label>
                <textarea name="address" rows="2" class="form-textarea" placeholder="Nhập địa chỉ chi tiết (số nhà, tên đường)"><?= htmlspecialchars($user['address'] ?? '') ?></textarea>
            </div>

            <div class="form-grid form-grid-2">
                <div class="form-group">
                    <label class="form-label">Tỉnh/Thành phố</label>
                    <select name="province_id" id="province_id" class="form-select">
                        <option value="">-- Chọn tỉnh/thành phố --</option>
                    </select>
                    <input type="hidden" name="province_name" id="province_name" value="<?= htmlspecialchars($user['province_name'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label class="form-label">Phường/Xã</label>
                    <select name="ward_id" id="ward_id" class="form-select" disabled>
                        <option value="">-- Chọn phường/xã --</option>
                    </select>
                    <input type="hidden" name="ward_name" id="ward_name" value="<?= htmlspecialchars($user['ward_name'] ?? '') ?>">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Vai trò *</label>
                <select name="role" required class="form-select">
                    <option value="customer" <?= ($user['role'] ?? 'customer') === 'customer' ? 'selected' : '' ?>>Khách hàng</option>
                    <option value="admin" <?= ($user['role'] ?? '') === 'admin' ? 'selected' : '' ?>>Quản trị viên</option>
                </select>
            </div>

            <div class="form-group" style="padding: 1rem; background: #fef3c7; border-radius: 8px; border-left: 4px solid #f59e0b;">
                <label class="form-label">Đổi mật khẩu (tùy chọn)</label>
                <div class="password-toggle">
                    <input type="password" name="password" id="passwordInput" class="form-input" placeholder="Để trống nếu không đổi" minlength="6">
                    <button type="button" class="password-toggle-btn" onclick="togglePassword()">Hiện</button>
                </div>
                <small style="color: #92400e; font-size: 0.85rem;">Chỉ điền nếu muốn thay đổi mật khẩu. Tối thiểu 6 ký tự.</small>
            </div>

            <div style="display: flex; gap: 1rem; justify-content: flex-end; padding-top: 1rem; border-top: 1px solid #e2e8f0;">
                <a href="/admin/users" class="btn btn-outline">Hủy</a>
                <button type="submit" class="btn btn-primary">Cập nhật</button>
            </div>
        </div>
    </form>
</div>

<script>
let provinces = [];
let wards = [];
let filteredWards = [];

const currentProvinceId = '<?= htmlspecialchars($user['province_id'] ?? '') ?>';
const currentWardId = '<?= htmlspecialchars($user['ward_id'] ?? '') ?>';

document.addEventListener('DOMContentLoaded', function() {
    const provinceSelect = document.getElementById('province_id');
    const wardSelect = document.getElementById('ward_id');
    const provinceNameInput = document.getElementById('province_name');
    const wardNameInput = document.getElementById('ward_name');

    // Load provinces
    fetch('/assets/data/provinces.json')
        .then(res => res.json())
        .then(data => {
            provinces = data;
            data.forEach(province => {
                const option = document.createElement('option');
                option.value = province.id;
                option.textContent = province.name;
                if (province.id === currentProvinceId) {
                    option.selected = true;
                    provinceNameInput.value = province.name;
                }
                provinceSelect.appendChild(option);
            });
            
            // Load wards
            return fetch('/assets/data/wards.json');
        })
        .then(res => res.json())
        .then(data => {
            wards = data;
            
            // Nếu đã có province được chọn, load wards ngay
            if (currentProvinceId) {
                filteredWards = wards.filter(w => w.province_id === currentProvinceId);
                filteredWards.forEach(ward => {
                    const option = document.createElement('option');
                    option.value = ward.id;
                    option.textContent = ward.name;
                    if (ward.id === currentWardId) {
                        option.selected = true;
                        wardNameInput.value = ward.name;
                    }
                    wardSelect.appendChild(option);
                });
                wardSelect.disabled = false;
            }
        })
        .catch(error => {
            console.error('Error loading data:', error);
        });

    // Load wards when province changes
    provinceSelect.addEventListener('change', function() {
        const provinceId = this.value;
        const selectedOption = this.options[this.selectedIndex];
        provinceNameInput.value = selectedOption ? selectedOption.textContent : '';
        
        wardSelect.innerHTML = '<option value="">-- Chọn phường/xã --</option>';
        wardNameInput.value = '';

        if (provinceId && wards.length > 0) {
            filteredWards = wards.filter(w => w.province_id === provinceId);
            
            filteredWards.forEach(ward => {
                const option = document.createElement('option');
                option.value = ward.id;
                option.textContent = ward.name;
                wardSelect.appendChild(option);
            });
            wardSelect.disabled = false;
        } else if (provinceId) {
            // Nếu wards chưa load xong, đợi một chút rồi thử lại
            setTimeout(() => {
                if (wards.length > 0) {
                    filteredWards = wards.filter(w => w.province_id === provinceId);
                    filteredWards.forEach(ward => {
                        const option = document.createElement('option');
                        option.value = ward.id;
                        option.textContent = ward.name;
                        wardSelect.appendChild(option);
                    });
                    wardSelect.disabled = false;
                }
            }, 500);
        } else {
            wardSelect.disabled = true;
        }
    });

    // Update ward name when ward changes
    wardSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        wardNameInput.value = selectedOption ? selectedOption.textContent : '';
    });
});

function togglePassword() {
    const input = document.getElementById('passwordInput');
    const btn = event.target;
    if (input.type === 'password') {
        input.type = 'text';
        btn.textContent = 'Ẩn';
    } else {
        input.type = 'password';
        btn.textContent = 'Hiện';
    }
}
</script>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layout.php';
?>
