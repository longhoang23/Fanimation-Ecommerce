<?php

require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/helpers.php';

function reviews_for_product($sku) {
    $conn = db_connect();
    $sampleData = load_sample_data();
    
    if ($conn === null) {
        return array_values(array_filter($sampleData['reviews'], function($review) use ($sku) {
            return $review['product_sku'] === $sku;
        }));
    }
    
    $stmt = $conn->prepare(
        "SELECT COALESCE(u.full_name, 'Khách hàng') as customer_name, r.id, r.rating, r.comment, r.created_at, r.updated_at, r.user_id
         FROM review r
         INNER JOIN products p ON p.id = r.product_id
         LEFT JOIN users u ON r.user_id = u.id
         WHERE p.sku = :sku
         AND r.deleted_at IS NULL
         ORDER BY r.created_at DESC"
    );
    $stmt->execute(['sku' => $sku]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
}

function reviews_latest($limit = 5) {
    $conn = db_connect();
    $sampleData = load_sample_data();
    
    if ($conn === null) {
        return array_slice($sampleData['reviews'], -$limit);
    }
    
    $sql = "SELECT COALESCE(u.full_name, 'Khách hàng') as customer_name, r.rating, r.comment, r.created_at, p.name AS product_name, p.sku
            FROM review r
            INNER JOIN products p ON p.id = r.product_id
            LEFT JOIN users u ON r.user_id = u.id
            WHERE r.deleted_at IS NULL
            ORDER BY r.created_at DESC
            LIMIT :limit";
    $stmt = $conn->prepare($sql);
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll() ?: [];
}

function reviews_rating_stats() {
    $conn = db_connect();
    $sampleData = load_sample_data();
    
    if ($conn === null) {
        $stats = [];
        foreach ($sampleData['reviews'] as $review) {
            $sku = $review['product_sku'] ?? null;
            if ($sku === null) {
                continue;
            }
            if (!isset($stats[$sku])) {
                $stats[$sku] = ['total' => 0, 'count' => 0];
            }
            $stats[$sku]['total'] += (float) $review['rating'];
            $stats[$sku]['count']++;
        }
        return reviews_format_stats($stats);
    }
    
    $sql = "SELECT p.sku, AVG(r.rating) AS avg_rating, COUNT(*) AS review_count
            FROM review r
            INNER JOIN products p ON p.id = r.product_id
            WHERE r.deleted_at IS NULL
            GROUP BY p.sku";
    $stmt = $conn->query($sql);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    
    $stats = [];
    foreach ($rows as $row) {
        $stats[$row['sku']] = [
            'average' => (float) $row['avg_rating'],
            'count' => (int) $row['review_count'],
        ];
    }
    return $stats;
}

function reviews_format_stats($stats) {
    $result = [];
    foreach ($stats as $sku => $data) {
        $count = $data['count'] ?? 0;
        $average = $count > 0 ? ($data['total'] / $count) : 0.0;
        $result[$sku] = [
            'average' => round($average, 2),
            'count' => $count,
        ];
    }
    return $result;
}

function reviews_find_by_user_and_sku($userId, $sku) {
    $conn = db_connect();
    if ($conn === null) {
        return null;
    }
    
    $stmt = $conn->prepare(
        "SELECT r.id, r.product_id, r.user_id, r.order_item_id, r.rating, r.comment, r.created_at, r.updated_at
         FROM review r
         INNER JOIN products p ON r.product_id = p.id
         WHERE r.user_id = :user_id
         AND p.sku = :sku
         AND r.deleted_at IS NULL
         ORDER BY r.created_at DESC
         LIMIT 1"
    );
    $stmt->execute(['user_id' => $userId, 'sku' => $sku]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    return $result ?: null;
}

function reviews_has_user_purchased($userId, $sku) {
    $conn = db_connect();
    if ($conn === null) {
        return null;
    }
    
    try {
        $conn->exec("
            CREATE TABLE IF NOT EXISTS orders (
                id INT AUTO_INCREMENT PRIMARY KEY,
                user_id INT NULL,
                guest_email VARCHAR(255) NULL,
                receiver_name VARCHAR(255) NOT NULL,
                receiver_phone VARCHAR(20) NOT NULL,
                shipping_address TEXT NOT NULL,
                payment_method VARCHAR(50) NOT NULL,
                total_price DECIMAL(10,2) NOT NULL,
                shipping_fee DECIMAL(10,2) DEFAULT 0.00,
                status ENUM('pending', 'processing', 'shipping', 'delivered', 'completed', 'cancelled') DEFAULT 'pending',
                payment_status ENUM('pending', 'paid', 'failed', 'refunded') DEFAULT 'pending',
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");
        
        $conn->exec("
            CREATE TABLE IF NOT EXISTS order_items (
                id INT AUTO_INCREMENT PRIMARY KEY,
                order_id INT NOT NULL,
                product_id INT NOT NULL,
                product_sku VARCHAR(255) NOT NULL,
                product_name VARCHAR(255) NOT NULL,
                quantity INT NOT NULL,
                price DECIMAL(10,2) NOT NULL,
                sale_price DECIMAL(10,2) NULL,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");
        
        $stmt = $conn->prepare(
            "SELECT oi.id as order_item_id, oi.product_id, oi.order_id, o.status
             FROM order_items oi
             INNER JOIN orders o ON oi.order_id = o.id
             INNER JOIN products p ON oi.product_id = p.id
             WHERE o.user_id = :user_id
             AND p.sku = :sku
             AND o.status IN ('delivered', 'completed')
             ORDER BY o.created_at DESC
             LIMIT 1"
        );
        $stmt->execute(['user_id' => $userId, 'sku' => $sku]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $result ?: null;
    } catch (PDOException $e) {
        error_log("Error checking purchase: " . $e->getMessage());
        return null;
    }
}

function reviews_create($sku, $userId, $rating, $comment) {
    require_once __DIR__ . '/products.php';
    
    $conn = db_connect();
    if ($conn === null) {
        throw new RuntimeException('Database connection không khả dụng');
    }
    
    $existingReview = reviews_find_by_user_and_sku($userId, $sku);
    if ($existingReview !== null) {
        return reviews_update((int) $existingReview['id'], $userId, $rating, $comment);
    }
    
    $purchase = reviews_has_user_purchased($userId, $sku);
    if ($purchase === null) {
        throw new RuntimeException('Bạn cần mua sản phẩm này và nhận hàng thành công trước khi đánh giá');
    }
    
    $conn->beginTransaction();
    
    try {
        $product = products_find_by_sku($sku);
        if ($product === null) {
            throw new RuntimeException('Không tìm thấy sản phẩm');
        }
        
        $orderItemId = $purchase['order_item_id'] ?? null;
        
        $stmt = $conn->prepare(
            "INSERT INTO review (product_id, user_id, order_item_id, rating, comment, created_at)
             VALUES (:product_id, :user_id, :order_item_id, :rating, :comment, NOW())"
        );
        $stmt->execute([
            'product_id' => $product['id'],
            'user_id' => $userId,
            'order_item_id' => $orderItemId,
            'rating' => $rating,
            'comment' => $comment,
        ]);
        
        $reviewId = (int) $conn->lastInsertId();
        
        reviews_update_product_rating($product['id']);
        
        $conn->commit();
        
        return [
            'id' => $reviewId,
            'product_id' => $product['id'],
            'user_id' => $userId,
            'rating' => $rating,
            'comment' => $comment,
            'created_at' => date('Y-m-d H:i:s'),
        ];
    } catch (Exception $e) {
        $conn->rollBack();
        throw $e;
    }
}

function reviews_update($reviewId, $userId, $rating, $comment) {
    $conn = db_connect();
    if ($conn === null) {
        throw new RuntimeException('Database connection không khả dụng');
    }
    
    $stmt = $conn->prepare(
        "SELECT r.*, p.sku
         FROM review r
         INNER JOIN products p ON r.product_id = p.id
         WHERE r.id = :review_id
         AND r.user_id = :user_id
         AND r.deleted_at IS NULL"
    );
    $stmt->execute(['review_id' => $reviewId, 'user_id' => $userId]);
    $review = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($review === null) {
        throw new RuntimeException('Không tìm thấy đánh giá hoặc bạn không có quyền sửa đánh giá này');
    }
    
    $conn->beginTransaction();
    
    try {
        $updateStmt = $conn->prepare(
            "UPDATE review 
             SET rating = :rating, comment = :comment, updated_at = NOW()
             WHERE id = :review_id"
        );
        $updateStmt->execute([
            'review_id' => $reviewId,
            'rating' => $rating,
            'comment' => $comment,
        ]);
        
        reviews_update_product_rating((int) $review['product_id']);
        
        $conn->commit();
        
        return [
            'id' => $reviewId,
            'product_id' => (int) $review['product_id'],
            'user_id' => $userId,
            'rating' => $rating,
            'comment' => $comment,
            'created_at' => $review['created_at'],
            'updated_at' => date('Y-m-d H:i:s'),
        ];
    } catch (Exception $e) {
        $conn->rollBack();
        throw $e;
    }
}

function reviews_update_product_rating($productId) {
    $conn = db_connect();
    if ($conn === null) {
        return;
    }
    
    $stmt = $conn->prepare(
        "SELECT AVG(rating) as avg_rating FROM review WHERE product_id = :product_id AND deleted_at IS NULL"
    );
    $stmt->execute(['product_id' => $productId]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $avgRating = round((float) ($result['avg_rating'] ?? 0), 1);
    
    $updateStmt = $conn->prepare(
        "UPDATE products SET rating = :rating WHERE id = :product_id"
    );
    $updateStmt->execute([
        'rating' => $avgRating,
        'product_id' => $productId,
    ]);
}

