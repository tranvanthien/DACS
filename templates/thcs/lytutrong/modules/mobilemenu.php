<nav class="menu mobile-menu tabar-res navbar navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid" style="background: white;">
        <a class="navbar-brand" href="<?php echo BASE_URL; ?>" style="background:url(<?php echo BASE_URL; ?>images/icon-home.png) no-repeat;display:block;width:19px;height:18px;margin-top:6px;"></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul id="" class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item ltt-nav-item">
                    <a class="nav-link ltt-nav-link" aria-current="page" href="<?php echo BASE_URL; ?>gioi-thieu/">Giới thiệu</a>
                    <button class=" ltt-mobile-dropdown" type="button"  data-bs-toggle="collapse" data-bs-target="#dropdownMenuGioiThieu" aria-expanded="false" aria-controls="dropdownMenuGioiThieu">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-plus-lg" viewBox="0 0 16 16">
                            <path fill-rule="evenodd" d="M8 2a.5.5 0 0 1 .5.5v5h5a.5.5 0 0 1 0 1h-5v5a.5.5 0 0 1-1 0v-5h-5a.5.5 0 0 1 0-1h5v-5A.5.5 0 0 1 8 2"/>
                        </svg>
                    </button>
                    <ul class="collapse dropdown-menu ltt-dropdown-style" id="dropdownMenuGioiThieu" style="border-radius: 0px; padding: 0px;">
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
                    <button class=" ltt-mobile-dropdown" type="button"  data-bs-toggle="collapse" data-bs-target="#dropdownMenuHoiDongSuPham" aria-expanded="false" aria-controls="dropdownMenuGioiThieu">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-plus-lg" viewBox="0 0 16 16">
                            <path fill-rule="evenodd" d="M8 2a.5.5 0 0 1 .5.5v5h5a.5.5 0 0 1 0 1h-5v5a.5.5 0 0 1-1 0v-5h-5a.5.5 0 0 1 0-1h5v-5A.5.5 0 0 1 8 2"/>
                        </svg>
                    </button>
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
                    <button class=" ltt-mobile-dropdown" type="button"  data-bs-toggle="collapse" data-bs-target="#dropdownMenuTinTuc" aria-expanded="false" aria-controls="dropdownMenuGioiThieu">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-plus-lg" viewBox="0 0 16 16">
                            <path fill-rule="evenodd" d="M8 2a.5.5 0 0 1 .5.5v5h5a.5.5 0 0 1 0 1h-5v5a.5.5 0 0 1-1 0v-5h-5a.5.5 0 0 1 0-1h5v-5A.5.5 0 0 1 8 2"/>
                        </svg>
                    </button>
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
                    <button class=" ltt-mobile-dropdown" type="button"  data-bs-toggle="collapse" data-bs-target="#dropdownMenuHoatDongGiaoDuc" aria-expanded="false" aria-controls="dropdownMenuHoatDongGiaoDuc">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-plus-lg" viewBox="0 0 16 16">
                            <path fill-rule="evenodd" d="M8 2a.5.5 0 0 1 .5.5v5h5a.5.5 0 0 1 0 1h-5v5a.5.5 0 0 1-1 0v-5h-5a.5.5 0 0 1 0-1h5v-5A.5.5 0 0 1 8 2"/>
                        </svg>
                    </button>
                    <ul id="dropdownMenuHoatDongGiaoDuc" class="collapse dropdown-menu ltt-dropdown-style" style="border-radius: 0px; padding: 0px;">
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
                    <button class=" ltt-mobile-dropdown" type="button"  data-bs-toggle="collapse" data-bs-target="#dropdownMenuHoatDongKhac" aria-expanded="false" aria-controls="dropdownMenuHoatDongKhac">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-plus-lg" viewBox="0 0 16 16">
                            <path fill-rule="evenodd" d="M8 2a.5.5 0 0 1 .5.5v5h5a.5.5 0 0 1 0 1h-5v5a.5.5 0 0 1-1 0v-5h-5a.5.5 0 0 1 0-1h5v-5A.5.5 0 0 1 8 2"/>
                        </svg>
                    </button>
                    <ul id="dropdownMenuHoatDongKhac" class="collapse dropdown-menu ltt-dropdown-style" style="border-radius: 0px; padding: 0px;">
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
                    <button class=" ltt-mobile-dropdown" type="button"  data-bs-toggle="collapse" data-bs-target="#dropdownMenuGocGiaoVien" aria-expanded="false" aria-controls="dropdownMenuGocGiaoVien">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-plus-lg" viewBox="0 0 16 16">
                            <path fill-rule="evenodd" d="M8 2a.5.5 0 0 1 .5.5v5h5a.5.5 0 0 1 0 1h-5v5a.5.5 0 0 1-1 0v-5h-5a.5.5 0 0 1 0-1h5v-5A.5.5 0 0 1 8 2"/>
                        </svg>
                    </button>
                    <ul id="dropdownMenuGocGiaoVien" class="collapse dropdown-menu ltt-dropdown-style" style="border-radius: 0px; padding: 0px;">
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
                    <button class=" ltt-mobile-dropdown" type="button"  data-bs-toggle="collapse" data-bs-target="#dropdownMenuGocHocSinh" aria-expanded="false" aria-controls="dropdownMenuGocHocSinh">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-plus-lg" viewBox="0 0 16 16">
                            <path fill-rule="evenodd" d="M8 2a.5.5 0 0 1 .5.5v5h5a.5.5 0 0 1 0 1h-5v5a.5.5 0 0 1-1 0v-5h-5a.5.5 0 0 1 0-1h5v-5A.5.5 0 0 1 8 2"/>
                        </svg>
                    </button>
                    <ul id="dropdownMenuGocHocSinh" class="collapse dropdown-menu ltt-dropdown-style" style="border-radius: 0px; padding: 0px;">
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
                    <a class="nav-link ltt-nav-link" href="<?php echo BASE_URL; ?>tai-lieu-van-ban/">Tài liệu - Văn bản</a>
                    <?php
                    $taiLieuVanBanCats = Category::getChildCategory(array('tai-lieu-van-ban'));
                    if($taiLieuVanBanCats != null):
                    ?>
                    <button class="ltt-mobile-dropdown" type="button" data-bs-toggle="collapse" data-bs-target="#dropdownMenuTaiLieuVanBan" aria-expanded="false">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-plus-lg" viewBox="0 0 16 16">
                            <path fill-rule="evenodd" d="M8 2a.5.5 0 0 1 .5.5v5h5a.5.5 0 0 1 0 1h-5v5a.5.5 0 0 1-1 0v-5h-5a.5.5 0 0 1 0-1h5v-5A.5.5 0 0 1 8 2"/>
                        </svg>
                    </button>
                    <ul id="dropdownMenuTaiLieuVanBan" class="collapse dropdown-menu ltt-dropdown-style" style="border-radius: 0px; padding: 0px;">
                        <?php
                        foreach($taiLieuVanBanCats as $cat) {
                            echo '<li><a href="'.BASE_URL.'tai-lieu-van-ban/'.$cat->Level2.'/">'.$cat->Name.'</a></li>';
                        }
                        ?>
                    </ul>
                    <?php endif; ?>
                </li>
            </ul>
            <form class="d-flex" role="search" style="display: none !important;">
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

<script>
$(document).ready(function () {
    $('.mobile-menu .txt_search').keypress(function (event) {
        if (event.which == 13 || event.keyCode == 13) {
            event.preventDefault();
            search();
            return false;
        }
    });
});
</script>