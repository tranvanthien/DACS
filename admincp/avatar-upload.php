<?php
header('Access-Control-Allow-Origin: *');
require_once __DIR__.'/../config.php';
require_once ROOT_PATH.'libs/Slug.php';
require_once ROOT_PATH.'admincp/resize.class.php';

$response = new stdClass();
$response->error = true;
$response->message = 'Không xác định được file tải lên!';

if(!isset($_FILES['image']) || $_FILES['image']['name'] == null)
{
    $result = new stdClass();
    $result->error = false;
    $result->name = 'default.jpg';
    $result->size = 0;
    $result->path = 'uploads/default/default.jpg';
    $result->url = BASE_URL.'uploads/default/default.jpg';
    $result->resultImg = BASE_URL.'uploads/default/default.jpg';
    echo json_encode($result);
    exit;
}

$originalName = $_FILES['image']['name'];
$ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
$allowed = array('jpg','jpeg','png','gif','webp','bmp');

if(!in_array($ext, $allowed))
{
    $response->message = 'Định dạng file không hợp lệ!';
    echo json_encode($response);
    exit;
}

$cleanName = function_exists('unsignVietnameseChar') ? unsignVietnameseChar($originalName) : $originalName;
$cleanName = preg_replace('/[^A-Za-z0-9_\.-]/', '', $cleanName);
$fileName = time().'_'.$cleanName;

$uploadDir = ROOT_PATH.'uploads'.DS.'avatar';

if(!is_dir($uploadDir))
{
    @mkdir($uploadDir, 0777, true);
}

$target = rtrim($uploadDir, "/\\").DS.$fileName;

if(!move_uploaded_file($_FILES['image']['tmp_name'], $target))
{
    $response->message = 'Không thể lưu ảnh lên máy chủ!';
    echo json_encode($response);
    exit;
}

@chmod($target, 0777);

$relativePath = 'uploads/avatar/'.$fileName;
$absoluteUrl = BASE_URL.$relativePath;

$result = new stdClass();
$result->error = false;
$result->name = $fileName;
$result->size = round($_FILES['image']['size'] / 1024, 2);
$result->path = $relativePath;
$result->relativePath = $relativePath;
$result->url = $absoluteUrl;
$result->resultImg = $absoluteUrl;

echo json_encode($result);
exit;
?>