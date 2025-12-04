<?php

class NavigationView extends View
{
	public function NavigationView()
	{
	   import(ROOT_PATH.'/modules/common/vote/models/Vote.php');
       
		$this->display();
        
	}
    
    
	
	public function display()
	{
	
		$this->assignData('vote', Vote::getVote(2));	
	}
}

?>