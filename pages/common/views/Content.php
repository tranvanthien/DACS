<?php

/**
 * @author 
 * @copyright 2011
 */

class Content extends Post
{
	private $_content;
	private $_contentID;
	
	
	public function Content($contentID)
	{
		$this->_contentID = $contentID;
		$this->_type = 'content';
	}
	
	public function set($content, $name)
	{
		$this->_content = $content;
		$this->_name = $name;
	}
	
	public function update()
	{
		global $db;
		
		$item = self::getContent($this->_contentID);
		
		if($item != null)
		{	
			$db->query("UPDATE #__Content SET Content = '$this->_content' WHERE ContentID = $this->_contentID");
			
			$this->_postID = $item->PostID;
			
			parent::update();
		}
	}
	
	public function getAllContentPaging($current, $pageSize, &$total, $orderBy = 'CreatedOn', $order = 'DESC')
	{
		global $db;
		
		$sql = "SELECT * FROM #__Content c
				INNER JOIN #__Post p ON c.PostID = p.PostID";
		
		$total = $db->numRows($db->query($sql));
		
		$limit = $pageSize * ($current - 1);
		
		if($total > 0)
		{
		
			$sql .= " ORDER BY $orderBy $order
					  LIMIT $limit, $pageSize";
			
			$query = $db->query($sql);
		
			$results = $db->loadObjectList($query);
			
			return $results;
		
		}
		else
		{
			return null;
		}		
	}
	
	public function isExist($id)
	{
		global $db;
		
		$query = $db->query("SELECT * FROM #__Content c
							 INNER JOIN #__Post p ON c.PostID = p.PostID 
							 WHERE ContentID = $id");
		
		if($db->numRows($query) > 0)
		{
			return true;
		}
		else
		{
			return false;
		}
	}
	
	public function getContent($id)
	{
		global $db;
		
		$query = $db->query("SELECT * FROM #__Content c
							 INNER JOIN #__Post p ON c.PostID = p.PostID 
							 WHERE ContentID = $id");
		
		if($db->numRows($query) > 0)
		{
			return $db->fetchObject($query);
		}
		else
		{
			return null;
		}
	}
    
    public function getContentBySlug($slug)
    {
        global $db;
        
        $whereClause = array();
				
		for($i=2;$i<=MAX_LEVEL;$i++)	
			$whereClause[] = "isnull(Level$i)";
		
		$query = $db->query("SELECT p.*,ct.* FROM #__Category c
							 INNER JOIN #__Post p ON c.CategoryID = p.CategoryLevel1
							 INNER JOIN #__Content ct ON ct.PostID = p.PostID
							 WHERE Level1='$slug' AND ".join(' AND ', $whereClause));
                             
                             
		
		if($db->numRows($query) > 0)
		{
		      return $db->fetchObject($query);
        }
        else
        {
              return null;
        }   
    }
}

?>