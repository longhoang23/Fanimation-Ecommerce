-- SQL Script để xóa bảng reviews (bảng cũ không dùng)
-- Bảng review (không có 's') đang được sử dụng trong code
-- Chạy script này trong phpMyAdmin hoặc MySQL client

USE `fanimation_db`;

-- Xóa bảng reviews (bảng cũ không dùng)
DROP TABLE IF EXISTS `reviews`;

-- Kiểm tra kết quả
-- SHOW TABLES LIKE 'review%';
-- Kết quả mong đợi: Chỉ còn bảng 'review' (không có 's')

COMMIT;
