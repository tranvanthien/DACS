
<div class="box_content">

<form method="post" enctype="multipart/form-data" action="<?php echo $page->getCurrentSEOUrl();?>">
<table class="adminform" style="width: 900px;">
	<tbody>
	<tr>
		<td style="width: 150px;"><label for="Name">Tiêu đề<font style="color: red">*</font></label></td>
		
		<td>&nbsp<input class="input" type="text" name="Name" id="Name" style="width:500px;" value="<?php echo $item->Name;?>">
		</td>
	</tr>
	
	<tr>
		<td><label for="Image">Ảnh<font style="color: red">*</font></label></td>
		
		<td>
		<?php if($item->Image != ''):?>
		<img src="<?php echo $item->Image;?>" width="100" /><br />
		<?php else:?>
		Không có ảnh
		<?php endif;?>
		&nbsp<input class="input" type="file" name="Image" id="Image" />
		</td>
	</tr>
	
	<tr>
		<td><label for="Price">Giá<font style="color: red">*</font></label></td>
		
		<td>&nbsp<input class="input" type="text" name="Price" id="Price" style="width:100px;" value="<?php echo $item->Price;?>"> VNĐ
		</td>
	</tr>	
	<tr>
		<td><label for="ShortDescription">Miêu tả ngắn<font style="color: red">*</font></label></td>
		
		<td>&nbsp<textarea name="ShortDescription" id="ShortDescription" style="width:300px;height:120px;"><?php echo $item->ShortDescription;?></textarea>
		</td>
	</tr>
	
	
	<!--
	<tr>
		<td colspan="2">
		<hr>
		</td>
	</tr>
	-->
	<tr>
		<td><label for="FullDescription">Miêu tả đầy đủ<font style="color: red">*</font></label></td>
		<td>
		<textarea name="FullDescription" id="FullDescription">
		<?php echo $item->FullDescription;?>
		</textarea>
		</td>
		
	</tr>

	<tr>
		<td></td>
		<td><input class="button" type="submit" name="update" value="Cập nhật">
		<?php if($item != null):?>
        <input type="hidden" name="itemId" value="<?php echo $item->ProductID;?>">
        <?php endif;?>
		<input type="hidden" name="pageproducttask" value="save">            
            
												                        </td>

</tr></tbody></table>
</form>
</div>

<script type="text/javascript" src="<?php echo ADMINCP_URL;?>js/tiny_mce/tiny_mce.js"></script>
<script type="text/javascript">
	tinyMCE.init({
		width  : "700",
		height : "400",
		// General options
		mode : "exact",
		theme : "advanced",
		elements : "FullDescription",
		plugins : "safari,pagebreak,style,layer,table,advhr,advimage,advlink,emotions,iespell,insertdatetime,preview,media,searchreplace,print,contextmenu,paste,directionality,fullscreen,noneditable,visualchars,nonbreaking,xhtmlxtras,template,inlinepopups",
		valid_elements : "*[*]",
			
		// Theme options
		theme_advanced_buttons1 : "save,newdocument,|,bold,italic,underline,strikethrough,|,justifyleft,justifycenter,justifyright,justifyfull,|,styleselect,formatselect,fontselect,fontsizeselect",
		theme_advanced_buttons2 : "cut,copy,paste,|,search,replace,|,bullist,numlist,|,outdent,indent,blockquote,|,undo,redo,|,link,unlink,anchor,image,code,|,insertdate,inserttime,preview,|,forecolor,backcolor",
		theme_advanced_buttons3 : "tablecontrols,|,hr,removeformat,visualaid,|,sub,sup,|,charmap,emotions,media,advhr,|,fullscreen",
		
		theme_advanced_toolbar_location : "top",
		theme_advanced_toolbar_align : "left",
		theme_advanced_statusbar_location : "bottom",
		theme_advanced_resizing : true,

		// Example word content CSS (should be your site CSS) this one removes paragraph margins
		content_css : "css/word.css",

		// Drop lists for link/image/media/template dialogs
		template_external_list_url : "lists/template_list.js",
		external_link_list_url : "lists/link_list.js",
		external_image_list_url : "lists/image_list.js",
		media_external_list_url : "lists/media_list.js",

		// Replace values for the template plugin
		template_replace_values : {
			username : "Some User",
			staffid : "991234"
		}
	});
</script>
