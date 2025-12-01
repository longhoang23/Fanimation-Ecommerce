<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký - Fanimation</title>
    <link rel="stylesheet" href="/assets/css/app.css">
    <style>
        .auth-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #0b5ed7, #00a8e8);
            padding: 2rem;
        }
        .auth-card {
            background: #fff;
            border-radius: 20px;
            padding: 2.5rem;
            width: 100%;
            max-width: 480px;
            max-height: 95vh;
            overflow-y: auto;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }
        .auth-card h1 {
            margin: 0 0 1.5rem;
            color: #0b132b;
            font-size: 1.8rem;
        }
        .auth-form {
            display: grid;
            gap: 1.2rem;
        }
        .auth-form label {
            font-weight: 600;
            color: #405067;
            font-size: 0.9rem;
        }
        .auth-form input {
            width: 100%;
            padding: 0.75rem 1rem;
            border-radius: 12px;
            border: 1px solid rgba(11, 19, 43, 0.15);
            font-size: 1rem;
        }
        .auth-form input:focus,
        .auth-form select:focus {
            outline: none;
            border-color: #0b5ed7;
            box-shadow: 0 0 0 3px rgba(11, 94, 215, 0.1);
        }
        .auth-form select {
            width: 100%;
            padding: 0.75rem 1rem;
            border-radius: 12px;
            border: 1px solid rgba(11, 19, 43, 0.15);
            font-size: 1rem;
            background: #fff;
        }
        .alert {
            padding: 0.75rem 1rem;
            border-radius: 12px;
            margin-bottom: 1rem;
            font-weight: 600;
        }
        .alert-error {
            background: rgba(239, 68, 68, 0.15);
            color: #b91c1c;
        }
        .auth-link {
            text-align: center;
            margin-top: 1.5rem;
            color: #61708a;
        }
        .auth-link a {
            color: #0b5ed7;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <h1>Đăng ký</h1>
            
            <?php if ($error = session_flash('error')): ?>
                <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST" action="/register" class="auth-form">
                <div>
                    <label for="full_name">Họ và tên *</label>
                    <input type="text" id="full_name" name="full_name" required minlength="2" maxlength="255">
                    <small style="color: #64748b; font-size: 0.85rem; display: block; margin-top: 0.25rem;">Tối thiểu 2 ký tự</small>
                </div>
                <div>
                    <label for="username">Tên đăng nhập *</label>
                    <input type="text" id="username" name="username" required pattern="[a-z0-9_]+" minlength="3" maxlength="50">
                    <small style="color: #64748b; font-size: 0.85rem; display: block; margin-top: 0.25rem;">Chỉ chữ thường, số và dấu gạch dưới (3-50 ký tự)</small>
                </div>
                <div>
                    <label for="email">Email *</label>
                    <input type="email" id="email" name="email" required autocomplete="email" maxlength="255">
                </div>
                <div>
                    <label for="phone">Số điện thoại</label>
                    <input type="tel" id="phone" name="phone" pattern="[0-9]{10,11}">
                    <small style="color: #64748b; font-size: 0.85rem; display: block; margin-top: 0.25rem;">10-11 chữ số (VD: 0901234567)</small>
                </div>
                <div>
                    <label for="province_id">Tỉnh/Thành phố *</label>
                    <select id="province_id" name="province_id" required>
                        <option value="">-- Chọn tỉnh/thành phố --</option>
                    </select>
                    <input type="hidden" id="province_name" name="province_name">
                </div>
                <div>
                    <label for="ward_id">Xã/Phường *</label>
                    <select id="ward_id" name="ward_id" required disabled>
                        <option value="">-- Chọn xã/phường --</option>
                    </select>
                    <input type="hidden" id="ward_name" name="ward_name">
                </div>
                <div>
                    <label for="address">Địa chỉ chi tiết (Số nhà, tên đường)</label>
                    <input type="text" id="address" name="address" placeholder="Ví dụ: 123 Đường Nguyễn Trãi">
                </div>
                <div>
                    <label for="password">Mật khẩu *</label>
                    <input type="password" id="password" name="password" required autocomplete="new-password" minlength="6" maxlength="255">
                    <small style="color: #64748b; font-size: 0.85rem; display: block; margin-top: 0.25rem;">Tối thiểu 6 ký tự</small>
                </div>
                <div>
                    <label for="confirm_password">Xác nhận mật khẩu *</label>
                    <input type="password" id="confirm_password" name="confirm_password" required minlength="6">
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 0.5rem;">
                    Đăng ký
                </button>
            </form>

            <div style="margin: 1.5rem 0; text-align: center; position: relative; height: 1.5rem;">
                <div style="position: absolute; inset: 0; display: flex; align-items: center; z-index: 1;">
                    <div style="flex: 1; height: 1px; background: rgba(11, 19, 43, 0.15);"></div>
                    <span style="padding: 0 1rem; background: #fff; color: #61708a; font-size: 0.85rem; position: relative; z-index: 2;">Hoặc</span>
                    <div style="flex: 1; height: 1px; background: rgba(11, 19, 43, 0.15);"></div>
                </div>
            </div>

            <div style="display: grid; gap: 0.75rem; margin-top: 0.5rem;">
                <a href="/auth/google" class="btn btn-outline" style="width: 100%; display: flex; align-items: center; justify-content: center; gap: 0.5rem; text-decoration: none;">
                    <svg width="18" height="18" viewBox="0 0 24 24"><path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/><path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/><path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/><path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/></svg>
                    Đăng ký với Google
                </a>
                <a href="/auth/facebook" class="btn btn-outline" style="width: 100%; display: flex; align-items: center; justify-content: center; gap: 0.5rem; background: #1877F2; color: #fff; border-color: #1877F2; text-decoration: none;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                    Đăng ký với Facebook
                </a>
            </div>

            <div class="auth-link">
                Đã có tài khoản? <a href="/login">Đăng nhập</a>
            </div>
            <div class="auth-link" style="margin-top: 0.5rem;">
                <a href="/">← Về trang chủ</a>
            </div>
        </div>
    </div>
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
                wardSelect.innerHTML = '<option value="">-- Chọn xã/phường --</option>';
                filteredWards.forEach(ward => {
                    const option = document.createElement('option');
                    option.value = ward.id;
                    option.textContent = ward.name;
                    wardSelect.appendChild(option);
                });
                
                wardSelect.disabled = false;
            } else {
                wardSelect.innerHTML = '<option value="">-- Chọn xã/phường --</option>';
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

        // Form validation
        document.querySelector('form').addEventListener('submit', function(e) {
            const fullName = document.getElementById('full_name').value.trim();
            const username = document.getElementById('username').value.trim();
            const email = document.getElementById('email').value.trim();
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm_password').value;
            const phone = document.getElementById('phone').value.trim();
            const provinceId = document.getElementById('province_id').value;
            const wardId = document.getElementById('ward_id').value;
            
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
            
            // Validate confirm password
            if (password !== confirmPassword) {
                errors.push('Mật khẩu xác nhận không khớp');
            }
            
            // Validate phone (if provided)
            if (phone && phone.length > 0) {
                const phoneRegex = /^[0-9]{10,11}$/;
                if (!phoneRegex.test(phone)) {
                    errors.push('Số điện thoại phải có 10-11 chữ số');
                }
            }
            
            // Validate province and ward
            if (!provinceId) {
                errors.push('Vui lòng chọn tỉnh/thành phố');
            }
            if (!wardId) {
                errors.push('Vui lòng chọn xã/phường');
            }
            
            if (errors.length > 0) {
                e.preventDefault();
                alert('Vui lòng sửa các lỗi sau:\n\n' + errors.join('\n'));
                return false;
            }
        });
    </script>
</body>
</html>

