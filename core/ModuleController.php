<?php

/**
 * @author 
 * @copyright 2011
 */

class ModuleController extends Controller
{
	public function ModuleController()
	{
		parent::__construct('module');
	}
	
	public function loadView()
	{
	
		if($this->_view != '')
		{
			try
			{
				importView($this->_path, '', 'module');
				
			}
			catch(ImportViewException $e)
			{
				$e->processException();
			}
		}
		else
		{
			throw new ViewException("Could not set view for module controller!");
		}
	}
}

?>