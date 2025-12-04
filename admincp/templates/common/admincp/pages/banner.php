<?php
    session_start();
    error_reporting((0));
    define('ADMINCP', true);

    require_once('require.php');

    global $db;
    $sql = "SELECT * FROM #__Banner";
    $result = $db->query($sql);

    $banners = $result->fetch_all();

    $url_home = BASE_URL;
    if (isset($_POST['khachhang'])) {

        // Handle Banner 1
        if (isset($_FILES["Image"]) && $_FILES["Image"]["tmp_name"] != "") {

            $tmp_name = $_FILES["Image"]["tmp_name"];

            if (strstr($_FILES["Image"]["type"], "image/") !== false) {
                    move_uploaded_file($_FILES["Image"]["tmp_name"], ROOT_PATH .'banner/'. $_FILES["Image"]["name"]);
                    $newLink = BASE_URL.'banner/'. $_FILES["Image"]["name"];

            } else if (($_FILES["Image"]["type"] == "application/swf") ||
                ($_FILES["Image"]["type"] == "application/x-shockwave-flash")) {
                move_uploaded_file($_FILES["Image"]["tmp_name"], BASE_URL .'banner/'. $_FILES["Image"]["name"]);
                $newLink = BASE_URL.'banner/'. $_FILES["Image"]["name"];

            } else {
                $newLink = BASE_URL . "uploads/default/default.jpg";
            }

            $update_sql = "UPDATE #__Banner SET url = '$newLink' WHERE id = 0";

            if ($db->query($update_sql) === TRUE) {
                echo <<<EOF
                    <div class="alert alert-success  alert-dismissible fade show" role="alert">
                      <strong>Thành công!</strong> Cập nhật banner 1 thành công.
                      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
EOF;
            } else {
                echo <<<EOF
                    <div class="alert alert-success  alert-dismissible fade show" role="alert">
                      <strong>Lỗi !</strong> Có lỗi xảy ra ở banner 1: {$db->error}.
                      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
EOF;
            }


        } else {
            // No file uploaded for Banner 1, use default image
            $newLink = BASE_URL . "uploads/default/default.jpg";
            $update_sql = "UPDATE #__Banner SET url = '$newLink' WHERE id = 0";
            if ($db->query($update_sql) === TRUE) {
                echo <<<EOF
                    <div class="alert alert-success  alert-dismissible fade show" role="alert">
                      <strong>Thành công!</strong> Cập nhật banner 1 thành công với ảnh mặc định.
                      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
EOF;
            } else {
                echo <<<EOF
                    <div class="alert alert-success  alert-dismissible fade show" role="alert">
                      <strong>Lỗi !</strong> Có lỗi xảy ra ở banner 1: {$db->error}.
                      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
EOF;
            }
        }

        // Handle Banner 2
        if (isset($_FILES["Hinh"]) && $_FILES["Hinh"]["tmp_name"] != "") {

            $tmp_name = $_FILES["Hinh"]["tmp_name"];

            if (strstr($_FILES["Hinh"]["type"], "image/") !== false) {
                move_uploaded_file($_FILES["Hinh"]["tmp_name"], ROOT_PATH .'banner/'. $_FILES["Hinh"]["name"]);
                $newLink = BASE_URL.'banner/'. $_FILES["Hinh"]["name"];

            } else if (($_FILES["Hinh"]["type"] == "application/swf") ||
                ($_FILES["Hinh"]["type"] == "application/x-shockwave-flash")) {
                move_uploaded_file($_FILES["Hinh"]["tmp_name"], BASE_URL .'banner/'. $_FILES["Hinh"]["name"]);
                $newLink = BASE_URL.'banner/'. $_FILES["Hinh"]["name"];

            } else {
                $newLink = BASE_URL . "uploads/default/default.jpg";
            }

            $update_sql = "UPDATE #__Banner SET url = '$newLink' WHERE id = 1";

            if ($db->query($update_sql) === TRUE) {
                echo <<<EOF
                    <div class="alert alert-success  alert-dismissible fade show" role="alert">
                      <strong>Thành công!</strong> Cập nhật banner 2 thành công.
                      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
EOF;
            } else {
                echo <<<EOF
                    <div class="alert alert-success  alert-dismissible fade show" role="alert">
                      <strong>Lỗi !</strong> Có lỗi xảy ra ở banner 2: {$db->error}.
                      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
EOF;
            }
        } else {
            // No file uploaded for Banner 2, use default image
            $newLink = BASE_URL . "uploads/default/default.jpg";
            $update_sql = "UPDATE #__Banner SET url = '$newLink' WHERE id = 1";
            if ($db->query($update_sql) === TRUE) {
                echo <<<EOF
                    <div class="alert alert-success  alert-dismissible fade show" role="alert">
                      <strong>Thành công!</strong> Cập nhật banner 2 thành công với ảnh mặc định.
                      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
EOF;
            } else {
                echo <<<EOF
                    <div class="alert alert-success  alert-dismissible fade show" role="alert">
                      <strong>Lỗi !</strong> Có lỗi xảy ra ở banner 2: {$db->error}.
                      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
EOF;
            }
        }

        $current_url = $_SERVER['REQUEST_URI'];

        header("Location: $current_url");
        exit;
    }
?>

<script type="text/javascript">
    //let BASE_URL = '<?php //echo BASE_URL; ?>//admincp/';
    hs.graphicsDir = '<?php echo BASE_URL; ?>admincp/js/highslide/graphics/';
    hs.outlineType = 'rounded-white';
    hs.showCredits = false;
    hs.wrapperClassName = 'draggable-header';
</script>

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

                        <img src="<?php echo $banners[0][2]; ?>" style="width:545px; height:250px;"/>


                    </td>


                </tr>

                <tr>

                    <td><label for="Content">Banner 2 (.GIF, .JPG, *.SWF kích thước 489px x
                            200px)<font style="color: red">*</font></label></td>

                    <td>

                        <input name="Hinh" type="file" size="40"/>

                        <img src="<?php echo $banners[1][2]; ?>" style="width:545px; height:250px;"/>

                    </td>


                </tr>


                <tr>

                    <td></td>

                    <td>
                        <input class="button" type="submit" name="update" value="Cập nhật">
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