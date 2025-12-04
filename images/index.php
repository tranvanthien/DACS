<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"> 
<html xmlns="http://www.w3.org/1999/xhtml"> 
	<head>	
		<title><?php echo $page->title;?></title>
        <meta charset="utf-8" /> 
		<link rel="stylesheet" type="text/css" href="<?php echo DATA_URL;?>css/style.css" /> 
		<script language="javascript" type="text/javascript" src="http://code.jquery.com/jquery-1.7.2.min.js"></script> 
        <script src="<?php echo DATA_URL;?>js/jquery.hoverIntent.minified.js" language="javascript"></script>
        
        <link rel="stylesheet" type="text/css" href="<?php echo DATA_URL;?>css/highslide.css" />	
		<script type="text/javascript" src="<?php echo DATA_URL;?>js/highslide-with-gallery.js"></script>
        <script type="text/javascript" src="<?php echo DATA_URL;?>js/thegioitruyenthong.js"></script>
       	<link rel="stylesheet" type="text/css" href="<?php echo DATA_URL;?>css/jquery.alerts.css"  media="screen" /> 				
		<link rel="stylesheet" type="text/css" media="screen,projection" href="<?php echo DATA_URL;?>js/totop/css/ui.totop.css" />				
		<script type="text/javascript" src="<?php echo DATA_URL;?>js/jquery.alerts.js"></script>
        <script type="text/javascript" src="<?php echo DATA_URL;?>js/fg.menu.js"></script>
        <script type="text/javascript" src="<?php echo DATA_URL;?>js/jquery.mousewheel-3.0.4.pack.js"></script>
		<script type="text/javascript" src="<?php echo DATA_URL;?>js/jquery.fancybox-1.3.4.pack.js"></script>
        <link rel="stylesheet" type="text/css" href="<?php echo DATA_URL;?>css/jquery.fancybox-1.3.4.css" media="screen" />
        <script src="<?php echo DATA_URL;?>js/totop/js/easing.js" type="text/javascript"></script>
    	<script src="<?php echo DATA_URL;?>js/totop/js/jquery.ui.totop.js" type="text/javascript"></script>
        <?php if($page->isHomePage()):?>
        <script type="text/javascript" src="<?php echo DATA_URL;?>js/jplayer/jquery.jplayer.min.js"></script>
        <script type="text/javascript" src="<?php echo DATA_URL;?>js/scrollable.js"></script>
        <link href="<?php echo DATA_URL;?>js/jplayer/skin/blue.monday/jplayer.blue.monday.css" rel="stylesheet" type="text/css" />
        <script language="javascript" type="text/javascript">
        $(document).ready(function(){
        $(".scrollable").scrollable({ vertical: true, mousewheel: true, circular:true, keyboard:false}).autoscroll({ autoplay: true, steps:1, interval:4000});
         
          
         var config = {    
                    over: function(){
                        
                    if($(this).parent().attr('class') != 'select-tab')
                    {
                        $(this).parent().parent().find(".select-tab").attr('class', 'tab');
                        $(this).parent().attr('class', 'select-tab');
                        $(this).parent().parent().parent().parent().find(".content").hide();
                        $("#"+$(this).attr('rel')).fadeIn("medium");     
                    }
                    
                    },    
                    timeout: 700    
                };
                
                $(".tabs .title").hoverIntent(config);
        });
        </script>
        <?php endif;?>
     
    
        <!-- required styles -->
        <link type="text/css" href="<?php echo DATA_URL;?>css/menu/fg.menu.css" media="screen" rel="stylesheet" />
        
        <link type="text/css" href="<?php echo DATA_URL;?>css/menu/ui.theme.css" media="screen" rel="stylesheet" />
        
        <script language="javascript" type="text/javascript">
        var BASE_URL = '<?php echo BASE_URL;?>';
		var DATA_URL = '<?php echo DATA_URL;?>';
        var currentMenuItem = '';
         function ShowTime(){var a=new Date;var b=new Array("01","02","03","04","05","06","07","08","09","10","11","12");var c=new Array("Chủ nhật","Thứ hai","Thứ ba","Thứ tư","Thứ năm","Thứ sáu","Thứ bảy");var d=c[a.getDay()]+", ";var e=a.getYear();var f=a.getDate();if(e<1900)e+=1900;if(f<10)d+="0"+a.getDate()+"/"+b[a.getMonth()]+"/"+e;else d+=""+a.getDate()+"/"+b[a.getMonth()]+"/"+e;var g=a.getMinutes();if(g<10){g="0"+g}if(document.getElementById("timer")!=null){document.getElementById("timer").innerHTML=d+", "+a.getHours()+":"+g+":"+a.getSeconds()+" GMT+7"}}
            $(document).ready(function(){
               
               
                
                ShowTime();
                
                setInterval("ShowTime()",1000);
                
                $('#hierarchy').menu({ content: $('.categories').html(), flyOut: true,positionOpts: {directionH: 'right', offsetY: 2, posX: 'left', posY: 'bottom',directionV:'down',detectH: false,offsetX: 0,detectV: false}, width: 250});
                
                //currentMenuItem = $('.main-menu > .hover').attr('class').replace('hover', '').replace(' ', '');
                
                $('.main-menu li').hoverIntent({    
                    over: function(){
                    
                    $('.under-menu ul').hide();
                    
                    $('.main-menu li').removeClass('hover');
                    
                     var id = $(this).attr('class').replace('hover', '').replace(' ', '');
                    
                    $(this).addClass('hover');
                     
                     $('#'+id).show();
                }, timeout:500}
                );
                
                
                
                var voteUrl = $("#voteBtn").attr('href');
                   function vote()
                    {
                        if($('.radio-btn-selected').length == 0)
                        {
                            $.fancybox.cancel();
                            jAlert("Bạn phải chọn phương án!", "Thông báo");
                            return false;
                        }
                        else
                        {                                        
                            $("#voteBtn").attr('href', voteUrl + $('.radio-btn-selected').attr('id').replace('vote', '') + "/");
                            
                            return true;
                        }
                        
                                                             
                    }
					$("#voteBtn").fancybox({onStart:vote});
					$("#viewResultBtn").fancybox();
                      
                      $(".radio-btn").click(function(){
        
                        $(".radio-btn-selected").attr('class', 'radio-btn');
                        $(this).attr('class', 'radio-btn-selected'); 
                    });
                    
                    $(".vote-label").click(function(){  
                        
                         $(".radio-btn-selected").attr('class', 'radio-btn');
                         $("#"+$(this).attr('for')).attr('class', 'radio-btn-selected');
                    });
                    
                    $().UItoTop({ easingType: 'easeOutQuart' });
            });

        </script>
        
	</head> 
	<body>
	<div class="wrapper1"><div class="wrapper2">
	<div class="main">
    
	
		<!-- BANNER -->
		<div class="banner"style="position:relative;height:178px;">
      
			<a href="<?php echo DATA_URL;?>">
            	<object classid="clsid:D27CDB6E-AE6D-11cf-96B8-444553540000" codebase="http://download.macromedia.com/pub/shockwave/cabs/flash/swflash.cab#version=7,0,19,0" width="990" height="179">
					  <param name="movie" value="<?php echo DATA_URL;?>images/banner.swf" />			

					  <param name="quality" value="high" />			

					  <param name="wmode" value="transparent" />			

					  <param name="menu" value="false" />			

					  <embed src="<?php echo DATA_URL;?>images/banner.swf" quality="high" wmode="transparent" menu="false" pluginspage="http://www.macromedia.com/go/getflashplayer" type="application/x-shockwave-flash" width="990" height="179"></embed>
					</object>
            </a>
          
		</div>

       
	   
 <style>
		/*____NAVIGATION ____*/
.menu		{width:900px;	height:45px;	padding:0px 5px 5px 0px;	position:relative;	z-index:999;}
.menu ul#nav  {	list-style-type:none;	padding:0px;	margin:0px;	position:absolute;	top:-5px;	left:-15px;}
.menu ul#nav li{		height:30px;		position:relative;	margin:0px;		padding:5px 5px;	list-style-type:none;	display:inline;}

/*  sub menu */
#nav li 		{    float: left;    position: relative;	height:40px;		}
#nav ul 		{    position: absolute;    width: 200px;    top: 37px;	display: none;}
#nav ul li		{	margin:0; padding:0 !important;	display:inline-block;   width: 174px;	height:20px;	background:#1567ba;    display: none;	opacity: .9; 	/* For IE 5-7 */	filter: progid:DXImageTransform.Microsoft.Alpha(Opacity=90);	/* For IE 8 */	-MS-filter: "progid:DXImageTransform.Microsoft.Alpha(Opacity=90)";}
#nav li ul li a	{		text-align:left;		font-size:13px !important;    line-height:26px;		display:block;	color:#fff;    float: left;	font-size:11px;	font-weight:normal;	text-transform:none;	font-size:13px !important;	padding:3px 5px 3px 10px !important;}
#nav li ul a:hover{	background:#0d3d6e; width:91%; padding:3px 5px 3px 10px !important; font-weight:bold;}
#nav li:hover ul  {    display: none;}
#nav li:hover ul{    display: block;	z-index:9999;}
/*end sub menu*/
.menu ul li a:hover, .menu ul li a.active{	color:#fcee20 !important;		background:url('../images/active.png') no-repeat center;}

.navigation		{list-style-type:none; width:204px; overflow:hidden; padding:0px; margin-left:10px; margin-top:-5px; margin-bottom:-5px;}
.navigation	li	{background:url('../images/left-bg-line.png') no-repeat; height:30px; }
.navigation	li a	{color: #588c12; padding-left:20px; display:block;padding-top:7px; padding-bottom:5px;}
.cls_navi	{height:35px;  margin-left:auto;margin-right:auto;}
.search {margin-top:-5px}
.txt_search {width: 105px !important;}
		</style>
        		<div class="cls_navi">
					<div class="menu">
<ul id="nav" class="main main-menu">
<li class="timer-container" style="display: block;"><a href="http://thcslytutrongst.edu.vn/" style="background:url(http://thcslytutrongst.edu.vn/images/icon-home.png) no-repeat;display:block;width:19px;height:18px;margin-top:6px;margin-right:-5px;"></a></li>
<li class="hover gioi-thieu"><a  href="http://thcslytutrongst.edu.vn/gioi-thieu/">Giới thiệu</a>
								<ul>									
									<li><a href="http://thcslytutrongst.edu.vn/gioi-thieu/gioi-thieu-truong-thcs-ly-tu-trong/">Giới thiệu trường THCS Lý Tự Trọng</a></li>
									<li><a href="http://thcslytutrongst.edu.vn/tieu-su-ly-tu-trong/">Tiểu sử Lý Tự Trọng</a></li>
									<li><a href="http://thcslytutrongst.edu.vn/hanh-khuc-ly-tu-trong/">Hành khúc Lý Tự Trọng</a></li>
									<li><a href="http://thcslytutrongst.edu.vn/co-cau-to-chuc/">Cơ cấu tổ chức</a></li>
									<li><a href="http://thcslytutrongst.edu.vn/trang-thiet-bi/">Trang thiết bị</a></li>
									<li><a href="http://thcslytutrongst.edu.vn/thanh-tich/">Thành tích</a></li>
								</ul>
							</li><li class="hover tin-truong"><a  href="http://thcslytutrongst.edu.vn/tin-tuc-truong/">Tin trường</a>
								<ul id="tin-tuc-truong">
									<li><a href="http://thcslytutrongst.edu.vn/tin-tuc-truong/thong-tin-thong-bao/">Thông tin - Thông báo</a></li>
									<li><a href="http://thcslytutrongst.edu.vn/tin-tuc-truong/thoi-khoa-bieu/">Thời khóa biểu</a></li>
									<li><a href="http://thcslytutrongst.edu.vn/tin-tuc-truong/tai-chinh/">Tài chính</a></li>
								</ul>
							
							</li>
							<li class="hover tin-giao-duc"><a  href="http://thcslytutrongst.edu.vn/tin-giao-duc/">Tin giáo dục</a>
								<ul id="tin-giao-duc">
                                <li><a href="http://thcslytutrongst.edu.vn/tin-giao-duc/tin-tuc-so-giao-duc-va-dao-tao/">Tin Sở giáo dục và đào tạo</a></li>
                                <li><a href="http://thcslytutrongst.edu.vn/tin-giao-duc/tin-tuc-phong-giao-duc-va-dao-tao/">Phòng giáo dục và đào tạo</a></li>
                            </ul>
							</li>
							<li class="hover hoat-dong-giao-duc"><a href="http://thcslytutrongst.edu.vn/hoat-dong-giao-duc/">Hoạt động giáo dục</a>
								<ul id="hoat-dong-giao-duc">
									<li><a href="http://thcslytutrongst.edu.vn/hoat-dong-giao-duc/thi-dua-2-tot/">Thi đua 2 tốt</a></li>
									<li><a href="http://thcslytutrongst.edu.vn/hoat-dong-giao-duc/hoat-dong-day-va-hoc/">Hoạt động dạy và học</a></li>
									<li><a href="http://thcslytutrongst.edu.vn/hoat-dong-giao-duc/hoat-dong-ngoai-gio/">Hoạt động ngoài giờ</a></li>
									<li><a href="http://thcslytutrongst.edu.vn/hoat-dong-giao-duc/hoat-dong-doan-the/">Hoạt động Đoàn thể</a></li>
								</ul>
							</li>
							<li class="hover hoat-dong-khac"><a href="http://thcslytutrongst.edu.vn/hoat-dong-khac/">Hoạt động khác</a>
								<ul id="hoat-dong-khac" style="">
									<li><a href="http://thcslytutrongst.edu.vn/hoat-dong-khac/tu-van-nghe/">Tư vấn nghề</a></li>
									<li><a href="http://thcslytutrongst.edu.vn/hoat-dong-khac/huong-nghiep/">Hướng nghiệp</a></li>
									<li><a href="http://thcslytutrongst.edu.vn/hoat-dong-khac/hoi-khuyen-hoc/">Hội khuyến học</a></li>
									<li><a href="http://thcslytutrongst.edu.vn/hoat-dong-khac/hoi-cha-me-hoc-sinh/">Hội cha mẹ học sinh</a></li>
									<li><a href="http://thcslytutrongst.edu.vn/hoat-dong-khac/goc-thu-gian/">Góc thư giãn</a></li>
								</ul>
							</li>
							<li class="hover goc-giao-vien"><a href="http://thcslytutrongst.edu.vn/goc-giao-vien/">Góc giáo viên</a>
								<ul id="goc-giao-vien" style="">
									<li><a href="http://thcslytutrongst.edu.vn/tai-lieu-van-ban/tai-lieu-truong//">Tài liệu trường</a></li>
									<li><a href="http://thcslytutrongst.edu.vn/goc-giao-vien/goc-sang-tao/">Góc sáng tạo</a></li>
									<li><a href="http://thcslytutrongst.edu.vn/giao-an-dien-tu/">Tài nguyên</a></li>
								</ul>
							</li>
							<li class="hover goc-hoc-sinh"><a href="http://thcslytutrongst.edu.vn/goc-hoc-sinh/">Góc học sinh</a>
								<ul id="goc-hoc-sinh" style="">
									<li><a href="http://thcslytutrongst.edu.vn/goc-hoc-sinh/sang-tac-hoc-tro/">Sáng tác học trò</a></li>
									<li><a href="http://thcslytutrongst.edu.vn/goc-hoc-sinh/thong-diep/">Thông điệp</a></li>
									<li><a href="http://thcslytutrongst.edu.vn/goc-hoc-sinh/guong-nguoi-tot-viec-tot/">Gương người tốt việc tốt</a></li>
								</ul>
							</li>
							<div class="search" style="float:right;margin-right:0px;">
                                
    	       
        		<input class="txt_search" style="background-color: #fff;border:1px solid #223053;color:#223053;" type="text" id="keywords" size="37" name="keywords" value="Tìm kiếm" onclick="if (this.value == 'Tìm kiếm') this.value = '';" onblur="if ($.trim(this.value) == '') this.value = 'Tìm kiếm';">
        		
        		<input class="btn_search" type="button" name="submit" value="Tìm kiếm">
        	
        </div>
					                                                   
</ul>	

<script language="javascript">
            
            function search()
            {
                var keywords = $.trim($('.txt_search').val());
                
                
                if(keywords == '' || keywords == 'Tìm kiếm')
                {
                    jAlert('Bạn phải nhập từ khóa!', 'Thông báo');
                    return;
                } 
                
                if(keywords.length < 4)
                {
                    jAlert('Từ khóa của bạn quá ngắn!', 'Thông báo');
                    return;
                }
                     
                location.href = BASE_URL+'tim-kiem/'+encodeURIComponent(keywords)+'/';
     
            }
            
            $(document).ready(function(){
                $('.btn_search').click(function(){
                    search();
                }); 
                
                $('.txt_search').keydown(function(event){
                    if (event.which == 13)
                    {
                        search();
                    }
                }); 
            });
            
            
            
            </script>
			
</div>
				</div>
			
        
        
                   
        
        <?php $page->showPageContent();?>
        
        <?php $page->showModule('right');?>
        
	
		<div class="footer"style="padding-top:40px;">
			<div class="footer-menu">
				<ul>
				<li><a href="<?php echo BASE_URL;?>">Trang chủ</a></li>            
				<li><a href="<?php echo BASE_URL;?>album/">Thư viện ảnh</a></li>     
				<li><a href="<?php echo BASE_URL;?>giao-an-dien-tu/">Giáo án điện tử</a></li>     
				<li><a href="<?php echo BASE_URL;?>lien-he/">Liên hệ</a></li>
				</ul>
				<div class="clearfix"></div>
			</div>
			
			<div style="margin-top:20px;">
                <div class="logo">
                    <img src="<?php echo DATA_URL;?>images/logo.png" width="83" height="101" />
                </div>
            
				<div class="left">
				<div style="color: #fff;"><b>Bản quyền 2012 thuộc Trường THCS Lý Tự Trọng</b></div>
				
				
				<div>Địa chỉ: <b>02 Nguyễn Phan Vinh, Quận Sơn Trà, TP Đà Nẵng</b></div>
				<div>Mọi chi tiết xin liên hệ e-mail: <a href="mailto:lytutrongst@gmail.com">lytutrongst@gmail.com</a></div>
                <div>Website: thcslytutrongst.edu.vn</div> 
				</div>
                
				<div class="right">
						<div style="font-weight: normal;">Powered by</div>
						<div><a style="color: #fff;" href="http://thegioitruyenthong.vn">Thế Giới Truyền Thông</a></div>
				</div>
			</div>
		</div>
		
	</div>
   
	</div></div>




<div style="display:none">
<!-- BEGIN: Powered by Supercounters.com -->
<center><script type="text/javascript" src="http://widget.supercounters.com/tab.js"></script><script type="text/javascript">var sc_tab_var = sc_tab_var || [];sc_tab(1127748,"bottom","center")</script><br><noscript><a href="http://www.supercounters.com/">Tumblr Online Counter</a></noscript>
</center>
<!-- END: Powered by Supercounters.com -->
<script id="_waubg0">var _wau = _wau || []; _wau.push(["classic", "uelfpl5vzm4q", "bg0"]);
(function() {var s=document.createElement("script"); s.async=true;
s.src="http://widgets.amung.us/classic.js";
document.getElementsByTagName("head")[0].appendChild(s);
})();</script>

<style> #sctabimg {display:none !important}</style>
http://whos.amung.us/stats/uelfpl5vzm4q/
http://www.supercounters.com/stats/1127748
</div>
	</body>
	</html>
