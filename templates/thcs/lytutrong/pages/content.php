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

    .list-news .title a:hover {
        color: #f48a0c;
    }

    .news-detail {
        padding: 10px 10px 10px 10px;
    }

    .news-detail .title a {
        font-size: 17px;
    }

    .col-news {

    }
</style>

<div class="ltt-detail-page" style="float:left;">
    <div class="box col-news" style="width:901px;margin-bottom:12px;">
        <div style="height: 23px;border-bottom:2px solid #cccccc;padding-top:7px;padding-left:10px;" class="header">
            <a href="<?php echo BASE_URL; ?>">TRANG CHỦ</a> › <a style="text-transform: uppercase;"
                                                                 href="<?php echo BASE_URL . $content->Slug; ?>"><?php echo $content->Name; ?></a>
        </div>

        <div class="content news-detail min-height">


            <div>


                <?php echo htmlspecialchars_decode($content->Content); ?>

            </div>


        </div>

    </div>

</div>
        
