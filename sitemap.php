<?php

/**
 * @author dinhhien
 * @copyright 2011
 */
ob_start();
require_once('require.php');

try
{
    $db = new MysqlDatabase ( DATABASE_HOST, DATABASE_USER, DATABASE_PASSWD, DATABASE_NAME );
    $db->connect();
    
    $categories = Category::getAllCategory();
    $posts = Post::getAllPost();
    
    $datetimeHome = gmdate ( "Y-m-d\Th:s\Z", time() + $ms );
    $h = "7";
    $hm = $h * 60;
    $ms = $hm * 60;
    
    header("Content-Type: text/xml;charset=UTF-8");
    
    
   	
    
?>
<?php echo '<?xml version="1.0" encoding="UTF-8"?>';echo "\n";?>
<?php echo '<?xml-stylesheet type="text/xsl" href="'.BASE_URL.'sitemap.xsl"?>';?>
<urlset
      xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
      xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
      xsi:schemaLocation="http://www.sitemaps.org/schemas/sitemap/0.9
            http://www.sitemaps.org/schemas/sitemap/0.9/sitemap.xsd">
<url>
  <loc><?php echo BASE_URL;?></loc>
  <lastmod><?php echo $datetimeHome;?></lastmod>
  <changefreq>daily</changefreq>
  <priority>1.00</priority>
</url>
<?php if($categories != null):?>
<?php foreach($categories as $category):
$url = Category::makeSEOUrl($category);
$datetime = gmdate ( "Y-m-d\Th:s\Z", intval ( strtotime($category->UpdatedOn) + $ms ));
?>
<url>
  <loc><?php echo $url;?></loc>
  <lastmod><?php echo $datetime;?></lastmod>
  <changefreq>daily</changefreq>
  <priority>0.8</priority>
</url>
<?php endforeach;?>
<?php endif;?>            

<?php if($posts != null):?>
<?php foreach($posts as $post):
$url = BASE_URL.str_replace('[slug]', $post->Slug, $post->URLFriendly);
$datetime = gmdate ( "Y-m-d\Th:s\Z", intval ( strtotime($post->UpdatedOn) + $ms ));
?>
<url>
  <loc><?php echo $url;?></loc>
  <lastmod><?php echo $datetime;?></lastmod>
  <changefreq>daily</changefreq>
  <priority>0.8</priority>
</url>
<?php endforeach;?>
<?php endif;?>
</urlset>
<?php
ob_end_flush();
}
catch(DatabaseException $e)
{
	$e->processException();
}
?>