<?php
/**
 * Router redirect - Chuyển hướng đến router.php trong thư mục public
 * File này cho phép server chạy từ thư mục gốc vẫn hoạt động đúng
 */

$publicRouter = __DIR__ . '/public/router.php';

if (file_exists($publicRouter)) {
    require $publicRouter;
} else {
    http_response_code(500);
    die('Error: Không tìm thấy public/router.php. Vui lòng đảm bảo bạn đang chạy server từ thư mục gốc của project.');
}

