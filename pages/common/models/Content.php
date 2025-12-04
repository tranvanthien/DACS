<?php

/**
 * @author 
 * @copyright 2011
 */

class Content extends Post
{
	private $_content;
	private $_contentID;
	private $_cagegory;
	
	public function Content($contentID)
	{
		$this->_contentID = $contentID;
		$this->_type = 'content';
	}
	
	public function set($content, $name, $category = null)
	{
		$this->_content = $content;
		$this->_name = $name;
        $this->_cagegory = $category;  
        
	}
	
	public function update()
	{
		global $db;
		
		$item = self::getContent($this->_contentID);
		
		if($item != null)
		{	
			$db->query("UPDATE Content SET Content = '$this->_content' WHERE ContentID = $this->_contentID");
			
			$this->_postID = $item->PostID;
			
			parent::update();
		}
	}
    
    public function add()
	{
		global $db;
        
        $this->_categoryLevel = array(1 => $this->_cagegory);
		
		$this->_URLFriendly = '[slug]/';
		
		$postID = parent::add();
        
        $db->query("INSERT INTO Content (PostID, Content) VALUES ($postID, '$content')");
	}
    
    
    public function getAllContent()
	{
		global $db;
		
		$sql = "SELECT * FROM Content c
				INNER JOIN Post p ON c.PostID = p.PostID";
		
		$total = $db->numRows($db->query($sql));
	
		if($total > 0)
		{			
			$query = $db->query($sql);
		
			$results = $db->loadObjectList($query);
			
			return $results;
		
		}
		else
		{
			return null;
		}		
	}
	
	public function getAllContentPaging($current, $pageSize, &$total, $orderBy = 'p.CreatedOn', $order = 'DESC')
	{
		global $db;
		
		$sql = "SELECT c.*, p.* FROM Content c
				INNER JOIN Post p ON c.PostID = p.PostID";
		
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
		
		$query = $db->query("SELECT * FROM Content c
							 INNER JOIN Post p ON c.PostID = p.PostID 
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
    
   	public function getContentBySlug($slug)
	{
		global $db;
		
		$query = $db->query("SELECT * FROM Content c
							 INNER JOIN Post p ON c.PostID = p.PostID 
							 WHERE p.Slug = '$slug'");
		
		if($db->numRows($query) > 0)
		{
			return $db->fetchObject($query);
		}
		else
		{
			return null;
		}
	}
	
	public function getContent($id)
	{
		global $db;
		
		$query = $db->query("SELECT * FROM Content c
							 INNER JOIN Post p ON c.PostID = p.PostID 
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
}

?>