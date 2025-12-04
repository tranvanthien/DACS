<?php

/**
 * @author 
 * @copyright 2011
 */

function import($path, $package = false)
{
	if($package)
	{
		$path = packageToPath($path, true);
	}
	
	if(file_exists($path))
	{
		require_once($path);
	}
	else
	{
		throw new ImportException("Could not require file!", $path);
	}
}

function packageToPath($package, $includeFile = false)
{
	$path = str_replace('.', DS, $package);
	
	if($includeFile)
	{
		$path .= '.php';
	}
	
	return $path;
}

function importModule($modulePath, $name)
{
	$controller = MODULE_PATH.$modulePath.DS.'controller.php';
	
	$controller = strtolower($controller);
	
	if(file_exists($controller))
	{
		require_once($controller);
	}
	else
	{
		throw new ImportModuleException("Could not load module!", $modulePath, $name);
	}
}

function importPage($pagePath, $name)
{
	$pagePath = strtolower($pagePath);
	
	$controller = PAGE_PATH.$pagePath.$name.'Controller.php';
	
	if(file_exists($controller))
	{
		require_once($controller);
	}
	else
	{
		$controller = PAGE_PATH.$pagePath.'controllers'.DS.$name.'Controller.php';
		
		if(file_exists($controller))
		{
			require_once($controller);
		}
		else
		{
			throw new ImportPageException("Could not load page!", $controller, $name);
		}
	}
}


function importTemplate($templatePath, $file)
{
	global $page, $user;
	
	$templatePath = packageToPath($templatePath);
	
	$templatePath = strtolower($templatePath);
		
	$template = TEMPLATE_PATH.$templatePath.DS.$file.'.php';
	
	if(file_exists($template))
	{
		include($template);
	}
	else
	{
		throw new ImportTemplateException("Could not load template!", $templatePath);
	}
}


function importModel($path, $name, $type = '')
{
	if(!class_exists($name))
	{
		$path = strtolower($path); 
		
		if(strpos(DS, $path) === false)
		{
			$path = packageToPath($path);		
		}
		
		if($type != '')
		{
			$path = $type.'s'.DS.$path;
		}
		
		$path .= DS.'models';
		
		$path .= DS.$name.'.php';
		
		if(file_exists($path))
		{
			require_once($path);
		}
		else
		{
			throw new ImportException("Could not load model! $path");
		}	
	}
}

function importView($path, $name = '', $type = 'page')
{
	$path = strtolower($path);
	
	if($type == 'page') $root = PAGE_PATH; else $root = MODULE_PATH; 
	
	if($name == '')
	{	
		$view = $root.DS.$path.DS.'view.php';
	}
	else
	{
		$view = $root.DS.$path.DS.$name.'View.php';
	}

	
	if(file_exists($view))
	{
		include($view);
	}
	else
	{
		$view = $root.$path.DS.'views'.DS.$name.'View.php';
		
		if(file_exists($view))
		{
			include($view);
		}
		else
		{
			throw new ImportViewException("Could not load view!", $view);
		}
	}
}




?>