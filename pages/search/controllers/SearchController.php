<?php

/**
 * @author 
 * @copyright 2011
 */

class SearchController extends PageController
{
    private $_pageSize = 20;
    
	public function SearchController()
	{
		parent::__construct();
		
		$this->setDefaultTask('run');
	}
    
     public function loadModels()
    {
      
        try
		{
		
            importModel('Pages.News', 'News');
		}
		catch(ImportException $e)
		{
			$e->processException();
		}
    }
	
	public function run()
	{
	    global $page;
        
	    $currentPage = getInt('page', 1);
        
        $keywords = rawurldecode(getInput('keywords'));
        
        if($keywords != '')
        {
            $this->assignData('listnews', News::search($keywords, '', $currentPage, $total, $this->_pageSize));
            $this->assignData('pageUrl', BASE_URL."tim-kiem/".$keywords."/");
            $this->assignData('keywords', $keywords);
        }
		
        $page->setParameter('currentPage', $currentPage);
		
		$page->setParameter('totalItem', $total);
		
		$page->setParameter('pageSize', $this->_pageSize);
		
		$page->setParameter('pageUrl', BASE_URL."tim-kiem/".$keywords."/");
        
        $pageNav = $page->executeCustomModule('Common.Paging');
        
        $this->assignData('pageNav', $pageNav);
	}
	
}

?>