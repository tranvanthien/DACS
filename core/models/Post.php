<?php


class Post
{
	protected $_postID;
	protected $_categoryLevel = array();
	protected $_type;
	protected $_metaTitle;
	protected $_metaDescription;
	protected $_URLFriendly;
	protected $_name;
	protected $_createdOn;
	protected $_updatedOn;
	protected $_userID;
	protected $_slug;
    protected $_featured;
    protected $_showAvatar = 0;
	
	public function Post()
	{

	}
	
	public function add()
	{
		global $db;
		
		$fieldValues = array();
		$fieldNames = array();
		
		if(sizeof($this->_categoryLevel) > 0)
		{
			foreach($this->_categoryLevel as $index => $level)
			{
				$fieldValues[] = "'$level'";
				$fieldNames[] = "CategoryLevel$index";
			}
		}
        
        //var_dump($this->_categoryLevel);
        //die();
		
		$fieldValues[] = "'$this->_type'";
		$fieldNames[] = "Type";
		
		$fieldNames[] = "MetaTitle";
		
		if($this->_metaTitle != null)
		{
			$fieldValues[] = "'$this->_metaTitle'";
		}
		else
		{
			$fieldValues[] = "'$this->_name'";
		}
		
		$fieldNames[] = "MetaDescription";
		
		if($this->_metaDescription != null)
		{
			$fieldValues[] = "'$this->_metaDescription'";
		}
		else
		{
			$fieldValues[] = "'$this->_name'";
		}
		
		$slug = sanitize_title($this->_name);
		
		$slug = $this->makeUniqueSlug($slug);
		
		
		$fieldNames[] = 'Slug';
		
		$fieldValues[] = "'$slug'";
		
		
		$fieldNames[] = 'URLFriendly';
		
		$fieldValues[] = "'$this->_URLFriendly'";
		
		$fieldNames[] = 'Name';
		
		$fieldValues[] = "'$this->_name'";
		
		$fieldNames[] = 'CreatedOn';
		
		$fieldValues[] = "now()";
		
		$fieldNames[] = 'UpdatedOn';
		
		$fieldValues[] = "now()";
        
        
        $fieldNames[] = 'ShowAvatar';
	
	    $fieldValues[] = "$this->_showAvatar";
        
        
        if($this->_featured == 1)
        {
            $fieldNames[] = 'Featured';
		
		    $fieldValues[] = "1";
            
            $fieldNames[] = 'FeaturedOn';
		
		    $fieldValues[] = "now()";
        }
        else
        {
            $fieldNames[] = 'Featured';
		
		    $fieldValues[] = "0";
        }
		
		$sql = "INSERT INTO Post (".join(',', $fieldNames).") VALUES (".join(',', $fieldValues).")";
		
		$db->query($sql);
		
		return $db->getID();
		
	}
	
	public function delete()
	{
		global $db;
		
		$db->query("DELETE FROM Post WHERE PostID = $this->_postID");
	}
	
	
	public function update()
	{
		global $db;
		
		
		$updateFields = array();
		
		if(sizeof($this->_categoryLevel) > 0)
		{
			foreach($this->_categoryLevel as $index => $level)
			{
				$updateFields[] = "CategoryLevel$index = '$level'";
			}
            
            for($i=$index+1;$i<=MAX_LEVEL;$i++)
            {
                $updateFields[] = "CategoryLevel$i = null";
            }
		}
		
		$updateFields[] = "Type = '$this->_type'";
		
		if($this->_metaTitle != null)
			$updateFields[] = "MetaTitle = '$this->_metaTitle'";
		
		if($this->_metaTitle != null)
			$updateFields[] = "MetaDescription = '$this->_metaDescription'";
			
		$slug = sanitize_title($this->_name);
		
		if(!$this->equalCurrentSlug($slug))
		{
			$slug = $this->makeUniqueSlug($slug);
			
			$updateFields[] = "Slug = '$slug'";
			
		}
		
		if($this->_URLFriendly != null)
			$updateFields[] = "URLFriendly = '$this->_URLFriendly'";
			
		$updateFields[] = "Name = '$this->_name'";
	
		
		$updateFields[] = 'UpdatedOn = now()';
        
        if($this->_featured == 1)
        {
            $updateFields[] = "FeaturedOn = now()";
	
		
	       	$updateFields[] = 'Featured = 1';
        }
        else
        {
            $updateFields[] = 'Featured = 0';
        }
        
        $updateFields[] = "ShowAvatar = $this->_showAvatar";
		 	
		
		$sql = "UPDATE Post SET ".join(', ', $updateFields)." WHERE PostID = $this->_postID";
        
       
       
		$db->query($sql);
		
	}
	
	public function equalCurrentSlug($slug)
	{
		global $db;
		
		$post = $this->getPost();
		
		if($post->Slug == $slug)
		{
			return true;
		}
		else
		{
			return false;
		}
	}
	
	
	public function getPostByCategoryLevel($categoryID, $level)
	{
		global $db;
		
		$query = $db->query("SELECT * FROM Post WHERE CategoryLevel$level = $categoryID");
        
        
		
		if($db->numRows($query) > 0)
		{
			return $db->loadObjectList($query);
		}
		else
		{
			return null;
		}
	}
	
	public function makeUrlFriendly($post, $levels, $currentLevel)
	{

	}
	
	public function updateCategoryInfo($categoryID, $level, $listID, $levels)
	{
		global $db;
        
 
		
		$posts = self::getPostByCategoryLevel($categoryID, $level);
		
		if($posts != null)
		{
			$updateFields = array();
            
            if($listID != null)
            {			
    			foreach($listID as $lv => $cateID)
    			{
    				$updateFields[] = "CategoryLevel$lv = $cateID";
    			}
                
                for($i = $lv+1;$i<=MAX_LEVEL;$i++)
                {
                    $updateFields[] = "CategoryLevel$lv = null";
                }
            }
            
            $noLevel = sizeof($levels);
            
            $updateInside = false; 
            
            if($noLevel == 3) 
            {
                $updateFields[] = "URLFriendly = '".Url::getSEOUrl($levels, '', true)."[slug].html'";
            }
            else
            {
                $updateInside = true;
            }
            
            //$updateFields
            
			foreach($posts as $post)
			{
                if($updateInside)
                {
                    $insideUpdateFields = $updateFields;
                     
    			    $urlExport = explode('/', $post->URLFriendly);
                    
                    if($noLevel == 2)
                    { 
                        $urlExport[1] = $levels[2];
                    }
                    else
                    {
                        unset($urlExport[1]);
                    }
                    
                    $urlExport = join('/', $urlExport);
                    
                    $insideUpdateFields[] = "URLFriendly = '$urlExport'";
                    
                    $db->query("UPDATE Post SET ".join(', ', $insideUpdateFields)." WHERE PostID = ".$post->PostID);
                }
                else
                {
                    $db->query("UPDATE Post SET ".join(', ', $updateFields)." WHERE PostID = ".$post->PostID);
                }
                
			}
		}
        
	}
    
    public function getAllPost()
    {
        global $db;
		
		$query = $db->query("SELECT * FROM Post");
		
		if($db->numRows($query) > 0)
		{
			return $db->loadObjectList($query);
		}
		else
		{
			return null;
		}
    }
	
	public function getPost()
	{
		global $db;
		
		$query = $db->query("SELECT * FROM Post WHERE PostID = $this->_postID");
		
		if($db->numRows($query) > 0)
		{
			return $db->fetchObject($query);
		}
		else
		{
			return null;
		}
	}
	
	public function isExistSlug($slug)
	{
		global $db;
		
		$query = $db->query("SELECT Count(*) AS Count FROM Post WHERE Slug = '$slug'");
		
		$row = $db->fetchObject($query);
		
		if($row->Count > 0)
		{
			return true;
		}
		else
		{
			return false;
		}
	}
	
	public function makeUniqueSlug($slug)
	{
		global $db;
		
		if(!$this->isExistSlug($slug))
		{
			return $slug;
		}
		
		$query = $db->query("SELECT Slug FROM Post WHERE Slug Like '$slug-%' AND Slug != '$slug' ORDER BY Slug ASC");
		
		if($db->numRows($query) > 0)
		{
			$slugs = $db->loadObjectList($query);
			
			$slugNumber = 1;
			
			foreach($slugs as $s)
			{
				$sArr = explode('-', $s->Slug);
				
				if(is_numeric($sArr[sizeof($sArr)-1]))
				{
					$n = intval($sArr[sizeof($sArr)-1]);
					
					if($n == $slugNumber)
					{
						$slugNumber++;
					}
				}
			}
			
			return $slug.'-'.$slugNumber;
		}
		else
		{
			return $slug.'-1';
		}
	}
    
    public function updateView($postID, $view = 0)
    {
        global $db;
        
        $db->query("UPDATE Post SET View = $view WHERE PostID = $postID");
    }
	
	public function addView($postID, $view = 0)
	{
		global $db;
		
		if($view == 0)
		{
			$query = $db->query("SELECT View FROM Post WHERE PostID = $postID");
			
			$post = $db->fetchObject($query); 
			
			$view = $post->View + 1;
		}
		
		$db->query("UPDATE Post SET View = $view WHERE PostID = $postID");
	}
	
	
	    
}

?>