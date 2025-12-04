<style>
.header a
{
    font-weight:bold;
    color:#474747;
}
.list-news
{
    padding:10px 10px 10px 10px;
}

.list-news .item
{
    margin-bottom:25px;
}

.list-news .title
{
    margin-bottom:10px;
}

.list-news .title a
{
    color:#213090;
    font-weight:bold;
}

.latest-news .title a
{
    color:#474747;
}
.latest-news .title a:hover
{
    color:#F48A0C;
}
</style>
<div class="ltt-detail-page" style="float:left;width:798px;">




<div class="latest-news box" style="width:798px;margin-bottom:12px;margin-left:0px;height:auto;">
			<div class="header-bar">
				<div class="star-icon"></div>
				<div class="title">
					<?php echo $page->getLevel(2) == 'mam-non' ? 'Mầm non' : ($page->getLevel(2) == 'tieu-hoc' ? 'Tiểu học' : 'THCS');?>
				</div>
                <div style="float: right;padding-top:7px;padding-right:10px;"><a href="<?php echo BASE_URL;?>danh-sach-cac-truong/">Danh sách các trường</a></div>
			</div>
			<div style="padding-bottom: 10px;">
            
            <?php 
            
            $schools = News::getNewsByCategoryPaging(array('gioi-thieu', $page->getLevel(2)), 1, $total, 50);?>
            
            <?php foreach($schools as $school):?>
            <div style="float: left;width:350px;margin-left:5px;margin-top:7px;">
            <div style="float: left;"><a href="<?php echo $school->Url;?>"><img src="<?php echo BASE_URL;?>images/truong-no-image.png" width="109" height="106" /></a></div>
            <div style="float: left;width:230px;margin-left:5px;margin-top:5px;">
            <div class="title"><a href="<?php echo $school->Url;?>"><?php echo $school->Name;?> </a></div>
            <div class="description"style="width:100px;">
            <?php echo htmlspecialchars_decode($school->ShortContent);?>
            
            </div>
            
            </div>
            </div>
            <?php endforeach;?>
            <div class="clearfix"></div>
            </div>
		
		</div>
        
  
        
        
<div style="text-align: left;">
<?php echo $pageNav;?>
</div>
</div>        
        