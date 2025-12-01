-- SQL Script để thêm bảng about_us vào database fanimation_db
-- Chạy script này trong phpMyAdmin hoặc MySQL client

USE `fanimation_db`;

-- --------------------------------------------------------

--
-- Table structure for table `about_us`
--

CREATE TABLE IF NOT EXISTS `about_us` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `section_key` varchar(50) NOT NULL,
  `title` varchar(200) NOT NULL,
  `content` text NOT NULL,
  `icon` varchar(50) DEFAULT NULL,
  `display_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `section_key` (`section_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `about_us`
--

INSERT INTO `about_us` (`id`, `section_key`, `title`, `content`, `icon`, `display_order`, `is_active`) VALUES
(1, 'innovation', 'Đổi mới liên tục', 'Tích hợp IoT, cảm biến và AI để cá nhân hóa luồng gió cho từng không gian sống.', '💡', 1, 1),
(2, 'eco_friendly', 'Thân thiện môi trường', 'Động cơ DC tối ưu, vật liệu tái chế đạt chuẩn RoHS, tiết kiệm 35% năng lượng.', '🌿', 2, 1),
(3, 'customer_support', 'Đồng hành khách hàng', 'Dịch vụ kỹ thuật 24/7 và chương trình bảo trì trọn vòng đời sản phẩm.', '🤝', 3, 1);

COMMIT;
