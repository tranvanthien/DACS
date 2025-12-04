<?php


class CounterController extends ModuleController
{
	public function CounterController()
	{
		parent::__construct();
		
		$this->setDefaultTask('addView');
	}
	
	public function addView()
	{
		global $db;
		
		$query = $db->query("SELECT View FROM #__Site WHERE SiteID = 1");
		
		$row = $db->fetchObject($query);
		
		$newView = $row->View+1;
		
		$db->query("UPDATE #__Site Set View = $newView WHERE SiteID = 1");
		
		$this->assignData('view', $newView);
	}	
}

?>