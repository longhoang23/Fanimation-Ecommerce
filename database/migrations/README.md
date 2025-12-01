# Database Migrations

Thư mục này chứa các file SQL migration để cập nhật cấu trúc database.

## 📋 Danh sách Migrations

### 001_create_about_us_table.sql
**Mục đích:** Tạo bảng `about_us` để quản lý nội dung "Về chúng tôi"

**Cấu trúc:**
- `id`: ID tự tăng
- `section_key`: Khóa định danh section (unique)
- `title`: Tiêu đề
- `content`: Nội dung
- `icon`: Icon/emoji
- `display_order`: Thứ tự hiển thị
- `is_active`: Trạng thái (1=hiển thị, 0=ẩn)
- `created_at`, `updated_at`: Timestamps

**Dữ liệu mẫu:** 5 sections (mission, vision, values, history, team)

---

### 002_create_faq_table.sql
**Mục đích:** Tạo bảng `faqs` để quản lý câu hỏi thường gặp

**Cấu trúc:**
- `id`: ID tự tăng
- `question`: Câu hỏi (varchar 500)
- `answer`: Câu trả lời (text)
- `category`: Danh mục (8 loại)
- `display_order`: Thứ tự hiển thị
- `is_active`: Trạng thái
- `created_at`, `updated_at`: Timestamps

**Categories:**
1. general - Chung
2. product - Sản phẩm
3. warranty - Bảo hành
4. installation - Lắp đặt
5. shipping - Vận chuyển
6. showroom - Showroom
7. payment - Thanh toán
8. technical - Kỹ thuật

**Dữ liệu mẫu:** 7 câu hỏi FAQ

---

### 003_drop_duplicate_reviews.sql
**Mục đích:** Xóa bảng `review` trùng lặp (giữ lại bảng `reviews`)

**Lý do:** Database có 2 bảng reviews trùng nhau, cần dọn dẹp

---

## 🚀 Cách sử dụng

### Bước 1: Backup Database
```sql
-- Trong phpMyAdmin, Export database trước khi chạy migration
```

### Bước 2: Chạy Migrations theo thứ tự
```sql
-- 1. Mở phpMyAdmin
-- 2. Chọn database: fanimation_db
-- 3. Tab SQL
-- 4. Copy nội dung từng file migration và chạy theo thứ tự:
--    - 001_create_about_us_table.sql
--    - 002_create_faq_table.sql
--    - 003_drop_duplicate_reviews.sql (tùy chọn)
```

### Bước 3: Kiểm tra
```sql
-- Kiểm tra bảng đã tạo
SHOW TABLES;

-- Kiểm tra dữ liệu mẫu
SELECT * FROM about_us;
SELECT * FROM faqs;
```

---

## ⚠️ Lưu ý

1. **Chạy theo thứ tự:** Các migration phải chạy đúng thứ tự số
2. **Không chạy lại:** Mỗi migration chỉ chạy 1 lần
3. **Backup trước:** Luôn backup database trước khi chạy migration
4. **Kiểm tra lỗi:** Nếu có lỗi, rollback và sửa trước khi chạy lại

---

## 📝 Tạo Migration mới

Khi cần thêm migration mới:

1. Đặt tên file: `00X_description.sql` (X = số thứ tự tiếp theo)
2. Thêm comment mô tả ở đầu file
3. Sử dụng `CREATE TABLE IF NOT EXISTS` để tránh lỗi
4. Thêm dữ liệu mẫu nếu cần
5. Cập nhật README này

**Template:**
```sql
-- Migration: 00X_description
-- Created: YYYY-MM-DD
-- Purpose: Mô tả mục đích

USE `fanimation_db`;

-- Your SQL here

COMMIT;
