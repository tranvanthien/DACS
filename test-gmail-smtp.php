<?php
// Test Gmail SMTP App Password
require_once('config.php');
require_once(LIB_PATH."email/class.phpmailer.php");
require_once(LIB_PATH."email/class.smtp.php");

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Test Gmail SMTP</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f5f5f5; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        h2 { color: #333; border-bottom: 2px solid #4CAF50; padding-bottom: 10px; }
        .info { background: #e3f2fd; padding: 15px; border-radius: 5px; margin: 15px 0; }
        .success { background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; border: 1px solid #c3e6cb; }
        .error { background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px; border: 1px solid #f5c6cb; }
        .warning { background: #fff3cd; color: #856404; padding: 15px; border-radius: 5px; border: 1px solid #ffeaa7; }
        pre { background: #f4f4f4; padding: 10px; border-radius: 5px; overflow-x: auto; }
        .step { margin: 20px 0; padding: 15px; border-left: 4px solid #2196F3; background: #f9f9f9; }
        .btn { display: inline-block; padding: 10px 20px; background: #4CAF50; color: white; text-decoration: none; border-radius: 5px; margin: 10px 5px; }
        .btn:hover { background: #45a049; }
    </style>
</head>
<body>
    <div class="container">
        <h2>🔍 Kiểm tra Gmail SMTP App Password</h2>
        
        <div class="info">
            <strong>📋 Thông tin cấu hình hiện tại:</strong>
            <pre>SMTP Host: <?php echo SMTP_HOST; ?>
SMTP Port: <?php echo SMTP_PORT; ?>
SMTP Secure: <?php echo SMTP_SECURE; ?>
Username: <?php echo SMTP_USERNAME; ?>
Password: <?php echo str_repeat('*', strlen(SMTP_PASSWORD) - 4) . substr(SMTP_PASSWORD, -4); ?>
Admin Email: <?php echo ADMIN_EMAIL; ?></pre>
        </div>

<?php
if (isset($_GET['test'])) {
    echo "<h3>🚀 Đang thực hiện test...</h3>";
    
    $mail = new PHPMailer(true);
    
    try {
        // Cấu hình SMTP
        $mail->SMTPDebug = 0; // Tắt debug output
        $mail->isSMTP();
        $mail->Host = SMTP_HOST;
        $mail->SMTPAuth = true;
        $mail->Username = SMTP_USERNAME;
        $mail->Password = SMTP_PASSWORD;
        $mail->SMTPSecure = SMTP_SECURE;
        $mail->Port = SMTP_PORT;
        $mail->CharSet = 'UTF-8';
        
        // Người gửi và người nhận
        $mail->setFrom(SMTP_USERNAME, 'Test Contact Form');
        $mail->addAddress(ADMIN_EMAIL, 'Admin');
        
        // Nội dung email
        $mail->isHTML(true);
        $mail->Subject = 'Test Email - ' . date('Y-m-d H:i:s');
        $mail->Body = '<h2>✅ Test Email Thành Công!</h2>
                       <p>Email này được gửi từ form liên hệ website THCS Lý Tự Trọng.</p>
                       <p><strong>Thời gian:</strong> ' . date('Y-m-d H:i:s') . '</p>
                       <p>Nếu bạn nhận được email này, chứng tỏ cấu hình SMTP đang hoạt động tốt!</p>';
        $mail->AltBody = 'Test Email Thành Công! Email này được gửi từ form liên hệ website THCS Lý Tự Trọng.';
        
        // Gửi email
        if ($mail->send()) {
            echo '<div class="success">';
            echo '<h3>✅ THÀNH CÔNG!</h3>';
            echo '<p><strong>Email đã được gửi thành công!</strong></p>';
            echo '<p>📧 Kiểm tra hộp thư: <strong>' . ADMIN_EMAIL . '</strong></p>';
            echo '<p>⏰ Thời gian gửi: ' . date('Y-m-d H:i:s') . '</p>';
            echo '<p style="margin-top: 15px; padding-top: 15px; border-top: 1px solid #c3e6cb;">';
            echo '✓ App Password Gmail đang hoạt động tốt<br>';
            echo '✓ Chức năng liên hệ có thể sử dụng được';
            echo '</p>';
            echo '</div>';
        }
        
    } catch (Exception $e) {
        echo '<div class="error">';
        echo '<h3>❌ LỖI!</h3>';
        echo '<p><strong>Không thể gửi email. Chi tiết lỗi:</strong></p>';
        echo '<pre>' . htmlspecialchars($mail->ErrorInfo) . '</pre>';
        echo '<pre>' . htmlspecialchars($e->getMessage()) . '</pre>';
        
        echo '<div class="step">';
        echo '<h4>🔧 Các bước khắc phục:</h4>';
        echo '<ol>';
        echo '<li><strong>Kiểm tra App Password:</strong><br>';
        echo '   - Truy cập: <a href="https://myaccount.google.com/apppasswords" target="_blank">https://myaccount.google.com/apppasswords</a><br>';
        echo '   - Đăng nhập tài khoản: ' . SMTP_USERNAME . '<br>';
        echo '   - Tạo App Password mới (chọn "Mail" và "Windows Computer")<br>';
        echo '   - Copy mật khẩu 16 ký tự (không có khoảng trắng)<br>';
        echo '   - Cập nhật vào file config.php</li>';
        echo '<li><strong>Kiểm tra 2-Step Verification:</strong><br>';
        echo '   - Phải bật 2-Step Verification mới tạo được App Password<br>';
        echo '   - Truy cập: <a href="https://myaccount.google.com/security" target="_blank">https://myaccount.google.com/security</a></li>';
        echo '<li><strong>Kiểm tra Less Secure Apps:</strong><br>';
        echo '   - Gmail đã ngừng hỗ trợ "Less secure apps" từ 30/5/2022<br>';
        echo '   - Bắt buộc phải dùng App Password</li>';
        echo '</ol>';
        echo '</div>';
        echo '</div>';
    }
} else {
    echo '<div class="warning">';
    echo '<h3>⚠️ Sẵn sàng kiểm tra</h3>';
    echo '<p>Click nút bên dưới để test kết nối SMTP và gửi email thử nghiệm.</p>';
    echo '</div>';
    
    echo '<div style="text-align: center; margin: 30px 0;">';
    echo '<a href="?test=1" class="btn">🚀 Bắt đầu kiểm tra</a>';
    echo '</div>';
    
    echo '<div class="step">';
    echo '<h4>📝 Lưu ý:</h4>';
    echo '<ul>';
    echo '<li>Test này sẽ gửi 1 email thử nghiệm đến: <strong>' . ADMIN_EMAIL . '</strong></li>';
    echo '<li>Đảm bảo máy chủ có kết nối internet</li>';
    echo '<li>Kiểm tra cả thư mục Spam nếu không thấy email</li>';
    echo '<li>Nếu lỗi, làm theo hướng dẫn khắc phục sẽ hiển thị</li>';
    echo '</ul>';
    echo '</div>';
}
?>

        <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #ddd; text-align: center;">
            <a href="test-gmail-smtp.php" class="btn" style="background: #2196F3;">🔄 Test lại</a>
            <a href="<?php echo BASE_URL; ?>lien-he/" class="btn" style="background: #FF9800;">📧 Đến trang liên hệ</a>
        </div>
    </div>
</body>
</html>
