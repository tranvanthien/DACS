<?php

/**
 * @author 
 * @copyright 2011
 */

class YahooSupport
{
    private $_supportID;
    private $_YM;
    private $_fullName;
    private $_phone;
    private $_message;
    
    public function YahooSupport($supportID)
    {
        $this->_supportID = $supportID;    
    }
    
    public function set($YM, $fullName, $phone, $message)
    {
        $this->_YM = $YM;
        $this->_fullName = $fullName;
        $this->_phone = $phone;
        $this->_message = $message;
    }
    
	public function getAll()
	{
		global $db;
		
		$query = $db->query("SELECT * FROM `#__YahooSupport`");
		
		if($db->numRows($query) > 0)
		{
			return $db->loadObjectList($query);
		}
		else
		{
			return null;
		}
	}
    
    public function add()
    {
        global $db;
        
        $db->query("INSERT INTO #__YahooSupport (YM, FullName, Phone, Message, CreatedOn, UpdatedOn) VALUES ('$this->_YM', '$this->_fullName', '$this->_phone', '$this->_message', now(), now())");
    }
    
    public function update()
    {
        global $db;
        
        $db->query("UPDATE #__YahooSupport SET YM = '$this->_YM', FullName = '$this->_fullName', Phone = '$this->_phone', Message = '$this->_message', UpdatedOn = now() WHERE SupportID = $this->_supportID");
    }
    
    public function delete()
    {
        global $db;
        
        $db->query("DELETE FROM #__YahooSupport WHERE SupportID = $this->_supportID");
    }
}

?>