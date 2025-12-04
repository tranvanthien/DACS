<?php
require_once('../../config.php');
error_reporting(0);
 //upload.php  
 //echo 'done';  
 $output = '';  
 
 
 $sdir = date("Y", time())."/".date("m", time())."/".date("d", time())."/";


$target_dir = "uploads/".$sdir.time() ."_";
$target_file = "../../". $target_dir;


if(isset($_FILES['file']['name'][0]) && $_FILES['file']['name'][0] != null)  
{  
      //echo 'OK';  
      foreach($_FILES['file']['name'] as $keys => $values)  
      {  
	  
	 
		if(is_dir($target_file ) == false)
		{
		
			mkdir($target_file , 0777, TRUE);
		}
		
		if (strpos($values, '.jpg') !== false || strpos($values, '.JPG') !== false || strpos($values, '.png') !== false || strpos($values, '.PNG') !== false || strpos($values, '.gif') !== false || strpos($values, '.GIF') !== false || 
		strpos($values, '.pdf') !== false || strpos($values, '.zip') !== false || strpos($values, '.docx') !== false || strpos($values, '.doc') !== false || strpos($values, '.xls') !== false || strpos($values, '.xlsx') !== false){
           if(move_uploaded_file($_FILES['file']['tmp_name'][$keys], $target_file.'' . $values))  
           {
				$url = BASE_URL . $target_dir . $values;

				if (strpos($values, '.pdf') !== false || strpos($values, '.zip') !== false || strpos($values, '.docx') !== false || strpos($values, '.doc') !== false || strpos($values, '.xls') !== false || strpos($values, '.xlsx') !== false) {
					$output .= '<a href="'.BASE_URL.$target_dir.$values.'">File đính kèm</a>';
				}else if (strpos($values, '.jpg') !== false || strpos($values, '.JPG') !== false || strpos($values, '.png') !== false || strpos($values, '.PNG') !== false || strpos($values, '.gif') !== false || strpos($values, '.GIF') !== false){
					$output .= '
					<div style="margin-bottom: 20px;">
						<img src="'.$url.'" class="img-responsive" style="max-width:300px; margin-bottom: 10px;" />
						<input type="text" value="'.$url.'" class="form-control" readonly onclick="this.select();" />
					</div>';
				}
           }  
		}else{
			$output .= "Không cho phép";
		}
      }  
} else {
    $output .= '<div style="margin-bottom: 20px;"><img src="'.BASE_URL.'uploads/default/default.jpg" class="img-responsive" style="max-width:300px; margin-bottom: 10px;" /><input type="text" value="'.BASE_URL.'uploads/default/default.jpg" class="form-control" readonly onclick="this.select();" /></div>';
}

echo $output;  
 ?>  