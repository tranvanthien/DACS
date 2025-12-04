

<!-- PHAN TRANG -->
<?php if($visible):?>
					<div class="clearfix paging" style="text-align:center; margin-left:180px;">
											
						<ul class="list_page">

							
							<?php for($i=$start;$i<=$end;$i++):?>
							<?php if($currentPage == $i):?>
							<li class="current_page"><a><?php echo $i;?></a></li>
							<?php else:?>
							<li class="non_page"><a href="<?php echo $pageUrl.'trang-'.$i;?>/"><?php echo $i;?></a></li>
							<?php endif;?>
							<?php endfor;?>
							
							
							
						
						</ul>
					</div>
					<br />
<?php endif;?>					