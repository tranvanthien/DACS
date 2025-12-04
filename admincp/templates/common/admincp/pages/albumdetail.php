<div class="box_content">
    <form method="post" enctype="multipart/form-data" action="<?php echo $page->getCurrentSEOUrl(); ?>">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="Name">Tên<font style="color: red">*</font></label>
                        <input class="form-control" type="text" name="Name" id="Name" size="40" maxlength="255" value="<?php echo $item->Name;?>" />
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="Image">Ảnh<font style="color: red">*</font></label><br />
                        <?php if($item != null):?>
                            <img src="<?php echo $item->Image;?>" width="100" />
                            <input type="hidden" name="ImagePath" value="<?php echo $item->ImagePath;?>" />
                            <br />
                        <?php endif;?>
                        <input class="form-control" type="file" name="Image" id="Image" />
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="Description">Miêu tả<font style="color: red">*</font></label><br />
                        <textarea class="form-control" name="Description" id="Description" ><?php echo $item->Description;?></textarea>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <input class="btn btn-primary" type="submit" name="update" value="Cập nhật" />
                        <input type="hidden" name="itemId" value="<?php echo $item->AlbumID;?>" />
                        <input type="hidden" name="pagealbumtask" value="save" />
                    </div>
                </div>
            </div>
        </div>

    </form>
</div>

