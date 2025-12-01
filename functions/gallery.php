<?php

require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/helpers.php';

function gallery_all() {
    $conn = db_connect();
    $sampleData = load_sample_data();
    
    if ($conn === null) {
        return array_map('gallery_map', $sampleData['gallery']);
    }
    
    $stmt = $conn->query(
        "SELECT id, title, image_url AS image, description
         FROM gallery_items ORDER BY id ASC"
    );
    
    $rows = $stmt->fetchAll() ?: [];
    return array_map('gallery_map', $rows);
}

function gallery_map($row) {
    require_once __DIR__ . '/../includes/services/ContentTranslations.php';
    
    $title = $row['title'] ?? '';
    $description = $row['description'] ?? '';
    $slug = \App\Support\ContentTranslations::slugify($title);
    $image = gallery_resolve_image($slug, $row['image'] ?? '');
    
    return [
        'id' => isset($row['id']) ? (int) $row['id'] : null,
        'title' => $title,
        'description' => $description,
        'image' => $image,
        'slug' => $slug,
        'translations' => \App\Support\ContentTranslations::galleryByTitle($title),
    ];
}

function gallery_resolve_image($slug, $fallback) {
    if ($slug !== '') {
        $local = gallery_local_image($slug);
        if ($local !== null) {
            return $local;
        }
    }
    
    if (!empty($fallback)) {
        return $fallback;
    }
    
    return '/assets/images/default-gallery.svg';
}

function gallery_local_image($slug) {
    $publicPath = dirname(__DIR__, 2) . '/public';
    $dir = $publicPath . '/assets/images/gallery/' . $slug;
    if (!is_dir($dir)) {
        return null;
    }
    
    $files = glob($dir . '/*.{jpg,jpeg,png,webp,svg}', GLOB_BRACE) ?: [];
    if ($files === []) {
        return null;
    }
    
    usort($files, function($a, $b) {
        $priorityA = str_contains(strtolower(basename($a)), 'thumb') ? 0 : 1;
        $priorityB = str_contains(strtolower(basename($b)), 'thumb') ? 0 : 1;
        $diff = $priorityA <=> $priorityB;
        return $diff === 0 ? strcmp($a, $b) : $diff;
    });
    
    $relative = str_replace($publicPath, '', $files[0]);
    return str_replace('\\', '/', $relative);
}

