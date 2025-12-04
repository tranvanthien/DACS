
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"> 
<html xmlns="http://www.w3.org/1999/xhtml"> 
	<head>	
		<title>Phòng giáo dục Sơn Trà - Quận Sơn Trà - TP Đà Nẵng</title>
        <meta charset="utf-8" /> 
		<link rel="stylesheet" type="text/css" href="<?php echo BASE_URL;?>css/style.css" /> 
		<script language="javascript" type="text/javascript" src="<?php echo BASE_URL;?>js/jquery-1.6.1.min.js"></script>

       	<link rel="stylesheet" type="text/css" href="<?php echo BASE_URL;?>css/jquery.alerts.css"  media="screen" /> 				
        <script language="javascript" type="text/javascript" src="<?php echo BASE_URL;?>js/cufon.js"></script>
        <script type="text/javascript" src="<?php echo BASE_URL;?>js/Myriad_Pro_600.font.js"></script>						
		<script type="text/javascript" src="<?php echo BASE_URL;?>js/jquery.alerts.js"></script>
        <script>
        var BASE_URL = '<?php echo BASE_URL;?>';
        $(document).ready(function(){
           Cufon.replace('.menu li a', { fontFamily: 'Myriad', hover: true, fontSize: '15px'});
           Cufon.replace('.top .left a', { fontFamily: 'Myriad', hover: true, fontSize: '30px'}); 
        });
        </script>
	</head> 
	<body>
<div id="fb-root"></div>
<script language="javascript">(function(d, s, id) {
  var js, fjs = d.getElementsByTagName(s)[0];
  if (d.getElementById(id)) {return;}
  js = d.createElement(s); js.id = id;
  js.src = "//connect.facebook.net/vi_VN/all.js#xfbml=1";
  fjs.parentNode.insertBefore(js, fjs);
}(document, 'script', 'facebook-jssdk'));</script>	
	
	<div class="main">
    
		<!-- TOP BAR -->
		<div class="top">
			<div class="left">
				<span style="font-size:25px;font-weight:normal;"><a href="<?php echo BASE_URL;?>">HomNayMacGi</a></span>
			</div>
			
			<div class="right">
				<ul class="menu">
					<li <?php if($page->getLevel(2) == 'hom-nay-mac-gi'):?>class="hover"<?php endif;?>><a href="<?php echo BASE_URL;?>san-pham/hom-nay-mac-gi/">HÔM NAY MẶC GÌ</a></li>
					<li <?php if($page->getLevel(2) == 'style-cho-tuan-nay'):?>class="hover"<?php endif;?>><a href="<?php echo BASE_URL;?>san-pham/style-cho-tuan-nay/">STYLE CHO TUẦN NÀY</a></li>
					<li <?php if($page->getLevel(2) == 'style-cho-thang'):?>class="hover"<?php endif;?>><a href="<?php echo BASE_URL;?>san-pham/style-cua-thang/">STYLE CỦA THÁNG</a></li>
					<li <?php if($page->getLevel(1) == 'danh-cho-khach-hang'):?>class="hover"<?php endif;?>><a href="<?php echo BASE_URL;?>danh-cho-khach-hang/">DÀNH CHO KHÁCH HÀNG</a></li>
					<li <?php if($page->getLevel(1) == 'lien-he'):?>class="hover"<?php endif;?>><a href="<?php echo BASE_URL;?>lien-he/">LIÊN HỆ</a></li>
				</ul>
			</div>
			<div class="clearfix"></div>
		</div>
        
        <?php $page->showPageContent();?>
	
		<div class="footer">
		Bản quyền 2012 thuộc về HomNayMacGi.com. Powered by <a href="http://thegioitruyenthong.vn" target="_blank">TheGioiTruyenThong</a>
		
		</div>
	</div>
</body>
</html>