<!-- Content Card -->
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
        <div class="d-flex align-items-center">
            <h6 class="m-0 font-weight-bold text-white">Danh sách trang tĩnh</h6>
        </div>
        <div class="dropdown no-arrow">
            <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink"
                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
            </a>
            <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in"
                aria-labelledby="dropdownMenuLink">
                <div class="dropdown-header">Thao tác:</div>
                <a class="dropdown-item" href="#"><i class="fas fa-download mr-2"></i>Xuất Excel</a>
                <a class="dropdown-item" href="#"><i class="fas fa-print mr-2"></i>In danh sách</a>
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
                            <th>Tên trang</th>
                            <th style="width:350px;">Nội dung</th>
                            <th style="width:110px;" class="text-center">Lượt xem</th>
                            <th style="width:140px;" class="text-center">Ngày cập nhật</th>
                            <th style="width:100px;" class="text-center">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($list as $item): ?>
                            <tr class="news-row">
                                <td class="text-center">
                                    <span class="badge badge-light"><?php echo $item->ContentID; ?></span>
                                </td>
                                <td>
                                    <div class="news-title">
                                        <strong class="text-dark"><?php echo $item->Name; ?></strong>
                                    </div>
                                </td>
                                <td>
                                    <small class="text-muted d-block" style="max-width:350px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                                        <?php echo mb_substr(strip_tags(htmlspecialchars_decode($item->Content)), 0, 60, 'UTF-8') . '...'; ?>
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
                                    <a href="<?php echo ADMINCP_URL; ?>trang-tinh/pagecontenttask-edit/<?php echo $item->ContentID; ?>/" 
                                       class="btn btn-sm btn-info" 
                                       title="Chỉnh sửa"
                                       data-toggle="tooltip">
                                        <i class="fas fa-edit"></i>
                                    </a>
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
                    <h5 class="text-muted">Chưa có trang tĩnh nào</h5>
                    <p class="text-muted">Danh sách trang tĩnh trống</p>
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