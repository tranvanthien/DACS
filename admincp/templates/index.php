<?php
session_start();

define('ADMINCP', true);

require_once('../require.php');

try
{
	$db = new MysqlDatabase ( DATABASE_HOST, DATABASE_USER, DATABASE_PASSWD, DATABASE_NAME );
	
	$db->connect();
    
    $page = new PageManager();

	$user = new User(1);
    //$user->checkSession();
    
	$page->setDefaultPage('THNguyenVanThoai.Homepage');
	
								  
	$page->mapPage('tai-nguyen-day-hoc',        		'Common.News.News');
	$page->mapPage('tin',             'Common.News.News');
    
    $page->mapPage('album',                 'Common.Album.Album');
    $page->mapPage('photo',                 'Common.Album.Photo');
    $page->mapPage('poll',                  'Common.Poll.Poll');
	$page->mapPage('yahoo-support',  		'Common.YahooSupport.YahooSupport');
	$page->mapPage('trang-tinh',     		'Common.Content.Content');
	$page->mapPage('thiet-dat',     		'Common.Setting.Setting');
    $page->mapPage('thay-doi-mat-khau',     'Common.ChangePassword.ChangePassword');
	$page->mapPage('login',         		'Common.Login.Login');
	
    //hidden
    $page->mapPage('danh-muc', 'Common.Category.Category');
	
	//Modules
	
	$page->addModule('Common.Paging', 'paging', array('Common.News.News', 'Common.Content.Content'));
    $page->addModule('Common.Message', 'message');
	
	
	$page->setTemplate('Common.AdminCP');
	
	$page->execute();
	
}
catch(DatabaseException $e)
{
	$e->processException();
}


?>
