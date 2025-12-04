-- Thêm cột views vào bảng animations
ALTER TABLE animations ADD COLUMN IF NOT EXISTS views INT DEFAULT 0 AFTER duration;

-- Kiểm tra kết quả
DESCRIBE animations;
