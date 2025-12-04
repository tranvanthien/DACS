<?php

class YahooSupportView extends View
{
	public function YahooSupportView()
	{
		$this->assignData('list', YahooSupport::getAll());
	}
	
	
}

?>