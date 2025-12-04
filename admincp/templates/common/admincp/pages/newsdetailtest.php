<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

<script>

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

                alert('Tên bài viết toàn chữ hoa sẽ ảnh hưởng đến thẩm mỹ website khi hiển thị, bạn vui lòng sửa lại!');

            }



        });

    });

</script>



<div style="clear:both">

    <div class="box_content" style="float:left; width: 66%;">



        <form method="post" enctype="multipart/form-data" action="<?php echo $page->getCurrentSEOUrl(); ?>">

            <table class="adminform" style="width: 700px;">

                <tbody>

                    <tr>

                        <td><label for="Name">Tiêu đề<font style="color: red">*</font></label></td>

                        <td><input class="form-control" type="text" name="Name" id="Name" style=""

                                   value="<?php echo $item->Name; ?>">

                        </td>

                    </tr>

                    <tr>

                        <td><label for="Category">Mục</label></td>

                        <td>

                            <select class="form-control" name="Category" id="category">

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

                                    $selected = ($item->Category == $cate['id']) ? ' selected' : '';

                                    ?>

                                    <option value="<?php echo $cate['id']; ?>"<?php echo $selected; ?>>

                                        <?php echo $cate['name']; ?>

                                    </option>

                                    <?php if ($cate['child'] != null): ?>

                                    <?php foreach ($cate['child'] as $cat2):

                                        $selected = ($item->Category == $cat2['id']) ? ' selected' : '';

                                        ?>

                                        <option value="<?php echo $cat2['id']; ?>"<?php echo $selected; ?>>

                                            &nbsp;&nbsp;- <?php echo $cat2['name']; ?>

                                        </option>

                                        <?php if ($cat2['child'] != null): ?>

                                        <?php foreach ($cat2['child'] as $cat3):

                                            $selected = ($item->Category == $cat3['id']) ? ' selected' : '';

                                            ?>

                                            <option value="<?php echo $cat3['id']; ?>"<?php echo $selected; ?>>

                                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;+ <?php echo $cat3['name']; ?>

                                            </option>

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

                                    <img id="imgPreview" style="margin-top: 10px;" src="<?php echo $item->Image; ?>" width="100"/>

                                    <input type="hidden" class="ImagePath" name="ImagePath" value="<?php echo $item->ImagePath; ?>"/>

                                <?php else: ?>

                                    <img id="imgPreview" src="" width="100" style="display: none;"/>

                                    <input type="hidden" name="ImagePath" class="ImagePath" value=""/>

                                <?php endif; ?>



                                <form method="POST" enctype="multipart/form-data">

                                    <input class="form-control" type="file" name="img" id="img">

                                </form>



                                <script>

                                    $(function () {

                                        $("input[name='img']").change(function () {



                                            // console.log(window.location.href);

                                            let img = $("#img");

                                            var form = new FormData();

                                            form.append("image", img[0].files[0]);

                                            //Post to server

                                            $.ajax({

                                                type: "POST",

                                                url: "<?php echo BASE_URL;?>admincp/avatar-upload.php",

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

                                           <?php if (isset($item) && $item->ShowAvatar == 1): ?>checked="checked"<?php endif; ?> />

                                    <div style="float: left;">Hiển thị hình ảnh này trong bài viết</div>

                                    <div class="clearfix"></div>

                                </div>

                            </td>

                        </tr>



                        <?php if (isset($item->Category) && $item != null):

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

                                           <?php if (isset($item->Featured) && $item->Featured == 1): ?>

                                               checked="checked"

                                           <?php endif; ?> />

                                    <div style="float: left;">Tin nổi bật</div>

                                </td>

                            </tr>



                            <tr>

                                <td><label for="ShortContent">Nội dung đơn giản<font style="color: red">*</font></label>

                                </td>

                                <td>

                                    <textarea class="clsContent" name="ShortContent" id="ShortContent"

                                              style="height:120px;">

                                        <?php

                                            if (isset($item->ShortContent)):

                                                echo htmlspecialchars($item->ShortContent);

                                            endif;

                                        ?>

                                    </textarea>

                                </td>

                            </tr>



                            <tr>

                                <td><label for="Content">Nội dung<font style="color: red">*</font></label></td>

                                <td>

                                    <textarea name="Content" class="clsContent" id="Content">

                                        <?php

                                            if (isset($item->FullContent)):

                                                echo $item->FullContent;

                                            endif;

                                        ?>

                                    </textarea>

                                </td>

                            </tr>

                        <?php endif; ?>

                    <?php endif; ?>



                    <?php if ($page->getLevel(1) == "ca-khuc-va-video"): ?>

                        <tr>

                            <td><label for="Link">Link mp3 hoặc embed code:</label></td>



                            <td>

                                &nbsp

                                <input class="input"

                                       type="text"

                                       name="Link"

                                       id="Link"

                                       style="width:500px;"

                                       value="

                                       <?php

                                           if ($item != null) {

                                               echo kses($item->FullContent, array('object' => array(), 'param' => array('name', 'value'), 'embed' => array('src', 'type', 'allowfullscreen', 'allowScriptAccess')));

                                           }

                                       ?>"/>

                            </td>

                        </tr>

                    <?php endif; ?>



                    <?php if ($page->getLevel(1) == 'giao-an-dien-tu'): ?>

                        <tr>

                            <td><label for="FileType">Loại tập tin<font style="color: red">*</font></label></td>

                            <td>

                                <?php $fileTypes = array('doc' => 'MS Word', 'xls' => 'MS Excel', 'ppt' => 'MS PowerPoint', 'pdf' => 'PDF', 'zip' => 'File nén (zip,rar,gzip...)', 'photo' => 'Hình ảnh', 'vdieo' => 'Video'); ?>

                                <select id="FileType" name="FileType"  class="form-control">

                                    <?php foreach ($fileTypes as $type => $name): ?>

                                        <option<?php if ($item->FileType == $type): ?> selected="selected"<?php endif; ?>

                                                value="<?php echo $type; ?>"><?php echo $name; ?></option>

                                    <?php endforeach; ?>

                                </select>

                            </td>

                        </tr>

                        <tr>

                            <td><label for="DownloadURL">URL tải xuống<font style="color: red">*</font></label></td>

                            <td>&nbsp

                                <input

                                        name="DownloadURL"

                                        id="DownloadURL"

                                        class="form-control"

                                        value="<?php

                                        if (isset($item->DownloadURL)):

                                            echo htmlspecialchars($item->DownloadURL);

                                        endif; ?> "

                                >

                            </td>

                        </tr>



                    <?php endif; ?>



                    <tr>

                        <td></td>

                        <td>

                            <input class="btn btn-primary" type="submit" name="update" value="Cập nhật"/>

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

        <iframe src="<?php echo BASE_URL;?>admincp/multiple_upload/index.php"

                style="padding:0; margin:0px; border:0px; width:100%; height: 700px" frameborder="no"></iframe>

    </div>

</div>



<script src="https://cdn.tiny.cloud/1/b2qptbsua9bq1njupi9xkzp9cwrvmzbwh2v9mrmthcl3301e/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>



<script>

    let isInitialLoad = true;



    tinymce.init({

        selector: 'textarea',

        plugins: [ "image", "code", "table", "link", "media", "codesample", "autolink"],

        toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | link image media table mergetags | addcomment showcomments | spellcheckdialog a11ycheck typography | align lineheight | checklist numlist bullist indent outdent | emoticons charmap | removeformat',

        ai_request: (request, respondWith) => respondWith.string(() => Promise.reject("See docs to implement AI Assistant")),

        setup: function (editor) {

            editor.ui.registry.addButton('customButton', {

                text: 'Custom Button',

                onAction: function () {

                    editor.insertContent('Custom button clicked');

                }

            });



            editor.on('BeforeSetContent', function(e) {

                const editorId = editor.getElement().id;



                const skipIds = ['ShortContent'];



                if (skipIds.includes(editorId)) {

                    return;

                }



                if (isInitialLoad) {

                    isInitialLoad = false;

                    return;

                }



                const linkPattern =/(\bhttps?:\/\/\S+)/g;

                e.content = e.content.replace(linkPattern, function(url) {
                    const imageExtensions = ['.jpg', '.jpeg', '.png', '.gif', '.webp', '.svg', '.bmp', '.ico'];
                    const lowerUrl = url.toLowerCase();

                    const isImage = imageExtensions.some(ext => lowerUrl.includes(ext));

                    if (isImage) {
                        return url;
                    }

                    return `<a href="${url}" target="_blank"><img src="https://thcs-lytutrong-danang.edu.vn/images/folder.png" alt="${url}" title="${url}" /></a>`;

                });

            });

        }

    });

</script>