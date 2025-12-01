<?php

require_once __DIR__ . '/../includes/database.php';

function brands_all() {
    $conn = db_connect();
    if ($conn === null) {
        return [];
    }
    
    $stmt = $conn->query("SELECT * FROM brands ORDER BY id");
    return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
}

function brands_find_by_id($id) {
    $conn = db_connect();
    if ($conn === null) {
        return null;
    }
    
    $stmt = $conn->prepare("SELECT * FROM brands WHERE id = :id");
    $stmt->execute(['id' => $id]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result ?: null;
}

function brands_create($data) {
    $conn = db_connect();
    if ($conn === null) {
        throw new RuntimeException('Database connection required');
    }
    
    $slug = $data['slug'] ?? brands_generate_slug($data['name']);
    
    $stmt = $conn->prepare("
        INSERT INTO brands (name, slug, description, logo)
        VALUES (:name, :slug, :description, :logo)
    ");
    
    $stmt->execute([
        'name' => $data['name'],
        'slug' => $slug,
        'description' => $data['description'] ?? null,
        'logo' => $data['logo'] ?? null,
    ]);
    
    $id = (int) $conn->lastInsertId();
    return brands_find_by_id($id) ?? [];
}

function brands_update($id, $data) {
    $conn = db_connect();
    if ($conn === null) {
        throw new RuntimeException('Database connection required');
    }
    
    $fields = [];
    $params = ['id' => $id];
    
    $allowedFields = ['name', 'slug', 'description', 'logo'];
    
    foreach ($allowedFields as $field) {
        if (array_key_exists($field, $data)) {
            $fields[] = "{$field} = :{$field}";
            $params[$field] = $data[$field];
        }
    }
    
    if (empty($fields)) {
        return false;
    }
    
    if (isset($data['name']) && !isset($data['slug'])) {
        $fields[] = "slug = :slug";
        $params['slug'] = brands_generate_slug($data['name']);
    }
    
    $sql = "UPDATE brands SET " . implode(', ', $fields) . " WHERE id = :id";
    $stmt = $conn->prepare($sql);
    return $stmt->execute($params);
}

function brands_delete($id) {
    $conn = db_connect();
    if ($conn === null) {
        throw new RuntimeException('Database connection required');
    }
    
    $checkStmt = $conn->prepare("SELECT COUNT(*) as count FROM products WHERE brand_id = :id");
    $checkStmt->execute(['id' => $id]);
    $result = $checkStmt->fetch(PDO::FETCH_ASSOC);
    
    if ($result && (int)$result['count'] > 0) {
        throw new RuntimeException("Không thể xóa thương hiệu này vì có {$result['count']} sản phẩm đang sử dụng");
    }
    
    $stmt = $conn->prepare("DELETE FROM brands WHERE id = :id");
    return $stmt->execute(['id' => $id]);
}

function brands_generate_slug($name) {
    $slug = strtolower(trim($name));
    $slug = preg_replace('/\s+/', '-', $slug);
    $slug = preg_replace('/[^a-z0-9\-]/', '', $slug);
    $slug = preg_replace('/-+/', '-', $slug);
    $slug = trim($slug, '-');
    return $slug;
}

