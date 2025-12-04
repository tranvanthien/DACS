<?php


class LatestNewsController extends ModuleController
{
	public function LatestNewsController()
	{
		parent::__construct();
		
		$this->setDefaultTask('display');
	}
	
	public function display()
	{
		try
		{
			importModel('Pages.News', 'News');
		}
		catch(ImportException $e)
		{
			$e->processException();
		}
	}	
}

?>