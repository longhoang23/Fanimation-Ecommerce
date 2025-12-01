<?php

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/request.php';
require_once __DIR__ . '/../includes/response.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../functions/users.php';
require_once __DIR__ . '/../functions/orders.php';

$method = request_method();
$uri = request_uri();

if ($uri === '/customer/profile' && $method === 'GET') {
    if (!auth_check()) {
        session_flash('error', 'Vui lòng đăng nhập để xem thông tin');
        response_redirect('/login');
    }
    
    $user = auth_user();
    if ($user === null) {
        session_flash('error', 'Không tìm thấy thông tin người dùng');
        response_redirect('/login');
    }
    
    $status = request_query('status');
    $orders = orders_find_by_user_id(
        (int) $user['id'],
        $status,
        $user['email'] ?? null
    );
    $statuses = orders_get_statuses();
    
    response_view('customer/profile', [
        'user' => $user,
        'orders' => $orders,
        'statuses' => $statuses,
        'currentStatus' => $status,
    ]);
}

if ($uri === '/customer/profile/edit' && $method === 'GET') {
    if (!auth_check()) {
        session_flash('error', 'Vui lòng đăng nhập để xem thông tin');
        response_redirect('/login');
    }
    
    $user = auth_user();
    if ($user === null) {
        session_flash('error', 'Không tìm thấy thông tin người dùng');
        response_redirect('/login');
    }
    
    response_view('customer/edit-profile', [
        'user' => $user,
    ]);
}

if ($uri === '/customer/profile/update' && $method === 'POST') {
    if (!auth_check()) {
        session_flash('error', 'Vui lòng đăng nhập');
        response_redirect('/login');
    }
    
    $user = auth_user();
    if ($user === null) {
        session_flash('error', 'Không tìm thấy thông tin người dùng');
        response_redirect('/login');
    }
    
    $data = [
        'full_name' => trim((string) request_input('full_name', '')),
        'phone' => trim((string) request_input('phone', '')),
        'address' => trim((string) request_input('address', '')),
        'province_id' => request_input('province_id') ? (int) request_input('province_id') : null,
        'province_name' => trim((string) request_input('province_name', '')),
        'ward_id' => request_input('ward_id') ? (int) request_input('ward_id') : null,
        'ward_name' => trim((string) request_input('ward_name', '')),
    ];
    
    if (empty($data['full_name'])) {
        session_flash('error', 'Họ tên không được để trống');
        response_redirect('/customer/profile/edit');
    }
    
    $password = trim((string) request_input('password', ''));
    if (!empty($password)) {
        $confirmPassword = trim((string) request_input('confirm_password', ''));
        if ($password !== $confirmPassword) {
            session_flash('error', 'Mật khẩu xác nhận không khớp');
            response_redirect('/customer/profile/edit');
        }
        if (strlen($password) < 6) {
            session_flash('error', 'Mật khẩu phải có ít nhất 6 ký tự');
            response_redirect('/customer/profile/edit');
        }
        $data['password'] = $password;
    }
    
    try {
        users_update((int) $user['id'], $data);
        
        $updatedUser = users_find_by_id((int) $user['id']);
        if ($updatedUser) {
            session_set('user', $updatedUser);
        }
        
        session_flash('success', 'Cập nhật thông tin thành công!');
        response_redirect('/customer/profile');
    } catch (Exception $e) {
        session_flash('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        response_redirect('/customer/profile/edit');
    }
}

response_not_found();

