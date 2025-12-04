<?php

/**
 * @author 
 * @copyright 2011
 */

class ContentController extends PageController
{
	private $_pageSize = 10;
	
	public function ContentController()
	{
		global $page;
		
		$page->setParameter('pageName', 'Thông tin');
		
		parent::__construct();
		
		$this->setDefaultTask('showList');
		$this->registerTask('edit', 'showForm');
		$this->registerTask('save', 'save');
		
	}
	
	public function loadModels()
	{
		try
		{
			import(ROOT_PATH.'pages/common/models/Content.php');
		}
		catch(ImportException $e)
		{
			$e->processException();
		}
	}
	
	public function save()
	{
		$contentID = getInt('itemId');
		$name = getInput('Name');
		$content = getInput('Content');
		
		if($contentID != 0)
		{
			if($name != '' && $content != '')
			{	
				$item = new Content($contentID);
				
				$item->set($content, $name);
				
				$item->update();
                
                $this->setMessage(array('Thông tin đã được thay đổi!', 'success'));
			}
			else
			{
		        $this->setMessage(array('Bạn phải nhập tên và nội dung!', 'error'));
			}
		}
		else
		{
	       $this->setMessage(array('Có lỗi xảy ra!', 'error'));
		}
		
		$this->setView('ContentDetail');
		$this->assignData('item', Content::getContent($contentID));
	}
	
	public function showForm()
	{
		$contentID = getInt('itemId', 0);
		
		$content = Content::getContent($contentID);
		
		if($content != null)
		{
			$this->assignData('item', $content);
		}
		
		$this->setView('ContentDetail');
	}
	
	public function showList()
	{
		global $page;
		
		$currentPage = getInt('page', 1);
		
		$this->assignData('list', Content::getAllContentPaging($currentPage, $this->_pageSize, $total));
		
		$this->setView('ListContent');
		
		$page->concatTitle('Các trang thông tin');
		
		//@Set parameters for paging
		$page->setParameter('currentPage', $currentPage);
		
		$page->setParameter('totalItem', $total);
		
		$page->setParameter('pageSize', $this->_pageSize);
		
		$page->setParameter('pageUrl', $page->getCurrentSEOUrl());
	}
}

?>