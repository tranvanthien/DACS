<?php

/**
 * @author dinhhien
 * @copyright 2011
 */

class ContactController extends PageController
{
    public function ContactController()
    {
        parent::__construct();
        
        $this->setDefaultTask('showForm');
        $this->registerTask('submit', 'submit');    
    }
    
    public function showForm()
    {
        $this->assignData('content', Content::getContentBySlug('lien-he'));
    }
    
    public function submit()
    {
        global $page;
        
        $name = getInput('name');
        $email = getInput('email');
        $tel = getInput('tel');
        $address = getInput('address');
        $subject = getInput('subject');
        $content = getInput('content');
        
        // Log để debug
        error_log("Contact Form - Name: $name, Email: $email, Tel: $tel");
        
        // Bắt đầu output buffering để tránh warning
        ob_start();
        
        // Tắt warning về SSL certificate
        @ini_set('error_reporting', E_ALL & ~E_WARNING);
        @ini_set('display_errors', 0);
        
        require_once(LIB_PATH."email/class.phpmailer.php");
        require_once(LIB_PATH."email/class.smtp.php");
        
        $this->setView('ContactAjax');
        
        $page->enableAjax();
        
        $mail = new PHPMailer();

		// CHECK THONG TIN GET POST
		if (true)
		{
					
			//------------------------------------
			//Begin SEND MAIL
			//------------------------------------
			
			//FROM EMAIL
			$from = $email;
			
			//TO EMAIL (DEFAULT)
			$to = ADMIN_EMAIL;									

			//TITLE O EMAIL		
			$title_email = "Contact - $subject";
			
			//CONTENT OF EMAIL
			$email_content = <<<EOF
            
				Khách hàng: <b>{$name} </b> 

				<br/><br/>Ðịa Chỉ: <b>{$address}</b>
				<br/><br/>Số điện thoại liên lạc: <b>{$tel}</b>
				<br/><br/>Ðịa chỉ email liên hệ: <b>{$email}</b>
		        <br /><br />
                $content		
EOF;
                
				
                
				$mail->IsSMTP();
				$mail->Host = SMTP_HOST;
				$mail->Port = SMTP_PORT;
				$mail->SMTPAuth = true;
				$mail->SMTPSecure = SMTP_SECURE;
				$mail->Username = SMTP_USERNAME;
				$mail->Password = SMTP_PASSWORD;
				
				// Fix lỗi SSL certificate - Bỏ qua verify SSL
				$mail->SMTPOptions = array(
					'ssl' => array(
						'verify_peer' => false,
						'verify_peer_name' => false,
						'allow_self_signed' => true
					)
				);

				$from = $email;

				$name="$name";
				$mail->From = $from;
				$mail->FromName = "$name";
				$mail->AddAddress($to,$name);
				$mail->WordWrap = 50;
				$mail->IsHTML(true);
				$mail->Subject = $title_email;
				$mail->Body = $email_content;
				$mail->AltBody = strip_tags($email_content);
				
				if(!$mail->Send())
				{
					$message = 1;
				
				}
				else
				{
					$message = 2;
				}
		}
		else 
		{

			$message = 0;

		}
        
        // Xóa output buffer (bỏ warnings)
        ob_end_clean();
        
        $this->assignData('message', $message);
        
    }
}

?>