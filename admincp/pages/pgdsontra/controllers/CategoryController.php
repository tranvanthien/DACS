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
	
	public function loadModels()
	{
	
	}
	
	public function getUploadImage()
	{
		if($_FILES['Image']['name'] != null)
		{
			list($file,$error) = upload('Image', ROOT_PATH.'uploads/danh-muc/','jpeg,gif,png,jpg');
			
			if($error)
			{
				return null;
			}
			else
			{
				return 'uploads/danh-muc/'.$file;
			}
		}
	}
	
	public function save()
	{
		$categoryID = getInt('itemId');
		$name = getInput('Name');
		$parent = getInt('ParentCategory');
		$displayOrder =  getInt('DisplayOrder');
		$featured = getInt('Featured');
		$description = getInput('Description');
		$image = $this->getUploadImage();
        $displayType = getInput('DisplayType');
        $productPageSize = getInt('ProductPageSize');
		
		if($name != '')
		{
			if($categoryID != 0)
			{
				$item = new Category($categoryID);
				
				$item->set($name, null, null, null, $parent, $description, $description, $name, $displayOrder, $image, $featured, null, null);
				
				$item->update();	
				
                $this->setMessage(array("Danh mục #$categoryID đã cập nhật thông tin!", 'success'));
			}
			else
			{
				$item = new Category();
					
				$item->set($name, null, null, null, $parent, $description, $description, $name, $displayOrder, $image, $featured, null, null);
				
				$categoryID = $item->add();
                
                $this->setMessage(array("Danh mục #$categoryID đã được thêm vào!", 'success'));
			}
			
			$this->assignData('item', Category::getCategory($categoryID));
		}
		else
		{
			$this->setMessage(array('Bạn cần nhập tên danh mục!', 'error'));
		}
		
		$this->setRedirect('danh-muc/pagecategorytask-edit/'.$categoryID.'/');
		
		$this->setView('CategoryDetail');
		
	}
	
	public function showForm()
	{
		$categoryID = getInt('itemId');
		
		$category = Category::getCategory($categoryID);
		
		$this->assignData('categories', Category::getCategoryTree(null));
		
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
        
        $this->assignData('categories', Category::getCategoryTree(null));
        
		$categoryID = getInt('categoryID');
        
        if($categoryID != 0)
        {
            $category = Category::getCategory($categoryID);
            
            if($category != null)
            {
                $levels = Category::getListLevelByCategory($category);
                        
                $this->assignData('list', Category::getCategoriesByParent($levels, $total, $currentPage, $this->_pageSize));
                $page->setParameter('pageUrl', $page->getCurrentSEOUrl()."$categoryID/");
                $this->assignData('categoryID', $categoryID);
            }
            else
            {
                
                
                $this->setRedirect($page->getCurrentSEOUrl(), array('Danh mục không tồn tại!', 'error'));
            }
        }
        else
        {
              $page->setParameter('pageUrl', $page->getCurrentSEOUrl());
              
		      $this->assignData('list', Category::getAllCategoryPaging($currentPage, $this->_pageSize, null, $total, 'CreatedOn', 'DESC'));
        }
		
		//@Set parameters for paging
		$page->setParameter('currentPage', $currentPage);
		
		$page->setParameter('totalItem', $total);
		
		$page->setParameter('pageSize', $this->_pageSize);
		
		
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