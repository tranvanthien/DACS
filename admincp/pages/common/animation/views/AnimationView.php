<?php

/**
 * Animation View
 * Hiển thị giao diện animation-app trực tiếp
 */
class AnimationView extends View
{
    public function AnimationView()
    {
        parent::__construct();
    }

    public function run()
    {
        ?>
        <style>
            /* Ẩn các phần không cần thiết của admin layout */
            .main_content,
            .tab_menu,
            .small_box_top,
            .small_box_middle,
            .small_box_bottom {
                padding: 0 !important;
                margin: 0 !important;
                background: none !important;
            }
            
            /* Làm iframe chiếm toàn bộ không gian */
            .animation-fullscreen {
                position: fixed;
                top: 56px; /* Chiều cao của topbar */
                left: 224px; /* Chiều rộng của sidebar */
                right: 0;
                bottom: 0;
                width: calc(100% - 224px);
                height: calc(100vh - 56px);
                border: none;
                z-index: 999;
            }
            
            /* Khi sidebar thu gọn */
            body.sidebar-toggled .animation-fullscreen {
                left: 104px;
                width: calc(100% - 104px);
            }
            
            /* Mobile - sidebar ẩn */
            @media (max-width: 768px) {
                .animation-fullscreen {
                    left: 0;
                    width: 100%;
                }
            }
        </style>
        
        <iframe src="<?php echo BASE_URL; ?>animation/animation-app.php" class="animation-fullscreen"></iframe>
        
        <script>
            // Ẩn footer khi ở trang animation
            document.addEventListener('DOMContentLoaded', function() {
                var footer = document.querySelector('.sticky-footer');
                if (footer) {
                    footer.style.display = 'none';
                }
            });
        </script>
        <?php
    }
}

?>
