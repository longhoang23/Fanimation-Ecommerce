<?php

if (php_sapi_name() === 'cli-server') {
    $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    
    // Always route API requests through index.php
    if (strpos($uri, '/api/') === 0) {
        $_SERVER['SCRIPT_NAME'] = '/index.php';
        require __DIR__ . '/index.php';
        exit;
    }
    
    // Serve static files if they exist (CSS, JS, images, etc.)
    $file = __DIR__ . $uri;
    if (file_exists($file) && is_file($file) && !is_dir($file)) {
        // Check if it's a static file (not PHP)
        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        $staticExts = ['css', 'js', 'jpg', 'jpeg', 'png', 'gif', 'svg', 'ico', 'woff', 'woff2', 'ttf', 'eot', 'json', 'xml', 'txt'];
        if (in_array($ext, $staticExts)) {
            // Set proper MIME types for static files
            $mimeTypes = [
                'js' => 'application/javascript',
                'css' => 'text/css',
                'json' => 'application/json',
                'svg' => 'image/svg+xml',
                'png' => 'image/png',
                'jpg' => 'image/jpeg',
                'jpeg' => 'image/jpeg',
                'gif' => 'image/gif',
                'ico' => 'image/x-icon',
                'woff' => 'font/woff',
                'woff2' => 'font/woff2',
                'ttf' => 'font/ttf',
                'eot' => 'application/vnd.ms-fontobject',
                'xml' => 'application/xml',
                'txt' => 'text/plain',
            ];
            
            $mimeType = $mimeTypes[$ext] ?? 'application/octet-stream';
            header('Content-Type: ' . $mimeType . '; charset=utf-8');
            
            // Read and output the file
            readfile($file);
            exit;
        }
    }
    
    // All other requests go through index.php
    $_SERVER['SCRIPT_NAME'] = '/index.php';
    require __DIR__ . '/index.php';
    exit;
}

// If not using built-in server, just require index.php
require __DIR__ . '/index.php';

