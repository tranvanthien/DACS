<?php

class MysqlDatabase
{
	var $host;
	var $user;
	var $passwd;
	var $databaseName;
	var $conn;
	
	
	function MysqlDatabase($host = null, $user = null, $passwd = null, $databaseName = null)
	{
		if($host != null && $user != null && $databaseName != null)
		{
			$this->set($host, $user, $passwd, $databaseName);		
		}
		
	}
	
	function set($host, $user, $passwd , $databaseName)
	{
		$this->host = $host;
		$this->user = $user;
		$this->passwd = $passwd;
		$this->databaseName = $databaseName;
	}
	
	function connect($host = null, $user = null, $passwd = null, $databaseName = null)
	{
		if($host != null && $user != null && $passwd != null && $databaseName != null)
		{
			$this->set($host, $user, $passwd, $databaseName);
		}
		
		
		$this->conn = mysqli_connect($this->host, $this->user, $this->passwd);
		
		@mysqli_query($this->conn, "SET NAMES utf8");
		
		if($this->conn === false)
		{
			throw new DatabaseException("Could not connect mysql!");
		}
	
	
		if(!@mysqli_select_db($this->conn,$this->databaseName))
		{
			throw new DatabaseException("Could not select mysql!");
		}
	}
	
	function close()
	{
		if($this->conn)
		{
			mysqli_close($this->conn);
		}
	}
	
	function query($sql)
	{
	    $sql = str_replace('#__', TABLE_PREFIX, $sql);
        
		$query = mysqli_query($this->conn, $sql);
		
		if($query)
		{
			return $query;
		}
		else 
		{
			throw new DatabaseException("Could not query!", $sql);
		}
		
	}
	
	function fetchArray($query)
	{
		return stripslashes_deep(mysqli_fetch_array($query));	
	}
	
	function fetchObject($query)
	{
		return stripslashes_deep(mysqli_fetch_object($query));	
	}
	
	public function loadObjectList($query)
	{
		$results = array ();
			
		while ( ($row = $this->fetchObject ( $query )) != null )
		{
			$results [] = $row;
		}
		
		return $results;
	}
	
	
	function numRows($query)
	{		
		return mysqli_num_rows($query);
	}
	
	function getID()
	{
		return mysqli_insert_id($this->conn);
	}
}

function EndsWith($Haystack, $Needle){
    // Recommended version, using strpos
    return strrpos($Haystack, $Needle) === strlen($Haystack)-strlen($Needle);
}