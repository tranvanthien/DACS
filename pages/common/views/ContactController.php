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
			$title_email = "Liên hệ - $subject";
			
			//CONTENT OF EMAIL
			$content = <<<EOF
            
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
				$mail->Username = SMTP_USER;
				$mail->Password = SMTP_PASSWORD;
				$from = $email;

				$name="$name";
				$mail->From = $from;
				$mail->FromName = "$name";
				$mail->AddAddress($to,$name);
				$mail->WordWrap = 50;
				$mail->IsHTML(true);
				$mail->Subject = $title_email;
				$mail->Body = "$content";
				$mail->AltBody = "$content";
				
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
        
        $this->assignData('message', $message);
        
    }
}

?>