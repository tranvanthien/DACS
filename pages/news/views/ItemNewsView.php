<?php

/**
 * @author 
 * @copyright 2011
 */


class ItemNewsView extends View
{
	public function ItemNewsView()
	{

	}
	
	
	public function run()
	{
		global $page, $user;
		
		$news = News::getNewsBySlug($page->getItemSlug());
		
		$categorySlug = $page->getLevel(1);
        
        $sCategorySlug = $page->getLevel(2);
        
        if($sCategorySlug != '')
        {
		  $category = Category::getCategoryBySlug($sCategorySlug, 2);
        }
        else
        {
          $category = Category::getCategoryBySlug($categorySlug);  
        }
		
		if($news != null)
		{
			$page->concatTitle($news->Name.' - '.$category->Name);
			
			$this->assignData("news", $news);
            
            $this->assignData("category", $category);
			
			$this->assignData('olderNews', News::getOlderNewsFromID($categorySlug, $news->NewsID, 10));
			
			//$this->assignData('latestNews', News::getNewerNewsFromID($categorySlug, $news->NewsID));
			
			News::addView($news->PostID, $news->View+1);
            
            $this->setAdminEditLink($categorySlug."/pagenewstask-edit/$news->NewsID/");
		}
		else
		{
			throw new PageNotFoundException("Could not found this page!", $page->getCurrentSEOUrl());
		}
	}
}

?>