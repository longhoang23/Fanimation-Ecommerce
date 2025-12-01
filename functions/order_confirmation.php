<?php

require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/config.php';

function order_confirmation_create_token($orderId, $email) {
    $conn = db_connect();
    if ($conn === null) {
        throw new RuntimeException('Database connection không khả dụng');
    }
    
    $conn->exec("
        CREATE TABLE IF NOT EXISTS order_confirmations (
            id INT AUTO_INCREMENT PRIMARY KEY,
            order_id INT NOT NULL,
            token VARCHAR(64) NOT NULL,
            email VARCHAR(255) NOT NULL,
            expires_at DATETIME NOT NULL,
            confirmed TINYINT(1) DEFAULT 0,
            confirmed_at DATETIME NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY unique_token (token),
            KEY idx_order_id (order_id),
            KEY idx_email (email),
            FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
    
    $token = bin2hex(random_bytes(32));
    $expiresAt = date('Y-m-d H:i:s', strtotime('+24 hours'));
    
    $stmt = $conn->prepare(
        "DELETE FROM order_confirmations WHERE order_id = :order_id AND confirmed = 0"
    );
    $stmt->execute(['order_id' => $orderId]);
    
    $stmt = $conn->prepare(
        "INSERT INTO order_confirmations (order_id, token, email, expires_at) 
         VALUES (:order_id, :token, :email, :expires_at)"
    );
    $stmt->execute([
        'order_id' => $orderId,
        'token' => $token,
        'email' => $email,
        'expires_at' => $expiresAt,
    ]);
    
    return $token;
}

function order_confirmation_confirm($token) {
    $conn = db_connect();
    if ($conn === null) {
        return null;
    }
    
    $stmt = $conn->prepare(
        "SELECT oc.*, o.status, o.payment_method, o.payment_status
         FROM order_confirmations oc
         INNER JOIN orders o ON oc.order_id = o.id
         WHERE oc.token = :token AND oc.confirmed = 0 AND oc.expires_at > NOW()"
    );
    $stmt->execute(['token' => $token]);
    $confirmation = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$confirmation) {
        return null;
    }
    
    $updateStmt = $conn->prepare(
        "UPDATE order_confirmations 
         SET confirmed = 1, confirmed_at = NOW() 
         WHERE id = :id"
    );
    $updateStmt->execute(['id' => $confirmation['id']]);
    
    $orderStmt = $conn->prepare(
        "UPDATE orders 
         SET status = 'processing', updated_at = NOW() 
         WHERE id = :order_id AND status = 'pending'"
    );
    $orderStmt->execute(['order_id' => $confirmation['order_id']]);
    
    return $confirmation;
}

function order_confirmation_get_url($token) {
    $baseUrl = config_get('app.url', 'http://localhost:8000');
    return $baseUrl . '/checkout/confirm-order?token=' . urlencode($token);
}

