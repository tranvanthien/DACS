<?php
// Check if there's an active animation in database
require_once __DIR__ . '/config.php';

echo "<h2>Checking Active Animations</h2>";

$sql = "SELECT * FROM animations WHERE is_active=1";
$result = $conn->query($sql);

if ($result) {
    $count = $result->num_rows;
    echo "<p><strong>Active animations found: $count</strong></p>";
    
    if ($count > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<hr>";
            echo "<h3>Animation ID: " . $row['id'] . "</h3>";
            echo "<p><strong>Name:</strong> " . htmlspecialchars($row['name']) . "</p>";
            echo "<p><strong>Duration:</strong> " . $row['duration'] . "s</p>";
            echo "<p><strong>Views:</strong> " . $row['views'] . "</p>";
            echo "<p><strong>Created:</strong> " . $row['created_at'] . "</p>";
            
            // Parse elements
            $elements_raw = $row['elements'];
            $elements_clean = strip_tags($elements_raw);
            $elements = json_decode($elements_clean, true);
            
            if (json_last_error() === JSON_ERROR_NONE) {
                echo "<p><strong>Elements count:</strong> " . count($elements) . "</p>";
                echo "<h4>Elements:</h4>";
                echo "<pre>" . print_r($elements, true) . "</pre>";
            } else {
                echo "<p style='color:red;'><strong>JSON Error:</strong> " . json_last_error_msg() . "</p>";
                echo "<p><strong>Raw elements:</strong></p>";
                echo "<pre>" . htmlspecialchars($elements_raw) . "</pre>";
            }
            
            // Parse background
            if (!empty($row['background'])) {
                $background = json_decode($row['background'], true);
                echo "<h4>Background:</h4>";
                echo "<pre>" . print_r($background, true) . "</pre>";
            }
        }
    } else {
        echo "<p style='color:orange;'>⚠️ No active animations found. Please activate an animation from the admin panel.</p>";
    }
} else {
    echo "<p style='color:red;'>❌ Error: " . $conn->error . "</p>";
}

// Also check all animations
echo "<hr>";
echo "<h2>All Animations</h2>";
$sql = "SELECT id, name, is_active, duration, views, created_at FROM animations ORDER BY created_at DESC";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    echo "<table border='1' cellpadding='10'>";
    echo "<tr><th>ID</th><th>Name</th><th>Active</th><th>Duration</th><th>Views</th><th>Created</th></tr>";
    while ($row = $result->fetch_assoc()) {
        $active = $row['is_active'] ? '✅ Yes' : '❌ No';
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . htmlspecialchars($row['name']) . "</td>";
        echo "<td>" . $active . "</td>";
        echo "<td>" . $row['duration'] . "s</td>";
        echo "<td>" . $row['views'] . "</td>";
        echo "<td>" . $row['created_at'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p>No animations found in database.</p>";
}

$conn->close();
?>
