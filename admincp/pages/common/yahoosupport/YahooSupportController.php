<?php

/**
 * @author dinhhien
 * @copyright 2011
 */

class YahooSupportController extends PageController
{
    public function YahooSupportController()
    {
        global $page;
        
        parent::__construct();
        
        $this->setDefaultTask('showForm');
        $this->registerTask('save', 'save');
        
        $page->setParameter('pageName', 'Yahoo Support');
    }
    
    public function loadModels()
    {
        try
		{
			import(ROOT_PATH.'/modules/common/yahoosupport/models/YahooSupport.php');
		}
		catch(ImportException $e)
		{
			$e->processException();
		}    
    }   
     
    public function showForm()
    {
        $this->assignData('list', YahooSupport::getAll());
    }
    
    public function save()
    {
        $list = YahooSupport::getAll();
        
        if($list != null)
        {
            $updateSuccess = true;
            
            foreach($list as $item)
            {
                $YM = getInput('YM_'.$item->SupportID);
                $fullName = getInput('FullName_'.$item->SupportID);
                $phone = getInput('Phone_'.$item->SupportID);
                $message = getInput('Message_'.$item->SupportID);
                
                if($YM != '' && $fullName != '' && $phone != '')
                {
                    $ys = new YahooSupport($item->SupportID);
                    $ys->set($YM, $fullName, $phone, $message);
                    $ys->update();
                }
                else
                {
                    $this->setMessage(array('Bạn phải nhập đầy đủ thông tin Y!M, tên, số điện thoại!', 'error'));
                    $updateSuccess = false;
                }
            }
            
            if($updateSuccess)
            {
               $this->setMessage(array('Cập nhật thông tin thành công!', 'success'));
            }
        }
        else
        {
            $this->setMessage(array('Chưa có bản ghi nào trong bảng YahooSupport!', 'error'));
        }
        
        $this->setRedirect('yahoo-support/');
    }
}

?>