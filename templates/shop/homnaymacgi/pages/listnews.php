		
	<div class="floatl" style="width:700px; padding:0px 10px 0px 20px;">
    <div class="h1 box"style="">Tin tức</div>
        
		<!-- PRODUCT 1 -->
		<div style="height:auto;text-align: justify; line-height: 20px;" class="clearfix">
        <script language="javascript">
            $(document).ready(function(){
               $(".paging-container").html($(".paging").html()); 
            });
            </script>
            <div style="float:left;margin-left:-40px;"class="paging-container">
            
            </div>
            <div style="clear:both;"></div>				
					<?php if($list != null):?>
					<?php foreach($list as $item):?>
						<!-- REPEAT -->
						<div class="clearfix tintuc_item">
							<div class="floatl tintuc_header">
								<h3><a href="<?php echo $item->Url;?>"><?php echo $item->Name;?></a></h3>
							</div>   
							<div class="floatr tintuc_view">
								<span style="color: #c9646e;"><?php echo Date::MysqlDateToFormat($item->CreatedOn, 'd-m-Y');?></span>
								| 
								<span style="color: #949494;"><?php echo $item->View;?> lượt xem</span>
							</div>
						</div>

						<div class="tintuc_content">
							<a href="<?php echo $item->Url;?>"title="<?php echo $item->Name;?>"><img class="floatl img_tintuc" src="<?php echo $item->Image;?>"style="border:none;" /></a>
							<p>
							<?php echo $item->ShortContent;?>
							</p>
						</div>
                        <div class="clearfix"></div>
						
						<hr />
						<?php endforeach;?>
						<?php else:?>
						<div class="no-result">Chưa có tin nào</div>
						<?php endif;?>
							
					</div>
		
		
	</div>
</div>