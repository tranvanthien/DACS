<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>THCS LÝ TỰ TRỌNG</title>

    <!-- Custom fonts for this template-->
    <link href="<?php echo ADMINCP_URL; ?>vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="<?php echo ADMINCP_URL; ?>css/sb-admin-2.min.css" rel="stylesheet">


    <link rel="stylesheet" type="text/css" href="<?php echo ADMINCP_URL; ?>css/smothness/jquery_ui_datepicker.css" />
    <link href="<?php echo ADMINCP_URL; ?>css/style.css" rel="stylesheet" type="text/css" />
    <link href="<?php echo ADMINCP_URL; ?>css/tab.css" rel="stylesheet" type="text/css" />
    <link href="<?php echo ADMINCP_URL; ?>css/highslide.css" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" type="text/css" href="<?php echo BASE_URL; ?>css/jquery.alerts.css" media="screen" />
    <link href="<?php echo ADMINCP_URL; ?>js/apprise.min.css" rel="stylesheet" type="text/css" />
    
    <!-- Modern Admin CSS -->
    <link href="<?php echo ADMINCP_URL; ?>css/modern-admin.css" rel="stylesheet" type="text/css" />
    
    <!-- SweetAlert2 for beautiful alerts -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    
    <!-- Print Stylesheet -->
    <link href="<?php echo ADMINCP_URL; ?>css/print.css" rel="stylesheet" type="text/css" media="print" />

</head>

<body id="page-top">
    <?php global $user;
    $userData = $user->getUser(); ?>
    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.html">
                <div class="sidebar-brand-icon rotate-n-15">
                    <!--                <i class="fas fa-laugh-wink"></i>-->
                    <div style="width:32px; height:32px;">
                        <img src="<?php echo ADMINCP_URL; ?>images/logo-new.png"
                            style="object-fit: cover; width: 100%; height: 100%;">
                    </div>
                </div>
                <div class="sidebar-brand-text mx-3">THCS Lý Tự Trọng</div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item active">
                <a class="nav-link" href="<?php echo ADMINCP_URL; ?>trang-tinh/">
                    <i class="fas fa-fw fa-home"></i>
                    <span>Trang Tĩnh</span></a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Heading -->
            <div class="sidebar-heading">
                Mục
            </div>

            <!-- Nav Item - Pages Collapse Menu -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTwo"
                    aria-expanded="true" aria-controls="collapseTwo">
                    <i class="fas fa-fw fa-book"></i>
                    <span>Danh mục</span>
                </a>
                <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Chọn Danh Mục:</h6>
                        <a class="collapse-item" href="<?php echo ADMINCP_URL; ?>danh-muc/">Danh sách Danh mục</a>
                        <a class="collapse-item"
                            href="<?php echo ADMINCP_URL; ?>danh-muc/pagecategorytask-add/">Thêm</a>
                    </div>
                </div>
            </li>
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseThree"
                    aria-expanded="true" aria-controls="collapseThree">
                    <i class="fas fa-fw fa-newspaper"></i>
                    <span>Tin</span>
                </a>
                <div id="collapseThree" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Chọn Tin:</h6>
                        <a class="collapse-item" href="<?php echo ADMINCP_URL; ?>tin/">Danh sách Tin</a>
                        <a class="collapse-item" href="<?php echo ADMINCP_URL; ?>tin/pagenewstask-add/">Thêm</a>
                    </div>
                </div>
            </li>
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseFour"
                    aria-expanded="true" aria-controls="collapseFour">
                    <i class="fas fa-fw fa-file-alt"></i>
                    <span>Tài liệu văn bản</span>
                </a>
                <div id="collapseFour" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Chọn Tài liệu văn bản:</h6>
                        <a class="collapse-item" href="<?php echo ADMINCP_URL; ?>tai-lieu-van-ban/">Danh sách</a>
                        <a class="collapse-item"
                            href="<?php echo ADMINCP_URL; ?>tai-lieu-van-ban/pagenewstask-add/">Thêm</a>
                    </div>
                </div>
            </li>
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseFive"
                    aria-expanded="true" aria-controls="collapseFive">
                    <i class="fas fa-fw fa-chalkboard"></i>
                    <span>Giáo án điện tử</span>
                </a>
                <div id="collapseFive" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Chọn Giáo án điện tử:</h6>
                        <a class="collapse-item" href="<?php echo ADMINCP_URL; ?>giao-an-dien-tu/">Danh sách</a>
                        <a class="collapse-item"
                            href="<?php echo ADMINCP_URL; ?>giao-an-dien-tu/pagenewstask-add/">Thêm</a>
                    </div>
                </div>
            </li>
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseSix"
                    aria-expanded="true" aria-controls="collapseSix">
                    <i class="fas fa-fw fa-images"></i>
                    <span>Album</span>
                </a>
                <div id="collapseSix" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Chọn:</h6>
                        <a class="collapse-item" href="<?php echo ADMINCP_URL; ?>album/">Danh sách album</a>
                        <a class="collapse-item" href="<?php echo ADMINCP_URL; ?>photo/">Danh sách photo</a>
                        <a class="collapse-item" href="<?php echo ADMINCP_URL; ?>album/pagealbumtask-add/">Thêm
                            album</a>
                        <a class="collapse-item" href="<?php echo ADMINCP_URL; ?>photo/pagephototask-add/">Thêm
                            photo</a>
                    </div>
                </div>
            </li>
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseSeven"
                    aria-expanded="true" aria-controls="collapseSeven">
                    <i class="fas fa-fw fa-cogs"></i>
                    <span>Thiết đặt</span>
                </a>
                <div id="collapseSeven" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Chọn:</h6>
                        <a class="collapse-item" href="<?php echo ADMINCP_URL; ?>thiet-dat/">Thiết đặt chung</a>
                        <a class="collapse-item" href="<?php echo ADMINCP_URL; ?>yahoo-support/">Yahoo support</a>
                        <a class="collapse-item" href="<?php echo ADMINCP_URL; ?>thay-doi-mat-khau/">Thay đổi mật
                            khẩu</a>
                        <a class="collapse-item" href="<?php echo ADMINCP_URL; ?>banner/">Thay đổi Banner Flash</a>
                        <a class="collapse-item" href="<?php echo ADMINCP_URL; ?>animation/">Tạo quảng cáo</a>
                    </div>
                </div>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">

            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>

        </ul>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <!-- Topbar Search -->
                    <div class="d-none d-sm-inline-block mr-auto ml-md-3 my-2 my-md-0" style="width: 400px;">
                        <div class="input-group input-group-sm">
                            <input type="text" id="topbarSearchInput" class="form-control form-control-sm bg-light border-0 small" 
                                placeholder="Tìm kiếm toàn bộ..." aria-label="Search" autocomplete="off" style="height: 32px;">
                            <div class="input-group-append">
                                <button class="btn btn-primary btn-sm" type="button" id="topbarSearchBtn" style="height: 32px;">
                                    <i class="fas fa-search fa-sm"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">

                        <!-- Nav Item - Search Dropdown (Visible Only XS) -->
                        <li class="nav-item dropdown no-arrow d-sm-none">
                            <a class="nav-link dropdown-toggle" href="#" id="searchDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-search fa-fw"></i>
                            </a>
                            <!-- Dropdown - Search Mobile -->
                            <div class="dropdown-menu dropdown-menu-right p-3 shadow animated--grow-in"
                                aria-labelledby="searchDropdown">
                                <div class="input-group">
                                    <input type="text" id="topbarSearchInputMobile" class="form-control bg-light border-0 small"
                                        placeholder="Tìm kiếm..." aria-label="Search" autocomplete="off">
                                    <div class="input-group-append">
                                        <button class="btn btn-primary" type="button" id="topbarSearchBtnMobile">
                                            <i class="fas fa-search fa-sm"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </li>

                        <div class="topbar-divider d-none d-sm-block"></div>

                        <!-- Nav Item - User Information -->
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span
                                    class="mr-2 d-none d-lg-inline text-gray-600 small"><?php echo $user->getUser()->Username; ?></span>
                                <img class="img-profile rounded-circle"
                                    src="<?php echo ADMINCP_URL; ?>img/undraw_profile.svg">
                            </a>
                            <!-- Dropdown - User Information -->
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="userDropdown">
                                <a class="dropdown-item" href="#">
                                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Trang cá nhân
                                </a>
                                <a class="dropdown-item" href="#">
                                    <i class="fas fa-cogs fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Cài đặt
                                </a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="<?php echo ADMINCP_URL; ?>login/pagelogintask-logout/"
                                    data-toggle="modal" data-target="#logoutModal">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Đăng xuất
                                </a>
                            </div>
                        </li>

                    </ul>

                </nav>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">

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
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright © 2011 TheGioiTruyenThong.vn. All rights</span>
                    </div>
                </div>
            </footer>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Logout Modal-->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <a class="btn btn-primary"
                        href="http://localhost/thcslytutrong/admincp/login/pagelogintask-logout/">Logout</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="<?php echo ADMINCP_URL; ?>vendor/jquery/jquery.min.js"></script>
    <script src="<?php echo ADMINCP_URL; ?>vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="<?php echo ADMINCP_URL; ?>vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="<?php echo ADMINCP_URL; ?>js/sb-admin-2.min.js"></script>

    <!-- Page level plugins -->
    <script src="<?php echo ADMINCP_URL; ?>vendor/chart.js/Chart.min.js"></script>

    <!-- Page level custom scripts -->
    <script src="<?php echo ADMINCP_URL; ?>js/demo/chart-area-demo.js"></script>
    <script src="<?php echo ADMINCP_URL; ?>js/demo/chart-pie-demo.js"></script>

    <!-- jQuery plugins -->
    <script type="text/javascript" src="<?php echo BASE_URL; ?>js/jquery.alerts.js"></script>
    <script src="<?php echo ADMINCP_URL; ?>js/marketing-online.js" language="javascript"></script>
    <script src="<?php echo ADMINCP_URL; ?>js/highslide.js" type="text/javascript"></script>
    <script type="text/javascript" src="<?php echo ADMINCP_URL; ?>js/swfobject.js"></script>
    <script type="text/javascript" src="<?php echo ADMINCP_URL; ?>js/uploadify/jquery.uploadify.js"></script>
    <script src="<?php echo ADMINCP_URL; ?>js/jquery.ui.core.js"></script>
    <script src="<?php echo ADMINCP_URL; ?>js/apprise-1.5.min.js" type="text/javascript"></script>
    <script src="<?php echo ADMINCP_URL; ?>js/jquery.ui.widget.js"></script>
    <script src="<?php echo ADMINCP_URL; ?>js/jquery.ui.mouse.js"></script>
    <script src="<?php echo ADMINCP_URL; ?>js/jquery.ui.draggable.js"></script>
    <script src="<?php echo ADMINCP_URL; ?>js/jquery.ui.droppable.js"></script>
    <script type="text/javascript">
        var BASE_URL = '<?php echo ADMINCP_URL; ?>';
        hs.graphicsDir = '<?php echo ADMINCP_URL; ?>js/highslide/graphics/';
        hs.outlineType = 'rounded-white';
        hs.showCredits = false;
        hs.wrapperClassName = 'draggable-header';
    </script>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- Modern Admin JS -->
    <script src="<?php echo ADMINCP_URL; ?>js/modern-admin.js"></script>

    <!-- Topbar Search Script -->
    <script type="text/javascript">
    (function() {
        // Hàm tìm kiếm với validation đẹp
        function search() {
            console.log('Search function called');
            var inputDesktop = document.getElementById('topbarSearchInput');
            var inputMobile = document.getElementById('topbarSearchInputMobile');
            var keywords = '';
            var activeInput = null;
            
            if (inputDesktop && inputDesktop.value) {
                keywords = inputDesktop.value.trim();
                activeInput = inputDesktop;
            }
            if (!keywords && inputMobile && inputMobile.value) {
                keywords = inputMobile.value.trim();
                activeInput = inputMobile;
            }
            
            console.log('Keywords:', keywords);
            
            // Validation với SweetAlert2
            if (!keywords) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Vui lòng nhập từ khóa',
                        text: 'Bạn cần nhập từ khóa để tìm kiếm!',
                        confirmButtonText: 'Đồng ý',
                        confirmButtonColor: '#667eea',
                        showClass: {
                            popup: 'animate__animated animate__fadeInDown animate__faster'
                        },
                        hideClass: {
                            popup: 'animate__animated animate__fadeOutUp animate__faster'
                        }
                    }).then(() => {
                        // Focus vào input sau khi đóng alert
                        if (activeInput || inputDesktop) {
                            (activeInput || inputDesktop).focus();
                        }
                    });
                } else {
                    alert("Bạn cần nhập từ khóa để tìm!");
                }
                
                // Thêm hiệu ứng shake cho input
                var inputGroup = (activeInput || inputDesktop).closest('.input-group');
                if (inputGroup) {
                    inputGroup.style.animation = 'shake 0.5s';
                    setTimeout(() => {
                        inputGroup.style.animation = '';
                    }, 500);
                }
                return;
            }
            
            if (keywords.length < 3) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'info',
                        title: 'Từ khóa quá ngắn',
                        text: 'Vui lòng nhập ít nhất 3 ký tự để tìm kiếm!',
                        confirmButtonText: 'Đồng ý',
                        confirmButtonColor: '#667eea',
                        showClass: {
                            popup: 'animate__animated animate__fadeInDown animate__faster'
                        },
                        hideClass: {
                            popup: 'animate__animated animate__fadeOutUp animate__faster'
                        }
                    }).then(() => {
                        if (activeInput || inputDesktop) {
                            (activeInput || inputDesktop).focus();
                        }
                    });
                } else {
                    alert("Từ khóa của bạn quá ngắn!");
                }
                
                // Thêm hiệu ứng shake cho input
                var inputGroup = (activeInput || inputDesktop).closest('.input-group');
                if (inputGroup) {
                    inputGroup.style.animation = 'shake 0.5s';
                    setTimeout(() => {
                        inputGroup.style.animation = '';
                    }, 500);
                }
                return;
            }
            
            var searchUrl = BASE_URL + 'tin/tim-kiem/' + encodeURIComponent(keywords) + '/';
            console.log('Redirecting to:', searchUrl);
            window.location.href = searchUrl;
        }
        
        // Chờ DOM load xong
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', init);
        } else {
            init();
        }
        
        function init() {
            // Lấy từ khóa từ URL nếu có
            var currentUrl = window.location.href;
            var keywordsMatch = currentUrl.match(/tim-kiem\/([^\/]+)/);
            if (keywordsMatch) {
                var keywords = decodeURIComponent(keywordsMatch[1]);
                var inputDesktop = document.getElementById('topbarSearchInput');
                var inputMobile = document.getElementById('topbarSearchInputMobile');
                if (inputDesktop) inputDesktop.value = keywords;
                if (inputMobile) inputMobile.value = keywords;
            }
            
            // Click button
            var btnDesktop = document.getElementById('topbarSearchBtn');
            var btnMobile = document.getElementById('topbarSearchBtnMobile');
            if (btnDesktop) {
                btnDesktop.addEventListener('click', search);
            }
            if (btnMobile) {
                btnMobile.addEventListener('click', search);
            }
            
            // Enter key
            var inputDesktop = document.getElementById('topbarSearchInput');
            var inputMobile = document.getElementById('topbarSearchInputMobile');
            if (inputDesktop) {
                inputDesktop.addEventListener('keypress', function(e) {
                    if (e.key === 'Enter' || e.keyCode === 13) {
                        e.preventDefault();
                        search();
                    }
                });
            }
            if (inputMobile) {
                inputMobile.addEventListener('keypress', function(e) {
                    if (e.key === 'Enter' || e.keyCode === 13) {
                        e.preventDefault();
                        search();
                    }
                });
            }
        }
    })();
    </script>

</body>

</html>