<?php

require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/helpers.php';

function products_all($filters = []) {
    $conn = db_connect();
    $sampleData = load_sample_data();
    
    if ($conn === null) {
        return products_filter_sample($filters, $sampleData);
    }
    
    $orderBy = $filters['order_by'] ?? 'price';
    $orderDir = strtoupper($filters['order_dir'] ?? 'ASC');
    $orderDir = $orderDir === 'DESC' ? 'DESC' : 'ASC';
    
    unset($filters['order_by'], $filters['order_dir']);
    
    $query = "SELECT p.*, c.slug AS category_slug, c.name AS category_name, b.name AS brand_name, b.id AS brand_id
              FROM products p
              INNER JOIN categories c ON c.id = p.category_id
              LEFT JOIN brands b ON b.id = p.brand_id";
    
    $conditions = [];
    $params = [];
    
    if (!empty($filters['category'])) {
        $conditions[] = 'c.slug = :category';
        $params['category'] = $filters['category'];
    }
    
    if (!empty($filters['type'])) {
        $conditions[] = 'p.product_type = :type';
        $params['type'] = $filters['type'];
    }
    
    if (!empty($filters['brand'])) {
        $conditions[] = 'p.brand = :brand';
        $params['brand'] = $filters['brand'];
    }
    
    if (!empty($filters['min_price'])) {
        $conditions[] = 'p.price >= :min_price';
        $params['min_price'] = (float) $filters['min_price'];
    }
    
    if (!empty($filters['max_price'])) {
        $conditions[] = 'p.price <= :max_price';
        $params['max_price'] = (float) $filters['max_price'];
    }
    
    if (!empty($filters['search'])) {
        $conditions[] = "(p.name LIKE :search OR p.description LIKE :search)";
        $params['search'] = '%' . $filters['search'] . '%';
    }
    
    if ($conditions !== []) {
        $query .= ' WHERE ' . implode(' AND ', $conditions);
    }
    
    $orderColumn = 'p.price';
    if ($orderBy === 'sku') $orderColumn = 'p.sku';
    elseif ($orderBy === 'name') $orderColumn = 'p.name';
    elseif ($orderBy === 'rating') $orderColumn = 'p.rating';
    
    $query .= " ORDER BY {$orderColumn} {$orderDir}";
    
    $stmt = $conn->prepare($query);
    $stmt->execute($params);
    $results = $stmt->fetchAll();
    
    return array_map('products_map', $results);
}

function products_find_by_sku($sku) {
    $conn = db_connect();
    $sampleData = load_sample_data();
    
    if ($conn === null) {
        foreach ($sampleData['products'] as $product) {
            if ($product['sku'] === $sku) {
                return products_enrich_sample($product);
            }
        }
        return null;
    }
    
    $stmt = $conn->prepare(
        "SELECT p.*, c.slug AS category_slug, c.name AS category_name
         FROM products p
         INNER JOIN categories c ON c.id = p.category_id
         WHERE p.sku = :sku"
    );
    $stmt->execute(['sku' => $sku]);
    $result = $stmt->fetch();
    
    return $result ? products_map($result) : null;
}

function products_find_by_id($id) {
    $conn = db_connect();
    if ($conn === null) {
        return null;
    }
    
    $stmt = $conn->prepare(
        "SELECT p.*, c.slug AS category_slug, c.name AS category_name
         FROM products p
         INNER JOIN categories c ON c.id = p.category_id
         WHERE p.id = :id"
    );
    $stmt->execute(['id' => $id]);
    $result = $stmt->fetch();
    
    return $result ? products_map($result) : null;
}

function products_filters() {
    $conn = db_connect();
    $sampleData = load_sample_data();
    
    if ($conn === null) {
        return [
            'categories' => array_values(array_unique(array_column($sampleData['products'], 'category'))),
            'types' => array_values(array_unique(array_column($sampleData['products'], 'type'))),
            'brands' => array_values(array_unique(array_column($sampleData['products'], 'brand'))),
            'colors' => [],
        ];
    }
    
    $categories = $conn->query("SELECT slug FROM categories ORDER BY name")->fetchAll(PDO::FETCH_COLUMN);
    $types = $conn->query("SELECT DISTINCT product_type FROM products ORDER BY product_type")->fetchAll(PDO::FETCH_COLUMN);
    $brands = $conn->query("SELECT DISTINCT brand FROM products ORDER BY brand")->fetchAll(PDO::FETCH_COLUMN);
    
    $colorsRaw = $conn->query("SELECT colors FROM products")->fetchAll(PDO::FETCH_COLUMN);
    $colors = [];
    foreach ($colorsRaw as $row) {
        $parts = array_map('trim', explode(',', (string) $row));
        $colors = array_merge($colors, $parts);
    }
    $colors = array_values(array_unique(array_filter($colors)));
    
    return [
        'categories' => $categories,
        'types' => $types,
        'brands' => $brands,
        'colors' => $colors,
    ];
}

function products_map($row) {
    require_once __DIR__ . '/../includes/services/ContentTranslations.php';
    
    $features = !empty($row['features']) ? array_values(array_filter(array_map('trim', explode(',', $row['features'])))) : [];
    $colors = !empty($row['colors']) ? array_values(array_filter(array_map('trim', explode(',', $row['colors'])))) : [];
    
    $images = [];
    if (!empty($row['images'])) {
        $images = array_values(array_filter(array_map('trim', explode(';', $row['images']))));
    }
    if (empty($images)) {
        $images = ['/assets/images/default-product.svg'];
    }
    
    return [
        'id' => (int) ($row['id'] ?? 0),
        'sku' => $row['sku'],
        'name' => $row['name'],
        'category_id' => (int) ($row['category_id'] ?? 0),
        'category' => $row['category_slug'] ?? $row['category'] ?? null,
        'type' => $row['product_type'],
        'brand' => $row['brand_name'] ?? $row['brand'] ?? null,
        'brand_id' => isset($row['brand_id']) && $row['brand_id'] !== null ? (int) $row['brand_id'] : null,
        'price' => (float) $row['price'],
        'sale_price' => isset($row['sale_price']) ? (float) $row['sale_price'] : null,
        'rating' => (float) $row['rating'],
        'stock' => isset($row['stock']) ? (int) $row['stock'] : 0,
        'description' => $row['description'],
        'features' => $features,
        'colors' => $colors,
        'images' => $images,
        'translations' => \App\Support\ContentTranslations::product($row['sku']),
    ];
}

function products_filter_sample($filters, $sampleData) {
    $filtered = array_values(array_filter($sampleData['products'], function($product) use ($filters) {
        if (!empty($filters['category']) && $product['category'] !== $filters['category']) {
            return false;
        }
        if (!empty($filters['type']) && $product['type'] !== $filters['type']) {
            return false;
        }
        if (!empty($filters['brand']) && $product['brand'] !== $filters['brand']) {
            return false;
        }
        if (!empty($filters['min_price']) && $product['price'] < (float) $filters['min_price']) {
            return false;
        }
        if (!empty($filters['max_price']) && $product['price'] > (float) $filters['max_price']) {
            return false;
        }
        if (!empty($filters['search'])) {
            $keyword = mb_strtolower($filters['search']);
            $haystack = mb_strtolower($product['name'] . ' ' . $product['description'] . ' ' . $product['brand']);
            if (!str_contains($haystack, $keyword)) {
                return false;
            }
        }
        return true;
    }));
    
    return array_map('products_enrich_sample', $filtered);
}

function products_enrich_sample($product) {
    require_once __DIR__ . '/../includes/services/ContentTranslations.php';
    $product['translations'] = \App\Support\ContentTranslations::product($product['sku']) ?? [];
    if (!isset($product['id'])) {
        $product['id'] = 0;
    }
    return $product;
}

