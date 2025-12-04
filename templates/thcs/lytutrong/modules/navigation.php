<!-- THONG TIN -->
<br/>
<div class="bg-left-top">
	<div class="cu2">
        <div class="book-star-icon"></div>
		<div style="padding-top:30px; text-align:center;color:#FFF;">THÔNG TIN</div>
	</div>
</div>

<div class="bg-left-body">
	<ul class="navi<?php echo " ".$page->getLevel(1);?>">
        <li class="gioi-thieu f9"><a href="<?php echo BASE_URL;?>gioi-thieu/">Giới thiệu</a></li>
		<li class="thong-tin-truong"><a href="<?php echo BASE_URL;?>thong-tin/thong-tin-truong/">Thông tin trường</a></li>
		<li class="tin-giao-duc f9"><a href="<?php echo BASE_URL;?>tin-tuc/tin-giao-duc/">Tin giáo dục</a></li>
		<li class="lich-cong-tac"><a href="<?php echo BASE_URL;?>tin-tuc/lich-cong-tac/">Lịch công tác</a></li>
        <li class="hoat-dong-doan-the f9"><a href="<?php echo BASE_URL;?>thong-tin/hoat-dong-doan-the/">Hoạt động đoàn thể</a></li>
        <li class="cong-tac-chuyen-mon"><a href="<?php echo BASE_URL;?>thong-tin/cong-tac-chuyen-mon/">Công tác chuyên môn</a></li>
        <li class="cham-soc-suc-khoe f9"><a href="<?php echo BASE_URL;?>thong-tin/cham-soc-suc-khoe/">Chăm sóc sức khỏe</a></li>
		<li class="trao-doi-kinh-nghiem"><a href="<?php echo BASE_URL;?>thu-vien-dien-tu/trao-doi-kinh-nghiem/">Trao đổi kinh nghiệm</a></li>
        <li class="video-clip f9"><a href="<?php echo BASE_URL;?>thong-tin/video-clip/">Video clip</a></li>
        <li class="giao-an-dien-tu"><a href="<?php echo BASE_URL;?>thu-vien-dien-tu/giao-an-dien-tu/">Giáo án điện tử</a></li>
		<li class="van-ban-nganh f9"><a href="<?php echo BASE_URL;?>thu-vien-dien-tu/van-ban-nganh/">Văn bản ngành</a></li>
	</ul>
</div>
<!--
<div class="bg-left-top">
<div class="cu2">
    
	<div style="padding-top:10px; text-align:center; color:#FFF;">GÓC HỌC SINH</div>
</div>
</div>
<div class="bg-left-body">
<ul class="navi<?php echo " ".$page->getLevel(1);?>">
	<li class="de-thi"><a href="<?php echo BASE_URL;?>thu-vien-dien-tu/de-thi/">Đề thi</a></li>
	<li class="tu-lieu-truyen-thong"><a href="<?php echo BASE_URL;?>thu-vien-dien-tu/tu-lieu-truyen-thong/">Tư liệu truyền thông</a></li>								
</ul>
</div>
-->
<!-- THAM DO Y KIEN -->
					
<script type="text/javascript" src="<?php echo BASE_URL;?>js/jquery.mousewheel-3.0.4.pack.js"></script>
<script type="text/javascript" src="<?php echo BASE_URL;?>js/jquery.fancybox-1.3.4.pack.js"></script>
<script type="text/javascript">
$(document).ready(function() {
function vote()
{
    if($('input:checked').length == 0)
    {
        $.fancybox.cancel();
        jAlert("Bạn phải chọn phương án!", "Thông báo");
        return false;
    }
    else
    {
        $("#voteBtn").attr('href', $("#voteBtn").attr('href') + $('input[name=choice]:checked').val() + "/");
        
        return true;
    }                                     
}
$("#voteBtn").fancybox({onStart:vote});
$("#viewResultBtn").fancybox();								
});
</script>
<link rel="stylesheet" type="text/css" href="<?php echo BASE_URL;?>css/jquery.fancybox-1.3.4.css" media="screen" />
<div class="bg-left-top">
<div class="cu2">
    <div class="book-pencil-icon"></div>
	<div style="padding-top:30px;padding-left:40px; text-align:center; color:#FFF;">THĂM DÒ Ý KIẾN</div>
</div>
</div>
<div class="bg-left-body">
<div style="overflow:hidden; padding:0px 5px 0px 5px;">			
<div style="font-weight:bold; text-align:left;margin:10px 0px 10px 0px;"><?php echo $vote->Content;?></div>
<div class="clearfix">				
<?php if(sizeof($vote->choices) > 0):?>
<?php foreach($vote->choices as $key => $choice):?>
<div style="float:left; width:200px">
		<div style="width:20px; height:20px;float:left">
			<input id="vote4" name="choice" type="radio" value="<?php echo $key;?>" />
		</div>
		<div style="width:160px; float:left; height:20px;margin-top:3px; margin-left:10px; text-align:left;"> 
			<label for="vote4"><?php echo $choice->Content;?></label>
		</div> 
	</div>
<?php endforeach;?>
<?php endif;?>

	
</div>			
<div class="clearfix">
<div class="btn" style="float:left;">
	
	<a style="padding:3px 3px 4px 10px; color:#00;" id="voteBtn" href="<?php echo BASE_URL;?>poll/vote/<?php echo $vote->VoteID;?>/">
		Bầu chọn
	</a>
</div>

<div class="btn" style="float:left; margin-left:2px;">
	
	<a style="padding:3px 3px 4px 10px; color:#000;" id="viewResultBtn" href="<?php echo BASE_URL;?>poll/view-result/<?php echo $vote->VoteID;?>/">
		Kết quả
	</a>
</div>										
</div>
</div>
</div>