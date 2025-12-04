<?php


session_start();
error_reporting((0));
define('ADMINCP', true);

require_once('../require.php');


$quangcao1 = "../quangcao_1.html";
$quangcao2 = "../quangcao_2.html";

$url_home = BASE_URL;
if (isset($_POST['khachhang'])) {
    if (isset($_FILES["Image"]) && $_FILES["Image"]["tmp_name"] != "") {

        $tmp_name = $_FILES["Image"]["tmp_name"];

        if ($_FILES["Image"]["type"] == "image/jpeg") {

            move_uploaded_file($tmp_name, ROOT_PATH . "quangcao1.jpg");
            $content = <<<EOF
		<img src="{$url_home}quangcao1.jpg" style="width:489px; height:200px;"/>
EOF;
        } else if ($_FILES["Image"]["type"] == "image/gif") {

            move_uploaded_file($tmp_name, ROOT_PATH . "quangcao1.gif");
            $content = <<<EOF
		<img src="{$url_home}quangcao1.gif" style="width:489px; height:200px;"/>
EOF;
        } else if (($_FILES["Image"]["type"] == "application/swf") ||
            ($_FILES["Image"]["type"] == "application/x-shockwave-flash")) {

            move_uploaded_file($tmp_name, ROOT_PATH . "quangcao1.swf");
            $content = <<<EOF
			<object classid="clsid:D27CDB6E-AE6D-11cf-96B8-444553540000" codebase="http://download.macromedia.com/pub/shockwave/cabs/flash/swflash.cab#version=7,0,19,0" width="489" height="200">
			  <param name="movie" value="{$url_home}quangcao1.swf" />			
			  <param name="quality" value="high" />			
			  <param name="wmode" value="transparent" />			
			  <param name="menu" value="false" />			
			  <embed src="{$url_home}quangcao1.swf" quality="high" wmode="transparent" menu="false" pluginspage="http://www.macromedia.com/go/getflashplayer" type="application/x-shockwave-flash" width="489" height="200"></embed>
			</object>
EOF;
        } else {

            $content = <<<EOF
		<img src="{$url_home}quangcao1.jpg" style="width:489px; height:200px;"/>
EOF;
        }


        $fp = fopen($quangcao1, "w");
        fputs($fp, $content);
        fclose($fp);


    }

    if (isset($_FILES["Hinh"]) && $_FILES["Hinh"]["tmp_name"] != "") {


        $tmp_name = $_FILES["Hinh"]["tmp_name"];

        if ($_FILES["Hinh"]["type"] == "image/jpeg") {
            move_uploaded_file($tmp_name, ROOT_PATH . "quangcao2.jpg");
            $content = <<<EOF
		<img src="{$url_home}quangcao2.jpg" style="width:489px; height:200px;"/>
EOF;
        } else if ($_FILES["Hinh"]["type"] == "image/gif") {
            move_uploaded_file($tmp_name, ROOT_PATH . "quangcao2.gif");
            $content = <<<EOF
		<img src="{$url_home}quangcao2.gif" style="width:489px; height:200px;"/>
EOF;
        } else if (($_FILES["Hinh"]["type"] == "application/swf") ||
            ($_FILES["Hinh"]["type"] == "application/x-shockwave-flash")) {
            move_uploaded_file($tmp_name, ROOT_PATH . "quangcao2.swf");
            $content = <<<EOF
			<object classid="clsid:D27CDB6E-AE6D-11cf-96B8-444553540000" codebase="http://download.macromedia.com/pub/shockwave/cabs/flash/swflash.cab#version=7,0,19,0" width="489" height="200">
			  <param name="movie" value="{$url_home}quangcao2.swf" />			
			  <param name="quality" value="high" />			
			  <param name="wmode" value="transparent" />			
			  <param name="menu" value="false" />			
			  <embed src="{$url_home}quangcao2.swf" quality="high" wmode="transparent" menu="false" pluginspage="http://www.macromedia.com/go/getflashplayer" type="application/x-shockwave-flash" width="489" height="200"></embed>
			</object>
EOF;
        } else {
            $content = <<<EOF
		<img src="{$url_home}quangcao2.jpg" style="width:489px; height:200px;"/>
EOF;
        }


        $fp = fopen($quangcao2, "w");
        fputs($fp, $content);
        fclose($fp);
    }
} else {


}


?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN""http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>

    <link rel="stylesheet" type="text/css"
          href="http://thcs-lytutrong-danang.edu.vn/admincp/css/smothness/jquery_ui_datepicker.css"/>
    <link href="http://thcs-lytutrong-danang.edu.vn/admincp/css/style.css" rel="stylesheet" type="text/css"/>
    <link href="http://thcs-lytutrong-danang.edu.vn/admincp/css/tab.css" rel="stylesheet" type="text/css"/>
    <link href="http://thcs-lytutrong-danang.edu.vn/admincp/css/highslide.css" rel="stylesheet" type="text/css"/>
    <script src="http://code.jquery.com/jquery-1.6.4.min.js" language="javascript" type="text/javascript"></script>
    <link rel="stylesheet" type="text/css" href="http://thcs-lytutrong-danang.edu.vn/css/jquery.alerts.css"
          media="screen"/>
    <script type="text/javascript" src="http://thcs-lytutrong-danang.edu.vn/js/jquery.alerts.js"></script>
    <script src="http://thcs-lytutrong-danang.edu.vn/admincp/js/marketing-online.js" language="javascript"></script>
    <script src="http://thcs-lytutrong-danang.edu.vn/admincp/js/highslide.js" type="text/javascript"></script>
    <script type="text/javascript" src="http://thcs-lytutrong-danang.edu.vn/admincp/js/swfobject.js"></script>
    <script type="text/javascript"
            src="http://thcs-lytutrong-danang.edu.vn/admincp/js/uploadify/jquery.uploadify.js"></script>
    <script src="http://thcs-lytutrong-danang.edu.vn/admincp/js/jquery.ui.core.js"></script>
    <script src="http://thcs-lytutrong-danang.edu.vn/admincp/js/apprise-1.5.min.js" type="text/javascript"></script>
    <link href="http://thcs-lytutrong-danang.edu.vn/admincp/js/apprise.min.css" rel="stylesheet" type="text/css"/>
    <script src="http://thcs-lytutrong-danang.edu.vn/admincp/js/jquery.ui.widget.js"></script>
    <script src="http://thcs-lytutrong-danang.edu.vn/admincp/js/jquery.ui.mouse.js"></script>
    <script src="http://thcs-lytutrong-danang.edu.vn/admincp/js/jquery.ui.draggable.js"></script>
    <script src="http://thcs-lytutrong-danang.edu.vn/admincp/js/jquery.ui.droppable.js"></script>
    <script type="text/javascript">
        var BASE_URL = 'http://thcs-lytutrong-danang.edu.vn/admincp/';
        hs.graphicsDir = 'http://thcs-lytutrong-danang.edu.vn/admincp/js/highslide/graphics/';
        hs.outlineType = 'rounded-white';
        hs.showCredits = false;
        hs.wrapperClassName = 'draggable-header';
    </script>

</head>
<body>
<center>
    <div class="main_top">
    </div>
    <!-- MAIN MIDDLE -->
    <div class="main_middle">
        <div style="width: 956px;">
            <!-- MAIN-MIDDLE-TOP-->

            <div class="main_middle_top">
                <div style="float:left; background:url(http://thcs-lytutrong-danang.edu.vn/admincp/images/logo.png) no-repeat; width:260px; height:105px; margin-left:30px;"></div>
            </div>

            <!-- MAIN-MIDDLE-HEAD -->
            <div class="headmenu">
                <div class="middle">
                    <ul id="menu">
                        <li>
                            <!--[if lte IE 6]></td></tr></table></a><![endif]-->
                        </li>


                        <li>
                            <span>Trang tĩnh</span>
                            <dl>
                                <dt><a href="http://thcs-lytutrong-danang.edu.vn/admincp/trang-tinh/">Trang tĩnh</a>
                                </dt>

                                <!--
                                <dd class="first">
                                    <a href="">Giơi</a>
                                </dd>

                                <dd>
                                    <a href="">Thêm</a>
                                </dd>
                                -->
                            </dl>
                            <!--[if lte IE 6]></td></tr></table></a><![endif]-->
                        </li>

                        <li>
                            <span>Danh mục</span>
                            <dl>
                                <dt><a href="http://thcs-lytutrong-danang.edu.vn/admincp/danh-muc/">Danh mục</a></dt>


                                <dd class="first">
                                    <a href="http://thcs-lytutrong-danang.edu.vn/admincp/danh-muc/">Danh mục</a>
                                </dd>

                                <dd>
                                    <a href="http://thcs-lytutrong-danang.edu.vn/admincp/danh-muc/pagecategorytask-add/">Thêm</a>
                                </dd>

                            </dl>
                            <!--[if lte IE 6]></td></tr></table></a><![endif]-->
                        </li>


                        <li>
                            <span>Tin</span>
                            <dl>
                                <dt><a href="http://thcs-lytutrong-danang.edu.vn/admincp/tin/">Tin</a></dt>

                                <dd class="first">
                                    <a href="http://thcs-lytutrong-danang.edu.vn/admincp/tin/">Tin</a>
                                </dd>

                                <dd>
                                    <a href="http://thcs-lytutrong-danang.edu.vn/admincp/tin/pagenewstask-add/">Thêm</a>
                                </dd>

                            </dl>
                            <!--[if lte IE 6]></td></tr></table></a><![endif]-->
                        </li>

                        <li>
                            <span>Tài liệu văn bản</span>
                            <dl>
                                <dt><a href="http://thcs-lytutrong-danang.edu.vn/admincp/tai-lieu-van-ban/">Tài liệu văn
                                        bản</a></dt>

                                <dd class="first">
                                    <a href="http://thcs-lytutrong-danang.edu.vn/admincp/tai-lieu-van-ban/">Danh
                                        sách</a>
                                </dd>

                                <dd>
                                    <a href="http://thcs-lytutrong-danang.edu.vn/admincp/tai-lieu-van-ban/pagenewstask-add/">Thêm</a>
                                </dd>

                            </dl>
                            <!--[if lte IE 6]></td></tr></table></a><![endif]-->
                        </li>

                        <li>
                            <span>Giáo án điện tử</span>
                            <dl>
                                <dt><a href="http://thcs-lytutrong-danang.edu.vn/admincp/giao-an-dien-tu/">Giáo án điện
                                        tử</a></dt>

                                <dd class="first">
                                    <a href="http://thcs-lytutrong-danang.edu.vn/admincp/giao-an-dien-tu/">Danh sách</a>
                                </dd>

                                <dd>
                                    <a href="http://thcs-lytutrong-danang.edu.vn/admincp/giao-an-dien-tu/pagenewstask-add/">Thêm</a>
                                </dd>

                            </dl>
                            <!--[if lte IE 6]></td></tr></table></a><![endif]-->
                        </li>


                        <li>
                            <span>Album</span>
                            <dl>
                                <dt><a href="http://thcs-lytutrong-danang.edu.vn/admincp/album/">Album</a></dt>

                                <dd class="first">
                                    <a href="http://thcs-lytutrong-danang.edu.vn/admincp/album/">Danh sách album</a>
                                </dd>

                                <dd>
                                    <a href="http://thcs-lytutrong-danang.edu.vn/admincp/photo/">Danh sách photo</a>
                                </dd>

                                <dd>
                                    <a href="http://thcs-lytutrong-danang.edu.vn/admincp/album/pagealbumtask-add/">Thêm
                                        album</a>
                                </dd>

                                <dd>
                                    <a href="http://thcs-lytutrong-danang.edu.vn/admincp/photo/pagephototask-add/">Thêm
                                        photo</a>
                                </dd>
                            </dl>
                            <!--[if lte IE 6]></td></tr></table></a><![endif]-->
                        </li>
                        <li>
                            <span>Thiết đặt</span>
                            <dl>
                                <dt><a href="http://thcs-lytutrong-danang.edu.vn/admincp/thiet-dat/">Thiết đặt</a></dt>

                                <dd class="first">
                                    <a href="http://thcs-lytutrong-danang.edu.vn/admincp/thiet-dat/">Thiết đặt chung</a>
                                </dd>

                                <dd class="first">
                                    <a href="http://thcs-lytutrong-danang.edu.vn/admincp/yahoo-support/">Yahoo
                                        support</a>
                                </dd>

                                <dd>
                                    <a href="http://thcs-lytutrong-danang.edu.vn/admincp/thay-doi-mat-khau/">Thay đổi
                                        mật khẩu</a>
                                </dd>
                                <dd>
                                    <a href="http://thcs-lytutrong-danang.edu.vn/admincp/flash.php">Thay đổi Banner
                                        Flash</a>
                                </dd>
                            </dl>
                            <!--[if lte IE 6]></td></tr></table></a><![endif]-->
                        </li>
                    </ul>
                    <ul id="menu2">
                        <li>
                            <a href="http://thcs-lytutrong-danang.edu.vn/admincp/login/pagelogintask-logout/">[<font
                                        style="color:red">admin</font>] Đăng xuất</a></li>
                    </ul>
                </div>
            </div>
            <div class="highslide-maincontent">
            </div>
            <!-- MAIN-MIDDLE-SHADOW-->
            <div class="main_middle_shadow">
            </div>
            <!--MAIN-MIDDLE -->
            <div class="main_small clearfix">
                <!--MAIN-LEFT-->


                <!--MAIN-RIGHT-->
                <div class="main_full">


                    <div class="main_content">

                        <div class="tab_menu clearfix">

                            <div class="select_tab">

                                <div class="select_txt">Thay đổi hình Banner</div>

                            </div>

                        </div>

                        <div class="small_box_top"></div>

                        <div class="small_box_middle">


                            <div class="box_content">


                                <form method="post" enctype="multipart/form-data" action="">

                                    <table class="adminform" style="width: 700px;">


                                        <tbody>


                                        <tr>

                                            <td><label for="Content">Banner 1 (.GIF, .JPG, *.SWF kích thước 489px x
                                                    200px)<font style="color: red">*</font></label></td>

                                            <td>

                                                <input name="Image" type="file" size="40"/>

                                                <?php require_once(ROOT_PATH . "quangcao_1.html"); ?>


                                            </td>


                                        </tr>

                                        <tr>

                                            <td><label for="Content">Banner 2 (.GIF, .JPG, *.SWF kích thước 489px x
                                                    200px)<font style="color: red">*</font></label></td>

                                            <td>

                                                <input name="Hinh" type="file" size="40"/>


                                                <?php require_once(ROOT_PATH . "quangcao_2.html"); ?>

                                            </td>


                                        </tr>


                                        <tr>

                                            <td></td>

                                            <td><input class="button" type="submit" name="update" value="Cập nhật">


                                                <input type="hidden" name="khachhang" value="save">


                                            </td>


                                        </tr>
                                        </tbody>
                                    </table>

                                </form>

                            </div>


                            <script type="text/javascript" src="js/tiny_mce/tiny_mce.js"></script>

                            <script type="text/javascript">


                                tinyMCE.init({


                                    // General options


                                    width: "750",


                                    height: "400",


                                    // General options


                                    mode: "textareas",


                                    theme: "advanced",


                                    plugins: "autolink,lists,pagebreak,style,layer,table,save,advhr,advimage,advlink,emotions,iespell,inlinepopups,insertdatetime,preview,media,searchreplace,print,contextmenu,paste,directionality,fullscreen,noneditable,visualchars,nonbreaking,xhtmlxtras,template,wordcount,advlist,autosave,imagemanager",


                                    // Theme options

                                    theme_advanced_buttons1: "newdocument,|,bold,italic,underline,strikethrough,|,justifyleft,justifycenter,justifyright,justifyfull,|,styleselect,formatselect,fontselect,fontsizeselect",


                                    theme_advanced_buttons2: "cut,copy,paste,pastetext,pasteword,|,search,replace,|,bullist,numlist,|,outdent,indent,blockquote,|,undo,redo,|,link,unlink,anchor,image,cleanup,help,code,|,insertdate,inserttime,preview,|,forecolor,backcolor",


                                    theme_advanced_buttons3: "tablecontrols,|,hr,removeformat,visualaid,|,sub,sup,|,charmap,emotions,iespell,media,advhr,|,print,|,ltr,rtl,|,visualchars,nonbreaking,template,blockquote,pagebreak",

                                    theme_advanced_buttons4: "fullscreen,insertimage,insert_download_link",


                                    theme_advanced_toolbar_location: "top",


                                    theme_advanced_toolbar_align: "left",


                                    theme_advanced_statusbar_location: "bottom",


                                    theme_advanced_resizing: true,


                                    language: 'vi',


                                    skin: "o2k7",


                                    skin_variant: "silver",


                                    relative_urls: false,


                                    remove_script_host: true,


                                    setup: function (ed) {

                                        // Add a custom button

                                        ed.addButton('insert_download_link', {

                                            title: 'Thêm link download',

                                            image: 'http://localhost/skyphone.vn/admincp/images/down.png',// /admincp/tinymce/images/

                                            onclick: function () {


                                                apprise('Nhập địa chỉ cần tải file:', {
                                                    'input': true,
                                                    textOk: 'Nhập',
                                                    textCancel: 'Hủy'
                                                }, function (r) {

                                                    if (!r) {


                                                    } else {

                                                        ed.focus();

                                                        ed.selection.setContent('<a href="' + r + '" target="_blank"><img src="http://localhost/skyphone.vn/images/download-icon.png" width="40" height="40" /></a>');

                                                    }

                                                });


                                            }

                                        });


                                    },


                                    // Example content CSS (should be your site CSS)


                                    // Drop lists for link/image/media/template dialogs


                                    template_external_list_url: "js/template_list.js",


                                    external_link_list_url: "js/link_list.js",


                                    external_image_list_url: "js/image_list.js",


                                    media_external_list_url: "js/media_list.js",


                                    // Replace values for the template plugin


                                    template_replace_values: {


                                        username: "Some User",


                                        staffid: "991234"


                                    },

                                    autosave_ask_before_unload: false // Disable for example purposes


                                });


                            </script>

                            <div class="small_box_bottom"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="main_bottom">
    </div>


    <div class="footer clearfix">


        <div class="left">
            Thời gian tải trang: 0.00295 giây. GZIP đang ở trạng thái Bật.
            <br/>
            Copyright © 2011 TheGioiTruyenThong.vn. All rights reserved.
        </div>
        <div class="right">
            <br/>
            Powered (+) Designed by TheGioiTruyenThong.vn
        </div>
    </div>
</center>
</body>
</html>
