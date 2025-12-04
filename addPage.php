<?php
session_start();

require_once('require.php');

try
{
	$db = new MysqlDatabase ( DATABASE_HOST, DATABASE_USER, DATABASE_PASSWD, DATABASE_NAME );
	
	$db->connect();
    
    $user = new User(1);
    
    
    /*-------------code dung add content ---------*/
	
	if(!class_exists('Content'))
    {
        import(ROOT_PATH."pages/common/models/Content.php");
    }
	
	$item = trim($_GET['page']);
	$slug = sanitize_title($item);
	
	$c = new Category();
                $c->set($item, $slug, null, null, 0, $item, $item, $item, 1, null, 0, 'content', 1);
                $categoryID = $c->addRoot();
                
                $content = new Content(null);
                $content->set($item, $item, $categoryID);
                $content->add();
				
				
	/*-------------code dung add content ---------*/

	
}
catch(DatabaseException $e)
{
	$e->processException();
}


?>