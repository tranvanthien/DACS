<!DOCTYPE html>
<html lang="en">
<head>
    <title><?php echo $page->title; ?></title>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="icon" sizes="192x192" href="<?php echo DATA_URL; ?>images/logo.png" type="image/x-icon">
    <link rel="icon" sizes="32x32" href="<?php echo DATA_URL; ?>images/logo.png" type="image/x-icon">
    <link rel="icon" sizes="16x16" href="<?php echo DATA_URL; ?>images/logo.png" type="image/x-icon">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:ital,wght@0,300;0,400;0,700;0,900;1,300;1,400;1,700;1,900&display=swap" rel="stylesheet">

    <link rel="stylesheet" type="text/css" href="<?php echo DATA_URL; ?>css/style.css"/>
    <link rel="stylesheet" type="text/css" href="<?php echo DATA_URL; ?>css/responsivesss.css"/>
    <script language="javascript" type="text/javascript" src="http://code.jquery.com/jquery-1.7.2.min.js"></script>
    <script src="<?php echo DATA_URL; ?>js/jquery.hoverIntent.minified.js" language="javascript"></script>

    <link rel="stylesheet" type="text/css" href="<?php echo DATA_URL; ?>css/highslide.css"/>
    <script type="text/javascript" src="<?php echo DATA_URL; ?>js/highslide-with-gallery.js"></script>
    <script type="text/javascript" src="<?php echo DATA_URL; ?>js/thegioitruyenthong.js"></script>
    <link rel="stylesheet" type="text/css" href="<?php echo DATA_URL; ?>css/jquery.alerts.css" media="screen"/>
    <link rel="stylesheet" type="text/css" media="screen,projection"
          href="<?php echo DATA_URL; ?>js/totop/css/ui.totop.css"/>
    <script type="text/javascript" src="<?php echo DATA_URL; ?>js/jquery.alerts.js"></script>
    <script type="text/javascript" src="<?php echo DATA_URL; ?>js/fg.menu.js"></script>
    <script type="text/javascript" src="<?php echo DATA_URL; ?>js/jquery.mousewheel-3.0.4.pack.js"></script>
    <script type="text/javascript" src="<?php echo DATA_URL; ?>js/jquery.fancybox-1.3.4.pack.js"></script>
    <link rel="stylesheet" type="text/css" href="<?php echo DATA_URL; ?>css/jquery.fancybox-1.3.4.css" media="screen"/>
    <script src="<?php echo DATA_URL; ?>js/totop/js/easing.js" type="text/javascript"></script>
    <script src="<?php echo DATA_URL; ?>js/totop/js/jquery.ui.totop.js" type="text/javascript"></script>
    <?php if ($page->isHomePage()): ?>
        <script type="text/javascript" src="<?php echo DATA_URL; ?>js/jplayer/jquery.jplayer.min.js"></script>
        <script type="text/javascript" src="<?php echo DATA_URL; ?>js/scrollable.js"></script>
        <link href="<?php echo DATA_URL; ?>js/jplayer/skin/blue.monday/jplayer.blue.monday.css" rel="stylesheet"
              type="text/css"/>
        <script language="javascript" type="text/javascript">
            $(document).ready(function () {
                $(".scrollable").scrollable({
                    vertical: true,
                    mousewheel: true,
                    circular: true,
                    keyboard: false
                }).autoscroll({autoplay: true, steps: 1, interval: 4000});


                var config = {
                    over: function () {

                        if ($(this).parent().attr('class') != 'select-tab') {
                            $(this).parent().parent().find(".select-tab").attr('class', 'tab');
                            $(this).parent().attr('class', 'select-tab');
                            $(this).parent().parent().parent().parent().find(".content").hide();
                            $("#" + $(this).attr('rel')).fadeIn("medium");
                        }

                    },
                    timeout: 700
                };

                $(".tabs .title").hoverIntent(config);
            });
        </script>
    <?php endif; ?>


    <!-- required styles -->
    <link type="text/css" href="<?php echo DATA_URL; ?>css/menu/fg.menu.css" media="screen" rel="stylesheet"/>

    <link type="text/css" href="<?php echo DATA_URL; ?>css/menu/ui.theme.css" media="screen" rel="stylesheet"/>

    <script language="javascript" type="text/javascript">
        var BASE_URL = '<?php echo BASE_URL;?>';
        var DATA_URL = '<?php echo DATA_URL;?>';
        var currentMenuItem = '';

        function ShowTime() {
            var a = new Date;
            var b = new Array("01", "02", "03", "04", "05", "06", "07", "08", "09", "10", "11", "12");
            var c = new Array("Chủ nhật", "Thứ hai", "Thứ ba", "Thứ tư", "Thứ năm", "Thứ sáu", "Thứ bảy");
            var d = c[a.getDay()] + ", ";
            var e = a.getYear();
            var f = a.getDate();
            if (e < 1900) e += 1900;
            if (f < 10) d += "0" + a.getDate() + "/" + b[a.getMonth()] + "/" + e; else d += "" + a.getDate() + "/" + b[a.getMonth()] + "/" + e;
            var g = a.getMinutes();
            if (g < 10) {
                g = "0" + g
            }
            if (document.getElementById("timer") != null) {
                document.getElementById("timer").innerHTML = d + ", " + a.getHours() + ":" + g + ":" + a.getSeconds() + " GMT+7"
            }
        }

        $(document).ready(function () {


            ShowTime();

            setInterval("ShowTime()", 1000);

            $('#hierarchy').menu({
                content: $('.categories').html(),
                flyOut: true,
                positionOpts: {
                    directionH: 'right',
                    offsetY: 2,
                    posX: 'left',
                    posY: 'bottom',
                    directionV: 'down',
                    detectH: false,
                    offsetX: 0,
                    detectV: false
                },
                width: 250
            });

            //currentMenuItem = $('.main-menu > .hover').attr('class').replace('hover', '').replace(' ', '');

            $('.main-menu li').hoverIntent({
                    over: function () {

                        $('.under-menu ul').hide();

                        $('.main-menu li').removeClass('hover');

                        var id = $(this).attr('class').replace('hover', '').replace(' ', '');

                        $(this).addClass('hover');

                        $('#' + id).show();
                    }, timeout: 500
                }
            );


            var voteUrl = $("#voteBtn").attr('href');

            function vote() {
                if ($('.radio-btn-selected').length == 0) {
                    $.fancybox.cancel();
                    jAlert("Bạn phải chọn phương án!", "Thông báo");
                    return false;
                } else {
                    $("#voteBtn").attr('href', voteUrl + $('.radio-btn-selected').attr('id').replace('vote', '') + "/");

                    return true;
                }


            }

            $("#voteBtn").fancybox({onStart: vote});
            $("#viewResultBtn").fancybox();

            $(".radio-btn").click(function () {

                $(".radio-btn-selected").attr('class', 'radio-btn');
                $(this).attr('class', 'radio-btn-selected');
            });

            $(".vote-label").click(function () {

                $(".radio-btn-selected").attr('class', 'radio-btn');
                $("#" + $(this).attr('for')).attr('class', 'radio-btn-selected');
            });

            $().UItoTop({easingType: 'easeOutQuart'})
        });

    </script>

</head>
<body>
    <div class="wrapper1">
        <div class="wrapper2">
            <div class="main">


                <!-- BANNER -->
                <div class="banner" style="position:relative;">
                    <!--            OLD                         -->
                    <!--			<img src="/banner-ltt.jpg" />-->
<!--                    <img style="width: 100%;" src="--><?php //echo DATA_URL; ?><!--banner-ltt.jpg"/>-->
                    <img class="desktop-banner" style="width: 100%;" src="<?php echo DATA_URL; ?>ltt-banner-1.png"/>
                    <img class="mobile-banner" style="width: 100%;" src="<?php echo DATA_URL; ?>ltt-mobile-banner-2.png"/>
                    
                    <?php 
                    // Include animation nếu có animation được kích hoạt
                    // Đường dẫn tuyệt đối từ root
                    $animationFile = $_SERVER['DOCUMENT_ROOT'] . '/thcslytutrong1/animation/banner-animation.php';
                    
                    // Hoặc dùng đường dẫn tương đối
                    if (!file_exists($animationFile)) {
                        $animationFile = dirname(dirname(dirname(__DIR__))) . '/animation/banner-animation.php';
                    }
                    
                    if (file_exists($animationFile)) {
                        echo "<!-- Animation file found: $animationFile -->\n";
                        include $animationFile;
                    } else {
                        echo "<!-- Animation file NOT found: $animationFile -->\n";
                        echo "<!-- Tried path: " . dirname(dirname(dirname(__DIR__))) . "/animation/banner-animation.php -->\n";
                    }
                    ?>
                </div>


                <style>
                    /*____NAVIGATION ____*/
                    .menu {
                        width: 100%;
                        height: 35px;
                        padding: 0;
                        z-index: 999;
                        /*background: #0A246A;*/
                    }

                    .menu a {
                        color: black;
                    }

                    @media (min-width: 992px) {
                        #nav-new {
                            background: none;
                        }
                    }

                    @media (max-width: 991px) {
                        #nav-new {
                            background: white;
                        }

                        .tabar-res {
                            height: 45px;
                        }
                    }

                    #nav-new li:hover ul {
                        display: none;
                    }

                    #nav-new li:hover ul {
                        padding: 1rem;
                        display: block;
                        z-index: 9999;
                    }

                    #nav-new li:hover .current-page-a {
                        color: black;
                        font-weight: bold;
                    }

                    #nav-new li ul li:hover {
                        background: #0d3d6e;
                    }

                    #nav-new li ul li:hover a {
                        color: yellow;
                        font-weight: bold;
                    }


                    .menu ul#nav {
                        list-style-type: none;
                        padding: 0px;
                        margin: 0px;
                        position: absolute;
                        top: -5px;
                        left: -15px;
                    }

                    .menu ul#nav li {
                        height: 30px;
                        position: relative;
                        margin: 0px;
                        padding: 5px 5px;
                        list-style-type: none;
                        display: inline;
                    }

                    /*  sub menu */
                    #nav li {
                        float: left;
                        position: relative;
                        height: 40px;
                    }

                    #nav ul {
                        position: absolute;
                        width: 200px;
                        top: 37px;
                        display: none;
                    }

                    #nav ul li {
                        margin: 0;
                        padding: 0 !important;
                        display: inline-block;
                        width: 174px;
                        height: 20px;
                        background: #1567ba;
                        display: none;
                        opacity: .9; /* For IE 5-7 */
                        filter: progid:DXImageTransform.Microsoft.Alpha(Opacity=90); /* For IE 8 */
                        -MS-filter: "progid:DXImageTransform.Microsoft.Alpha(Opacity=90)";
                    }

                    #nav li ul li a {
                        text-align: left;
                        font-size: 13px !important;
                        line-height: 26px;
                        display: block;
                        color: #fff;
                        float: left;
                        font-size: 11px;
                        font-weight: normal;
                        text-transform: none;
                        font-size: 13px !important;
                        padding: 3px 5px 3px 10px !important;
                    }

                    #nav li ul a:hover {
                        background: #0d3d6e;
                        width: 91%;
                        padding: 3px 5px 3px 10px !important;
                        font-weight: bold;
                    }

                    #nav li:hover ul {
                        display: none;
                    }

                    #nav li:hover ul {
                        display: block;
                        z-index: 9999;
                    }

                    /*end sub menu*/
                    .menu ul li a:hover, .menu ul li a.active {
                        /*color: #fcee20 !important;*/
                        background: url('../images/active.png') no-repeat center;
                    }

                    .navigation {
                        list-style-type: none;
                        width: 204px;
                        overflow: hidden;
                        padding: 0px;
                        margin-left: 10px;
                        margin-top: -5px;
                        margin-bottom: -5px;
                    }

                    .navigation li {
                        background: url('../images/left-bg-line.png') no-repeat;
                        height: 30px;
                    }

                    .navigation li a {
                        color: #588c12;
                        padding-left: 20px;
                        display: block;
                        padding-top: 7px;
                        padding-bottom: 5px;
                    }

                    .cls_navi {
                        height: 45px;
                        margin-left: auto;
                        margin-right: auto;
                    }

                    .search {
                        margin-top: -5px
                    }

                    .txt_search {
                        width: 105px !important;
                    }

                    ltt-dropdown-style {

                    }

                    .ltt-dropdown-style li {
                        padding: 3px 10px 3px 10px;
                        background: #b0c8e145;
                    }

                    .ltt-dropdown-style li a {
                        color: black;
                        font-size: 12px;
                    }
                </style>
                <div class="cls_navi">
                    <div class="menu">
<!--                        NEWW          -->
                        <nav class="menu desktop-menu tabar-res navbar navbar-expand-lg bg-body-tertiary">
                            <div class="container-fluid" style="background: white;">
                                <a class="navbar-brand" href="<?php echo BASE_URL; ?>" style="background:url(<?php echo BASE_URL; ?>images/icon-home.png) no-repeat;display:block;width:19px;height:18px;margin-top:6px;"></a>
                                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                                    <span class="navbar-toggler-icon"></span>
                                </button>
                                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                                    <ul id="nav-new" class="navbar-nav me-auto mb-2 mb-lg-0">
                                        <li class="nav-item ltt-nav-item">
                                            <a class="nav-link ltt-nav-link" aria-current="page" href="<?php echo BASE_URL; ?>gioi-thieu/">Giới thiệu</a>
                                            <ul class="dropdown-menu ltt-dropdown-style" id="dropdownMenuGioiThieu" style="border-radius: 0px; padding: 0px;">
                                                <li><a href="<?php echo BASE_URL; ?>gioi-thieu-truong-thcs-ly-tu-trong/">Giới thiệu trường THCS Lý Tự Trọng</a></li>
                                                <li><a href="<?php echo BASE_URL; ?>tieu-su-ly-tu-trong/">Tiểu sử Lý Tự Trọng</a></li>
                                                <li><a href="<?php echo BASE_URL; ?>hanh-khuc-ly-tu-trong/">Hành khúc Lý Tự Trọng</a></li>
                                                <li><a href="<?php echo BASE_URL; ?>co-cau-to-chuc/">Cơ cấu tổ chức</a></li>
                                                <li><a href="<?php echo BASE_URL; ?>trang-thiet-bi/">Trang thiết bị</a></li>
                                                <li><a href="<?php echo BASE_URL; ?>thanh-tich/">Thành tích</a></li>
                                                <?php
                                                // Lấy danh mục con của Giới thiệu
                                                $gioiThieuCats = Category::getChildCategory(array('gioi-thieu'));
                                                if($gioiThieuCats != null) {
                                                    foreach($gioiThieuCats as $cat) {
                                                        echo '<li><a href="'.BASE_URL.'gioi-thieu/'.$cat->Level2.'/">'.$cat->Name.'</a></li>';
                                                    }
                                                }
                                                
                                                // Thêm các danh mục gốc không có cha vào đây
                                                $allRootCategories = Category::getAllCategory('DisplayOrder', 'ASC');
                                                $existingMenus = array('gioi-thieu', 'hoi-dong-su-pham', 'tin-tuc-truong', 'tin-giao-duc', 'hoat-dong-giao-duc', 'hoat-dong-khac', 'goc-giao-vien', 'goc-hoc-sinh', 'tai-lieu-van-ban');
                                                
                                                if($allRootCategories != null) {
                                                    foreach($allRootCategories as $rootCat) {
                                                        if($rootCat->Level1 != '' && $rootCat->Level2 == '' && !in_array($rootCat->Level1, $existingMenus)) {
                                                            echo '<li><a href="'.BASE_URL.$rootCat->Level1.'/">'.$rootCat->Name.'</a></li>';
                                                        }
                                                    }
                                                }
                                                ?>
                                            </ul>
                                        </li>
                                        <li class="nav-item ltt-nav-item">
                                            <a class="nav-link ltt-nav-link" aria-current="page" href="<?php echo BASE_URL; ?>hoi-dong-su-pham/">Hội đồng sư phạm</a>
                                            <ul class="dropdown-menu ltt-dropdown-style" id="dropdownMenuHoiDongSuPham" style="border-radius: 0px; padding: 0px;">
                                                <?php
                                                $hoiDongSuPhamCategories = Category::getChildCategory(array('hoi-dong-su-pham'));
                                                if($hoiDongSuPhamCategories != null) {
                                                    foreach($hoiDongSuPhamCategories as $cat) {
                                                        echo '<li><a href="'.BASE_URL.'hoi-dong-su-pham/'.$cat->Level2.'/">'.$cat->Name.'</a></li>';
                                                    }
                                                }
                                                ?>
                                            </ul>
                                        </li>
                                        <li class="nav-item ltt-nav-item">
                                            <a class="nav-link ltt-nav-link" href="<?php echo BASE_URL; ?>tin-tuc-truong/">Tin tức</a>
                                            <ul id="dropdownMenuTinTuc" class="dropdown-menu ltt-dropdown-style" style="border-radius: 0px; padding: 0px;">
                                                <?php
                                                $tinTucTruongCats = Category::getChildCategory(array('tin-tuc-truong'));
                                                if($tinTucTruongCats != null) {
                                                    foreach($tinTucTruongCats as $cat) {
                                                        echo '<li><a href="'.BASE_URL.'tin-tuc-truong/'.$cat->Level2.'/">'.$cat->Name.'</a></li>';
                                                    }
                                                }
                                                $tinGiaoDucCats = Category::getChildCategory(array('tin-giao-duc'));
                                                if($tinGiaoDucCats != null) {
                                                    foreach($tinGiaoDucCats as $cat) {
                                                        echo '<li><a href="'.BASE_URL.'tin-giao-duc/'.$cat->Level2.'/">'.$cat->Name.'</a></li>';
                                                    }
                                                }
                                                ?>
                                            </ul>
                                        </li>
                                        <li class="nav-item ltt-nav-item">
                                            <a class="nav-link ltt-nav-link" href="<?php echo BASE_URL; ?>hoat-dong-giao-duc/">Hoạt động giáo dục</a>
                                            <ul id="hoat-dong-giao-duc" class="dropdown-menu ltt-dropdown-style" style="border-radius: 0px; padding: 0px;">
                                                <?php
                                                $hoatDongGiaoDucCats = Category::getChildCategory(array('hoat-dong-giao-duc'));
                                                if($hoatDongGiaoDucCats != null) {
                                                    foreach($hoatDongGiaoDucCats as $cat) {
                                                        echo '<li><a href="'.BASE_URL.'hoat-dong-giao-duc/'.$cat->Level2.'/">'.$cat->Name.'</a></li>';
                                                    }
                                                }
                                                ?>
                                            </ul>
                                        </li>
                                        <li class="nav-item ltt-nav-item">
                                            <a class="nav-link ltt-nav-link" href="<?php echo BASE_URL; ?>hoat-dong-khac/">Hoạt động khác</a>
                                            <ul id="hoat-dong-khac" class="dropdown-menu ltt-dropdown-style" style="border-radius: 0px; padding: 0px;">
                                                <?php
                                                $hoatDongKhacCats = Category::getChildCategory(array('hoat-dong-khac'));
                                                if($hoatDongKhacCats != null) {
                                                    foreach($hoatDongKhacCats as $cat) {
                                                        echo '<li><a href="'.BASE_URL.'hoat-dong-khac/'.$cat->Level2.'/">'.$cat->Name.'</a></li>';
                                                    }
                                                }
                                                ?>
                                            </ul>
                                        </li>
                                        <li class="nav-item ltt-nav-item">
                                            <a class="nav-link ltt-nav-link"  href="<?php echo BASE_URL; ?>goc-giao-vien/">Góc giáo viên</a>
                                            <ul id="goc-giao-vien" class="dropdown-menu ltt-dropdown-style" style="border-radius: 0px; padding: 0px;">
                                                <?php
                                                $gocGiaoVienCats = Category::getChildCategory(array('goc-giao-vien'));
                                                if($gocGiaoVienCats != null) {
                                                    foreach($gocGiaoVienCats as $cat) {
                                                        echo '<li><a href="'.BASE_URL.'goc-giao-vien/'.$cat->Level2.'/">'.$cat->Name.'</a></li>';
                                                    }
                                                }
                                                ?>
                                                <li><a href="<?php echo BASE_URL; ?>giao-an-dien-tu/">Tài nguyên</a></li>
                                            </ul>
                                        </li>
                                        <li class="nav-item ltt-nav-item">
                                            <a  class="nav-link ltt-nav-link" href="<?php echo BASE_URL; ?>goc-hoc-sinh/">Góc học sinh</a>
                                            <ul id="goc-hoc-sinh" class="dropdown-menu ltt-dropdown-style" style="border-radius: 0px; padding: 0px;">
                                                <?php
                                                $gocHocSinhCats = Category::getChildCategory(array('goc-hoc-sinh'));
                                                if($gocHocSinhCats != null) {
                                                    foreach($gocHocSinhCats as $cat) {
                                                        echo '<li><a href="'.BASE_URL.'goc-hoc-sinh/'.$cat->Level2.'/">'.$cat->Name.'</a></li>';
                                                    }
                                                }
                                                ?>
                                            </ul>
                                        </li>
                                        <li class="nav-item ltt-nav-item">
                                            <a  class="nav-link ltt-nav-link" href="<?php echo BASE_URL; ?>tai-lieu-van-ban/">Tài liệu - Văn bản</a>
                                            <?php
                                            $taiLieuVanBanCats = Category::getChildCategory(array('tai-lieu-van-ban'));
                                            if($taiLieuVanBanCats != null):
                                            ?>
                                            <ul class="dropdown-menu ltt-dropdown-style" style="border-radius: 0px; padding: 0px;">
                                                <?php
                                                foreach($taiLieuVanBanCats as $cat) {
                                                    echo '<li><a href="'.BASE_URL.'tai-lieu-van-ban/'.$cat->Level2.'/">'.$cat->Name.'</a></li>';
                                                }
                                                ?>
                                            </ul>
                                            <?php endif; ?>
                                        </li>
                                    </ul>
                                    <form class="d-flex" role="search">
                                        <input class="form-control me-2 txt_search"
                                               style="background-color: #fff;border:1px solid #223053;color:#223053;"
                                               id="keywords" size="37" name="keywords"
                                               type="text"
                                               placeholder="Search"
                                               aria-label="Search"
                                               onblur="if ($.trim(this.value) == '') this.value = 'Tìm kiếm';">
                                        <button class="btn btn_search" type="button" name="submit">Tìm kiếm</button>
                                    </form>
                                </div>
                            </div>
                        </nav>
                        <?php $page->showModule('mobilemenu'); ?>

                        <script language="javascript">

                            function search() {
                                var keywords = $.trim($('.txt_search').val());


                                if (keywords == '' || keywords == 'Tìm kiếm') {
                                    jAlert('Bạn phải nhập từ khóa!', 'Thông báo');
                                    return;
                                }

                                if (keywords.length < 4) {
                                    jAlert('Từ khóa của bạn quá ngắn!', 'Thông báo');
                                    return;
                                }

                                location.href = BASE_URL + 'tim-kiem/' + encodeURIComponent(keywords) + '/';

                            }

                            $(document).ready(function () {
                                $('.btn_search').click(function () {
                                    search();
                                });

                                $('.txt_search').keypress(function (event) {
                                    if (event.which == 13 || event.keyCode == 13) {
                                        event.preventDefault();
                                        search();
                                        return false;
                                    }
                                });
                            });


                        </script>
                    </div>

                </div>


                <?php $page->showPageContent(); ?>

                <?php $page->showModule('right'); ?>


                <div class="footer" style="background: #000055;">
                    <div class="footer-menu">
                        <ul>
                            <li>
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-house-door footer-icon" viewBox="0 0 16 16">
                                    <path d="M8.354 1.146a.5.5 0 0 0-.708 0l-6 6A.5.5 0 0 0 1.5 7.5v7a.5.5 0 0 0 .5.5h4.5a.5.5 0 0 0 .5-.5v-4h2v4a.5.5 0 0 0 .5.5H14a.5.5 0 0 0 .5-.5v-7a.5.5 0 0 0-.146-.354L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293zM2.5 14V7.707l5.5-5.5 5.5 5.5V14H10v-4a.5.5 0 0 0-.5-.5h-3a.5.5 0 0 0-.5.5v4z"/>
                                </svg>
                                <a href="<?php echo BASE_URL; ?>">Trang chủ</a>
                            </li>
                            <li>
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-images footer-icon" viewBox="0 0 16 16">
                                    <path d="M4.502 9a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3"/>
                                    <path d="M14.002 13a2 2 0 0 1-2 2h-10a2 2 0 0 1-2-2V5A2 2 0 0 1 2 3a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v8a2 2 0 0 1-1.998 2M14 2H4a1 1 0 0 0-1 1h9.002a2 2 0 0 1 2 2v7A1 1 0 0 0 15 11V3a1 1 0 0 0-1-1M2.002 4a1 1 0 0 0-1 1v8l2.646-2.354a.5.5 0 0 1 .63-.062l2.66 1.773 3.71-3.71a.5.5 0 0 1 .577-.094l1.777 1.947V5a1 1 0 0 0-1-1z"/>
                                </svg>
                                <a href="<?php echo BASE_URL; ?>album/">Thư viện ảnh</a>
                            </li>
                            <li>
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-file-earmark-text-fill footer-icon" viewBox="0 0 16 16">
                                    <path d="M9.293 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V4.707A1 1 0 0 0 13.707 4L10 .293A1 1 0 0 0 9.293 0M9.5 3.5v-2l3 3h-2a1 1 0 0 1-1-1M4.5 9a.5.5 0 0 1 0-1h7a.5.5 0 0 1 0 1zM4 10.5a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7a.5.5 0 0 1-.5-.5m.5 2.5a.5.5 0 0 1 0-1h4a.5.5 0 0 1 0 1z"/>
                                </svg>
                                <a href="<?php echo BASE_URL; ?>giao-an-dien-tu/">Giáo án điện tử</a>
                            </li>
                            <li>
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person-rolodex footer-icon" viewBox="0 0 16 16">
                                    <path d="M8 9.05a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5"/>
                                    <path d="M1 1a1 1 0 0 0-1 1v11a1 1 0 0 0 1 1h.5a.5.5 0 0 0 .5-.5.5.5 0 0 1 1 0 .5.5 0 0 0 .5.5h9a.5.5 0 0 0 .5-.5.5.5 0 0 1 1 0 .5.5 0 0 0 .5.5h.5a1 1 0 0 0 1-1V3a1 1 0 0 0-1-1H6.707L6 1.293A1 1 0 0 0 5.293 1zm0 1h4.293L6 2.707A1 1 0 0 0 6.707 3H15v10h-.085a1.5 1.5 0 0 0-2.4-.63C11.885 11.223 10.554 10 8 10c-2.555 0-3.886 1.224-4.514 2.37a1.5 1.5 0 0 0-2.4.63H1z"/>
                                </svg>
                                <a href="<?php echo BASE_URL; ?>lien-he/">Liên hệ</a>
                            </li>
                        </ul>
                        <div class="clearfix"></div>
                    </div>

                    <div class="ltt-hr">
                        <hr>
                    </div>

                    <div class="ltt-footer-content" style="margin-top:20px;">
                        <div class="logo">
                            <img src="<?php echo DATA_URL; ?>images/logo.png" width="83" height="101"/>
                        </div>

                        <div class="left">
                            <div style="color: #fff;"><b>Bản quyền 2012-<?php echo date('Y');?> thuộc Trường THCS Lý Tự Trọng</b></div>


                            <div>Địa chỉ: <b>02 Nguyễn Phan Vinh, Quận Sơn Trà, TP Đà Nẵng</b></div>
                            <div>Mọi chi tiết xin liên hệ e-mail: <a href="mailto:lytutrongst@gmail.com">lytutrongst@gmail.com</a>
                            </div>
                            <div>Điện thoại: <a href="tel:(0236) 3.831.109">(0236) 3.831.109</a></div>
                            <div>Website: thcs-lytutrong-danang.edu.vn</div>
                        </div>


                    </div>
                </div>

            </div>

        </div>
    </div>


    <div style="">
        <!-- Messenger Plugin chat Code -->
        <div id="fb-root"></div>

        <!-- Your Plugin chat code -->
        <div id="fb-customer-chat" class="fb-customerchat">
        </div>

        <script>
            var chatbox = document.getElementById('fb-customer-chat');
            chatbox.setAttribute("page_id", "102696364655235");
            chatbox.setAttribute("attribution", "biz_inbox");
        </script>

        <!-- Your SDK code -->
        <script>
            window.fbAsyncInit = function() {
                FB.init({
                    xfbml            : true,
                    version          : 'v17.0'
                });
            };

            (function(d, s, id) {
                var js, fjs = d.getElementsByTagName(s)[0];
                if (d.getElementById(id)) return;
                js = d.createElement(s); js.id = id;
                js.src = 'https://connect.facebook.net/en_US/sdk/xfbml.customerchat.js';
                fjs.parentNode.insertBefore(js, fjs);
            }(document, 'script', 'facebook-jssdk'));
        </script>
        <!-- BEGIN: Powered by Supercounters.com -->
        <center><script type="text/javascript" src="http://widget.supercounters.com/tab.js"></script><script type="text/javascript">var sc_tab_var = sc_tab_var || [];sc_tab(1127748,"bottom","center")</script><br><noscript><a href="http://www.supercounters.com/">Tumblr Online Counter</a></noscript>
        </center>
        <!-- END: Powered by Supercounters.com -->
        <script id="_waubg0">var _wau = _wau || []; _wau.push(["classic", "uelfpl5vzm4q", "bg0"]);
            (function() {var s=document.createElement("script"); s.async=true;
                s.src="http://widgets.amung.us/classic.js";
                document.getElementsByTagName("head")[0].appendChild(s);
            })();</script>

        <style> #sctabimg {display:none !important}</style>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
</body>
</body>
</html>
