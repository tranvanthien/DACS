<?php


class GeneralException extends Exception
{
	protected $_exceptionType = 'GeneralException';
	protected $_exceptionData = array();
	
	public function GeneralException($message)
	{
		parent::__construct($message);
	}
	
	public function processException()
	{
		echo 'Tập tin : '.$this->getFile().'<br />';
		echo 'Dòng : '.$this->getLine().'<br />';
		echo 'Lỗi : '.$this->_exceptionType.' : '.$this->getMessage().'<br />';
		
	}
}


class DatabaseException extends GeneralException
{
	private $_sql;
	
	public function DatabaseException($message, $sql = null)
	{
		$this->_exceptionType = 'DatabaseException';
		
		parent::__construct($message);
		
		$this->_sql = $sql; 
	}
	
	public function processException()
	{
		parent::processException();
		
		if($this->_sql != null)
		{
			echo 'SQL : '.$this->_sql.'<br />';
		}
	}
	
}


class ControllerException extends GeneralException
{
	public function ControllerException($message)
	{
		$this->_exceptionType = 'ControllerException';
		
		parent::__construct($message);
	}
}

class ViewException extends GeneralException
{
	public function ViewException($message)
	{
		$this->_exceptionType = 'ViewException';
		
		parent::__construct($message);
	}
}

class ModelException extends GeneralException
{
	public function ViewException($message)
	{
		$this->_exceptionType = 'ModelException';
		
		parent::__construct($message);
	}
}


class ImportException extends GeneralException
{
	private $_path;
	
	public function ImportException($message, $path = '')
	{
		$this->_exceptionType = 'ImportException';
		
		$this->_path = $path;
		
		parent::__construct($message);
	}
	
	public function processException()
	{
		parent::processException();
		
		if($this->_path != null)
		{
			echo 'Path : '.$this->_path.'<br />';
		}
	}
}

class ImportModuleException extends ImportException
{
	private $_moduleName;
	
	public function ImportModuleException($message, $name, $path = '')
	{
		$this->_exceptionType = 'ImportModuleException';
		
		$this->_moduleName = $name;
		
		parent::__construct($message, $path);
	}
	
	public function processException()
	{
		parent::processException();
		
		if($this->_path != null)
		{
			echo 'Module : '.$this->_moduleName.'<br />';
		}
	}
}


class ImportPageException extends ImportException
{
	private $_pageName;
	
	public function ImportPageException($message, $name, $path = '')
	{
		$this->_exceptionType = 'ImportPageException';
		
		$this->_pageName = $name;
		
		parent::__construct($message, $path);
	}
	
	public function processException()
	{
		parent::processException();
		
		if($this->_pageName != null)
		{
			echo 'Page : '.$this->_pageName.'<br />';
		}
	}
}

class ImportTemplateException extends ImportException
{
	public function ImportTemplateException($message, $path = '')
	{
		$this->_exceptionType = 'ImportTemplateException';
		
		parent::__construct($message, $path);
	}
	
	
}


class ImportViewException extends ImportException
{
	public function ImportViewException($message, $path = '')
	{
		$this->_exceptionType = 'ImportViewException';
		
		parent::__construct($message, $path);
	}
	
	
}


class ExcecuteModuleException extends GeneralException
{
	private $_moduleName;
	
	public function ExecuteModuleException($message, $name)
	{
		$this->_exceptionType = 'ExcecuteModuleException';
		
		$this->_moduleName = $name;
		
		parent::__construct($message);
	}
	
	public function processException()
	{
		parent::processException();
		
		if($this->_moduleName != null)
		{
			echo 'Module : '.$this->_moduleName.'<br />';
		}
	}
}

class ExecutePageException extends GeneralException
{
	private $_pageName;
	
	public function ExecutePageException($message, $name)
	{
		$this->_exceptionType = 'ExcecutePageException';
		
		$this->_pageName = $name;
		
		parent::__construct($message);
	}
	
	public function processException()
	{
		parent::processException();
		
		if($this->_pageName != null)
		{
			echo 'Page : '.$this->_pageName.'<br />';
		}
	}
}

class PageNotFoundException extends GeneralException
{	
	public function PageNotFoundException($message, $url)
	{
		$this->_exceptionType = 'PageNotFoundException';
		
		$this->_exceptionData['PageUrl'] = $url;
	}
	
	
}

?>