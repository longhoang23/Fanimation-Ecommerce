<?php
/**
 * Router file ở thư mục gốc - redirect đến router.php trong thư mục public
 * File này đảm bảo server có thể chạy từ thư mục gốc hoặc từ thư mục public
 */

// Thử các đường dẫn có thể có
$possiblePaths = [
    // Nếu đang ở G:\BTVN\Project 1 (thư mục gốc workspace)
    __DIR__ . DIRECTORY_SEPARATOR . 'Project 1' . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . 'router.php',
    // Nếu đang ở G:\BTVN\Project 1\Project 1 (thư mục project)
    __DIR__ . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . 'router.php',
];

$found = false;
foreach ($possiblePaths as $publicRouter) {
    if (file_exists($publicRouter)) {
        require_once $publicRouter;
        $found = true;
        break;
    }
}

if (!$found) {
    http_response_code(500);
    die('Error: Không tìm thấy router.php trong thư mục public. Vui lòng chạy server từ thư mục public hoặc sử dụng file start-server.bat');
}

