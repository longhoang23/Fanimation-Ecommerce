<?php

require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/gallery.php';

function gallery_find_by_id($id) {
    $conn = db_connect();
    if ($conn === null) {
        return null;
    }
    
    $stmt = $conn->prepare(
        "SELECT id, title, image_url AS image, description
         FROM gallery_items WHERE id = :id"
    );
    $stmt->execute(['id' => $id]);
    $result = $stmt->fetch();
    
    return $result ? gallery_map($result) : null;
}

function gallery_get_raw_by_id($id) {
    $conn = db_connect();
    if ($conn === null) {
        return null;
    }
    
    $stmt = $conn->prepare("SELECT * FROM gallery_items WHERE id = :id");
    $stmt->execute(['id' => $id]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result ?: null;
}

function gallery_create($data) {
    $conn = db_connect();
    if ($conn === null) {
        throw new RuntimeException('Database connection required');
    }
    
    $stmt = $conn->prepare(
        "INSERT INTO gallery_items (title, image_url, description)
         VALUES (:title, :image_url, :description)"
    );
    
    $stmt->execute([
        'title' => $data['title'],
        'image_url' => $data['image_url'] ?? null,
        'description' => $data['description'] ?? null,
    ]);
    
    $id = (int) $conn->lastInsertId();
    return gallery_find_by_id($id) ?? [];
}

function gallery_update($id, $data) {
    $conn = db_connect();
    if ($conn === null) {
        throw new RuntimeException('Database connection required');
    }
    
    $fields = [];
    $params = ['id' => $id];
    
    if (isset($data['title'])) {
        $fields[] = 'title = :title';
        $params['title'] = $data['title'];
    }
    if (isset($data['image_url'])) {
        $fields[] = 'image_url = :image_url';
        $params['image_url'] = $data['image_url'];
    }
    if (isset($data['description'])) {
        $fields[] = 'description = :description';
        $params['description'] = $data['description'];
    }
    
    if (empty($fields)) {
        return false;
    }
    
    $sql = "UPDATE gallery_items SET " . implode(', ', $fields) . " WHERE id = :id";
    $stmt = $conn->prepare($sql);
    return $stmt->execute($params);
}

function gallery_delete($id) {
    $conn = db_connect();
    if ($conn === null) {
        throw new RuntimeException('Database connection required');
    }
    
    $stmt = $conn->prepare("DELETE FROM gallery_items WHERE id = :id");
    return $stmt->execute(['id' => $id]);
}

