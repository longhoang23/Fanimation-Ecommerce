<?php

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/request.php';
require_once __DIR__ . '/../includes/response.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../functions/reviews.php';

$reviews = reviews_latest();
$reviewStats = reviews_rating_stats();

$content = render_view('pages/reviews');

response_view('layout', [
    'title' => 'Đánh giá',
    'content' => $content,
    'initialData' => [
        'reviews' => $reviews,
        'review_stats' => $reviewStats,
    ],
]);

