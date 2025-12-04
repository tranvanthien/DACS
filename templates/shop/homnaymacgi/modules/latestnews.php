
	
	<!-- TIN TUC -->
						<div class="left_menu_top">
							<div class="left_menu_top_text">Tin Tức</div>
						</div>
						<div class="cat_navigation2">
						
						<?php if($news != null):?>
						
						<?php foreach($news as $item):?>
							<!-- REPEAT -->
							<div class="tin_tuc_parent clearfix">							
								<div class="tin_tuc_child">
									<a href="<?php echo $item->Url;?>">
									<img class="tin_tuc_child_text" src="<?php echo $item->Image;?>" />													 </a>
								</div>	
								<div class="tin_tuc_child2">
									<a href="<?php echo $item->Url;?>"><?php echo $item->Name;?></a>
								</div>
							</div>
						<?php endforeach;?>	
						
						<?php else:?>
						
						<div class="no_item">Chưa có tin</div>
							
					    <?php endif;?>		
							
							
						</div>
						
					<br/>