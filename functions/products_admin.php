<?php

require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/products.php';

function products_create($data) {
    $conn = db_connect();
    if ($conn === null) {
        throw new RuntimeException('Database connection required');
    }
    
    $hasBrandId = isset($data['brand_id']) && $data['brand_id'] !== '';
    
    if ($hasBrandId) {
        $stmt = $conn->prepare("
            INSERT INTO products (sku, name, category_id, product_type, brand_id, price, sale_price, rating, stock, description, features, colors, images)
            VALUES (:sku, :name, :category_id, :product_type, :brand_id, :price, :sale_price, :rating, :stock, :description, :features, :colors, :images)
        ");
        $params = [
            'sku' => $data['sku'],
            'name' => $data['name'],
            'category_id' => (int) $data['category_id'],
            'product_type' => $data['product_type'] ?? '',
            'brand_id' => (int) $data['brand_id'],
            'price' => (float) $data['price'],
            'sale_price' => !empty($data['sale_price']) ? (float) $data['sale_price'] : null,
            'rating' => (float) ($data['rating'] ?? 0.0),
            'stock' => (int) ($data['stock'] ?? 0),
            'description' => $data['description'] ?? null,
            'features' => $data['features'] ?? null,
            'colors' => $data['colors'] ?? null,
            'images' => $data['images'] ?? null,
        ];
    } else {
        $stmt = $conn->prepare("
            INSERT INTO products (sku, name, category_id, product_type, brand, price, sale_price, rating, stock, description, features, colors, images)
            VALUES (:sku, :name, :category_id, :product_type, :brand, :price, :sale_price, :rating, :stock, :description, :features, :colors, :images)
        ");
        $params = [
            'sku' => $data['sku'],
            'name' => $data['name'],
            'category_id' => (int) $data['category_id'],
            'product_type' => $data['product_type'] ?? '',
            'brand' => $data['brand'] ?? '',
            'price' => (float) $data['price'],
            'sale_price' => !empty($data['sale_price']) ? (float) $data['sale_price'] : null,
            'rating' => (float) ($data['rating'] ?? 0.0),
            'stock' => (int) ($data['stock'] ?? 0),
            'description' => $data['description'] ?? null,
            'features' => $data['features'] ?? null,
            'colors' => $data['colors'] ?? null,
            'images' => $data['images'] ?? null,
        ];
    }
    
    $stmt->execute($params);
    
    $id = (int) $conn->lastInsertId();
    return products_find_by_id($id) ?? [];
}

function products_update($id, $data) {
    $conn = db_connect();
    if ($conn === null) {
        throw new RuntimeException('Database connection required');
    }
    
    $fields = [];
    $params = ['id' => $id];
    
    $allowedFields = ['sku', 'name', 'category_id', 'product_type', 'brand', 'brand_id', 'price', 'sale_price', 'rating', 'stock', 'description', 'features', 'colors', 'images'];
    
    foreach ($allowedFields as $field) {
        if (array_key_exists($field, $data)) {
            $fields[] = "{$field} = :{$field}";
            if ($field === 'category_id' || $field === 'brand_id') {
                $params[$field] = (int) $data[$field];
            } elseif ($field === 'stock') {
                $params[$field] = (int) $data[$field];
            } elseif (in_array($field, ['price', 'sale_price', 'rating'])) {
                $params[$field] = $data[$field] !== null && $data[$field] !== '' ? (float) $data[$field] : null;
            } else {
                $params[$field] = $data[$field];
            }
        }
    }
    
    if (empty($fields)) {
        return false;
    }
    
    $sql = "UPDATE products SET " . implode(', ', $fields) . " WHERE id = :id";
    $stmt = $conn->prepare($sql);
    return $stmt->execute($params);
}

function products_delete($id) {
    $conn = db_connect();
    if ($conn === null) {
        throw new RuntimeException('Database connection required');
    }
    
    $stmt = $conn->prepare("DELETE FROM products WHERE id = :id");
    return $stmt->execute(['id' => $id]);
}

function products_get_raw_by_id($id) {
    $conn = db_connect();
    if ($conn === null) {
        return null;
    }
    
    $stmt = $conn->prepare("
        SELECT p.*, b.name AS brand_name, b.id AS brand_id 
        FROM products p 
        LEFT JOIN brands b ON b.id = p.brand_id 
        WHERE p.id = :id
    ");
    $stmt->execute(['id' => $id]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result ?: null;
}

function products_handle_image_upload($sku, $productId = null) {
    if (empty($sku)) {
        return null;
    }
    
    if (!isset($_FILES['images']) || $_FILES['images']['error'][0] === UPLOAD_ERR_NO_FILE) {
        if ($productId !== null) {
            $product = products_get_raw_by_id($productId);
            return $product['images'] ?? null;
        }
        return null;
    }
    
    $uploadDir = dirname(__DIR__, 1) . '/public/assets/images/products/' . $sku . '/';
    
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    $uploadedImages = [];
    $files = $_FILES['images'];
    $fileCount = count($files['name']);
    
    for ($i = 0; $i < $fileCount; $i++) {
        if ($files['error'][$i] !== UPLOAD_ERR_OK) {
            continue;
        }
        
        $tmpName = $files['tmp_name'][$i];
        $originalName = $files['name'][$i];
        $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        if (!in_array($extension, $allowedExtensions)) {
            continue;
        }
        
        $fileName = ($i === 0 ? 'thumb' : 'img_' . ($i + 1)) . '.' . $extension;
        $targetPath = $uploadDir . $fileName;
        
        if (move_uploaded_file($tmpName, $targetPath)) {
            $uploadedImages[] = '/assets/images/products/' . $sku . '/' . $fileName;
        }
    }
    
    if (!empty($uploadedImages)) {
        return implode(';', $uploadedImages);
    }
    
    if ($productId !== null) {
        $product = products_get_raw_by_id($productId);
        return $product['images'] ?? null;
    }
    
    return null;
}

