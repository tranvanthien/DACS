<!-- NAVIGATION -->
<div class="menu">
<ul id="navi_menu" class="<?php echo $page->getLevel(1);?>">
<li><div><a href="<?php echo BASE_URL;?>">TRANG CHỦ</a></div></li>
<li><a href="<?php echo BASE_URL;?>gioi-thieu/">GIỚI THIỆU</a>
<ul>
<li><a href="<?php echo BASE_URL;?>gioi-thieu/">Giới thiệu về trường</a></li>
<li><a href="<?php echo BASE_URL;?>co-cau-to-chuc/">Cơ cấu tổ chức</a></li>
<li><a href="<?php echo BASE_URL;?>co-so-vat-chat/">Cơ sở vật chất</a></li>
</ul>
</li>

<li><a href="<?php echo BASE_URL;?>tin-tuc/">TIN TỨC</a>
<ul>
<li><a href="<?php echo BASE_URL;?>thong-tin/thong-tin-truong/">Thông tin trường</a></li>
<li><a href="<?php echo BASE_URL;?>tin-tuc/tin-giao-duc/">Tin giáo dục</a></li>
<li><a href="<?php echo BASE_URL;?>tin-tuc/lich-cong-tac/">Lịch công tác</a></li>
</ul>
</li>
<li><div><a href="<?php echo BASE_URL;?>album/">ALBUM ẢNH</a></div></li>
<li><a href="<?php echo BASE_URL;?>thu-vien-dien-tu/">THƯ VIỆN ĐIỆN TỬ</a>
<ul>
<li><a href="<?php echo BASE_URL;?>thu-vien-dien-tu/de-thi/">Đề thi</a></li>
<li><a href="<?php echo BASE_URL;?>thu-vien-dien-tu/giao-an-dien-tu/">Giáo án điện tử</a></li>
<li><a href="<?php echo BASE_URL;?>thu-vien-dien-tu/tu-lieu-truyen-thong/">Tư liệu truyền thông</a></li>
<li><a href="<?php echo BASE_URL;?>thu-vien-dien-tu/van-ban-nganh/">Văn bản ngành</a></li>
</ul>
</li>
<li><div><a href="<?php echo BASE_URL;?>lien-he/">LIÊN HỆ</a></div></li>

<div class="search clearfix">                
<form action="http://www.google.com/search" method="get" target="_blank" id="search" name="frmsearch">
<input class="txt_search" type="text" id="query" size="37" name="query" value="Từ khóa tìm kiếm" onclick="if (this.value == 'Từ khóa tìm kiếm') this.value = '';" />
<input type="hidden" name="sitesearch" value="<?php echo BASE_URL;?>" />
<input type="hidden" name="domains" value="<?php echo BASE_URL;?>" />
<input class="btn_search" type="submit" name="submit" value="Tìm kiếm" />
</form>
</div>
</ul>


</div>