<?php

/**
 * @author 
 * @copyright 2011
 */

class News extends Post
{
	private $_newsID;
	private $_shortContent;
	private $_fullContent;
	private $_image;
    private $_file;
    private $_category = array();
    
	
	public function News($_newsID = '')
	{
		$this->_type = 'news';
		$this->_newsID = $_newsID;
	}
	
	public function set($name, $shortContent, $fullContent, $image, $slug, $category = '', $showAvatar = 0, $featured = 0)
	{
		$this->_name = $name;
		$this->_shortContent = $shortContent;
		$this->_fullContent = $fullContent;
		$this->_image = $image;
        $this->_slug = $slug;
        $this->_category = $category;
        $this->_showAvatar = $showAvatar;
        $this->_featured = $featured;
        
        
	}
    
    public function setFile($file)
    {
        $this->_file = $file;
    }
	
	
	public function update()
	{
		global $db;
		
		$item = self::getNewsByID($this->_newsID);
		
		if($item != null)
		{
			$fieldImage = '';
            $fieldFile = '';
			
			if($this->_image != null)
			{
				$fieldImage = "Image = '$this->_image',";
			}
            
            if($this->_file != null)
			{
				$fieldFile = "File = '$this->_file',";
			}
			
				
			$db->query("UPDATE #__News SET $fieldImage $fieldFile ShortContent = '$this->_shortContent', FullContent = '$this->_fullContent' WHERE NewsID = $this->_newsID");
			
			$this->_postID = $item->PostID;
            
            
            if($this->_category != null)
            {
                if(is_array($this->_category))
                {
                  
                    
                    $this->_URLFriendly = '';
                    
                    $this->_categoryLevel = array();
                    
                    for($i=1,$j=1;$i<=sizeof($this->_category);$i++,$j++)
                    {    
                        $category = Category::getCategoryBySlug($this->_category[$i], $j);   
                        
                        
                        
                        $this->_categoryLevel[$j] = $category->CategoryID; 
                    }  
                    
                    $this->_URLFriendly = join('/', $this->_category).'/[slug].html';
                    
                           
            
                }
                else
                {
            		$category = Category::getCategoryBySlug($this->_category);
            		
            		$this->_categoryLevel = array(1 => $category->CategoryID);
            		
            		$this->_URLFriendly = $this->_category.'/[slug].html';
                }
			}
            
            parent::update();
			
		}
	}
	
	public function add($categorySlugs)
	{
		global $db;
        
        if(is_array($categorySlugs))
        {
            $this->_URLFriendly = '';
            $this->_categoryLevel = array();
            
            for($i=1,$j=1;$i<=sizeof($categorySlugs);$i++,$j++)
            {    
                $category = Category::getCategoryBySlug($categorySlugs[$i], $j);
                
                $this->_categoryLevel[$j] = $category->CategoryID; 
            }
            
            $this->_URLFriendly = join('/', $categorySlugs).'/[slug].html';
            
     
        }
        else
        {
    		$category = Category::getCategoryBySlug($categorySlugs);
    		
    		$this->_categoryLevel = array(1 => $category->CategoryID);
    		
    		$this->_URLFriendly = $categorySlugs.'/[slug].html';
        }
		
		$postID = parent::add();
		
		$db->query("INSERT INTO #__News (PostID, Image, ShortContent, FullContent) VALUES ($postID, '$this->_image', '$this->_shortContent', '$this->_fullContent')");
		
		return $db->getID();
	}
	
	public function delete()
	{
		global $db;
		
		$news = $this->getNewsByID($this->_newsID);
		
		$db->query("DELETE FROM #__News WHERE NewsID = $news->NewsID");
		
		$this->_postID = $news->PostID;
		
		$news->Image = str_replace(BASE_URL, '', $news->Image);
		
		if($news->Image != 'images/NoPhotoAvailable.png')
		{
			unlink(ROOT_PATH.$news->Image);
		}
		
		parent::delete();
	}
    
    public function getFeaturedNews($size = 7)
    {
        global $db;
        
         $sql = "SELECT p.*, n.* FROM `#__Post` p
    				INNER JOIN #__News n ON p.PostID = n.PostID
    				INNER JOIN #__Category c ON c.CategoryID = p.CategoryLevel1
                    WHERE p.Featured = 1    				
    				ORDER BY CreatedOn DESC
    				LIMIT 0,$size";
                    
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
	
	public function getLatestNews($categorySlug, $size = 7, $exceptID = 0)
	{
		global $db;
		
		$except = '';
		
		if($exceptID != 0)
		{
			$except = " WHERE n.NewsID != $exceptID ";
		}
        
        if($categorySlug == '')
        {
            $sql = "SELECT p.*, n.* FROM `#__Post` p
    				INNER JOIN #__News n ON p.PostID = n.PostID
    				INNER JOIN #__Category c ON c.CategoryID = p.CategoryLevel1    				
    				ORDER BY CreatedOn DESC
    				LIMIT 0,$size";
        }
        else
        {
            if(is_array($categorySlug ))
    		{
    		      $sql = "SELECT p.*, n.* FROM `#__Post` p
    				INNER JOIN #__News n ON p.PostID = n.PostID
    				INNER JOIN #__Category c ON c.CategoryID = p.CategoryLevel1
                    INNER JOIN #__Category sc ON sc.CategoryID = p.CategoryLevel2
    				WHERE c.Level1 = '$categorySlug[0]' AND sc.Level2 = '$categorySlug[1]' 
    				$except
    				ORDER BY CreatedOn DESC
    				LIMIT 0,$size";
                    
                    
    		}
            else
            {
                $sql = "SELECT p.*, n.* FROM `#__Post` p
    				INNER JOIN #__News n ON p.PostID = n.PostID
    				INNER JOIN #__Category c ON c.CategoryID = p.CategoryLevel1
    				WHERE c.Level1 = '$categorySlug'
    				$except
    				ORDER BY CreatedOn DESC
    				LIMIT 0,$size";
            }
        }
        
        
        		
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
	
	public function getNewerNewsFromID($categorySlug, $newsID, $size = 7)
	{
		global $db;
		
		$sql = "SELECT p.*, n.* FROM `#__Post` p
				INNER JOIN #__News n ON p.PostID = n.PostID
				INNER JOIN #__Category c ON c.CategoryID = p.CategoryLevel1
				WHERE c.Level1 = '$categorySlug' AND n.NewsID > $newsID
				ORDER BY CreatedOn DESC
				LIMIT 0,$size";
				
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
	
	public function getOlderNewsFromID($categorySlug, $newsID, $size = 7)
	{
		global $db;
		
		$sql = "SELECT p.*, n.* FROM `#__Post` p
				INNER JOIN #__News n ON p.PostID = n.PostID
				INNER JOIN #__Category c ON c.CategoryID = p.CategoryLevel1
				WHERE c.Level1 = '$categorySlug' AND n.NewsID < $newsID
				ORDER BY CreatedOn DESC
				LIMIT 0,$size";
				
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
	
	public function getNewsByID($id)
	{		
		global $db;
		
		
		$sql = "SELECT p.*, n.* FROM `#__Post` p
				INNER JOIN #__News n ON p.PostID = n.PostID
				WHERE n.NewsID = $id";
				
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
	
	public function getNewsBySlug($slug)
	{
		global $db;
		
		
		$sql = "SELECT p.*, n.* FROM `#__Post` p
				INNER JOIN #__News n ON p.PostID = n.PostID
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
    
    public function search($keywords , $categorySlug, $current, &$total, $pageSize, $orderBy = 'CreatedOn', $order = 'DESC')
    {
        global $db;
		
		$limit = $pageSize * ($current - 1);
		
		$sql = "SELECT p.*, n.* FROM `#__Post` p
				INNER JOIN #__News n ON p.PostID = n.PostID ";
                
        if($categorySlug != '')
        {
            $sql .= " INNER JOIN #__Category c ON c.CategoryID = p.CategoryLevel1
			         WHERE c.Level1 = '$categorySlug' AND ";
        }
        else
        {
            $sql .= " WHERE ";
        }
        
        $sql .= "(LOWER(p.Name) LIKE CONCAT('%', LOWER('$keywords'), '%') OR LOWER(n.ShortContent) LIKE CONCAT('%', LOWER('$keywords'), '%') OR LOWER(n.FullContent) LIKE CONCAT('%', LOWER('$keywords'), '%'))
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
	
	public function getNewsByCategoryPaging($categorySlugs, $current, &$total, $pageSize, $orderBy = 'CreatedOn', $order = 'DESC')
	{
		global $db;
		
		$limit = $pageSize * ($current - 1);
        
        $cat = 'c1.Name as CName';
        
        if(sizeof($categorySlugs) > 1)
        {
            $cat = 'c2.Name as CName';
        }
		
		$sql = "SELECT p.*, n.*, IF(isnull(p.CategoryLevel2), p.CategoryLevel1, p.CategoryLevel2) as CatID FROM `#__Post` p
				INNER JOIN #__News n ON p.PostID = n.PostID";
                
        if(!is_array($categorySlugs))
        {
            $categorySlugs = array($categorySlugs);
        }
        
        $cJoins = '';
        $wheres = array();
        
        for($i=0,$j=1;$i<sizeof($categorySlugs);$i++,$j++)
        {
            $cJoins .= " INNER JOIN #__Category c$j ON c$j.CategoryID = p.CategoryLevel$j ";
            $wheres[] = "c$j.Level$j = '{$categorySlugs[$i]}'";  
        }
        
        
        $sql .= $cJoins." WHERE ".join(' AND ', $wheres)." ORDER BY $orderBy $order"; 
        
        
				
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

	public function getNewsPaging($current, $pageSize, &$total, $orderBy = 'CreatedOn', $order = 'DESC') 
	{
		global $db;
		
		$limit = $pageSize * ($current - 1);
		
		$sql = "SELECT p.*, n.* FROM `#__Post` p
				INNER JOIN #__News n ON p.PostID = n.PostID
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
	
	public function mapItem($results)
	{
		if(is_array($results))
		{
			foreach($results as $key=>$value)
			{
				$results[$key]->Url = BASE_URL.str_replace('[slug]', $value->Slug, $value->URLFriendly);
                $results[$key]->ImagePath = $value->Image;
                $results[$key]->Image = BASE_URL."$value->Image";
                $results[$key]->ShortContent = htmlspecialchars_decode(str_replace('&nbsp;', '', $value->ShortContent));
                $results[$key]->FullContent = str_replace('&nbsp;', '', $value->FullContent);
                
                //$results[$key]->FullContent = checkNumberTag($results[$key]->FullContent, "table");	
                //$results[$key]->FullContent = checkNumberTag($results[$key]->FullContent, "div");
                //$results[$key]->FullContent = checkNumberTag($results[$key]->FullContent, "a");
                
                //$results[$key]->Name = ucfirst(trim(mb_strtolower($value->Name, "utf8")));
			}
		}
		else if(is_object($results))
		{
			$results->Url = BASE_URL.str_replace('[slug]', $results->Slug, $results->URLFriendly);
            $results->ImagePath = $results->Image;
			$results->Image = BASE_URL."$results->Image";
            $results->ShortContent = htmlspecialchars_decode(str_replace('&nbsp;', '', $results->ShortContent));
            
            $results->Category = $results->CategoryLevel3 != '' ? $results->CategoryLevel3 :  ($results->CategoryLevel2 != '' ? $results->CategoryLevel2 : $results->CategoryLevel1); 
            
            $results->FullContent = str_replace('/files/files/', 'http://pgdsontra.edu.vn/files/files/', $results->FullContent);
            
            
            $results->FullContent = checkNumberTag($results->FullContent, "td");
            $results->FullContent = checkNumberTag($results->FullContent, "tr");
            $results->FullContent = checkNumberTag($results->FullContent, "table");	
            $results->FullContent = checkNumberTag($results->FullContent, "div");
            $results->FullContent = checkNumberTag($results->FullContent, "a");
            
		}
		
		return $results;
	}
}

?>