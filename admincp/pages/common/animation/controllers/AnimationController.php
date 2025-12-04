<?php

/**
 * Animation Controller
 * Quản lý animation trong admin panel
 */
class AnimationController extends PageController
{
    public function AnimationController()
    {
        global $page;

        parent::__construct();

        $this->setDefaultTask('showApp');
        $this->registerTask('showApp', 'showApp');
        $this->registerTask('toggleActive', 'toggleActive');
    }

    public function showApp()
    {
        $this->setView('Animation');
    }
    
    /**
     * Bật/Tắt animation hiển thị ở banner header
     */
    public function toggleActive()
    {
        global $db;
        
        $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
        
        if ($id > 0) {
            // Lấy trạng thái hiện tại
            $query = "SELECT is_active FROM animations WHERE id = $id";
            $result = $db->query($query);
            
            if ($row = $db->fetch($result)) {
                $newStatus = $row['is_active'] == 1 ? 0 : 1;
                
                // Nếu kích hoạt, tắt tất cả animation khác (chỉ 1 animation được hiển thị)
                if ($newStatus == 1) {
                    $db->query("UPDATE animations SET is_active = 0");
                }
                
                // Cập nhật trạng thái
                $updateQuery = "UPDATE animations SET is_active = $newStatus WHERE id = $id";
                $db->query($updateQuery);
            }
        }
        
        // Redirect về trang danh sách
        header('Location: ?page=animation');
        exit;
    }
}

?>
