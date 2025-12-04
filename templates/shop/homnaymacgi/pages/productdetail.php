<?php if($product != null):?>
<div>
<style>
/** 

 * Slideshow style rules.

 */

#slideshow {

	margin:0 auto;

	width:600px;

	height:auto;

	

	position:relative;

}

#slideshow #slidesContainer {

  margin:0 auto;

 width:600px;

	height:auto;

  overflow:auto; /* allow scrollbar */

  position:relative;

}

#slideshow #slidesContainer .slide {

  margin:0 auto;

  width:580px;

	height:auto;

}



/** 

 * Slideshow controls style rules.

 */

.control {

  display:block;

  width:32px;

  height:32px;

  text-indent:-10000px;

  position:absolute;

  cursor: pointer;

}

#arrow-left {

  top:200px;

  left:10px;

  background:transparent url(/images/arrow-left.png) no-repeat 0 0;
	z-index:1000;
}

#arrow-right {

  top:200px;

  right:10px;

  background:transparent url(/images/arrow-right.png) no-repeat 0 0;

}
</style>
	<script type="text/javascript">
	var currentPosition = 0;
	var numberOfSlides;
	var slideWidth = 600;
	  function slide(position)
  { 
    
        
		currentPosition = position;
		currentPosition = currentPosition == numberOfSlides ? 0 : currentPosition;
		
			// Hide / show controls
		manageControls(currentPosition);
		// Move slideInner using margin-left
		$('#slideInner').animate({
		  'marginLeft' : slideWidth*(-currentPosition)
		});
  }
   function manageControls(position){
    // Hide left arrow if position is first slide
	//alert(position);
	if(position==0){ $('#arrow-left').hide();return;} else{ $('#arrow-right').show();}
	
	// Hide right arrow if position is last slide
	//$('#arrow-left').show()
	//alert(position);
    if(position==numberOfSlides-1){ $('#arrow-right').hide(); } else{ $('#arrow-left').show() }
  }	
$(document).ready(function(){
  
  
  var slides = $('.slide');
  numberOfSlides = slides.length;
  
  

  // Remove scrollbar in JS
  $('#slidesContainer').css('overflow', 'hidden');

  // Wrap all .slides with #slideInner div
  slides
    .wrapAll('<div id="slideInner"></div>')
    // Float left to display horizontally, readjust .slides width
	.css({
      'float' : 'left',
      'width' : slideWidth
    });

  // Set #slideInner width equal to total width of all slides
  $('#slideInner').css('width', slideWidth * numberOfSlides);

  // Insert controls in the DOM
  $('#slideshow')
    .prepend('<span class="control" id="arrow-left">Trước</span>')
    .append('<span class="control" id="arrow-right">Tiếp</span>');

  // Hide left arrow control on first load
  manageControls(currentPosition);
  


  // Create event listeners for .controls clicks
  $('.control')
    .bind('click', function(){
    // Determine new position
	currentPosition = ($(this).attr('id')=='arrow-right') ? currentPosition+1 : currentPosition-1;
    
	// Hide / show controls
    manageControls(currentPosition);
    // Move slideInner using margin-left
    $('#slideInner').animate({
      'marginLeft' : slideWidth*(-currentPosition)
    });
  });

  // manageControls: Hides and Shows controls depending on currentPosition
 
  
//  setInterval("slideInterval()",2000);

    $('.img-nav li').click(function(){
        $('.img-nav li').removeClass('active');
        $(this).addClass('active');
        
        slide(parseInt($(this).attr('id').replace('img_', '')));
    });
});
</script>

<style>
.img-nav{
    
}
.img-nav li{
    float:left;
    margin-left:10px;
    cursor:pointer;
}

.img-nav li.active img
{
    border:3px solid #000;
}

.img-nav li img
{
    border:3px solid #edeaea;
}
.detail-bar
{
    height:26px;
    background-image:url(/images/bar.png);
    background-repeat:no-repeat;
    text-align: left;
    color: #fff;
    font-weight:bold;
    padding-top:5px;
    padding-left:5px;
    margin-top:20px;
}
</style>


<div style="float:left;text-align: center;">
    <div id="slideshow"style="margin-bottom:20px;">
				<div id="slidesContainer">
					
				 <?php if($product->Image != '' && sizeof($product->Image) > 0):
                        for($i=0;$i<sizeof($product->Image);$i++)
                            if($product->Image[$i] == $product->MainImage)
                            {
                                $temp = $product->Image[$i];
                                $product->Image[$i] = $product->Image[0];
                                $product->Image[0] = $temp;         
                            }
                       
                        ?>
                        <?php foreach($product->Image as $i => $image):
                        
                        ?>
                        <div class="slide">
						<img style="border:3px solid #edeaea;" src="<?php echo BASE_URL.$image;?>" width="679" />
                        </div>
                        <?php endforeach;?>
                        <?php else:?>
                        <div class="no-photo">Chưa có hình ảnh</div>
                        <?php endif;?>
				</div>
    </div>
     <?php if($product->Image != '' && sizeof($product->Image) > 0):?>
    <div class="img-nav"style="width:<?php echo sizeof($product->Image) * 95;?>px;margin:0 auto;">
    <ul>
    <?php foreach($product->Image as $i => $image):
                        
                        ?>
                        <li id="img_<?php echo $i;?>"<?php if($i == 0):?>class="active"<?php endif;?>>
						<img src="<?php echo BASE_URL.$image;?>" width="77" height="75" style="padding: 1px;" />
                        </li>
                        <?php endforeach;?>
    </ul>
    </div>
    <?php endif;?>
</div>

<div style="float:right;text-align: left;width:330px;">

 <div class="info">
                    <div class="title"><h1 style="padding: 0;margin:0;"><?php echo $product->Name;?></h1></div>
                    
                                        <div style="margin-top: 7px;margin-bottom:7px;"><!-- AddThis Button BEGIN -->
<fb:like href="<?php echo $product->Url;?>" send="false" layout="button_count" width="90" show_faces="false" font="arial"></fb:like></div>
                    
                    <div>Lượt xem : <b><?php echo $product->View;?></b></div>
                    
                    <div><?php echo htmlspecialchars_decode($product->ShortDescription);?></div>
                    
                    
                    <?php if($product->Origin != ''):?>
                    <div class="">Xuất xứ : <b><?php echo $product->Origin;?></b>  (<a href="<?php echo BASE_URL;?>gioi-thieu/">Tìm hiểu thêm</a>)</div> 
                    <?php endif;?>
                    
                    <?php if($product->Package != ''):?>
                    <div class="">Đóng gói : <b><?php echo $product->Package;?></b></div> 
                    <?php endif;?>
                    
                    <?php if($product->Warranty != ''):?>
                    <div class="">Bảo hành : <b><?php echo $product->Warranty;?></b>  (<a href="<?php echo BASE_URL;?>bao-hanh/">Thông tin bảo hành</a>)</div>
                    <?php endif;?>
                    
                    <?php if($product->Promotion != ''):?>
                    <div class="">Khuyến mãi : <b><?php echo $product->Promotion;?></b></div>
                    <?php endif;?>
                    
                    <?php if($product->Status == 'Còn hàng'):?>
                    <div class="">Trạng thái : <b>Còn <?php echo $product->Quantity;?> chiếc</b></div>
                    <?php else:?>
                    <div class="">Trạng thái : <b><?php echo $product->StatusText;?></b></div>
                    <?php endif;?>
                   <?php if($product->PriceLabel != '' && $product->Price != ''):?>
                    <div style="font-size:14px;margin-top:5px;"><span style="color: #000000;font-weight:bold;"><?php echo $product->PriceLabel;?>:</span>&nbsp;&nbsp; <b><span style="color: red;"><?php echo $product->Price;?> VNĐ</b></div>
		<?php endif;?>			
                   <?php if($product->CompanyPriceLabel != '' && $product->CompanyPrice != ''):?>
		  <div style="font-size:14px;margin-top:5px;"><span style="color: #000000;font-weight:bold;"><?php echo $product->CompanyPriceLabel;?>:</span>&nbsp;&nbsp; <b><span style="color: red;"><?php echo $product->CompanyPrice;?> VNĐ</b><?php if(trim($product->VAT) != ''):?><span style="color: #000;font-size:12px;"> (<?php echo $product->VAT;?>)</span><?php endif;?></div>
		<?php endif;?>
                


                </div>
<br />
  <div id="disqus_thread"></div>

							<script type="text/javascript">

								

								var disqus_shortname = 'homnaymacgi'; // required: replace example with your forum shortname



								

								var disqus_identifier = 'post_<?php echo $product->PostID;?>';

								var disqus_url = '<?php echo $product->Url;?>';

								

								(function() {

									var dsq = document.createElement('script'); dsq.type = 'text/javascript'; dsq.async = true;

									dsq.src = 'http://' + disqus_shortname + '.disqus.com/embed.js';

									(document.getElementsByTagName('head')[0] || document.getElementsByTagName('body')[0]).appendChild(dsq);

								})();

							</script>               
                
                
</div>
<div class="clearfix"></div>

</div>

<div>
    <div class="detail-bar">NHỮNG BỘ TRANG PHỤC KHÁC TRONG TUẦN</div>
    
    <?php if($sameProducts != null):?>
    <style>
    .detail-list-item
    {
        
    }
    
    .detail-list-item .item
    {
        float:left;
        width:310px;
        height:300px;
        position:relative;
        margin-left:14px;
        margin-top:10px;
    }
    
    .detail-list-item .item:hover
    {
        opacity:0.8;
    }
    
     .detail-list-item .item .title
     {
       
        height:auto;
       
        padding:3px 3px 3px 6px;
        
         
          position:absolute;
         left:0;
         bottom:0;
        width:303px;
        z-index:300;
     }
     
     .detail-list-item .item .overlay
     {
          background-color:#000;
          position:absolute;
         left:0;
         bottom:0;
         opacity:0.5;
         width:309px;
         height:54px;
         z-index: 200;
     }
     
     
     .detail-list-item .item .title div
     {
       
        text-align: left;
        color:#fff;
        font-weight:bold;
        font-size:15px;
       
     }
     .connect_widget_not_connected_text
     {
        color:#fff !important;
        
     }
    
    </style>
    
    <div class="detail-list-item">
    <?php
    
    foreach($sameProducts as $i => $product):;
    ?>
       	<div class="item" style="z-index: 50;<?php if($i == 0 || ($i+1) % 4 == 0):?>margin-left:0px;<?php endif;?>">
				
				<div class="img">
					
					<a href="<?php echo $product->Url;?>"><img src="<?php echo BASE_URL.$product->MainImage;?>" width="310" height="300" /></a>
                
				</div>
                
                <div class="title" style="text-align: left;height:48px;">
                    <div style="margin-bottom: 3px;"><span><?php echo $product->Name;?></span></div>
                    <div><fb:like href="<?php echo $product->Url;?>" send="false" layout="button_count" width="90" show_faces="false" font="arial"></fb:like></div>
                </div>
                
                <div class="overlay"></div>
                
			</div>
            <?php endforeach;?>
            <div class="clearfix"></div>
    </div>
    <?php else:?>
    <div class="no-result">Không có sản phẩm khác</div>
    <?php endif;?>
</div>
<div class="clearfix"></div>

<?php else:?>
<div class="no-result">Trang này không tồn tại</div>
<?php endif;?>
