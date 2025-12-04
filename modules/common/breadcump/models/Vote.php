<?php

/**
 * @author 
 * @copyright 2011
 */

class Vote
{
	private $_voteID;
	private $_name;
	private $_content;
	private $_startDate;
	private $_endDate;
	private $_publish;
	private $_createdOn;
	private $_updatedOn;
	private $_userID;
	private $_deleted;
	
	private $_choices = array();
	private $_choiceIDs = array();
	private $_totalVote = 0;
	
	public function Vote($id = null)
	{
		if($id != null)
			$this->_voteID = $id;
	}
	
	public function set($name, $content, $startDate, $endDate, $deleted = false)
	{
		$this->_name = $name;
		$this->_content = $content;
		$this->_startDate = $startDate;
		$this->_endDate = $endDate;
		$this->_deleted = $deleted;
	}
	
	public function setUserID($id)
	{
		$this->_userID = $id;
	}
	
	public function addChoice($choice)
	{
		$this->_choices[] = $choice;
	}
	
	public function removeChoice()
	{
		global $db;
		
		$db->query("DELETE FROM `#__Choice` WHERE `VoteID` = $this->_voteID AND `ChoiceID` not in (".implode(', ', $this->_choiceIDs).")");
	}
	
	public function add()
	{
		global $db;
		
		$db->query("INSERT INTO `#__Vote` (`Name`, `Content`, `StartDate`, `EndDate`, `Publish`, `CreatedOn`, `Deleted`, `UserID`) VALUES ('$this->_name', '$this->_content', '$this->_startDate', '$this->_endDate', '$this->_publish', '$this->_createOn', $this->_deleted, $this->_userID))");
		
		
		
		if(sizeof($this->_choices) > 0)
		{
			foreach($this->_choices as $index => $choice)
			{
				$this->addChoiceToDB($choice);
			}
		}			
	}
	
	public function addChoiceToDB($choice)
	{
		global $db;
		
		$db->query("INSERT INTO `#__Choice` (`Content`, `VoteID`) VALUES ('$choice', $this->_voteID)");	
	}
	
	public function updateChoice($id, $content)
	{
		global $db;
		
		$db->query("UPDATE `#__Choice` SET `Content` = '$content' WHERE `ChoiceID` = $id");
	}
	
	public function getChoices($voteID)
	{
		global $db;
		
		$query = $db->query("SELECT * FROM `#__Choice` WHERE VoteID = $this->_voteID");
		
		if($db->numRows($query) > 0)
		{
			return $db->loadObjectList($query);			
		}
		else
		{
			return null;
		}
	}
	
	public function update()
	{
		global $db;
		
		if(sizeof($this->_choices) > 0)
		{
			foreach($this->_choices as $index => $choice)
			{
				if(intval($this->_choiceIDs[$index]) == 0)
				{
					$this->addChoiceToDB($choice);
				}
				else
				{
					$this->updateChoice($this->_choiceIDs[$index], $choice);
				} 		
			}
		}
		
		
		$db->query("UPDATE `#__Vote` SET `Name` = '$this->_name',
									  `Content` = '$this->_content', 
									  `StartDate` = '$this->_startDate',
									  `EndDate` = '$this->_endDate',
									  `Publish` = $this->_publish,
									  `UpdatedOn` = now(),
									  `UserID` = $this->_userID)");
	}
	
	public function delete()
	{
		global $db;
		
		$db->query("UPDATE #__Vote SET publish = 0 WHERE Deleted = 1");
	}
	
	public function unPublish()
	{
		global $db;
		
		$db->query("UPDATE #__Vote SET publish = 0 WHERE VoteID = $this->_voteID");
	}	
	
	public function pulish()
	{
		global $db;
		
		$db->query("UPDATE #__Vote SET publish = 1 WHERE VoteID = $this->_voteID");
	}
	
	public function getTotalVote()
	{
		global $db;
		
		$query = $db->query("SELECT SUM(Count) AS TotalVote FROM `#__Choice` WHERE VoteID = $this->_voteID");
		
		$result = $db->fetchObject($query);
		
		return $result->TotalVote;
	}
	
	
	public function getVote()
	{
		global $db;
		
		try
		{
			$query = $db->query("SELECT * FROM `#__Vote` WHERE VoteID = $this->_voteID");
		}
		catch(DatabaseException $e)
		{
			$e->processException();
	
			return;
		}
		
		$vote = array();
		
		if ($db->numRows ( $query ) > 0)
		{
			$vote = $db->fetchObject($query);
			
			$vote->choices = $this->getChoices($this->_voteID);
			
			return $vote;
		}
		else
		{
			return null; 
		}
		
	}
	
	
	
	public function getAllVotePaging()
	{

	}
	
	public function resetVote()
	{
		global $db;
		
		$db->query("UPDATE `#__Choice` SET Count = 0 WHERE VoteID = $this->_voteID");
	}
}

?>