<?php

/**
 * @author dinhhien
 * @copyright 2011
 */

class ChangePasswordView extends View
{
    public function ChangePasswordView()
    {
            
    }
    
    public function run()
    {
        global $page;
        
        $page->setParameter('pageName', 'Thay đổi mật khẩu');
    }
}

?>