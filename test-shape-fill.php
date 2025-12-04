<?php
// Test xem shape có fillImage trong database không
require_once 'animation/config.php';

$sql = "SELECT * FROM animations WHERE is_active=1 LIMIT 1";
$result = $conn->query($sql);

if ($result && $row = $result->fetch_assoc()) {
    echo "<h2>Animation ID: {$row['id']}</h2>";
    echo "<h3>Name: {$row['name']}</h3>";
    
    $elements_raw = $row['elements'];
    $elements_clean = strip_tags($elements_raw);
    $elements = json_decode($elements_clean, true);
    
    echo "<h3>Elements:</h3>";
    echo "<pre>";
    
    foreach ($elements as $i => $el) {
        echo "\n=== Element $i ===\n";
        echo "Type: {$el['type']}\n";
        
        if ($el['type'] === 'shape') {
            echo "Shape Type: {$el['shapeType']}\n";
            echo "Background Color: {$el['bgColor']}\n";
            
            if (isset($el['fillImage'])) {
                echo "✅ HAS FILL IMAGE: {$el['fillImage']}\n";
                
                // Check if file exists
                $filePath = __DIR__ . '/' . $el['fillImage'];
                if (file_exists($filePath)) {
                    echo "   ✅ File exists: $filePath\n";
                } else {
                    echo "   ❌ File NOT found: $filePath\n";
                }
            } else {
                echo "❌ NO FILL IMAGE\n";
            }
        }
    }
    
    echo "</pre>";
    
    echo "<h3>Raw JSON:</h3>";
    echo "<textarea style='width:100%; height:300px;'>";
    echo json_encode($elements, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    echo "</textarea>";
    
} else {
    echo "<p>No active animation found</p>";
}

$conn->close();
?>
