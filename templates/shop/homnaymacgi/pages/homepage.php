<style>
/** 

 * Slideshow style rules.

 */

#slideshow {

	margin:0 auto;

	width:960px;

	height:505px;

	

	position:relative;

}

#slideshow #slidesContainer {

  margin:0 auto;

 width:960px;

	height:505px;

  overflow:auto; /* allow scrollbar */

  position:relative;

}

#slideshow #slidesContainer .slide {

  margin:0 auto;

  width:960px;

	height:505px;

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

  top:220px;

  left:10px;

  background:transparent url(/images/arrow-left.png) no-repeat 0 0;
	z-index:1000;
}

#arrow-right {

  top:220px;

  right:10px;

  background:transparent url(/images/arrow-right.png) no-repeat 0 0;

}
</style>

<script type="text/javascript">
	var currentPosition = 0;
	var numberOfSlides;
	var slideWidth = 960;
	  function slideInterval()
  {
		currentPosition = currentPosition+1;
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
 
  
  setInterval("slideInterval()",3000);
});
</script>
		<div class="bar">
		</div>
		
		<div class="slider">
			<div id="slideshow">
				<div id="slidesContainer">
					<div class="slide">
						<img src="<?php echo BASE_URL;?>images/slide1.png" width="960" height="505" />
					</div>
					<div class="slide">
						<img src="<?php echo BASE_URL;?>images/slide1.png" width="960" height="505" />
					</div>
					<div class="slide">
						<img src="<?php echo BASE_URL;?>images/slide1.png" width="960" height="505" />
					</div>
					<div class="slide">
						<img src="<?php echo BASE_URL;?>images/slide1.png" width="960" height="505" />
					</div>
					<div class="slide">
						<img src="<?php echo BASE_URL;?>images/slide1.png" width="960" height="505" />
					</div>
				</div>
			</div>
		</div>
        
        <?php
        
        $category1 = Category::getCategoryBySlug('hom-nay-mac-gi', 2);
        
        $latestProduct1 = Product::getProductByCategoryPaging(1, $total, 1, $category1->CategoryID, 2);
        
        $latestProduct1 = $latestProduct1[0];
        //
        
        
        $category2 = Category::getCategoryBySlug('style-cho-tuan-nay', 2);
        $latestProduct2 = Product::getProductByCategoryPaging(1, $total, 1, $category2->CategoryID, 2);
        $latestProduct2 = $latestProduct2[0];
        
        $category3 = Category::getCategoryBySlug('style-cua-thang', 2);
        $latestProduct3 = Product::getProductByCategoryPaging(1, $total, 1, $category3->CategoryID, 2);
        $latestProduct3 = $latestProduct3[0];
        
        $category4 = Category::getCategoryBySlug('stylist-va-nguoi-mau', 2);
        $latestProduct4 = Product::getProductByCategoryPaging(1, $total, 1, $category4->CategoryID, 2);
        $latestProduct4 = $latestProduct4[0];
        
        ?>
		<script>
        
        $(document).ready(function(){
           Cufon.replace('.list-item .title a', { fontFamily: 'Myriad', hover: true, fontSize: '14px'}); 
        });
        </script>
		
		<div class="list-item">
			<div class="item"style="margin-left:0px;">
				<div class="title"><a href="<?php echo BASE_URL;?>san-pham/hom-nay-mac-gi/">HÔM NAY MẶC GÌ</a></div>
				<div class="img">
                <?php if($latestProduct1 != null):?>
					<a href="<?php echo $latestProduct1->Url;?>"><img src="<?php echo BASE_URL;?>images/images.php?src=/<?php echo $latestProduct1->MainImage;?>&w=307&h=169&q=100" width="307" height="169" /></a>
                <?php else:?>
                    <div class="no-result">Chưa có sản phẩm</div>
                <?php endif;?>
				</div>
			</div>
			
			<div class="item">
				<div class="title"><a href="<?php echo BASE_URL;?>san-pham/style-cho-tuan-nay/">STYLE CHO TUẦN NÀY</a></div>
				<div class="img">
					<?php if($latestProduct2 != null):?>
					<a href="<?php echo $latestProduct2->Url;?>"><img src="<?php echo BASE_URL;?>images/images.php?src=/<?php echo $latestProduct2->MainImage;?>&w=307&h=169&q=100" width="307" height="169" /></a>
                <?php else:?>
                    <div class="no-result">Chưa có sản phẩm</div>
                <?php endif;?>
				</div>
			</div>
			<div class="item">
				<div class="title"><a href="<?php echo BASE_URL;?>san-pham/style-cua-thang/">STYLE CỦA THÁNG</a></div>
				<div class="img">
					<?php if($latestProduct3 != null):?>
					<a href="<?php echo $latestProduct3->Url;?>"><img src="<?php echo BASE_URL;?>images/images.php?src=/<?php echo $latestProduct3->MainImage;?>&w=307&h=169&q=100" width="307" height="169" /></a>
                <?php else:?>
                    <div class="no-result">Chưa có sản phẩm</div>
                <?php endif;?>
				</div>
			</div>
		
			<div class="clearfix"></div>
		</div>
		