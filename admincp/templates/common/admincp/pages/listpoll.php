
<div class="box_content">        
        <?php if($list != null):?>
        <table class="adminlist">
            <thead>
                <tr>
                    <th width="20">#</th>				                    
                    <th width="150" class="title" nowrap="nowrap">Tên</th>
                    <th width="150" class="title" nowrap="nowrap">Câu hỏi</th>
                    <th width="200" class="title" nowrap="nowrap">Các phương án</th>
                    <th width="50" class="title" nowrap="nowrap">Số lượt bầu chọn</th>
                    <th width="100" class="title" nowrap="nowrap">Ngày cập nhật</th>
                    <th width="60">Tùy chọn</th>
                    
                </tr>
            </thead>
            
            <tbody>
            <?php $i = 0; 
			foreach($list as $item):?>
			<tr class="row<?php echo $i;$i = !$i;?>">
                    <td width="20" align="center"><?php echo $item->VoteID;?></td>
                    <td width="150" class="title" nowrap="nowrap"><?php echo $item->Name;?></td>
                    <td width="150" class="title" nowrap="nowrap"><?php echo $item->Content;?></td>
                    <td width="200" class="title" nowrap="nowrap">
                    <?php foreach($item->choices as $choice):?>
                        - <?php echo $choice->Content;?> (<?php echo $choice->Percent;?>%) <br />
                    <?php endforeach;?>
                    </td>
                    <td width="50" align="center"><?php echo $item->TotalVote;?></td>
                    <td width="100" class="title" nowrap="nowrap"><?php echo Date::MysqlDateToFormat($item->CreatedOn, 'd-m-Y h:i A');?></td>
                    <td width="60" align="center">
	                    <a href="<?php $page->getCurrentSEOUrl();?>pagepolltask-edit/<?php echo $item->VoteID;?>/"><img src="<?php echo ADMINCP_URL;?>images/edit.png"></a>	                  	                          	
                    </td>
                   
                   
            </tr>
            <?php endforeach;?>
			</tbody>
        </table>
        <?php else:?>
        <div>Không có cuộc bầu chọn nào!</div>
        <?php endif;?>
        <div style="margin-left:300px; padding-bottom: 20px;"></div></div>