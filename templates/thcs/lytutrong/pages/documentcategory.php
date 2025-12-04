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

    .ltt-container {
        background: #FFF !important;
        padding: 20px;
        margin: 0 auto;
    }
    .ltt-big-description {
        width: 100%;
        display: flex;
    }
    .ltt-description-image {
        display: inline-block;
        width: auto;
    }
    .ltt-description-content {
        display: inline-block;
    }

</style>
<div class="ltt-detail-page ltt-list-document" style="float:left;">


    <div class="latest-news box" style="width:901px;margin-bottom:12px;margin-left:0px;height:auto;">
        <div class="header-bar">
            <div class="star-icon"></div>
            <div class="title">
                GIÁO ÁN ĐIỆN TỬ
            </div>

        </div>
        <div class="ltt-container">
            <div class="ltt-big-description">
                <div class="ltt-description-image">
                    <img src="<?php echo BASE_URL; ?>images/icon_giao-an-dien-tu.jpg" alt="Giáo án điện tử"/>
                </div>

                <div class="ltt-description-content">
                    <div class="ltt-description-content-title">
                        <img src="<?php echo BASE_URL; ?>images/welcome.jpg"/><br/>
                    </div>
                    <div class="ltt-description-content-description" style="text-align:justify; color:#000000; font-size:14px;margin:10px 3px 3px 3px;">
                        Thư viện giáo án điện tử là nơi chia sẻ các tài liệu học tập do các thầy cô của trường THCS Lý
                        Tự Trọng đã và đang cùng nhau xây dựng. Mời các bạn truy cập và tham gia góp phần xây dựng thư
                        viện nếu có khả năng.<br/>Mọi chi tiết bài viết, giáo án xin liên hệ qua email: <a
                                href="mailto:thcslytutrongst@gmail.com">thcslytutrongst@gmail.com</a>
                    </div>
                </div>
            </div>


            <?php

            if ($categories != null):?>
                <?php foreach ($categories as $category): ?>
                    <div class="ltt-document-header" style="width:100%; border-bottom:solid 1px #2a60b5; height:20px;">
                        <div class="" style="float:left;">
                            <div style="color:#2a60b5; font-weight:bold; background: url('<?php echo BASE_URL; ?>images/nav-top.png') no-repeat; width: 150px; text-align:justify; height:15px; padding-bottom:4px; padding-left:17px;">
                                <?php echo $category['name']; ?>
                            </div>
                        </div>

                        <div style="float:right;">
                            <a href="<?php echo $category['url']; ?>">Xem tất cả</a>
                        </div>
                        <div class="clearfix"></div>
                    </div>
                    <?php
                    $documents = News::getLatestNews(array('giao-an-dien-tu', $category['level2']), 9);
                    ?>


                    <div class="clearfix ltt-document-item"
                         style="margin-top:10px;width:100%; -moz-border-radius: 10px; border-radius: 10px; border:solid 1px #9c9c9c; min-height:50px;padding-bottom:10px;">
                        <?php if ($documents != null): ?>
                            <?php foreach ($documents as $document):
                                $ex = explode('|', ($document->ShortContent));
                                ?>
                                <!-- ITEM -->
                                <div  style="float:left; width:247px; margin-bottom:10px;">
                                    <div c style="float:left; width:41px; padding:5px 0px 0px 4px;">
                                        <img src="<?php echo BASE_URL; ?>images/icons/<?php echo $ex[1]; ?>.png"
                                             width="41" height="41" alt="<?php echo $document->Name; ?>"/>
                                    </div>
                                    <div style="float:left; width:160px; text-align:justify; padding:7px 0px 0px 4px;">
                                        <a href="<?php echo htmlspecialchars($ex[0]); ?>"><?php echo $document->Name; ?></a>
                                        <br/>
                                        <span style="font-size: 12px; font-style: italic;">Ngày gửi: <?php echo Date::MysqlDateToFormat($document->CreatedOn, 'd/m/Y'); ?></span>
                                    </div>
                                </div>


                                <!-- ITEM -->

                            <?php endforeach; ?>
                            <div class="clearfix"></div>
                        <?php else: ?>
                            <div class="no-result">Chưa có tài liệu</div>
                        <?php endif; ?>
                    </div>
                    <br/>
                <?php endforeach; ?>
            <?php endif; ?>


        </div>

    </div>


    <div style="text-align: left;">
        <?php echo $pageNav; ?>
    </div>
</div>        
        