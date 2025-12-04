<?php

/**
 * @author 
 * @copyright 2011
 */


class AlbumDetailView extends View
{
    private $_pageSize = 30;
    
	public function AlbumDetailView()
	{

	}
	
	
	public function run()
	{
		global $page;
		
		$album = Album::getAlbumBySlug($page->getItemSlug());
		
		if($album != null)
		{
			$page->concatTitle($album->Name.' - Album');
			
            $currentPage = getInt('page', 1);
            
            $this->assignData("list", Photo::getPhotoByAlbumPaging($album->AlbumID, $currentPage, $total, $this->_pageSize));
            
            $this->assignData('album', $album);
            
            //@Set parameters for paging
    		$page->setParameter('currentPage', $currentPage);
    		
    		$page->setParameter('totalItem', $total);
    		
    		$page->setParameter('pageSize', $this->_pageSize);
    		
    		$page->setParameter('pageUrl', $page->getCurrentSEOUrl()."trang-$currentPage/$album->Slug.html");
            
            $this->setAdminEditLink("album/pagealbumtask-edit/$album->AlbumID/");
            
            $pageNav = $page->executeCustomModule('Common.Paging');
        
            $this->assignData('pageNav', $pageNav);
			
		}
		else
		{
			throw new PageNotFoundException("Could not found this page!", $page->getCurrentSEOUrl());
		}
	}
}

?>