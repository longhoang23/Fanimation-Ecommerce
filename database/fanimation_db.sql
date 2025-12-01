-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 24, 2025 at 10:20 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `fanimation_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `about_us`
--

CREATE TABLE `about_us` (
  `id` int(11) NOT NULL,
  `section_key` varchar(50) NOT NULL,
  `title` varchar(200) NOT NULL,
  `content` text NOT NULL,
  `icon` varchar(50) DEFAULT NULL,
  `display_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `about_us`
--

INSERT INTO `about_us` (`id`, `section_key`, `title`, `content`, `icon`, `display_order`, `is_active`) VALUES
(1, 'innovation', 'Đổi mới liên tục', 'Tích hợp IoT, cảm biến và AI để cá nhân hóa luồng gió cho từng không gian sống.', '💡', 1, 1),
(2, 'eco_friendly', 'Thân thiện môi trường', 'Động cơ DC tối ưu, vật liệu tái chế đạt chuẩn RoHS, tiết kiệm 35% năng lượng.', '🌿', 2, 1),
(3, 'customer_support', 'Đồng hành khách hàng', 'Dịch vụ kỹ thuật 24/7 và chương trình bảo trì trọn vòng đời sản phẩm.', '🤝', 3, 1);

-- --------------------------------------------------------

--
-- Table structure for table `analytics`
--

CREATE TABLE `analytics` (
  `id` int(11) NOT NULL,
  `visits` int(11) NOT NULL DEFAULT 0,
  `last_visit` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `analytics`
--

INSERT INTO `analytics` (`id`, `visits`, `last_visit`) VALUES
(1, 272, '2025-11-24 16:19:27');

-- --------------------------------------------------------

--
-- Table structure for table `brands`
--

CREATE TABLE `brands` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `brands`
--

INSERT INTO `brands` (`id`, `name`, `slug`, `description`, `logo`, `created_at`, `updated_at`) VALUES
(1, 'Dreo', 'dreo', NULL, NULL, '2025-11-23 14:44:43', '2025-11-23 14:44:43'),
(2, 'Dyson', 'dyson', NULL, NULL, '2025-11-23 14:44:43', '2025-11-23 14:44:43'),
(3, 'Panasonic', 'panasonic', NULL, NULL, '2025-11-23 14:44:43', '2025-11-23 14:44:43'),
(4, 'Hunter', 'hunter', NULL, NULL, '2025-11-23 14:44:43', '2025-11-23 14:44:43'),
(5, 'Big Ass Fans', 'big-ass-fans', NULL, NULL, '2025-11-23 14:44:43', '2025-11-23 14:44:43'),
(6, 'Minka-Aire', 'minka-aire', NULL, NULL, '2025-11-23 14:44:43', '2025-11-23 14:44:43'),
(7, 'Honeywell', 'honeywell', NULL, NULL, '2025-11-23 14:44:43', '2025-11-23 14:44:43'),
(8, 'Vornado', 'vornado', NULL, NULL, '2025-11-23 14:44:43', '2025-11-23 14:44:43'),
(9, 'Xiaomi', 'xiaomi', NULL, NULL, '2025-11-23 14:44:43', '2025-11-23 14:44:43'),
(10, 'KDK', 'kdk', NULL, NULL, '2025-11-23 14:44:43', '2025-11-23 14:44:43'),
(11, 'Sona', 'sona', NULL, NULL, '2025-11-23 14:44:43', '2025-11-23 14:44:43'),
(12, 'Mitsubishi Electric', 'mitsubishi-electric', NULL, NULL, '2025-11-23 14:44:43', '2025-11-23 14:44:43'),
(13, 'Philips Hue', 'philips-hue', NULL, NULL, '2025-11-23 14:44:43', '2025-11-23 14:44:43'),
(14, 'Sonoff', 'sonoff', NULL, NULL, '2025-11-23 14:44:43', '2025-11-23 14:44:43'),
(15, 'Fanco', 'fanco', NULL, NULL, '2025-11-23 14:44:43', '2025-11-23 14:44:43'),
(16, 'Luxaire', 'luxaire', NULL, NULL, '2025-11-23 14:44:43', '2025-11-23 14:44:43'),
(17, 'Aerotron', 'aerotron', NULL, NULL, '2025-11-23 14:44:43', '2025-11-23 14:44:43'),
(18, 'Kaze', 'kaze', NULL, NULL, '2025-11-23 14:44:43', '2025-11-23 14:44:43'),
(19, 'Aeratron', 'aeratron', NULL, NULL, '2025-11-23 14:44:43', '2025-11-23 14:44:43'),
(20, 'Elmark', 'elmark', NULL, NULL, '2025-11-23 14:44:43', '2025-11-23 14:44:43'),
(21, 'Amasco', 'amasco', NULL, NULL, '2025-11-23 14:44:43', '2025-11-23 14:44:43'),
(22, 'Fanimation', 'fanimation', NULL, NULL, '2025-11-23 14:44:43', '2025-11-23 14:44:43'),
(23, 'Mitsubishi', 'mitsubishi', NULL, NULL, '2025-11-23 14:44:43', '2025-11-23 14:44:43'),
(24, 'Sharp', 'sharp', NULL, NULL, '2025-11-23 14:44:43', '2025-11-23 14:44:43'),
(25, 'Toshiba', 'toshiba', NULL, NULL, '2025-11-23 14:44:43', '2025-11-23 14:44:43'),
(26, 'Tefal', 'tefal', NULL, NULL, '2025-11-23 14:44:43', '2025-11-23 14:44:43'),
(27, 'Midea', 'midea', NULL, NULL, '2025-11-23 14:44:43', '2025-11-23 14:44:43'),
(28, 'Electrolux', 'electrolux', NULL, NULL, '2025-11-23 14:44:43', '2025-11-23 14:44:43'),
(29, 'ZenAir', 'zenair', NULL, NULL, '2025-11-23 14:44:43', '2025-11-23 14:44:43'),
(30, 'Philips', 'philips', NULL, NULL, '2025-11-23 14:44:43', '2025-11-23 14:44:43'),
(31, 'Mistral', 'mistral', NULL, NULL, '2025-11-23 14:44:43', '2025-11-23 14:44:43'),
(32, 'Joven', 'joven', NULL, NULL, '2025-11-23 14:44:43', '2025-11-23 14:44:43'),
(33, 'Hatari', 'hatari', NULL, NULL, '2025-11-23 14:44:43', '2025-11-23 14:44:43'),
(34, 'VentPro', 'ventpro', NULL, NULL, '2025-11-23 14:44:43', '2025-11-23 14:44:43'),
(35, 'Fantech', 'fantech', NULL, NULL, '2025-11-23 14:44:43', '2025-11-23 14:44:43'),
(36, 'Hitachi', 'hitachi', NULL, NULL, '2025-11-23 14:44:43', '2025-11-23 14:44:43'),
(37, 'Song-Cho', 'song-cho', NULL, NULL, '2025-11-23 14:44:43', '2025-11-23 14:44:43'),
(38, 'Rinnai', 'rinnai', NULL, NULL, '2025-11-23 14:44:43', '2025-11-23 14:44:43'),
(39, 'Teka', 'teka', NULL, NULL, '2025-11-23 14:44:43', '2025-11-23 14:44:43'),
(40, 'Bosch', 'bosch', NULL, NULL, '2025-11-23 14:44:43', '2025-11-23 14:44:43'),
(41, 'Ariston', 'ariston', NULL, NULL, '2025-11-23 14:44:43', '2025-11-23 14:44:43'),
(42, 'LG', 'lg', NULL, NULL, '2025-11-23 14:44:43', '2025-11-23 14:44:43'),
(43, 'Yeelight', 'yeelight', NULL, NULL, '2025-11-23 14:44:43', '2025-11-23 14:44:43'),
(44, 'Aqara', 'aqara', NULL, NULL, '2025-11-23 14:44:43', '2025-11-23 14:44:43'),
(45, 'BroadLink', 'broadlink', NULL, NULL, '2025-11-23 14:44:43', '2025-11-23 14:44:43'),
(46, 'Tuya', 'tuya', NULL, NULL, '2025-11-23 14:44:43', '2025-11-23 14:44:43'),
(47, 'Nanoleaf', 'nanoleaf', NULL, NULL, '2025-11-23 14:44:43', '2025-11-23 14:44:43'),
(48, 'Govee', 'govee', NULL, NULL, '2025-11-23 14:44:43', '2025-11-23 14:44:43');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `slug` varchar(50) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `slug`, `name`) VALUES
(1, 'ceiling', 'Quạt trần'),
(2, 'pedestal', 'Quạt đứng'),
(3, 'wall', 'Quạt treo tường'),
(4, 'exhaust', 'Quạt hút'),
(5, 'accessories', 'Phụ kiện');

-- --------------------------------------------------------

--
-- Table structure for table `faqs`
--

CREATE TABLE `faqs` (
  `id` int(11) NOT NULL,
  `question` varchar(500) NOT NULL,
  `answer` text NOT NULL,
  `category` varchar(100) DEFAULT 'general',
  `display_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `faqs`
--

INSERT INTO `faqs` (`id`, `question`, `answer`, `category`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Tôi có thể điều khiển quạt Fanimation bằng điện thoại không?', 'Có. Ứng dụng Fanimation Home trên iOS và Android cho phép điều chỉnh tốc độ, hẹn giờ, chế độ gió và theo dõi điện năng.', 'product', 1, 1, '2025-11-24 15:25:18', '2025-11-24 15:25:18'),
(2, 'Chính sách bảo hành như thế nào?', 'Động cơ bảo hành 5 năm, linh kiện điện tử 2 năm. Có dịch vụ bảo trì tận nơi tại các thành phố lớn.', 'warranty', 2, 1, '2025-11-24 15:25:18', '2025-11-24 15:25:18'),
(3, 'Sản phẩm có được lắp đặt miễn phí không?', 'Có cho đơn hàng quạt trần từ 2 sản phẩm trở lên hoặc theo chương trình ưu đãi.', 'installation', 3, 1, '2025-11-24 15:25:18', '2025-11-24 15:25:18'),
(4, 'Tôi có thể xem sản phẩm trực tiếp ở đâu?', 'Fanimation có showroom tại Hà Nội, TP.HCM, Đà Nẵng. Có thể đặt lịch tư vấn trực tuyến.', 'showroom', 4, 1, '2025-11-24 15:25:18', '2025-11-24 15:25:18'),
(5, 'Ở tỉnh thành xa có hỗ trợ lắp đặt tại nhà không?', 'Có. Chúng tôi có đội kỹ thuật lưu động, miễn phí lắp đặt tại 35 tỉnh thành và hỗ trợ trực tuyến với bộ hướng dẫn chi tiết.', 'installation', 5, 1, '2025-11-24 15:25:18', '2025-11-24 15:25:18'),
(6, 'Thời gian giao hàng mất bao lâu?', 'Đơn nội thành được giao trong 24h, ngoại tỉnh từ 2-4 ngày làm việc. Bạn sẽ nhận email tracking sau khi xác nhận đơn hàng.', 'shipping', 6, 1, '2025-11-24 15:25:18', '2025-11-24 15:25:18'),
(7, 'Fanimation có chương trình bảo trì định kỳ không?', 'Có gói bảo trì trọn vòng đời: kiểm tra định kỳ 6 tháng/lần, vệ sinh miễn phí và cập nhật firmware cho các mẫu quạt thông minh.', 'warranty', 7, 1, '2025-11-24 15:25:18', '2025-11-24 15:25:18');

-- --------------------------------------------------------

--
-- Table structure for table `gallery_items`
--

CREATE TABLE `gallery_items` (
  `id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `image_url` varchar(300) NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `gallery_items`
--

INSERT INTO `gallery_items` (`id`, `title`, `image_url`, `description`) VALUES
(1, 'Showroom Fanimation Global', '/assets/images/gallery/showroom-fanimation-global/thumb.jpg', 'Không gian trưng bày tại New York.'),
(2, 'Góc trải nghiệm công nghệ', 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=1000&q=80', 'Khu vực demo điều khiển ứng dụng.'),
(3, 'Dây chuyền sản xuất chuẩn quốc tế', '/assets/images/gallery/day-chuyen-san-xuat-chuan-quoc-te/thumb.jpg', 'Nhà máy đạt chuẩn ISO 9001.'),
(4, 'Không gian nội thất EcoLiving', 'https://images.unsplash.com/photo-1505691938895-1758d7feb511?auto=format&fit=crop&w=1000&q=80', 'Thiết kế quạt trần hòa quyện nội thất gỗ.'),
(5, 'Studio BreezeLab', 'https://images.unsplash.com/photo-1523755231516-e43fd2e8dca5?auto=format&fit=crop&w=1000&q=80', 'Phòng thử nghiệm cảm biến gió và tiếng ồn.'),
(6, 'Không gian nghỉ dưỡng ZenAir', 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=1000&q=80', 'Villa nghỉ dưỡng trang bị quạt trần thông minh.'),
(7, 'Trạm bảo trì lưu động', 'https://images.unsplash.com/photo-1523419409543-0c1df022bdd1?auto=format&fit=crop&w=1000&q=80', 'Đội kỹ thuật Fanimation hỗ trợ bảo trì tại chỗ.'),
(8, 'Khu vực lắp đặt thương mại', 'https://images.unsplash.com/photo-1481277542470-605612bd2d61?auto=format&fit=crop&w=1000&q=80', 'Giải pháp thông gió cho không gian coworking.'),
(9, 'Triển lãm EcoAir', 'https://images.unsplash.com/photo-1501045661006-fcebe0257c3f?auto=format&fit=crop&w=1000&q=80', 'Gian hàng giới thiệu công nghệ tiết kiệm điện.'),
(10, 'Không gian sống Bắc Âu', 'https://images.unsplash.com/photo-1484154218962-a197022b5858?auto=format&fit=crop&w=1000&q=80', 'Thiết kế tối giản kết hợp quạt gỗ sồi.'),
(11, 'Trung tâm điều phối thông minh', 'https://images.unsplash.com/photo-1498079022511-d15614cb1c02?auto=format&fit=crop&w=1000&q=80', 'Theo dõi dữ liệu thiết bị theo thời gian thực.'),
(12, 'Quán cà phê Breeze Corner', 'https://images.unsplash.com/photo-1493663284031-b7e3aefcae8e?auto=format&fit=crop&w=1000&q=80', 'Ứng dụng quạt trần trong không gian F&B ngoài trời.'),
(13, 'Dự án resort biển AeroWave', 'https://images.unsplash.com/photo-1496417263034-38ec4f0b665a?auto=format&fit=crop&w=1000&q=80', 'Không gian ngoài trời dùng quạt chống ăn mòn.'),
(14, 'Không gian làm việc mở', 'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1000&q=80', 'Mô hình văn phòng xanh với quạt trần công nghiệp.'),
(15, 'Showroom vật liệu cao cấp', 'https://images.unsplash.com/photo-1505691723518-36a5ac3be353?auto=format&fit=crop&w=1000&q=80', 'Trưng bày phụ kiện chiếu sáng và quạt thiết kế.'),
(16, 'Phòng lab khí động học', 'https://images.unsplash.com/photo-1487014679447-9f8336841d58?auto=format&fit=crop&w=1000&q=80', 'Đo kiểm lưu lượng gió cho cánh quạt thế hệ mới.'),
(17, 'Khu vườn Breeze Patio', 'https://images.unsplash.com/photo-1505691938895-1758d7feb511?auto=format&fit=crop&w=1000&q=80&sat=15', 'Không gian ngoài trời với quạt chống tia UV.'),
(18, 'Trung tâm R&D AeroSense', 'https://images.unsplash.com/photo-1504384308090-c894fdcc538d?auto=format&fit=crop&w=1000&q=80', 'Phòng nghiên cứu cảm biến khí hậu trong nhà.'),
(19, 'Showroom Heritage Living', 'https://images.unsplash.com/photo-1493663284031-b7e3aefcae8e?auto=format&fit=crop&w=1000&q=80&sat=-15', 'Trưng bày quạt cổ điển phối hợp nội thất gỗ.'),
(20, 'Không gian căn hộ Urban Loft', 'https://images.unsplash.com/photo-1449247709967-d4461a6a6103?auto=format&fit=crop&w=1000&q=80', 'Demo quạt trần cánh gỗ trong loft hiện đại.'),
(21, 'Fanimation Pop-up Tokyo', 'https://images.unsplash.com/photo-1451471016731-e963a8588be8?auto=format&fit=crop&w=1000&q=80', 'Sự kiện ra mắt sản phẩm tại Shibuya.'),
(22, 'Xưởng CNC cánh quạt', 'https://images.unsplash.com/photo-1489515217757-5fd1be406fef?auto=format&fit=crop&w=1000&q=80', 'Quy trình gia công cánh quạt gỗ cao cấp.'),
(23, 'Không gian thiền BreezeYoga', 'https://images.unsplash.com/photo-1505692794400-0d53b2d1c4c7?auto=format&fit=crop&w=1000&q=80', 'Phòng yoga dùng quạt DC siêu êm.'),
(24, 'Phòng trẻ em Smart Kids', 'https://images.unsplash.com/photo-1505691723518-36a5ac3be353?auto=format&fit=crop&w=1000&q=80&sat=5', 'Thiết kế pastel với quạt mini an toàn.'),
(25, 'Căn hộ kính Panorama', 'https://images.unsplash.com/photo-1469474968028-56623f02e42e?auto=format&fit=crop&w=1000&q=80', 'Quạt trần thông minh đồng bộ rèm và đèn.'),
(26, 'Bảo tàng lịch sử Fanimation', 'https://images.unsplash.com/photo-1470246973918-29a93221c455?auto=format&fit=crop&w=1000&q=80', 'Khu trưng bày mô hình quạt qua các thập kỷ.'),
(27, 'Không gian coworking FlowHub', 'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1000&q=80', 'Ứng dụng quạt trần công nghiệp cho văn phòng mở.'),
(28, 'Khu resort TropicWave', 'https://images.unsplash.com/photo-1505691938895-1758d7feb511?auto=format&fit=crop&w=1000&q=80&h=800', 'Bungalow ven biển dùng quạt IP44.'),
(29, 'Nhà mẫu The Cloud', 'https://images.unsplash.com/photo-1484154218962-a197022b5858?auto=format&fit=crop&w=1000&q=80&sat=20', 'Phong cách Scandinavian với quạt cánh trắng.'),
(30, 'Học viện kỹ thuật Breeze Academy', 'https://images.unsplash.com/photo-1472289065668-ce650ac443d2?auto=format&fit=crop&w=1000&q=80', 'Đào tạo kỹ thuật viên lắp đặt và bảo trì.'),
(31, 'Không gian café sách Calm & Co.', 'https://images.unsplash.com/photo-1496417263034-38ec4f0b665a?auto=format&fit=crop&w=1000&q=80', 'Quạt treo tường tạo luồng gió êm trong quán sách.'),
(32, 'Sảnh khách sạn NeoBreeze', 'https://images.unsplash.com/photo-1469474968028-56623f02e42e?auto=format&fit=crop&w=1000&q=80&sat=8', 'Trang trí đèn và quạt trần hai tầng.'),
(33, 'Phòng họp Executive Air', 'https://images.unsplash.com/photo-1472220625704-91e1462799b2?auto=format&fit=crop&w=1000&q=80', 'Giải pháp thông gió yên tĩnh cho boardroom.'),
(34, 'Nhà mẫu EcoSmart Terrace', 'https://images.unsplash.com/photo-1501045661006-fcebe0257c3f?auto=format&fit=crop&w=1000&q=80&sat=12', 'Quạt thông minh liên kết hệ thống năng lượng mặt trời.'),
(35, 'Không gian triển lãm nghệ thuật AirFlow', 'https://images.unsplash.com/photo-1487014679447-9f8336841d58?auto=format&fit=crop&w=1000&q=80&sat=-10', 'Sử dụng quạt để kiểm soát độ ẩm cho tác phẩm.'),
(36, 'Garden Lounge by Fanimation', 'https://images.unsplash.com/photo-1498079022511-d15614cb1c02?auto=format&fit=crop&w=1000&q=80&sat=5', 'Kết hợp quạt trần với giếng trời và cây xanh.');

-- --------------------------------------------------------

--
-- Table structure for table `inventory_transactions`
--

CREATE TABLE `inventory_transactions` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `type` enum('import','export') NOT NULL,
  `quantity` int(11) NOT NULL,
  `unit_price` decimal(10,2) DEFAULT NULL,
  `note` text DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `inventory_transactions`
--

INSERT INTO `inventory_transactions` (`id`, `product_id`, `type`, `quantity`, `unit_price`, `note`, `created_by`, `created_at`) VALUES
(1, 10, 'export', 1, 2772000.00, 'Xuất kho tự động - Đơn hàng #3 giao thành công', NULL, '2025-11-24 14:24:01');

-- --------------------------------------------------------

--
-- Table structure for table `oauth_users`
--

CREATE TABLE `oauth_users` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `provider` varchar(50) NOT NULL,
  `provider_id` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `oauth_users`
--

INSERT INTO `oauth_users` (`id`, `user_id`, `provider`, `provider_id`, `created_at`) VALUES
(1, 5, 'google', '102755658401301704621', '2025-11-23 13:25:13'),
(2, 6, 'facebook', '32503697289275507', '2025-11-23 13:33:30'),
(3, 4, 'google', '102070162367984808048', '2025-11-24 13:36:38');

-- --------------------------------------------------------

--
-- Table structure for table `offers`
--

CREATE TABLE `offers` (
  `id` int(11) NOT NULL,
  `code` varchar(20) NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `tags` varchar(250) DEFAULT NULL,
  `valid_until` date NOT NULL,
  `conditions` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `offers`
--

INSERT INTO `offers` (`id`, `code`, `title`, `description`, `tags`, `valid_until`, `conditions`) VALUES
(1, 'OF001', 'Combo quạt trần + đèn LED', 'Giảm 20% khi mua quạt trần kèm bộ đèn.', 'Combo,Tiết kiệm', '2025-12-31', 'Áp dụng online & showroom'),
(2, 'OF002', 'Miễn phí lắp đặt', 'Miễn phí lắp đặt tại nhà cho đơn từ 2 quạt.', 'Dịch vụ,VIP', '2026-01-30', 'Áp dụng nội thành Hà Nội, TP.HCM, Đà Nẵng'),
(3, 'OF003', 'Thu cũ đổi mới', 'Thu hồi quạt cũ, giảm thêm 10% khi nâng cấp AeroBreeze.', 'Eco,Bền vững', '2025-12-31', 'Quạt cũ hoạt động bình thường');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `receiver_name` varchar(255) NOT NULL,
  `receiver_phone` varchar(20) NOT NULL,
  `shipping_address` text NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `guest_email` varchar(255) DEFAULT NULL,
  `status` varchar(50) DEFAULT 'pending',
  `payment_method` varchar(50) DEFAULT NULL,
  `payment_status` varchar(50) DEFAULT 'pending',
  `total_price` decimal(10,2) NOT NULL,
  `shipping_fee` decimal(10,2) DEFAULT 0.00,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `receiver_name`, `receiver_phone`, `shipping_address`, `user_id`, `guest_email`, `status`, `payment_method`, `payment_status`, `total_price`, `shipping_fee`, `created_at`, `updated_at`) VALUES
(1, 'Phan Son', '0559818162', 'Yên nghĩa, Hà Nội', NULL, 'son.pt.2336@aptechlearning.edu.vn', 'delivered', 'cod', 'paid', 3582000.00, 30000.00, '2025-11-23 13:06:21', '2025-11-23 14:25:33'),
(2, 'Phan Son', '0559818162', 'Yên Bình', 4, NULL, 'delivered', 'cod', 'paid', 2772000.00, 0.00, '2025-11-24 14:06:43', '2025-11-24 14:08:57'),
(3, 'Phan Son', '0559818162', 'Yên Bình', 4, NULL, 'delivered', 'cod', 'paid', 2772000.00, 0.00, '2025-11-24 14:23:02', '2025-11-24 14:24:05');

-- --------------------------------------------------------

--
-- Table structure for table `order_confirmations`
--

CREATE TABLE `order_confirmations` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `token` varchar(64) NOT NULL,
  `email` varchar(255) NOT NULL,
  `expires_at` datetime NOT NULL,
  `confirmed` tinyint(1) DEFAULT 0,
  `confirmed_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_confirmations`
--

INSERT INTO `order_confirmations` (`id`, `order_id`, `token`, `email`, `expires_at`, `confirmed`, `confirmed_at`, `created_at`) VALUES
(1, 1, '6dc9c05df90baaf74cd3d3d860cedeaef6d3a975a9aec8522cca3513817d46ea', 'son.pt.2336@aptechlearning.edu.vn', '2025-11-24 07:06:21', 0, NULL, '2025-11-23 13:06:21'),
(2, 2, 'b4820e483a292de00d651114c142a137f842e0b9a38ddff5fde83ac606ddd28f', 'son.pt.2336@aptechlearning.edu.vn', '2025-11-25 08:06:43', 0, NULL, '2025-11-24 14:06:43'),
(3, 3, '2ccd0692448229278449cd85751abe013dc75e656c79177dceb3ee1b87214c37', 'son.pt.2336@aptechlearning.edu.vn', '2025-11-25 08:23:02', 0, NULL, '2025-11-24 14:23:02');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `sale_price` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price`, `sale_price`) VALUES
(1, 1, 39, 1, 3552000.00, NULL),
(2, 2, 10, 1, 2772000.00, NULL),
(3, 3, 10, 1, 2772000.00, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `otp_verifications`
--

CREATE TABLE `otp_verifications` (
  `id` int(11) NOT NULL,
  `identifier` varchar(255) NOT NULL COMMENT 'Email hoặc số điện thoại',
  `type` varchar(20) NOT NULL COMMENT 'email hoặc sms',
  `otp` varchar(10) NOT NULL COMMENT 'OTP (6 chữ số, plain text)',
  `expires_at` datetime NOT NULL COMMENT 'Thời gian hết hạn',
  `used` tinyint(1) DEFAULT 0 COMMENT 'Đã sử dụng chưa',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `otp_verifications`
--

INSERT INTO `otp_verifications` (`id`, `identifier`, `type`, `otp`, `expires_at`, `used`, `created_at`) VALUES
(1, 'son.pt.2336@aptechlearning.edu.vn', 'email', '419561', '2025-11-23 03:45:47', 0, '2025-11-23 09:35:47'),
(4, 'son.pt.2336@aptechlearning.edu.vn', 'email', '416766', '2025-11-23 03:49:41', 0, '2025-11-23 09:39:41'),
(5, 'son.pt.2336@aptechlearning.edu.vn', 'email', '898201', '2025-11-23 03:51:30', 0, '2025-11-23 09:41:30'),
(6, 'son.pt.2336@aptechlearning.edu.vn', 'email', '912227', '2025-11-23 02:54:31', 0, '2025-11-23 09:44:31'),
(7, 'son.pt.2336@aptechlearning.edu.vn', 'email', '992215', '2025-11-23 10:00:58', 1, '2025-11-23 09:50:58');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `sku` varchar(50) NOT NULL,
  `name` varchar(150) NOT NULL,
  `category_id` int(11) NOT NULL,
  `brand_id` int(11) NOT NULL,
  `product_type` varchar(100) NOT NULL,
  `brand` varchar(100) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `sale_price` decimal(10,2) DEFAULT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `rating` decimal(3,1) NOT NULL DEFAULT 0.0,
  `description` text DEFAULT NULL,
  `features` text DEFAULT NULL,
  `colors` varchar(200) DEFAULT NULL,
  `images` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `sku`, `name`, `category_id`, `brand_id`, `product_type`, `brand`, `price`, `sale_price`, `stock`, `rating`, `description`, `features`, `colors`, `images`) VALUES
(1, 'CF-001', 'Dreo Pilot Max Smart Ceiling Fan', 1, 1, 'Smart', 'Dreo', 4799760.00, NULL, 100, 5.0, 'Về sản phẩm này\r\n\r\nSự mát mẻ theo đúng cách bạn muốn: Quạt trần dáng thấp kèm đèn này mang lại luồng gió mạnh mẽ 6040 CFM (trung bình 4231 CFM) với độ ồn dưới 45 dB. Bạn có thể chọn 6 tốc độ và 3 chế độ (Ngủ, Tự nhiên hoặc Tự động), hoặc tinh chỉnh thêm với 12 mức tốc độ qua ứng dụng. Mạnh mẽ, linh hoạt và tùy chỉnh theo đúng nhu cầu của bạn.\r\n\r\nTùy chỉnh ánh sáng trong tầm tay: Quạt trần màu đen này hỗ trợ 6 mức độ sáng và 5 nhiệt độ màu (2700–6500K). Ứng dụng DREO cho phép điều chỉnh tạo không gian ánh sáng hoàn hảo, với các chế độ đặt sẵn như Bình minh, Hoàng hôn, Đọc sách và Làm việc phù hợp với từng hoạt động trong ngày.\r\n\r\nVô hạn khả năng chiếu sáng RGB: Đắm chìm trong thế giới màu sắc với hệ thống đèn RGB thông minh. Dễ dàng chuyển đổi giữa các chế độ Ánh sáng liên tục, Nhịp thở và Vòng tròn thông qua ứng dụng. Tùy chỉnh ngôi nhà của bạn với vô số lựa chọn màu sắc để tạo nên bầu không khí độc đáo cho mọi khoảnh khắc.\r\n\r\nTính năng thông minh cho sự thoải mái tối ưu: Các chế độ cài sẵn và lập lịch trong ứng dụng Dreo giúp việc sử dụng quạt trần trở nên đơn giản. Chức năng ghi nhớ lưu lại thiết lập cuối cùng của bạn, cùng hẹn giờ đến 12 giờ tiện lợi. Điều khiển quạt và đèn qua Alexa. Đảo chiều gió dễ dàng bằng điều khiển từ xa hoặc ứng dụng. Hoàn hảo cho phòng khách, phòng giải trí và nhiều không gian khác.\r\n\r\nLắp đặt dễ dàng: Quạt trần kèm đèn này có hệ thống lắp đặt đơn giản “mỗi cánh – một ốc vít”. Chỉ cần gắn từng cánh, siết chặt ốc và chuyển sang cánh tiếp theo — không còn tình trạng lệch lỗ hay lắp đặt phức tạp, mang đến trải nghiệm nhẹ nhàng từ đầu đến cuối.\r\n\r\nĐộ bền và thẩm mỹ cao: Quạt trần sử dụng cánh ABS bền chắc, chống biến dạng và hư hỏng. Thiết kế hiện đại với tông màu tương phản mang đến vẻ tinh tế cho mọi không gian. Được chứng nhận ETL, FCC và DOE, sản phẩm đảm bảo chất lượng và an toàn.', 'Điều khiển qua app,Cảm biến nhiệt,Động cơ DC', 'Trắng,Đen bóng,Xám bạc', 'https://drive.google.com/open?id=1qYCpDRbwJhSHgevsAZqfkl_Tze2JMI9r&usp=drive_fs'),
(2, 'PF-001', 'Dyson Cool AM08 Pedestal Fan', 2, 2, 'Smart', 'Dyson', 3096000.00, NULL, 100, 4.5, 'Quạt đứng điều khiển từ xa với màn hình LED, 12 cấp tốc độ, hẹn giờ 24h.', 'Động cơ DC,Gió tự nhiên,Gió ngủ,Khóa trẻ em', 'Trắng,Xanh navy', 'https://images.unsplash.com/photo-1594068948989-14068403cd1a?auto=format&fit=crop&w=900&q=80'),
(3, 'WF-001', 'Panasonic F-409 Wall Fan', 3, 3, 'Standard', 'Panasonic', 1919760.00, NULL, 100, 0.0, 'Quạt treo tường siêu mỏng, điều chỉnh góc quay 180°.', 'Dây kéo tiện lợi,Motor đồng,Chế độ yên tĩnh', 'Trắng', 'https://images.unsplash.com/photo-1548907040-4baa42d10918?auto=format&fit=crop&w=900&q=80'),
(4, 'EF-001', 'Panasonic FV-24CDN1 Whisper Quiet', 4, 3, 'Bathroom', 'Panasonic', 1656000.00, NULL, 100, 5.0, 'Quạt hút âm trần chống ồn, van chắn gió ngược.', '50 CFM,Độ ồn 0.3 sone,Đèn LED tích hợp', 'Trắng mờ', 'https://images.unsplash.com/photo-1519710164239-da123dc03ef4?auto=format&fit=crop&w=900&q=80'),
(5, 'AC-001', 'Hunter SmartSense Remote Kit', 5, 4, 'Control', 'Hunter', 1188000.00, NULL, 100, 5.0, 'Bộ remote điều khiển thông minh tương thích các dòng quạt trần.', 'Cảm biến nhiệt độ,Hẹn giờ,Đồng bộ ứng dụng', 'Trắng,Đen', 'https://images.unsplash.com/photo-1511385348-a52b4a160dc2?auto=format&fit=crop&w=900&q=80'),
(6, 'CF-002', 'Hunter Symphony 54\" Ceiling Fan', 1, 4, 'Premium', 'Hunter', 5736000.00, NULL, 100, 0.0, 'Thiết kế 5 cánh composite chống ẩm, động cơ DC tiết kiệm điện, phù hợp biệt thự và homestay cao cấp.', 'Đèn LED viền,Điều khiển giọng nói,Chế độ đảo chiều', 'Trắng ngọc,Vàng champagne', 'https://images.unsplash.com/photo-1597006036071-8cf41d45da3b?auto=format&fit=crop&w=900&q=80'),
(7, 'CF-003', 'Panasonic F-60TDN Eco Motion', 1, 3, 'Compact', 'Panasonic', 3336000.00, NULL, 100, 5.0, 'Quạt trần gọn nhẹ 44 inch, phù hợp căn hộ chung cư và phòng trẻ em, kèm remote mini.', 'Tự cân bằng cánh,Đèn LED 3 chế độ,Hẹn giờ 8 tiếng', 'Xanh pastel,Trắng', 'https://images.unsplash.com/photo-1586201375761-83865001e31b?auto=format&fit=crop&w=900&q=80'),
(8, 'CF-004', 'Haiku L Series Low-Profile', 1, 5, 'Silent', 'Big Ass Fans', 4296000.00, NULL, 100, 0.0, 'Quạt trần 5 cánh gỗ phủ nano chống ẩm, tối ưu cho phòng ngủ master yên tĩnh.', 'Cảm biến chuyển động,Chế độ ngủ Deep Calm,Động cơ DC Inverter', 'Walnut,Trắng mờ', 'https://images.unsplash.com/photo-1481277542470-605612bd2d61?auto=format&fit=crop&w=900&q=80'),
(9, 'CF-005', 'Minka-Aire Light Wave LED', 1, 6, 'Premium', 'Minka-Aire', 6360000.00, NULL, 100, 0.0, 'Quạt trần tích hợp vòng đèn LED RGB, đồng bộ smart home và cảm biến chất lượng không khí.', 'Đo chất lượng không khí,Đèn LED RGB,Điều khiển giọng nói', 'Đen titan,Bạc satin', 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=900&q=80'),
(10, 'PF-002', 'Honeywell TurboForce Air Circulator', 2, 7, 'Standard', 'Honeywell', 2772000.00, NULL, 99, 5.0, 'Quạt đứng 16 inch, 4 tốc độ gió, thân nhôm anod chống gỉ, phù hợp văn phòng mở.', 'Motor đồng 100%,Độ ồn thấp 45dB,Chân vững chống rung', 'Đen nhám,Bạc ánh kim', 'https://images.unsplash.com/photo-1523419409543-0c1df022bdd1?auto=format&fit=crop&w=900&q=80'),
(11, 'PF-003', 'Vornado 7803 Whole Room Tower', 2, 8, 'Tower', 'Vornado', 3576000.00, NULL, 100, 0.0, 'Quạt đứng dạng tháp với ion âm lọc bụi, màn hình cảm ứng và chế độ gió tuần hoàn phòng.', 'Ion âm lọc bụi,Màn hình cảm ứng,Wi-Fi + ứng dụng', 'Trắng ngọc trai,Đen nhám', 'https://images.unsplash.com/photo-1520880867055-1e30d1cb001c?auto=format&fit=crop&w=900&q=80'),
(12, 'PF-004', 'Xiaomi Smart Standing Fan 2 Pro', 2, 9, 'Hybrid', 'Xiaomi', 4056000.00, NULL, 100, 0.0, 'Quạt đứng có thể thu gọn còn 60cm, pin dự phòng 10.000mAh dùng được 6 giờ khi mất điện.', 'Pin rời 10.000mAh,Cột thu gọn 4 nấc,Cổng sạc USB-C', 'Bạc xám,Đen khói', 'https://images.unsplash.com/photo-1481277542470-605612bd2d61?auto=format&fit=crop&w=900&q=80'),
(13, 'WF-002', 'Xiaomi Mi Smart Wall Fan', 3, 9, 'Smart', 'Xiaomi', 3216000.00, NULL, 100, 0.0, 'Quạt treo tường điều khiển Wi-Fi, tích hợp cảm biến nhiệt độ giúp tự điều chỉnh tốc độ phù hợp.', 'Điều chỉnh bằng app,Chế độ ngủ yên tĩnh,Tự động xoay 120°', 'Trắng,Xám khói', 'https://images.unsplash.com/photo-1639048362380-196d06cf0f52?auto=format&fit=crop&w=900&q=80'),
(14, 'WF-003', 'KDK M40MS Outdoor Wall Fan', 3, 10, 'Outdoor', 'KDK', 3576000.00, NULL, 100, 0.0, 'Quạt treo tường chuẩn IP44 cho ban công và quán cà phê sân vườn, lưới chắn côn trùng tháo nhanh.', 'Chuẩn IP44 chống nước,Lưới chắn côn trùng,Góc xoay 150°', 'Đen chống gỉ,Trắng xám', 'https://images.unsplash.com/photo-1523413651479-597eb2da0ad6?auto=format&fit=crop&w=900&q=80'),
(15, 'WF-004', 'Sona Commercial Wall Fan', 3, 11, 'Commercial', 'Sona', 4128000.00, NULL, 100, 0.0, 'Quạt treo tường công nghiệp dành cho nhà hàng, có cảm biến rung giúp tự cân bằng tốc độ cao.', 'Cảm biến rung tự cân bằng,Motor đồng 140W,Lưu lượng gió 72m³/phút', 'Đen công nghiệp', 'https://images.unsplash.com/photo-1493663284031-b7e3aefcae8e?auto=format&fit=crop&w=900&q=80'),
(16, 'EF-002', 'Panasonic FV-25AUT Exhaust Fan', 4, 3, 'Kitchen', 'Panasonic', 2448000.00, NULL, 100, 0.0, 'Quạt hút âm trần 10 inch, motor bạc đạn êm, phù hợp phòng tắm và bếp nhỏ.', 'Motor bạc đạn,Ống nối 150mm,Van chắn gió ngược,Độ ồn 0.8 sone', 'Trắng mờ', 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=900&q=80'),
(17, 'EF-003', 'Panasonic FV-20AUM8 Inline Exhaust Fan', 4, 3, 'Inline', 'Panasonic', 3336000.00, NULL, 100, 0.0, 'Quạt hút nối ống với lưới lọc than kép, phù hợp phòng xông hơi mini và tủ quần áo thông minh.', 'Lọc than kép,Ống nối 150mm,Độ ồn 0.5 sone', 'Trắng lạnh', 'https://images.unsplash.com/photo-1505691938895-1758d7feb511?auto=format&fit=crop&w=900&q=80'),
(18, 'EF-004', 'Mitsubishi Electric V-18Z4T Duct Fan', 4, 12, 'Laundry', 'Mitsubishi Electric', 3576000.00, NULL, 100, 0.0, 'Quạt hút chuyên cho phòng giặt, tự bật khi cảm biến độ ẩm vượt 70% giúp chống mốc.', 'Cảm biến độ ẩm 70%,Đèn báo trạng thái,Timer 5-30 phút', 'Trắng sáng', 'https://images.unsplash.com/photo-1523419409543-0c1df022bdd1?auto=format&fit=crop&w=900&q=80'),
(19, 'AC-002', 'Hunter Downrod Balance Kit', 5, 4, 'Mounting', 'Hunter', 768000.00, NULL, 100, 0.0, 'Bộ phụ kiện treo quạt trần linh hoạt, cho phép điều chỉnh độ dài và cân bằng tự động.', 'Ống treo 3 mức,Phụ kiện chống rung,Tương thích 90% model', 'Thép mạ kẽm,Đen', 'https://images.unsplash.com/photo-1616628182501-9c03c64c17c5?auto=format&fit=crop&w=900&q=80'),
(20, 'AC-003', 'Philips Hue Lightstrip Plus 2m Kit', 5, 13, 'Lighting', 'Philips Hue', 2040000.00, NULL, 100, 5.0, 'Bộ đèn LED vòng 24W gắn nhanh cho quạt trần, tùy chỉnh nhiệt độ màu và đồng bộ ứng dụng.', 'LED 24W 3 nhiệt độ,Dimmer mượt,Kết nối app', 'Trắng,Vàng champagne', 'https://images.unsplash.com/photo-1505691938895-1758d7feb511?auto=format&fit=crop&w=900&q=80'),
(21, 'AC-004', 'Sonoff SNZB-02 Zigbee Temp & Humidity Sensor', 5, 14, 'Sensor', 'Sonoff', 1392000.00, NULL, 100, 0.0, 'Bộ cảm biến nhiệt/ẩm và ánh sáng giúp quạt tự điều chỉnh gió, tương thích Zigbee.', 'Zigbee 3.0,Cảm biến nhiệt/ẩm,Pin 18 tháng', 'Trắng mờ', 'https://images.unsplash.com/photo-1524758631624-e2822e304c36?auto=format&fit=crop&w=900&q=80'),
(22, 'CF-006', 'KDK U48FP DC Inverter Fan', 1, 10, 'Slim', 'KDK', 3720000.00, NULL, 100, 0.0, 'Thiết kế siêu mỏng 40 inch phù hợp căn hộ hiện đại, tiết kiệm điện nhờ động cơ DC.', 'DC Inverter,Đèn LED 18W,Điều khiển từ xa', 'Trắng,Xám bạc', 'https://images.unsplash.com/photo-1616628182501-9c03c64c17c5?auto=format&fit=crop&w=900&q=80'),
(23, 'CF-007', 'Fanco B Star 5 Blade Fan', 1, 15, 'Standard', 'Fanco', 4032000.00, NULL, 100, 0.0, 'Quạt trần 5 cánh ABS khí động học, độ ồn thấp, phù hợp phòng khách rộng.', 'Cánh ABS nhẹ,Động cơ DC,6 cấp độ gió', 'Nâu gỗ,Trắng', 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=900&q=80'),
(24, 'CF-008', 'Luxaire Crystal Luxe Chandelier Fan', 1, 16, 'Luxury', 'Luxaire', 7152000.00, NULL, 100, 0.0, 'Quạt trần cao cấp tích hợp đèn pha lê sang trọng, phù hợp biệt thự và sảnh lớn.', 'Đèn pha lê LED,Động cơ DC,Điều khiển giọng nói', 'Vàng champagne,Bạc sáng', 'https://images.unsplash.com/photo-1586201375761-83865001e31b?auto=format&fit=crop&w=900&q=80'),
(25, 'CF-009', 'Aeratron AE3+ Silent Ceiling Fan', 1, 17, 'Silent', 'Aerotron', 4200000.00, NULL, 100, 0.0, 'Tối ưu cho phòng ngủ, độ ồn thấp chỉ 32dB, chế độ ngủ êm dịu.', 'Động cơ siêu êm,Chế độ ngủ,3 màu đèn LED', 'Trắng ngọc,Nâu gỗ nhạt', 'https://images.unsplash.com/photo-1481277542470-605612bd2d61?auto=format&fit=crop&w=900&q=80'),
(26, 'CF-010', 'Haiku L Series Smart Ceiling Fan', 1, 5, 'Smart', 'Big Ass Fans', 5040000.00, NULL, 100, 0.0, 'Quạt trần thông minh hỗ trợ Google Home và Alexa, điều chỉnh tốc độ bằng giọng nói.', 'Wi-Fi,Điều khiển app,Đảo chiều mùa đông', 'Trắng mờ,Đen titan', 'https://images.unsplash.com/photo-1505691938895-1758d7feb511?auto=format&fit=crop&w=900&q=80'),
(27, 'CF-011', 'Hunter Symphony 54\" Wi-Fi Fan', 1, 4, 'Eco', 'Hunter', 3648000.00, NULL, 100, 5.0, 'Thiết kế khí động học giúp tối ưu luồng gió, tiết kiệm 60% điện năng.', 'Tiết kiệm điện,Động cơ DC,6 tốc độ', 'Trắng,Xám khói', 'https://images.unsplash.com/photo-1523413651479-597eb2da0ad6?auto=format&fit=crop&w=900&q=80'),
(28, 'CF-012', 'Kaze KZ-360 Wood Blade Fan', 1, 18, 'Wood', 'Kaze', 4512000.00, NULL, 100, 0.0, 'Thiết kế cánh gỗ tự nhiên phủ UV chống ẩm mốc, phong cách nội thất Scandinavian.', 'Cánh gỗ tự nhiên,Đèn LED 24W,Động cơ DC', 'Walnut,Maple', 'https://images.unsplash.com/photo-1524758631624-e2822e304c36?auto=format&fit=crop&w=900&q=80'),
(29, 'CF-013', 'Aeratron AE3+ Silent DC Fan', 1, 19, 'Energy', 'Aeratron', 4776000.00, NULL, 100, 0.0, 'Quạt trần tiết kiệm điện tiêu chuẩn EnergyStar, cánh cong mềm mượt.', 'EnergyStar,Điều khiển từ xa,6 cấp gió', 'Trắng,Xám bạc', 'https://images.unsplash.com/photo-1597006036071-8cf41d45da3b?auto=format&fit=crop&w=900&q=80'),
(30, 'CF-014', 'KDK M60SG Flush Mount Fan', 1, 10, 'Low-Profile', 'KDK', 3840000.00, NULL, 100, 5.0, 'Quạt trần lắp sát trần thích hợp nhà trần thấp dưới 2.5m.', 'Thiết kế sát trần,Độ ồn thấp,Đèn LED 20W', 'Trắng mờ,Nâu gỗ', 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=900&q=80'),
(31, 'CF-015', 'Elmark Vento V8 Ceiling Fan', 1, 20, 'Standard', 'Elmark', 4080000.00, NULL, 100, 0.0, 'Luồng gió mạnh 6 tốc độ, cân bằng cánh tự động, thích hợp phòng khách lớn.', '6 tốc độ,Đảo chiều,Đèn LED 3 chế độ', 'Đen titan,Trắng', 'https://images.unsplash.com/photo-1520880867055-1e30d1cb001c?auto=format&fit=crop&w=900&q=80'),
(32, 'CF-016', 'Amasco Wale Series Mist Fan', 1, 21, 'Hybrid', 'Amasco', 5520000.00, NULL, 100, 0.0, 'Quạt trần kết hợp phun sương nhẹ tạo độ ẩm, phù hợp nhà hàng – cafe sân vườn.', 'Phun sương,Chống nước IPX4,Động cơ đồng', 'Đen,Xám', 'https://images.unsplash.com/photo-1493663284031-b7e3aefcae8e?auto=format&fit=crop&w=900&q=80'),
(33, 'CF-019', 'HaloGlow RGB LED Fan', 1, 22, 'Smart', 'Fanimation', 6120000.00, NULL, 100, 4.7, 'Quạt trần trang bị đèn RGB đồng bộ app, phù hợp phòng gaming và studio.', 'LED RGB,Wi-Fi,Điều khiển giọng nói', 'Đen titan,Trắng bạc', 'https://images.unsplash.com/photo-1639048362380-196d06cf0f52?auto=format&fit=crop&w=900&q=80'),
(34, 'PF-005', 'Panasonic F-409LB Pedestal Fan', 2, 3, 'Pedestal', 'Panasonic', 4557600.00, NULL, 100, 0.0, 'Dòng máy hút mùi dạng đứng công suất lớn, phù hợp bếp gia đình và nhà hàng nhỏ.', 'Công suất cao,Inox chống bám dấu tay,Điều khiển cảm ứng', 'Inox,Đen', 'https://source.unsplash.com/featured/?kitchen-vent-hood'),
(35, 'PF-006', 'Mitsubishi LV16-RT Stand Fan', 2, 23, 'Pedestal', 'Mitsubishi', 3828000.00, NULL, 100, 0.0, 'Thiết kế đứng tinh tế, bộ lọc nhiều lớp giúp giữ dầu mỡ hiệu quả.', 'Bộ lọc nhôm 5 lớp,Đèn LED,Tiết kiệm điện', 'Đen,Xám', 'https://source.unsplash.com/featured/?range-hood'),
(36, 'PF-007', 'Dyson AM07 Tower Fan', 2, 2, 'Pedestal', 'Dyson', 5088000.00, NULL, 100, 0.0, 'Thân inox 304 cao cấp chống ăn mòn, vận hành êm ái.', 'Inox 304,Động cơ êm,3 tốc độ', 'Inox', 'https://source.unsplash.com/featured/?stainless-hood'),
(37, 'PF-008', 'Honeywell HS-1655 Turbo Fan', 2, 7, 'Pedestal', 'Honeywell', 4206000.00, NULL, 100, 0.0, 'Kiểu dáng tháp đứng sang trọng, điều khiển cảm ứng nhanh nhạy.', 'Điều khiển cảm ứng,Đèn LED trắng,Thiết kế tháp', 'Đen,Bạc', 'https://source.unsplash.com/featured/?ventilation-hood'),
(38, 'PF-009', 'Xiaomi Smart Standing Fan 2 Pro', 2, 9, 'Pedestal', 'Xiaomi', 4776000.00, NULL, 100, 0.0, 'Khử mùi mạnh, lí tưởng cho căn hộ và nhà phố.', 'Khử mùi than hoạt tính,Motor đôi,3 tốc độ', 'Trắng,Inox', 'https://source.unsplash.com/featured/?kitchen-appliance'),
(39, 'PF-010', 'Sharp PJ-SL163M Slim Stand Fan', 2, 24, 'Pedestal', 'Sharp', 3552000.00, NULL, 100, 0.0, 'Tiết kiệm điện năng, độ ồn thấp, thân thiện gia đình.', 'Độ ồn thấp,Động cơ tiết kiệm điện,2 chế độ hút', 'Đen,Trắng', 'https://source.unsplash.com/featured/?kitchen-hood'),
(40, 'PF-011', 'Toshiba F-LSD10 Adjustable Fan', 2, 25, 'Pedestal', 'Toshiba', 5421600.00, NULL, 100, 0.0, 'Mặt kính cường lực bo cong, đèn LED chiếu sáng mạnh.', 'Kính cường lực,Đèn LED,Motor mạnh', 'Đen,Inox', 'https://source.unsplash.com/featured/?glass-hood'),
(41, 'PF-012', 'Tefal Turbo Silence Extreme+', 2, 26, 'Pedestal', 'Tefal', 3426000.00, NULL, 100, 0.0, 'Motor đôi hỗ trợ hút nhanh, phù hợp bếp nhỏ.', 'Motor đôi,3 mức gió,Đèn LED', 'Inox,Đen', 'https://source.unsplash.com/featured/?vent-hood'),
(42, 'PF-013', 'Midea VFS30R16J Remote Fan', 2, 27, 'Pedestal', 'Midea', 5726400.00, NULL, 100, 0.0, 'Công nghệ tự làm sạch nhiệt phân, độ bền cao.', 'Tự làm sạch,Thép phủ nano,Đèn LED', 'Xám đậm,Đen', 'https://source.unsplash.com/featured/?modern-kitchen-hood'),
(43, 'PF-014', 'Electrolux EFS5167 Pedestal Fan', 2, 28, 'Pedestal', 'Electrolux', 4041600.00, NULL, 100, 0.0, 'Công nghệ giảm ồn và chế độ hẹn giờ tự động.', 'Giảm ồn,Hẹn giờ,3 tốc độ', 'Trắng,Đen', 'https://source.unsplash.com/featured/?hood-system'),
(44, 'PDS-011', 'Zenith Pedestal AirMax', 2, 29, 'Pedestal', 'ZenAir', 5275200.00, NULL, 100, 4.8, 'Lực hút mạnh, màn hình LCD hiển thị chế độ hoạt động.', 'LCD hiển thị,Motor mạnh,5 chế độ hút', 'Inox,Đen', 'https://source.unsplash.com/featured/?airvent'),
(45, 'PF-015', 'Philips Ultimate Comfort Fan', 2, 30, 'Pedestal', 'Philips', 4927200.00, NULL, 100, 0.0, 'Thép phủ nano, độ bền cao, bộ lọc dễ tháo rửa.', 'Thép phủ nano,Bộ lọc tháo rửa,Đèn LED', 'Inox,Xám', 'https://source.unsplash.com/featured/?industrial-hood'),
(46, 'WF-005', 'Mistral AeroSmart WiFi Wall Fan', 3, 31, 'Smart', 'Mistral', 3240000.00, NULL, 100, 5.0, 'Quạt treo tường thông minh, điều khiển Wi-Fi, có hẹn giờ và cảm biến nhiệt.', 'Wi-Fi,Điều khiển từ xa,Hẹn giờ', 'Trắng,Đen', 'https://images.unsplash.com/photo-1616628182501-9c03c64c17c5?auto=format&fit=crop&w=900&q=80'),
(47, 'WF-006', 'Joven BreezeMax Outdoor Fan', 3, 32, 'Outdoor', 'Joven', 3600000.00, NULL, 100, 0.0, 'Quạt treo tường chuẩn IP44, lưới chắn côn trùng, góc xoay 140° cho ban công và sân vườn.', 'Chuẩn IP44,Chống côn trùng,Xoay 140°', 'Trắng,Xám', 'https://images.unsplash.com/photo-1586201375761-83865001e31b?auto=format&fit=crop&w=900&q=80'),
(48, 'WF-007', 'Vornado PulseAir Industrial Fan', 3, 8, 'Commercial', 'Vornado', 4200000.00, NULL, 100, 0.0, 'Quạt treo tường công nghiệp cho nhà hàng, có cảm biến rung tự cân bằng tốc độ cao.', 'Cảm biến rung,Motor đồng 140W,Lưu lượng gió 70m³/phút', 'Đen', 'https://images.unsplash.com/photo-1523419409543-0c1df022bdd1?auto=format&fit=crop&w=900&q=80'),
(49, 'WF-008', 'Hatari HT-W18M1 Wall Fan', 3, 33, 'Smart', 'Hatari', 3480000.00, NULL, 100, 0.0, 'Điều khiển bằng app, cảm biến nhiệt tự điều chỉnh tốc độ, thích hợp phòng khách.', 'Cảm biến nhiệt,Điều khiển app,Hẹn giờ', 'Trắng ngọc,Đen nhám', 'https://images.unsplash.com/photo-1639048362380-196d06cf0f52?auto=format&fit=crop&w=900&q=80'),
(50, 'WF-009', 'Mitsubishi W16-GX Remote Wall Fan', 3, 23, 'Commercial', 'Mitsubishi', 4320000.00, NULL, 100, 0.0, 'Quạt treo tường mạnh mẽ cho xưởng, kho, nhà hàng lớn, motor đồng 150W.', 'Motor đồng 150W,Chống rung,Ống thoát gió 150mm', 'Đen công nghiệp', 'https://images.unsplash.com/photo-1493663284031-b7e3aefcae8e?auto=format&fit=crop&w=900&q=80'),
(51, 'WF-010', 'Panasonic F-409MB Wall Fan', 3, 3, 'Tower', 'Panasonic', 3648000.00, NULL, 100, 0.0, 'Quạt treo tường dạng tháp với ion âm lọc bụi và màn hình cảm ứng tiện lợi.', 'Ion âm,Chế độ tuần hoàn phòng,Màn hình cảm ứng', 'Trắng,Đen', 'https://images.unsplash.com/photo-1520880867055-1e30d1cb001c?auto=format&fit=crop&w=900&q=80'),
(52, 'WF-011', 'KDK M40C Wall Fan', 3, 10, 'Standard', 'KDK', 3360000.00, NULL, 100, 0.0, 'Quạt treo tường nhỏ gọn 16 inch, 4 tốc độ gió, thân nhôm anod chống gỉ.', '4 tốc độ,Động cơ đồng,Chân vững chống rung', 'Bạc,Đen', 'https://images.unsplash.com/photo-1523413651479-597eb2da0ad6?auto=format&fit=crop&w=900&q=80'),
(53, 'WF-012', 'Sharp PJ-W40R Slim Wall Fan', 3, 24, 'Silent', 'Sharp', 3840000.00, NULL, 100, 0.0, 'Phòng ngủ yên tĩnh, động cơ DC Inverter, 3 cấp độ gió nhẹ nhàng.', 'Động cơ DC,Chế độ ngủ Deep Calm,Cảm biến chuyển động', 'Trắng,Walnut', 'https://images.unsplash.com/photo-1481277542470-605612bd2d61?auto=format&fit=crop&w=900&q=80'),
(54, 'WF-013', 'Midea FW40-7AR Wall Fan', 3, 27, 'Premium', 'Midea', 4080000.00, NULL, 100, 0.0, 'Quạt treo tường tích hợp cảm biến chất lượng không khí và đèn LED RGB.', 'Cảm biến chất lượng không khí,Đèn LED RGB,Điều khiển giọng nói', 'Bạc satin,Đen titan', 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=900&q=80'),
(55, 'WF-014', 'Toshiba F-WSA10 Remote Wall Fan', 3, 25, 'Outdoor', 'Toshiba', 3720000.00, NULL, 100, 0.0, 'Chuẩn IP44, lưới chắn côn trùng tháo nhanh, góc xoay 150°.', 'IP44,Chống côn trùng,Góc xoay 150°', 'Trắng,Đen', 'https://images.unsplash.com/photo-1505691938895-1758d7feb511?auto=format&fit=crop&w=900&q=80'),
(56, 'WF-238', 'PulseJet Wall Pro', 3, 34, 'Commercial', 'VentPro', 4320000.00, NULL, 100, 4.6, 'Quạt treo tường công nghiệp cho xưởng hoặc kho, motor đồng 150W, độ bền cao.', 'Motor đồng 150W,Chống rung,Công suất mạnh', 'Đen công nghiệp', 'https://images.unsplash.com/photo-1523419409543-0c1df022bdd1?auto=format&fit=crop&w=900&q=80'),
(57, 'EF-005', 'KDK 15CQT Bathroom Ventilation Fan', 4, 10, 'Bathroom', 'KDK', 2592000.00, NULL, 100, 0.0, 'Quạt hút âm trần chống nước IPX4, tự động bật khi độ ẩm tăng cao.', 'IPX4,Độ ồn thấp,Auto on/off', 'Trắng', 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=900&q=80'),
(58, 'EF-006', 'Fantech FR 110 Inline Centrifugal Fan', 4, 35, 'Inline', 'Fantech', 3408000.00, NULL, 100, 0.0, 'Quạt hút nối ống với bộ lọc than kép, phù hợp phòng xông hơi và tủ quần áo.', 'Ống nối 150mm,Lọc than kép,Độ ồn 0.5 sone', 'Trắng lạnh', 'https://images.unsplash.com/photo-1505691938895-1758d7feb511?auto=format&fit=crop&w=900&q=80'),
(59, 'EF-007', 'Hitachi V-20EZ Exhaust Fan', 4, 36, 'Laundry', 'Hitachi', 3720000.00, NULL, 100, 0.0, 'Quạt hút chuyên dụng phòng giặt, tự bật khi độ ẩm vượt 70% chống mốc.', 'Cảm biến ẩm 70%,Timer 5-30 phút,Đèn báo', 'Trắng sáng', 'https://images.unsplash.com/photo-1523419409543-0c1df022bdd1?auto=format&fit=crop&w=900&q=80'),
(60, 'EF-008', 'Song-Cho SC DF-150 Duct Fan', 4, 37, 'Inline', 'Song-Cho', 3312000.00, NULL, 100, 0.0, 'Quạt hút nối ống với động cơ DC giảm ồn, tiết kiệm điện năng.', 'Động cơ DC,Tiết kiệm điện,Độ ồn thấp', 'Trắng', 'https://images.unsplash.com/photo-1616628182501-9c03c64c17c5?auto=format&fit=crop&w=900&q=80'),
(61, 'EF-009', 'Rinnai RH-90D Kitchen Exhaust', 4, 38, 'Kitchen', 'Rinnai', 3480000.00, NULL, 100, 0.0, 'Quạt hút nhà bếp công suất lớn, chống mỡ, vận hành êm ái.', 'Lọc dầu mỡ,Motor mạnh,Đèn LED', 'Trắng', 'https://images.unsplash.com/photo-1520880867055-1e30d1cb001c?auto=format&fit=crop&w=900&q=80'),
(62, 'EF-010', 'Electrolux EAF-150 Ventilation Fan', 4, 28, 'Laundry', 'Electrolux', 3600000.00, NULL, 100, 0.0, 'Quạt hút phòng giặt giảm ồn, cảm biến độ ẩm tự bật, tiết kiệm điện năng.', 'Độ ồn thấp,Sensor ẩm 70%,Timer', 'Trắng sáng', 'https://images.unsplash.com/photo-1639048362380-196d06cf0f52?auto=format&fit=crop&w=900&q=80'),
(63, 'EF-011', 'Panasonic FV-25GS3 Inline Max', 4, 3, 'Inline', 'Panasonic', 3840000.00, NULL, 100, 0.0, 'Quạt nối ống cao cấp, motor DC, phù hợp phòng xông hơi và phòng tắm VIP.', 'Motor DC,Ống nối 150mm,Bộ lọc than hoạt tính', 'Trắng', 'https://images.unsplash.com/photo-1523413651479-597eb2da0ad6?auto=format&fit=crop&w=900&q=80'),
(64, 'EF-012', 'Teka VTC Duct Kitchen Fan', 4, 39, 'Kitchen', 'Teka', 3552000.00, NULL, 100, 0.0, 'Quạt hút nhà bếp mini tiết kiệm điện, độ ồn thấp, dễ vệ sinh.', 'Tiết kiệm điện,Độ ồn thấp,Dễ vệ sinh', 'Trắng', 'https://images.unsplash.com/photo-1481277542470-605612bd2d61?auto=format&fit=crop&w=900&q=80'),
(65, 'EF-013', 'Bosch DHI-65 Inline Ventilation Fan', 4, 40, 'Inline', 'Bosch', 3960000.00, NULL, 100, 0.0, 'Quạt nối ống hiệu suất cao, chống rung, phù hợp nhà hàng và spa.', 'Motor mạnh,Chống rung,Ống nối 150mm', 'Trắng bạc', 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=900&q=80'),
(66, 'EF-014', 'Ariston AFS10 Bathroom Vent', 4, 41, 'Bathroom', 'Ariston', 2880000.00, NULL, 100, 0.0, 'Quạt hút âm trần cho phòng tắm, IPX4, motor DC tiết kiệm điện.', 'IPX4,Động cơ DC,Tự động bật', 'Trắng', 'https://images.unsplash.com/photo-1616628182501-9c03c64c17c5?auto=format&fit=crop&w=900&q=80'),
(67, 'EF-015', 'LG Whisen Ventilation Fan', 4, 42, 'Laundry', 'LG', 3720000.00, NULL, 100, 0.0, 'Phòng giặt giảm ồn, cảm biến ẩm tự bật, motor DC tiết kiệm năng lượng.', 'Động cơ DC,Sensor ẩm,Độ ồn thấp', 'Trắng sáng', 'https://images.unsplash.com/photo-1505691938895-1758d7feb511?auto=format&fit=crop&w=900&q=80'),
(68, 'EF-016', 'Philips AirFlux Inline Fan', 4, 30, 'Inline', 'Philips', 4080000.00, NULL, 100, 0.0, 'Motor DC, lọc than hoạt tính kép, ống nối 150mm, thích hợp spa và nhà hàng.', 'Motor DC,Ống nối 150mm,Lọc than kép', 'Trắng bạc', 'https://images.unsplash.com/photo-1523419409543-0c1df022bdd1?auto=format&fit=crop&w=900&q=80'),
(69, 'AC-005', 'Panasonic CZ-DRCN Extension Downrod', 5, 3, 'Mounting', 'Panasonic', 840000.00, NULL, 100, 0.0, 'Thanh treo quạt trần điều chỉnh linh hoạt, phù hợp nhiều model, dễ lắp đặt.', 'Điều chỉnh 3 mức,Chống rung,Tương thích đa dạng', 'Thép mạ kẽm,Đen', 'https://images.unsplash.com/photo-1616628182501-9c03c64c17c5?auto=format&fit=crop&w=900&q=80'),
(70, 'AC-006', 'Yeelight Smart LED Lightstrip Pro', 5, 43, 'Lighting', 'Yeelight', 2160000.00, NULL, 100, 0.0, 'Bộ đèn LED vòng 30W gắn nhanh, điều chỉnh ánh sáng và nhiệt độ màu.', 'LED 30W,Dimmer mượt,Điều chỉnh màu', 'Trắng,Vàng champagne', 'https://images.unsplash.com/photo-1505691938895-1758d7feb511?auto=format&fit=crop&w=900&q=80'),
(71, 'AC-007', 'Aqara Temperature & Humidity Sensor T1', 5, 44, 'Sensor', 'Aqara', 1488000.00, NULL, 100, 0.0, 'Cảm biến nhiệt/ẩm/ánh sáng cho quạt tự điều chỉnh, hỗ trợ Zigbee 3.0.', 'Zigbee 3.0,Cảm biến 3 chức năng,Pin 18 tháng', 'Trắng mờ', 'https://images.unsplash.com/photo-1524758631624-e2822e304c36?auto=format&fit=crop&w=900&q=80'),
(72, 'AC-008', 'Hunter Anti-Vibration Mounting Kit', 5, 4, 'Mounting', 'Hunter', 960000.00, NULL, 100, 0.0, 'Bộ phụ kiện chống rung, giảm tiếng ồn cho quạt trần và quạt treo tường.', 'Chống rung,Tăng ổn định,Độ bền cao', 'Đen,Trắng', 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=900&q=80'),
(73, 'AC-009', 'Yeelight Arwen LED Strip Kit', 5, 43, 'Lighting', 'Yeelight', 1800000.00, NULL, 100, 0.0, 'Bộ đèn LED dây 2m gắn quạt trần, đồng bộ app và chế độ dimmable.', 'LED 24W,Dimmer mượt,Điều khiển app', 'Trắng,Đỏ', 'https://images.unsplash.com/photo-1520880867055-1e30d1cb001c?auto=format&fit=crop&w=900&q=80'),
(74, 'AC-010', 'BroadLink RM4 mini Smart Remote', 5, 45, 'Controller', 'BroadLink', 1152000.00, NULL, 100, 0.0, 'Bộ điều khiển từ xa thông minh, hỗ trợ nhiều model quạt trần và quạt đứng.', 'Hẹn giờ,Điều khiển từ xa,Điều chỉnh 6 tốc độ', 'Trắng,Đen', 'https://images.unsplash.com/photo-1481277542470-605612bd2d61?auto=format&fit=crop&w=900&q=80'),
(75, 'AC-011', 'KDK Long Pipe Extension Kit', 5, 10, 'Mounting', 'KDK', 672000.00, NULL, 100, 5.0, 'Bộ spacer điều chỉnh khoảng cách quạt trần với trần nhà, dễ lắp đặt.', 'Điều chỉnh 3 mức,Chống rung,Tương thích đa dạng', 'Thép mạ kẽm,Trắng', 'https://images.unsplash.com/photo-1523413651479-597eb2da0ad6?auto=format&fit=crop&w=900&q=80'),
(76, 'AC-012', 'Philips Hue Play Gradient Lightstrip', 5, 13, 'Lighting', 'Philips Hue', 2112000.00, NULL, 100, 0.0, 'Đèn LED trang trí 24W, đổi màu RGB, gắn nhanh trên quạt trần.', 'RGB,Dimmer mượt,Kết nối app', 'Trắng,Đỏ,Đen', 'https://images.unsplash.com/photo-1616628182501-9c03c64c17c5?auto=format&fit=crop&w=900&q=80'),
(77, 'AC-013', 'Tuya Zigbee Temperature Sensor', 5, 46, 'Sensor', 'Tuya', 1320000.00, NULL, 100, 0.0, 'Cảm biến mini theo dõi nhiệt độ và độ ẩm cho quạt đứng, treo tường, tương thích Zigbee.', 'Zigbee 3.0,Cảm biến nhiệt/ẩm,Pin 12 tháng', 'Trắng', 'https://images.unsplash.com/photo-1524758631624-e2822e304c36?auto=format&fit=crop&w=900&q=80'),
(78, 'AC-014', 'Luxaire Universal Mounting Kit', 5, 16, 'Mounting', 'Luxaire', 912000.00, NULL, 100, 0.0, 'Tay treo quạt trần và quạt đứng, tăng độ ổn định, dễ lắp đặt, phù hợp nhiều model.', 'Chống rung,Điều chỉnh 3 mức,Tương thích đa dạng', 'Thép mạ kẽm,Đen', 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=900&q=80'),
(79, 'AC-015', 'Nanoleaf Lines 60° Starter Kit', 5, 47, 'Lighting', 'Nanoleaf', 1920000.00, NULL, 100, 0.0, 'Đèn LED vòng 18W gắn quạt trần nhỏ, điều chỉnh ánh sáng, đồng bộ app.', 'LED 18W,Dimmer mượt,Kết nối app', 'Trắng,Đỏ', 'https://images.unsplash.com/photo-1520880867055-1e30d1cb001c?auto=format&fit=crop&w=900&q=80'),
(80, 'AC-016', 'Govee H5179 Temp & Humidity Sensor', 5, 48, 'Sensor', 'Govee', 1200000.00, NULL, 100, 0.0, 'Cảm biến nhiệt/ẩm mini cho quạt treo tường và quạt đứng, hỗ trợ Zigbee.', 'Zigbee 3.0,Cảm biến nhiệt/ẩm,Pin 12 tháng', 'Trắng', 'https://images.unsplash.com/photo-1481277542470-605612bd2d61?auto=format&fit=crop&w=900&q=80');

-- --------------------------------------------------------

--
-- Table structure for table `product_images`
--

CREATE TABLE `product_images` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `image_url` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ratings`
--

CREATE TABLE `ratings` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `rating` decimal(3,1) NOT NULL DEFAULT 0.0 COMMENT 'Điểm đánh giá từ 0.0 đến 5.0',
  `comment` text DEFAULT NULL COMMENT 'Bình luận/đánh giá chi tiết',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `review`
--

CREATE TABLE `review` (
  `id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `order_item_id` int(11) DEFAULT NULL,
  `rating` int(11) NOT NULL,
  `comment` text NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `review`
--

INSERT INTO `review` (`id`, `product_id`, `user_id`, `order_item_id`, `rating`, `comment`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 10, 4, 3, 5, 'Sản phẩm tốt lắm', '2025-11-24 15:15:12', '2025-11-24 15:15:12', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `address` text DEFAULT NULL,
  `province_id` varchar(10) DEFAULT NULL,
  `province_name` varchar(255) DEFAULT NULL,
  `ward_id` varchar(10) DEFAULT NULL,
  `ward_name` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `role` varchar(50) DEFAULT 'customer',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `username`, `password`, `email`, `address`, `province_id`, `province_name`, `ward_id`, `ward_name`, `phone`, `role`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Admin', 'admin', '$2y$10$t.D.4CrL7MJIbjVfGKZ4EennFuAo.L7yutJjJkau2ydkxkgrPEARu', 'admin@fanimation.com', 'Số 1 Đại Cồ Việt', '01', 'Thành phố Hà Nội', '00070', 'Phường Hoàn Kiếm', '0901234567', 'admin', '2025-11-23 09:02:48', '2025-11-24 14:53:57', NULL),
(2, 'Trần Thị Khách Hàng', 'customer1', '$2y$10$t.D.4CrL7MJIbjVfGKZ4EennFuAo.L7yutJjJkau2ydkxkgrPEARu', 'customer1@example.com', '123 Phố Hàng Bông', '01', 'Thành phố Hà Nội', '00004', 'Phường Ba Đình', '0912345678', 'customer', '2025-11-23 09:02:48', '2025-11-23 09:02:48', NULL),
(3, 'Lê Văn Khách Hàng', 'customer2', '$2y$10$t.D.4CrL7MJIbjVfGKZ4EennFuAo.L7yutJjJkau2ydkxkgrPEARu', 'customer2@example.com', '456 Phố Lý Thường Kiệt', '01', 'Thành phố Hà Nội', '00256', 'Phường Hai Bà Trưng', '0923456789', 'customer', '2025-11-23 09:02:48', '2025-11-23 09:02:48', NULL),
(4, 'Phan Son', 'sonphan', '$2y$10$OwhYkSnTXUpd4gnNjWrVHO8F/Fn5YIZEhZPAHKzBDnJ.groddTS5m', 'son.pt.2336@aptechlearning.edu.vn', 'Yên Bình', '1', 'Thành phố Hà Nội', '9562', 'Phường Yên Nghĩa', '0559818162', 'customer', '2025-11-23 09:09:01', '2025-11-23 10:28:40', NULL),
(5, 'Triệu Sơn Phan', 'triệusơnphan_102755', '$2y$10$q10I1j/QLc6KVVB2JxCnquGCLEEbnV/05Ov9Oh2dNeL18/zUy0.yS', 'phantrieuson2@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, 'customer', '2025-11-23 12:23:14', '2025-11-23 12:23:14', NULL),
(6, 'Phan Nguyen', 'phannguyen_325036', '$2y$10$5v8bbkLEyesN9WhrUNXr/u18ncjbRSmQkwSRHW0e/M4Ca37mP8dAi', 'phannguyen_325036@oauth.local', NULL, NULL, NULL, NULL, NULL, NULL, 'customer', '2025-11-23 13:33:30', '2025-11-23 13:33:30', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `about_us`
--
ALTER TABLE `about_us`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `section_key` (`section_key`);

--
-- Indexes for table `analytics`
--
ALTER TABLE `analytics`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_cart_users` (`user_id`),
  ADD KEY `fk_cart_products` (`product_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `faqs`
--
ALTER TABLE `faqs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_category` (`category`),
  ADD KEY `idx_display_order` (`display_order`),
  ADD KEY `idx_is_active` (`is_active`);

--
-- Indexes for table `gallery_items`
--
ALTER TABLE `gallery_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `inventory_transactions`
--
ALTER TABLE `inventory_transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_product_id` (`product_id`),
  ADD KEY `idx_type` (`type`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Indexes for table `oauth_users`
--
ALTER TABLE `oauth_users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_provider` (`provider`,`provider_id`),
  ADD KEY `idx_user_id` (`user_id`);

--
-- Indexes for table `offers`
--
ALTER TABLE `offers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_orders_users` (`user_id`);

--
-- Indexes for table `order_confirmations`
--
ALTER TABLE `order_confirmations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_token` (`token`),
  ADD KEY `idx_order_id` (`order_id`),
  ADD KEY `idx_email` (`email`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_order_items_orders` (`order_id`),
  ADD KEY `fk_order_items_products` (`product_id`);

--
-- Indexes for table `otp_verifications`
--
ALTER TABLE `otp_verifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_identifier` (`identifier`),
  ADD KEY `idx_created_at` (`created_at`),
  ADD KEY `idx_otp` (`otp`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sku` (`sku`),
  ADD KEY `fk_products_categories` (`category_id`),
  ADD KEY `idx_brand_id` (`brand_id`);

--
-- Indexes for table `product_images`
--
ALTER TABLE `product_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_product_images_products` (`product_id`);

--
-- Indexes for table `ratings`
--
ALTER TABLE `ratings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_product_id` (`product_id`),
  ADD KEY `idx_rating` (`rating`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Indexes for table `review`
--
ALTER TABLE `review`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_review_product` (`product_id`),
  ADD KEY `idx_review_user` (`user_id`),
  ADD KEY `idx_review_order_item` (`order_item_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `about_us`
--
ALTER TABLE `about_us`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `brands`
--
ALTER TABLE `brands`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=64;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `faqs`
--
ALTER TABLE `faqs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `gallery_items`
--
ALTER TABLE `gallery_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `inventory_transactions`
--
ALTER TABLE `inventory_transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `oauth_users`
--
ALTER TABLE `oauth_users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `offers`
--
ALTER TABLE `offers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `order_confirmations`
--
ALTER TABLE `order_confirmations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `otp_verifications`
--
ALTER TABLE `otp_verifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=81;

--
-- AUTO_INCREMENT for table `product_images`
--
ALTER TABLE `product_images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ratings`
--
ALTER TABLE `ratings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `review`
--
ALTER TABLE `review`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `fk_cart_products` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_cart_users` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `inventory_transactions`
--
ALTER TABLE `inventory_transactions`
  ADD CONSTRAINT `inventory_transactions_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `oauth_users`
--
ALTER TABLE `oauth_users`
  ADD CONSTRAINT `oauth_users_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_orders_users` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `order_confirmations`
--
ALTER TABLE `order_confirmations`
  ADD CONSTRAINT `order_confirmations_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `fk_order_items_orders` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_order_items_products` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `fk_products_brands` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`),
  ADD CONSTRAINT `fk_products_categories` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_images`
--
ALTER TABLE `product_images`
  ADD CONSTRAINT `fk_product_images_products` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `ratings`
--
ALTER TABLE `ratings`
  ADD CONSTRAINT `fk_ratings_products` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_ratings_users` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `review`
--
ALTER TABLE `review`
  ADD CONSTRAINT `fk_review_order_items` FOREIGN KEY (`order_item_id`) REFERENCES `order_items` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
