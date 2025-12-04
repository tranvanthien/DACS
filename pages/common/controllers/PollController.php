<?php

/**
 * @author dinhhien
 * @copyright 2011
 */

class PollController extends PageController
{
    private $message;
    
    public function PollController()
    {
        parent::__construct();
        
        import("modules/common/vote/models/Vote.php");
        
        $this->setDefaultTask('run');   
    }
    
    public function run()
    {
        global $page;
        
        $task = getInput('task');
        $voteID = getInput('voteID');
        $choice = getInput('choice');
        
        switch($task)
        {
            case 'vote':
                $this->vote($voteID, $choice);
            break;
            case 'view-result':
            break;
        }
        
        $this->assignData('vote', Vote::getVote($voteID));
        $this->assignData('message', $this->message);
        $page->enableAjax();
    }
    
    public function vote($voteID, $choice)
    {
          
          if(Cookie::get("Vote".$voteID) != '')
          {
                $this->message = '<span style="color:red;">Bạn đã bầu chọn rồi!</span>';            
          }
          else
          {
                Vote::doVote($voteID, $choice);
                
                $this->message = 'Cảm ơn bạn đã tham gia khảo sát của chúng tôi.';
                
                Cookie::set("Vote".$voteID, "voted", 3600*24*10);
          }
    }
}

?>