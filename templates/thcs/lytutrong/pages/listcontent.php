<div class="floatl" style="width:560px;">
    <!-- BAN TIN NHA TRUONG -->
    <div class="right-top3">
        <div style="padding-top:19px; padding-left:60px;text-align:left; color: #FFF;font-size:14px;font-weight:bold;"><?php echo $categoryName; ?></div>
        <img style="margin-top:-30px; float:right; margin-right:5px;"
             src="<?php echo BASE_URL; ?>images/icon-right-thongbao.png"/>
    </div>
    <div class="right-middle3">
        <div class="right-tran-thongbao">
            <?php if ($listnews != null): ?>
                <?php $total = sizeof($listnews); ?>
                <?php foreach ($listnews as $i => $item): ?>
                    <div class="news_home" style="height:auto;">
                        <div class="news_home_title"><a href="<?php echo $item->Url; ?>"><img
                                        style="margin-right:4px; margin-top:-2px;"
                                        src="<?php echo BASE_URL; ?>images/arrow.png"
                                        border="0"/><?php echo $item->Name; ?></a></div>
                        <div class="clearfix">
                            <div class="news_home_width" style="height:auto;">
                                <div class="news_home_height" style="height:auto;">
                                    <?php echo $item->ShortContent; ?>
                                </div>

                            </div>

                        </div>
                    </div>
                    <?php if ($total != $i + 1): ?>
                        <div class="line"></div>
                    <?php endif; ?>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="no-result">Chưa có tin</div>
            <?php endif; ?>
        </div>
    </div>
    <div class="right-bottom3"></div>

</div>
                            
