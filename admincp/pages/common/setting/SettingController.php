<?php

/**
 * @author dinhhien
 * @copyright 2011
 */

class SettingController extends PageController
{
    public function SettingController()
    {
        global $page;
        
        parent::__construct();
        
        $this->setDefaultTask('showForm');
        $this->registerTask('save', 'save');
        
        $page->setParameter('pageName', 'Thiết đặt chung');
    }
    
    public function showForm()
    {
        global $db;
        
        $query = $db->query("SELECT * FROM #__Site");
        
        if($db->numRows($query) > 0)
        {
            $site = $db->fetchObject($query);
            
            $this->assignData('item', $site);
        }
    }
    
    public function save()
    {
        global $db;
        
        $metaDescription = getInput('MetaDescription');
        $metaKeywords = getInput('MetaKeywords');
        $metaAbstract = getInput('MetaAbstract');
        $title = getInput('Title');
        
        if($metaDescription != '' && $metaKeywords != '' && $metaAbstract != '' && $title != '')
        {
            $db->query("UPDATE #__Site SET Title = '$title', MetaDescription = '$metaDescription', MetaKeywords = '$metaKeywords', MetaAbstract = '$metaAbstract' WHERE SiteID = 1");
            
            $this->setMessage(array('Cập nhật thông tin thành công!', 'success'));
        }
        else
        {
            $this->setMessage(array('Bạn cần nhập đầy đủ thông tin!', 'error'));
        }
        
        $this->setRedirect('thiet-dat/');
    }
}

?>