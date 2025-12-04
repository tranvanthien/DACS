
<div class="box_content">

<form method="post" enctype="multipart/form-data" action="<?php echo $page->getCurrentSEOUrl();?>">
<table class="adminform" style="width: 700px;">
	<tbody>
    
	<tr>
		<td>
        <label for="Title">Tiêu đề website</label></td>
		
		<td>&nbsp<input class="input" type="text" name="Title" id="Title" value="<?php echo $item->Title;?>" style="width: 500px;">
		</td>
	</tr>
    
    <tr>
		<td>
        <label for="MetaDescription">Meta description</label></td>
		
		<td>&nbsp<input class="input" type="text" name="MetaDescription" id="MetaDescription" style="width: 500px;" value="<?php echo $item->MetaDescription;?>">
		</td>
	</tr>
    
    <tr>
		<td>
        <label for="MetaKeywords">Meta keywords</label></td>
		
		<td>&nbsp<input class="input" type="text" name="MetaKeywords" id="MetaKeywords" style="width: 500px;" value="<?php echo $item->MetaKeywords;?>">
		</td>
	</tr>
    
    <tr>
		<td>
        <label for="MetaAbstract">Meta abstract</label></td>
		
		<td>&nbsp<input class="input" type="text" name="MetaAbstract" id="MetaAbstract" style="width: 500px;" value="<?php echo $item->MetaAbstract;?>">
		</td>
	</tr>    
    

	
	<tr>
		<td></td>
		<td><input class="button" type="submit" name="update" value="Cập nhật" />
		<input type="hidden" name="pagesettingtask" value="save" />            
            
												                        </td>

</tr></tbody></table>
</form>
</div>
