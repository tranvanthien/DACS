<?php

/**
 * @author 
 * @copyright 2011
 */
 global $boxs, $menu;

class HomePageController extends PageController
{
	public function HomePageController()
	{
		parent::__construct();
		$this->setDefaultTask('run');

	}
    
    public function loadModels()
    {
        import(ROOT_PATH.'/pages/news/models/News.php');
        
    }
	
	public function run()
	{
       // $this->assignData('latestNews', News::getLatestNews('tin-tuc', 7));
      //  $this->assignData('thongbao', News::getLatestNews(array('thong-tin', 'thong-tin-truong'), 6));
    //    $this->assignData('hoatdongkhac', News::getLatestNews(array('thong-tin', 'hoat-dong-doan-the'), 7));
    
        global $page, $boxs, $menu;
        
        
    	   	
	}
}

?>