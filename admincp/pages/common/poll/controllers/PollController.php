<?php

/**
 * @author 
 * @copyright 2011
 */

class PollController extends PageController
{
	private $_pageSize = 10;
	
	public function PollController()
	{
		global $page;
		
		$page->setParameter('pageName', 'Bầu chọn');
		
		parent::__construct();
		
		$this->setDefaultTask('showList');
		$this->registerTask('edit', 'showForm');
		$this->registerTask('save', 'save');		
	}
	
	public function loadModels()
	{
		try
		{
			import(ROOT_PATH.'/modules/common/vote/models/Vote.php');
		}
		catch(ImportException $e)
		{
			$e->processException();
		}
	}
	
	public function showList()
	{
		global $page;
		
		
        $this->assignData('list', Vote::getAllVote());
        		
		$this->setView('ListPoll');
 	}
	
	public function showForm()
	{
		$voteID = getInt('itemId', 0);
		
		$vote = Vote::getVote($voteID);
		
		if($vote != null)
		{
			$this->assignData('item', $vote);
		}
		else
		{
			// Tạo object rỗng cho form thêm mới
			$emptyVote = new stdClass();
			$emptyVote->VoteID = 0;
			$emptyVote->Name = '';
			$emptyVote->Content = '';
			$emptyVote->Status = 'Open';
			$emptyVote->Position = 1;
			$emptyVote->choices = array();
			
			$this->assignData('item', $emptyVote);
		}
		
		$this->setView('PollDetail');
	}

	public function save()
	{
		global $page, $db;
		
		$voteID = getInt('itemId');
		$name = getInput('Name');
        $content = getInput('Content');
        $choiceContent = getInput('ChoiceContent');
        $status = getInput('Status');
		$position = getInt('Position', 1);
	
		if($name != '' && $content != '' && $choiceContent != '' && $status != '')
		{
			
			if($voteID != 0)
			{		
				$item = new Vote($voteID);
				
				$item->set($name, $content, $choiceContent, $status, $position);
				
				$item->update();	
				
                $this->setMessage(array("Cuộc bầu chọn #$voteID đã được cập nhật!", 'success'));
			}
			else
			{
				$item = new Vote(0);
				
				$item->set($name, $content, $choiceContent, $status, $position);
				
				$item->add();
				
				// Lấy ID vừa insert
				$voteID = $db->insertId();
				
                $this->setMessage(array("Cuộc bầu chọn mới đã được tạo!", 'success'));
			}
		}
        else
        {
            $this->setMessage(array('Bạn phải nhập đầy đủ thông tin!', 'error'));
        }
		
		$this->setView('PollDetail');
		
		$this->setRedirect($page->getLevel(1)."/pagepolltask-edit/$voteID/");
	}
}

?>