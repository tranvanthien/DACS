<?php
class Category
{

	protected $_categoryID;
	protected $_level1;
	protected $_level2;
	protected $_level3;
	protected $_name;
	protected $_description;
	protected $_metaDescription;
	protected $_image;
	protected $_metaKeywords;
	protected $_displayOrder;
	protected $_createdOn;
	protected $_updatedOn;
	protected $_featured;
	protected $_userID;
	protected $_parent;
    protected $_displayType = '';
    protected $_productPageSize = 0;
	
	private $_maxLevel = MAX_LEVEL;
	
	public function Category($categoryID = null)
	{
		$this->_categoryID = $categoryID;
	}
	
	public function set($name, $level1, $level2, $level3, $parent, $description, $metaDescription, $metaKeywords, $displayOrder, $image, $featured, $displayType, $productPageSize)
	{
		$this->_level1 = $level1;
		$this->_level2 = $level2;
		$this->_level3 = $level3;
		$this->_description = $description;
		$this->_name = $name;
		$this->_metaDescription = $metaDescription;
		$this->_metaKeywords = $metaKeywords;
		$this->_displayOrder = $displayOrder;
		$this->_userID = $userID;
		$this->_image = $image;
		$this->_parent = $parent;
		$this->_featured = $featured;
        $this->_displayType = $displayType;
        $this->_productPageSize = $productPageSize;
	}
    
    public function mapItem($cates)
	{
		if(is_array($cates))
		{
			foreach($cates as $key=>$value)
			{
				$cates[$key]->Url = Url::getSEOUrl(array($value->Level1, $value->Level2, $value->Level3));
				$cates[$key]->Image = BASE_URL.$value->Image;
				$cates[$key]->ParentCategory = self::getParentCategory($value);
			}
		}
		else if(is_object($cates))
		{
			$cates->Url = Url::getSEOUrl(array($cates->Level1, $cates->Level2, $cates->Level3));
			$cates->Image = BASE_URL.$cates->Image;
			$cates->ParentCategory = self::getParentCategory($cates);
			$cates->ParentCategoryID = $cates->ParentCategory[0]->CategoryID;
			$cates->CategoryLevel = self::getCategoryLevel($cates);
		}
		
		return $cates;
	}
	
	public function getListLevelByCategory($category)
	{
		$levels = array();
		
		for($i=1,$j=1;$i<=MAX_LEVEL;$i++)
		{
			$level = "Level$i";
			
			if($category->$level != null)
			{
				$levels[$j] = $category->$level;
				$j++; 
			}
		}
		
		return $levels;
	}
		
	public function getAllCategory($orderBy = 'DisplayOrder', $order = 'ASC')
	{
		global $db;
		
		$strQuery = "SELECT * FROM Category ORDER BY $orderBy $order";
		
		$query = $db->query( $strQuery );
		
		if ($db->numRows($query) > 0)
		{
			return self::mapItem($db->loadObjectList($query));
		}
		else
		{
			return null;
		}
	}
	
	public function getCategorySlug($category)
	{
		
		
		return 0;
	}
	
	public function getCategoryLevel($category)
	{
		for($i=MAX_LEVEL;$i>=0;$i--)
		{
			$level = "Level$i";
			
			if($category->$level != null)
			{
				return $i;
			}
		}
		
		return 0;
	}
	
	
	
	public function getListIDByCategory($category)
	{
		$levels = array();
		
		for($i=1;$i<=MAX_LEVEL;$i++)
		{
			$level = "Level$i";
			
			if($category->$level != null)
			{
				$levels[$i] = $category->$level; 
			}
		}
		
		return self::getListIDByLevel($levels);
	}
	
	public function getListIDByLevel($levels)
	{
		global $db;

		$list = array();
		
		for($i=sizeof($levels);$i>=1;$i--)
		{
			$cate = self::getLastCategoryByLevels($levels);
			
			if($cate != null)
			{
				$list[$i] = $cate->CategoryID;
			}

			unset($levels[$i]);					
		}
		
		return $list;
	}
	
	public function getListCategoryByLevel($levels)
	{
		global $db;

		$list = array();
		
		for($i=sizeof($levels);$i>=1;$i--)
		{
			$cate = self::getLastCategoryByLevels($levels);
		
			if($cate != null)
			{
				$list[] = $cate;
			}

			unset($levels[$i]);					
		}
		
		return $list;
	}
	
	public function getParentCategory($category)
	{
		global $db;
		
		if(is_object($category))
		{
			$row = $category;
		}
		else
		{
			$sql = "SELECT * FROM Category WHERE CategoryID = $category";
		
			$query = $db->query($sql);
			
			if($db->numRows($query))
			{
				$row = self::mapItem($db->fetchObject($query));
			}
			else
			{
				return null;
			}
		}
		
		$levels = array();
			
		for($i=MAX_LEVEL,$j=0;$i>=1;$i--)
		{
			$level = "Level$i";
			
			if($row->$level != null)
			{
				$j++;	
			}
			
			if($j > 1)
			{
				$levels[$i] = $row->$level;
			}
		}
		
		if(sizeof($levels) == 0)
		{
			return null;
		}
		else
		{
			
		//	$levels = array_reverse($levels);
				
			return self::getListCategoryByLevel($levels);
		}
	}
	
		
	public function getListNameByLevel($levels)
	{
		global $db;

		$list = array();
		
		for($i=sizeof($levels);$i>=1;$i--)
		{
			if($i != 1)
			{
				$cate = self::getLastCategoryByLevels($levels);
				
				if($cate != null)
				{
					$list[] = $cate->Name;
				}
	
				unset($levels[$i]);
			}
							
		}
		
		return $list;
	}
	
	public function getLastCategoryByLevels($levels)
	{
		global $db;
		
		if(sizeof($levels) > 0)
		{
			$whereClauses = array();
			
			for($i=1;$i<=MAX_LEVEL;$i++)
			{
				if($i <= sizeof($levels))
				{
					$whereClauses[] = "Level$i = '{$levels[$i]}'";
				}
				else
				{
					$whereClauses[] = "isnull(Level$i)";
				}
			}
			
			$query = $db->query("SELECT * FROM Category WHERE ".implode(' AND ', $whereClauses));
			
			if($db->numRows($query))
			{
				return self::mapItem($db->fetchObject($query));
			}
			else
			{
				return null;
			}
		}
		else
		{
			return null;
		}
	}
	
	public function getAllCategoryPaging($currentPage = 1, $pageSize = 10, $parent = null, &$total, $orderBy = 'DisplayOrder', $order = 'ASC')
	{
		global $db;
		
		$limit = $pageSize * ($currentPage - 1);
		
		try
		{
			$where = '';
			
			if(is_array($parent) && sizeof($parent) > 0)
			{
				$whereClause = array();
				
				foreach($parent as $key => $value)
				{
					$whereClause[] = "Level$key='$value'";	
				}
				
				$length = sizeof($whereClause); 
				
				if($length < MAX_LEVEL-1)
				{
					for($i=$length+1;$i<MAX_LEVEL;$i++)
					{
						$whereClause[] = "!isnull(Level$i)";
					}
				}
				
				$where = " WHERE ".join(' AND ', $whereClause);
			}
			
			$strQuery = "SELECT * FROM `Category` $where";
			
			$total = $db->numRows($db->query($strQuery));
	
			$strQuery .= " ORDER BY $orderBy $order LIMIT $limit, $pageSize";
		
			$query = $db->query ( $strQuery );
			
			if ($total > 0)
			{
				$results = self::mapItem($db->loadObjectList($query));
				
				return $results;
			}
			else
			{
				return null;
			}
		}
		catch (DataBaseException $e)
		{
			$e->processException();
		}
	}
	
	public function getCategoryBySlug($slug, $level = 1)
	{
		global $db;
		
		try
		{
			$whereClause = array();
			
			for($i=1;$i<=MAX_LEVEL;$i++)
			{
				if($i == $level)
				{
					$whereClause[] = "Level$i = '$slug'";
				}
				else if($i > $level)
				{
					$whereClause[] = "isnull(Level$i)";
				}
			}
			
			$strQuery = "SELECT * FROM Category WHERE ".join(' AND ', $whereClause);
   
        
			$query = $db->query ( $strQuery );
			
			if ($db->numRows ( $query ) > 0)
			{
				
				$row = $db->fetchObject( $query );
				
				return self::mapItem($row);
				
			}
			else
			{
				return null;
			}
			
		}
		catch (DataException $e)
		{
			$e->processException();
		}
	}

	
	public function getCategory($CategoryID)
	{
		global $db;
		
		try
		{
			$strQuery = "SELECT * FROM Category WHERE CategoryID = $CategoryID";
			
			$query = $db->query ( $strQuery );
			
			if ($db->numRows ( $query ) > 0)
			{
				
				$row = self::mapItem($db->fetchObject( $query ));
				
				return $row;
				
			}
			else
			{
				return null;
			}
			
		}
		catch (DataException $e)
		{
			$e->processException();
		}
	}
    
    public function updateName($slug, $name, $level = 1)
    {
        global $db;
        
        $category = self::getCategoryBySlug($slug, $level);
        
        if($category != null)
        {
            $newSlug = sanitize_title($name);
            
            $db->query("UPDATE #__Category SET Level$level='$newSlug', Name = '$name', Description = '$name', MetaDescription = '$name', MetaKeywords = '$name' WHERE CategoryID = $category->CategoryID");
        }
    }
    
    public function addRoot()
    {
        global $db;
        
        $this->_image = $this->_image != null ? $this->_image : 'images/noimage.png';
        
    	$strQuery = "INSERT INTO `Category` (`Level1`, `Name`, `Description`, `Image`, `MetaDescription`, `MetaKeywords`, `DisplayOrder`, `Featured`, `FeaturedOn`, `CreatedOn` , `UpdatedOn`, `DisplayType`) VALUES ('$this->_level1', '$this->_name', '$this->_description', '$this->_image', '$this->_metaDescription', '$this->_metaKeywords', $this->_displayOrder, '$this->_featured', now(), now(), now(), '$this->_displayType')";
		
		$db->query ( $strQuery );
        
        return $db->getID();
    }
	
	public function add()
	{
		global $db;
		
		try
		{
			$this->_image = $this->_image != null ? $this->_image : 'images/noimage.png';
	
			$strQuery = "INSERT INTO `Category` (`Name`, `Description`, `Image`, `MetaDescription`, `MetaKeywords`, `DisplayOrder`, `Featured`, `FeaturedOn`, `CreatedOn` , `UpdatedOn`) VALUES ('$this->_name', '$this->_description', '$this->_image', '$this->_metaDescription', '$this->_metaKeywords', $this->_displayOrder, '$this->_featured', now(), now(), now())";
			
			$db->query ( $strQuery );
			
			$categoryID = $db->getID();
			
			$category = $this->getCategory($categoryID);
            
            if($this->_parent != 0)
            {
		
    			$parent = Category::getCategory($this->_parent);
    				
    			$parentLevel = Category::getCategoryLevel($parent);
    				
    			if($parentLevel == 1)
    			{
    				$parentCategories = array($parent);
    			}
    			else
    			{
    			 
    				$parentCategories = Category::getParentCategory($parent);
    				
    				$parentCategories = array_reverse($parentCategories);
    				
    				array_push($parentCategories, $parent);
                    
    			}
    			
    			$newLevels = Category::getCategoryLevelsFromCategoryArr($parentCategories);		
    			
    			$newCategoryLevel = Category::getCategoryLevel($parentCategories[sizeof($parentCategories)-1])+1;
    			
    			$slug = sanitize_title($this->_name);
    			
    			$newSlug = $this->makeUniqueSlug($slug, $newCategoryLevel, $categoryID);
    			
    			$newLevels[sizeof($newLevels)+1] = $newSlug;
    			
    			$this->updateCategoryLevel($category, $newLevels);
            }
            else
            {
                $slug = sanitize_title($this->_name);
                
                $this->updateCategoryLevel($category, array(1 => $slug));
            }
			
			return $categoryID;
            
			
		}
		catch (DataException $e)
		{
			$e->processException();
		}
	
	}
	
	public function delete()
	{
		global $db;
		
		try
		{
			$category = Category::getCategory($this->_categoryID);
			
			if($category != null)
			{
				$categoryLevel = $this->getCategoryLevel($category);
				
				$level = "Level$categoryLevel"; 
				
				$db->query("DELETE FROM #__Category WHERE  $level = '".$category->$level."'");
				
				$db->query("DELETE p, n FROM #__Post p INNER JOIN #__News n ON p.PostID = n.PostID WHERE p.Category$level = '".$category->CategoryID."'");
				
				if($category->Image != 'images/noimage.png')
				{
					unlink(ROOT_PATH.$category->Image);
				}
			}

		}
		catch (DataException $e)
		{
			$e->processException();
		}
	}
	
	public function isExistSlug($slug, $categoryLevel, $categoryID)
	{
		global $db;
		
		$query = $db->query("SELECT Count(*) AS Count FROM Category WHERE Level$categoryLevel = '$slug' AND CategoryID != $categoryID");
        
        
		
		$row = $db->fetchObject($query);
        //var_dump($row);
        //die();
		
		if($row->Count > 0)
		{
			return true;
		}
		else
		{
			return false;
		}
	}
	
	public function makeUniqueSlug($slug, $categoryLevel, $categoryID)
	{
		global $db;
		
		if(!$this->isExistSlug($slug, $categoryLevel, $categoryID))
		{
			return $slug;
		}
		
		$query = $db->query("SELECT Level$categoryLevel FROM Category WHERE Level$categoryLevel Like '$slug-%' AND Level$categoryLevel != '$slug' ORDER BY Level$categoryLevel ASC");
		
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
	
	public function equalCurrentSlug($slug, $categoryLevel)
	{
		global $db;
		
		$category = $this->getCategory($this->_categoryID);
		
		$level = "Level$categoryLevel";
		
		if($category->$level == $slug)
		{
			return true;
		}
		else
		{
			return false;
		}
	}
	
	public function updateCategoryLevel($category, $levels, $levelOffset = 0)
	{
		global $db;
		
		if($levelOffset != 0)
		{
			for($i=$levelOffset+1,$j=sizeof($levels)+1;$i<=MAX_LEVEL;$i++)
			{
				$level = "Level$i";
				
				if($category->$level != null)
				{
					$levels[$j] = $category->$level;
				}  
			}
		}
      
		
		$updateFields = array();
		
		$levelLength = sizeof($levels);
		
		for($i=1;$i<=$levelLength;$i++)
		{
			$updateFields[] = "Level$i = '{$levels[$i]}'";
		}
		
		for(;$i<=MAX_LEVEL;$i++)
		{
			$updateFields[] = "Level$i = null";
		}
	
		$db->query("UPDATE Category SET ".join(',', $updateFields)." WHERE CategoryID = ".$category->CategoryID);	
		
		return $levels;
	}
	
	public function getCategoryIDsFromCategoryArr($categories)
	{
		$i = 1;
		
		$IDs = array();
        
		if($categories != null)
        {
    		foreach($categories as $category)
    		{
    			$IDs[$i] = $category->CategoryID;
                
    			$i++;
    		}
            
            return $IDs;
		}
        else
        {
            return null;
        }
		
	}
	
	public function getCategoryLevelsFromCategoryArr($categories)
	{
		$i = 1;
		
		$levels = array();
		
		foreach($categories as $category)
		{
			$level = self::getCategoryLevel($category);
			$levelField = "Level$level";
            
			$levels[$i] = $category->$levelField;
			$i++;
		}
		
		return $levels;
	}
	
	public function update()
	{
		global $db;
		
		try
		{
			$updateFields = array();
			
			$category = $this->getCategory($this->_categoryID);
		
			$currentCategoryLevel = $this->getCategoryLevel($category);
			
			$parentLevel = $currentCategoryLevel-1;
			
			$changeLevel = false;
            
      
			
			if($this->_parent != 0)
			{
				$parent = Category::getCategory($this->_parent);
				
				$parentLevel = Category::getCategoryLevel($parent);
				
				$parentLevelField = "Level$parentLevel";
				
				if($parent->$parentLevelField != $category->$parentLevelField || $this->_name != $category->Name)
				{
					if($parentLevel == 1)
					{
						$parentCategories = array($parent);
					}
					else
					{
						$parentCategories = Category::getParentCategory($parent);
						
						$parentCategories = array_reverse($parentCategories);
						
						array_push($parentCategories, $parent);
					}
					
					$newLevels = Category::getCategoryLevelsFromCategoryArr($parentCategories);		
					
					$newCategoryLevel = Category::getCategoryLevel($parentCategories[sizeof($parentCategories)-1])+1;
					
					$newSlug = sanitize_title($this->_name);
                    
                    if(!$this->equalCurrentSlug($newSlug, $newCategoryLevel))
                    {
                        $newSlug = $this->makeUniqueSlug($newSlug, $newCategoryLevel, $category->CategoryID);
                            
                    }
					
					$newLevels[sizeof($newLevels)+1] = $newSlug;
					
					$currentCategorylevels = Category::getListLevelByCategory($category);
				
					$currentChildCategories = Category::getChildCategory($currentCategorylevels);
					
                    
					$this->updateCategoryLevel($category, $newLevels);
					
					$newIDs = Category::getCategoryIDsFromCategoryArr($parentCategories);
					
					$newIDs[sizeof($newIDs)+1] = $category->CategoryID;
					
					if($currentChildCategories != null)
					{
						foreach($currentChildCategories as $currentChildCategory)
							$levels = $this->updateCategoryLevel($currentChildCategory, $newLevels, $currentCategoryLevel);				
					}
					
					Post::updateCategoryInfo($category->CategoryID, $currentCategoryLevel, $newIDs, $newLevels);
					
					$changeLevel = true;
				}
			}
            else
            {
                $newSlug = sanitize_title($this->_name);
                
                $newLevels = array(1 => $newSlug);
                
                $this->updateCategoryLevel($category, $newLevels);
                
                $currentCategorylevels = Category::getListLevelByCategory($category);
				
				$currentChildCategories = Category::getChildCategory($currentCategorylevels);
                
            	if($currentChildCategories != null)
				{
					foreach($currentChildCategories as $currentChildCategory)
						$levels = $this->updateCategoryLevel($currentChildCategory, $newLevels, $currentCategoryLevel);				
				}
                
                $newIDs = array(1 => $category->CategoryID);
                
                Post::updateCategoryInfo($category->CategoryID, $currentCategoryLevel, $newIDs, $newLevels);
            }
			
			if(!$changeLevel)
			{
                $slug = sanitize_title($this->_name);
                 
				if(!$this->equalCurrentSlug($slug, $currentCategoryLevel))
				{    
                       
                    $slug = $this->makeUniqueSlug($slug, $currentCategoryLevel, $category->CategoryID);
                    
					$updateFields[] = "Level$currentCategoryLevel = '$slug'";
                    
					$parentCategories = Category::getParentCategory($category->CategoryID);
					
					$parentCategories = array_reverse($parentCategories);
						
                    $newLevels = Category::getCategoryLevelsFromCategoryArr($parentCategories);
                    
                    $newLevels[sizeof($newLevels)+1] = $slug;
                   
                    Post::updateCategoryInfo($category->CategoryID, $currentCategoryLevel, null, $newLevels);
                    
                    $levelField = "Level$currentCategoryLevel";
                    
                    $db->query("UPDATE #__Category SET $levelField = '$slug' WHERE $levelField = '{$category->$levelField}'");
                		
				}
			}
		
			
			if($this->_image != null)
			{
				$updateFields[] = "Image = '$this->_image'";
			}
			
			$updateFields[] = "Name = '$this->_name'";
			$updateFields[] = "Description = '$this->_description'";
			$updateFields[] = "MetaDescription = '$this->_metaDescription'";
			$updateFields[] = "MetaKeywords = '$this->_metaKeywords'";
			$updateFields[] = "DisplayOrder = $this->_displayOrder";
			$updateFields[] = "UpdatedOn = now()";
			$updateFields[] = "Featured = '$this->_featured'";
           
	
			$db->query ("UPDATE Category SET ".join(',', $updateFields)." WHERE CategoryID = $this->_categoryID");
		}
		catch (DataException $e )
		{
			$e->processException();
		}
	}
	
	public function makeSEOUrl($cate, $withoutBaseURL = false)
	{
		$levels = array();
		
		for($i=1;$i<=MAX_LEVEL;$i++)
		{
			$levelProperty = "Level$i";
			$levels[] = $cate->$levelProperty;
		}
		
		return Url::getSEOUrl($levels, '', $withoutBaseURL);
	}
	
	public function getCategoryPaging($root = '')
	{
		global $db;
	}
	
	public function getFeaturedCategoryPaging(&$total, $current, $pageSize = 10, $orderBy = 'DisplayOrder', $order = 'ASC', $root = 'san-pham')
	{
		global $db;
		
		$limit = $pageSize * ($currentPage - 1);
		
		try
		{
			$strQuery = "SELECT * FROM `Category` WHERE Level1 = '$root' AND isnull(Level3) AND Featured = 1";
			
			$total = $db->numRows($db->query($strQuery));	
		
			$query = $db->query($strQuery." ORDER BY $orderBy $order LIMIT $limit, $pageSize");
			
			if($db->numRows($query) > 0)
			{
				return self::mapItem($db->loadObjectList($query));
			}
			else
			{
				return null;
			}
		}
		catch(DatabaseException $e)
		{
			$e->processException();
		}
	}
	
	public function getChildCategory($levels)
	{
		global $db;
		
		$lengthLevel = sizeof($levels); 
		
		if($lengthLevel == MAX_LEVEL) return null;
		
		$offset = isset($levels[0]) ? 0 : 1;
		
		$whereClause = array();
		
		for($i=$offset,$j=1;$i<$lengthLevel+$offset;$i++,$j++)
			$whereClause[] = "Level$j= '".$levels[$i]."'";
			
			
		$whereClause[] = "!isnull(Level$j)";
			
			
		$sql = "SELECT * FROM Category WHERE ".join(' AND ', $whereClause);
		
		$query = $db->query($sql);
		
		if($db->numRows($query) > 0)
		{
			return self::mapItem($db->loadObjectList($query));
		}
		else
		{
			return null;
		}
	}
	
	public function getCategoriesByParent($levels, &$total, $current = 1, $pageSize = 10, $orderBy = 'DisplayOrder', $order = 'ASC')
	{
		global $db;
		
		
		$currentLevelNumber = count($levels)+1;
		
		$whereClause = array();
				
		for($i=1;$i<=MAX_LEVEL;$i++)
		{	
			if($i < $currentLevelNumber)
			{
				$whereClause[] = "Level$i = '".$levels[$i]."'"; 	
			}
			else if($currentLevelNumber == $i)
			{
				$whereClause[] = "!isnull(Level$i)";
			}
			else
			{
				$whereClause[] = "isnull(Level$i)";
			}
		}
		
		try
		{
			
			$limit = $pageSize * ($current - 1);
			
			$strQuery = "SELECT * FROM `Category` WHERE ".implode(" AND ", $whereClause);
			
			$total = $db->numRows($db->query($strQuery));			
			
			$query = $db->query($strQuery." ORDER BY $orderBy $order LIMIT $limit, $pageSize");
			
			if($total > 0)
			{
				return self::mapItem($db->loadObjectList($query));
			}
			else
			{
				return null;
			}
		}
		catch(DatabaseException $e)
		{
			$e->processException();
		}
	}
	
	
	public function getCategoryTree($levels = array(), $level = 1)
	{
		global $db;
        
        if(sizeof($levels) == 0)
        {
            $query = $db->query("SELECT * FROM `Category` WHERE !isnull(Level1) AND isnull(Level2) AND isnull(Level3) ORDER BY DisplayOrder");
    		
			if($db->numRows($query) > 0)
			{
				$tree = array();
				
				$cates = $db->loadObjectList($query);
                
                $i = 0;
                
                foreach($cates as $cate)
                {
                	$cateUrl = BASE_URL."$cate->Level1/";
					
					$tree[$i]['url'] = $cateUrl;
					$tree[$i]['name'] = $cate->Name;
					$tree[$i]['description'] = $cate->Description;
					$tree[$i]['id'] = $cate->CategoryID;
                    $tree[$i]['slug'] = $cate->Level1;
                        
                    $tree[$i]['child'] = self::getCategoryTree(array($cate->Level1));
                    
                    $i++;
                }
                
                return $tree;
            }
            else
            {
                return null;
            }
        }
        else
        {
		
    		$currentLevelNumber = count($levels)+1;
    		
    		$levelProperty = "Level".($currentLevelNumber);
    		
    		$whereClause = array();
    				
    		for($i=1;$i<=MAX_LEVEL;$i++)
    		{	
    			if($i < $currentLevelNumber)
    			{
    				$whereClause[] = "Level$i = '".$levels[$i-1]."'"; 	
    			}
    			else if($currentLevelNumber == $i)
    			{
    				$whereClause[] = "!isnull(Level$i)";
    			}
    			else
    			{
    				$whereClause[] = "isnull(Level$i)";
    			}
    		}
    		
    		try
    		{			
    			$query = $db->query("SELECT * FROM `Category` WHERE ".implode(" AND ", $whereClause)." ORDER BY DisplayOrder");
    		
    			
    			if($db->numRows($query) > 0)
    			{
    				$tree = array();
    				
    				$i = 0;
    				
    				$cates = $db->loadObjectList($query);
    	
    				foreach($cates as $cate)
    				{
    					$cateLevels = $levels;
    									
    					$cateLevels[] = $cate->$levelProperty;
    									
    					$cateUrl = Url::getSEOUrl($cateLevels);
    					
    					$tree[$i]['url'] = $cateUrl;
    					$tree[$i]['name'] = $cate->Name;
    					$tree[$i]['description'] = $cate->Description;
    					$tree[$i]['id'] = $cate->CategoryID;
                        $tree[$i]['slug'] = $cate->Level3;
                        $tree[$i]['level2'] = $cate->Level2;
                        $tree[$i]['level1'] = $cate->Level1;
    					 
    					if($currentLevelNumber != MAX_LEVEL)
    						$tree[$i]['child'] = self::getCategoryTree($cateLevels);
    					
    					$i++;							
    				}
    				
    				return $tree;
    			}
    			else
    			{
    				return "";
    			}
    		}
    		catch(DatabaseException $e)
    		{
    			$e->processException();
                
                return "";
    		}
      }
	}
}

?>