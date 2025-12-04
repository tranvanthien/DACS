<?php global $boxs, $menu;?>

    <!-- FEATURED NEWS -->
		<div class="featured-news box">
            <?php
                $featuredNews = News::getFeaturedNews(4);
            ?>
            <?php if($featuredNews != null):?>
            <?php $news = $featuredNews[0];
            
            ?>
            <div class="featured-news-content" id="featured_<?php echo $i+1;?>"<?php if($i != 0):?>style="display:none;"<?php endif;?>>
			<div class="photo" style="float: left;">
				<a href="<?php echo $news->Url;?>"><img src="<?php echo $news->Image;?>" width="300" height="203" /></a>
			</div>
			
			<div class="excerpt" style="float: left;width:176px;margin-left:10px;height:203px;overflow: hidden;">
            <div class="title">
				<a href="<?php echo $news->Url;?>"><?php echo $news->Name;?></a>				
			</div>
			<?php 
            $news->ShortContent = htmlspecialchars_decode($news->ShortContent);
            $short = substring(trim(kses($news->ShortContent)), 33).'...'; echo $short == '' ? substringWithKses(str_replace('  ', '', $news->FullContent) , 33)."..." : $short;?>
			</div>
			</div>
            <?php foreach($featuredNews as $i=> $news):if($i == 0)continue;?>
            <div style="float: left;<?php if($i != 3):?>margin-right:4px;<?php endif;?>margin-top:10px;width:160px;height:160px;overflow: hidden;">
            <div class="photo" style="float: left;">
				<a href="<?php echo $news->Url;?>"><img src="<?php echo BASE_URL;?>images/images.php?src=<?php echo $news->ImagePath;?>&w=160&q=90" width="160" height="90" /></a>
			</div>
            <div class="title"style="font-size:12px;">
				<a href="<?php echo $news->Url;?>"><?php echo $news->Name;?></a>				
			</div>
            </div>
            <?php endforeach;?>
            <?php endif;?>
          
		</div>
		
		<!-- LATEST NEWS -->
		<?php
        
        $latestNews = News::getLatestNews('', 16);
       // var_dump($latestNews);
        ?>
		<div class="latest-news box">
			<div class="header-bar">
				
				<div class="title">
					TIN MỚI
				</div>
			</div>
			
			<div class="content">
            <?php if($latestNews != null):?>
            <div class="scrollable">
				<ul class="items">
                <?php foreach($latestNews as $news):
                //var_dump($news);
                ?>
				<li class="item"><a href="<?php echo $news->Url;?>"><?php echo $news->Name;?></a></li>
                <?php endforeach;?>
             
				</ul>
            </div>
            <?php else:?>
            <div class="no-result">Chưa có tin</div>
            <?php endif;?>
            
			</div>
		</div>
		
		<!-- RIGHT BANNER -->
		
		<div class="right-banner"style="float: left;">
            <div class="header-bar">
				
				<div class="title">
					ẢNH NGẪU NHIÊN
				</div>
			</div>
            
			<div style="margin-top: 7px; text-align: center;padding-left:4px;"class="box">
					<div class="slideshow">
                    <?php
                    if(!class_exists('Photo'))
                        importModel('Pages.Album', 'Photo');
                    $photos = Photo::getLatestPhoto(7);
                    ?>
                    <?php
                    if($photos != null):?>
                    
                    
                    <div class="picture_home scrollable">
							<div class="items">
											
								<?php foreach($photos as $photo):?>
																				<div class="item"style="margin-bottom:10px;">
												<div class="img_thumb_picture">
													
														<a href="<?php echo $photo->Image;?>" title="" class="highslide" onclick="return hs.expand(this)">
                                                            <div class="shadow">
															<img width="200" height="140" src="<?php echo BASE_URL;?>images/images.php?src=<?php echo $photo->ImagePath;?>&w=214&h=150&q=100&a=c" title="<?php echo $photo->Name;?>" />
                                                            </div>
														</a>
														
														<div class="highslide-caption">
															<?php echo $photo->Name;?>
														</div>
												</div>
													
												<div class="clearfix"></div>
											</div>
                                            
                                            <?php endforeach;?>
                                            </div>
                    </div>                                        					
                    
                    
                   
                    
                    

                    <?php else:?>
                    <?php endif;?>
                                        </div>
			</div>
			
		</div>
		
		<div class="clearfix"></div>
		
		<!-- MID BANNER -->
		
		<div class="mid-banner">
			<div>
				<object classid="clsid:D27CDB6E-AE6D-11cf-96B8-444553540000" codebase="http://download.macromedia.com/pub/shockwave/cabs/flash/swflash.cab#version=7,0,19,0" width="489" height="100">

					  <param name="movie" value="http://pgdsontra.edu.vn/uploads/banner/logo-26-3.swf" />			

					  <param name="quality" value="high" />			

					  <param name="wmode" value="transparent" />			

					  <param name="menu" value="false" />			

					  <embed src="http://pgdsontra.edu.vn/uploads/banner/logo-26-3.swf" quality="high" wmode="transparent" menu="false" pluginspage="http://www.macromedia.com/go/getflashplayer" type="application/x-shockwave-flash" width="489" height="100"></embed>

					</object>
			</div>
			
			<div style="float:right;">
            
        
            
					<object classid="clsid:D27CDB6E-AE6D-11cf-96B8-444553540000" codebase="http://download.macromedia.com/pub/shockwave/cabs/flash/swflash.cab#version=7,0,19,0" width="489" height="100">

					  <param name="movie" value="http://pgdsontra.edu.vn/uploads/banner/logo-thegioitruyenthong.swf" />			

					  <param name="quality" value="high" />			

					  <param name="wmode" value="transparent" />			

					  <param name="menu" value="false" />			

					  <embed src="http://pgdsontra.edu.vn/uploads/banner/logo-thegioitruyenthong.swf" quality="high" wmode="transparent" menu="false" pluginspage="http://www.macromedia.com/go/getflashplayer" type="application/x-shockwave-flash" width="489" height="100"></embed>

					</object>
             
			</div>
			<div class="clearfix"></div>
		</div>
		
		<!-- MAIN CONTENT -->
		
		<div class="col1">
			<!-- LICH CONG TAC -->
            
            
            <?php
     
            foreach($boxs as $i => $box):
    
            ?>
			<div class="box-tab box"<?php if($i==0):?>style="height:221px;overflow: hidden;"<?php endif;?><?php if($i > 0):?>style="height:242px;overflow: hidden;"<?php endif;?>>
				<div class="header-bar">
					<div class="tabs">
                        <?php
                        $first = false; 
                        foreach($box as $slug => $name):
                        
                        $id = str_replace('/', '', $slug);
                        ?>
						<div class="<?php if(!$first):?>select-tab<?php $first = true;else:?>tab<?php endif;?>">
							<div class="left"></div>
							<div class="title" rel="<?php echo $id;?>"><a href="<?php echo BASE_URL;?><?php echo $slug;?>/"><?php echo $name;?></a></div>
							<div class="right"></div>
							<div class="clearfix"></div>
						</div>
						<?php endforeach;?>
						
						<div class="clearfix"></div>
					</div>
				</div>
				<div class="clearfix"></div>
                <?php
                $i = 0;
                foreach($box as $slug => $name):
                
                $id = str_replace('/', '', $slug);
                ?>
				<div class="content" id="<?php echo $id;?>" <?php if($i!=0){?>style="display:none;"<?php } $i++; ?>>
                <?php
                $latestNews = News::getLatestNews(strpos($slug, '/') > 0 ? explode('/', $slug) : $slug, 4);
                
                if($latestNews != null):
                $first = $latestNews[0];
                unset($latestNews[0]);
                ?>
					<div class="title">
						<a href="<?php echo $first->Url;?>"><?php echo $first->Name;?></a>
					</div>
					<div style="margin-top:4px;">
						<div class="photo">
							<a href="<?php echo $first->Url;?>"><img src="<?php if($first->Image == 'http://pgdsontra.edu.vn/'):?><?php echo BASE_URL;?>images/photo1.png<?php else: echo $first->Image; ?><?php endif;?>" width="133" height="89" /></a>
						</div>
						<div class="text">
						<?php $short = substringWithKses($first->ShortContent, 33).'...'; echo $short == '' ? substringWithKses(str_replace('  ', '', $first->FullContent) , 25)."..." : $short;?>
						</div>
						<div class="clearfix"></div>
					</div>
					<ul class="news-list">
                        <?php foreach($latestNews as $news):
                        
                        ?>
						<li><a href="<?php echo $news->Url;?>"><?php echo $news->Name;?></a></li>						
                        
                        <?php endforeach;?>
					</ul>
                <?php else:?>
                <div class="no-result">Chưa có tin</div>
                <?php endif;?>
				</div>
                <?php endforeach;?>

			</div>
			<?php endforeach;?>
		
		</div>
		
		<div class="col2">
            <div class="box style-box"style="height:221px;overflow: hidden;">
				<div class="header-bar orange-medium">
					<a href="<?php echo BASE_URL;?>hoat-dong-giao-duc/thong-diep/">THÔNG ĐIỆP</a>
				</div>
			
				<div class="content">
                <?php
                $latestNews = News::getLatestNews(array('hoat-dong-giao-duc', 'thong-diep'), 9);
                if($latestNews != null):?>
                
					<ul class="news-list">
                    <?php foreach($latestNews as $news):?>
						<li><a href="<?php echo $news->Url;?>"><?php echo $news->Name;?></a></li>
                    <?php endforeach;?>
					</ul>
                <?php else:?>
                <div class="no-result">Chưa có tin</div>
                <?php endif;?>
				</div>
			
			</div>
			<div class="box style-box"style="height:242px;overflow: hidden;">
				<div class="header-bar orange-medium">
					<a href="<?php echo BASE_URL;?>giao-an-dien-tu/">Giáo án điện tử</a>
				</div>
			
				<div class="content"style="padding-top:0px;">
                <?php
                $latestNews = News::getLatestNews('giao-an-dien-tu', 9);
                if($latestNews != null):?>
                
					<ul class="document-list">
                    <?php foreach($latestNews as $news):
                    $ex = explode('|', kses($news->ShortContent));
                    ?>
						<li class="<?php echo $ex[1];?>"><a href="<?php echo $ex[0];?>" target="_blank"><?php echo $news->Name;?></a></li>
                    <?php endforeach;?>
					</ul>
                <?php else:?>
                <div class="no-result">Chưa có tin</div>
                <?php endif;?>
				</div>
			</div>
			
			<div class="box style-box"style="height:242px;overflow: hidden;">
				<div class="header-bar blue-medium">
					<a href="<?php echo BASE_URL;?>tai-lieu-van-ban/tai-lieu-truong/">Tài liệu trường</a>
				</div>
			
				<div class="content">
				 <?php
                $latestNews = News::getLatestNews(array('tai-lieu-van-ban', 'tai-lieu-truong'), 9);
                if($latestNews != null):?>
                
					<ul class="document-list">
                    <?php foreach($latestNews as $news):?>
						<li><a href="<?php echo $news->Url;?>"><?php echo $news->Name;?></a></li>
                    <?php endforeach;?>
					</ul>
                <?php else:?>
                <div class="no-result">Chưa có tin</div>
                <?php endif;?>
				</div>
			
			</div>
		
			
				<div class="box style-box"style="height:242px;overflow: hidden;">
				<div class="header-bar blue-medium">
					<a href="<?php echo BASE_URL;?>tai-lieu-van-ban/mau-van-ban-giay-to/">Mẫu văn bản - Giấy tờ</a>
				</div>
			
				<div class="content">
				 <?php
                $latestNews = News::getLatestNews(array('tai-lieu-van-ban', 'mau-van-ban-giay-to'), 9);
                if($latestNews != null):?>
                
					<ul class="document-list">
                    <?php foreach($latestNews as $news):?>
						<li><a href="<?php echo $news->Url;?>"><?php echo $news->Name;?></a></li>
                    <?php endforeach;?>
					</ul>
                <?php else:?>
                <div class="no-result">Chưa có tin</div>
                <?php endif;?>
				</div>
			
			</div>
		

			
		</div>

		