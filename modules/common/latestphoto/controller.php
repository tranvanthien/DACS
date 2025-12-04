<?php


class LatestPhotoController extends ModuleController
{
	public function LatestPhotoController()
	{
		parent::__construct();
		
		$this->setDefaultTask('display');
	}
	
	public function display()
	{
		try
		{
			importModel('Pages.Album', 'Photo');
		}
		catch(ImportException $e)
		{
			$e->processException();
		}
	}	
}

?>