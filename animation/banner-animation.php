<?php
// File này sẽ được include vào header banner để hiển thị animation đã kích hoạt
echo "<!-- Banner Animation PHP: Starting... -->\n";

// Load animation config (for database)
require_once __DIR__ . '/config.php';

// Get BASE_URL from main config if not defined
if (!defined('BASE_URL')) {
    // Try to load main config
    $mainConfig = __DIR__ . '/../config.php';
    if (file_exists($mainConfig)) {
        require_once $mainConfig;
    }
}

// Fallback BASE_URL if still not defined
if (!defined('BASE_URL')) {
    define('BASE_URL', 'http://' . $_SERVER['HTTP_HOST'] . '/thcslytutrong1/');
}

echo "<!-- BASE_URL: " . BASE_URL . " -->\n";

// Lấy animation đã kích hoạt
$sql = "SELECT * FROM animations WHERE is_active=1 LIMIT 1";
$result = $conn->query($sql);

echo "<!-- Banner Animation PHP: Query executed -->\n";

if ($result && $row = $result->fetch_assoc()) {
    echo "<!-- Banner Animation PHP: Active animation found (ID: {$row['id']}) -->\n";
    // Làm sạch elements JSON
    $elements_raw = $row['elements'];
    $elements_clean = strip_tags($elements_raw);
    $elements = json_decode($elements_clean, true);
    
    if (json_last_error() !== JSON_ERROR_NONE) {
        $elements = [];
    }
    
    // Parse background JSON if exists
    $background = null;
    if (!empty($row['background'])) {
        $background = json_decode($row['background'], true);
    }
    
    $duration = $row['duration'];
    $animationId = $row['id'];
    
    // Tăng view count
    $conn->query("UPDATE animations SET views=views+1 WHERE id=" . $animationId);
    
    ?>
    <!-- Animation Banner Canvas -->
    <canvas id="banner-animation-canvas" width="1200" height="200" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; pointer-events: none; z-index: 10;"></canvas>
    
    <style>
        #banner-animation-canvas {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 10;
            /* Canvas sẽ stretch để fill banner, nhưng nội dung vẽ giữ tỷ lệ 1200x200 */
        }
    </style>
    
    <script>
        // Pass animation data to global scope for renderer
        window.bannerAnimationData = {
            elements: <?php echo json_encode($elements, JSON_UNESCAPED_UNICODE); ?>,
            duration: <?php echo $duration; ?>,
            background: <?php echo json_encode($background); ?>,
            baseUrl: '<?php echo defined('BASE_URL') ? BASE_URL : '/'; ?>'
        };
    </script>
    <script src="<?php echo defined('DATA_URL') ? DATA_URL : '/'; ?>animation/banner-canvas-renderer.js"></script>
    <?php
} else {
    echo "<!-- Banner Animation PHP: No active animation found -->\n";
    if ($result) {
        echo "<!-- Banner Animation PHP: Query returned 0 rows -->\n";
    } else {
        echo "<!-- Banner Animation PHP: Query failed: " . htmlspecialchars($conn->error) . " -->\n";
    }
}

$conn->close();
?>
