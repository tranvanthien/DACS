<?php

/**
 * @author 
 * @copyright 2011
 */

class Vote
{
	private $_voteID;
	private $_content;
    private $_choiseContent;
	private $_createdOn;
	private $_updatedOn;
	private $_userID;
	private $_deleted;
	
	private $_choices = array();
	private $_choiceIDs = array();
	private $_totalVote = 0;
    
    private $name;
    private $content;
    private $choiceContent;
    private $status;
	
	public function Vote($id = null)
	{
		if($id != null)
			$this->_voteID = $id;
	}
    
    public function getAllVote()
    {
        global $db;
			
		$sql = "SELECT * FROM #__Vote ORDER BY VoteID ASC";
				
		$query = $db->query($sql);
		
		if($db->numRows($query) > 0)
		{				
			$results = $db->loadObjectList($query);
			
			return self::mapItems($results);
		}
		else
		{
			return null;
		}   
    }
    
    public function mapItems($results)
    {
        foreach($results as $key=>$value)
		{
			$results[$key] = self::mapItem($value);
			
		}
        
        return $results;
    }
    
    public function set($name, $content, $choiceContent, $status, $position = 1)
	{
		$this->_name = $name;
		$this->_content = $content;
		$this->_choiceContent = $choiceContent;
	    $this->_status = $status;
	    $this->_position = $position;
	}
	
	
	public function update()
	{
		global $db;
		
		$item = self::getVote($this->_voteID);
		
		if($item != null)
		{			
			$position = isset($this->_position) ? $this->_position : 1;
			$db->query("UPDATE #__Vote SET Name = '$this->_name', Content = '$this->_content', ChoiceContent = '$this->_choiceContent', Status = '$this->_status', Position = $position WHERE VoteID = $this->_voteID");
		}
	}
	
	public function add()
	{
		global $db;
		
		$position = isset($this->_position) ? $this->_position : 1;
		$now = date('Y-m-d H:i:s');
		
		$db->query("INSERT INTO #__Vote (Name, Content, ChoiceContent, Status, Position, CreatedOn, UpdatedOn) VALUES ('$this->_name', '$this->_content', '$this->_choiceContent', '$this->_status', $position, '$now', '$now')");
	}
    
    public function mapItem($vote)
    {
     
        $splits = explode("|||", $vote->ChoiceContent);
        
        $vote->choices = array();
        
        foreach($splits as $i => $choice)
        {
            $cSplits = explode("||", $choice);
            
            $vote->choices[$i]->Content = $cSplits[0];
            $vote->choices[$i]->Count = $cSplits[1];
        }
        
     
        if(!is_array($vote->choices))
        {
            return null;
        }
        else
        {
            $totalVote = 0;
             
            foreach($vote->choices as $choice)
            {
                $totalVote += $choice->Count;    
            }
            
            foreach($vote->choices as $key => $choice)
            {
                if($choice->Count != 0)
                {
                    $vote->choices[$key]->Percent = round($choice->Count/$totalVote, 2)*100;
                }
                else
                {
                    $vote->choices[$key]->Percent = 0;
                }
            }
            
            $vote->TotalVote = $totalVote;
        }
        
        return $vote;
    }
    
    public function doVote($voteID, $choice)
    {
        global $db;
        
        $vote = self::getVote($voteID);
        
        $vote->choices[$choice]->Count++;
        
        $vote->ChoiceContent = self::serializeChoice($vote->choices);
        
        $db->query("UPDATE #__Vote SET ChoiceContent = '$vote->ChoiceContent' WHERE VoteID = $voteID");
    }
    
    public function serializeChoice($choices)
    {
        $choiceArr = array();
        
        foreach($choices as $choice)
        {
            $choiceArr[] = $choice->Content."||".$choice->Count;
        }
        
        return join("|||", $choiceArr);
    }
	
	
	public function getVote($id)
	{
		global $db;
		
		try
		{
			$query = $db->query("SELECT * FROM #__Vote WHERE VoteID = $id");
            
		}
		catch(DatabaseException $e)
		{
			$e->processException();
   
			return;
		}
		
		if ($db->numRows ( $query ) > 0)
		{
			$vote = $db->fetchObject($query);
            
			return self::mapItem($vote);
		}
		else
		{
			return null; 
		}
		
	}

}

?>