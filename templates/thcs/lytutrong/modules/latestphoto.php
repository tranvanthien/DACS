<!-- ALBUM ANH -->
<div class="cu right-top">
<div>Hình aûnh</div>							
<img class="icon_right"src="<?php echo BASE_URL;?>images/icon-right-album.png" />
</div>						
<div class="right-middle">
<div class="clearfix">
<div class="jcarousel-skin-tango">
<ul class="slide_header clearfix" style="list-style-type:none; height:130px; overflow:hidden;">
<?php if($photos != null):?>
<?php foreach($photos as $photo):?>
<li class="highslide-gallery">
<a href="<?php echo $photo->Image;?>" class="highslide" onclick="return hs.expand(this)">
<img class="floatl img_thumb" style="height:115px; width:150px;" src="<?php echo BASE_URL;?>phpThumb/images.php?src=/<?php echo $photo->ImagePath;?>&w=150&h=150&q=100" alt="<?php echo $photo->Name;?>" title="Click vào để xem rõ hơn" />							
</a>
<div class="highslide-caption" style="display:none;"><?php echo $photo->Name;?></div>
</li>
<?php endforeach;?>
<?php else:?>
<li class="no-result">Chưa có photo</li>
<?php endif;?>	
</ul>
</div>
</div>
</div>						
<div class="right-bottom"></div>
<br/>
