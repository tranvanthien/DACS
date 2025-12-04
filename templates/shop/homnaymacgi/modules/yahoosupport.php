<ul class="navigation">
<li class="main"><a href="">Hỗ trợ trực tuyến</a></li>
</ul>
<div style="padding-top:10px;padding-bottom:20px;margin-top:5px;background:url('<?php echo BASE_URL;?>images/left_middle2.png') repeat-y;width:223px;padding-bottom:10px;">
<?php if($list != null):?>
						<?php foreach($list as $item):?>						
							<!-- REPEAT -->
							<div class="yahoo_div clearfix"style="margin-bottom:20px;">
								<div class="yahoo_text">
									<b><?php echo $item->FullName;?></b><br/>
									<a href="ymsgr:sendim?<?php echo $item->YM;?>&amp;m=<?php echo $item->Message;?>">
									<img class="yahoo_img_full" src="http://tools.thegioitruyenthong.vn/yahoo/6/<?php echo $item->YM;?>/" />
									</a>
									<br/><?php echo $item->Phone;?>
									<br/>
								</div>
								
							</div>
					 <?php endforeach;?>		
					<?php endif;?>			
</div>

						
					