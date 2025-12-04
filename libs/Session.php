<?php

class Session
{
	
	function add($name, $value)
	{
		$_SESSION [$name] = $value;
	}
	
	function get($name)
	{
		if(isset($_SESSION[$name]) && $_SESSION[$name] != null)
		{
			return $_SESSION[$name];
		}
		else
		{
			return null;
		}
	}
	
	function remove($name)
	{
		unset($_SESSION[$name]);
	}
	
	function isExist($name)
	{
		if(isset($_SESSION[$name]) && $_SESSION[$name] != null)
		{	
			return true;
		}
		else
		{
			return false;
		}
	}
	
	function getSessionID()
	{
		return session_id();
	}
}

?>