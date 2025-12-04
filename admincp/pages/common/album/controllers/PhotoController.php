<?php

/**
 * @author dinhhien
 * @copyright 2011
 */

class PhotoController extends PageController
{
	private $_pageSize = 10;
	private $_category;

	public function PhotoController()
	{
		global $page;

		$page->setParameter('pageName', 'Hình ảnh');

		parent::__construct();

		$this->setDefaultTask('showList');
		$this->registerTask('add', 'showForm');
		$this->registerTask('edit', 'showForm');
		$this->registerTask('save', 'save');
		$this->registerTask('remove', 'remove');
	}

	public function loadModels()
	{
		try {
			import(ROOT_PATH . '/pages/album/models/Album.php');
			import(ROOT_PATH . '/pages/album/models/Photo.php');
		} catch (ImportException $e) {
			$e->processException();
		}
	}

	public function showList()
	{
		global $page;

		$currentPage = getInt('page', 1);

		$albumID = getInt('categoryID');

		if ($albumID != 0) {
			$this->assignData('list', Photo::getPhotoByAlbumPaging($albumID, $currentPage, $total, $this->_pageSize));

			$page->setParameter('pageUrl', $page->getCurrentSEOUrl() . "$albumID/");
		} else {
			$this->assignData('list', Photo::getPhotoPaging($currentPage, $total, $this->_pageSize));

			$page->setParameter('pageUrl', $page->getCurrentSEOUrl());
		}

		$this->assignData('albums', Album::getAllAlbum());
		$this->assignData('albumID', $albumID);

		$this->setView('ListPhoto');

		//@Set parameters for paging
		$page->setParameter('currentPage', $currentPage);

		$page->setParameter('totalItem', $total);

		$page->setParameter('pageSize', $this->_pageSize);

		$page->setParameter('pageUrl', $page->getCurrentSEOUrl());
	}

	public function showForm()
	{
		$photoID = getInt('itemId', 0);

		$photo = Photo::getPhotoByID($photoID);

		if ($photo != null) {
			$this->assignData('item', $photo);
		}

		$this->assignData('albums', Album::getAllAlbum());

		$this->setView('PhotoDetail');
	}

	public function getUploadImage()
	{
		global $page;

		if ($_FILES['Image']['name'] != null) {
			list($file, $error) = upload('Image', ROOT_PATH . 'uploads/album/', 'jpeg,gif,png,jpg');

			if ($error) {
				return 'uploads/default/default.jpg'; // Default image on upload error
			} else {
				return 'uploads/album/' . $file;
			}
		} else {
			return 'uploads/default/default.jpg'; // Default image if no file chosen
		}
	}

	public function save()
	{
		global $page;

		$photoID = getInt('itemId');
		$name = getInput('Name');
		$description = getInput('Description');
		$albumID = getInt('Album');
		$image = $this->getUploadImage();
		$imagePath = getInput('ImagePath');

		if ($name != '' && $albumID != 0) {

			if ($photoID != 0) {
				$item = new Photo($photoID);

				$item->set($albumID, $name, $description, $image != null ? $image : $imagePath);

				$item->updatePhoto();

				$this->setMessage(array("Photo #$photoID đã được thay đổi!", 'success'));
			} else {
				print_r("vo duoc day");

				$item = new Photo();

				$item->set($albumID, $name, $description, $image != null ? $image : $imagePath);


				$photoID = $item->add();

				$this->setMessage(array("Photo #$photoID đã được thêm vào!", 'success'));
			}
		} else {
			$this->setMessage(array('Bạn phải nhập tên album!', 'error'));
		}

		//		$this->setView('PhotoDetail');

		//		$this->setRedirect("photo/pagephototask-edit/$photoID/");
		$this->showList();
		$this->setRedirect("photo/");
	}

	public function remove()
	{
		global $page;

		$photoID = getInt('itemId');

		if ($photoID == 0 && $page->getLevel(3) != '') {
			$photoID = intval($page->getLevel(3));
		}

		if ($photoID == 0) {
			$this->setMessage(array("Không xác định được Photo cần xóa!", 'error'));
			$this->showList();
			return;
		}

		$photo = Photo::getPhotoByID($photoID);

		if ($photo != null) {
			$item = new Photo($photoID);

			$item->delete();

			$this->setMessage(array("Photo #$photoID đã xóa!", 'success'));
		} else {
			$this->setMessage(array("Photo #$photoID không tồn tại!", 'error'));
		}

		$redirect = $page->getLevel(1) . '/';

		if ($photo != null && isset($photo->AlbumID) && intval($photo->AlbumID) > 0) {
			$redirect .= $photo->AlbumID . '/';
		}

		$this->showList();
		$this->setRedirect($redirect);
	}
}
