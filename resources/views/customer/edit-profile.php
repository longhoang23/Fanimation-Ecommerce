<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cập nhật thông tin - Fanimation</title>
    <link rel="stylesheet" href="/assets/css/app.css">
    <style>
        body {
            padding-top: 0 !important;
            margin: 0 !important;
        }
        .app-shell {
            padding-top: 0 !important;
            padding-bottom: 0 !important;
            min-height: auto !important;
        }
        .site-header {
            margin-bottom: 0 !important;
            position: relative !important;
        }
        .profile-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 2rem;
        }
        main {
            padding-top: 0 !important;
            margin-top: 0 !important;
        }
        .profile-header {
            background: linear-gradient(135deg, #0b5ed7, #00a8e8);
            color: #fff;
            padding: 2rem;
            border-radius: 20px;
            margin-bottom: 2rem;
        }
        .profile-header h1 {
            margin: 0;
            font-size: 2rem;
        }
        .profile-card {
            background: #fff;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }
        .profile-card h2 {
            margin: 0 0 1.5rem;
            color: #0b132b;
            font-size: 1.5rem;
        }
        .form-group {
            margin-bottom: 1.5rem;
        }
        .form-group label {
            display: block;
            font-weight: 600;
            color: #405067;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }
        .form-group input,
        .form-group select {
            width: 100%;
            padding: 0.75rem 1rem;
            border-radius: 12px;
            border: 1px solid rgba(11, 19, 43, 0.15);
            font-size: 1rem;
        }
        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #0b5ed7;
            box-shadow: 0 0 0 3px rgba(11, 94, 215, 0.1);
        }
        .form-group input[readonly] {
            background: #f5f7fb;
            cursor: not-allowed;
        }
        .btn-primary {
            background: #0b5ed7;
            color: #fff;
            border: none;
            padding: 0.75rem 2rem;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }
        .btn-primary:hover {
            background: #0a4fc7;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(11, 94, 215, 0.3);
        }
        .btn-secondary {
            background: #61708a;
            color: #fff;
            border: none;
            padding: 0.75rem 2rem;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            margin-left: 1rem;
        }
        .btn-secondary:hover {
            background: #405067;
        }
        .alert {
            padding: 1rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
        }
        .alert-success {
            background: rgba(34, 197, 94, 0.15);
            color: #047857;
        }
        .alert-error {
            background: rgba(239, 68, 68, 0.15);
            color: #b91c1c;
        }
        .form-actions {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }
    </style>
</head>
<body>
    <?php
    // Include header
    $user = auth_user();
    ?>
    <div class="app-shell">
        <header class="site-header">
            <div class="header-banner" aria-hidden="true"></div>
            <div class="header-inner">
                <div class="brand">
                    <a href="/" style="display: flex; align-items: center; gap: 0.75rem; text-decoration: none; color: inherit;">
                        <div class="brand-logo">F</div>
                        <div class="brand-text">
                            <span class="brand-title">Fanimation</span>
                            <span class="brand-tagline">Smart Living • Better Air</span>
                        </div>
                    </a>
                </div>
                <div class="header-actions">
                    <?php if ($user): ?>
                        <?php
                        $cartCount = 0;
                        try {
                            $cartCount = cart_count_items((int) $user['id']);
                        } catch (\Exception $e) {
                            // Ignore error
                        }
                        ?>
                        <a href="/checkout" class="cart-button" title="Giỏ hàng">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 3H6.28l-.31-1.243A1 1 0 005 1H3zM16 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM6.5 18a1.5 1.5 0 100-3 1.5 1.5 0 000 3z"/>
                            </svg>
                            <?php if ($cartCount > 0): ?>
                                <span id="cart-count" class="cart-badge"><?= $cartCount ?></span>
                            <?php else: ?>
                                <span id="cart-count" class="cart-badge" style="display: none;">0</span>
                            <?php endif; ?>
                        </a>
                        <div class="user-menu">
                            <div class="user-info-dropdown">
                                <div class="user-avatar">
                                    <span><?= strtoupper(substr($user['full_name'] ?? $user['username'], 0, 1)) ?></span>
                                </div>
                                <div class="user-details">
                                    <div class="user-name"><?= htmlspecialchars($user['full_name'] ?? $user['username']) ?></div>
                                    <div class="user-role"><?= htmlspecialchars($user['role'] === 'admin' ? 'Quản trị viên' : 'Khách hàng') ?></div>
                                </div>
                                <svg class="dropdown-arrow" width="16" height="16" viewBox="0 0 16 16" fill="currentColor">
                                    <path d="M8 11L3 6h10z"/>
                                </svg>
                            </div>
                            <div class="user-dropdown-menu">
                                <div class="dropdown-header">
                                    <div class="user-avatar-large">
                                        <span><?= strtoupper(substr($user['full_name'] ?? $user['username'], 0, 1)) ?></span>
                                    </div>
                                    <div>
                                        <div class="user-name-large"><?= htmlspecialchars($user['full_name'] ?? $user['username']) ?></div>
                                        <div class="user-email"><?= htmlspecialchars($user['email'] ?? '') ?></div>
                                    </div>
                                </div>
                                <div class="dropdown-divider"></div>
                                <?php if (auth_is_admin()): ?>
                                    <a href="/admin" class="dropdown-item">
                                        <svg width="18" height="18" viewBox="0 0 20 20" fill="currentColor">
                                            <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"/>
                                            <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"/>
                                        </svg>
                                        <span>Quản trị</span>
                                    </a>
                                <?php else: ?>
                                    <a href="/customer/profile" class="dropdown-item">
                                        <svg width="18" height="18" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                                        </svg>
                                        <span>Thông tin khách hàng</span>
                                    </a>
                                <?php endif; ?>
                                <a href="/logout" class="dropdown-item dropdown-item-danger">
                                    <svg width="18" height="18" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M3 3a1 1 0 00-1 1v12a1 1 0 001 1h12a1 1 0 001-1V4a1 1 0 00-1-1H3zm12 1H4v12h11V4z" clip-rule="evenodd"/>
                                        <path fill-rule="evenodd" d="M9 9a1 1 0 000 2h3a1 1 0 100-2H9z" clip-rule="evenodd"/>
                                        <path fill-rule="evenodd" d="M9 3a1 1 0 012 0v4a1 1 0 11-2 0V3z" clip-rule="evenodd"/>
                                    </svg>
                                    <span>Đăng xuất</span>
                                </a>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="auth-buttons">
                            <a href="/login" class="btn btn-outline btn-sm">Đăng nhập</a>
                            <a href="/register" class="btn btn-primary btn-sm">Đăng ký</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </header>
    </div>

    <div class="profile-container">
        <div class="profile-header">
            <h1>Cập nhật thông tin</h1>
        </div>

        <?php if ($success = session_flash('success')): ?>
            <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <?php if ($error = session_flash('error')): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <div class="profile-card">
            <h2>Thông tin cá nhân</h2>
            <form method="POST" action="/customer/profile/update">
                <div class="form-group">
                    <label for="full_name">Họ và tên *</label>
                    <input type="text" id="full_name" name="full_name" value="<?= htmlspecialchars($user['full_name'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?= htmlspecialchars($user['email'] ?? '') ?>" readonly>
                    <small style="color: #61708a; font-size: 0.85rem; margin-top: 0.25rem; display: block;">Email không thể thay đổi</small>
                </div>
                <div class="form-group">
                    <label for="phone">Số điện thoại</label>
                    <input type="tel" id="phone" name="phone" value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label for="address">Địa chỉ</label>
                    <input type="text" id="address" name="address" value="<?= htmlspecialchars($user['address'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label for="province_id">Tỉnh/Thành phố</label>
                    <select id="province_id" name="province_id">
                        <option value="">Chọn tỉnh/thành phố</option>
                    </select>
                    <input type="hidden" id="province_name" name="province_name" value="<?= htmlspecialchars($user['province_name'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label for="ward_id">Phường/Xã</label>
                    <select id="ward_id" name="ward_id">
                        <option value="">Chọn phường/xã</option>
                    </select>
                    <input type="hidden" id="ward_name" name="ward_name" value="<?= htmlspecialchars($user['ward_name'] ?? '') ?>">
                </div>
                
                <h3 style="margin: 2rem 0 1rem; color: #0b132b; font-size: 1.2rem;">Đổi mật khẩu (tùy chọn)</h3>
                <div class="form-group">
                    <label for="password">Mật khẩu mới</label>
                    <input type="password" id="password" name="password" autocomplete="new-password" minlength="6">
                    <small style="color: #61708a; font-size: 0.85rem; margin-top: 0.25rem; display: block;">Để trống nếu không muốn đổi mật khẩu</small>
                </div>
                <div class="form-group">
                    <label for="confirm_password">Xác nhận mật khẩu mới</label>
                    <input type="password" id="confirm_password" name="confirm_password" autocomplete="new-password" minlength="6">
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-primary">Cập nhật thông tin</button>
                    <a href="/customer/profile" class="btn-secondary">Hủy</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Load provinces và wards
        let provinces = [];
        let wards = [];
        let filteredWards = [];

        document.addEventListener('DOMContentLoaded', function() {
            const provinceSelect = document.getElementById('province_id');
            const wardSelect = document.getElementById('ward_id');
            const provinceNameInput = document.getElementById('province_name');
            const wardNameInput = document.getElementById('ward_name');
            
            const currentProvinceId = '<?= htmlspecialchars($user['province_id'] ?? '') ?>';
            const currentWardId = '<?= htmlspecialchars($user['ward_id'] ?? '') ?>';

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
                
                wardSelect.innerHTML = '<option value="">Chọn phường/xã</option>';
                wardNameInput.value = '';

                if (provinceId && wards.length > 0) {
                    // Filter wards by province
                    filteredWards = wards.filter(w => w.province_id === provinceId);
                    
                    filteredWards.forEach(ward => {
                        const option = document.createElement('option');
                        option.value = ward.id;
                        option.textContent = ward.name;
                        wardSelect.appendChild(option);
                    });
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
                        }
                    }, 500);
                }
            });

            // Update ward name when ward changes
            wardSelect.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];
                wardNameInput.value = selectedOption ? selectedOption.textContent : '';
            });
        });

        // User dropdown menu
        document.addEventListener('DOMContentLoaded', function() {
            const userMenu = document.querySelector('.user-menu');
            if (userMenu) {
                const dropdownToggle = userMenu.querySelector('.user-info-dropdown');
                const dropdownMenu = userMenu.querySelector('.user-dropdown-menu');
                
                dropdownToggle.addEventListener('click', function(e) {
                    e.stopPropagation();
                    userMenu.classList.toggle('active');
                    
                    if (userMenu.classList.contains('active')) {
                        // Calculate position for fixed dropdown
                        const rect = dropdownToggle.getBoundingClientRect();
                        dropdownMenu.style.top = (rect.bottom + 8) + 'px';
                        dropdownMenu.style.right = (window.innerWidth - rect.right) + 'px';
                    }
                });
                
                // Close dropdown when clicking outside
                document.addEventListener('click', function(e) {
                    if (!userMenu.contains(e.target)) {
                        userMenu.classList.remove('active');
                    }
                });
                
                // Reposition on scroll
                window.addEventListener('scroll', function() {
                    if (userMenu.classList.contains('active')) {
                        const rect = dropdownToggle.getBoundingClientRect();
                        dropdownMenu.style.top = (rect.bottom + 8) + 'px';
                        dropdownMenu.style.right = (window.innerWidth - rect.right) + 'px';
                    }
                });
            }
        });
    </script>
</body>
</html>

