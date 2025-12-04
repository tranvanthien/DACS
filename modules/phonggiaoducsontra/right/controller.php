<?php

/**
 * @author dinhhien
 * @copyright 2011
 */

class RightController extends ModuleController
{
    public function RightController()
    {
        parent::__construct();
        
        $this->setDefaultTask('display');
    }
    
    public function loadModels()
    {
      
        try
		{
			importModel('Modules.Common.YahooSupport', 'YahooSupport');
            
            importModel('Pages.News', 'News');
		}
		catch(ImportException $e)
		{
			$e->processException();
		}
    }
    
    public function display()
    {
        global $page;
        
       $yahooSupport = $page->executeCustomModule('Common.YahooSupport');
        
        $this->assignData('yahooSupport', $yahooSupport);
        
        
        $counter = $page->executeCustomModule('Common.Counter');
        
        $this->assignData('counter', $counter);
    }
}

?>