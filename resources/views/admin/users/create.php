<?php
$title = 'Thêm người dùng';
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
</style>

<div class="admin-header">
    <h1>Thêm người dùng</h1>
    <a href="/admin/users" class="btn btn-outline">← Quay lại</a>
</div>

<form method="POST" action="/admin/users" style="background: #fff; padding: 2rem; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05);">
    <div style="display: grid; gap: 1.5rem;">
        <div class="form-group">
            <label class="form-label">Họ và tên *</label>
            <input type="text" name="full_name" required class="form-input" placeholder="Nhập họ và tên đầy đủ">
        </div>

        <div class="form-grid form-grid-2">
            <div class="form-group">
                <label class="form-label">Tên đăng nhập *</label>
                <input type="text" name="username" id="usernameInput" required class="form-input" placeholder="VD: nguyenvana" pattern="[a-z0-9_]+" minlength="3" maxlength="50">
                <small style="color: #64748b; font-size: 0.85rem;">Chỉ chữ thường, số và dấu gạch dưới (3-50 ký tự)</small>
            </div>
            <div class="form-group">
                <label class="form-label">Email *</label>
                <input type="email" name="email" id="emailInput" required class="form-input" placeholder="user@example.com">
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Mật khẩu *</label>
            <div class="password-toggle">
                <input type="password" name="password" id="passwordInput" required class="form-input" placeholder="Tối thiểu 6 ký tự" minlength="6">
                <button type="button" class="password-toggle-btn" onclick="togglePassword()">Hiện</button>
            </div>
            <small style="color: #64748b; font-size: 0.85rem;">Mật khẩu tối thiểu 6 ký tự</small>
        </div>

        <div class="form-grid form-grid-2">
            <div class="form-group">
                <label class="form-label">Số điện thoại</label>
                <input type="tel" name="phone" id="phoneInput" class="form-input" placeholder="VD: 0901234567" pattern="[0-9]{10,11}">
                <small style="color: #64748b; font-size: 0.85rem;">10-11 chữ số (VD: 0901234567)</small>
            </div>
            <div class="form-group">
                <label class="form-label">Vai trò *</label>
                <select name="role" required class="form-select">
                    <option value="customer">Khách hàng</option>
                    <option value="admin">Quản trị viên</option>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Địa chỉ</label>
            <textarea name="address" rows="2" class="form-textarea" placeholder="Nhập địa chỉ chi tiết (số nhà, tên đường)"></textarea>
        </div>

        <div class="form-grid form-grid-2">
            <div class="form-group">
                <label class="form-label">Tỉnh/Thành phố</label>
                <select name="province_id" id="province_id" class="form-select">
                    <option value="">-- Chọn tỉnh/thành phố --</option>
                </select>
                <input type="hidden" name="province_name" id="province_name">
            </div>
            <div class="form-group">
                <label class="form-label">Phường/Xã</label>
                <select name="ward_id" id="ward_id" class="form-select" disabled>
                    <option value="">-- Chọn phường/xã --</option>
                </select>
                <input type="hidden" name="ward_name" id="ward_name">
            </div>
        </div>

        <div style="display: flex; gap: 1rem; justify-content: flex-end; padding-top: 1rem; border-top: 1px solid #e2e8f0;">
            <a href="/admin/users" class="btn btn-outline">Hủy</a>
            <button type="submit" class="btn btn-primary">Tạo người dùng</button>
        </div>
    </div>
</form>

<script>
let provinces = [];
let wards = [];
let filteredWards = [];

// Load provinces
fetch('/assets/data/provinces.json')
    .then(res => res.json())
    .then(data => {
        provinces = data;
        const provinceSelect = document.getElementById('province_id');
        data.forEach(province => {
            const option = document.createElement('option');
            option.value = province.id;
            option.textContent = province.name;
            provinceSelect.appendChild(option);
        });
    });

// Load wards
fetch('/assets/data/wards.json')
    .then(res => res.json())
    .then(data => {
        wards = data;
    });

// Handle province change
document.getElementById('province_id').addEventListener('change', function() {
    const provinceId = this.value;
    const provinceName = this.options[this.selectedIndex].textContent;
    const wardSelect = document.getElementById('ward_id');
    
    document.getElementById('province_name').value = provinceName;
    
    if (provinceId) {
        // Filter wards by province
        filteredWards = wards.filter(ward => ward.province_id === provinceId);
        
        // Clear and populate ward select
        wardSelect.innerHTML = '<option value="">-- Chọn phường/xã --</option>';
        filteredWards.forEach(ward => {
            const option = document.createElement('option');
            option.value = ward.id;
            option.textContent = ward.name;
            wardSelect.appendChild(option);
        });
        
        wardSelect.disabled = false;
    } else {
        wardSelect.innerHTML = '<option value="">-- Chọn phường/xã --</option>';
        wardSelect.disabled = true;
        document.getElementById('ward_name').value = '';
    }
});

// Handle ward change
document.getElementById('ward_id').addEventListener('change', function() {
    const wardId = this.value;
    const wardName = this.options[this.selectedIndex].textContent;
    document.getElementById('ward_name').value = wardName;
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

// Form validation
document.querySelector('form').addEventListener('submit', function(e) {
    const fullName = document.querySelector('input[name="full_name"]').value.trim();
    const username = document.getElementById('usernameInput').value.trim();
    const email = document.getElementById('emailInput').value.trim();
    const password = document.getElementById('passwordInput').value;
    const phone = document.getElementById('phoneInput').value.trim();
    
    let errors = [];
    
    // Validate full name
    if (!fullName || fullName.length < 2) {
        errors.push('Họ và tên phải có ít nhất 2 ký tự');
    }
    
    // Validate username
    if (!username || username.length < 3) {
        errors.push('Tên đăng nhập phải có ít nhất 3 ký tự');
    } else if (!/^[a-z0-9_]+$/.test(username)) {
        errors.push('Tên đăng nhập chỉ được chứa chữ thường, số và dấu gạch dưới');
    }
    
    // Validate email
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!email || !emailRegex.test(email)) {
        errors.push('Email không hợp lệ');
    }
    
    // Validate password
    if (!password || password.length < 6) {
        errors.push('Mật khẩu phải có ít nhất 6 ký tự');
    }
    
    // Validate phone (if provided)
    if (phone && phone.length > 0) {
        const phoneRegex = /^[0-9]{10,11}$/;
        if (!phoneRegex.test(phone)) {
            errors.push('Số điện thoại phải có 10-11 chữ số');
        }
    }
    
    if (errors.length > 0) {
        e.preventDefault();
        alert('Vui lòng sửa các lỗi sau:\n\n' + errors.join('\n'));
        return false;
    }
});
</script>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layout.php';
?>
