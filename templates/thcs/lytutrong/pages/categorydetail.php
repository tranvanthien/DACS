<div class="box_content">

    <form method="post" enctype="multipart/form-data" action="<?php echo $page->getCurrentSEOUrl(); ?>">
        <table class="adminform" style="width: 900px;">
            <tbody>
            <tr>
                <td style="width: 150px;"><label for="Name">Tên<font style="color: red">*</font></label></td>

                <td>&nbsp<input class="input" type="text" name="Name" id="Name" style="width:500px;"
                                value="<?php echo $item->Name; ?>">
                </td>
            </tr>

            <tr>
                <td><label for="Image">Ảnh</label></td>

                <td>
                    <?php if ($item->Image != ''): ?>
                        <img src="<?php echo $item->Image; ?>" width="100"/><br/>
                    <?php else: ?>
                        Không có ảnh
                    <?php endif; ?>
                    &nbsp<input class="input" type="file" name="Image" id="Image"/>
                </td>
            </tr>

            <tr>
                <td><label for="Featured">Danh mục hot</label></td>

                <td>
                    <?php
                    $st1 = '';
                    $st2 = '';
                    if ($item != null) {

                        if ($item->Featured == 1) $st1 = ' selected';

                        else $st2 = ' selected';
                    } else $st2 = ' selected';

                    ?>
                    <select name="Featured" id="Featured">
                        <option value="1"<?php echo $st1; ?>>Có</option>
                        <option value="0"<?php echo $st2; ?>>Không</option>
                    </select>
                </td>
            </tr>

            <tr>
                <td><label for="Category">Danh mục cha<font style="color: red">*</font></label></td>

                <td>
                    <select name="ParentCategory" id="ParentCategory">
                        <?php

                        foreach ($categories as $cate):

                            $selected = '';
                            if ($item->ParentCategoryID == $cate['id']) $selected = ' selected';
                            ?>

                            <option value="<?php echo $cate['id']; ?>"<?php echo $selected; ?>><?php echo $cate['name']; ?></option>
                        <?php endforeach; ?>
                    </select>
                </td>
            </tr>


            <tr>
                <td><label for="DisplayOrder">Sắp xếp</label></td>

                <td>
                    <input type="text" style="width:30px;" name="DisplayOrder" id="DisplayOrder"
                           value="<?php echo $item->DisplayOrder; ?>"/>
                </td>
            </tr>

            <tr>
                <td><label for="DisplayType">Dạng hiển thị</label></td>

                <td>
                    <select name="DisplayType" id="DisplayType">
                        <?php
                        $types = array('line' => 'Hàng', 'grid' => 'Lưới');
                        ?>
                        <?php foreach ($types as $type => $name): ?>
                            <option value="<?php echo $type; ?>"
                                    <?php if ($type == $item->DisplayType): ?>selected="selected"<?php endif; ?>><?php echo $name; ?></option>
                        <?php endforeach; ?>
                    </select>
                </td>
            </tr>

            <tr>
                <td><label for="Description">Miêu tả</label></td>

                <td>&nbsp<textarea name="Description" id="Description"
                                   style="width:300px;height:100px;"><?php echo $item->Description; ?></textarea>
                </td>
            </tr>


            <tr>
                <td></td>
                <td><input class="button" type="submit" name="update" value="Cập nhật">
                    <?php if ($item != null): ?>
                        <input type="hidden" name="itemId" value="<?php echo $item->CategoryID; ?>">
                    <?php endif; ?>
                    <input type="hidden" name="pageproductcategorytask" value="save">

                </td>

            </tr>
            </tbody>
        </table>
    </form>
</div>
