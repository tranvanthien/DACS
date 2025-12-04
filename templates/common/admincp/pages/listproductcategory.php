<div class="box_content">        
        <?php if($list != null):?>
        <table class="adminlist">
            <thead>
                <tr>
                    <th width="20">#</th>
					<th width="70" class="title" nowrap="nowrap">Ảnh</th>
					<th width="130" class="title" nowrap="nowrap">Danh mục cha</th>                    
                    <th width="80" class="title" nowrap="nowrap">Tên</th>
                    <th width="100" class="title" nowrap="nowrap">Miêu tả</th>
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
                    <td width="20" align="center"><?php echo $item->ProductID;?></td>
                    <td width="70" class="title" align="center"><img src="<?php echo $item->Image;?>"width="66"height="66" /></td>
                    <td width="130" class="title" nowrap="nowrap"><?php echo $item->ParentCategory;?></td>
                    <td width="80" class="title" nowrap="nowrap"><?php echo $item->Name;?></td>
                    <td width="100" class="title" nowrap="nowrap" align="center"><?php echo $item->Description;?></td>
                    <td width="20" class="title" nowrap="nowrap" align="center"><?php echo $item->HotCategory;?></td>
                    <td width="20" class="title" nowrap="nowrap" align="center"><?php echo $item->DisplayOrder;?></td>
                    <td width="100" class="title" nowrap="nowrap"><?php echo Date::MysqlDateToFormat($item->CreatedOn, 'd-m-Y h:i A');?></td>
                    <td width="60" align="center">
	                    <a href="<?php echo $pageUrl;?>pageproductcategorytask-edit/<?php echo $item->CategoryID;?>/"><img src="<?php echo ADMINCP_URL;?>images/edit.png"></a>
	                    
	                    <a onclick="return confirm('Tất cả danh mục con và sản phẩm trong danh mục này sẽ bị xóa, bạn có chắc chắn muốn xóa không ?');" href="<?php echo $pageUrl;?>pageproductcategorytask-remove/<?php echo $item->CategoryID;?>/"><img src="<?php echo ADMINCP_URL;?>images/delete.png"></a>     	
                    </td>
            </tr>
            <?php endforeach;?>
			</tbody>
        </table>
        <?php endif;?>
        <div style="margin-left:300px; padding-bottom: 20px;"></div></div>