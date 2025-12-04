<?php

/**
 * @author dinhhien
 * @copyright 2011
 */

class MenuController extends ModuleController
{
    public function MenuController()
    {
        parent::__construct();
        
        $this->setDefaultTask('display');
    }
    
    public function display()
    {
        global $page;
        
        $slug = $page->getLevel(1);

        if($slug == 'tin-tuc')
        {
            $this->assignData('selectNews', 'active ');
        }
        else if($slug == 'gioi-thieu-chung')
        {
            $this->assignData('selectAbout', 'active ');
        }   
        else if($slug == 'album')
        {
            $this->assignData('selectAlbum', 'active ');
        }
        else if($slug == 'lien-he')
        {
            $this->assignData('selectContact', 'active ');
        }
        else if($slug == 'thuc-don-dinh-duong')
        {
            $this->assignData('selectMenu', 'active ');
        }
        
        if($slug == null)
        {
            $this->assignData('selectHomepage', 'active ');
        }
    }
}

?>