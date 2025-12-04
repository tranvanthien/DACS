<?php

class Cookie
{
	
	function set($name, $value = "", $expires = 3600, $path = "/")
	{	
		$expires += time ();
		
		@setcookie ( $name, $value, $expires, $path, "" );
	}
	
	function get($name, $default = '')
	{		
		if (isset ( $_COOKIE [$name] ))
		{
			return stripslashes($_COOKIE [$name]);
		}
		else
		{
			return $default;
		}
	
	}
	
	function getInt($name, $default = 0)
	{
		return intval(self::get($name, $default));
	}
	
	function delete($name, $path = "/")
	{
		@setcookie ( $name, null, time()-1, $path, "" );
	}
}

?>