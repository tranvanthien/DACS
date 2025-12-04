<?php

/**
 * @author 
 * @copyright 2011
 */

class CategoryController extends PageController
{
	private $_pageSize = 30;
	
	public function CategoryController()
	{
		global $page;
		
		$page->setParameter('pageName', 'Danh mục');
		
		$this->setDefaultTask('showList');
		$this->registerTask('edit', 'showForm');
		$this->registerTask('save', 'save');
		$this->registerTask('add', 'showForm');
		$this->registerTask('remove', 'remove');
		
		parent::__construct();
	}

	
	public function save()
	{
		$categoryID = getInt('itemId');
		$name = getInput('Name');
		$parent = getInt('ParentCategory');
		$displayOrder =  getInt('DisplayOrder');		
		if($name != '')
		{
			if($categoryID != 0)
			{
				$item = new Category($categoryID);
                
				
				$item->set($name, null, null, null, $parent, $name, $name, $name, $displayOrder, null, 0, '', 0);
				
				$item->update();	
				
                $this->setMessage(array("Danh mục #$categoryID đã cập nhật thông tin!", 'success'));
			}
			else
			{
				$item = new Category();
					
				$item->set($name, null, null, null, $parent, $name, $name, $name, $displayOrder, null, 0, '', 0);
				
				$categoryID = $item->add();
                
                $this->setMessage(array("Danh mục #$categoryID đã được thêm vào!", 'success'));
			}
			
			$this->assignData('item', Category::getCategory($categoryID));
		}
		else
		{
			$this->setMessage(array('Bạn cần nhập tên danh mục!', 'error'));
		}
		
		$this->setRedirect('danh-muc/pagecategorytask-add/');
		
		$this->setView('CategoryDetail');
		
	}
	
	public function showForm()
	{
		$categoryID = getInt('itemId');
		
		$category = Category::getCategory($categoryID);
		
		$this->assignData('categories', Category::getChildCategory(array('giup-em-hoc-tot')));
		
		if($category != null)
		{
			$this->assignData('item', $category);
		}		
				
		$this->setView('CategoryDetail');
	}
	
	public function showList()
	{
		global $page;
		
		$this->setView('ListCategory');
		
		
		$currentPage = getInt('page', 1);
		
		$this->assignData('list', Category::getAllCategoryPaging($currentPage, $this->_pageSize, array(1 => 'giup-em-hoc-tot'),$total));
		
		//@Set parameters for paging
		$page->setParameter('currentPage', $currentPage);
		
		$page->setParameter('totalItem', $total);
		
		$page->setParameter('pageSize', $this->_pageSize);
		
		$page->setParameter('pageUrl', $page->getCurrentSEOUrl());
		
	}
	
	public function remove()
	{
		global $page;
		
		$categoryID = getInt('itemId');
		
		$item = new Category($categoryID);
		
		$item->delete();
		
        $this->showList();
		
		$this->setRedirect('danh-muc/', array("Danh mục #$categoryID đã xóa!", 'success'));
	}
	
	
}

?>