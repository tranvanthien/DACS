<?php
session_start();
error_reporting(0);
require_once('require.php');

try
{
	$db = new MysqlDatabase ( DATABASE_HOST, DATABASE_USER, DATABASE_PASSWD, DATABASE_NAME );
	
	$db->connect();
    
    //$user = new User(1);

	$page = new PageManager();
	
	$page->setDefaultPage('THCSLyTuTrong.Homepage');
	/*
    //$page->mapPage('tin-tuc',    array('item'     =>  'News.ItemNews',
									   'list'     =>  'News.ListNews'));

   // $page->mapPage('thong-tin',    array('item'   =>  'News.ItemNews',
                                         'list'     =>  'News.ListNews'));
    
   // $page->mapPage('thu-vien-dien-tu',    array('item'     =>  'News.ItemNews',
                                                'list'     =>  'News.ListNews'));
                                               
   // $page->mapPage('goc-hoc-sinh',    array('item'     =>  'News.ItemNews',
                                            'list'     =>  'News.ListNews'));
    
   
                                       
	//$page->mapPage('tim-kiem',       'MamNonHoangLan.Search');
    */
    
    $page->mapPage('danh-sach-cac-truong',    array('item'     =>  'News.ItemNews',
                                            'list'     =>  'PhongGiaoDucSonTra.ListSchool'));
                                            
                                            
    $page->mapPage('album',      array('list'    =>  'Album.ListAlbum',
                                       'item'    =>  'Album.AlbumDetail'));
                                       
    $categories = Category::getAllCategory();
    
    if($categories != null)
    {
        foreach($categories as $cat)
        {
            if($cat->Level1 != '')
            {
                $page->mapPage($cat->Level1,    array('item'     =>  'News.ItemNews',
                                                      'list'     =>  'News.ListNews'));
            }
        }
    }
    
    $page->mapPage('lien-he',       'Common.Contact');
    $page->mapPage('giao-an-dien-tu',    'THCSLyTuTrong.DocumentCategory');

 
    $page->mapPage('tim-kiem',    'Search.Search');
    //$page->mapPage('co-so-vat-chat',    'Common.Content');
    $page->mapPage('thanh-tich',    'Common.Content');
    $page->mapPage('trang-thiet-bi',    'Common.Content');
    $page->mapPage('co-cau-to-chuc',    'Common.Content');
    $page->mapPage('tieu-su-ly-tu-trong',    'Common.Content');
    $page->mapPage('gioi-thieu-truong-thcs-ly-tu-trong',    'Common.Content');
    $page->mapPage('hanh-khuc-ly-tu-trong',    'Common.Content');
    $page->mapPage('gioi-thieu',    'Common.Content');

//    $page->mapPage('to-chuc',    'Common.Content');



    //Modules

	$page->addModule('Common.Menu',         'menu');
    //$page->addModule('THNguyenThaiHoc.Navigation',      'left');
    //$page->addModule('Common.Poll', 'left');
    //$page->addModule('Common.Counter', 'left');

    $page->addModule('Common.Mobilemenu',         'mobilemenu');
    
    //$page->addModule('Common.LatestNews',         'right');
    $page->addModule('THCSLyTuTrong.Right',         'right');
    //$page->addModule('Common.YahooSupport',         'yahoosupport');
    //$page->addModule('Common.Link',         'right');
    
    //$page->addModule('Common.Counter', 'counter');
    $page->mapPage('poll', 'Common.Poll');
	//$page->addModule('Common.Paging',       'paging', array('News.ListNews', 'Tour.ListTour', 'Tour.TourSearch', 'Album.ListAlbum'));
    //$page->addModule('DaLanHuong.Right', 'right');
	
	$page->setTemplate('THCS.LyTuTrong');
	
	$page->execute();
    
    
	
}
catch(DatabaseException $e)
{
	$e->processException();
}


?>