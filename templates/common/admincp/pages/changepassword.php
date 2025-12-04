
<div class="box_content">

<form method="post" enctype="multipart/form-data" action="<?php echo $page->getCurrentSEOUrl();?>">
<table class="adminform" style="width: 900px;">
	<tbody>
	<tr>
		<td style="width: 150px;"><label for="OldPassword">Mật khẩu cũ</label></td>
		
		<td>&nbsp<input class="input" type="password" name="OldPassword" id="OldPassword" style="width:150px;" value="">
		</td>
	</tr>
    
    <tr>
		<td style="width: 150px;"><label for="NewPassword">Mật khẩu mới</label></td>
		
		<td>&nbsp<input class="input" type="password" name="NewPassword" id="NewPassword" style="width:150px;" value="">
		</td>
	</tr>
    
    <tr>
		<td style="width: 150px;"><label for="ConfirmPassword">Xác nhận mật khẩu mới</label></td>
		
		<td>&nbsp<input class="input" type="password" name="ConfirmPassword" id="ConfirmPassword" style="width:150px;" value="">
		</td>
	</tr>
	

	<tr>
		<td></td>
		<td><input class="button" type="submit" name="update" value="Thay đổi">
		<input type="hidden" name="pagechangepasswordtask" value="save">            
            
												                        </td>

</tr></tbody></table>
</form>
</div>
