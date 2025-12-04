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
<div class="ltt-detail-page" style="float:left;">
    <div class="box" style="width:902px;margin-bottom:12px;float:left;">
        <div style="height: 23px;border-bottom:2px solid #cccccc;padding-top:7px;padding-left:10px;" class="header">
            <span>Kết quả tìm kiếm với từ khóa '<?php echo $keywords; ?>'</span>
        </div>

        <div class="content list-news min-height">
            <?php if ($listnews != null): ?>
                <?php foreach ($listnews as $item): ?>
                    <div class="item clearfix">
                        <div class="title"><a href="<?php echo $item->Url; ?>"><?php echo $item->Name; ?></a></div>
                        <?php if ($item->Image != 'http://pgdsontra.edu.vn'): ?>
                            <div style="float: left;width:120px;margin-right:10px;">
                                <a href="<?php echo $item->Url; ?>"><img title="Click vào đây để tải tài liệu này"
                                                                         class="img" src="<?php echo $item->Image; ?>"
                                                                         alt="" style="border:none;" width="120"/></a>
                            </div>
                        <?php endif; ?>
                        <div style="<?php if ($item->Image != 'http://pgdsontra.edu.vn'): ?>float: left;width:613px;<?php else: ?>width:743px;<?php endif; ?>text-align:justify;">
                            <?php echo substringWithKses(htmlspecialchars_decode($item->FullContent), 70); ?>

                        </div>

                        <div class="clearfix"></div>
                        <div style="float: right;margin-right:5px;"><a href="<?php echo $item->Url; ?>">Xem tiếp ›</a>
                        </div>
                    </div>
                    <div class="clearfix"></div>

                <?php endforeach; ?>
            <?php else: ?>
                <div class="no-result">Không có kết quả</div>
            <?php endif; ?>
        </div>

    </div>
    <div style="text-align: left;">
        <?php echo $pageNav; ?>
    </div>
</div>