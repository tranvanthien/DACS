<!-- Content Card -->
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
        <div class="d-flex align-items-center">
            <h6 class="m-0 font-weight-bold text-white">Danh sách album</h6>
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
                            <th style="width:90px;" class="text-center">Ảnh</th>
                            <th>Tên album</th>
                            <th style="width:300px;">Miêu tả</th>
                            <th style="width:140px;" class="text-center">Ngày cập nhật</th>
                            <th style="width:130px;" class="text-center">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($list as $item): ?>
                            <tr class="news-row">
                                <td class="text-center">
                                    <span class="badge badge-light"><?php echo $item->AlbumID; ?></span>
                                </td>
                                <td class="text-center">
                                    <div class="news-thumbnail">
                                        <a href="<?php echo ADMINCP_URL; ?>photo/<?php echo $item->AlbumID; ?>/">
                                            <img src="<?php echo $item->Image; ?>" 
                                                 alt="<?php echo $item->Name; ?>"
                                                 class="rounded shadow-sm"
                                                 style="width: 60px; height: 60px; object-fit: cover;">
                                        </a>
                                    </div>
                                </td>
                                <td>
                                    <div class="news-title">
                                        <a href="<?php echo ADMINCP_URL; ?>photo/<?php echo $item->AlbumID; ?>/" class="text-dark">
                                            <strong><?php echo $item->Name; ?></strong>
                                        </a>
                                    </div>
                                </td>
                                <td>
                                    <small class="text-muted d-block" style="max-width:280px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                                        <?php echo $item->Description; ?>
                                    </small>
                                </td>
                                <td class="text-center">
                                    <small class="text-muted">
                                        <i class="far fa-clock mr-1"></i>
                                        <?php echo Date::MysqlDateToFormat($item->CreatedOn, 'd/m/Y'); ?>
                                    </small>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group" role="group">
                                        <a href="<?php echo ADMINCP_URL . $page->getLevel(1); ?>/pagealbumtask-edit/<?php echo $item->AlbumID; ?>/" 
                                           class="btn btn-sm btn-info" 
                                           title="Chỉnh sửa"
                                           data-toggle="tooltip">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a onclick="return confirm('Bạn có chắc chắn muốn xóa không?');" 
                                           href="<?php echo ADMINCP_URL . $page->getLevel(1); ?>/pagealbumtask-remove/<?php echo $item->AlbumID; ?>/" 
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
                    <i class="fas fa-images fa-4x text-muted mb-3"></i>
                    <h5 class="text-muted">Chưa có album nào</h5>
                    <p class="text-muted">Hãy thêm album đầu tiên của bạn</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>