<?php
require_once 'config.php';

$sql = "SELECT id, name, elements FROM animations WHERE is_active=1 LIMIT 1";
$result = $conn->query($sql);

if ($result && $row = $result->fetch_assoc()) {
    echo "<h2>Active Animation: " . htmlspecialchars($row['name']) . "</h2>";
    
    $elements_clean = strip_tags($row['elements']);
    $elements = json_decode($elements_clean, true);
    
    echo "<h3>Elements:</h3>";
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>#</th><th>Type</th><th>Shape Type</th><th>Has fillImage?</th><th>fillImage Path</th></tr>";
    
    foreach ($elements as $i => $el) {
        $type = isset($el['type']) ? $el['type'] : 'N/A';
        $shapeType = isset($el['shapeType']) ? $el['shapeType'] : 'N/A';
        $hasFill = isset($el['fillImage']) ? 'YES' : 'NO';
        $fillPath = isset($el['fillImage']) ? $el['fillImage'] : 'N/A';
        
        echo "<tr>";
        echo "<td>$i</td>";
        echo "<td>$type</td>";
        echo "<td>$shapeType</td>";
        echo "<td><strong>$hasFill</strong></td>";
        echo "<td>$fillPath</td>";
        echo "</tr>";
    }
    
    echo "</table>";
    
    echo "<h3>Raw JSON:</h3>";
    echo "<textarea style='width:100%; height:300px;'>";
    echo json_encode($elements, JSON_PRETTY_PRINT);
    echo "</textarea>";
    
} else {
    echo "<p>No active animation found</p>";
}

$conn->close();
?>
