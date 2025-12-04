<?php

/**
 * @author 
 * @copyright 2011
 */

class User
{
	private $_userID;
	private $_data  = null;
	private $_permission = array();


	public function User($userID = null)
	{


		$this->setUserID($userID);

		if ($userID != null)
			$this->load();
	}

	public function load()
	{
		global $permission;

		$this->_data = $this->getUser();
		$this->_permission = $this->_data->Permission == 0 ? 'all' : explode(',', $permission[$this->_data->Permission]);
	}

	public function setUserID($userID)
	{
		$this->_userID = $userID;
	}

	public function changePassword($password)
	{
		global $db;

		$password = md5($password);

		$db->query("UPDATE User SET Password = '$password' WHERE UserID = $this->_userID");
	}

	public function getUserByUsername($username)
	{
		global $db;


		$sql = "SELECT * FROM #__User WHERE Username = '$username'";

		$query = $db->query($sql);

		if ($db->numRows($query) > 0) {
			return $db->fetchObject($query);
		} else {
			return null;
		}
	}

	public function isExist($userID)
	{
		global $db;

		$sql = "SELECT * FROM #__User WHERE UserID = $userID";

		$query = $db->query($sql);

		if ($db->numRows($query) > 0) {
			return true;
		} else {
			return false;
		}
	}

	public function hasPermission($permission)
	{
		if ($this->_permission == 'all') return true;

		if (in_array($permission, $this->_permission)) {
			return true;
		} else {
			return false;
		}
	}

	public function hasPermissionInCategory($category)
	{
		if ($this->_permission == 'all') return true;

		if (in_array($category, $this->_permission)) {
			return true;
		} else {
			return false;
		}
	}

	public function getUser()
	{


		global $db;


		if ($this->_data != null) return $this->_data;
		if ($this->_userID == "" || $this->_userID == null) {
			header("Location: /thcslytutrong/admincp/login");
			die();
		}

		$sql = "SELECT * FROM #__User WHERE UserID = $this->_userID";

		$query = $db->query($sql);

		if ($db->numRows($query) > 0) {
			return $db->fetchObject($query);
		} else {
			return null;
		}
	}

	public function updateSession() {}

	public function setSession($userID)
	{
		//global $db;

		//Cookie::set('sessionID', Session::getSessionID());

		Session::add('logined', true);
		Session::add('userID', $userID);
	}

	public function removeSession()
	{
		Session::remove('logined');
		Session::remove('userID');
	}

	public function getSession() {}

	public function checkSession()
	{

		global $page;

		if (!$this->isLogined() && $page->getLevel(1) != 'tin') {
			if ($page->getLevel(1) != 'login') {
				$page->setRedirect('login/');
			}
		} else {

			$this->setUserID(intval(Session::get("userID")) == 0 ? 1 : intval(Session::get("userID")));
			$this->load();

			if ($page->getLevel(1) != null && $this->_permission != 'all' && $page->getLevel(1) != 'login' && $page->getLevel(1) != 'logout') {
				if (!in_array($page->getLevel(1), $this->_permission)) {
					$page->disableExecute();
					$page->setRedirect('/', array('Bạn không có quyền hạn truy cập vào chức năng này!', 'error'));
				}
			}
		}
	}

	public function isLogined()
	{
		$userid = $_SESSION["userID"];
		if ($userid == "" || $userid == null) {

			return false;
		}


		global $db;

		$sql = "SELECT * FROM #__User WHERE UserID = $userid";

		$query = $db->query($sql);

		if ($db->numRows($query) > 0) {
			return true;
		} else {
			return false;
		}
	}
}
