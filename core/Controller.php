<?php


class Controller
{
	protected $_tasks = array();
	protected $_type;
	protected $_view = '';
	protected $_path;
	protected $_data = null;
	protected $_name;
	
	public function Controller($type = '')
	{
		$this->_type = $type;
	}
	
	public function setName($name)
	{
		$this->_name = $name;
	}
	
	public function setPath($path)
	{
		$this->_path = strtolower($path);
	}
	
	public function getType()
	{
		return $this->_type;
	}
	
	public function setView($view)
	{
		$this->_view = $view;
	}
	
	public function loadModels()
	{
		if($this->_type == 'module')
		{
			$modulePath = MODULE_PATH.$this->_path.DS.'models';
		}
		else
		{
			$modulePath = PAGE_PATH.$this->_path.DS.'models';
		}
		
		if(is_dir($modulePath))
		{
			if ($handle = opendir($modulePath))
			{
	    
	    		while (false !== ($file = readdir($handle)))
				{
					if($file != '.' && $file != '..') 
	        			require_once($modulePath.DS.$file);
	        	}
	        		
	
	    		closedir($handle);
			}
		}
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
			throw new ViewException("Could not set view for controller!");
		}
	}
	
	public function executeView()
	{
		try
		{
			$this->loadView();
		}
		catch(ViewException $e)
		{
			throw $e;
		}
		
		$viewClass = $this->_view.'View';
	
		
		if(class_exists($viewClass))
		{
			try
			{
				$viewObj = new $viewClass();
				
				$viewObj->set($this->_type, $this->_view);
				
				if($this->_data != null)
				{
					foreach($this->_data as $key => $value)
					{
						$viewObj->assignData($key, $value);	
					}
				}
				
				$viewObj->run();
					
				$viewObj->loadTemplate();
			}
			catch(ViewException $e)
			{
				throw $e;
			}
		}
		else
		{
			throw new ViewException("Could not execute view!");
		}
	}
	
	public function getModel($name)
	{
		if(class_exists($name))
		{
			return new $name();	
		}
	}
	
	public function assignData($name, $data)
	{
		$this->_data[$name] = $data;
		
	}
	
	public function execute()
	{
		$this->loadModels();
			
		$task = getInput($this->_type.strtolower($this->_name).'task', '');
		
			try
			{
				if(isset($this->_tasks[$task]))
				{
					if(method_exists($this, $this->_tasks[$task]))
					{
						call_user_func(array($this, $this->_tasks[$task]));
					}
					else
					{
						throw new ControllerException("Task is not exist!");
					}
				}
				else
				{
					if(method_exists($this, $this->_tasks['defaultTask']))
					{
						call_user_func(array($this, $this->_tasks['defaultTask']));
					}
					else
					{
						throw new ControllerException("Task is not exist!");
					}
				}
				
				$this->executeView();
			}
			catch(ControllerException $e)
			{
				$e->processException();
			}
			catch(ViewException $e)
			{
				$e->processException();
			}
			catch(ImportTemplateException $e)
			{
				$e->processException();
			}
			catch(PageNotFoundException $e)
			{
				$e->processException();
			}
	
	}
	
	public function setDefaultTask($taskFunction)
	{
		$this->_tasks['defaultTask'] = $taskFunction;
	}
	
	public function registerTask($taskName, $taskFunction)
	{
		$this->_tasks[$taskName] = $taskFunction;
	}
	
	public function isRegisteredTask($taskName)
	{
		if(isset($this->_tasks[$taskName]))
		{
			return true;
		}
		else
		{
			return false;
		}
	}
	
	public function setRedirect($redirect, $message = '')
	{
		global $page;
		
		$page->setRedirect($redirect, $message);
	}
	
	public function setMessage($message)
	{
		global $page;
		
		$page->setMessage($message);
	}
}

?>