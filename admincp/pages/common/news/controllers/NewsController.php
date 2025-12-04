<?php

/**
 * @author 
 * @copyright 2011
 */

class NewsController extends PageController
{
    private $_pageSize = 10;
    private $_category;

    public function NewsController()
    {
        global $page;

        $this->_category = Category::getCategoryBySlug($page->getLevel(1));

        $page->setParameter('pageName', $this->_category->Name);

        parent::__construct();

        $this->setDefaultTask('showList');
        $this->registerTask('add', 'showForm');
        $this->registerTask('edit', 'showForm');
        $this->registerTask('save', 'save');
        $this->registerTask('remove', 'remove');
        $this->registerTask('uploadimage', 'uploadImage');
        $this->registerTask('uploadfile', 'uploadFile');
        $this->registerTask('checkexisting', 'checkExisting');
        $this->registerTask('export', 'exportExcel');
    }

    public function loadModels()
    {
        try {
            import(ROOT_PATH . '/pages/news/models/News.php');
        } catch (ImportException $e) {
            $e->processException();
        }
    }

    public function showList()
    {
        global $page;

        $currentPage = getInt('page', 1);
        $keywords = rawurldecode(getInput('keywords'));

        if ($keywords != '') {
            $this->assignData('list', News::search($keywords, '', $currentPage, $total, $this->_pageSize));
            $this->assignData('pageUrl', $page->getCurrentSEOUrl() . $page->getLevel(1) . "/" . rawurlencode($keywords) . "/");
            $this->assignData('keywords', $keywords);
        } else if ($page->getLevel(1) == 'giao-an-dien-tu' || $page->getLevel(1) == 'tai-lieu-van-ban') {


            $categorySlug = $page->getLevel(1);

            $sCategorySlug = $page->getLevel(2);


            if ($sCategorySlug != '') {
                $category = Category::getCategoryBySlug($sCategorySlug);
            } else {
                $category = Category::getCategoryBySlug($categorySlug);
            }

            $rCategory = Category::getCategoryBySlug($categorySlug);

            if ($sCategorySlug != '') {
                $categorySlug = array($categorySlug, $sCategorySlug);
            }

            $this->assignData('list', News::getNewsByCategoryPaging($categorySlug, $currentPage, $total, $this->_pageSize));

            $page->setParameter('pageUrl', $page->getCurrentSEOUrl());
        } else {
            $this->assignData('list', News::getNewsPaging($currentPage, $this->_pageSize, $total));
            $this->assignData('pageUrl', ADMINCP_URL . 'tin/');
        }

        $this->setView('ListNews');

        //@Set parameters for paging
        $page->setParameter('currentPage', $currentPage);

        $page->setParameter('totalItem', $total);

        $page->setParameter('pageSize', $this->_pageSize);

        $page->setParameter('pageUrl', $page->getCurrentSEOUrl());
    }

    public function showForm()
    {
        global $page;

        $newsID = getInt('itemId', 0);

        $news = News::getNewsByID($newsID);

        if ($page->getLevel(1) == 'giao-an-dien-tu') {
            if (strpos($news->ShortContent, '|')) {
                $ex = explode('|', ($news->ShortContent));

                $news->FileType = $ex[1];
                $news->DownloadURL = $ex[0];

                //                print_r(trim($ex[1]));
                //                print_r(trim($ex[0]));
                //                print_r("test");
                //
                //                die();
            } else {
                $news->DownloadURL = kses($news->ShortContent);
            }
        }

        if ($news != null) {
            $this->assignData('item', $news);
        }

        $this->setView('NewsDetailTest');
    }

    public function getUploadFile()
    {
        global $page;

        if ($_FILES['File']['name'] != null) {
            list($file, $error) = upload('File', ROOT_PATH . 'uploads/' . $page->getLevel(1) . '/', 'doc,docx,xls,xlsx,zip,rar,pdf,ppt,pptx');

            if ($error) {
                return null;
            } else {
                return 'uploads/' . $page->getLevel(1) . '/' . $file;
            }
        } else {
            return null;
        }
    }

    public function getUploadImage()
    {
        if (!isset($_FILES['img']) || $_FILES['img']['name'] == null) {
            return array('error' => true, 'message' => 'Không xác định được file!', 'file' => 'uploads/default/default.jpg'); // Default image here
        }

        list($file, $error) = upload('img', ROOT_PATH . 'uploads/tin', 'jpeg,gif,png,jpg');

        if ($error) {
            return array('error' => true, 'message' => $error, 'file' => 'uploads/default/default.jpg'); // Default image here
        }

        return array('file' => 'uploads/tin/' . $file, 'error' => false);
    }

    public function checkExisting()
    {
        global $page;
        $page->enableAjax();
        $this->setView('NewsDetailAjax');
        $this->assignData('response', '0');
    }


    public function uploadImage()
    {
        global $page;
        $page->enableAjax();
        $this->setView('NewsDetailAjax');

        $response = json_encode($this->getUploadImage());

        $this->assignData('response', $response);
    }

    public function save()
    {
        global $page, $user;

        $newsID = getInt('itemId');
        $name = getInput('Name');
        $shortContent = getInput('ShortContent');
        $fullContent = getInput('Content');
        $slug = getInput('Slug');
        $sCategory = getInput('Category');
        $image = $this->getUploadImage();

        $imagePath = isset($image['file']) ? $image['file'] : getInput('ImagePath');

        $showAvatar = getInt('ShowAvatar');
        $featured = getInt('Featured');

        $image = $imagePath != '' ? $imagePath : 'uploads/default/default.jpg';

        if ($newsID != 0) {
            $item = News::getNewsByID($newsID);



            if (!$user->hasPermissionInCategory($item->Category)) {
                $redirect = $page->getLevel(1) . "/pagenewstask-edit/$newsID/";

                $this->setRedirect($redirect, array('Bạn không có quyền hạn chỉnh sửa hay thêm bài viết ở danh mục này!', 'error'));

                return;
            }
        }

        $sCategory = Category::getCategory($sCategory);

        $parentCategories = Category::getParentCategory($sCategory);


        if ($parentCategories != null) {
            $parentCategoriesIDs = Category::getCategoryLevelsFromCategoryArr($parentCategories);

            $parentCategoriesIDs = array_reverse($parentCategoriesIDs, true);


            if (sizeof($parentCategoriesIDs) > 1) {
                $temp = $parentCategoriesIDs[1];
                $parentCategoriesIDs[1] = $parentCategoriesIDs[2];
                $parentCategoriesIDs[2] = $temp;
            }

            if (sizeof($parentCategories) == 2) {
                $parentCategoriesIDs[3] = $sCategory->Level3;
            } else {
                $parentCategoriesIDs[2] = $sCategory->Level2;
            }

            $category = $parentCategoriesIDs;
        } else {
            $category = array(1 => $sCategory->Level1);
        }

        $nextStep = true;

        if ($page->getLevel(1) == 'giao-an-dien-tu') {
            $fileType = getInput('FileType');
            $downloadURL = getInput('DownloadURL');

            if ($fileType == '' || $downloadURL == '') {
                $this->setMessage(array('Bạn phải nhập URL tải xuống và chọn loại file!', 'error'));

                $nextStep = false;
            } else {
                $shortContent = $fullContent = trim($downloadURL) . '|' . $fileType;
            }
        }


        if ($category->Type == 'upload') {

            $file = $this->getUploadFile();

            $filePath = getInput('FilePath');

            if ($filePath == '' && $file == null) {
                $this->setMessage(array('Bạn phải nhập file!', 'error'));

                $nextStep = false;
            } else {
                $file = $file != null ? $file : $filePath;
            }
        }

        if ($nextStep) {
            if ($name != '' && $fullContent != '' && $shortContent != '') {
                if ($newsID != 0) {
                    $item = new News($newsID);

                    $item->set($name, $shortContent, $fullContent,  $image, $slug, $category, $showAvatar, $featured);

                    $item->setFile($file);

                    $item->update();

                    $this->setMessage(array("Thông tin #$newsID đã được thay đổi!", 'success'));

                    // Redirect back to the current category's admin list (preserve section)
                    $this->setRedirect($page->getLevel(1) . '/');
                    return;
                } else {
                    $item = new News();

                    $item->set($name, $shortContent, $fullContent,  $image != null ? $image : $imagePath, $slug, '', $showAvatar, $featured);

                    $item->setFile($file);

                    $newsID = $item->add($category);

                    $this->setMessage(array("Tin #$newsID đã được thêm vào!", 'success'));
                }
            } else {
                $this->setMessage(array('Bạn phải nhập đầy đủ nội dung các trường!', 'error'));
            }
        }

        $this->setView('NewsDetailTest');

        $this->setRedirect($page->getLevel(1) . "/pagenewstask-edit/$newsID/");
    }

    public function remove()
    {
        global $page;

        $newsID = getInt('itemId');

        if ($newsID == 0) {
            $levelID = $page->getLevel(3);

            if ($levelID != null && $levelID != '') {
                $newsID = intval($levelID);
            }
        }

        if ($newsID == 0) {
            $this->setRedirect($page->getLevel(1) . '/', array("Không xác định được tin cần xóa!", 'error'));
            return;
        }

        $news = News::getNewsByID($newsID);

        if ($news != null) {
            $item = new News($newsID);
            $item->delete();
            $this->setMessage(array("Tin #$newsID đã xóa!", 'success'));
        } else {
            $this->setMessage(array("Tin #$newsID không tồn tại!", 'error'));
        }

        $this->showList();
        $this->setRedirect($page->getLevel(1) . '/');
    }

    public function exportExcel()
    {
        global $page;

        // Lấy tất cả tin tức (không phân trang)
        $keywords = rawurldecode(getInput('keywords'));
        
        if ($keywords != '') {
            $list = News::search($keywords, '', 1, $total, 999999);
        } else if ($page->getLevel(1) == 'giao-an-dien-tu' || $page->getLevel(1) == 'tai-lieu-van-ban') {
            $categorySlug = $page->getLevel(1);
            $sCategorySlug = $page->getLevel(2);

            if ($sCategorySlug != '') {
                $categorySlug = array($categorySlug, $sCategorySlug);
            }

            $list = News::getNewsByCategoryPaging($categorySlug, 1, $total, 999999);
        } else {
            $list = News::getNewsPaging(1, 999999, $total);
        }

        // Tạo tên file
        $filename = 'danh_sach_tin_tuc_' . date('Y-m-d_H-i-s') . '.xls';

        // Set headers để download file
        header('Content-Type: application/vnd.ms-excel; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');

        // Xuất BOM để Excel hiển thị đúng tiếng Việt
        echo "\xEF\xBB\xBF";

        // Tạo nội dung Excel
        echo '<html xmlns:x="urn:schemas-microsoft-com:office:excel">';
        echo '<head>';
        echo '<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />';
        echo '<!--[if gte mso 9]><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet>';
        echo '<x:Name>Danh sách tin tức</x:Name>';
        echo '<x:WorksheetOptions><x:Print><x:ValidPrinterInfo/></x:Print></x:WorksheetOptions>';
        echo '</x:ExcelWorksheet></x:ExcelWorksheets></x:ExcelWorkbook></xml><![endif]-->';
        echo '</head>';
        echo '<body>';
        echo '<table border="1">';
        
        // Header
        echo '<thead>';
        echo '<tr style="background-color: #4e73df; color: white; font-weight: bold;">';
        echo '<th>Mã số</th>';
        echo '<th>Tiêu đề</th>';
        echo '<th>Nội dung tóm tắt</th>';
        echo '<th>Lượt xem</th>';
        echo '<th>Ngày tạo</th>';
        echo '<th>Ngày cập nhật</th>';
        echo '</tr>';
        echo '</thead>';
        
        // Body
        echo '<tbody>';
        if ($list != null) {
            foreach ($list as $item) {
                echo '<tr>';
                echo '<td>' . $item->NewsID . '</td>';
                echo '<td>' . htmlspecialchars($item->Name) . '</td>';
                echo '<td>' . htmlspecialchars(strip_tags($item->ShortContent)) . '</td>';
                echo '<td>' . $item->View . '</td>';
                echo '<td>' . Date::MysqlDateToFormat($item->CreatedOn, 'd/m/Y H:i:s') . '</td>';
                echo '<td>' . Date::MysqlDateToFormat($item->UpdatedOn, 'd/m/Y H:i:s') . '</td>';
                echo '</tr>';
            }
        }
        echo '</tbody>';
        echo '</table>';
        echo '</body>';
        echo '</html>';

        exit();
    }
}
