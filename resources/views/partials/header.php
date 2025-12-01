<?php
$user = auth_user();
$cartCount = 0;
try {
    if ($user) {
        $cartCount = cart_count_items((int) $user['id']);
    } else {
        $cartCount = cart_session_count_items();
    }
} catch (\Exception $e) {
    // Ignore error
}

$currentPath = $_SERVER['REQUEST_URI'] ?? '/';
$currentPage = trim(parse_url($currentPath, PHP_URL_PATH), '/') ?: 'home';
?>
<header class="site-header">
    <div class="header-banner" aria-hidden="true"></div>
    <div class="header-inner">
        <div class="brand">
            <div class="brand-logo">F</div>
            <div class="brand-text">
                <span class="brand-title">Fanimation</span>
                <span class="brand-tagline">Smart Living • Better Air</span>
            </div>
        </div>
        <div class="header-actions">
            <div class="visitor-info">
                <span class="label">Lượt ghé thăm</span>
                <span id="visitor-counter" class="value">0</span>
            </div>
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
            <?php if ($user): ?>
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
            <button class="menu-toggle" aria-label="Toggle menu">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>
    <nav class="primary-nav" id="primaryNav">
        <a href="/" class="nav-link <?= $currentPage === 'home' ? 'active' : '' ?>">Trang chủ</a>
        <a href="/about" class="nav-link <?= $currentPage === 'about' ? 'active' : '' ?>">Về chúng tôi</a>
        <a href="/products" class="nav-link <?= $currentPage === 'products' ? 'active' : '' ?>">Sản phẩm</a>
        <a href="/gallery" class="nav-link <?= $currentPage === 'gallery' ? 'active' : '' ?>">Thư viện</a>
        <a href="/reviews" class="nav-link <?= $currentPage === 'reviews' ? 'active' : '' ?>">Đánh giá</a>
        <a href="/sitemap" class="nav-link <?= $currentPage === 'sitemap' ? 'active' : '' ?>">Site map</a>
        <a href="/contact" class="nav-link <?= $currentPage === 'contact' ? 'active' : '' ?>">Liên hệ</a>
    </nav>
</header>

<script>
    // Mobile menu toggle
    document.addEventListener('DOMContentLoaded', function() {
        const menuToggle = document.querySelector('.menu-toggle');
        const primaryNav = document.querySelector('.primary-nav');
        
        if (menuToggle && primaryNav) {
            menuToggle.addEventListener('click', function() {
                primaryNav.classList.toggle('open');
            });
            
            // Close menu when clicking nav links
            const navLinks = document.querySelectorAll('.nav-link');
            navLinks.forEach(link => {
                link.addEventListener('click', function() {
                    primaryNav.classList.remove('open');
                });
            });
        }
        
        // User dropdown menu
        const userMenu = document.querySelector('.user-menu');
        if (userMenu) {
            const dropdownToggle = userMenu.querySelector('.user-info-dropdown');
            const dropdownMenu = userMenu.querySelector('.user-dropdown-menu');
            
            dropdownToggle.addEventListener('click', function(e) {
                e.stopPropagation();
                userMenu.classList.toggle('active');
                
                if (userMenu.classList.contains('active')) {
                    const rect = dropdownToggle.getBoundingClientRect();
                    dropdownMenu.style.top = (rect.bottom + 8) + 'px';
                    dropdownMenu.style.right = (window.innerWidth - rect.right) + 'px';
                }
            });
            
            document.addEventListener('click', function(e) {
                if (!userMenu.contains(e.target)) {
                    userMenu.classList.remove('active');
                }
            });
            
            window.addEventListener('scroll', function() {
                if (userMenu.classList.contains('active')) {
                    const rect = dropdownToggle.getBoundingClientRect();
                    dropdownMenu.style.top = (rect.bottom + 8) + 'px';
                    dropdownMenu.style.right = (window.innerWidth - rect.right) + 'px';
                }
            });
        }
        
        // Load cart count
        async function loadCartCount() {
            try {
                const response = await fetch('/api/cart/count');
                const data = await response.json();
                const cartCountEl = document.getElementById('cart-count');
                if (cartCountEl) {
                    cartCountEl.textContent = data.count || 0;
                    cartCountEl.style.display = data.count > 0 ? 'flex' : 'none';
                }
            } catch (error) {
                console.error('Error loading cart count:', error);
            }
        }
        
        loadCartCount();
    });
</script>
