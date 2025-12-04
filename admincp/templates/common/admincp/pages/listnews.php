<script type="text/javascript">
    (function() {
        var BASE_URL = '<?php echo ADMINCP_URL . $page->getLevel(1); ?>';
        
        function initAddButton() {
            var addBtn = document.getElementById('addBtn');
            if (addBtn) {
                addBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    window.location.href = BASE_URL + '/pagenewstask-add/';
                });
            }
        }
        
        // Chạy khi DOM ready
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initAddButton);
        } else {
            initAddButton();
        }
        
        // Backup với jQuery nếu có
        if (typeof jQuery !== 'undefined') {
            jQuery(document).ready(function($) {
                $("#addBtn").off('click').on('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    window.location.href = BASE_URL + '/pagenewstask-add/';
                });
            });
        }
    })();
</script>

<!-- Content Card -->
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
        <div class="d-flex align-items-center">
            <h6 class="m-0 font-weight-bold text-white">Danh sách tin tức</h6>
        </div>
        <div class="d-flex align-items-center">
            <button type="button" class="btn btn-success shadow-sm mr-2" id="addBtn">
                <i class="fas fa-plus-circle mr-2"></i>Thêm tin mới
            </button>
            <div class="dropdown no-arrow">
                <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink"
                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                </a>
                <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in"
                    aria-labelledby="dropdownMenuLink">
                    <div class="dropdown-header">Thao tác:</div>
                    <a class="dropdown-item" href="<?php echo ADMINCP_URL . $page->getLevel(1) . '/pagenewstask-export/'; ?>"><i class="fas fa-download mr-2"></i>Xuất Excel</a>
                    <a class="dropdown-item" href="#" onclick="window.print(); return false;"><i class="fas fa-print mr-2"></i>In danh sách</a>
                </div>
            </div>
        </div>
    </div>
    <div class="card-body p-0">
        <?php if ($list != null): ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width:70px;" class="text-center">Mã số</th>
                            <th style="width:90px;" class="text-center">Hình ảnh</th>
                            <th>Tiêu đề tin tức</th>
                            <th style="width:300px;">Nội dung tóm tắt</th>
                            <th style="width:110px;" class="text-center">Lượt xem</th>
                            <th style="width:140px;" class="text-center">Ngày cập nhật</th>
                            <th style="width:130px;" class="text-center">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($list as $item): ?>
                            <tr class="news-row">
                                <td class="text-center">
                                    <span class="badge badge-light"><?php echo $item->NewsID; ?></span>
                                </td>
                                <td class="text-center">
                                    <div class="news-thumbnail">
                                        <img src="<?php echo $item->Image; ?>" 
                                             alt="<?php echo $item->Name; ?>"
                                             class="rounded shadow-sm"
                                             style="width: 60px; height: 60px; object-fit: cover;">
                                    </div>
                                </td>
                                <td>
                                    <div class="news-title">
                                        <strong class="text-dark"><?php echo $item->Name; ?></strong>
                                    </div>
                                </td>
                                <td>
                                    <small class="text-muted d-block" style="max-width:280px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                                        <?php echo substringWithKses($item->ShortContent, 50); ?>
                                    </small>
                                </td>
                                <td class="text-center">
                                    <span class="badge badge-primary badge-pill px-3 py-2">
                                        <i class="fas fa-eye mr-1"></i><?php echo $item->View; ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <small class="text-muted">
                                        <i class="far fa-clock mr-1"></i>
                                        <?php echo Date::MysqlDateToFormat($item->UpdatedOn, 'd/m/Y'); ?>
                                    </small>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group" role="group">
                                        <a href="<?php echo ADMINCP_URL . $page->getLevel(1) . '/pagenewstask-edit/' . $item->NewsID; ?>/" 
                                           class="btn btn-sm btn-info" 
                                           title="Chỉnh sửa"
                                           data-toggle="tooltip">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a onclick="return confirm('Bạn có chắc chắn muốn xóa tin này?');" 
                                           href="<?php echo ADMINCP_URL . $page->getLevel(1) . '/pagenewstask-remove/' . $item->NewsID; ?>/" 
                                           class="btn btn-sm btn-danger"
                                           title="Xóa"
                                           data-toggle="tooltip">
                                            <i class="fas fa-trash-alt"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <div class="empty-state">
                    <i class="fas fa-inbox fa-4x text-muted mb-3"></i>
                    <h5 class="text-muted">Chưa có tin tức nào</h5>
                    <p class="text-muted">Hãy thêm tin tức đầu tiên của bạn</p>
                    <button type="button" class="btn btn-primary mt-2" onclick="$('#addBtn').click();">
                        <i class="fas fa-plus mr-2"></i>Thêm tin mới
                    </button>
                </div>
            </div>
        <?php endif; ?>
    </div>
     <?php if ($list != null): ?>
    <div class="card-footer">
        <?php include(ADMINCP_TEMPLATE_PATH.'/modules/paging.php'); ?>
    </div>
    <?php endif; ?>
</div>
