<?php

/**
 * @author 
 * @copyright 2011
 */

class SessionMessage
{
	public function set($message, $type = 'error')
	{
		Session::add('session_message', $message);
		Session::add('session_message_type', $type);
	}
	
	public function get()
	{
		if(self::isExist())
		{
			$message = new StdClass;
			
			$message->Message = Session::get('session_message');
			$message->Type = Session::get('session_message_type');
			
			return $message;
		}
		else
		{
			return null;
		}
	}
	
	public function isExist()
	{
		if(Session::isExist('session_message') && Session::isExist('session_message_type'))
		{
			return true;
		}
		else
		{
			return false;
		}
	}
	
	public function remove()
	{
		Session::remove('session_message');
		Session::remove('session_message_type');
	}
}

?>