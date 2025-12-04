<?php global $boxs, $menu; ?>

<style>
    .clamp-2-lines {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    @media (max-width: 1100px) {
        .home-content {
            flex-direction: column !important;

        }
        .home-content .big-box{
            width: 100%;
            padding: 0;
            float: none;
            margin-top: 10px; /* Thêm margin top */
            overflow: hidden;
            height: auto;
        }
        .home-content .featured-news-content {
            float: none;
            width: 100%; /* Thay đổi chiều rộng thành 100% để nó tự động xếp hàng */
            margin-right: 0; /* Xóa margin phải */
            margin-top: 0px; /* Thêm margin top */
            overflow: hidden; /* Ẩn tràn nội dung nếu có */
            height: auto;
        }
        .home-content .featured-news-content .item-box {
            float: none !important;
            height: auto;
        }
        .home-content .featured-news-content .photo {
            float: none;
        }

        .home-content .slideshow-div,
        .home-content .news-box {
            width: 100% !important;
            margin-top: 10px;
        }

        .home-content .photo-url,
        .home-content .photo-title {
            width: 50% !important;
        }
        .home-content .photo-img {
            width: 100%;
            height: auto;
        }
        .home-content .list-item-photo {
            width: 100%;
            justify-content: space-between;
        }
        .home-content .list-item-photo .item-box {
            width: 33%;
        }
        .home-content .list-item-photo .item-box img {
            width: 100% !important;
            height: 250px;
        }


    }

</style>

<div class="" style="width: 100%;display: flex;justify-content: center;align-items: center;flex-direction: column;">

    <div class="home-content"
         style="
            margin-left: 0.5rem;
            width: -webkit-fill-available;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: row;
            margin-right: 0.5rem;
        "
    >
        <!-- FEATURED NEWS -->
        <div class="featured-news box big-box" style="box-sizing: content-box; display: flex; flex-direction: column;">
            <?php
            $featuredNews = News::getFeaturedNews(4);
            ?>
            <?php if ($featuredNews != null): ?>
                <?php $news = $featuredNews[0]; ?>
                <div class="featured-news-content" id="featured_<?php echo $i + 1; ?>"
                     <?php if ($i != 0): ?>style="display:none;"<?php endif; ?>>
                    <div class="photo" style="width: 100%;display: flex;justify-content: center;align-items: start; flex-direction: row;">
                        <a class="photo-url" href="<?php echo $news->Url; ?>"><img class="photo-img" style="object-fit: contain;" src="<?php echo $news->Image; ?>" width="300" height="203"/></a>
                        <div class="excerpt photo-title" style="margin-left:10px; overflow: hidden;">
                            <div class="title">
                                <a href="<?php echo $news->Url; ?>"><?php echo $news->Name; ?></a>
                            </div>
                            <p class="news-description">
                                <?php
                                    $news->ShortContent = strip_tags($news->ShortContent);
                                    $words = explode(' ', trim($news->ShortContent));
                                    $short = implode(' ', array_slice($words, 0, 40)) . (count($words) > 40 ? '...' : '');
                                    echo $short == '' 
                                        ? substringWithKses(implode(' ', array_slice(explode(' ', strip_tags($news->FullContent)), 0, 40))) . "..." 
                                        : $short;
                                ?>
                            </p>
                        </div>
                    </div>
                </div>
                <div class="list-item-photo" style="display: flex;">
                    <?php foreach ($featuredNews as $i => $news): if ($i == 0) continue; ?>
                        <div class="item-box" style="display: flex; flex-direction: column;">
                            <div class="photo" style="margin-right:4px; margin-top:10px; overflow: hidden;">
                                <a href="<?php echo $news->Url; ?>"><img src="<?php echo BASE_URL . $news->ImagePath; ?>" width="160" height="90"/></a>
                            </div>
                            <div class="title clamp-2-lines" style="font-size:12px;">
                                <a href="<?php echo $news->Url; ?>"><?php echo $news->Name; ?></a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>


        <div class="slideshow-div"
             style="
                width: 374px;
                height: 388px;
                margin-left: 10px;
            ">

            <style>
                .slideshow {
                    height: 100%;
                    width: 100%;
                    border: 1px solid #ddd;
                }

                .slideshow img {
                    width: 100%;
                    height: 100%;
                    object-fit: cover;
                }
            </style>

            <?php
            if (!class_exists('Photo'))
                importModel('Pages.Album', 'Photo');
            $photos = Photo::getLatestPhoto(7);
            ?>

            <div id="carouselExampleCaptions" class="slideshow carousel slide" data-bs-ride="carousel">
                <div class="carousel-indicators">
                    <?php if ($photos != null):?>
                        <?php foreach ($photos as $key => $photo): ?>
                            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="<?php echo $key; ?>" <?php if ($key === 0) echo 'class="active"'; ?> aria-current="true" aria-label="Slide <?php echo $key + 1; ?>"></button>
                        <?php endforeach; ?>
                    <?php endif; ?>

                </div>
                <div class="carousel-inner" style="height: 100%;">
                    <?php if ($photos != null):?>
                        <?php foreach ($photos as $key => $photo): ?>
                            <div class="carousel-item <?php if ($key === 0) echo 'active'; ?>" style="height: 100%;">
                                <img src="<?php echo BASE_URL; ?><?php echo $photo->ImagePath; ?>" class="d-block w-100"  alt="...">

                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>


        <!-- LATEST NEWS -->
        <?php

        $latestNews = News::getLatestNews('', 16);
        // var_dump($latestNews);
        ?>

        <style>
            .dis-none {
                display: block;
            }

            @media (max-width: 991px) {
                .dis-none {
                    display: none;
                }

                .col1 {
                    width: 100%;
                }
            }


        </style>

        <div class="news-box latest-news box">
            <div class="header-bar">

                <div class="title">
                    TIN MỚI
                </div>
            </div>

            <div class="content">
                <?php if ($latestNews != null): ?>
                    <div class="scrollable">
                        <ul class="items">
                            <?php foreach ($latestNews as $news):
                                //var_dump($news);
                                ?>
                                <li class="item"><a href="<?php echo $news->Url; ?>"><?php echo $news->Name; ?></a></li>
                            <?php endforeach; ?>

                        </ul>
                    </div>
                <?php else: ?>
                    <div class="no-result">Chưa có tin</div>
                <?php endif; ?>

            </div>
        </div>
    </div>
    <!-- RIGHT BANNER -->

    <div class="" style="width: 100%; margin-top: 12px;">

        <div class="double-banner" style="width: 100%; display: flex; justify-content: space-between; align-items: center">
            <?php
                global $db;
                $sql = "SELECT * FROM #__Banner";
                $result = $db->query($sql);

                $banners = $result->fetch_all();
            ?>
            <img src="<?php echo  $banners[0][2]; ?>" style="width:545px; height:250px;"/>
            <img src="<?php echo  $banners[1][2]; ?>" style="width:545px; height:250px;"/>
        </div>

        <div class="clearfix"></div>
    </div>


    <!-- MID BANNER -->

    <div class="clearfix"></div>

    <!-- MAIN CONTENT -->


</div>

<div class="col1">
    <!-- LICH CONG TAC -->


    <?php

    foreach ($boxs as $i => $box):

        ?>
        <div class="box-tab box" <?php if ($i == 0): ?>style="height:221px;overflow: scroll;" <?php endif;
        ?><?php if ($i > 0): ?>style="height:242px;overflow: scroll;"<?php endif;
        ?>>
            <div class="header-bar">
                <div class="tabs">
                    <?php
                    $first = false;
                    foreach ($box as $slug => $name):

                        $id = str_replace('/', '', $slug);
                        ?>
                        <div class="<?php if (!$first): ?>select-tab<?php $first = true; else: ?>tab<?php endif; ?>">
                            <div class="left"></div>
                            <div class="title" rel="<?php echo $id; ?>"><a
                                        href="<?php echo BASE_URL; ?><?php echo $slug; ?>/"><?php echo $name; ?></a>
                            </div>
                            <div class="right"></div>
                            <div class="clearfix"></div>
                        </div>
                    <?php endforeach; ?>

                    <div class="clearfix"></div>
                </div>
            </div>
            <div class="clearfix"></div>
            <?php
            $i = 0;
            foreach ($box as $slug => $name):

                $id = str_replace('/', '', $slug);
                ?>
                <div class="content" id="<?php echo $id; ?>" <?php if ($i != 0){ ?>style="display:none;"<?php }
                $i++; ?>>
                    <?php
                    $latestNews = News::getLatestNews(strpos($slug, '/') > 0 ? explode('/', $slug) : $slug, 4);

                    if ($latestNews != null):
                        $first = $latestNews[0];
                        unset($latestNews[0]);
                        ?>
                        <div class="title">
                            <a href="<?php echo $first->Url; ?>"><?php echo $first->Name; ?></a>
                        </div>
                        <div style="margin-top:4px;">
                            <div class="photo">
                                <a href="<?php echo $first->Url; ?>"><img
                                            src="<?php if ($first->Image == 'http://pgdsontra.edu.vn/'): ?><?php echo BASE_URL; ?>images/photo1.png<?php else: echo $first->Image; ?><?php endif; ?>"
                                            width="133" height="89"/></a>
                            </div>
                            <div class="text">
                                <?php $short = substringWithKses($first->ShortContent, 33) . '...';
                                echo $short == '' ? substringWithKses(str_replace('  ', '', $first->FullContent), 25) . "..." : $short; ?>
                            </div>
                            <div class="clearfix"></div>
                        </div>
                        <ul class="news-list">
                            <?php foreach ($latestNews as $news):

                                ?>
                                <li><a href="<?php echo $news->Url; ?>"><?php echo $news->Name; ?></a></li>

                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <div class="no-result">Chưa có tin</div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>

        </div>
    <?php endforeach; ?>

</div>

<div class="col2 dis-none">
    <div class="box style-box" style="height:221px;overflow: scroll;">
        <div class="title header-bar orange-medium">
            <a href="<?php echo BASE_URL; ?>goc-hoc-sinh/thong-diep/">THÔNG ĐIỆP</a>
        </div>

        <div class="content">
            <?php
            $latestNews = News::getLatestNews(array('goc-hoc-sinh', 'thong-diep'), 9);
            if ($latestNews != null):?>

                <ul class="news-list">
                    <?php foreach ($latestNews as $news): ?>
                        <li><a href="<?php echo $news->Url; ?>"><?php echo $news->Name; ?></a></li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <div class="no-result">Chưa có tin</div>
            <?php endif; ?>
        </div>

    </div>
    <div class="box style-box" style="height:242px;overflow: scroll;">
        <div class="title header-bar orange-medium">
            <a href="<?php echo BASE_URL; ?>giao-an-dien-tu/">Giáo án điện tử</a>
        </div>

        <div class="content" style="padding-top:0px;">
            <?php
            $latestNews = News::getLatestNews('giao-an-dien-tu', 9);
            if ($latestNews != null):?>

                <ul class="document-list">
                    <?php foreach ($latestNews as $news):
                        $ex = explode('|', ($news->ShortContent));
                        ?>
                        <li class="<?php echo $ex[1]; ?>"><a href="<?php echo  htmlspecialchars($ex[0]); ?>"
                                                             target="_blank"><?php echo $news->Name; ?></a></li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <div class="no-result">Chưa có tin</div>
            <?php endif; ?>
        </div>
    </div>

    <div class="box style-box" style="height:242px;overflow: scroll;">
        <div class="title header-bar blue-medium">
            <a href="<?php echo BASE_URL; ?>tai-lieu-van-ban/tai-lieu-truong/">Tài liệu trường</a>
        </div>

        <div class="content">
            <?php
            $latestNews = News::getLatestNews(array('tai-lieu-van-ban', 'tai-lieu-truong'), 9);
            if ($latestNews != null):?>

                <ul class="document-list">
                    <?php foreach ($latestNews as $news): ?>
                        <li><a href="<?php echo $news->Url; ?>"><?php echo $news->Name; ?></a></li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <div class="no-result">Chưa có tin</div>
            <?php endif; ?>
        </div>

    </div>


    <div class="box style-box" style="height:242px;overflow: scroll;">
        <div class=" title header-bar blue-medium">
            <a href="<?php echo BASE_URL; ?>tai-lieu-van-ban/mau-van-ban-giay-to/">Mẫu văn bản - Giấy tờ</a>
        </div>

        <div class="content">
            <?php
            $latestNews = News::getLatestNews(array('tai-lieu-van-ban', 'mau-van-ban-giay-to'), 9);
            if ($latestNews != null):?>

                <ul class="document-list">
                    <?php foreach ($latestNews as $news): ?>
                        <li><a href="<?php echo $news->Url; ?>"><?php echo $news->Name; ?></a></li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <div class="no-result">Chưa có tin</div>
            <?php endif; ?>
        </div>

    </div>


</div>


		