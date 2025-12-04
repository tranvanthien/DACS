<?php

/**
 * @author dinhhien
 * @copyright 2011
 */

class Photo
{
    private $_photoID;
    private $_albumID;
    private $_name;
    private $_description;
    private $_image;
    
    public function Photo($photoID = '')
    {
        $this->_photoID = $photoID;
    }
    
    public function set($albumID, $name, $description, $image)
    {
        $this->_albumID = $albumID;
        $this->_name = $name;
        $this->_description = $description;
        $this->_image = $image;
    }
    
    public function update()
    {
        global $db;

        $db->query("UPDATE #__Photo SET AlbumID = $this->_albumID, Name = '$this->_name', Description = '$this->_description', Image = '$this->_image'");
    }

    public function updatePhoto()
    {
        global $db;

        $db->query("UPDATE #__Photo SET AlbumID = $this->_albumID, Name = '$this->_name', Description = '$this->_description', Image = '$this->_image' WHERE PhotoID = $this->_photoID");
    }


    public function add()
    {
        global $db;

        $currentTime = date('Y-m-d H:i:s');

        $db->query("INSERT INTO #__Photo (AlbumID, Name, Description, Image, CreatedOn) VALUES ($this->_albumID, '$this->_name', '$this->_description', '$this->_image', '$currentTime')");

        return $db->getID();
    }
    
    public function delete()
    {
        global $db;
        
        $db->query("DELETE FROM #__Photo WHERE PhotoID = $this->_photoID");
    
    }
    
    public function getRandomPhotos($size = 1)
    {
        global $db;

		
		$sql = "SELECT * FROM `#__Photo` p
				ORDER BY RAND()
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
    
    
    
    public function getLatestPhoto($size = 7)
	{
		global $db;

		
		$sql = "SELECT * FROM `#__Photo` p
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
    
    public function getPhotoPaging($current, &$total, $pageSize, $orderBy = 'CreatedOn', $order = 'DESC')
    {
        
        global $db;
    
		$limit = $pageSize * ($current - 1);
		
		$sql = "SELECT * FROM `#__Photo` p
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
    
    public function getPhotoByAlbum($albumID, $size = 10)
    {
        global $db;
                
        $sql = "SELECT * FROM `#__Photo` p
				WHERE p.AlbumID = '$albumID'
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
    
    public function getPhotoByAlbumPaging($albumID, $current, &$total, $pageSize, $orderBy = 'CreatedOn', $order = 'DESC')
    {
        global $db;
    
		$limit = $pageSize * ($current - 1);
		
		$sql = "SELECT * FROM `#__Photo` p
				WHERE p.AlbumID = '$albumID'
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
    
    public function getPhotoByID($photoID)
    {
        global $db;
		
		
		$sql = "SELECT * FROM `#__Photo` p
				WHERE p.PhotoID = $photoID";
				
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
    
    public function mapItem($results)
	{
		if(is_array($results))
		{
			foreach($results as $key=>$value)
			{
				$results[$key]->Url = BASE_URL.str_replace('[slug]', $value->Slug, $value->URLFriendly);
                $results[$key]->ImagePath = $value->Image;
				$results[$key]->Image = BASE_URL.$value->Image;
			}
		}
		else if(is_object($results))
		{
			$results->Url = BASE_URL.str_replace('[slug]', $results->Slug, $results->URLFriendly);
            $results->ImagePath = $results->Image;
			$results->Image = BASE_URL.$results->Image;
		}
		
		return $results;
	}
}

?>