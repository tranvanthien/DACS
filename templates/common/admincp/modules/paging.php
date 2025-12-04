

<!-- PHAN TRANG -->
<?php if($visible):?>
					<div class="clearfix" style="text-align:center; margin-left:180px;">
					
						
						<div class="name_text" style="float:left; padding-top:2px; margin-right:5px;">Trang:</div>
						
						
						<ul class="list_page">
							
							<?php if($firstButtonEnable):?>
							<li class="non_page_"><a href="<?php echo $firstPage;?>">Đầu</a></li>
							<?php endif;?>
							<?php if($prevButtonEnable):?>
							<li class="non_page_"><a href="<?php echo $prevPage;?>">Trước</a></li>
							<?php endif;?>
							
							<?php if($prevDotButtonEnable):?>
							<li class="non_page_"><a href="<?php echo $prevDotPage;?>">.</a></li>
							<?php endif;?>
							
							
							<?php for($i=$start;$i<=$end;$i++):?>
							<?php if($currentPage == $i):?>
							<li class="current_page"><a><?php echo $i;?></a></li>
							<?php else:?>
							<li class="non_page"><a href="<?php echo $pageUrl.'trang-'.$i;?>/"><?php echo $i;?></a></li>
							<?php endif;?>
							<?php endfor;?>
							
							
							<?php if($nextDotButtonEnable):?>
							<li class ="dot">. .</li>
							<?php endif;?>
							
							<?php if($nextButtonEnable):?>
							<li class="non_page_"><a href="<?php echo $nextPage;?>">Sau</a></li>
							<?php endif;?>
							<?php if($lastButtonEnable):?>
							<li class="non_page_"><a href="<?php echo $lastPage;?>">Cuối</a></li>
							<?php endif;?>
						</ul>
					</div>
					<br />
<?php endif;?>					