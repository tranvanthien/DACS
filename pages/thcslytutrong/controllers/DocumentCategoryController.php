<?php

/**
 * @author 
 * @copyright 2011
 */

class DocumentCategoryController extends PageController
{
	public function DocumentCategoryController()
	{
		parent::__construct();
		
		$this->setDefaultTask('run');

	}
    
    public function loadModels()
    {
        import(ROOT_PATH.'/pages/news/models/News.php');
        
    }
	
	public function run()
	{
        global $page;
		
		$currentPage = getInt('page', 1);
        
        if($page->getLevel(2) == '')
        {
            $this->setView('DocumentCategory');
            
            $this->assignData('categories', Category::getCategoryTree(array('giao-an-dien-tu')));
        }
        else
        {
            $this->setView('DocumentCategoryDetail');
            
            $sCategorySlug = $page->getLevel(2);
            
            $categorySlug = array('giao-an-dien-tu', $sCategorySlug);
            
            $this->assignData('documents', News::getNewsByCategoryPaging($categorySlug, $currentPage, $total, 30));
		
    		$category = Category::getCategoryBySlug($sCategorySlug != '' ? $categorySlug[1] : $categorySlug, $sCategorySlug != '' ? 2 : 1);
            
    		$page->concatTitle($category->Name);
            
    		$this->assignData('category', $category);
    		
    		//@Set parameters for paging
    		$page->setParameter('currentPage', $currentPage);
    		
    		$page->setParameter('totalItem', $total);
    		
    		$page->setParameter('pageSize', 30);
    		
    		$page->setParameter('pageUrl', $page->getCurrentSEOUrl());
            
            $pageNav = $page->executeCustomModule('Common.Paging');
            
            $this->assignData('pageNav', $pageNav);
        }
        
        
    	   	
	}
}

?>