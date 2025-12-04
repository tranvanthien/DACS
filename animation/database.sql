-- =============================================
-- Animation Studio Database
-- Tạo database và bảng cho ứng dụng animation
-- =============================================

-- Tạo database
CREATE DATABASE IF NOT EXISTS `animation_db` 
DEFAULT CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

-- Sử dụng database
USE `animation_db`;

-- =============================================
-- Bảng: animations
-- Lưu trữ thông tin animations
-- =============================================
CREATE TABLE IF NOT EXISTS `animations` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL COMMENT 'Tên animation',
  `elements` LONGTEXT NOT NULL COMMENT 'Dữ liệu JSON của elements',
  `duration` INT(11) NOT NULL DEFAULT 3000 COMMENT 'Thời lượng (milliseconds)',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Ngày tạo',
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Ngày cập nhật',
  PRIMARY KEY (`id`),
  KEY `idx_name` (`name`),
  KEY `idx_created` (`created_at`),
  KEY `idx_updated` (`updated_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Bảng lưu trữ animations';

-- =============================================
-- Bảng: users (Tùy chọn - cho tính năng đăng nhập)
-- =============================================
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(100) NOT NULL UNIQUE COMMENT 'Tên đăng nhập',
  `email` VARCHAR(255) NOT NULL UNIQUE COMMENT 'Email',
  `password` VARCHAR(255) NOT NULL COMMENT 'Mật khẩu (đã hash)',
  `full_name` VARCHAR(255) DEFAULT NULL COMMENT 'Họ tên',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Ngày đăng ký',
  `last_login` TIMESTAMP NULL DEFAULT NULL COMMENT 'Lần đăng nhập cuối',
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_username` (`username`),
  UNIQUE KEY `unique_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Bảng người dùng';

-- =============================================
-- Bảng: animation_categories (Tùy chọn)
-- =============================================
CREATE TABLE IF NOT EXISTS `animation_categories` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL COMMENT 'Tên danh mục',
  `description` TEXT DEFAULT NULL COMMENT 'Mô tả',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Danh mục animations';

-- =============================================
-- Thêm cột category_id vào bảng animations (Tùy chọn)
-- =============================================
ALTER TABLE `animations` 
ADD COLUMN `category_id` INT(11) DEFAULT NULL COMMENT 'ID danh mục' AFTER `duration`,
ADD COLUMN `user_id` INT(11) DEFAULT NULL COMMENT 'ID người tạo' AFTER `category_id`,
ADD COLUMN `is_public` TINYINT(1) DEFAULT 1 COMMENT '1=Public, 0=Private' AFTER `user_id`,
ADD COLUMN `is_active` TINYINT(1) DEFAULT 0 COMMENT '1=Active (hiển thị cho user), 0=Inactive' AFTER `is_public`,
ADD COLUMN `views` INT(11) DEFAULT 0 COMMENT 'Số lượt xem' AFTER `is_active`,
ADD KEY `idx_category` (`category_id`),
ADD KEY `idx_user` (`user_id`),
ADD KEY `idx_active` (`is_active`);

-- =============================================
-- Dữ liệu mẫu cho categories
-- =============================================
INSERT INTO `animation_categories` (`name`, `description`) VALUES
('Intro', 'Animation giới thiệu'),
('Outro', 'Animation kết thúc'),
('Logo', 'Animation logo'),
('Text', 'Animation văn bản'),
('Transition', 'Animation chuyển cảnh'),
('Effect', 'Hiệu ứng đặc biệt');

-- =============================================
-- Dữ liệu mẫu cho animations
-- =============================================
INSERT INTO `animations` (`name`, `elements`, `duration`, `category_id`, `is_public`, `is_active`) VALUES
('Fade In Text', '[{"id":1,"type":"text","content":"Hello World","x":300,"y":200,"width":200,"height":60,"fontSize":32,"color":"#000000","bgColor":"transparent","rotation":0,"opacity":1,"animation":{"startTime":0,"duration":2000,"startX":300,"startY":200,"endX":300,"endY":200,"startOpacity":0,"endOpacity":1,"startScale":1,"endScale":1,"startRotation":0,"endRotation":0,"effectType":"fadeIn"}}]', 2000, 4, 1, 0),

('Slide Right', '[{"id":2,"type":"shape","x":150,"y":150,"width":150,"height":150,"bgColor":"#007acc","rotation":0,"opacity":1,"borderRadius":0,"animation":{"startTime":0,"duration":3000,"startX":-200,"startY":150,"endX":150,"endY":150,"startOpacity":1,"endOpacity":1,"startScale":1,"endScale":1,"startRotation":0,"endRotation":0,"effectType":"slideRight"}}]', 3000, 5, 1, 0),

('Zoom In Logo', '[{"id":3,"type":"text","content":"LOGO","x":350,"y":200,"width":100,"height":50,"fontSize":48,"color":"#007acc","bgColor":"transparent","rotation":0,"opacity":1,"animation":{"startTime":0,"duration":2500,"startX":350,"startY":200,"endX":350,"endY":200,"startOpacity":0,"endOpacity":1,"startScale":0,"endScale":1,"startRotation":0,"endRotation":0,"effectType":"zoomIn"}}]', 2500, 3, 1, 0);

-- =============================================
-- View: animation_stats
-- Thống kê animations
-- =============================================
CREATE OR REPLACE VIEW `animation_stats` AS
SELECT 
    COUNT(*) as total_animations,
    SUM(duration) as total_duration,
    AVG(duration) as avg_duration,
    SUM(views) as total_views,
    COUNT(DISTINCT category_id) as total_categories,
    COUNT(DISTINCT user_id) as total_users
FROM `animations`;

-- =============================================
-- Stored Procedure: get_popular_animations
-- Lấy animations phổ biến nhất
-- =============================================
DELIMITER $$

CREATE PROCEDURE `get_popular_animations`(IN limit_count INT)
BEGIN
    SELECT 
        a.*,
        c.name as category_name
    FROM animations a
    LEFT JOIN animation_categories c ON a.category_id = c.id
    WHERE a.is_public = 1
    ORDER BY a.views DESC, a.updated_at DESC
    LIMIT limit_count;
END$$

DELIMITER ;

-- =============================================
-- Stored Procedure: search_animations
-- Tìm kiếm animations
-- =============================================
DELIMITER $$

CREATE PROCEDURE `search_animations`(IN search_term VARCHAR(255))
BEGIN
    SELECT 
        a.*,
        c.name as category_name
    FROM animations a
    LEFT JOIN animation_categories c ON a.category_id = c.id
    WHERE a.name LIKE CONCAT('%', search_term, '%')
       OR c.name LIKE CONCAT('%', search_term, '%')
    ORDER BY a.updated_at DESC;
END$$

DELIMITER ;

-- =============================================
-- Trigger: update_animation_timestamp
-- Tự động cập nhật updated_at
-- =============================================
DELIMITER $$

CREATE TRIGGER `update_animation_timestamp`
BEFORE UPDATE ON `animations`
FOR EACH ROW
BEGIN
    SET NEW.updated_at = CURRENT_TIMESTAMP;
END$$

DELIMITER ;

-- =============================================
-- Function: count_elements
-- Đếm số lượng elements trong animation
-- =============================================
DELIMITER $$

CREATE FUNCTION `count_elements`(elements_json LONGTEXT)
RETURNS INT
DETERMINISTIC
BEGIN
    DECLARE element_count INT;
    SET element_count = JSON_LENGTH(elements_json);
    RETURN element_count;
END$$

DELIMITER ;

-- =============================================
-- Tạo user admin mẫu (password: admin123)
-- =============================================
INSERT INTO `users` (`username`, `email`, `password`, `full_name`) VALUES
('admin', 'admin@animation.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator');

-- =============================================
-- Cấp quyền (nếu cần)
-- =============================================
-- GRANT ALL PRIVILEGES ON animation_db.* TO 'animation_user'@'localhost' IDENTIFIED BY 'password123';
-- FLUSH PRIVILEGES;

-- =============================================
-- Hoàn thành!
-- =============================================
SELECT 'Database animation_db đã được tạo thành công!' as message;
SELECT * FROM animation_stats;
