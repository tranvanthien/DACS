<script language="javascript">
var BASE_URL = '<?php echo ADMINCP_URL;?>';
$(document).ready(function() {
    $("#category").change(function(){
        location.href = BASE_URL+"san-pham/"+$(this).val()+"/";
    }); 
});
</script>

<div class="box_content">
        <div style="clear: both;">
        <div style="float: right;">
        <label>Danh mục : </label> 
        
        <select name="category" id="category">
        <option value="0">Tất cả</option>
        <?php foreach($categories as $cate):?>
					<?php if($cate['child'] != ''):
                    $selected = '';
					if($categoryID == $cate['id']) $selected = ' selected';
                    ?>
					<option value="<?php echo $cate['id'];?>"<?php echo $selected;?>><?php echo $cate['name'];?></option>
					<?php
					
					foreach($cate['child'] as $cate):
					$selected = '';
					if($categoryID == $cate['id']) $selected = ' selected';
					?>
					<option value="<?php echo $cate['id'];?>"<?php echo $selected;?>>&nbsp;&nbsp;&nbsp;<?php echo $cate['name'];?></option>	
					<?php endforeach;?>
	
					<?php else:
					$selected = '';
					if($categoryID == $cate['id']) $selected = ' selected';
					?>
					?>
					<option value="<?php echo $cate['id'];?>"<?php echo $selected;?>><?php echo $cate['name'];?></option>
					<?php endif;?>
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
                    <th width="100" class="title" nowrap="nowrap">Tên</th>
                    <th width="130" class="title" nowrap="nowrap">Miêu tả</th>
                    <th width="70" class="title" nowrap="nowrap">Giá</th>
                    <th width="60" class="title" nowrap="nowrap">Danh mục</th>
                    <th width="100" class="title" nowrap="nowrap">Ngày cập nhật</th>
                    <th width="60">Tùy chọn</th>
                    
                </tr>
            </thead>
            
            <tbody>
            <?php $i = 0;
			foreach($list as $item):?>
			<tr class="row<?php echo $i;$i = !$i;?>">
                    <td width="20" align="center"><?php echo $item->ProductID;?></td>
                    <td width="70" class="title" align="center"><img src="<?php echo $item->Image;?>"width="66"height="66" /></td>
                    <td width="100" class="title" nowrap="nowrap"><?php echo $item->Name;?></td>
                    <td width="200" class="title" nowrap="nowrap"><?php echo substring($item->ShortDescription, 15);?>...</td>
                    <td width="70" class="title" nowrap="nowrap" align="center"><?php echo $item->Price;?> VNĐ</td>
                    <td width="60" class="title" nowrap="nowrap" align="center"><?php echo $item->CName;?></td>
                    <td width="100" class="title" nowrap="nowrap"><?php echo Date::MysqlDateToFormat($item->UpdatedOn, 'd-m-Y h:i A');?></td>
                    <td width="60" align="center">
	                    <a href="<?php echo ADMINCP_URL;?><?php echo $page->getLevel(1);?>/pageproducttask-edit/<?php echo $item->ProductID;?>/"><img src="<?php echo ADMINCP_URL;?>images/edit.png"></a>
	                    
	                    <a onclick="return confirm('Bạn có chắc chắn muốn xóa không ?');" href="<?php echo ADMINCP_URL;?><?php echo $page->getLevel(1);?>/pageproducttask-remove/<?php echo $item->ProductID;?>/"><img src="<?php echo ADMINCP_URL;?>images/delete.png"></a>
	                          	
                    </td>
                   
                   
            </tr>
            <?php endforeach;?>
			</tbody>
        </table>
        <?php else:?>
        <div>Không có sản phẩm nào!</div>
        <?php endif;?>
        <div style="margin-left:300px; padding-bottom: 20px;"></div></div>