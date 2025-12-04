<?php

/**
 * Animation Edit View
 * Chỉnh sửa animation
 */
class AnimationEditView extends View
{
    public function AnimationEditView()
    {
        parent::__construct();
    }

    public function run()
    {
        $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
        
        ?>
        <div class="content-wrapper">
            <div class="content-header">
                <h1>Chỉnh sửa Animation</h1>
            </div>
            
            <div class="content-body">
                <div style="margin-bottom: 20px;">
                    <a href="?page=animation" class="btn btn-secondary">
                        <i class="fa fa-arrow-left"></i> Quay lại danh sách
                    </a>
                </div>
                
                <div class="animation-frame">
                    <iframe src="../animation/animation-app.php?load=<?php echo $id; ?>" 
                            style="width: 100%; height: calc(100vh - 150px); border: none; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                    </iframe>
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
            .btn-secondary {
                background: #6c757d;
                color: white;
            }
            .btn-secondary:hover {
                background: #5a6268;
            }
            .animation-frame {
                background: white;
                padding: 10px;
                border-radius: 8px;
                box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            }
        </style>
        <?php
    }
}

?>
