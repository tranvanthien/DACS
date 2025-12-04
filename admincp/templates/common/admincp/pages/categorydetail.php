<div class="container">
    <form method="post" enctype="multipart/form-data" action="<?php echo $page->getCurrentSEOUrl(); ?>">
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="Name">Tên <font style="color: red">*</font></label>
                    <input class="form-control" type="text" name="Name" id="Name" value="<?php echo $item->Name; ?>">
                </div>
                <?php if ($item->CategoryLevel >= 1 || $item == null): ?>
                    <div class="form-group">
                        <label for="ParentCategory">Danh mục cha <font style="color: red">*</font></label>
                        <select class="form-control" name="ParentCategory" id="ParentCategory">
                            <option value="0">Không</option>
                            <?php foreach ($categories as $cate): ?>
                                <option value="<?php echo $cate['id']; ?>"<?php if ($item->ParentCategoryID == $cate['id']) echo ' selected'; ?>>
                                    <?php echo $cate['name']; ?>
                                </option>
                                <?php if ($cate['child'] != null): ?>
                                    <?php foreach ($cate['child'] as $cat2): ?>
                                        <option value="<?php echo $cat2['id']; ?>"<?php if ($item->ParentCategoryID == $cat2['id']) echo ' selected'; ?>>
                                            &nbsp;&nbsp;- <?php echo $cat2['name']; ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </select>
                    </div>
                <?php endif; ?>
                <div class="form-group">
                    <label for="DisplayOrder">Sắp xếp</label>
                    <input class="form-control" type="text" name="DisplayOrder" id="DisplayOrder" value="<?php echo $item->DisplayOrder; ?>">
                </div>
                <div class="form-group">
                    <label for="Description">Miêu tả</label>
                    <textarea class="form-control" name="Description" id="Description" rows="5"><?php echo $item->Description; ?></textarea>
                </div>
                <div class="form-group">
                    <button type="submit" class="btn btn-primary">Cập nhật</button>
                    <?php if ($item != null): ?>
                        <input type="hidden" name="itemId" value="<?php echo $item->CategoryID; ?>">
                    <?php endif; ?>
                    <input type="hidden" name="pagecategorytask" value="save">
                </div>
            </div>
        </div>
    </form>
</div>
