-- =============================================
-- Import bảng animations vào database sql_thcslytutrong
-- =============================================

USE `sql_thcslytutrong`;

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
  `category_id` INT(11) DEFAULT NULL COMMENT 'ID danh mục',
  `user_id` INT(11) DEFAULT NULL COMMENT 'ID người tạo',
  `is_public` TINYINT(1) DEFAULT 1 COMMENT '1=Public, 0=Private',
  `is_active` TINYINT(1) DEFAULT 0 COMMENT '1=Active (hiển thị cho user), 0=Inactive',
  `views` INT(11) DEFAULT 0 COMMENT 'Số lượt xem',
  PRIMARY KEY (`id`),
  KEY `idx_name` (`name`),
  KEY `idx_created` (`created_at`),
  KEY `idx_updated` (`updated_at`),
  KEY `idx_category` (`category_id`),
  KEY `idx_user` (`user_id`),
  KEY `idx_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Bảng lưu trữ animations';

-- =============================================
-- Dữ liệu mẫu
-- =============================================
INSERT INTO `animations` (`name`, `elements`, `duration`, `is_public`, `is_active`) VALUES
('Fade In Text', '[{"id":1,"type":"text","content":"Hello World","x":300,"y":200,"width":200,"height":60,"fontSize":32,"color":"#000000","bgColor":"transparent","rotation":0,"opacity":1,"animation":{"startTime":0,"duration":2000,"startX":300,"startY":200,"endX":300,"endY":200,"startOpacity":0,"endOpacity":1,"startScale":1,"endScale":1,"startRotation":0,"endRotation":0,"effectType":"fadeIn"}}]', 2000, 1, 0),

('Slide Right', '[{"id":2,"type":"shape","x":150,"y":150,"width":150,"height":150,"bgColor":"#007acc","rotation":0,"opacity":1,"borderRadius":0,"animation":{"startTime":0,"duration":3000,"startX":-200,"startY":150,"endX":150,"endY":150,"startOpacity":1,"endOpacity":1,"startScale":1,"endScale":1,"startRotation":0,"endRotation":0,"effectType":"slideRight"}}]', 3000, 1, 0),

('Zoom In Logo', '[{"id":3,"type":"text","content":"LOGO","x":350,"y":200,"width":100,"height":50,"fontSize":48,"color":"#007acc","bgColor":"transparent","rotation":0,"opacity":1,"animation":{"startTime":0,"duration":2500,"startX":350,"startY":200,"endX":350,"endY":200,"startOpacity":0,"endOpacity":1,"startScale":0,"endScale":1,"startRotation":0,"endRotation":0,"effectType":"zoomIn"}}]', 2500, 1, 0);

SELECT 'Bảng animations đã được tạo trong database sql_thcslytutrong!' as message;
