<?php

require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/email.php';

function otp_generate() {
    return sprintf('%06d', random_int(1, 999999));
}

function otp_send_by_email($email, $otp) {
    otp_store($email, 'email', $otp);
    return email_send_otp($email, $otp);
}

function otp_send_by_sms($phone, $otp) {
    otp_store($phone, 'sms', $otp);
    require_once __DIR__ . '/../includes/services/SMSService.php';
    $smsService = new \App\Support\SMSService();
    return $smsService->sendOTP($phone, $otp);
}

function otp_verify($identifier, $otp, $type = 'email') {
    $conn = db_connect();
    if ($conn === null) {
        return false;
    }
    
    $otp = preg_replace('/[^0-9]/', '', $otp);
    $otp = sprintf('%06d', (int) $otp);
    
    $identifier = trim($identifier);
    if ($type === 'email') {
        $identifier = strtolower($identifier);
    }
    
    $stmt = $conn->prepare(
        "SELECT id, otp, expires_at, used, created_at
         FROM otp_verifications 
         WHERE identifier = :identifier 
         AND type = :type 
         AND used = 0 
         AND expires_at > NOW()
         ORDER BY created_at DESC 
         LIMIT 1"
    );
    $stmt->execute([
        'identifier' => $identifier,
        'type' => $type
    ]);
    $verification = $stmt->fetch();
    
    if ($verification && $verification['otp'] === $otp) {
        otp_mark_as_used((int) $verification['id']);
        return true;
    }
    
    return false;
}

function otp_store($identifier, $type, $otp) {
    $conn = db_connect();
    if ($conn === null) {
        return;
    }
    
    $otp = sprintf('%06d', (int) $otp);
    
    $identifier = trim($identifier);
    if ($type === 'email') {
        $identifier = strtolower($identifier);
    }
    
    $conn->exec("
        CREATE TABLE IF NOT EXISTS otp_verifications (
            id INT AUTO_INCREMENT PRIMARY KEY,
            identifier VARCHAR(255) NOT NULL,
            type VARCHAR(20) NOT NULL,
            otp VARCHAR(10) NOT NULL,
            expires_at DATETIME NOT NULL,
            used TINYINT(1) DEFAULT 0,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_identifier (identifier),
            INDEX idx_otp (otp),
            INDEX idx_created_at (created_at)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
    
    $now = new DateTime('now', new DateTimeZone('Asia/Ho_Chi_Minh'));
    $now->modify('+10 minutes');
    $expiresAt = $now->format('Y-m-d H:i:s');
    
    $stmt = $conn->prepare(
        "INSERT INTO otp_verifications (identifier, type, otp, expires_at) 
         VALUES (:identifier, :type, :otp, :expires_at)"
    );
    $stmt->execute([
        'identifier' => $identifier,
        'type' => $type,
        'otp' => $otp,
        'expires_at' => $expiresAt
    ]);
}

function otp_mark_as_used($id) {
    $conn = db_connect();
    if ($conn === null) {
        return;
    }
    
    $stmt = $conn->prepare("UPDATE otp_verifications SET used = 1 WHERE id = :id");
    $stmt->execute(['id' => $id]);
}

