<?php

require_once __DIR__ . '/session.php';

function auth_user() {
    return session_get('user');
}

function auth_id() {
    $user = auth_user();
    return $user['id'] ?? null;
}

function auth_check() {
    return auth_user() !== null;
}

function auth_is_admin() {
    $user = auth_user();
    return ($user['role'] ?? '') === 'admin';
}

function auth_is_customer() {
    $user = auth_user();
    return ($user['role'] ?? '') === 'customer';
}

function auth_login($user) {
    session_set('user', $user);
}

function auth_logout() {
    session_remove('user');
}

function auth_require() {
    if (!auth_check()) {
        session_flash('error', 'Vui lòng đăng nhập để tiếp tục');
        header('Location: /login');
        exit;
    }
}

function auth_require_admin() {
    auth_require();
    if (!auth_is_admin()) {
        session_flash('error', 'Bạn không có quyền truy cập');
        header('Location: /');
        exit;
    }
}

