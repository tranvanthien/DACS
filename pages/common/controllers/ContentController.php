<?php

/**
 * @author 
 * @copyright 2011
 */

class ContentController extends PageController
{
	public function ContentController()
	{
		parent::__construct();
		
		
		$this->setDefaultTask('run');
	}
	
	public function run()
	{
		global $db, $page;
			
		$level1 = $page->getLevel(1);
		
		$content = Content::getContentBySlug($level1);
        
		if($content != null)
		{
		    $content->Content = htmlspecialchars_decode($content->Content);
		   
			$this->assignData('content', $content);
			
			$page->concatTitle($content->Name);
			
			$this->addView($content->PostID, $content->View+1);
		}
		else
		{
			throw new PageNotFoundException("This url could not found!", BASE_URL.$level1.'/');
		}
	}
	
	private function addView($id, $view)
	{
		global $db;
        
        Content::addView($id, $view);
	} 
}

?>