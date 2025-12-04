					<div class="right_content_top_detail">	
						<div class="textl">Tìm kiếm : <?php echo $keywords;?></div> 
					</div> 
					<div class="right_content_middle clearfix"> 
						<div class="clearfix"> 
<?php if($products != null):?>
<!-- SAN PHAM--> 

							
							<?php foreach($products as $product):?>
							<div class="home_category floatl">
							<div class="home_category_1">
								<a id="img-zoom" href="<?php echo $product->Image;?>"title="<?php echo $product->ShortDescription;?>">
									<img style="width:92px; height:90px;" src="<?php echo $product->Image;?>" />
								</a>

							</div>
							<div class="home_category_2">
								<div style="height:40px; overflow:hidden;"><a href="<?php echo $product->Url;?>"><?php echo $product->Name;?></a></div>
								<div style="margin-top:5px;"><input class="add_to_cart" type="button" value="Mua hàng" ref="<?php echo $product->ProductID;?>" /></div>
							</div>
						</div>
							<?php endforeach;?>
						
				
<?php else:?>
<div class="no_result">Không sản phẩm nào được tìm thấy, bạn hãy thử lại với từ khóa khác!</div>
<?php endif;?>
	</div>
					<br />	 
					</div>