<?php

/**
 * @author dinhhien
 * @copyright 2011
 */

class ChangePasswordController extends PageController
{
    public function ChangePasswordController()
    {
        parent::__construct();
        
        $this->setDefaultTask('showForm');
        $this->registerTask('save', 'save');
    }
    
    public function save()
    {
       
        $oldPassword = getInput('OldPassword');
        $newPassword = getInput('NewPassword');
        $confirmPassword = getInput('ConfirmPassword');
      
        if($oldPassword != '' && $newPassword != '' && $confirmPassword != '')
        {
            $user = new User(Session::get('userID'));
            $userData = $user->getUser();
            
            if($userData->Password == md5($oldPassword))
            {
                if($newPassword == $confirmPassword)
                {
                    $user->changePassword($newPassword);
                    
                    $this->setMessage(array('Mật khẩu của bạn đã thay đổi!', 'success'));
                    
                }
                else
                {
                    $this->setMessage(array('Xác nhận mật khẩu mới không đúng!', 'error'));
                }
            }
            else
            {
                $this->setMessage(array('Mật khẩu cũ không đúng!', 'error'));
            }
              
        }
        else
        {
        
            $this->setMessage(array('Bạn phải điền đầy đủ thông tin!', 'error'));
        }
        
        
        $this->setRedirect('thay-doi-mat-khau/');
    }
    
    public function showForm()
    {
        
    }
}

?>