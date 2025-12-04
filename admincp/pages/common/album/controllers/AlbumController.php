<?php

/**
 * @author dinhhien
 * @copyright 2011
 */

class AlbumController extends PageController
{
    private $_pageSize = 10;
	private $_category;
	
	public function AlbumController()
	{
		global $page;
		
		$this->_category = Category::getCategoryBySlug($page->getLevel(1));
		
		$page->setParameter('pageName', 'Album');
		
		parent::__construct();
		
		$this->setDefaultTask('showList');
		$this->registerTask('add', 'showForm');
		$this->registerTask('edit', 'showForm');
		$this->registerTask('save', 'save');
		$this->registerTask('remove', 'remove');
		
	}
	
	public function loadModels()
	{
		try
		{
			import(ROOT_PATH.'/pages/album/models/Album.php');
            import(ROOT_PATH.'/pages/album/models/Photo.php');
		}
		catch(ImportException $e)
		{
			$e->processException();
		}
	}
	
	public function showList()
	{
		global $page;
		
		$currentPage = getInt('page', 1);
		
        $this->assignData('list', Album::getAlbumPaging($currentPage, $this->_pageSize, $total));
        
        $page->setParameter('pageUrl', $page->getCurrentSEOUrl());  
          
		$this->setView('ListAlbum');
		
		//@Set parameters for paging
		$page->setParameter('currentPage', $currentPage);
		
		$page->setParameter('totalItem', $total);
		
		$page->setParameter('pageSize', $this->_pageSize);
		
		$page->setParameter('pageUrl', $page->getCurrentSEOUrl());
	}
	
	public function showForm()
	{
		$albumID = getInt('itemId', 0);
		
		$album = Album::getAlbumByID($albumID);
		
		if($album != null)
		{
			$this->assignData('item', $album);
		}
		
		$this->setView('AlbumDetail');
	}
	
	public function getUploadImage()
	{
		global $page;
		
		if($_FILES['Image']['name'] != null)
		{
			list($file,$error) = upload('Image', ROOT_PATH.'uploads/album/','jpeg,gif,png,jpg');
			
			if($error)
			{
				return null;
			}
			else
			{
				return 'uploads/album/'.$file;
			}
		}
	}
	
	public function save()
	{
		global $page;
		
		$albumID = getInt('itemId');
		$name = getInput('Name');
		$description = getInput('Description');
		$image = $this->getUploadImage();
		$imagePath = getInput('ImagePath');
		
		if($name != '')
		{
			
			if($albumID != 0)
			{		
				$item = new Album($albumID);
				
				$item->set($name, $description,  $image != null ? $image : $imagePath);
				
				$item->update();	
				
                $this->setMessage(array("Album #$albumID đã được thay đổi!", 'success'));
			}
			else
			{
				$item = new Album();
					
				$item->set($name, $description, $image);
					
				$albumID = $item->add('album');
                
                $this->setMessage(array("Album #$albumID đã được thêm vào!", 'success'));
			}
		}
        else
        {
            $this->setMessage(array('Bạn phải nhập tên album!', 'error'));
        }
		
		$this->setView('AlbumDetail');
		
		$this->setRedirect($page->getLevel(1)."/pagealbumtask-edit/$albumID/");
	}
	
	public function remove()
	{
		global $page;
		
		$albumID = getInt('itemId');
		
		$item = new Album($albumID);
		
		$item->delete();
		
		$this->setRedirect($page->getLevel(1).'/', array("Album #$albumID đã xóa!", 'success'));
	}
}

?>