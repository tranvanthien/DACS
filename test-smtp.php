<?php
// Test SMTP Connection
require_once('config.php');
require_once(LIB_PATH."email/class.phpmailer.php");
require_once(LIB_PATH."email/class.smtp.php");

echo "<h2>Testing SMTP Configuration</h2>";
echo "<pre>";
echo "SMTP Host: " . SMTP_HOST . "\n";
echo "SMTP Port: " . SMTP_PORT . "\n";
echo "SMTP Secure: " . SMTP_SECURE . "\n";
echo "SMTP Username: " . SMTP_USERNAME . "\n";
echo "Admin Email: " . ADMIN_EMAIL . "\n";
echo "</pre>";

$mail = new PHPMailer();

try {
    // Cấu hình SMTP
    $mail->IsSMTP();
    $mail->Host = SMTP_HOST;
    $mail->Port = SMTP_PORT;
    $mail->SMTPAuth = true;
    $mail->SMTPSecure = SMTP_SECURE;
    $mail->Username = SMTP_USERNAME;
    $mail->Password = SMTP_PASSWORD;
    $mail->SMTPDebug = 2; // Enable verbose debug output
    
    // Thông tin email
    $mail->From = SMTP_USERNAME;
    $mail->FromName = "Test Contact Form";
    $mail->AddAddress(ADMIN_EMAIL, "Admin");
    $mail->IsHTML(true);
    $mail->Subject = "Test Email - Contact Form";
    $mail->Body = "Đây là email test từ form liên hệ.<br><br>Nếu bạn nhận được email này, chức năng liên hệ đang hoạt động tốt!";
    $mail->AltBody = "Đây là email test từ form liên hệ. Nếu bạn nhận được email này, chức năng liên hệ đang hoạt động tốt!";
    
    echo "<h3>Đang gửi email test...</h3>";
    
    if($mail->Send()) {
        echo "<div style='color: green; font-weight: bold;'>✓ THÀNH CÔNG! Email đã được gửi.</div>";
        echo "<p>Kiểm tra hộp thư: " . ADMIN_EMAIL . "</p>";
    } else {
        echo "<div style='color: red; font-weight: bold;'>✗ LỖI! Không thể gửi email.</div>";
        echo "<p>Lỗi: " . $mail->ErrorInfo . "</p>";
    }
    
} catch (Exception $e) {
    echo "<div style='color: red; font-weight: bold;'>✗ EXCEPTION!</div>";
    echo "<p>Lỗi: " . $e->getMessage() . "</p>";
}
?>
