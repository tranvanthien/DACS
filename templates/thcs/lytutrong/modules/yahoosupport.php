<!-- YAHOO-->
<div class="box style-box">
				<div class="header-bar blue-medium">
					<a href="">Hỗ trợ trực tuyến</a>
				</div>
			
				<div class="content"style="text-align:center;">
                    <br />	
                        <?php if($list != null):?>
                        <?php
                        $total = sizeof($list); 
                        foreach($list as $i => $item):?>
						<div>
							 										 
								<div class="support_name"style="color:#474747;font-weight:600;"><?php echo $item->FullName;?></div>
								
								<div>
									<?php echo $item->YM;?>
								</div>
								<div class="support_phone"style="color:#474747;font-weight:600;"><?php echo $item->Phone;?></div>
							
						</div>
						<?php if($i+1 != $total):?>
						<hr style="width:170px;" /><br />
						<?php endif;?>
						<?php endforeach;?>
                        <?php endif;?>
						
					</div>
                    </div>
					
					
