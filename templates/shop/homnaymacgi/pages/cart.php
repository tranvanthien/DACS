		
			<div class="floatl" style="width:700px; padding:0px 10px 0px 20px;">
            <div class="h1 box"style="">Giỏ hàng</div>
                
				<!-- PRODUCT 1 -->
				<div style="height:auto;text-align: justify; line-height: 20px;" class="clearfix">
					
										<?php if($products != null):?>
					
					<div class="right_content_middle clearfix">
						<table class="cart">
							<thead>
								<tr>									
									<th width="40" class="title" nowrap="nowrap">Xóa</th>
									<th width="300" class="title" nowrap="nowrap">Sản phẩm</th>                             
									<th width="90" class="title" nowrap="nowrap">Giá</th>
									<th width="70" class="title" nowrap="nowrap">Số lượng</th>
									<th class="title" nowrap="nowrap">Tổng</th>									
								</tr>
							</thead>
							
							<tbody>
							
								<?php 
                                $productOrders = array();
                                foreach($products as $productArr):
                                
                                ?>
								<?php $product = $productArr['product'];?>
								<!-- REPEAT -->
								
								<tr class="row0">									
									<td><input type="checkbox" name="product_<?php echo $product->ProductID;?>" value="<?php echo $product->ProductID;?>"></td>                    
									<td>										
										<div class="clearfix">
											<img class="cart_img floatl"style="width:auto;" src="<?php echo BASE_URL.$product->MainImage;?>" />
											<div class="cart_description floatl"style="width:230px;"><a href="<?php echo $product->Url;?>"><?php echo $product->Name;?></a></div>
										</div>
									</td>
									<td><?php echo $product->CompanyPrice;?> VND</td>
									<td><input class="cart_quanlity" name="product_quantity_<?php echo $product->ProductID;?>" type="text" value="<?php echo $productArr['quantity'];?>" style="min-width: 50px;width:50px;text-align:center;" /></td>
									<td>
										<div class="textr each_price"><?php echo $product->CompanyPrice;?> VND</div>
									</td>		     
								</tr>
                                <?php $productOrders[] = "{$productArr['quantity']} $product->Name";?>
								<?php endforeach;?>
								
								<!-- FINAL -->
								<tr>									
									<td colspan="4">
                                        <div class="btn" style="float:left;cursor:pointer;">
	<a id="update_cart" style="margin-left:13px;padding:4px 18px 5px 19px; color:#00;background-image:url(<?php echo BASE_URL;?>images/s-btn.png)">
		Cập nhật
	</a>
</div>
    <div class="btn" style="float:left;cursor:pointer;">
	
	<a id="checkout" style="margin-left:13px;padding:4px 18px 5px 19px; color:#00;background-image:url(<?php echo BASE_URL;?>images/s-btn.png)">
		Đặt hàng
	</a>
</div>

<div style="float: left;margin-left:15px;">
                            <a href="https://www.nganluong.vn/button_payment.php?receiver=<?php echo $page->nganluongAccount;?>&amp;product_name=<?php echo join(", ", $productOrders);?>&amp;price=<?php echo str_replace('.', '', $total);?>&amp;return_url=http://thegioiblackberry.com&amp;cancel_url=http://thegioiblackberry.com" target="new"><img src="https://www.nganluong.vn/data/images/buttons/4.gif" border="0" title="Thanh toán bằng ngân lượng" height="22" /></a>
                            </div>
                            
                            
                            <div style="float: left;margin-left:2px;">
                            <a href="<?php echo BASE_URL;?>mua-hang-tu-xa/" style="margin-left:13px;padding:4px 18px 5px 19px; color:#00;background-image:url(<?php echo BASE_URL;?>images/long-btn.png)">
		Mua hàng từ xa
	</a>
                            </div>
									
									</td>
									
									<td>
										<div class="textr" style="font-size:12px;font-weight:bold;">Tổng: <span style="color: #f57d01;"><?php echo $total;?> VND</span></div>
									</td>		     
								</tr>
							</tbody>
						</table>
					</div>
					<?php else:?>
					<div style="text-align: left;font-size:15px;font-style:italic;">Bạn chưa có sản phẩm nào trong giỏ hàng!</div>
					<?php endif;?>
				</div>
				
				
			</div>
		</div>
		

					
			