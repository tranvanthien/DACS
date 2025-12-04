<script language="javascript">
var BASE_URL = '<?php echo ADMINCP_URL;?>';
$(document).ready(function() {
    $("#category").change(function(){
        if($(this).val() == 0)
            location.href = BASE_URL+"danh-muc/";
        else 
            location.href = BASE_URL+"danh-muc/"+$(this).val()+"/";
    }); 
});
</script>

<div class="box_content">
<div style="clear: both;">
                
        <div style="float: right;">
        <label>Danh mục : </label> 
        
        <select name="category" id="category">
        <option value="0">Tất cả</option>
        <?php 
        foreach($categories as $cate):?>
					<?php 
					if($categoryID == $cate['id']) $selected = 'selected="selected"'; else $selected='';
                    ?>
					<option value="<?php echo $cate['id'];?>"<?php echo $selected;?>><?php echo $cate['name'];?></option>
			<?php endforeach;?>
        </select>
        
        </div>
   
        </div>
        <br /><br />        
        <?php if($list != null):?>
        <table class="adminlist">
            <thead>
                <tr>
                    <th width="20">#</th>
					<th width="70" class="title" nowrap="nowrap">Ảnh</th>
                    <th width="80" class="title" nowrap="nowrap">Tên</th>
                    <th width="130" class="title" nowrap="nowrap">Danh mục cha</th>
                    <th width="20" class="title" nowrap="nowrap">Danh mục hot</th>
                    <th width="20" class="title" nowrap="nowrap">Sắp xếp</th>
                    <th width="100" class="title" nowrap="nowrap">Ngày cập nhật</th>
                    <th width="60">Tùy chọn</th>
                </tr>
            </thead>
            <tbody>
            <?php $i = 0;
			foreach($list as $item):?>
			<tr class="row<?php echo $i;$i = !$i;?>">
                    <td width="20" align="center"><?php echo $item->CategoryID;?></td>
                    <td width="70" class="title" align="center"><img src="<?php echo $item->Image;?>"width="66"height="66" /></td>
                    <td  class="title" nowrap="nowrap" style="font-size:12px;font-weight:bold;"><a href="<?php echo ADMINCP_URL;?>danh-muc/pageproductcategorytask-edit/<?php echo $item->CategoryID;?>/"><?php echo $item->Name;?></a></td>
                    <td width="130" class="title" nowrap="nowrap"><?php echo $item->ParentCategory;?></td>                    
                    <td width="20" class="title" nowrap="nowrap" align="center"><?php echo $item->HotCategory;?></td>
                    <td width="20" class="title" nowrap="nowrap" align="center"><?php echo $item->DisplayOrder;?></td>
                    <td width="100" class="title" nowrap="nowrap"><?php echo Date::MysqlDateToFormat($item->CreatedOn, 'd-m-Y h:i A');?></td>
                    <td width="60" align="center">
	                    <a href="<?php echo ADMINCP_URL;?>danh-muc/pageproductcategorytask-edit/<?php echo $item->CategoryID;?>/"><img src="<?php echo ADMINCP_URL;?>images/edit.png" /></a>               
	                    <a onclick="return confirm('Tất cả danh mục con và sản phẩm trong danh mục này sẽ bị xóa, bạn có chắc chắn muốn xóa không ?');" href="<?php echo ADMINCP_URL;?>danh-muc/pageproductcategorytask-remove/<?php echo $item->CategoryID;?>/"><img src="<?php echo ADMINCP_URL;?>images/delete.png" /></a>     	
                    </td>
            </tr>
            <?php endforeach;?>
			</tbody>
        </table>
        <?php endif;?>
        <div style="margin-left:300px; padding-bottom: 20px;"></div></div>