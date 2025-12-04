<?php
// Tắt hiển thị lỗi PHP
error_reporting(0);
ini_set('display_errors', 0);

header('Content-Type: application/json; charset=utf-8');

$action = isset($_GET['action']) ? $_GET['action'] : '';

// Upload Image (không cần database)
if ($action === 'upload') {
    if (!isset($_FILES['image'])) {
        echo json_encode([
            'success' => false,
            'error' => 'Không có file được upload'
        ]);
        exit;
    }
    
    $file = $_FILES['image'];
    $uploadDir = 'uploads/';
    
    // Tạo thư mục nếu chưa có
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    
    // Kiểm tra file
    $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
    if (!in_array($file['type'], $allowedTypes)) {
        echo json_encode([
            'success' => false,
            'error' => 'Chỉ chấp nhận file ảnh (JPG, PNG, GIF, WEBP)'
        ]);
        exit;
    }
    
    // Tạo tên file unique
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $randomStr = substr(md5(uniqid(rand(), true)), 0, 12);
    $filename = time() . '_' . $randomStr . '.' . $extension;
    $filepath = $uploadDir . $filename;
    
    // Upload file
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        echo json_encode([
            'success' => true,
            'url' => $filepath,
            'message' => 'Upload thành công!'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'error' => 'Không thể lưu file'
        ]);
    }
    exit;
}

// Kiểm tra kết nối database (cho các action khác)
try {
    require_once 'config.php';
    
    if ($conn->connect_error) {
        throw new Exception('Database connection failed');
    }
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Không thể kết nối database. Vui lòng chạy setup_database.php'
    ]);
    exit;
}

// Save Animation
if ($action === 'save') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    $name = $conn->real_escape_string($data['name']);
    $elements = $conn->real_escape_string(json_encode($data['elements']));
    $duration = intval($data['duration']);
    $background = isset($data['background']) ? $conn->real_escape_string(json_encode($data['background'])) : null;
    
    $sql = "INSERT INTO animations (name, elements, duration, background) VALUES ('$name', '$elements', $duration, " . ($background ? "'$background'" : "NULL") . ")";
    
    if ($conn->query($sql)) {
        echo json_encode([
            'success' => true,
            'id' => $conn->insert_id,
            'message' => 'Animation đã được lưu!'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Lỗi: ' . $conn->error
        ]);
    }
}

// Update Animation
elseif ($action === 'update') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    $id = intval($data['id']);
    $name = $conn->real_escape_string($data['name']);
    $elements = $conn->real_escape_string(json_encode($data['elements']));
    $duration = intval($data['duration']);
    $background = isset($data['background']) ? $conn->real_escape_string(json_encode($data['background'])) : null;
    
    $sql = "UPDATE animations SET name='$name', elements='$elements', duration=$duration, background=" . ($background ? "'$background'" : "NULL") . " WHERE id=$id";
    
    if ($conn->query($sql)) {
        echo json_encode([
            'success' => true,
            'message' => 'Animation đã được cập nhật!'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Lỗi: ' . $conn->error
        ]);
    }
}

// Get All Animations
elseif ($action === 'list') {
    $sql = "SELECT id, name, duration, created_at, updated_at, is_active, elements FROM animations ORDER BY updated_at DESC";
    $result = $conn->query($sql);
    
    $animations = [];
    while ($row = $result->fetch_assoc()) {
        // Kiểm tra và sửa JSON nếu cần
        $elements_raw = $row['elements'];
        $elements_clean = strip_tags($elements_raw);
        $decoded = json_decode($elements_clean, true);
        
        // Nếu JSON lỗi, xóa animation này
        if (json_last_error() !== JSON_ERROR_NONE) {
            $conn->query("DELETE FROM animations WHERE id=" . $row['id']);
            continue; // Bỏ qua animation này
        }
        
        // Nếu đã sửa, cập nhật database
        if ($elements_raw !== $elements_clean) {
            $elements_escaped = $conn->real_escape_string($elements_clean);
            $conn->query("UPDATE animations SET elements='$elements_escaped' WHERE id=" . $row['id']);
        }
        
        // Không trả về elements trong list
        unset($row['elements']);
        $animations[] = $row;
    }
    
    echo json_encode([
        'success' => true,
        'data' => $animations
    ]);
}

// Get Single Animation
elseif ($action === 'get') {
    $id = intval($_GET['id']);
    
    $sql = "SELECT * FROM animations WHERE id=$id";
    $result = $conn->query($sql);
    
    if ($result && $row = $result->fetch_assoc()) {
        // Lấy elements và làm sạch
        $elements_raw = $row['elements'];
        
        // Xóa HTML tags nếu có
        $elements_clean = strip_tags($elements_raw);
        
        // Decode JSON
        $elements = json_decode($elements_clean, true);
        
        // Nếu vẫn lỗi, trả về mảng rỗng
        if (json_last_error() !== JSON_ERROR_NONE) {
            $elements = [];
            
            // Tự động sửa trong database
            $conn->query("UPDATE animations SET elements='[]' WHERE id=$id");
        } else {
            // Nếu đã sửa, cập nhật lại database
            if ($elements_raw !== $elements_clean) {
                $elements_escaped = $conn->real_escape_string($elements_clean);
                $conn->query("UPDATE animations SET elements='$elements_escaped' WHERE id=$id");
            }
        }
        
        $row['elements'] = $elements;
        
        // Parse background JSON if exists
        if (!empty($row['background'])) {
            $row['background'] = json_decode($row['background'], true);
        }
        
        echo json_encode([
            'success' => true,
            'data' => $row
        ], JSON_UNESCAPED_UNICODE);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Animation không tồn tại'
        ]);
    }
}

// Delete Animation
elseif ($action === 'delete') {
    $id = intval($_GET['id']);
    
    $sql = "DELETE FROM animations WHERE id=$id";
    
    if ($conn->query($sql)) {
        echo json_encode([
            'success' => true,
            'message' => 'Animation đã được xóa!'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Lỗi: ' . $conn->error
        ]);
    }
}

// Set Active Animation (chỉ 1 animation active tại 1 thời điểm)
elseif ($action === 'set_active') {
    $id = intval($_GET['id']);
    
    // Tắt tất cả animations khác
    $conn->query("UPDATE animations SET is_active=0");
    
    // Bật animation được chọn
    $sql = "UPDATE animations SET is_active=1 WHERE id=$id";
    
    if ($conn->query($sql)) {
        echo json_encode([
            'success' => true,
            'message' => 'Animation đã được kích hoạt!'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Lỗi: ' . $conn->error
        ]);
    }
}

// Deactivate Animation (tắt animation)
elseif ($action === 'deactivate') {
    $id = intval($_GET['id']);
    
    $sql = "UPDATE animations SET is_active=0 WHERE id=$id";
    
    if ($conn->query($sql)) {
        echo json_encode([
            'success' => true,
            'message' => 'Animation đã được tắt!'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Lỗi: ' . $conn->error
        ]);
    }
}

// Get Active Animation (cho user view)
elseif ($action === 'get_active') {
    $sql = "SELECT * FROM animations WHERE is_active=1 LIMIT 1";
    $result = $conn->query($sql);
    
    if ($result && $row = $result->fetch_assoc()) {
        // Làm sạch elements JSON
        $elements_raw = $row['elements'];
        $elements_clean = strip_tags($elements_raw);
        $elements = json_decode($elements_clean, true);
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            $elements = [];
        }
        
        $row['elements'] = $elements;
        
        // Parse background JSON if exists
        if (!empty($row['background'])) {
            $row['background'] = json_decode($row['background'], true);
        }
        
        // Tăng view count
        $conn->query("UPDATE animations SET views=views+1 WHERE id=" . $row['id']);
        
        echo json_encode([
            'success' => true,
            'data' => $row
        ], JSON_UNESCAPED_UNICODE);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Không có animation nào được kích hoạt'
        ]);
    }
}

else {
    echo json_encode([
        'success' => false,
        'message' => 'Action không hợp lệ'
    ]);
}

$conn->close();
?>
