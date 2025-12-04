
<div class="box_content">

<form method="post" enctype="multipart/form-data" action="<?php echo $page->getCurrentSEOUrl();?>">
<table class="adminform" style="width: 700px;">
	<tbody>
    <?php if($list != null):?>
    <?php foreach($list as $item):?>
	<tr class="support_<?php echo $item->SupportID;?>">
		<td>
        <label for="YM_<?php echo $item->SupportID;?>">Y!M</label></td>
		
		<td>&nbsp<input class="input" type="text" name="YM_<?php echo $item->SupportID;?>" id="YM_<?php echo $item->SupportID;?>" size="40" maxlength="255" value="<?php echo $item->YM;?>">
		</td>
	</tr>
    
    <tr class="support_<?php echo $item->SupportID;?>">
		<td>
        <label for="YM_<?php echo $item->SupportID;?>">Skype</label></td>
		
		<td>&nbsp<input class="input" type="text" name="Skype_<?php echo $item->SupportID;?>" id="Skype_<?php echo $item->SupportID;?>" size="40" maxlength="255" value="<?php echo $item->Skype;?>">
		</td>
	</tr>
    
    
    <tr class="support_<?php echo $item->SupportID;?>">
		<td>
        <label for="FullName_<?php echo $item->SupportID;?>">Tên</label></td>
		
		<td>&nbsp<input class="input" type="text" name="FullName_<?php echo $item->SupportID;?>" id="FullName_<?php echo $item->SupportID;?>" size="40" maxlength="255" value="<?php echo $item->FullName;?>">
		</td>
	</tr>
	
    <tr class="support_<?php echo $item->SupportID;?>">
		<td>
        <label for="Phone_<?php echo $item->SupportID;?>">Số điện thoại</label></td>
		
		<td>&nbsp<input class="input" type="text" name="Phone_<?php echo $item->SupportID;?>" id="Phone_<?php echo $item->SupportID;?>" size="40" maxlength="255" value="<?php echo $item->Phone;?>">
		</td>
	</tr>
	
    <tr class="support_<?php echo $item->SupportID;?>">
		<td>
        <label for="Message_<?php echo $item->SupportID;?>">Tin nhắn</label></td>
		
		<td>&nbsp<input class="input" type="text" name="Message_<?php echo $item->SupportID;?>" id="Message_<?php echo $item->SupportID;?>" size="40" maxlength="255" value="<?php echo $item->Message;?>">
		</td>
	</tr>
	
	
	<tr class="support_<?php echo $item->SupportID;?>">
		<td colspan="2">
		<hr>
		</td>
	</tr>
    <?php endforeach;?>
	<?php endif;?>
	
	<tr>
		<td></td>
		<td><input class="button" type="submit" name="update" value="Cập nhật" />
		<input type="hidden" name="pageyahoosupporttask" value="save" />            
            
												                        </td>

</tr></tbody></table>
</form>
</div>
