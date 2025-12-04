<?php
/**
 * Helper script để kích hoạt/tắt animation nhanh
 * Sử dụng: php toggle-animation.php [animation_id]
 */

require_once 'config.php';

// Lấy animation ID từ command line hoặc GET parameter
$animationId = null;

if (php_sapi_name() === 'cli') {
    // Command line mode
    $animationId = isset($argv[1]) ? intval($argv[1]) : null;
} else {
    // Web mode
    $animationId = isset($_GET['id']) ? intval($_GET['id']) : null;
}

// Nếu không có ID, hiển thị danh sách animations
if (!$animationId) {
    echo "=== DANH SÁCH ANIMATIONS ===\n\n";
    
    $sql = "SELECT id, name, is_active, created_at FROM animations ORDER BY id DESC";
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $status = $row['is_active'] ? '✅ ACTIVE' : '⚪ Inactive';
            echo sprintf(
                "ID: %d | %s | %s | Created: %s\n",
                $row['id'],
                $status,
                $row['name'],
                $row['created_at']
            );
        }
        
        echo "\n=== HƯỚNG DẪN ===\n";
        echo "Để kích hoạt animation, chạy:\n";
        echo "  php toggle-animation.php [ID]\n";
        echo "Hoặc truy cập:\n";
        echo "  toggle-animation.php?id=[ID]\n\n";
    } else {
        echo "Không có animation nào trong database.\n";
        echo "Tạo animation mới tại: /animation/animation-app.php\n\n";
    }
    
    $conn->close();
    exit;
}

// Kiểm tra animation có tồn tại không
$sql = "SELECT id, name, is_active FROM animations WHERE id=$animationId";
$result = $conn->query($sql);

if (!$result || $result->num_rows === 0) {
    echo "❌ ERROR: Animation ID $animationId không tồn tại!\n\n";
    $conn->close();
    exit;
}

$animation = $result->fetch_assoc();
$currentStatus = $animation['is_active'];

// Toggle animation
if ($currentStatus) {
    // Đang active → Tắt
    $sql = "UPDATE animations SET is_active=0 WHERE id=$animationId";
    $conn->query($sql);
    
    echo "✅ SUCCESS: Animation đã được TẮT\n";
    echo "ID: $animationId\n";
    echo "Name: {$animation['name']}\n";
    echo "Status: ⚪ Inactive\n\n";
} else {
    // Đang inactive → Bật (và tắt các animation khác)
    $conn->query("UPDATE animations SET is_active=0");
    $sql = "UPDATE animations SET is_active=1 WHERE id=$animationId";
    $conn->query($sql);
    
    echo "✅ SUCCESS: Animation đã được KÍCH HOẠT\n";
    echo "ID: $animationId\n";
    echo "Name: {$animation['name']}\n";
    echo "Status: ✅ ACTIVE\n\n";
    echo "Animation sẽ hiển thị ở header banner trên website.\n";
    echo "Truy cập trang chủ để xem: " . (isset($_SERVER['HTTP_HOST']) ? 'http://' . $_SERVER['HTTP_HOST'] . '/' : '') . "\n\n";
}

$conn->close();
?>
