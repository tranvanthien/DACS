<?php

/**
 * Animation List View
 * Hiển thị danh sách animation
 */
class AnimationListView extends View
{
    public function AnimationListView()
    {
        parent::__construct();
    }

    public function run()
    {
        global $db;
        
        // Lấy danh sách animation từ database
        $query = "SELECT * FROM animations ORDER BY updated_at DESC";
        $result = $db->query($query);
        
        $animations = array();
        while ($row = $db->fetch($result)) {
            $animations[] = $row;
        }
        
        ?>
        <div class="content-wrapper">
            <div class="content-header">
                <h1>Quản lý Animation</h1>
            </div>
            
            <div class="content-body">
                <div style="margin-bottom: 20px;">
                    <a href="?page=animation&task=add" class="btn btn-primary">
                        <i class="fa fa-plus"></i> Tạo Animation Mới
                    </a>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th width="50">ID</th>
                                <th>Tên Animation</th>
                                <th width="100">Trạng thái</th>
                                <th width="130">Ngày tạo</th>
                                <th width="130">Cập nhật</th>
                                <th width="300">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($animations) > 0): ?>
                                <?php foreach ($animations as $anim): ?>
                                    <tr>
                                        <td><?php echo $anim['id']; ?></td>
                                        <td><?php echo htmlspecialchars($anim['name']); ?></td>
                                        <td>
                                            <?php if ($anim['is_active'] == 1): ?>
                                                <span style="color: #28a745; font-weight: bold;">● Đang hiển thị</span>
                                            <?php else: ?>
                                                <span style="color: #999;">○ Tắt</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo date('d/m/Y H:i', strtotime($anim['created_at'])); ?></td>
                                        <td><?php echo date('d/m/Y H:i', strtotime($anim['updated_at'])); ?></td>
                                        <td>
                                            <a href="?page=animation&task=toggleActive&id=<?php echo $anim['id']; ?>" 
                                               class="btn btn-sm <?php echo $anim['is_active'] == 1 ? 'btn-warning' : 'btn-success'; ?>" 
                                               title="<?php echo $anim['is_active'] == 1 ? 'Tắt hiển thị' : 'Kích hoạt hiển thị'; ?>">
                                                <?php if ($anim['is_active'] == 1): ?>
                                                    ⏸ Tắt
                                                <?php else: ?>
                                                    ▶ Bật
                                                <?php endif; ?>
                                            </a>
                                            <a href="../animation/animation-app.php?load=<?php echo $anim['id']; ?>" 
                                               class="btn btn-sm btn-info" 
                                               target="_blank" 
                                               title="Chỉnh sửa">
                                                ✏️ Sửa
                                            </a>
                                            <a href="../animation/user-view.php" 
                                               class="btn btn-sm btn-primary" 
                                               target="_blank" 
                                               title="Xem trước">
                                                👁️ Xem
                                            </a>
                                            <a href="?page=animation&task=delete&id=<?php echo $anim['id']; ?>" 
                                               class="btn btn-sm btn-danger" 
                                               onclick="return confirm('Bạn có chắc muốn xóa animation này?');"
                                               title="Xóa">
                                                🗑️ Xóa
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" style="text-align: center; padding: 30px;">
                                        <p style="color: #999; font-size: 16px;">
                                            Chưa có animation nào. 
                                            <a href="?page=animation&task=add">Tạo animation đầu tiên</a>
                                        </p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <style>
            .content-wrapper {
                padding: 20px;
            }
            .content-header h1 {
                margin: 0 0 20px 0;
                color: #333;
            }
            .btn {
                display: inline-block;
                padding: 8px 15px;
                text-decoration: none;
                border-radius: 4px;
                border: none;
                cursor: pointer;
                font-size: 14px;
            }
            .btn-primary {
                background: #007acc;
                color: white;
            }
            .btn-primary:hover {
                background: #005a9e;
            }
            .btn-sm {
                padding: 5px 10px;
                font-size: 12px;
                margin-right: 5px;
            }
            .btn-info {
                background: #17a2b8;
                color: white;
            }
            .btn-success {
                background: #28a745;
                color: white;
            }
            .btn-danger {
                background: #dc3545;
                color: white;
            }
            .btn-warning {
                background: #ffc107;
                color: #000;
            }
            .btn-primary {
                background: #007bff;
                color: white;
            }
            .table {
                width: 100%;
                border-collapse: collapse;
                background: white;
            }
            .table th,
            .table td {
                padding: 12px;
                text-align: left;
                border: 1px solid #ddd;
            }
            .table th {
                background: #f8f9fa;
                font-weight: bold;
            }
            .table-striped tbody tr:nth-child(odd) {
                background: #f9f9f9;
            }
        </style>
        <?php
    }
}

?>
