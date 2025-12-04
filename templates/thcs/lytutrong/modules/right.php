<div class="col3 dis-none"
     <?php if ($page->isCurrentPage('News.ListNews')): ?>style="margin-left:12px;margin-top:0px;"
     <?php elseif (!$page->isHomePage()): ?>style="margin-left:12px;margin-top:0px;"<?php endif; ?>>

    <div class="box style-box ltt-style-box" style="height:221px;">
        <div class="title header-bar blue-medium">
            <a href="#">Thông báo
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                     class="bi bi-megaphone-fill loa" viewBox="0 0 16 16" style="
                    horizontal-align: mi;
                    margin-left: 0.5rem;
                ">
                    <path d="M13 2.5a1.5 1.5 0 0 1 3 0v11a1.5 1.5 0 0 1-3 0zm-1 .724c-2.067.95-4.539 1.481-7 1.656v6.237a25 25 0 0 1 1.088.085c2.053.204 4.038.668 5.912 1.56zm-8 7.841V4.934c-.68.027-1.399.043-2.008.053A2.02 2.02 0 0 0 0 7v2c0 1.106.896 1.996 1.994 2.009l.496.008a64 64 0 0 1 1.51.048m1.39 1.081q.428.032.85.078l.253 1.69a1 1 0 0 1-.983 1.187h-.548a1 1 0 0 1-.916-.599l-1.314-2.48a66 66 0 0 1 1.692.064q.491.026.966.06"></path>
                </svg>
            </a>
        </div>

        <div class="content">
            <?php

            $list = Category::getAllCategory('DisplayOrder', 'ASC');

            ?>

            <?php if ($list != null): ?>
                <div class="ltt-scrollable">
                    <ul class="items">
                        <?php foreach ($list as $item):
                            //var_dump($news);
                            ?>
                            <li class="item">
                                <img border="0" src="<?php echo DATA_URL; ?>images/bl4.gif" style="vertical-align: unset;">
                                <a href="<?php echo $item->Url; ?>"><?php echo $item->Name; ?></a>
                            </li>
                        <?php endforeach; ?>

                    </ul>
                </div>
            <?php else: ?>
                <div class="no-result">Chưa có danh mục</div>
            <?php endif; ?>

        </div>
    </div>

    <div class="box style-box ltt-style-box" style="height:242px;">
        <div class="title header-bar blue-medium">
            <a href="">Liên kết website
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-link-45deg loa" viewBox="0 0 16 16">
                    <path d="M4.715 6.542 3.343 7.914a3 3 0 1 0 4.243 4.243l1.828-1.829A3 3 0 0 0 8.586 5.5L8 6.086a1 1 0 0 0-.154.199 2 2 0 0 1 .861 3.337L6.88 11.45a2 2 0 1 1-2.83-2.83l.793-.792a4 4 0 0 1-.128-1.287z"></path>
                    <path d="M6.586 4.672A3 3 0 0 0 7.414 9.5l.775-.776a2 2 0 0 1-.896-3.346L9.12 3.55a2 2 0 1 1 2.83 2.83l-.793.792c.112.42.155.855.128 1.287l1.372-1.372a3 3 0 1 0-4.243-4.243z"></path>
                </svg>
            </a>
        </div>

        <div class="content">
            <ul class="news-list">
                <li style="text-align: left;"><img border="0" src="<?php echo DATA_URL; ?>images/bl4.gif" style="vertical-align: unset;"><a style="margin-left: 0.5rem; text-align: left;" href="http://vanban.moet.gov.vn/?page=1.5">Quản lý VB điều hành</a></li>
                <li style="text-align: left;"><img border="0" src="<?php echo DATA_URL; ?>images/bl4.gif" style="vertical-align: unset;"><a style="margin-left: 0.5rem; text-align: left;" href="http://www.moet.gov.vn/?page=9.6">Bộ Giáo dục và đào tạo</a></li>
                <li style="text-align: left;"><img border="0" src="<?php echo DATA_URL; ?>images/bl4.gif" style="vertical-align: unset;"><a style="margin-left: 0.5rem; text-align: left;" href="http://www.danang.edu.vn/">Sở giáo dục Tp.Đà Nẵng</a></li>
                <li style="text-align: left;"><img border="0" src="<?php echo DATA_URL; ?>images/bl4.gif" style="vertical-align: unset;"><a style="margin-left: 0.5rem; text-align: left;" href="http://pgdsontra.edu.vn/">PGD Quận Sơn Trà</a></li>
                <li style="text-align: left;"><img border="0" src="<?php echo DATA_URL; ?>images/bl4.gif" style="vertical-align: unset;"><a style="margin-left: 0.5rem; text-align: left;" href="http://www.haichaudn.edu.vn/">PGD Quận Hải Châu</a></li>
                <li style="text-align: left;"><img border="0" src="<?php echo DATA_URL; ?>images/bl4.gif" style="vertical-align: unset;"><a style="margin-left: 0.5rem; text-align: left;" href="http://www.pgdthanhkhe.edu.vn/">PGD Quận Thanh Khê</a></li>
                <li style="text-align: left;"><img border="0" src="<?php echo DATA_URL; ?>images/bl4.gif" style="vertical-align: unset;"><a style="margin-left: 0.5rem; text-align: left;" href="http://www.lienchieudn.edu.vn/">PGD Quận Liên Chiểu</a></li>
                <li style="text-align: left;"><img border="0" src="<?php echo DATA_URL; ?>images/bl4.gif" style="vertical-align: unset;"><a style="margin-left: 0.5rem; text-align: left;" href="http://www.nguhanhson-dn.edu.vn/">PGD Quận Ngũ Hành Sơn</a></li>
                <li style="text-align: left;"><img border="0" src="<?php echo DATA_URL; ?>images/bl4.gif" style="vertical-align: unset;"><a style="margin-left: 0.5rem; text-align: left;" href="http://www.sontra.danang.gov.vn/">Cổng TT điện tử Q.Sơn Trà</a></li>
            </ul>
        </div>

    </div>

    <div class="box style-box">
        <div class="title header-bar blue-medium">
            <a href="">Hỗ trợ trực tuyến</a>
        </div>

        <div class="content" style="text-align:center;">
            <br>
            <div>

                <div class="support_name" style="color:#474747;font-weight:600;">Cô Hà Thị Ngọc Hoa</div>

                <div>
                    Hiệu trưởng
                </div>
                <div class="support_phone" style="color:#474747;font-weight:600;">
                    <a href="tel:02363831109">0914790207</a>
                    </div>

            </div>
            <hr style="width:100%;">
            <br>
            <div>

                <div class="support_name" style="color:#474747;font-weight:600;">Cô Nguyễn Thị Thủy</div>

                <div>
                    Phó hiệu trưởng
                </div>
                <div class="support_phone" style="color:#474747;font-weight:600;">
                    <a href="tel:0388262090">0388262090</a>
                </div>

            </div>

        </div>
    </div>


    <?php echo $counter; ?>

    <div class="img-links">
        <div>
            <a href="http://vnexpress.net"><img src="<?php echo BASE_URL; ?>images/links/vnexpress.png" width="183"
                                                height="49"/></a>
        </div>

        <div>
            <a href="http://dantri.com.vn"><img src="<?php echo BASE_URL; ?>images/links/dan-tri.png" width="183"
                                                height="62"/></a>
        </div>


    </div>

</div>

<div class="clearfix"></div>