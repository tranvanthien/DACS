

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
                                                                 href="<?php echo $category->Url; ?>"><?php echo $category->Name; ?></a>
        </div>

        <div class="content news-detail">

            <div class="title"><a href="<?php echo $news->Url; ?>"><?php echo $news->Name; ?></a></div>

            <div style="margin-top: 10px;"><!-- AddThis Button BEGIN -->
                <div class="addthis_toolbox addthis_default_style ">
                    <a class="addthis_button_preferred_1"></a>
                    <a class="addthis_button_preferred_2"></a>
                    <a class="addthis_button_preferred_3"></a>
                    <a class="addthis_button_preferred_4"></a>
                    <a class="addthis_button_compact"></a>
                    <a class="addthis_counter addthis_bubble_style"></a>
                </div>
                <script type="text/javascript"
                        src="http://s7.addthis.com/js/250/addthis_widget.js#pubid=xa-4f5108cf7484ed49"></script>
                <!-- AddThis Button END --></div>
            <div style="margin-top:10px;color:#bbb;">Đăng
                ngày: <?php echo Date::MysqlDateToFormat($news->CreatedOn, 'd/m/Y'); ?></div>
            <div style="margin-top:5px;color:#bbb;">Lượt xem: <?php echo $news->View; ?></div>
            <div class="ltt-content" style="width: 100%; overflow: hidden">

                <?php if ($news->ShowAvatar == 1): ?>
                    <?php if ($news->Image != "http://pgdsontra.edu.vn/"): ?>
                        <img class="ltt-content-image" style="margin:0px 15px 15px 15px;" src="<?php echo $news->Image;?>"
                             height="225"/>
                    <?php endif; ?>
                <?php endif; ?>
                <?php echo htmlspecialchars_decode($news->FullContent); ?>

            </div>
        </div>

    </div>

    <div class="box" style="padding:10px 10px 10px 10px;width:881px;margin-bottom:10px;">
        <div class="news-item-title" style="color: #474747;font-weight:bold;font-size:14px;">Các tin trước</div>

        <div class="list-news-item">
            <?php if ($olderNews != null): ?>
                <ul class="news-list">
                    <?php foreach ($olderNews as $news): ?>
                        <li><a href="<?php echo $news->Url; ?>"><?php echo $news->Name; ?></a> <span
                                    style="color:#aaa;font-style: italic;">(<?php echo Date::MysqlDateToFormat($news->CreatedOn, 'd/m/Y'); ?>)</span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </div>


    <div class="box" style="padding:10px 10px 10px 10px;width:881px;margin-bottom:20px;">
        <div id="fb-root" style="width: 100%"></div>
        <div class="fb-page" style="width: 100%; overflow: hidden" data-href="https://www.facebook.com/100063579482751" data-tabs="timeline" data-width="770"
             data-height="" data-small-header="false" data-adapt-container-width="true" data-hide-cover="false"
             data-show-facepile="true">
            <blockquote cite="https://www.facebook.com/100063579482751" class="fb-xfbml-parse-ignore"><a
                        href="https://www.facebook.com/100063579482751">Trường THCS Lý Tự Trọng - Sơn Trà - Đà Nẵng</a>
            </blockquote>
        </div>
    </div>


</div>

<script>
    window.fbAsyncInit = function () {
        FB.init({
            xfbml: true,
            version: 'v17.0'
        });
    };

    window.addEventListener('load', function () {
        setTimeout(function () {
            const script = document.createElement('script');
            script.src = "https://connect.facebook.net/vi_VN/sdk.js";
            script.async = true;
            script.defer = true;
            script.crossOrigin = "anonymous";
            document.body.appendChild(script);
        }, 0);
    });
</script>
        