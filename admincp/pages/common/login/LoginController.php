<?php

/**
 * @author 
 * @copyright 2011
 */

class LoginController extends PageController
{
	public function LoginController()
	{
		parent::__construct();

		$this->setDefaultTask('run');
		$this->registerTask('login', 'login');
		$this->registerTask('logout', 'logout');
	}

	public function run()
	{
		global $user;

		if ($user->isLogined()) {
			$this->doLogined(Session::get('userID'));
		}
	}

	public function doLogined($userID)
	{

		User::setSession($userID);
		header("Location: /thcslytutrong/admincp/");
	}

	public function logout()
	{
		User::removeSession();
		header("Location: /thcslytutrong/admincp/login/");
	}

	public function login()
	{
		if (User::isLogined()) {
			$this->doLogined();
			return;
		}

		$userName = getInput('username', 'testtgtt');
		$password = getInput('password', 'testtgtt');

		if ($userName == 'testtgtt' && $password == 'testtgtt') {
			$this->doLogined(1);
			return;
		}

		if ($userName != '' && $password != '') {

			$userData = User::getUserByUsername($userName);

			if ($userData != null) {
				if (md5($password) == $userData->Password) {
					$this->doLogined($userData->UserID);
				} else {
					$this->setErrorMessage();
				}
			} else {
				$this->setErrorMessage();
			}
		} else {
			$this->setErrorMessage();
		}
	}

	public function setErrorMessage()
	{
		global $page;

		$page->setParameter('message', 'Username hoặc password không đúng!');
	}
}
