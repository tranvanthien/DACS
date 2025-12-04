<style>
    .header a {
        font-weight: bold;
        color: #474747;
    }

    .list-news {
        padding: 10px 10px 10px 10px;
    }

    .list-news .item {
        margin-bottom: 25px;
    }

    .list-news .title {
        margin-bottom: 10px;
    }

    .list-news .title a {
        color: #213090;
        font-weight: bold;
    }
</style>
<div class="ltt-detail-page " style="float:left;">
    <div class="box" style="width:901px;margin-bottom:12px;float:left;">
        <div style="height: 23px;border-bottom:2px solid #cccccc;padding-top:7px;padding-left:10px;" class="header">
            <a href="<?php echo BASE_URL; ?>">TRANG CHỦ</a> › <a style="text-transform: uppercase;"
                                                                 href="<?php echo $category->Url; ?>"><?php echo $category->Name; ?></a>
        </div>

        <div class="content list-news min-height">
            <?php if ($listnews != null): ?>
                <?php foreach ($listnews as $item): ?>
                    <div class="item clearfix">
                        <div class="title"><a href="<?php echo $item->Url; ?>"><?php echo $item->Name; ?></a></div>
                        <?php if ($item->Image != 'http://pgdsontra.edu.vn/'): ?>
                            <div style="float: left;width:120px;margin-right:10px;">
                                <a href="<?php echo $item->Url; ?>"><img class="img" src="<?php echo $item->Image; ?>"
                                                                         alt="" style="border:none;" width="120"/></a>
                            </div>
                        <?php endif; ?>
                        <div style="<?php if ($item->Image != 'http://pgdsontra.edu.vn/'): ?>float: left;width:613px;<?php else: ?>width:743px;<?php endif; ?>text-align:justify;">
                            <?php echo strlen(trim(kses($item->ShortContent))) < 70 ? substringWithKses($item->FullContent, 70) : kses($item->ShortContent); ?>

                        </div>

                        <div class="clearfix"></div>
                        <div style="float: right;margin-right:5px;"><a href="<?php echo $item->Url; ?>">Xem tiếp ›</a>
                        </div>
                    </div>
                    <div class="clearfix"></div>

                <?php endforeach; ?>
            <?php else: ?>
                <div class="no-result">Chưa có tin</div>
            <?php endif; ?>
        </div>

    </div>
    <div style="text-align: left;">
        <?php echo $pageNav; ?>
    </div>
</div>        
        
        