<script language="javascript">
var BASE_URL = '<?php echo $page->getCurrentSEOUrl();?>';
$(document).ready(function() {
    $("#searchBtn").click(function(){
        var keywords = $.trim($("#keywords").val());
        
        if(keywords == '')
        {
            alert("Bạn cần nhập từ khóa để tìm!");
            $("#keywords").focus();
            return;
        }
        
        location.href = BASE_URL+"tim-kiem/"+encodeURIComponent(keywords)+"/";         
    });
    
     
});
</script>
<br />
<div style="clear: both;margin-left:50px;">
        <div style="float: left;">
        <label>Tìm kiếm : </label> <input type="text"value="<?php echo $keywords;?>"name="keywords" style="width: 100px;"id="keywords" /> <input type="button"id="searchBtn"value="Go" class="button" />
        </div>
</div>
<br /><br />
<div class="box_content">        
        <?php if($list != null):?>
        <table class="adminlist">
            <thead>
                <tr>
                    <th width="20">#</th>
					<th width="70" class="title" nowrap="nowrap">Ảnh</th>                    
                    <th width="100" class="title" nowrap="nowrap">Tiêu đề</th>
                    <th width="200" class="title" nowrap="nowrap">Nội dung</th>
                    <th width="60" class="title" nowrap="nowrap">Lượt xem</th>
                    <th width="100" class="title" nowrap="nowrap">Ngày cập nhật</th>
                    <th width="60">Tùy chọn</th>
                    
                </tr>
            </thead>
            
            <tbody>
            <?php $i = 0; 
			foreach($list as $item):?>
			<tr class="row<?php echo $i;$i = !$i;?>">
                    <td width="20" align="center"><?php echo $item->NewsID;?></td>
                    <td width="70" class="title" align="center"><img src="<?php echo $item->Image;?>"width="66"height="66" /></td>
                    <td width="100" class="title" nowrap="nowrap"><?php echo $item->Name;?></td>
                    <td width="200" class="title" nowrap="nowrap"><?php echo substring($item->ShortContent, 16);?>...</td>
                    <td width="60" class="title" nowrap="nowrap" align="center"><?php echo $item->View;?></td>
                    <td width="100" class="title" nowrap="nowrap"><?php echo Date::MysqlDateToFormat($item->UpdatedOn, 'd-m-Y h:i A');?></td>
                    <td width="60" align="center">
	                    <a href="<?php $page->getCurrentSEOUrl();?>pagenewstask-edit/<?php echo $item->NewsID;?>/"><img src="<?php echo ADMINCP_URL;?>images/edit.png"></a>
	                    
	                    <a onclick="return confirm('Bạn có chắc chắn muốn xóa không ?');" href="<?php echo $pageUrl;?>pagenewstask-remove/<?php echo $item->NewsID;?>/"><img src="<?php echo ADMINCP_URL;?>images/delete.png"></a>
	                          	
                    </td>
                   
                   
            </tr>
            <?php endforeach;?>
			</tbody>
        </table>
        <?php else:?>
        <div>Không có tin nào!</div>
        <?php endif;?>
        <div style="margin-left:300px; padding-bottom: 20px;"></div></div>