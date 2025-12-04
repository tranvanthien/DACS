<?php
$linkRss = array();
$linkRss[] = "http://vnexpress.net/ListFile/Weather/sonla.xml";
$linkRss[] = "http://vnexpress.net/ListFile/Weather/hanoi.xml";
$linkRss[] = "http://vnexpress.net/ListFile/Weather/danang.xml";
$linkRss[] = "http://vnexpress.net/ListFile/Weather/nhatrang.xml";
$linkRss[] = "http://vnexpress.net/ListFile/Weather/hcm.xml";
$id=$_REQUEST['id'] ? $_REQUEST['id'] : "";

if ($id != "")
{
$content = file_get_contents($linkRss[$id]);
$parser = xml_parser_create();
xml_parse_into_struct($parser, $content, $xml);
?>
<table border="0"align="center">
<tr>
<td>
<img src="http://vnexpress.net/Images/Weather/<?php echo $xml[1]['value']; ?>" align="center" />
<img src="http://vnexpress.net/Images/Weather/<?php echo $xml[3]['value']; ?>" align="center" />
<img src="http://vnexpress.net/Images/Weather/<?php echo $xml[5]['value']; ?>" align="center" />
<img src="http://vnexpress.net/Images/Weather/c.gif" align="center" />
</td>
</tr>
<tr cellpadding=3 >
<td cellpadding=3>
<p> <?php echo $xml[13]['value']; ?></p>
</td>
</tr>
</table>
<?
}
?>