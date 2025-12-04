
<!-- PAGINATION -->
<?php if($visible):?>
<div class="d-flex justify-content-center align-items-center py-4">
    <nav aria-label="Page navigation">
        <ul class="pagination pagination-modern mb-0">
            
            <!-- First Page -->
            <?php if($firstButtonEnable):?>
            <li class="page-item">
                <a class="page-link" href="<?php echo $firstPage;?>" title="Trang đầu">
                    <i class="fas fa-angle-double-left"></i>
                </a>
            </li>
            <?php else:?>
            <li class="page-item disabled">
                <span class="page-link">
                    <i class="fas fa-angle-double-left"></i>
                </span>
            </li>
            <?php endif;?>
            
            <!-- Previous Page -->
            <?php if($prevButtonEnable):?>
            <li class="page-item">
                <a class="page-link" href="<?php echo $prevPage;?>" title="Trang trước">
                    <i class="fas fa-angle-left"></i>
                </a>
            </li>
            <?php else:?>
            <li class="page-item disabled">
                <span class="page-link">
                    <i class="fas fa-angle-left"></i>
                </span>
            </li>
            <?php endif;?>
            
            <!-- Previous Dots -->
            <?php if($prevDotButtonEnable):?>
            <li class="page-item disabled">
                <span class="page-link">...</span>
            </li>
            <?php endif;?>
            
            <!-- Page Numbers -->
            <?php for($i=$start;$i<=$end;$i++):?>
                <?php if($currentPage == $i):?>
                <li class="page-item active">
                    <span class="page-link"><?php echo $i;?></span>
                </li>
                <?php else:?>
                <li class="page-item">
                    <a class="page-link" href="<?php echo $pageUrl.'trang-'.$i;?>/"><?php echo $i;?></a>
                </li>
                <?php endif;?>
            <?php endfor;?>
            
            <!-- Next Dots -->
            <?php if($nextDotButtonEnable):?>
            <li class="page-item disabled">
                <span class="page-link">...</span>
            </li>
            <?php endif;?>
            
            <!-- Next Page -->
            <?php if($nextButtonEnable):?>
            <li class="page-item">
                <a class="page-link" href="<?php echo $nextPage;?>" title="Trang sau">
                    <i class="fas fa-angle-right"></i>
                </a>
            </li>
            <?php else:?>
            <li class="page-item disabled">
                <span class="page-link">
                    <i class="fas fa-angle-right"></i>
                </span>
            </li>
            <?php endif;?>
            
            <!-- Last Page -->
            <?php if($lastButtonEnable):?>
            <li class="page-item">
                <a class="page-link" href="<?php echo $lastPage;?>" title="Trang cuối">
                    <i class="fas fa-angle-double-right"></i>
                </a>
            </li>
            <?php else:?>
            <li class="page-item disabled">
                <span class="page-link">
                    <i class="fas fa-angle-double-right"></i>
                </span>
            </li>
            <?php endif;?>
            
        </ul>
    </nav>
</div>
<?php endif;?>					