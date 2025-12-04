					
					<!-- NAVIGATION -->
						<div class="navigation_bg">
							<div class="navigation_bg_text">Danh mục sản phẩm</div>
						</div>
						<div class="cat_navigation">
						
							<?php foreach($nav as $cate):?>
						
							<!-- CATEGORY -->
							<div>
								<div><img src="<?php echo BASE_URL;?>images/arrow_flower.png" /><a href="<?php echo $cate['url'];?>" title="<?php echo $cate['description'];?>"><?php echo $cate['name'];?></a></div>
							</div>
							
							<?php if($cate['child'] != ''):?>
							<?php foreach($cate['child'] as $cate):?>
							<div class="sub">
								<div><a href="<?php echo $cate['url'];?>" title="<?php echo $cate['description'];?>"><?php echo $cate['name'];?></a></div>
							</div>
							
							<?php endforeach;?>
							<?php endif;?>
							<?php endforeach;?>
							
						
						</div>
						
						<br/>