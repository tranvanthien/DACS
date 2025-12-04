<?php

class LatestPhotoView extends View
{
	public function LatestPhotoView()
	{
		global $page;
		
		$this->assignData('photos', Photo::getLatestPhoto(20));
	}
}

?>