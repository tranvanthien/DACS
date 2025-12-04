<?php

class Url
{
	public function getSEOUrl($levels = array(), $lastLevel = '', $withoutBaseURL = false)
	{
		$SEOUrl = '';
		
		foreach($levels as $level)
		{
			if($level != null)
				$SEOUrl .= "$level/";	
		}
		
		if($lastLevel != '')
		{
			$lastLevel .= '.html';
		}
		
		
		if(!$withoutBaseURL)
		{
			if(!defined('ADMINCP'))
			{
				return BASE_URL.$SEOUrl.$lastLevel;
			}
			else
			{
				return ADMINCP_URL.$SEOUrl.$lastLevel;
			}
		}
		else
		{
			return $SEOUrl.$lastLevel;
		}
	}
}

?>