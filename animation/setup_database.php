<?php
// Script to create database and tables

$host = 'localhost';
$user = 'root';
$pass = '';

// Create connection without database
$conn = new mysqli($host, $user, $pass);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database
$sql = "CREATE DATABASE IF NOT EXISTS animation_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
if ($conn->query($sql) === TRUE) {
    echo "✅ Database created successfully<br>";
} else {
    echo "❌ Error creating database: " . $conn->error . "<br>";
}

// Select database
$conn->select_db('animation_db');

// Create animations table
$sql = "CREATE TABLE IF NOT EXISTS animations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    elements LONGTEXT NOT NULL,
    duration INT NOT NULL DEFAULT 3000,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    KEY idx_name (name),
    KEY idx_created (created_at),
    KEY idx_updated (updated_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if ($conn->query($sql) === TRUE) {
    echo "✅ Table 'animations' created successfully<br>";
} else {
    echo "❌ Error creating table: " . $conn->error . "<br>";
}

// Insert sample data
$samples = [
    [
        'Fade In Text',
        json_encode([
            [
                'id' => 1,
                'type' => 'text',
                'content' => 'Hello World',
                'x' => 300,
                'y' => 200,
                'width' => 200,
                'height' => 60,
                'fontSize' => 32,
                'color' => '#000000',
                'bgColor' => 'transparent',
                'rotation' => 0,
                'opacity' => 1,
                'animation' => [
                    'startTime' => 0,
                    'duration' => 2000,
                    'startX' => 300,
                    'startY' => 200,
                    'endX' => 300,
                    'endY' => 200,
                    'startOpacity' => 0,
                    'endOpacity' => 1,
                    'startScale' => 1,
                    'endScale' => 1,
                    'startRotation' => 0,
                    'endRotation' => 0,
                    'effectType' => 'fadeIn'
                ]
            ]
        ]),
        2000
    ],
    [
        'Slide Right',
        json_encode([
            [
                'id' => 2,
                'type' => 'shape',
                'x' => 150,
                'y' => 150,
                'width' => 150,
                'height' => 150,
                'bgColor' => '#007acc',
                'rotation' => 0,
                'opacity' => 1,
                'borderRadius' => 0,
                'animation' => [
                    'startTime' => 0,
                    'duration' => 3000,
                    'startX' => -200,
                    'startY' => 150,
                    'endX' => 150,
                    'endY' => 150,
                    'startOpacity' => 1,
                    'endOpacity' => 1,
                    'startScale' => 1,
                    'endScale' => 1,
                    'startRotation' => 0,
                    'endRotation' => 0,
                    'effectType' => 'slideRight'
                ]
            ]
        ]),
        3000
    ],
    [
        'Zoom In Logo',
        json_encode([
            [
                'id' => 3,
                'type' => 'text',
                'content' => 'LOGO',
                'x' => 350,
                'y' => 200,
                'width' => 100,
                'height' => 50,
                'fontSize' => 48,
                'color' => '#007acc',
                'bgColor' => 'transparent',
                'rotation' => 0,
                'opacity' => 1,
                'animation' => [
                    'startTime' => 0,
                    'duration' => 2500,
                    'startX' => 350,
                    'startY' => 200,
                    'endX' => 350,
                    'endY' => 200,
                    'startOpacity' => 0,
                    'endOpacity' => 1,
                    'startScale' => 0,
                    'endScale' => 1,
                    'startRotation' => 0,
                    'endRotation' => 0,
                    'effectType' => 'zoomIn'
                ]
            ]
        ]),
        2500
    ]
];

$sampleCount = 0;
foreach ($samples as $sample) {
    $name = $sample[0];
    $elements = $sample[1];
    $duration = $sample[2];
    
    // Check if already exists
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM animations WHERE name = ?");
    $stmt->bind_param("s", $name);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $stmt->close();
    
    if ($row['count'] == 0) {
        $stmt = $conn->prepare("INSERT INTO animations (name, elements, duration) VALUES (?, ?, ?)");
        $stmt->bind_param("ssi", $name, $elements, $duration);
        if ($stmt->execute()) {
            $sampleCount++;
        }
        $stmt->close();
    }
}

if ($sampleCount > 0) {
    echo "✅ Inserted $sampleCount sample animations<br>";
}

echo "<br><strong>✅ Setup completed! You can now use the animation app.</strong><br>";
echo "<br>";
echo "<a href='animation-app.php' style='padding:10px 20px;background:#007acc;color:white;text-decoration:none;border-radius:4px;display:inline-block;margin-right:10px;'>🎬 Mở App</a>";
echo "<a href='view-database.php' style='padding:10px 20px;background:#28a745;color:white;text-decoration:none;border-radius:4px;display:inline-block;margin-right:10px;'>📊 Xem Database</a>";
echo "<a href='check-database.php' style='padding:10px 20px;background:#ffc107;color:#333;text-decoration:none;border-radius:4px;display:inline-block;'>🔍 Kiểm tra</a>";

$conn->close();
?>
