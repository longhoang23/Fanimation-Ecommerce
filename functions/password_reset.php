<?php

require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/users.php';
require_once __DIR__ . '/email.php';

function password_reset_request($email) {
    $user = users_find_by_email($email);
    if (!$user) {
        return true;
    }
    
    $token = password_reset_generate_token();
    $expiresAt = date('Y-m-d H:i:s', strtotime('+1 hour'));
    
    password_reset_store_token($user['id'], $token, $expiresAt);
    email_send_password_reset($email, $token);
    
    return true;
}

function password_reset_verify_token($token) {
    $conn = db_connect();
    if ($conn === null) {
        return null;
    }
    
    $stmt = $conn->prepare(
        "SELECT user_id, expires_at 
         FROM password_resets 
         WHERE token = :token AND used = 0 AND expires_at > NOW()"
    );
    $stmt->execute(['token' => $token]);
    $reset = $stmt->fetch();
    
    return $reset ?: null;
}

function password_reset_reset($token, $newPassword) {
    $reset = password_reset_verify_token($token);
    if (!$reset) {
        return false;
    }
    
    users_update((int) $reset['user_id'], ['password' => $newPassword]);
    password_reset_mark_as_used($token);
    
    return true;
}

function password_reset_generate_token() {
    return bin2hex(random_bytes(32));
}

function password_reset_store_token($userId, $token, $expiresAt) {
    $conn = db_connect();
    if ($conn === null) {
        return;
    }
    
    $conn->exec("
        CREATE TABLE IF NOT EXISTS password_resets (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            token VARCHAR(64) NOT NULL,
            expires_at DATETIME NOT NULL,
            used TINYINT(1) DEFAULT 0,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_token (token),
            INDEX idx_user_id (user_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
    
    $stmt = $conn->prepare("DELETE FROM password_resets WHERE user_id = :user_id");
    $stmt->execute(['user_id' => $userId]);
    
    $stmt = $conn->prepare(
        "INSERT INTO password_resets (user_id, token, expires_at) VALUES (:user_id, :token, :expires_at)"
    );
    $stmt->execute([
        'user_id' => $userId,
        'token' => $token,
        'expires_at' => $expiresAt
    ]);
}

function password_reset_mark_as_used($token) {
    $conn = db_connect();
    if ($conn === null) {
        return;
    }
    
    $stmt = $conn->prepare("UPDATE password_resets SET used = 1 WHERE token = :token");
    $stmt->execute(['token' => $token]);
}

