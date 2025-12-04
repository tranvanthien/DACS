<div>
    <div class="box_content" style="float:left; width: 66%;">
        <form method="post" enctype="multipart/form-data" action="<?php echo $page->getCurrentSEOUrl(); ?>">
            <table class="adminform" style="width: 700px;">


                <tbody>
                <tr>
                    <td><label for="Name">Trang<font style="color: red">*</font></label></td>

                    <td>&nbsp
                        <input class="form-control" type="text" name="Name" id="Name" size="40" maxlength="255"
                               value="<?php echo $item->Name; ?>">
                    </td>
                </tr>
                <tr>
                    <td><label for="Content">Nội dung<font style="color: red">*</font></label></td>
                    <td>
                    <textarea name="Content" id="Content">
                        <?php echo $item->Content; ?>
                    </textarea>
                    </td>

                </tr>

                <tr>
                    <td></td>
                    <td><input class="btn btn-primary" type="submit" name="update" value="Cập nhật">
                        <input type="hidden" name="itemId" value="<?php echo $item->ContentID; ?>">
                        <input type="hidden" name="pagecontenttask" value="save">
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
    tinymce.init({
        selector: 'textarea',
        plugins: [ "image", "code", "table", "link", "media", "codesample"],
        toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | link image media table mergetags | addcomment showcomments | spellcheckdialog a11ycheck typography | align lineheight | checklist numlist bullist indent outdent | emoticons charmap | removeformat',
        ai_request: (request, respondWith) => respondWith.string(() => Promise.reject("See docs to implement AI Assistant")),
        setup: function (editor) {
            editor.ui.registry.addButton('customButton', {
                text: 'Custom Button',
                onAction: function () {
                    editor.insertContent('Custom button clicked');
                }
            });
        }
    });
</script>

