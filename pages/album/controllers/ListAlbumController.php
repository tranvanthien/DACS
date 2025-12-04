<?php

/**
 * @author dinhhien
 * @copyright 2011
 */

class ListAlbumController extends PageController
{
    private $_pageSize = 40;
    
    public function ListAlbumController()
    {
        parent::__construct();
        
        $this->setDefaultTask('display');
    }
    
    public function display()
    {
        global $page;
		
		$currentPage = getInt('page', 1);
        
        $photos = Album::getAlbumPaging($currentPage, $this->_pageSize, $total);
		
        $this->assignData('list', $photos);
        
        $page->setParameter('pageUrl', $page->getCurrentSEOUrl());  
          
		//@Set parameters for paging
		$page->setParameter('currentPage', $currentPage);
		
		$page->setParameter('totalItem', $total);
		
		$page->setParameter('pageSize', $this->_pageSize);
		
		$page->setParameter('pageUrl', BASE_URL."album/");
        
        $pageNav = $page->executeCustomModule('Common.Paging');
        
        $this->assignData('pageNav', $pageNav);   
    }
}

?>