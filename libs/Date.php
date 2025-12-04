<?php

/**
 * @author 
 * @copyright 2011
 */

class Date
{
	public function MysqlDateToFormat($mysqlDate, $format)
	{
		$timestamp = strtotime($mysqlDate);
		
		return date($format, $timestamp);
	}
}

?>