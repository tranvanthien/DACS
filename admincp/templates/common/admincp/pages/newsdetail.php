<script language="javascript">

    function unsignedString(string) {
        var signedChars = "àảãáạăằẳẵắặâầẩẫấậđèẻẽéẹêềểễếệìỉĩíịòỏõóọôồổỗốộơờởỡớợùủũúụưừửữứựỳỷỹýỵÀẢÃÁẠĂẰẲẴẮẶÂẦẨẪẤẬĐÈẺẼÉẸÊỀỂỄẾỆÌỈĨÍỊÒỎÕÓỌÔỒỔỖỐỘƠỜỞỠỚỢÙỦŨÚỤƯỪỬỮỨỰỲỶỸÝỴ";
        var unsignedChars = "aaaaaaaaaaaaaaaaadeeeeeeeeeeeiiiiiooooooooooooooooouuuuuuuuuuuyyyyyAAAAAAAAAAAAAAAAADEEEEEEEEEEEIIIIIOOOOOOOOOOOOOOOOOUUUUUUUUUUUYYYYY";
        var input = string;
        var pattern = new RegExp("[" + signedChars + "]", "g");
        var output = input.replace(pattern, function (m, key, value) {
            return unsignedChars.charAt(signedChars.indexOf(m));
        });

        return output;
    }

    $(document).ready(function () {

        $('#Name').focusout(function () {

            var title = $.trim($('#Name').val());

            if (title == '') return;

            title = unsignedString(title);

            var length = title.length;

            var allUppercase = true;

            for (var i = 0; i < length; i++) {
                ccode = title.charCodeAt(i);

                if (ccode >= 0x61 && ccode <= 0x7a) {
                    allUppercase = false;
                }
            }

            if (allUppercase) {
                jAlert('Tên bài viết toàn chữ hoa sẽ ảnh hưởng đến thẩm mỹ website khi hiển thị, bạn vui lòng sửa lại!', 'Thông báo');
            }

        });
    });


</script>
<script type="text/javascript" src="<?php echo ADMINCP_URL; ?>js/tiny_mce/tiny_mce.js"></script>

<script type="text/javascript">
    // <![CDATA[
    function print_r(o) {
        return JSON.stringify(o, null, '\t').replace(/\n/g, '<br>').replace(/\t/g, '&nbsp;&nbsp;&nbsp;');
    }

    $(document).ready(function () {
        /*
      $('#file_upload').uploadify({
        'uploader'  : '<?php echo ADMINCP_URL;?>tin/pagenewstask-uploadfile/',
    'cancelImage' : '<?php echo ADMINCP_URL;?>/js/uploadify/cancel.png',
    'swf'       : '<?php echo ADMINCP_URL;?>js/uploadify/uploadify.swf',
    'auto'      : true,
    'buttonText' : 'Chọn ảnh',
    'removeCompleted':false,
    'multi' : true,
    'onAllComplete' : function(event,data) {
      alert(data.filesUploaded + ' files uploaded successfully!');
    },
    'onUploadSuccess'  : function(file, data, response) {
        //alert(data);
        $('.log').html(print_r(response));
    },
    'onUploadError'     : function (event,ID,fileObj,errorObj) {
      alert(errorObj.type + ' Error: ' + errorObj.info);
    },
    'onUploadCancel' : function ()
    {
        alert('test');
    },
    'onClearQueue' : function()
    {
        alert('test');
    }
  });
  */

    });
    // ]]>
</script>

<div style="clear:both">
    <div class="box_content" style="float:left; width: 66%;">

        <form method="post" enctype="multipart/form-data" action="<?php echo $page->getCurrentSEOUrl(); ?>">
            <table class="adminform" style="width: 700px;">
                <tbody>
                <tr>
                    <td><label for="Name">Tiêu đề<font style="color: red">*</font></label></td>

                    <td><input class="input" type="text" name="Name" id="Name" style="width:500px;"
                               value="<?php echo $item->Name; ?>">
                    </td>
                </tr>


                <tr>
                    <td><label for="Category">Mục</label></td>
                    <td>

                        <select name="Category" id="category">
                            <?php

                            if ($page->getLevel(1) == 'tin')
                                $categories = Category::getCategoryTree(null);
                            else if ($page->getLevel(1) == 'tai-nguyen-day-hoc')
                                $categories = Category::getCategoryTree(array('tai-nguyen-day-hoc'));
                            else if ($page->getLevel(1) == 'ca-khuc-va-video')
                                $categories = Category::getCategoryTree(array('ca-khuc-va-video'));
                            else if ($page->getLevel(1) == 'giao-an-dien-tu')
                                $categories = Category::getCategoryTree(array('giao-an-dien-tu'));
                            else if ($page->getLevel(1) == 'tai-lieu-van-ban')
                                $categories = Category::getCategoryTree(array('tai-lieu-van-ban'));

                            foreach ($categories as $cate):


                                $selected = '';
                                if ($item->Category == $cate['id']) $selected = ' selected';
                                ?>

                                <option value="<?php echo $cate['id']; ?>"<?php echo $selected; ?>><?php echo $cate['name']; ?></option>
                                <?php if ($cate['child'] != null): ?>


                                <?php foreach ($cate['child'] as $cat2):

                                    $selected = '';
                                    if ($item->Category == $cat2['id']) $selected = ' selected';
                                    ?>

                                    <option value="<?php echo $cat2['id']; ?>"<?php echo $selected; ?>>
                                        &nbsp;&nbsp;- <?php echo $cat2['name']; ?></option>

                                    <?php if ($cat2['child'] != null): ?>


                                    <?php foreach ($cat2['child'] as $cat3):

                                        $selected = '';
                                        if ($item->Category == $cat3['id']) $selected = ' selected';
                                        ?>

                                        <option value="<?php echo $cat3['id']; ?>"<?php echo $selected; ?>>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;+ <?php echo $cat3['name']; ?></option>

                                    <?php endforeach; ?>

                                <?php endif; ?>

                                <?php endforeach; ?>

                            <?php endif; ?>
                            <?php endforeach; ?>
                        </select>
                    </td>
                </tr>

                <?php if ($page->getLevel(1) != 'ca-khuc-va-video'): ?>
                    <tr>
                        <td><label for="Image">Ảnh<font style="color: red">*</font></label></td>
                        <td valign="top">
                            <?php if ($item != null): ?>
                                <img id="imgPreview" style="margin-top: 10px;" src="<?php echo $item->Image; ?>"
                                     width="100"/><input type="hidden" class="ImagePath" name="ImagePath"
                                                         value="<?php echo $item->ImagePath; ?>"/><br/>
                            <?php else: ?>
                                <img id="imgPreview" src="" width="100" style="display: none;"/><input type="hidden"
                                                                                                       name="ImagePath"
                                                                                                       class="ImagePath"
                                                                                                       value=""/><br/>
                            <?php endif; ?>


                            <form method="POST" enctype="multipart/form-data">
                                <input type="file" name="img" id="img">
                            </form>

                            <script>
                                $(function () {
                                    $("input[name='img']").change(function () {

                                        let img = $("#img");
                                        var form = new FormData();
                                        form.append("image", img[0].files[0]);

                                        $.ajax({
                                            type: "POST",
                                            url: "<?php echo BASE_URL; ?>admincp/avatar-upload.php",
                                            processData: false,
                                            mimeType: "multipart/form-data",
                                            contentType: false,
                                            data: form,
                                            success: function (response) {

                                                let result = JSON.parse(response);
                                                const imageUrl = result.url || result.resultImg;
                                                const relativePath = result.relativePath || result.path || result.resultImg;

                                                $("#imgPreview").attr("src", imageUrl);
                                                $("#imgPreview").show();
                                                $(".ImagePath").val(relativePath);

                                            },
                                            error: function (e) {
                                                console.log(e);
                                            }
                                        });
                                    });
                                });
                            </script>

                            <div style="text-align: left;margin-top:10px;">
                                <input type="checkbox" name="ShowAvatar" value="1" style="float: left;width:20px;"
                                       <?php if ($item->ShowAvatar == 1): ?>checked="checked"<? endif; ?> />
                                <div style="float: left;">Hiển thị hình ảnh này trong bài viết</div>
                                <div class="clearfix"></div>
                            </div>
                        </td>
                    </tr>

                    <?php
                    if ($item != null):
                        $category = Category::getCategory($item->Category);
                        if ($category->Type == 'upload'):?>

                            <tr>
                                <td><label for="File">Tập tin<font style="color: red">*</font></label></td>
                                <td>
                                    <?php if ($item->File != null):
                                        $icon = getFileType(ROOT_PATH . $item->File);

                                        $fileName = getFileName(ROOT_PATH . $item->File);
                                        ?>

                                        <input type="hidden" name="FilePath" value="<?php echo $item->File; ?>"/><br/>
                                    <?php endif; ?>
                                    &nbsp<input id="file_upload" type="file" name="File"/>
                                </td>
                            </tr>
                        <?php endif; ?>
                    <?php endif; ?>


                    <?php if ($page->getLevel(1) != 'giao-an-dien-tu'): ?>
                        <tr>
                            <td><label for="Featured"></label></td>
                            <td>
                                <input type="checkbox" name="Featured" value="1" style="float: left;width:20px;"
                                       <?php if ($item->Featured == 1): ?>checked="checked"<? endif; ?> />
                                <div style="float: left;">Tin nổi bật</div>
                            </td>
                        </tr>

                        <tr>
                            <td><label for="ShortContent">Nội dung đơn giản<font style="color: red">*</font></label>
                            </td>

                            <td><textarea class="clsContent" name="ShortContent" id="ShortContent"
                                          style="width:300px;height:120px;"><?php echo htmlspecialchars($item->ShortContent); ?></textarea>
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
                            <td><label for="Content">Nội dung<font style="color: red">*</font></label></td>
                            <td>
		<textarea name="Content" class="clsContent" id="Content">
		<?php echo $item->FullContent; ?>
		</textarea>
                            </td>

                        </tr>
                    <?php endif; ?>

                <?php endif; ?>

                <?php if ($page->getLevel(1) == "ca-khuc-va-video"): ?>

                    <tr>
                        <td><label for="Link">Link mp3 hoặc embed code:</label></td>

                        <td>&nbsp<input class="input" type="text" name="Link" id="Link" style="width:500px;"
                                        value="<?php if ($item != null) {
                                            echo kses($item->FullContent, array('object' => array(), 'param' => array('name', 'value'), 'embed' => array('src', 'type', 'allowfullscreen', 'allowScriptAccess')));
                                        } ?>"/>
                        </td>
                    </tr>

                <?php endif; ?>

                <?php if ($page->getLevel(1) == 'giao-an-dien-tu'): ?>


                    <tr>
                        <td><label for="FileType">Loại tập tin<font style="color: red">*</font></label></td>
                        <td>
                            <?php $fileTypes = array('doc' => 'MS Word', 'xls' => 'MS Excel', 'ppt' => 'MS PowerPoint', 'pdf' => 'PDF', 'zip' => 'File nén (zip,rar,gzip...)', 'photo' => 'Hình ảnh', 'vdieo' => 'Video'); ?>
                            <select id="FileType" name="FileType">
                                <?php foreach ($fileTypes as $type => $name): ?>
                                    <option<?php if ($item->FileType == $type): ?> selected="selected"<?php endif; ?>
                                            value="<?php echo $type; ?>"><?php echo $name; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </td>

                    </tr>
                    <tr>
                        <td><label for="DownloadURL">URL tải xuống<font style="color: red">*</font></label></td>
                        <td>&nbsp<textarea class="clsURL" name="DownloadURL"
                                           id="DownloadURL"><?php echo $item->DownloadURL; ?></textarea></td>
                    </tr>

                    <script type="text/javascript">

                        tinyMCE.init({
                                width: "750",

                                height: "10",
                                mode: "textareas",
                                theme: "advanced",

                                plugins: "getlink",

                                // Theme options
                                theme_advanced_buttons1: "insertimage, insert_download_link",

                                theme_advanced_buttons2: "",
                                theme_advanced_buttons3: "",


                                theme_advanced_toolbar_location: "top",

                                theme_advanced_toolbar_align: "left",

                                theme_advanced_statusbar_location: "bottom",


                                editor_selector: "clsURL",
                            ,

                            setup
                        :

                        function (ed) {
                            // Add a custom button
                            ed.addButton('insert_download_link', {
                                title: 'Thêm link download',
                                image: '<?php echo ADMINCP_URL;?>images/down.png',// /admincp/tinymce/images/
                                onclick: function () {

                                    apprise('Nhập địa chỉ cần tải file:', {
                                        'input': true,
                                        textOk: 'Nhập',
                                        textCancel: 'Hủy'
                                    }, function (r) {
                                        if (!r) {

                                        } else {
                                            ed.focus();
                                            ed.selection.setContent('<a href="' + r + '" target="_blank"><img src="<?php echo BASE_URL;?>images/download-icon.png" width="40" height="40" /></a>');
                                        }
                                    });

                                }
                            });

                        }

                        })
                        ;

                    </script>
                <?php endif; ?>

                <tr>
                    <td></td>
                    <td><input class="button" type="submit" name="update" value="Cập nhật"/>

                        <?php if ($item != null): ?>
                            <input type="hidden" name="itemId" value="<?php echo $item->NewsID; ?>"/>
                        <?php endif; ?>
                        <input type="hidden" name="pagenewstask" value="save"/>

                    </td>

                </tr>
                </tbody>
            </table>
        </form>
    </div>
    <div style="float:left; width:29%">
        <iframe src="/admincp/multiple_upload/index.php"
                style="padding:0; margin:0px; border:0px; width:100%; height: 700px" frameborder="no"></iframe>
    </div>


    <script type="text/javascript">

        tinyMCE.init({

            // General options

            width: "750",

            height: "400",

            // General options

            mode: "textareas",

            theme: "advanced",
            editor_selector: "clsContent",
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
                    image: '<?php echo ADMINCP_URL;?>images/down.png',// /admincp/tinymce/images/
                    onclick: function () {

                        apprise('Nhập địa chỉ cần tải file:', {
                            'input': true,
                            textOk: 'Nhập',
                            textCancel: 'Hủy'
                        }, function (r) {
                            if (!r) {

                            } else {
                                ed.focus();
                                ed.selection.setContent('<a href="' + r + '" target="_blank"><img src="<?php echo BASE_URL;?>images/download-icon.png" width="40" height="40" /></a>');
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

