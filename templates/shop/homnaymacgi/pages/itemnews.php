	<style>
    .news-detail img
    {
        max-width:650px;
    }
    </style>	
	<div class="floatl" style="width:700px; padding:0px 10px 0px 20px;">
    <div class="h1 box"style=""><?php echo $news->Name;?></div>
        
		<!-- PRODUCT 1 -->
		<div style="height:auto;text-align: justify; line-height: 20px;" class="clearfix news-detail">
			
		  <?php echo htmlspecialchars_decode($news->FullContent);?>
		</div>
        <br />
        <style>
        .items a:hover
        {
            color:#f9b814 !important;
        }
        </style>
        <div class="h1 box"style=""><small>Tin khác</small></div>
        <hr />
	
        <?php if(sizeof($olderNews) > 1):?>
		<ul class="items"style="text-align: left;">
            <?php foreach($olderNews as $item):?>
			<li><a title="<?php echo $item->Name;?>" href="<?php echo $item->Url;?>"><?php echo $item->Name;?></a> <span style="font-size:11px;color: #949494; font-style:italic;">(<?php echo Date::MysqlDateToFormat($item->CreatedOn, 'd-m-Y');?>)</span></li>
            <?php endforeach;?>
		</ul>
        <?php endif;?>
	   
         <div style="text-align: left;margin-top:20px;">
          <div class="h1 box"><small>Đánh giá</small></div>
          <hr />
            <div id="disqus_thread"style="text-align: left;"></div>
							<script type="text/javascript">
								
								var disqus_shortname = 'thegioiblackberry'; // required: replace example with your forum shortname
								
								var disqus_identifier = 'post_<?php echo $item->PostID;?>';
								var disqus_url = '<?php echo $item->Url;?>';
								
								(function() {
									var dsq = document.createElement('script'); dsq.type = 'text/javascript'; dsq.async = true;
									dsq.src = 'http://' + disqus_shortname + '.disqus.com/embed.js';
									(document.getElementsByTagName('head')[0] || document.getElementsByTagName('body')[0]).appendChild(dsq);
								})();
							</script>
			</div>	
		
	</div>
</div>
		