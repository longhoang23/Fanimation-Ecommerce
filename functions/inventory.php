<?php

require_once __DIR__ . '/../includes/database.php';

function inventory_ensure_table() {
    $conn = db_connect();
    if ($conn === null) {
        return;
    }
    
    $conn->exec("
        CREATE TABLE IF NOT EXISTS inventory_transactions (
            id INT AUTO_INCREMENT PRIMARY KEY,
            product_id INT NOT NULL,
            type ENUM('import', 'export') NOT NULL,
            quantity INT NOT NULL,
            unit_price DECIMAL(10,2) DEFAULT NULL,
            note TEXT DEFAULT NULL,
            created_by INT DEFAULT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            KEY idx_product_id (product_id),
            KEY idx_type (type),
            KEY idx_created_at (created_at),
            FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
}

function inventory_get_stock($productId) {
    $conn = db_connect();
    if ($conn === null) {
        return 0;
    }
    
    $stmt = $conn->prepare(
        "SELECT COALESCE(stock, 0) as stock
         FROM products
         WHERE id = :product_id"
    );
    $stmt->execute(['product_id' => $productId]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    return (int) ($result['stock'] ?? 0);
}

function inventory_get_all_stocks() {
    $conn = db_connect();
    if ($conn === null) {
        return [];
    }
    
    $stmt = $conn->query(
        "SELECT
            p.id,
            p.sku,
            p.name,
            COALESCE(p.stock, 0) as stock
         FROM products p
         ORDER BY p.sku ASC"
    );
    
    return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
}

function inventory_import($productId, $quantity, $unitPrice = null, $note = null, $createdBy = null) {
    $conn = db_connect();
    if ($conn === null) {
        return false;
    }
    
    inventory_ensure_table();
    
    try {
        $conn->beginTransaction();
        
        $stmt = $conn->prepare(
            "INSERT INTO inventory_transactions (product_id, type, quantity, unit_price, note, created_by)
             VALUES (:product_id, 'import', :quantity, :unit_price, :note, :created_by)"
        );
        $stmt->execute([
            'product_id' => $productId,
            'quantity' => $quantity,
            'unit_price' => $unitPrice,
            'note' => $note,
            'created_by' => $createdBy,
        ]);
        
        $updateStmt = $conn->prepare(
            "UPDATE products SET stock = COALESCE(stock, 0) + :quantity WHERE id = :product_id"
        );
        $updateStmt->execute([
            'product_id' => $productId,
            'quantity' => $quantity,
        ]);
        
        $conn->commit();
        return true;
    } catch (Exception $e) {
        if ($conn->inTransaction()) {
            $conn->rollBack();
        }
        return false;
    }
}

function inventory_export($productId, $quantity, $note = null, $createdBy = null, $unitPrice = null) {
    $conn = db_connect();
    if ($conn === null) {
        return false;
    }
    
    inventory_ensure_table();
    
    $currentStock = inventory_get_stock($productId);
    if ($currentStock < $quantity) {
        throw new RuntimeException("Không đủ hàng trong kho. Tồn kho hiện tại: {$currentStock}");
    }
    
    try {
        $conn->beginTransaction();
        
        $stmt = $conn->prepare(
            "INSERT INTO inventory_transactions (product_id, type, quantity, unit_price, note, created_by)
             VALUES (:product_id, 'export', :quantity, :unit_price, :note, :created_by)"
        );
        $stmt->execute([
            'product_id' => $productId,
            'quantity' => $quantity,
            'unit_price' => $unitPrice,
            'note' => $note,
            'created_by' => $createdBy,
        ]);
        
        $updateStmt = $conn->prepare(
            "UPDATE products SET stock = GREATEST(COALESCE(stock, 0) - :quantity, 0) WHERE id = :product_id"
        );
        $updateStmt->execute([
            'product_id' => $productId,
            'quantity' => $quantity,
        ]);
        
        $conn->commit();
        return true;
    } catch (Exception $e) {
        if ($conn->inTransaction()) {
            $conn->rollBack();
        }
        throw $e;
    }
}

function inventory_get_transactions($filters = []) {
    $conn = db_connect();
    if ($conn === null) {
        return [];
    }
    
    inventory_ensure_table();
    
    $sql = "SELECT it.*, 
                   p.name as product_name,
                   p.sku as product_sku,
                   u.full_name as created_by_name
            FROM inventory_transactions it
            LEFT JOIN products p ON it.product_id = p.id
            LEFT JOIN users u ON it.created_by = u.id
            WHERE 1=1";
    
    $params = [];
    
    if (!empty($filters['product_id'])) {
        $sql .= " AND it.product_id = :product_id";
        $params['product_id'] = (int) $filters['product_id'];
    }
    
    if (!empty($filters['type'])) {
        $sql .= " AND it.type = :type";
        $params['type'] = $filters['type'];
    }
    
    $sql .= " ORDER BY it.created_at DESC, it.id DESC";
    
    if (!empty($filters['limit'])) {
        $limit = (int) $filters['limit'];
        $sql .= " LIMIT " . $limit;
    }
    
    $stmt = $conn->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
}

