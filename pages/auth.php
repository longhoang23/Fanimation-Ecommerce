<?php

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/request.php';
require_once __DIR__ . '/../includes/response.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../functions/users.php';
require_once __DIR__ . '/../functions/oauth.php';
require_once __DIR__ . '/../functions/otp.php';
require_once __DIR__ . '/../functions/password_reset.php';

$method = request_method();
$uri = request_uri();

if ($uri === '/login' && $method === 'GET') {
    if (auth_check()) {
        response_redirect('/');
    }
    response_view('auth/login');
}

if ($uri === '/login' && $method === 'POST') {
    $email = trim((string) request_input('email', ''));
    $password = (string) request_input('password', '');
    
    if (empty($email) || empty($password)) {
        session_flash('error', 'Vui lòng nhập đầy đủ thông tin');
        response_redirect('/login');
    }
    
    $user = users_find_by_email($email);
    if (!$user || !users_verify_password($password, $user['password'])) {
        session_flash('error', 'Email hoặc mật khẩu không đúng');
        response_redirect('/login');
    }
    
    unset($user['password']);
    auth_login($user);
    
    $redirect = session_get('redirect_after_login', '/');
    session_remove('redirect_after_login');
    
    if (auth_is_admin()) {
        response_redirect('/admin');
    } else {
        response_redirect($redirect);
    }
}

if ($uri === '/register' && $method === 'GET') {
    if (auth_check()) {
        response_redirect('/');
    }
    response_view('auth/register');
}

if ($uri === '/register' && $method === 'POST') {
    $fullName = trim((string) request_input('full_name', ''));
    $username = trim((string) request_input('username', ''));
    $email = trim((string) request_input('email', ''));
    $password = (string) request_input('password', '');
    $confirmPassword = (string) request_input('confirm_password', '');
    $phone = trim((string) request_input('phone', ''));
    $address = trim((string) request_input('address', ''));
    $provinceId = trim((string) request_input('province_id', ''));
    $provinceName = trim((string) request_input('province_name', ''));
    $wardId = trim((string) request_input('ward_id', ''));
    $wardName = trim((string) request_input('ward_name', ''));
    
    $errors = [];
    
    // Validate full name
    if (empty($fullName)) {
        $errors[] = 'Họ và tên không được để trống';
    } elseif (mb_strlen($fullName) < 2) {
        $errors[] = 'Họ và tên phải có ít nhất 2 ký tự';
    } elseif (mb_strlen($fullName) > 255) {
        $errors[] = 'Họ và tên không được vượt quá 255 ký tự';
    }
    
    // Validate username
    if (empty($username)) {
        $errors[] = 'Tên đăng nhập không được để trống';
    } elseif (mb_strlen($username) < 3) {
        $errors[] = 'Tên đăng nhập phải có ít nhất 3 ký tự';
    } elseif (mb_strlen($username) > 50) {
        $errors[] = 'Tên đăng nhập không được vượt quá 50 ký tự';
    } elseif (!preg_match('/^[a-z0-9_]+$/', $username)) {
        $errors[] = 'Tên đăng nhập chỉ được chứa chữ thường, số và dấu gạch dưới';
    } else {
        if (users_find_by_username($username)) {
            $errors[] = 'Tên đăng nhập đã được sử dụng';
        }
    }
    
    // Validate email
    if (empty($email)) {
        $errors[] = 'Email không được để trống';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Email không hợp lệ';
    } elseif (mb_strlen($email) > 255) {
        $errors[] = 'Email không được vượt quá 255 ký tự';
    } else {
        if (users_find_by_email($email)) {
            $errors[] = 'Email đã được sử dụng';
        }
    }
    
    // Validate password
    if (empty($password)) {
        $errors[] = 'Mật khẩu không được để trống';
    } elseif (strlen($password) < 6) {
        $errors[] = 'Mật khẩu phải có ít nhất 6 ký tự';
    } elseif (strlen($password) > 255) {
        $errors[] = 'Mật khẩu không được vượt quá 255 ký tự';
    }
    
    // Validate confirm password
    if (empty($confirmPassword)) {
        $errors[] = 'Vui lòng xác nhận mật khẩu';
    } elseif ($password !== $confirmPassword) {
        $errors[] = 'Mật khẩu xác nhận không khớp';
    }
    
    // Validate phone (optional)
    if (!empty($phone)) {
        $phone = preg_replace('/[^0-9]/', '', $phone); // Remove non-numeric characters
        if (strlen($phone) < 10 || strlen($phone) > 11) {
            $errors[] = 'Số điện thoại phải có 10-11 chữ số';
        }
    }
    
    // Validate province and ward
    if (empty($provinceId)) {
        $errors[] = 'Vui lòng chọn tỉnh/thành phố';
    }
    if (empty($wardId)) {
        $errors[] = 'Vui lòng chọn xã/phường';
    }
    
    if (!empty($errors)) {
        session_flash('error', implode('<br>', $errors));
        response_redirect('/register');
        return;
    }
    
    try {
        $user = users_create([
            'full_name' => $fullName,
            'username' => $username,
            'email' => $email,
            'password' => $password,
            'phone' => $phone ?: null,
            'address' => $address ?: null,
            'province_id' => $provinceId,
            'province_name' => $provinceName,
            'ward_id' => $wardId,
            'ward_name' => $wardName,
            'role' => 'customer',
        ]);
        
        session_flash('success', 'Đăng ký thành công! Vui lòng đăng nhập để tiếp tục.');
        response_redirect('/login');
    } catch (Throwable $e) {
        session_flash('error', 'Đăng ký thất bại: ' . $e->getMessage());
        response_redirect('/register');
    }
}

if ($uri === '/logout') {
    auth_logout();
    session_flash('success', 'Đã đăng xuất thành công');
    response_redirect('/');
}

if ($uri === '/auth/google' && $method === 'GET') {
    $url = oauth_get_google_url();
    response_redirect($url);
}

if ($uri === '/auth/facebook' && $method === 'GET') {
    $url = oauth_get_facebook_url();
    response_redirect($url);
}

if ($uri === '/auth/google/callback' && $method === 'GET') {
    $code = (string) request_query('code');
    if (empty($code)) {
        session_flash('error', 'Đăng nhập Google thất bại');
        response_redirect('/login');
    }
    
    try {
        $oauthData = oauth_handle_google_callback($code);
        auth_handle_oauth_login($oauthData);
    } catch (Throwable $e) {
        session_flash('error', 'Đăng nhập Google thất bại: ' . $e->getMessage());
        response_redirect('/login');
    }
}

if ($uri === '/auth/facebook/callback' && $method === 'GET') {
    $code = (string) request_query('code');
    if (empty($code)) {
        session_flash('error', 'Đăng nhập Facebook thất bại');
        response_redirect('/login');
    }
    
    try {
        $oauthData = oauth_handle_facebook_callback($code);
        auth_handle_oauth_login($oauthData);
    } catch (Throwable $e) {
        session_flash('error', 'Đăng nhập Facebook thất bại: ' . $e->getMessage());
        response_redirect('/login');
    }
}

if ($uri === '/forgot-password' && $method === 'GET') {
    response_view('auth/forgot-password');
}

if ($uri === '/forgot-password' && $method === 'POST') {
    $methodType = trim((string) request_input('method', 'email'));
    $email = trim((string) request_input('email', ''));
    $phone = trim((string) request_input('phone', ''));
    
    if ($methodType === 'email') {
        if (empty($email)) {
            session_flash('error', 'Vui lòng nhập email');
            response_redirect('/forgot-password');
        }
        
        $user = users_find_by_email($email);
        if (!$user) {
            session_flash('success', 'Nếu email tồn tại, chúng tôi đã gửi link đặt lại mật khẩu đến email của bạn.');
            response_redirect('/login');
        }
        
        $otp = otp_generate();
        otp_send_by_email($email, $otp);
        session_set('otp_identifier', $email);
        session_set('otp_type', 'email');
        session_set('otp_for_password_reset', true);
        session_set('password_reset_user_id', $user['id']);
        session_flash('success', 'Mã OTP đã được gửi đến email của bạn.');
        response_redirect('/verify-otp-password');
    } else {
        if (empty($phone)) {
            session_flash('error', 'Vui lòng nhập số điện thoại');
            response_redirect('/forgot-password');
        }
        
        $user = users_find_by_phone($phone);
        if (!$user) {
            session_flash('success', 'Nếu số điện thoại tồn tại, chúng tôi đã gửi mã OTP.');
            response_redirect('/login');
        }
        
        $otp = otp_generate();
        otp_send_by_sms($phone, $otp);
        session_set('otp_identifier', $phone);
        session_set('otp_type', 'sms');
        session_set('otp_for_password_reset', true);
        session_set('password_reset_user_id', $user['id']);
        session_flash('success', 'Mã OTP đã được gửi đến số điện thoại của bạn.');
        response_redirect('/verify-otp-password');
    }
}

if ($uri === '/reset-password' && $method === 'GET') {
    if (session_get('otp_verified_for_reset')) {
        $identifier = session_get('reset_password_identifier', '');
        response_view('auth/reset-password', [
            'otp_verified' => true,
            'identifier' => $identifier
        ]);
    } else {
        $token = (string) request_query('token', '');
        if (empty($token)) {
            session_flash('error', 'Phiên đặt lại mật khẩu không hợp lệ');
            response_redirect('/forgot-password');
        }
        
        $reset = password_reset_verify_token($token);
        if (!$reset) {
            session_flash('error', 'Token đã hết hạn hoặc không hợp lệ');
            response_redirect('/forgot-password');
        }
        
        response_view('auth/reset-password', ['token' => $token, 'otp_verified' => false]);
    }
}

if ($uri === '/reset-password' && $method === 'POST') {
    $password = (string) request_input('password', '');
    $confirmPassword = (string) request_input('confirm_password', '');
    
    if (empty($password)) {
        session_flash('error', 'Vui lòng nhập mật khẩu mới');
        response_redirect('/reset-password');
    }
    
    if ($password !== $confirmPassword) {
        session_flash('error', 'Mật khẩu xác nhận không khớp');
        response_redirect('/reset-password');
    }
    
    if (strlen($password) < 6) {
        session_flash('error', 'Mật khẩu phải có ít nhất 6 ký tự');
        response_redirect('/reset-password');
    }
    
    if (session_get('otp_verified_for_reset')) {
        $userId = session_get('password_reset_user_id');
        if (empty($userId)) {
            session_flash('error', 'Phiên đặt lại mật khẩu không hợp lệ');
            response_redirect('/forgot-password');
        }
        
        users_update((int) $userId, ['password' => $password]);
        
        session_remove('otp_verified_for_reset');
        session_remove('password_reset_user_id');
        session_remove('reset_password_identifier');
        session_remove('otp_identifier');
        session_remove('otp_type');
        session_remove('otp_for_password_reset');
        
        session_flash('success', 'Đặt lại mật khẩu thành công! Vui lòng đăng nhập.');
        response_redirect('/login');
    } else {
        $token = (string) request_input('token', '');
        if (empty($token)) {
            session_flash('error', 'Token không hợp lệ');
            response_redirect('/forgot-password');
        }
        
        if (password_reset_reset($token, $password)) {
            session_flash('success', 'Đặt lại mật khẩu thành công! Vui lòng đăng nhập.');
            response_redirect('/login');
        } else {
            session_flash('error', 'Token không hợp lệ hoặc đã hết hạn');
            response_redirect('/forgot-password');
        }
    }
}

if ($uri === '/verify-otp' && $method === 'GET') {
    $identifier = session_get('otp_identifier');
    $type = session_get('otp_type', 'email');
    if (empty($identifier)) {
        session_flash('error', 'Phiên OTP không hợp lệ');
        response_redirect('/register');
    }
    response_view('auth/verify-otp', ['identifier' => $identifier, 'type' => $type]);
}

if ($uri === '/send-otp' && $method === 'POST') {
    $identifier = trim((string) request_input('identifier', ''));
    $type = trim((string) request_input('type', 'email'));
    
    if (empty($identifier)) {
        response_json(['success' => false, 'message' => 'Vui lòng nhập email hoặc số điện thoại'], 400);
    }
    
    $otp = otp_generate();
    $success = false;
    
    if ($type === 'email') {
        $success = otp_send_by_email($identifier, $otp);
    } elseif ($type === 'sms') {
        $success = otp_send_by_sms($identifier, $otp);
    }
    
    if ($success) {
        session_set('otp_identifier', $identifier);
        session_set('otp_type', $type);
        response_json(['success' => true, 'message' => 'Mã OTP đã được gửi']);
    } else {
        response_json(['success' => false, 'message' => 'Không thể gửi OTP'], 500);
    }
}

if ($uri === '/verify-otp' && $method === 'POST') {
    $otp = trim((string) request_input('otp', ''));
    $identifier = session_get('otp_identifier');
    $type = session_get('otp_type', 'email');
    
    if (empty($otp) || empty($identifier)) {
        session_flash('error', 'Vui lòng nhập mã OTP');
        response_redirect('/verify-otp');
    }
    
    if (otp_verify($identifier, $otp, $type)) {
        session_set('otp_verified', true);
        session_flash('success', 'Xác thực OTP thành công!');
        response_redirect('/register');
    } else {
        session_flash('error', 'Mã OTP không đúng hoặc đã hết hạn');
        response_redirect('/verify-otp');
    }
}

if ($uri === '/verify-otp-password' && $method === 'GET') {
    $identifier = session_get('otp_identifier');
    $type = session_get('otp_type', 'email');
    if (empty($identifier) || !session_get('otp_for_password_reset')) {
        session_flash('error', 'Phiên OTP không hợp lệ');
        response_redirect('/forgot-password');
    }
    response_view('auth/verify-otp-password', ['identifier' => $identifier, 'type' => $type]);
}

if ($uri === '/verify-otp-password' && $method === 'POST') {
    $otp = trim((string) request_input('otp', ''));
    $identifier = session_get('otp_identifier');
    $type = session_get('otp_type', 'email');
    $userId = session_get('password_reset_user_id');
    
    if (empty($otp) || empty($identifier) || empty($userId)) {
        session_flash('error', 'Vui lòng nhập mã OTP');
        response_redirect('/verify-otp-password');
    }
    
    if (otp_verify($identifier, $otp, $type)) {
        session_set('otp_verified_for_reset', true);
        session_set('password_reset_user_id', $userId);
        session_set('reset_password_identifier', $identifier);
        session_flash('success', 'Xác thực OTP thành công! Vui lòng đặt lại mật khẩu mới.');
        response_redirect('/reset-password');
    } else {
        session_flash('error', 'Mã OTP không đúng hoặc đã hết hạn');
        response_redirect('/verify-otp-password');
    }
}

function auth_handle_oauth_login($oauthData) {
    $user = users_find_by_oauth($oauthData['provider'], $oauthData['provider_id']);
    
    if (!$user) {
        if (!empty($oauthData['email'])) {
            $existingUser = users_find_by_email($oauthData['email']);
            if ($existingUser) {
                users_link_oauth($existingUser['id'], $oauthData['provider'], $oauthData['provider_id']);
                $user = $existingUser;
            }
        }
        
        if (!$user) {
            $username = strtolower(str_replace(' ', '', $oauthData['name'])) . '_' . substr($oauthData['provider_id'], 0, 6);
            $user = users_create([
                'full_name' => $oauthData['name'],
                'username' => $username,
                'email' => $oauthData['email'] ?? $username . '@oauth.local',
                'password' => bin2hex(random_bytes(16)),
                'role' => 'customer',
            ]);
            users_link_oauth($user['id'], $oauthData['provider'], $oauthData['provider_id']);
        }
    }
    
    unset($user['password']);
    auth_login($user);
    session_flash('success', 'Đăng nhập thành công!');
    response_redirect(auth_is_admin() ? '/admin' : '/');
}

response_not_found();

