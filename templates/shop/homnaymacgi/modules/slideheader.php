<div id="" class="jcarousel-skin-tango floatl">	
							<ul class="slide_header"> 
<?php if($latestProducts != null):?>
<?php foreach($latestProducts as $product):?>
<li><a href="<?php echo $product->Url;?>"title="<?php echo $product->Name;?>"><img src="<?php echo $product->Image;?>" width="80" height="44" alt="<?php echo $product->Name;?>" /><a></li> 
<?php endforeach;?>
<?php endif;?>

								
							
							</ul> 							
						</div>