<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
        "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>

    <link rel="stylesheet" type="text/css" href="<?php echo ADMINCP_URL; ?>css/smothness/jquery_ui_datepicker.css"/>
    <link href="<?php echo ADMINCP_URL; ?>css/style.css" rel="stylesheet" type="text/css"/>
    <link href="<?php echo ADMINCP_URL; ?>css/tab.css" rel="stylesheet" type="text/css"/>
    <link href="<?php echo ADMINCP_URL; ?>css/highslide.css" rel="stylesheet" type="text/css"/>
    <script src="http://code.jquery.com/jquery-1.6.4.min.js" language="javascript" type="text/javascript"></script>
    <link rel="stylesheet" type="text/css" href="<?php echo BASE_URL; ?>css/jquery.alerts.css" media="screen"/>
    <script type="text/javascript" src="<?php echo BASE_URL; ?>js/jquery.alerts.js"></script>
    <script src="<?php echo ADMINCP_URL; ?>js/marketing-online.js" language="javascript"></script>
    <script src="<?php echo ADMINCP_URL; ?>js/highslide.js" type="text/javascript"></script>
    <script type="text/javascript" src="<?php echo ADMINCP_URL; ?>js/swfobject.js"></script>
    <script type="text/javascript" src="<?php echo ADMINCP_URL; ?>js/uploadify/jquery.uploadify.js"></script>
    <script src="<?php echo ADMINCP_URL; ?>js/jquery.ui.core.js"></script>
    <script src="<?php echo ADMINCP_URL; ?>js/apprise-1.5.min.js" type="text/javascript"></script>
    <link href="<?php echo ADMINCP_URL; ?>js/apprise.min.css" rel="stylesheet" type="text/css"/>
    <script src="<?php echo ADMINCP_URL; ?>js/jquery.ui.widget.js"></script>
    <script src="<?php echo ADMINCP_URL; ?>js/jquery.ui.mouse.js"></script>
    <script src="<?php echo ADMINCP_URL; ?>js/jquery.ui.draggable.js"></script>
    <script src="<?php echo ADMINCP_URL; ?>js/jquery.ui.droppable.js"></script>
    <script type="text/javascript">
        var BASE_URL = '<?php echo ADMINCP_URL;?>';
        hs.graphicsDir = '<?php echo ADMINCP_URL;?>js/highslide/graphics/';
        hs.outlineType = 'rounded-white';
        hs.showCredits = false;
        hs.wrapperClassName = 'draggable-header';
    </script>

</head>
<body>
<?php global $user;
$userData = $user->getUser(); ?>
<center>
    <div class="main_top">
    </div>
    <!-- MAIN MIDDLE -->
    <div class="main_middle">
        <div style="width: 956px;">
            <!-- MAIN-MIDDLE-TOP-->

            <div class="main_middle_top">
                <div style="float:left; background:url(<?php echo ADMINCP_URL; ?>images/logo.png) no-repeat; width:260px; height:105px; margin-left:30px;"></div>
            </div>

            <!-- MAIN-MIDDLE-HEAD -->
            <div class="headmenu">
                <div class="middle">
                    <ul id="menu">
                        <li>
                            <!--[if lte IE 6]></td></tr></table></a><![endif]-->
                        </li>

                        <?php if ($user->hasPermission('trang-tinh')): ?>
                            <li>
                                <span>Trang tĩnh</span>
                                <dl>
                                    <dt><a href="<?php echo ADMINCP_URL; ?>trang-tinh/">Trang tĩnh</a></dt>

                                    <!--
									<dd class="first">	
                                        <a href="">Giơi</a>
									</dd>
									
									<dd>	
                                        <a href="">Thêm</a>
									</dd>
									-->
                                </dl>
                                <!--[if lte IE 6]></td></tr></table></a><![endif]-->
                            </li>
                        <?php endif; ?>

                        <?php if ($user->hasPermission('danh-muc')): ?>
                            <li>
                                <span>Danh mục</span>
                                <dl>
                                    <dt><a href="<?php echo ADMINCP_URL; ?>danh-muc/">Danh mục</a></dt>


                                    <dd class="first">
                                        <a href="<?php echo ADMINCP_URL; ?>danh-muc/">Danh mục</a>
                                    </dd>

                                    <dd>
                                        <a href="<?php echo ADMINCP_URL; ?>danh-muc/pagecategorytask-add/">Thêm</a>
                                    </dd>

                                </dl>
                                <!--[if lte IE 6]></td></tr></table></a><![endif]-->
                            </li>
                        <?php endif; ?>


                        <?php if ($user->hasPermission('tin')): ?>
                            <li>
                                <span>Tin</span>
                                <dl>
                                    <dt><a href="<?php echo ADMINCP_URL; ?>tin/">Tin</a></dt>

                                    <dd class="first">
                                        <a href="<?php echo ADMINCP_URL; ?>tin/">Tin</a>
                                    </dd>

                                    <dd>
                                        <a href="<?php echo ADMINCP_URL; ?>tin/pagenewstask-add/">Thêm</a>
                                    </dd>

                                </dl>
                                <!--[if lte IE 6]></td></tr></table></a><![endif]-->
                            </li>
                        <?php endif; ?>

                        <?php if ($user->hasPermission('tai-lieu-van-ban')): ?>
                            <li>
                                <span>Tài liệu văn bản</span>
                                <dl>
                                    <dt><a href="<?php echo ADMINCP_URL; ?>tai-lieu-van-ban/">Tài liệu văn bản</a></dt>

                                    <dd class="first">
                                        <a href="<?php echo ADMINCP_URL; ?>tai-lieu-van-ban/">Danh sách</a>
                                    </dd>

                                    <dd>
                                        <a href="<?php echo ADMINCP_URL; ?>tai-lieu-van-ban/pagenewstask-add/">Thêm</a>
                                    </dd>

                                </dl>
                                <!--[if lte IE 6]></td></tr></table></a><![endif]-->
                            </li>
                        <?php endif; ?>

                        <?php if ($user->hasPermission('giao-an-dien-tu')): ?>
                            <li>
                                <span>Giáo án điện tử</span>
                                <dl>
                                    <dt><a href="<?php echo ADMINCP_URL; ?>giao-an-dien-tu/">Giáo án điện tử</a></dt>

                                    <dd class="first">
                                        <a href="<?php echo ADMINCP_URL; ?>giao-an-dien-tu/">Danh sách</a>
                                    </dd>

                                    <dd>
                                        <a href="<?php echo ADMINCP_URL; ?>giao-an-dien-tu/pagenewstask-add/">Thêm</a>
                                    </dd>

                                </dl>
                                <!--[if lte IE 6]></td></tr></table></a><![endif]-->
                            </li>
                        <?php endif; ?>

                        <?php if ($user->hasPermission('album')): ?>

                            <li>
                                <span>Album</span>
                                <dl>
                                    <dt><a href="<?php echo ADMINCP_URL; ?>album/">Album</a></dt>

                                    <dd class="first">
                                        <a href="<?php echo ADMINCP_URL; ?>album/">Danh sách album</a>
                                    </dd>

                                    <dd>
                                        <a href="<?php echo ADMINCP_URL; ?>photo/">Danh sách photo</a>
                                    </dd>

                                    <dd>
                                        <a href="<?php echo ADMINCP_URL; ?>album/pagealbumtask-add/">Thêm album</a>
                                    </dd>

                                    <dd>
                                        <a href="<?php echo ADMINCP_URL; ?>photo/pagephototask-add/">Thêm photo</a>
                                    </dd>
                                </dl>
                                <!--[if lte IE 6]></td></tr></table></a><![endif]-->
                            </li>
                        <?php endif; ?>
                        <?php if ($user->hasPermission('thiet-dat')): ?>
                            <li>
                                <span>Thiết đặt</span>
                                <dl>
                                    <dt><a href="<?php echo ADMINCP_URL; ?>thiet-dat/">Thiết đặt</a></dt>

                                    <dd class="first">
                                        <a href="<?php echo ADMINCP_URL; ?>thiet-dat/">Thiết đặt chung</a>
                                    </dd>

                                    <dd class="first">
                                        <a href="<?php echo ADMINCP_URL; ?>yahoo-support/">Yahoo support</a>
                                    </dd>

                                    <dd>
                                        <a href="<?php echo ADMINCP_URL; ?>thay-doi-mat-khau/">Thay đổi mật khẩu</a>
                                    </dd>

                                    <dd>
                                        <a href="/admincp/flash.php">Thay đổi Banner Flash</a>
                                    </dd>
                                </dl>
                                <!--[if lte IE 6]></td></tr></table></a><![endif]-->
                            </li>
                        <?php endif; ?>
                    </ul>
                    <?php global $user; ?>
                    <ul id="menu2">
                        <li>
                            <a href="<?php echo ADMINCP_URL; ?>login/pagelogintask-logout/">[<font
                                        style="color:red"><?php echo $user->getUser()->Username; ?></font>] Đăng
                                xuất</a></li>
                    </ul>
                </div>
            </div>
            <div class="highslide-maincontent">
            </div>
            <!-- MAIN-MIDDLE-SHADOW-->
            <div class="main_middle_shadow">
            </div>
            <!--MAIN-MIDDLE -->
            <div class="main_small clearfix">
                <!--MAIN-LEFT-->


                <!--MAIN-RIGHT-->
                <div class="main_full">

                    <?php echo $page->showModule('message'); ?>

                    <div class="main_content">
                        <div class="tab_menu clearfix">
                            <div class="select_tab">
                                <div class="select_txt"><?php echo $page->getParameter('pageName'); ?></div>
                            </div>

                        </div>
                        <div class="small_box_top"></div>
                        <div class="small_box_middle">

                            <?php echo $page->showPageContent(); ?>

                            <?php echo $page->showModule('paging'); ?>

                            <div class="small_box_bottom"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="main_bottom">
    </div>


    <div class="footer clearfix">


        <div class="left">
            Thời gian tải trang: 0.00295 giây. GZIP đang ở trạng thái Bật.
            <br/>
            Copyright © 2011 TheGioiTruyenThong.vn. All rights reserved.
        </div>
        <div class="right">
            <br/>
            Powered (+) Designed by TheGioiTruyenThong.vn
        </div>
    </div>
</center>
</body>
</html>
