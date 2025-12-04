<?php

/**
 * @author 
 * @copyright 2011
 */

class Album extends Post
{
	private $_albumID;
	private $_description;
	private $_image;
	
	public function Album($_albumID = '')
	{
		$this->_type = 'album';
		$this->_albumID = $_albumID;
	}
	
	public function set($name, $description, $image)
	{
		$this->_name = $name;
		$this->_description = $description;
		$this->_image = $image;
	}	
	
	public function update()
	{
		global $db;
		
		$item = self::getAlbumByID($this->_albumID);
		
		if($item != null)
		{
			$fieldImage = '';
			
			if($this->_image != null)
			{
				$fieldImage = "Image = '$this->_image',";
			}
			
			$db->query("UPDATE #__Album SET $fieldImage Description = '$this->_description' WHERE AlbumID = $this->_albumID");
			
			$this->_postID = $item->PostID;
			
			parent::update();
        }
   	}
	
	public function add($slug)
	{
		global $db;
		
		$category = Category::getCategoryBySlug($slug);
		
        $this->_categoryLevel = array(1 => $category->CategoryID);
		
		$this->_URLFriendly = "$slug/[slug].html";
		
		$postID = parent::add();
		
		$db->query("INSERT INTO #__Album (PostID, Image, Description) VALUES ($postID, '$this->_image', '$this->_description')");
		
		return $db->getID();
	}
	
	public function delete()
	{
		global $db;
		
		$album = $this->getAlbumByID($this->_albumID);
		
		$db->query("DELETE FROM #__Album WHERE AlbumID = $album->AlbumID");
        $db->query("DELETE FROM #__Photo WHERE AlbumID = $album->AlbumID");
		
		$this->_postID = $album->PostID;
		
		$album->Image = str_replace(BASE_URL, '', $album->Image);
		
		if($album->Image != 'images/noimage.png')
		{
			unlink(ROOT_PATH.$album->Image);
		}
		
		parent::delete();
	}
	
	
	public function getAlbumByID($id)
	{		
		global $db;
		
		
		$sql = "SELECT p.*, a.* FROM `#__Album` a
				INNER JOIN #__Post p ON p.PostID = a.PostID
				WHERE a.AlbumID = $id";
				
		$query = $db->query($sql);
		
		if($db->numRows($query) > 0)
		{
			$row = $db->fetchObject($query);
			
			return self::mapItem($row);
		}
		else
		{
			return null;
		}
	}
	
	public function getAlbumBySlug($slug)
	{
		global $db;
		
		
		$sql = "SELECT p.*, a.* FROM `#__Post` p
				INNER JOIN #__Album a ON p.PostID = a.PostID
				WHERE p.Slug = '$slug'";
				
		$query = $db->query($sql);
		
		if($db->numRows($query) > 0)
		{
			$row = $db->fetchObject($query);
			
			return self::mapItem($row);
		}
		else
		{
			return null;
		}
	}
    
	public function getAlbumByCategoryPaging($levels, $current, &$total, $pageSize, $orderBy = 'CreatedOn', $order = 'DESC')
	{
		global $db;
		
		$limit = $pageSize * ($current - 1);
        
        
        $whereClause = array();
        
        foreach($levels as $index => $level)
        {
            $whereClause[] = "c.Level$index = '$$level'"; 
        }
		
		$sql = "SELECT p.*, a.* FROM `#__Post` p
				INNER JOIN #__Album a ON p.PostID = a.PostID
				INNER JOIN #__Category c ON c.CategoryID = p.CategoryLevel1
				WHERE ".join(' AND ', $levels)."
				ORDER BY $orderBy $order";
				
		$total = $db->numRows($db->query($sql));
		
		if($total > 0)
		{
			$sql .= " LIMIT $limit,$pageSize";
				
			$query = $db->query($sql);
		
			$results = $db->loadObjectList($query);
			
			return self::mapItem($results);
		
		}
		else
		{
			return null;
		}
	}
    
    public function getAllAlbum()
    {
        global $db;
			
		$sql = "SELECT p.*, a.* FROM `#__Post` p
				INNER JOIN #__Album a ON p.PostID = a.PostID
				ORDER BY p.Name ASC";
				
		$query = $db->query($sql);
		
		if($db->numRows($query) > 0)
		{				
			$results = $db->loadObjectList($query);
			
			return self::mapItem($results);
		
		}
		else
		{
			return null;
		}
    }

	public function getAlbumPaging($current, $pageSize, &$total, $orderBy = 'CreatedOn', $order = 'DESC') 
	{
		global $db;
		
		$limit = $pageSize * ($current - 1);
		
		$sql = "SELECT p.*, a.* FROM `#__Post` p
				INNER JOIN #__Album a ON p.PostID = a.PostID
				ORDER BY $orderBy $order";
				
		$total = $db->numRows($db->query($sql));
		
		if($total > 0)
		{
			$sql .= " LIMIT $limit,$pageSize";
				
			$query = $db->query($sql);
		
			$results = $db->loadObjectList($query);
			
			return self::mapItem($results, true);
		
		}
		else
		{
			return null;
		}
	}
    
    public function getAlbumPagingWithPhoto($current, $pageSize, &$total, $orderBy = 'CreatedOn', $order = 'DESC') 
	{
		global $db;
		
		$limit = $pageSize * ($current - 1);
		
		$sql = "SELECT p.*, a.* FROM `#__Post` p
				INNER JOIN #__Album a ON p.PostID = a.PostID
				ORDER BY $orderBy $order";
				
		$total = $db->numRows($db->query($sql));
		
		if($total > 0)
		{
			$sql .= " LIMIT $limit,$pageSize";
				
			$query = $db->query($sql);
		
			$results = $db->loadObjectList($query);
   
			return self::mapItem($results, true);
		
		}
		else
		{
			return null;
		}
	}
	
	public function mapItem($results, $withPhoto = false)
	{
		if(is_array($results))
		{
			foreach($results as $key=>$value)
			{
				$results[$key]->Url = BASE_URL.str_replace('[slug]', $value->Slug, $value->URLFriendly);
                
                $results[$key]->ImagePath = $value->Image;
                
				$results[$key]->Image = BASE_URL.$value->Image;
                
                if($withPhoto)
                {
                    $results[$key]->Photos = Photo::getPhotoByAlbum($results[$key]->AlbumID, 4);
                    
                }
			}
		}
		else if(is_object($results))
		{
			$results->Url = BASE_URL.str_replace('[slug]', $results->Slug, $results->URLFriendly);
            
            $results->ImagePath = $results->Image;
            
			$results->Image = BASE_URL.$results->Image;
            
            if($withPhoto)
            {
                $results->Photos = Photo::getPhotoByAlbum($results->AlbumID, 4);
            }
		}
		
		return $results;
	}
}

?>