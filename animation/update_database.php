<?php
// Script để cập nhật database thêm cột is_active
require_once 'config.php';

echo "<h2>🔧 Cập nhật Database</h2>";

// Kiểm tra xem cột is_active đã tồn tại chưa
$check = $conn->query("SHOW COLUMNS FROM animations LIKE 'is_active'");

if ($check->num_rows > 0) {
    echo "<p style='color: green;'>✅ Cột 'is_active' đã tồn tại!</p>";
} else {
    echo "<p style='color: orange;'>⚠️ Cột 'is_active' chưa tồn tại. Đang thêm...</p>";
    
    // Thêm cột is_active
    $sql = "ALTER TABLE `animations` 
            ADD COLUMN `is_active` TINYINT(1) DEFAULT 0 COMMENT '1=Active (hiển thị cho user), 0=Inactive' AFTER `is_public`,
            ADD KEY `idx_active` (`is_active`)";
    
    if ($conn->query($sql)) {
        echo "<p style='color: green;'>✅ Đã thêm cột 'is_active' thành công!</p>";
    } else {
        echo "<p style='color: red;'>❌ Lỗi: " . $conn->error . "</p>";
    }
}

// Hiển thị cấu trúc bảng hiện tại
echo "<h3>📋 Cấu trúc bảng 'animations':</h3>";
$result = $conn->query("DESCRIBE animations");

echo "<table border='1' cellpadding='5' style='border-collapse: collapse;'>";
echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";

while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td><strong>" . $row['Field'] . "</strong></td>";
    echo "<td>" . $row['Type'] . "</td>";
    echo "<td>" . $row['Null'] . "</td>";
    echo "<td>" . $row['Key'] . "</td>";
    echo "<td>" . ($row['Default'] ?? 'NULL') . "</td>";
    echo "<td>" . $row['Extra'] . "</td>";
    echo "</tr>";
}

echo "</table>";

// Hiển thị danh sách animations
echo "<h3>📊 Danh sách Animations:</h3>";
$result = $conn->query("SELECT id, name, is_active, duration FROM animations");

if ($result->num_rows > 0) {
    echo "<table border='1' cellpadding='5' style='border-collapse: collapse;'>";
    echo "<tr><th>ID</th><th>Name</th><th>Active</th><th>Duration</th></tr>";
    
    while ($row = $result->fetch_assoc()) {
        $activeStatus = isset($row['is_active']) ? ($row['is_active'] == 1 ? '✅ Yes' : '❌ No') : 'N/A';
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . $row['name'] . "</td>";
        echo "<td>" . $activeStatus . "</td>";
        echo "<td>" . $row['duration'] . "ms</td>";
        echo "</tr>";
    }
    
    echo "</table>";
} else {
    echo "<p>Chưa có animation nào.</p>";
}

$conn->close();
?>

<style>
    body { font-family: Arial, sans-serif; padding: 20px; background: #f5f5f5; }
    h2, h3 { color: #333; }
    table { background: white; margin: 10px 0; }
    th { background: #007acc; color: white; }
</style>
