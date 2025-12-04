<?php
// Test PHP mail() function
require_once('config.php');

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Test PHP Mail</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f5f5f5; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; }
        .success { background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin: 15px 0; }
        .error { background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px; margin: 15px 0; }
        .info { background: #d1ecf1; color: #0c5460; padding: 15px; border-radius: 5px; margin: 15px 0; }
        .btn { display: inline-block; padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px; margin: 10px 5px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Test PHP mail() Function</h2>
        
<?php
if (isset($_GET['test'])) {
    $to = ADMIN_EMAIL;
    $subject = "Test Email - " . date('Y-m-d H:i:s');
    $message = "Đây là email test từ PHP mail() function.\n\nThời gian: " . date('Y-m-d H:i:s');
    $headers = "From: " . SMTP_USERNAME . "\r\n";
    $headers .= "Reply-To: " . SMTP_USERNAME . "\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
    
    if (mail($to, $subject, $message, $headers)) {
        echo '<div class="success">';
        echo '<h3>✅ Gửi thành công!</h3>';
        echo '<p>Email đã được gửi bằng PHP mail() function.</p>';
        echo '<p>Kiểm tra hộp thư: ' . $to . '</p>';
        echo '</div>';
    } else {
        echo '<div class="error">';
        echo '<h3>❌ Lỗi!</h3>';
        echo '<p>Không thể gửi email bằng PHP mail().</p>';
        echo '<p>Server có thể chưa cấu hình sendmail.</p>';
        echo '</div>';
    }
}
?>

        <div class="info">
            <h3>💡 Giải pháp thay thế cho SMTP Gmail:</h3>
            <ol>
                <li><strong>Sử dụng SMTP khác (Mailtrap - Free):</strong>
                    <ul>
                        <li>Đăng ký tại: <a href="https://mailtrap.io" target="_blank">https://mailtrap.io</a></li>
                        <li>Lấy thông tin SMTP từ Mailtrap</li>
                        <li>Cập nhật vào config.php</li>
                    </ul>
                </li>
                <li><strong>Sử dụng PHP mail() (nếu server hỗ trợ)</strong></li>
                <li><strong>Lưu thông tin liên hệ vào database thay vì gửi email</strong></li>
            </ol>
        </div>
        
        <div style="text-align: center; margin: 20px 0;">
            <a href="?test=1" class="btn">Test PHP mail()</a>
        </div>
    </div>
</body>
</html>
