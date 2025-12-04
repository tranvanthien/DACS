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
    <div class="latest-news box"
         style="margin-left:0px;width:904px;margin-bottom:12px;height:auto;padding-bottom:42px;">
        <div class="header-bar">

            <div class="title">
                <?php echo $album->Name; ?>
            </div>

        </div>

        <div class="ltt-list-album" style="padding: 10px 10px 10px 10px;">

            <div class="album-detail">
                <div class="photo-left" style="width: 100%">
                    <?php if ($list != null): ?>
                        <?php foreach ($list as $photo): ?>
                            <div class="photo highslide-gallery" style="width:200px;margin-left:42px;margin-top:45px;">
                                <div class="shadow"><a href="<?php echo $photo->Image; ?>"
                                                       title="<?php echo $photo->Description; ?>" class="highslide"
                                                       onclick="return hs.expand(this)"><img
                                                src="<?php echo BASE_URL; ?><?php echo $photo->ImagePath; ?>"
                                                width="195" height="131"/></a></div>
                            </div>
                            <div class="highslide-caption">
                                <?php echo $photo->Name; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="no-result">Chưa có photo.</div>
                    <?php endif; ?>
                    <div class="clearfix"></div>
                </div>
            </div>
        </div>


    </div>


    <div style="text-align: left;">
        <?php echo $pageNav; ?>
    </div>
</div>        
        
      

			