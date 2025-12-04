<?php

class LatestNewsView extends View
{
	public function LatestNewsView()
	{
		global $page;
		
		$this->assignData('MomAndChildrenNews', News::getLatestNews('me-va-be', 4));
        $this->assignData('ChildrenFashionNews', News::getLatestNews('thoi-trang-cua-be', 4));
	}
	
	
}

?>