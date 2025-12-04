<div class="box_content">        
        <?php if($list != null):?>
        <table class="adminlist">
            <thead>
                <tr>
                    <th width="20">#</th>                    
                    <th width="100" class="title" nowrap="nowrap">Tên</th>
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
                    <td width="20" align="center"><?php echo $item->ContentID;?></td>
                    <td width="100" class="title" nowrap="nowrap"><?php echo $item->Name;?></td>
                    <td width="200" class="title" nowrap="nowrap"><?php echo substringWithKses(htmlspecialchars_decode($item->Content), 15);?>...</td>
                    <td width="60" class="title" nowrap="nowrap" align="center"><?php echo $item->View;?></td>
                    <td width="100" class="title" nowrap="nowrap"><?php echo Date::MysqlDateToFormat($item->UpdatedOn, 'd-m-Y h:i A');?></td>
                    <td width="60" align="center">
                    	
	                    <a href="<?php echo $pageUrl;?>pagecontenttask-edit/<?php echo $item->ContentID;?>/"><img src="<?php echo ADMINCP_URL;?>images/edit.png"></a>
	                          	
                    </td>
                   
                    
            </tr>
            <?php endforeach;?>
			</tbody>
        </table>
        <?php endif;?>
        <div style="margin-left:300px; padding-bottom: 20px;"></div></div>