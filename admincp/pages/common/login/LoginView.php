<?php

/**
 * @author 
 * @copyright 2011
 */

class LoginView extends View
{
	public function LoginView()
	{

	}
	
	public function run()
	{
		global $page;
		
		$page->setTemplateFile('login');
	}
}
?>