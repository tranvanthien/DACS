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

    .latest-news .title a {
        color: #474747;
    }

    .latest-news .title a:hover {
        color: #F48A0C;
    }
</style>
<div class="ltt-detail-page" style="float:left;width:904px;">


    <?php if ($list != null): ?>
        <?php foreach ($list as $item): ?>

            <div class="latest-news box"
                 style="margin-left:0px;width:904px;margin-bottom:12px;height:auto;padding-bottom:10px;">
                <div class="header-bar">
                    <div class="star-icon"></div>
                    <div class="title">
                        <?php echo $item->Name; ?>
                    </div>

                </div>
                <div class="ltt-list-album" style="padding: 10px 10px 10px 10px;">

                    <div class="album-detail">
                        <div class="photo-left">
                            <?php if ($item->Photos != null): ?>
                                <?php foreach ($item->Photos as $i => $photo): ?>
                                    <div class="photo highslide-gallery"
                                         style="width:130px;height:130px;margin-right:30px;"><a
                                                href="<?php echo $photo->Image; ?>"
                                                title="<?php echo $photo->Description; ?>" class="highslide"
                                                onclick="return hs.expand(this)"><img
                                                    src="<?php echo BASE_URL; ?><?php echo $photo->ImagePath; ?>"
                                                    width="130" height="100"/></a>
                                        <div class="highslide-caption" style="text-align: center;">
                                            <?php echo $photo->Name; ?>
                                        </div>
                                    </div>
                                    <?php if ($i == 3) break; ?>
                                <?php endforeach; ?>
                            <?php endif; ?>
                            <div class="clearfix"></div>
                        </div>
                        <div class="photo-right">
                            <div class="photo highslide-gallery" style="text-align: center;"><a
                                        href="<?php echo $item->Image; ?>" title="<?php echo $photo->Description; ?>"
                                        class="highslide" onclick="return hs.expand(this)"><img
                                            src="<?php echo BASE_URL; ?><?php echo $item->ImagePath; ?>"
                                            height="240"/></a>
                                <div class="highslide-caption">
                                    <?php echo $item->Name; ?>
                                </div>
                            </div>
                        </div>
                        <div class="clearfix"></div>
                    </div>

                    <div style="float: right;"><a href="<?php echo $item->Url; ?>">Xem tất cả ›</a></div>

                </div>

            </div>

        <?php endforeach; ?>
    <?php endif; ?>


    <div style="text-align: left;">
        <?php echo $pageNav; ?>
    </div>
</div>        
        
        