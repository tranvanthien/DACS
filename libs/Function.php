<?php

function getFileType($path)
{
	$pathinfo = pathinfo($path);

	if ($pathinfo['extension'] == 'docx') return 'doc';
	if ($pathinfo['extension'] == 'xlsx') return 'xls';
	if ($pathinfo['extension'] == 'pptx') return 'ppt';
	if ($pathinfo['extension'] == 'rar') return 'zip';

	return $pathinfo['extension'];
}

function getFileName($path)
{
	$pathinfo = pathinfo($path);
	return $pathinfo['basename'];
}

function getFormInput($name, $default = '')
{
	return isset($_POST[$name]) ? filterFormInput($_POST[$name]) : $default;
}

function getQueryStringInput($name, $default = '')
{
	return isset($_GET[$name]) ? filterFormInput($_GET[$name]) : $default;
}

function getInput($name, $default = '')
{
	if (isset($_GET[$name])) return filterFormInput($_GET[$name]);
	if (isset($_POST[$name])) return filterFormInput($_POST[$name]);
	return $default;
}

function getInt($name, $default = 0)
{
	return intval(getInput($name, $default));
}

function filterFormInput($string)
{
	if (!get_magic_quotes_gpc()) {
		$string = @addslashes($string);
	}

	return trim(htmlspecialchars($string));
}

function stripslashes_deep($value)
{
	if (is_array($value)) {
		return array_map('stripslashes_deep', $value);
	}

	if (is_object($value)) {
		$props = get_object_vars($value);
		$obj = new StdClass;

		foreach ($props as $key => $val) {
			$obj->$key = stripslashes($val);
		}
		return $obj;
	}

	return stripslashes($value);
}

function numberWithDot($number)
{
	return number_format($number, 0, ',', '.');
}

function upload($file_id, $folder = "", $types = "")
{
	if (!isset($_FILES[$file_id]) || !$_FILES[$file_id]['name']) {
		return ['', 'Không xác định được file!'];
	}

	$file_title = $_FILES[$file_id]['name'];

	// Tách phần mở rộng
	$ext_arr = explode(".", basename($file_title));
	$ext = strtolower(end($ext_arr));

	// Tạo tên mới
	$uniqer = substr(md5(uniqid(rand(), true)), 0, 5);

	// Kiểm tra hàm unsignVietnameseChar
	if (function_exists('unsignVietnameseChar')) {
		$file_title = unsignVietnameseChar($file_title);
	}

	$file_title = str_replace(' ', '', $file_title);
	$file_name  = $uniqer . '_' . $file_title;

	// Kiểm tra định dạng file
	if ($types) {
		$all_types = explode(",", strtolower($types));

		if (!in_array($ext, $all_types)) {
			return ['', "'" . $_FILES[$file_id]['name'] . "' không đúng định dạng!"];
		}
	}

	// Xử lý thư mục
	if ($folder != "") {
        $folder = rtrim($folder, "/\\");

        if (!is_dir($folder)) {
            if (!@mkdir($folder, 0777, true)) {
                return ['', "Không thể tạo thư mục upload!"];
            }
        }

        if (!is_writable($folder)) {
            if (!@chmod($folder, 0777)) {
                return ['', "Thư mục không có quyền ghi!"];
            }
        }

		$folder .= '/';
	}

	$uploadfile = $folder . $file_name;

	// Upload file
	if (!move_uploaded_file($_FILES[$file_id]['tmp_name'], $uploadfile)) {
		return ['', "Không thể upload file '" . $_FILES[$file_id]['name'] . "'"];
	}

	if (!$_FILES[$file_id]['size']) {
		@unlink($uploadfile);
		return ['', "Không tìm thấy nội dung file!"];
	}

	@chmod($uploadfile, 0777);

	return [$file_name, ''];
}

function findCharPosOffset($string, $char, $offset)
{
	$length = strlen($string);

	for ($i = 0, $j = 0; $i < $length; $i++) {
		if ($string[$i] == $char) {
			$j++;
			if ($j == $offset) return $i;
		}
	}

	return -1;
}

function substring($string, $offset)
{
	$length = findCharPosOffset($string, ' ', $offset);
	if ($length == -1) return $string;
	return substr($string, 0, $length);
}

function substringWithKses($string, $offset)
{
	return substring(kses($string), $offset);
}

function checkNumberTag($content, $tag)
{
	$begin = substr_count($content, '<' . $tag);
	$end   = substr_count($content, '</' . $tag . '>');

	if ($begin > $end) {
		for ($i = 0; $i < ($begin - $end); $i++) {
			$content .= "</$tag>";
		}
	}

	if ($begin < $end) {
		for ($i = 0; $i < ($end - $begin); $i++) {
			$content = "<$tag>" . $content;
		}
	}

	return $content;
}
