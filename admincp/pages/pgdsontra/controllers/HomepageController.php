<?php

/**
 * @author 
 * @copyright 2011
 */

class HomepageController extends PageController
{
	public function HomepageController()
	{
		parent::__construct();
		
		$this->setDefaultTask('run');
	}
	
	public function run()
	{
		global $user;
				
	
	}
}

?>