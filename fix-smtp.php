<?php
// Fix SMTP - Không cần SSL certificate verification
require_once('config.php');
require_once(LIB_PATH."email/class.phpmailer.php");
require_once(LIB_PATH."email/class.smtp.php");

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Fix SMTP - Gửi Email Gmail</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f5f5f5; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; }
        .success { background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin: 15px 0; }
        .error { background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px; margin: 15px 0; }
        .info { background: #d1ecf1; color: #0c5460; padding: 15px; border-radius: 5px; margin: 15px 0; }
        .btn { display: inline-block; padding: 10px 20px; background: #28a745; color: white; text-decoration: none; border-radius: 5px; margin: 10px 5px; cursor: pointer; border: none; font-size: 14px; }
        pre { background: #f4f4f4; padding: 10px; border-radius: 5px; overflow-x: auto; }
    </style>
</head>
<body>
    <div class="container">
        <h2>🔧 Fix SMTP - Gửi Email Gmail</h2>
        
        <div class="info">
            <strong>📋 Cấu hình hiện tại:</strong>
            <pre>SMTP Host: <?php echo SMTP_HOST; ?>
SMTP Port: <?php echo SMTP_PORT; ?>
SMTP Secure: <?php echo SMTP_SECURE; ?>
Username: <?php echo SMTP_USERNAME; ?>
Admin Email: <?php echo ADMIN_EMAIL; ?></pre>
        </div>

<?php
if (isset($_GET['test'])) {
    echo "<h3>🚀 Đang gửi email...</h3>";
    
    $mail = new PHPMailer(true);
    
    try {
        // Cấu hình SMTP với SMTPOptions để bỏ qua SSL verification
        $mail->SMTPDebug = 0;
        $mail->isSMTP();
        $mail->Host = SMTP_HOST;
        $mail->SMTPAuth = true;
        $mail->Username = SMTP_USERNAME;
        $mail->Password = SMTP_PASSWORD;
        $mail->SMTPSecure = SMTP_SECURE;
        $mail->Port = SMTP_PORT;
        $mail->CharSet = 'UTF-8';
        
        // BỎ QUA SSL CERTIFICATE VERIFICATION - Fix lỗi curl-ca-bundle.crt
        $mail->SMTPOptions = array(
            'ssl' => array(
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
            )
        );
        
        // Người gửi và người nhận
        $mail->setFrom(SMTP_USERNAME, 'THCS Lý Tự Trọng');
        $mail->addAddress(ADMIN_EMAIL, 'Admin');
        
        // Nội dung email
        $mail->isHTML(true);
        $mail->Subject = 'Test Email - ' . date('Y-m-d H:i:s');
        $mail->Body = '<h2>✅ Email Gửi Thành Công!</h2>
                       <p>Chức năng liên hệ đã hoạt động tốt.</p>
                       <p><strong>Thời gian:</strong> ' . date('Y-m-d H:i:s') . '</p>
                       <hr>
                       <p><em>Email này được gửi từ form liên hệ website THCS Lý Tự Trọng</em></p>';
        $mail->AltBody = 'Email Gửi Thành Công! Chức năng liên hệ đã hoạt động tốt.';
        
        // Gửi email
        if ($mail->send()) {
            echo '<div class="success">';
            echo '<h3>✅ THÀNH CÔNG!</h3>';
            echo '<p><strong>Email đã được gửi thành công!</strong></p>';
            echo '<p>📧 Kiểm tra hộp thư: <strong>' . ADMIN_EMAIL . '</strong></p>';
            echo '<p>⏰ Thời gian: ' . date('Y-m-d H:i:s') . '</p>';
            echo '<hr style="margin: 15px 0;">';
            echo '<p style="color: #28a745; font-weight: bold;">✓ Chức năng liên hệ đã sẵn sàng sử dụng!</p>';
            echo '<p>Bây giờ bạn có thể cập nhật ContactController để áp dụng fix này.</p>';
            echo '</div>';
            
            echo '<div class="info">';
            echo '<h4>📝 Cách áp dụng fix vào ContactController:</h4>';
            echo '<p>Thêm đoạn code sau vào ContactController.php (sau dòng $mail = new PHPMailer();):</p>';
            echo '<pre>$mail->SMTPOptions = array(
    \'ssl\' => array(
        \'verify_peer\' => false,
        \'verify_peer_name\' => false,
        \'allow_self_signed\' => true
    )
);</pre>';
            echo '</div>';
        }
        
    } catch (Exception $e) {
        echo '<div class="error">';
        echo '<h3>❌ LỖI!</h3>';
        echo '<p><strong>Chi tiết lỗi:</strong></p>';
        echo '<pre>' . htmlspecialchars($mail->ErrorInfo) . '</pre>';
        echo '<pre>' . htmlspecialchars($e->getMessage()) . '</pre>';
        echo '</div>';
    }
} else {
    echo '<div class="info">';
    echo '<h3>💡 Giải pháp</h3>';
    echo '<p>Fix này sẽ bỏ qua việc kiểm tra SSL certificate, giúp gửi email được ngay cả khi thiếu file curl-ca-bundle.crt</p>';
    echo '<p><strong>Lưu ý:</strong> Chỉ dùng cho môi trường development/localhost. Trên production nên cấu hình SSL đúng cách.</p>';
    echo '</div>';
    
    echo '<div style="text-align: center; margin: 30px 0;">';
    echo '<a href="?test=1" class="btn">🚀 Test gửi email</a>';
    echo '</div>';
}
?>

        <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #ddd; text-align: center;">
            <a href="fix-smtp.php" class="btn" style="background: #007bff;">🔄 Test lại</a>
            <a href="<?php echo BASE_URL; ?>lien-he/" class="btn" style="background: #ffc107; color: #000;">📧 Trang liên hệ</a>
        </div>
    </div>
</body>
</html>
