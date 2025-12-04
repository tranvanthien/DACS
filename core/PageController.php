<?php

/**
 * @author 
 * @copyright 2011
 */

class PageController extends Controller
{
	public function PageController()
	{
		parent::__construct('page');
	}
	
	public function loadView()
	{
		if($this->_view != '')
		{
			try
			{
				importView($this->_path, $this->_view);
			}
			catch(ImportViewException $e)
			{
				$e->processException();
			}
		}
		else
		{
			throw new ViewException("Could not set view for page controller!");
		}
	}
}

?>