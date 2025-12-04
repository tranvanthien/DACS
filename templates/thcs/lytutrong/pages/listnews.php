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
    <div class="box" style="width:901px;margin-bottom:12px;float:left;">
        <div style="height: 23px;border-bottom:2px solid #cccccc;padding-top:7px;padding-left:10px;" class="header">
            <a href="<?php echo BASE_URL; ?>">TRANG CHỦ</a> › <a style="text-transform: uppercase;"
                                                                 href="<?php echo $category->Url; ?>"><?php echo $category->Name; ?></a>
        </div>

        <div class="content list-news min-height">
            <?php if ($listnews != null): ?>
                <?php foreach ($listnews as $item):

                    if ($page->getLevel(1) == 'tai-lieu-van-ban') {
                        $item->ShortContent = htmlspecialchars_decode($item->ShortContent);
                    } else {
                        $text = strip_tags($item->ShortContent);
//                        $text = preg_replace('/[^a-zA-Z0-9 ]/', '', $text);
                        $item->ShortContent = $text;
                    }

                    ?>
                    <div class="item ltt-item clearfix">
                        <div class="ltt-list-news-title">
                            <div class="title"><a href="<?php echo $item->Url; ?>"><?php echo $item->Name; ?></a></div>
                            <div style="margin-right:5px;"><p>Đăng ngày: <?php echo date('d/m/Y', strtotime($item->CreatedOn)); ?></p></div>
                        </div>
                        <div class="ltt-style-item-news">
                            <?php if ($page->getLevel(1) != 'tai-lieu-van-ban'): ?>
                                <div class="ltt-news-item-image" style="float: left;width:120px;margin-right:10px;">
                                    <a href="<?php echo $item->Url; ?>"><img class="img" src="<?php echo $item->Image; ?>"
                                                                             alt="" style="border:none;" width="120"/></a>

                                </div>
                            <?php else: ?>
                                <div style="float: left;width:50px;margin-right:10px;">
                                    <a href="<?php echo $item->Url; ?>"><img class="img" src="<?php echo $item->Image; ?>"
                                                                             alt="" style="border:none;" width="50"/></a>
                                </div>
                            <?php endif; ?>
                            <div class="ltt-news-item-description" style="<?php if ($page->getLevel(1) != 'tai-lieu-van-ban'): ?>float: left;width:613px;<?php else: ?>width:743px;<?php endif; ?>text-align:justify;">
                                <!--                            --><?php //echo strlen(trim($item->ShortContent)) < 70 ? substringWithKses($item->FullContent, 70) : $item->ShortContent; ?>
                                <?php
                                if (strlen($item->ShortContent) > 200) {
                                    echo (mb_substr($item->ShortContent, 0, 200, 'UTF-8')) . '...';
                                } else {
                                    echo $item->ShortContent;
                                }
                                ?>
                            </div>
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
        
        