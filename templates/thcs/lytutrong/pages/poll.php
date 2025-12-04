				
				<div class="clearfix" style="width:566px; min-height:200px; padding:10px 10px 20px 10px;background: url('<?php echo BASE_URL;?>images/statistic.png') bottom right no-repeat #fff4cb; color: #000000;">
				<div style="width:300px; float:left; margin:auto; margin-left:5px;">			
				<div style="font-weight:bold; text-align:justfiy; font-size:14px; margin:10px 0px 10px 0px;"><?php echo $vote->Content;?></div>
				<div class="clearfix">
                        <?php foreach($vote->choices as $choice):?>					
						<div style="width:300px; float:left; margin-top:5px; font-size:12px;">
							<div style="width:300px; float:left">
								<div style="width:140px; float:left;margin-top:10px; height:17px;">
									<strong><?php echo $choice->Content;?></strong>
								</div>
								<div style="float:right;width:100px; text-align:right ; height:17px; margin-top:-10px;">
									<strong><?php echo $choice->Count;?></strong>
									<img src="<?php echo BASE_URL;?>images/like.png" style="margin-top:5px;"/>
								</div>
							</div>
							<div style="width:300px; float:left; background: #FF0;"><div>							
							<div style="height:7px;width:<?php echo $choice->Percent;?>%; background:#CCFF66"></div></div></div>
						
						</div>
						<?php endforeach;?>
										
						
						</div>			
					</div>
				<div style="float:left;width:220px; margin:10px;">
					
					Đã có <b><?php echo $vote->TotalVote;?></b> người tham gia bầu chọn
					<br/>
					<hr/>
					<br/>
                    <?php echo $message;?>
			</div>
		</div>
