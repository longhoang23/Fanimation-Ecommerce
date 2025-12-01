-- SQL Script để thêm bảng faqs vào database fanimation_db
-- Chạy script này trong phpMyAdmin hoặc MySQL client

USE `fanimation_db`;

-- --------------------------------------------------------

--
-- Table structure for table `faqs`
--

CREATE TABLE IF NOT EXISTS `faqs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `question` varchar(500) NOT NULL,
  `answer` text NOT NULL,
  `category` varchar(100) DEFAULT 'general',
  `display_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_category` (`category`),
  KEY `idx_display_order` (`display_order`),
  KEY `idx_is_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `faqs`
--

INSERT INTO `faqs` (`id`, `question`, `answer`, `category`, `display_order`, `is_active`) VALUES
(1, 'Tôi có thể điều khiển quạt Fanimation bằng điện thoại không?', 'Có. Ứng dụng Fanimation Home trên iOS và Android cho phép điều chỉnh tốc độ, hẹn giờ, chế độ gió và theo dõi điện năng.', 'product', 1, 1),
(2, 'Chính sách bảo hành như thế nào?', 'Động cơ bảo hành 5 năm, linh kiện điện tử 2 năm. Có dịch vụ bảo trì tận nơi tại các thành phố lớn.', 'warranty', 2, 1),
(3, 'Sản phẩm có được lắp đặt miễn phí không?', 'Có cho đơn hàng quạt trần từ 2 sản phẩm trở lên hoặc theo chương trình ưu đãi.', 'installation', 3, 1),
(4, 'Tôi có thể xem sản phẩm trực tiếp ở đâu?', 'Fanimation có showroom tại Hà Nội, TP.HCM, Đà Nẵng. Có thể đặt lịch tư vấn trực tuyến.', 'showroom', 4, 1),
(5, 'Ở tỉnh thành xa có hỗ trợ lắp đặt tại nhà không?', 'Có. Chúng tôi có đội kỹ thuật lưu động, miễn phí lắp đặt tại 35 tỉnh thành và hỗ trợ trực tuyến với bộ hướng dẫn chi tiết.', 'installation', 5, 1),
(6, 'Thời gian giao hàng mất bao lâu?', 'Đơn nội thành được giao trong 24h, ngoại tỉnh từ 2-4 ngày làm việc. Bạn sẽ nhận email tracking sau khi xác nhận đơn hàng.', 'shipping', 6, 1),
(7, 'Fanimation có chương trình bảo trì định kỳ không?', 'Có gói bảo trì trọn vòng đời: kiểm tra định kỳ 6 tháng/lần, vệ sinh miễn phí và cập nhật firmware cho các mẫu quạt thông minh.', 'warranty', 7, 1);

COMMIT;
