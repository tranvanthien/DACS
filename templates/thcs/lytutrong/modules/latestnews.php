<!-- NAV SUC KHOE -->

<br/>
<div class="cu nav_left_top1">
<div>
Meï vaø beù
</div>
</div>
<div class="nav_left_middle1">


<div id="news-scroll">
<ul class="navigation_img">
<?php if($MomAndChildrenNews != null):?>
<?php foreach($MomAndChildrenNews as $item):?>
<li>									
<div class="clearfix">
<div class="floatl width77">
	<a href="<?php echo $item->Url;?>">
		<img class="width66" src="<?php echo $item->Image;?>" title="<?php echo $item->Name;?>" alt="<?php echo $item->Name;?>" />
	</a>
</div>
<div class="chref1">
	<a href="<?php echo $item->Url;?>">
		<?php echo $item->Name;?>
	</a>
</div>
</div>
</li>
<?php endforeach;?>
<?php else:?>
<li class="no-result">Chưa có tin</li>
<?php endif;?>

</ul>
</div>
</div>
<div class="nav_left_bottom1">							
<img src="<?php echo BASE_URL;?>images/icon-left-suckhoe.png" />
</div>


<!-- NAV THOI TRANG CUA BE -->

<br/>
<div class="cu nav_left_top1">
<div>
Thôøi trang cuûa beù
</div>
</div>
<div class="nav_left_middle1">


<ul class="navigation_img">
<?php if($ChildrenFashionNews != null):?>
<?php foreach($ChildrenFashionNews as $item):?>
<li>									
<div class="clearfix">
<div class="floatl width77">
	<a href="<?php echo $item->Url;?>">
		<img class="width66" src="<?php echo $item->Image;?>" title="<?php echo $item->Name;?>" alt="<?php echo $item->Name;?>" />
	</a>
</div>
<div class="chref1">
	<a href="<?php echo $item->Url;?>">
		<?php echo $item->Name;?>
	</a>
</div>
</div>
</li>
<?php endforeach;?>
<?php else:?>
<li class="no-result">Chưa có tin</li>
<?php endif;?>
</ul>

</div>
<div class="nav_left_bottom1">							
<img class="icon_right"src="<?php echo BASE_URL;?>images/icon-left-thoitrang.png" />
</div>
                        
