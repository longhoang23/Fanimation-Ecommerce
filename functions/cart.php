<?php

require_once __DIR__ . '/../includes/database.php';

function cart_find_by_user_id($userId) {
    $conn = db_connect();
    if ($conn === null) {
        return [];
    }
    
    $checkColumn = $conn->query("SHOW COLUMNS FROM products LIKE 'sale_price'")->fetch();
    $hasSalePrice = $checkColumn !== false;
    
    $salePriceSelect = $hasSalePrice ? 'p.sale_price as product_sale_price' : 'NULL as product_sale_price';
    
    $stmt = $conn->prepare(
        "SELECT c.*, 
                p.name as product_name, 
                p.sku as product_sku,
                p.price as product_price,
                $salePriceSelect,
                pi.image_url as product_image
         FROM cart c
         LEFT JOIN products p ON c.product_id = p.id
         LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.id = (
             SELECT id FROM product_images WHERE product_id = p.id LIMIT 1
         )
         WHERE c.user_id = :user_id
         ORDER BY c.created_at DESC"
    );
    $stmt->execute(['user_id' => $userId]);
    
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function cart_add_item($userId, $productId, $quantity = 1) {
    $conn = db_connect();
    if ($conn === null) {
        return false;
    }
    
    $conn->exec("
        CREATE TABLE IF NOT EXISTS cart (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            product_id INT NOT NULL,
            quantity INT NOT NULL DEFAULT 1,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            UNIQUE KEY unique_user_product (user_id, product_id),
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
    
    $existing = $conn->prepare(
        "SELECT id, quantity FROM cart WHERE user_id = :user_id AND product_id = :product_id"
    );
    $existing->execute(['user_id' => $userId, 'product_id' => $productId]);
    $item = $existing->fetch(PDO::FETCH_ASSOC);
    
    if ($item) {
        $stmt = $conn->prepare(
            "UPDATE cart SET quantity = quantity + :quantity, updated_at = NOW() 
             WHERE id = :id"
        );
        return $stmt->execute(['id' => $item['id'], 'quantity' => $quantity]);
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO cart (user_id, product_id, quantity, created_at, updated_at) 
             VALUES (:user_id, :product_id, :quantity, NOW(), NOW())"
        );
        return $stmt->execute([
            'user_id' => $userId,
            'product_id' => $productId,
            'quantity' => $quantity
        ]);
    }
}

function cart_update_quantity($cartId, $quantity) {
    $conn = db_connect();
    if ($conn === null) {
        return false;
    }
    
    if ($quantity <= 0) {
        return cart_remove_item($cartId);
    }
    
    $stmt = $conn->prepare(
        "UPDATE cart SET quantity = :quantity, updated_at = NOW() WHERE id = :id"
    );
    return $stmt->execute(['id' => $cartId, 'quantity' => $quantity]);
}

function cart_remove_item($cartId) {
    $conn = db_connect();
    if ($conn === null) {
        return false;
    }
    
    $stmt = $conn->prepare("DELETE FROM cart WHERE id = :id");
    return $stmt->execute(['id' => $cartId]);
}

function cart_clear($userId) {
    $conn = db_connect();
    if ($conn === null) {
        return false;
    }
    
    $stmt = $conn->prepare("DELETE FROM cart WHERE user_id = :user_id");
    return $stmt->execute(['user_id' => $userId]);
}

function cart_count_items($userId) {
    $conn = db_connect();
    if ($conn === null) {
        return 0;
    }
    
    $stmt = $conn->prepare(
        "SELECT SUM(quantity) as total FROM cart WHERE user_id = :user_id"
    );
    $stmt->execute(['user_id' => $userId]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    return (int) ($result['total'] ?? 0);
}

function cart_calculate_total($userId) {
    $items = cart_find_by_user_id($userId);
    $total = 0.0;
    
    foreach ($items as $item) {
        $price = (float) ($item['product_sale_price'] ?? $item['product_price'] ?? 0);
        $quantity = (int) ($item['quantity'] ?? 1);
        $total += $price * $quantity;
    }
    
    return $total;
}

