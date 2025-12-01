<?php

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/request.php';
require_once __DIR__ . '/../includes/response.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../functions/gallery.php';

$gallery = gallery_all();

$content = render_view('pages/gallery');

response_view('layout', [
    'title' => 'Thư viện',
    'content' => $content,
    'initialData' => [
        'gallery' => $gallery,
    ],
]);

