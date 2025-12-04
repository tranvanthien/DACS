<?php
// Quick check script - Kiểm tra nhanh animation
require_once __DIR__ . '/config.php';

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Quick Animation Check</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        .success { color: green; font-weight: bold; }
        .error { color: red; font-weight: bold; }
        .warning { color: orange; font-weight: bold; }
        pre { background: #f5f5f5; padding: 10px; overflow: auto; }
        .section { margin: 20px 0; padding: 15px; border: 1px solid #ddd; }
    </style>
</head>
<body>
    <h1>🔍 Quick Animation Check</h1>
    
    <?php
    // Check 1: Database connection
    echo "<div class='section'>";
    echo "<h2>1. Database Connection</h2>";
    if ($conn->connect_error) {
        echo "<p class='error'>❌ FAILED: " . $conn->connect_error . "</p>";
    } else {
        echo "<p class='success'>✅ Connected to database: " . DB_NAME . "</p>";
    }
    echo "</div>";
    
    // Check 2: Table exists
    echo "<div class='section'>";
    echo "<h2>2. Animations Table</h2>";
    $result = $conn->query("SHOW TABLES LIKE 'animations'");
    if ($result && $result->num_rows > 0) {
        echo "<p class='success'>✅ Table 'animations' exists</p>";
    } else {
        echo "<p class='error'>❌ Table 'animations' NOT found!</p>";
        echo "<p>Run the SQL file: animation/create-demo-animation.sql</p>";
    }
    echo "</div>";
    
    // Check 3: Active animations
    echo "<div class='section'>";
    echo "<h2>3. Active Animations</h2>";
    $sql = "SELECT * FROM animations WHERE is_active=1";
    $result = $conn->query($sql);
    
    if (!$result) {
        echo "<p class='error'>❌ Query failed: " . $conn->error . "</p>";
    } else {
        $count = $result->num_rows;
        if ($count > 0) {
            echo "<p class='success'>✅ Found $count active animation(s)</p>";
            
            while ($row = $result->fetch_assoc()) {
                echo "<h3>Animation ID: {$row['id']}</h3>";
                echo "<p><strong>Name:</strong> " . htmlspecialchars($row['name']) . "</p>";
                echo "<p><strong>Duration:</strong> {$row['duration']}s</p>";
                
                // Check elements
                $elements_raw = $row['elements'];
                $elements_clean = strip_tags($elements_raw);
                $elements = json_decode($elements_clean, true);
                
                if (json_last_error() === JSON_ERROR_NONE) {
                    $elemCount = count($elements);
                    if ($elemCount > 0) {
                        echo "<p class='success'>✅ Has $elemCount element(s)</p>";
                        
                        echo "<h4>Elements:</h4>";
                        foreach ($elements as $i => $el) {
                            echo "<div style='margin-left: 20px; padding: 10px; background: #f9f9f9; margin-bottom: 10px;'>";
                            echo "<strong>Element " . ($i + 1) . ":</strong><br>";
                            echo "Type: {$el['type']}<br>";
                            if ($el['type'] === 'text') {
                                echo "Content: \"" . htmlspecialchars($el['content']) . "\"<br>";
                                echo "Position: ({$el['x']}, {$el['y']})<br>";
                                echo "Size: {$el['width']}x{$el['height']}<br>";
                                echo "Font: {$el['fontSize']}px {$el['fontFamily']}<br>";
                                echo "Color: {$el['color']}<br>";
                            }
                            if (isset($el['animation'])) {
                                $anim = $el['animation'];
                                echo "Animation: {$anim['type']}<br>";
                                echo "Duration: {$anim['duration']}ms<br>";
                                echo "Start Time: {$anim['startTime']}ms<br>";
                                echo "Opacity: {$anim['startOpacity']} → {$anim['endOpacity']}<br>";
                            }
                            echo "</div>";
                        }
                    } else {
                        echo "<p class='error'>❌ Animation has NO elements!</p>";
                        echo "<p>Go to admin panel and add text/images to the animation.</p>";
                    }
                } else {
                    echo "<p class='error'>❌ JSON decode error: " . json_last_error_msg() . "</p>";
                    echo "<pre>" . htmlspecialchars($elements_raw) . "</pre>";
                }
            }
        } else {
            echo "<p class='error'>❌ No active animations found</p>";
            echo "<p>Go to: <a href='/admincp/'>/admincp/</a> → Animation Management → Toggle Active</p>";
        }
    }
    echo "</div>";
    
    // Check 4: File paths
    echo "<div class='section'>";
    echo "<h2>4. File Paths</h2>";
    $bannerAnimFile = __DIR__ . '/banner-animation.php';
    $templateFile = __DIR__ . '/../templates/thcs/lytutrong/index.php';
    
    echo "<p><strong>banner-animation.php:</strong> ";
    if (file_exists($bannerAnimFile)) {
        echo "<span class='success'>✅ Exists</span><br>";
        echo "<small>" . $bannerAnimFile . "</small>";
    } else {
        echo "<span class='error'>❌ Not found</span>";
    }
    echo "</p>";
    
    echo "<p><strong>Template index.php:</strong> ";
    if (file_exists($templateFile)) {
        echo "<span class='success'>✅ Exists</span><br>";
        echo "<small>" . $templateFile . "</small>";
    } else {
        echo "<span class='error'>❌ Not found</span>";
    }
    echo "</p>";
    echo "</div>";
    
    // Check 5: What to do next
    echo "<div class='section'>";
    echo "<h2>5. Next Steps</h2>";
    
    $hasActiveAnimation = false;
    $hasElements = false;
    
    $result = $conn->query("SELECT * FROM animations WHERE is_active=1 LIMIT 1");
    if ($result && $row = $result->fetch_assoc()) {
        $hasActiveAnimation = true;
        $elements = json_decode(strip_tags($row['elements']), true);
        if (json_last_error() === JSON_ERROR_NONE && count($elements) > 0) {
            $hasElements = true;
        }
    }
    
    if (!$hasActiveAnimation) {
        echo "<p class='warning'>⚠️ <strong>Action Required:</strong> Activate an animation</p>";
        echo "<ol>";
        echo "<li>Go to <a href='/admincp/'>/admincp/</a></li>";
        echo "<li>Click 'Animation Management'</li>";
        echo "<li>Click 'Toggle Active' on an animation</li>";
        echo "</ol>";
    } elseif (!$hasElements) {
        echo "<p class='warning'>⚠️ <strong>Action Required:</strong> Add elements to animation</p>";
        echo "<ol>";
        echo "<li>Go to <a href='/admincp/'>/admincp/</a></li>";
        echo "<li>Click 'Animation Management'</li>";
        echo "<li>Click 'Edit' on the active animation</li>";
        echo "<li>Add text or images</li>";
        echo "<li>Click 'Save Animation'</li>";
        echo "</ol>";
    } else {
        echo "<p class='success'>✅ <strong>Everything looks good!</strong></p>";
        echo "<p>Now check the homepage:</p>";
        echo "<ol>";
        echo "<li>Open homepage in browser</li>";
        echo "<li>Press F12 to open Console</li>";
        echo "<li>Look for these messages:</li>";
        echo "<ul>";
        echo "<li>🎬 Banner Animation Script Loading...</li>";
        echo "<li>📊 Animation Data: {...}</li>";
        echo "<li>📝 Elements count: X</li>";
        echo "<li>🎯 Initializing animation...</li>";
        echo "<li>✅ Starting animation...</li>";
        echo "</ul>";
        echo "<li>If you see these messages but no animation, check:</li>";
        echo "<ul>";
        echo "<li>Element positions (might be off-screen)</li>";
        echo "<li>Element opacity (might be 0)</li>";
        echo "<li>Z-index conflicts</li>";
        echo "</ul>";
        echo "</ol>";
        
        echo "<h3>Quick Test:</h3>";
        echo "<p>Open Console on homepage and run:</p>";
        echo "<pre>document.querySelectorAll('#banner-animation-canvas .element').length</pre>";
        echo "<p>If it returns 0, elements are not being rendered.</p>";
        echo "<p>If it returns > 0, elements exist but might be invisible.</p>";
    }
    echo "</div>";
    
    $conn->close();
    ?>
    
    <div class='section'>
        <h2>6. Test Files</h2>
        <ul>
            <li><a href="test-simple.html">test-simple.html</a> - Simple test without database</li>
            <li><a href="check-active-animation.php">check-active-animation.php</a> - Detailed animation data</li>
            <li><a href="../">Homepage</a> - See animation in action</li>
        </ul>
    </div>
</body>
</html>
