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
            
            import(ROOT_PATH.'/modules/common/vote/models/Vote.php');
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
        
        // Lấy vote với VoteID = 2 (hoặc ID khác tùy bạn)
        $vote = Vote::getVote(2);
        
        $this->assignData('vote', $vote);
    }
}

?>