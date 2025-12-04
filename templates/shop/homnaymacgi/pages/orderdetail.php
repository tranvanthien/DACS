	<div class="floatl" style="width:730px; padding:0px 10px;">
            <div class="h1 box"style=""><span style="float: left;">Đặt hàng</span> <a style="margin-left:10px;font-size:15px;display:block;padding-top:7px;float:left;" href="<?php echo BASE_URL;?>mua-hang-tu-xa/">(Hướng dẫn mua hàng từ xa)</a></div>
            
    
                
				<!-- PRODUCT 1 -->
				<div style="height:auto;text-align: justify; line-height: 20px;" class="clearfix">
                
           						
						<div class="container_parent"> 
						
							
							<table class="cart">
							<thead>
								<tr>									

									<th width="350" class="title" nowrap="nowrap">Sản phẩm</th>                             
									<th width="90" class="title" nowrap="nowrap">Giá</th>
									<th width="70" class="title" nowrap="nowrap">Số lượng</th>
									<th class="title" nowrap="nowrap">Tổng</th>									
								</tr>
							</thead>
							
							<tbody>
							
								<?php foreach($products as $productArr):?>
								<?php $product = $productArr['product'];?>
								<!-- REPEAT -->
								
								<tr class="row0">									
									                    
									<td>										
										<div class="clearfix">
											<img class="cart_img floatl" style="width:auto;" src="<?php echo BASE_URL.$product->MainImage;?>">
											<div class="cart_description floatl"><a href="<?php echo $product->Url;?>"><?php echo $product->Name;?></a></div>
										</div>
									</td>
									<td align="center"><?php echo $product->CompanyPrice;?> VND</td>
									<td align="center"><?php echo $productArr['quantity'];?></td>
									<td>
										<div class="textr each_price"><?php echo $product->CompanyPrice;?> VND</div>
									</td>		     
								</tr>
								<?php endforeach;?>
								
								<!-- FINAL -->
								<tr>									
									<td colspan="3">
										
									</td>
									
									<td>
										<div class="textr" style="font-size:12px;font-weight:bold;">Tổng: <span style="color: #f57d01;"><?php echo $total;?> VND</span></div>
									</td>		     
								</tr>
							</tbody>
						</table>
                        <br />
							<hr/>
							<script language="javascript">
            $(document).ready(function(){
                Cufon.replace('.div_form label', { fontFamily: 'Myriad', hover: true, fontSize:'14px'});
                Cufon.replace('.div_form label', { fontFamily: 'Myriad', hover: true, fontSize:'14px'});    
            });
            
            </script>
							
						
							<div class="div_form"style="margin-left:-20px;">
							<form name="frmContact" class="form_contact" method="post">
										<input type="hidden" name="func" value="send">
										<fieldset>
											<label>Họ và tên (*)</label>	
											<div style="background-image: url(<?php echo BASE_URL;?>images/small-input.png);"><input type="text" class="name" value="" name="txtName" /></div>                 
										</fieldset>                
										<fieldset>
											<label style="margin-left: 35px;">Email (*)</label>	
											<div style="margin-left: 35px;background-image: url(<?php echo BASE_URL;?>images/small-input.png);"><input type="text" class="email" value="" name="txtEmail" /></div>
										</fieldset>                 
										<div class="clear"></div>                 
										<fieldset>
											<label>Điện thoại (*)</label>	
											<div style="background-image: url(<?php echo BASE_URL;?>images/small-input.png);"><input type="text" class="phone" value="" name="txtTel" /></div>
										</fieldset>                
										<fieldset>
											<label style="margin-left: 35px;">Địa chỉ (*)</label>	
											<div style="margin-left: 35px;background-image: url(<?php echo BASE_URL;?>images/small-input.png);"><input type="text" class="address" value="" name="txtAddress" /></div>
										</fieldset>
										<div class="clear"></div>
										<fieldset>
											<label>Tiêu đề (*)</label>	
											<div style="background-repeat:no-repeat;background-image: url(<?php echo BASE_URL;?>images/lare-input.png);"><input type="text" style="width: 530px" class="subject" value="" name="txtSubject" /></div>
										</fieldset>
										<div class="clear"></div>                 
										<fieldset>
											<label>Nội dung (*)</label>	
											<div style="background-image: url(<?php echo BASE_URL;?>images/textarea-bg.png);"><textarea name="txtContent" style="width:556px;height:111px;"></textarea>
                                            <div class="clearfix"></div>
                                            </div>                 
										</fieldset>                 
										<div class="clear"></div>
										<div class="clearfix" style="padding-left: 210px;width: 300px;">
											<div style="background: url('<?php echo BASE_URL;?>images/btn-detail.png') no-repeat; width:116px; height:33px; text-align:center; padding-top:9px; font-size:16px; margin:10px 0px 0px 30px; " class="floatl box">
                							<a style="display:block;cursor:pointer;" onclick="javascript:send_res_order();">Đặt hàng</a>
                							</div> 
                                             
										</div>             
										<div class="clear"></div>
										</form>
                                        
                                        
								
								</div>
						
						</div>
						
					
                        </div>
                        
                
                </div>
                </div>