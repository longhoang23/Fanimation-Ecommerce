<?php

require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/products.php';
require_once __DIR__ . '/inventory.php';

function orders_find_by_user_id($userId, $status = null, $email = null) {
    $conn = db_connect();
    if ($conn === null) {
        return [];
    }
    
    $sql = "SELECT o.*, 
                   COUNT(oi.id) as item_count,
                   SUM(oi.quantity * COALESCE(oi.sale_price, oi.price)) as total_items_price
            FROM orders o
            LEFT JOIN order_items oi ON o.id = oi.order_id
            WHERE (o.user_id = :user_id";
    
    $params = ['user_id' => $userId];
    
    if (!empty($email)) {
        $sql .= " OR (o.user_id IS NULL AND o.guest_email = :email)";
        $params['email'] = $email;
    }
    
    $sql .= ")";
    
    if ($status !== null) {
        $sql .= " AND o.status = :status";
        $params['status'] = $status;
    }
    
    $sql .= " GROUP BY o.id ORDER BY o.created_at DESC";
    
    $stmt = $conn->prepare($sql);
    $stmt->execute($params);
    
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($orders as &$order) {
        $order['items'] = orders_get_items((int) $order['id']);
    }
    
    return $orders;
}

function orders_find_by_id($orderId) {
    $conn = db_connect();
    if ($conn === null) {
        return null;
    }
    
    $stmt = $conn->prepare(
        "SELECT o.*, u.email as user_email
         FROM orders o
         LEFT JOIN users u ON o.user_id = u.id
         WHERE o.id = :id"
    );
    $stmt->execute(['id' => $orderId]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($order) {
        $order['items'] = orders_get_items($orderId);
    }
    
    return $order ?: null;
}

function orders_get_items($orderId) {
    $conn = db_connect();
    if ($conn === null) {
        return [];
    }
    
    $stmt = $conn->prepare(
        "SELECT oi.*, p.name as product_name, p.sku as product_sku
         FROM order_items oi
         LEFT JOIN products p ON oi.product_id = p.id
         WHERE oi.order_id = :order_id"
    );
    $stmt->execute(['order_id' => $orderId]);
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($items as &$item) {
        $sku = trim($item['product_sku'] ?? '');
        if (!empty($sku)) {
            $product = products_find_by_sku($sku);
            if ($product !== null && !empty($product['images'])) {
                $item['product_image'] = $product['images'][0];
            } else {
                $item['product_image'] = '/assets/images/default-product.svg';
            }
        } else {
            $item['product_image'] = '/assets/images/default-product.svg';
        }
    }
    
    return $items;
}

function orders_all($filters = []) {
    $conn = db_connect();
    if ($conn === null) {
        return [];
    }
    
    $sql = "SELECT o.*, 
                   u.full_name as user_name,
                   u.email as user_email,
                   COUNT(oi.id) as item_count,
                   GROUP_CONCAT(DISTINCT p.name ORDER BY oi.id SEPARATOR ', ') as product_names
            FROM orders o
            LEFT JOIN users u ON o.user_id = u.id
            LEFT JOIN order_items oi ON o.id = oi.order_id
            LEFT JOIN products p ON oi.product_id = p.id
            WHERE 1=1";
    
    $params = [];
    
    if (!empty($filters['status'])) {
        $sql .= " AND o.status = :status";
        $params['status'] = $filters['status'];
    }
    
    if (!empty($filters['payment_status'])) {
        $sql .= " AND o.payment_status = :payment_status";
        $params['payment_status'] = $filters['payment_status'];
    }
    
    if (!empty($filters['search'])) {
        $sql .= " AND (o.receiver_name LIKE :search OR o.receiver_phone LIKE :search OR o.id = :search_id)";
        $params['search'] = '%' . $filters['search'] . '%';
        $params['search_id'] = is_numeric($filters['search']) ? (int) $filters['search'] : 0;
    }
    
    $sql .= " GROUP BY o.id ORDER BY o.created_at DESC";
    
    if (!empty($filters['limit'])) {
        $limit = (int) $filters['limit'];
        $sql .= " LIMIT " . $limit;
    }
    
    $stmt = $conn->prepare($sql);
    $stmt->execute($params);
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($orders as &$order) {
        $order['items'] = orders_get_items((int) $order['id']);
    }
    
    return $orders;
}

function orders_update_status($orderId, $status, $createdBy = null) {
    $conn = db_connect();
    if ($conn === null) {
        return false;
    }
    
    try {
        // Lấy trạng thái hiện tại của đơn hàng
        $currentStmt = $conn->prepare("SELECT status FROM orders WHERE id = :id");
        $currentStmt->execute(['id' => $orderId]);
        $currentOrder = $currentStmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$currentOrder) {
            return false;
        }
        
        $oldStatus = $currentOrder['status'];
        
        // Cập nhật trạng thái đơn hàng
        $stmt = $conn->prepare(
            "UPDATE orders SET status = :status, updated_at = NOW() WHERE id = :id"
        );
        $result = $stmt->execute(['id' => $orderId, 'status' => $status]);
        
        // Nếu trạng thái mới là 'delivered' và trạng thái cũ không phải 'delivered', trừ kho
        if ($result && $status === 'delivered' && $oldStatus !== 'delivered') {
            // Lấy danh sách sản phẩm trong đơn hàng
            $items = orders_get_items($orderId);
            
            foreach ($items as $item) {
                $productId = (int) ($item['product_id'] ?? 0);
                $quantity = (int) ($item['quantity'] ?? 0);
                
                if ($productId > 0 && $quantity > 0) {
                    try {
                        $note = "Xuất kho từ đơn hàng #{$orderId}";
                        inventory_export($productId, $quantity, $note, $createdBy);
                    } catch (Exception $e) {
                        // Log lỗi nhưng không rollback việc cập nhật trạng thái
                        error_log("Lỗi khi trừ kho cho đơn hàng #{$orderId}, sản phẩm #{$productId}: " . $e->getMessage());
                    }
                }
            }
        }
        
        return $result;
    } catch (Exception $e) {
        error_log("Lỗi khi cập nhật trạng thái đơn hàng #{$orderId}: " . $e->getMessage());
        return false;
    }
}

function orders_update_payment_status($orderId, $paymentStatus) {
    $conn = db_connect();
    if ($conn === null) {
        return false;
    }
    
    $stmt = $conn->prepare(
        "UPDATE orders SET payment_status = :payment_status, updated_at = NOW() WHERE id = :id"
    );
    return $stmt->execute(['id' => $orderId, 'payment_status' => $paymentStatus]);
}

function orders_get_statuses() {
    return [
        'pending' => 'Đã đặt',
        'processing' => 'Đang xử lý',
        'shipping' => 'Đang giao',
        'delivered' => 'Đã giao',
        'completed' => 'Đã thanh toán',
        'cancelled' => 'Đã hủy',
    ];
}

function orders_get_payment_statuses() {
    return [
        'pending' => 'Chưa thanh toán',
        'paid' => 'Đã thanh toán',
        'failed' => 'Thanh toán thất bại',
        'refunded' => 'Đã hoàn tiền',
    ];
}

