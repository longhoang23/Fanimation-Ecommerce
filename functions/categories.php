<?php

require_once __DIR__ . '/../includes/database.php';

function categories_all() {
    $conn = db_connect();
    if ($conn === null) {
        return [];
    }
    
    $stmt = $conn->query("SELECT id, name FROM categories ORDER BY name");
    return $stmt->fetchAll() ?: [];
}

function categories_find_by_id($id) {
    $conn = db_connect();
    if ($conn === null) {
        return null;
    }
    
    $stmt = $conn->prepare("SELECT id, name FROM categories WHERE id = :id");
    $stmt->execute(['id' => $id]);
    return $stmt->fetch() ?: null;
}

