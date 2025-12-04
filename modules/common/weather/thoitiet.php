<script>
function GetDataUsingxmlHttpObject(url,id)
{
	if(document.getElementById)
	{
		x=(window.ActiveXObject)?new ActiveXObject("Microsoft.XMLHTTP"):new XMLHttpRequest();
	}
	if(x)
	{
		x.onreadystatechange=function()
		{
			el=document.getElementById(id);
			if(x.readyState==4&&x.status==200)
			{
				el.innerHTML='';
				el=document.getElementById(id);
				el.innerHTML= x.responseText;
			}
		}
		x.open("GET",url,true);
		x.send(null);
	}
}
function change(id)
{ 	
	GetDataUsingxmlHttpObject('/modules/common/weather/thoitietvnex.php?id='+ id,'noidung');
}
GetDataUsingxmlHttpObject('/modules/common/weather/thoitietvnex.php?id=2','noidung');
</script>
<?php
require_once('thoitietvnex.php');
?>
<table width="100%" border="0" cellspacing="0" cellpadding="0" align="center">
<tr>
<td><form name="form" method="post" action="">
<select name="select" onChange="change(this.value);">
<option value="2" selected="selected">Da Nang</option>
<option value="1">Ha Noi</option>
<option value="3">Nha Trang</option>
<option value="4">TP. Ho Chi Minh</option>

</select>
</form>
</td>
</tr>
<tr>
<td><div id="noidung"></div></td>
</tr>
</table>