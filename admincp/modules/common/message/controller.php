<?php

/**
 * @author dinhhien
 * @copyright 2011
 */

class MessageController extends ModuleController
{
	public function MessageController()
	{
		parent::__construct();
		
		$this->setDefaultTask('run');	
	}
	
	public function run()
	{
        $message = SessionMessage::get();
        
        if($message != null)
        {
            $this->assignData('message', $message);
            
            SessionMessage::remove();   
        }
	}
	
}

?>