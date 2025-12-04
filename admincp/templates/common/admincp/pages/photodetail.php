<?php
$currentItem = isset($item) ? $item : null;
$nameValue = $currentItem ? $currentItem->Name : '';
$imagePath = $currentItem ? $currentItem->ImagePath : '';
$albumValue = $currentItem ? $currentItem->AlbumID : 0;
$descriptionValue = $currentItem ? $currentItem->Description : '';
$photoIDValue = $currentItem ? $currentItem->PhotoID : 0;
?>
<div class="container">
    <?php if (isset($delete)): ?>
        <div class="alert alert-danger"><?php echo $delete; ?></div>
    <?php else: ?>
        <form method="post" enctype="multipart/form-data" action="<?php echo $page->getCurrentSEOUrl(); ?>">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="Name">Tên <font style="color: red">*</font></label>
                        <input class="form-control" type="text" name="Name" id="Name" value="<?php echo $nameValue; ?>" size="40" maxlength="255">
                    </div>
                    <div class="form-group">
                        <label for="Image">Ảnh <font style="color: red">*</font></label>
                        <?php if ($currentItem != null && $currentItem->Image != ''): ?>
                            <img src="<?php echo $currentItem->Image; ?>" width="100">
                            <input type="hidden" name="ImagePath" value="<?php echo $imagePath; ?>">
                            <br>
                        <?php endif; ?>
                    </div>
                    <div class="form-group">
                        <input class="form-control" type="file" name="Image" id="Image">
                    </div>
                    <div class="form-group">
                        <label for="Album">Album <font style="color: red">*</font></label>
                        <select class="form-control" name="Album" id="album">
                            <option value="0">Chọn album</option>
                            <?php if ($albums != null): ?>
                                <?php foreach ($albums as $album): ?>
                                    <?php $selected = ($currentItem != null && $album->AlbumID == $albumValue) ? 'selected' : ''; ?>
                                    <option value="<?php echo $album->AlbumID; ?>" <?php echo $selected; ?>><?php echo $album->Name; ?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="Description">Miêu tả <font style="color: red">*</font></label>
                        <textarea class="form-control" name="Description" id="Description" rows="4"><?php echo $descriptionValue; ?></textarea>
                    </div>
                    <div class="form-group">
                        <input class="btn btn-primary" type="submit" name="update" value="Cập nhật">
                        <input type="hidden" name="itemId" value="<?php echo $photoIDValue; ?>">
                        <input type="hidden" name="pagephototask" value="save">
                    </div>
                </div>
            </div>
        </form>
    <?php endif; ?>
</div>
