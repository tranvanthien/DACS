<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Update Database - Background Column</title>
    <style>
        body { font-family: Arial; padding: 20px; background: #1e1e1e; color: #fff; }
        .success { color: #4ec9b0; }
        .error { color: #ff4444; }
        pre { background: #2d2d30; padding: 15px; border-radius: 4px; }
    </style>
</head>
<body>
    <h1>🔧 Cập nhật Database - Thêm cột Background</h1>
    
    <?php
    require_once 'config.php';
    
    echo "<h2>Đang thêm cột background...</h2>";
    
    $sql = "ALTER TABLE `animations` ADD COLUMN `background` TEXT NULL COMMENT 'Cài đặt nền canvas (JSON)' AFTER `duration`";
    
    if ($conn->query($sql)) {
        echo "<p class='success'>✅ Đã thêm cột background thành công!</p>";
    } else {
        // Kiểm tra xem cột đã tồn tại chưa
        if (strpos($conn->error, 'Duplicate column name') !== false) {
            echo "<p class='success'>✅ Cột background đã tồn tại!</p>";
        } else {
            echo "<p class='error'>❌ Lỗi: " . $conn->error . "</p>";
        }
    }
    
    // Kiểm tra cấu trúc bảng
    echo "<h2>Cấu trúc bảng animations:</h2>";
    $result = $conn->query("DESCRIBE animations");
    echo "<pre>";
    while ($row = $result->fetch_assoc()) {
        echo $row['Field'] . " - " . $row['Type'] . "\n";
    }
    echo "</pre>";
    
    $conn->close();
    ?>
    
    <p><a href="animation-app.php" style="color: #007acc;">← Quay lại Animation App</a></p>
</body>
</html>
