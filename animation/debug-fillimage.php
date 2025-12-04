<?php
// Debug script to check if fillImage exists in animation data
require_once 'config.php';

echo "<h2>Debug FillImage in Active Animation</h2>";

$sql = "SELECT * FROM animations WHERE is_active=1 LIMIT 1";
$result = $conn->query($sql);

if ($result && $row = $result->fetch_assoc()) {
    echo "<h3>Animation ID: {$row['id']}</h3>";
    echo "<h3>Animation Name: {$row['name']}</h3>";
    
    // Parse elements
    $elements_raw = $row['elements'];
    $elements_clean = strip_tags($elements_raw);
    $elements = json_decode($elements_clean, true);
    
    echo "<h3>Total Elements: " . count($elements) . "</h3>";
    
    echo "<pre>";
    foreach ($elements as $index => $element) {
        echo "\n--- Element #$index ---\n";
        echo "Type: " . (isset($element['type']) ? $element['type'] : 'unknown') . "\n";
        echo "ID: " . (isset($element['id']) ? $element['id'] : 'unknown') . "\n";
        
        if (isset($element['type']) && $element['type'] === 'shape') {
            echo "Shape Type: " . (isset($element['shapeType']) ? $element['shapeType'] : 'unknown') . "\n";
            echo "Has fillImage: " . (isset($element['fillImage']) ? 'YES' : 'NO') . "\n";
            
            if (isset($element['fillImage'])) {
                echo "FillImage Path: " . $element['fillImage'] . "\n";
                
                // Check if file exists
                $imagePath = '../' . $element['fillImage'];
                if (file_exists($imagePath)) {
                    echo "✅ File EXISTS at: $imagePath\n";
                } else {
                    echo "❌ File NOT FOUND at: $imagePath\n";
                }
            }
        }
        
        if (isset($element['type']) && $element['type'] === 'image') {
            echo "Image src: " . (isset($element['src']) ? $element['src'] : 'unknown') . "\n";
            
            if (isset($element['src'])) {
                $imagePath = '../' . $element['src'];
                if (file_exists($imagePath)) {
                    echo "✅ File EXISTS at: $imagePath\n";
                } else {
                    echo "❌ File NOT FOUND at: $imagePath\n";
                }
            }
        }
    }
    echo "</pre>";
    
    echo "<h3>Full Elements JSON:</h3>";
    echo "<pre>" . json_encode($elements, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "</pre>";
    
} else {
    echo "<p>❌ No active animation found</p>";
}

$conn->close();
?>
