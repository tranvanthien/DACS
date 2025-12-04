<?php

class PageManager
{
	public $title;
	public $language = 'vi';
	public $description;
	public $abstract;
	public $author;
	public $copyright;
	public $keywords;

	private $_ajax = false;

	private $_modules = array();

	private $_disableModules = array();

	private $_pages = array();

	private $_message;

	private $_template;

	private $_templateFile = 'index';

	private $_redirect;

	private $_levels = array();

	private $_lastLevel = 0;

	private $_currentPage;

	private $_defaultPage;

	private $_pageContent;

	private $_pageType;

	public $_parameter;

	private $_itemSlug;

	private $_currentSEOUrl = null;

	private $_execute = true;


	public function PageManager()
	{
		$this->_loadSiteInfo();

		$this->_parseInput();
	}

	public function _loadSiteInfo()
	{
		global $db;

		$sql = "SELECT * FROM #__Site WHERE SiteID = 1";

		$row = $db->fetchObject($db->query($sql));

		if ($row != null) {
			$this->title = $row->Title;
			$this->description = $row->MetaDescription;
			$this->keywords = $row->MetaKeywords;
			$this->abstract = $row->MetaAbstract;
		}
	}

	public function concatTitle($s, $position = 'front')
	{
		if ($position == 'front') {
			$this->title = $s . ' - ' . $this->title;
		} else {
			$this->title .= ' - ' . $s;
		}
	}

	public function setDescription($description)
	{
		$this->description = $description;
	}

	public function addKeywords($keywords)
	{
		if ($this->keywords == null) {
			$this->keywords = $keywords;
		} else {
			$this->keywords = ", $keywords";
		}
	}

	public function setDefaultPage($page)
	{
		$this->_defaultPage = $page;
	}

	public function setTemplate($template)
	{
		$this->_template = $template;
	}

	public function setTemplateFile($fileName)
	{
		$this->_templateFile = $fileName;
	}

	public function getTemplate()
	{
		return $this->_template;
	}

	public function mapPage($slug, $page)
	{
		$this->_pages[$slug] = $page;
	}


	public function getLevel($i)
	{
		return $this->_levels[$i];
	}

	public function getLevels()
	{
		return $this->_levels;
	}

	public function isCurrentPage($name)
	{

		if ($this->_currentPage == $name) {
			return true;
		} else {
			return false;
		}
	}

	public function isHomePage()
	{
		if ($this->_lastLevel == 0) {
			return true;
		} else {
			return false;
		}
	}

	public function setParameter($name, $value)
	{
		$this->_parameter[$name] = $value;
	}

	public function getParameter($name)
	{
		return $this->_parameter[$name];
	}

	public function hasParameter($name)
	{
		if (isset($this->_parameter[$name])) {
			return true;
		} else {
			return false;
		}
	}

	public function disableExecute()
	{
		$this->_execute = false;
	}

	public function disableModule($name, $position = 'any')
	{
		$this->_disableModules[$position][$name] = true;
	}


	public function addModule($module, $position, $appear = 'always')
	{
		$i = $this->countModule($position);

		$m = explode('.', $module);

		$this->_modules[$position][$i]['path'] = packageToPath($module);
		$this->_modules[$position][$i]['appearIn'] = $appear;
		$this->_modules[$position][$i]['name'] = $m[sizeof($m) - 1];
	}

	public function countModule($position)
	{
		if (is_array($this->_modules[$position])) {
			return sizeof($this->_modules[$position]);
		} else {
			return 0;
		}
	}

	public function executeCustomModule($moduleName)
	{
		$m = explode('.', $moduleName);

		$module = array();
		$module['path'] = packageToPath($moduleName);
		$module['name'] = $m[sizeof($m) - 1];

		try {
			importModule($module['path'], $module['name']);
		} catch (ImportModuleException $e) {
			throw $e;
			return null;
		}

		$moduleClass = $module['name'] . "Controller";

		if (class_exists($moduleClass)) {
			$moduleObj = new $moduleClass();

			$moduleObj->setPath($module['path']);

			$moduleObj->setView($module['name']);

			$moduleObj->setName($module['name']);

			ob_start();

			$moduleObj->execute();

			$content = ob_get_clean();

			return $content;
		} else {
			throw new ExecuteModuleException("Could not execute module!", $module);
			return null;
		}
	}

	public function executeModule()
	{
		if (sizeof($this->_modules) > 0) {
			foreach ($this->_modules as $position => $modules) {
				foreach ($modules as $index => $module) {
					if ($this->_disableModules[$position][$module['name']] || $this->_disableModules['any'][$module['name']]) {
						continue;
					}

					if ($module['appearIn'] == 'always' || in_array($this->_currentPage, $module['appearIn'])) {
						try {
							importModule($module['path'], $module['name']);
						} catch (ImportModuleException $e) {
							throw $e;
							return;
						}

						$moduleClass = $module['name'] . "Controller";


						if (class_exists($moduleClass)) {
							$moduleObj = new $moduleClass();

							$moduleObj->setPath($module['path']);

							$moduleObj->setView($module['name']);

							$moduleObj->setName($module['name']);

							ob_start();

							$moduleObj->execute();

							$content = ob_get_clean();

							$this->_modules[$position][$index]['content'] = $content;
						} else {
							throw new ExecuteModuleException("Could not execute module!", $module);
						}
					}
				}
			}
		}
	}

	public function showModule($position)
	{
		if (sizeof($this->_modules[$position]) > 0) {
			foreach ($this->_modules[$position] as $module) {

				print $module['content'];
			}
		}
	}

	public function getItemSlug()
	{
		return $this->_itemSlug;
	}

	public function showPageContent()
	{
		print $this->_pageContent;
	}

	public function _parseInput()
	{
		$this->_pageType = getInput("pageType");

		if ($this->_pageType == 'item') {
			$this->_itemSlug = getInput("item");
		}

		for ($i = 1, $j = 1; $i <= MAX_LEVEL; $i++) {
			$level = getInput("Level$i", '');
			// && !eregi("^trang-([0-9]+)$", $level)
			if ($level != '') {
				$this->_levels[$j] = $level;

				$j++;
			}
		}


		$this->_lastLevel = $j == 1 ? 0 : $j;
	}

	public function getLastLevelNumber()
	{
		return $this->_lastLevel;
	}

	public function getLastLevel()
	{
		return $this->_levels[$this->_lastLevel];
	}

	public function executePage()
	{
		$p = explode('.', $this->_currentPage);

		$pageName = $p[sizeof($p) - 1];

		$pageClass = $pageName . 'Controller';

		$pagePath = '';

		for ($i = 0; $i < sizeof($p) - 1; $i++)
			$pagePath .= $p[$i] . DS;


		try {

			importPage($pagePath, $pageName);
		} catch (ImportPageException $e) {
			throw $e;
			return;
		}

		if (class_exists($pageClass)) {

			ob_start();

			$pageObj = new $pageClass();

			$pageObj->setPath($pagePath);

			$pageObj->setView($pageName);

			$pageObj->setName($pageName);

			$pageObj->execute();

			$this->_pageContent = ob_get_clean();
		} else {
			throw new ExecutePageException("Class $pageClass is not exist!", $pageName);
		}
	}

	public function execute()
	{

		$pageType = getInput('pageType');

		if ($this->_lastLevel == 0) {
			$this->_currentPage = $this->_defaultPage;
		} else {

			if (isset($this->_pages[$this->_levels[1]])) {

				if ($pageType != '') {
					if (is_array($this->_pages[$this->_levels[1]]) && isset($this->_pages[$this->_levels[1]][$pageType])) {

						$this->_currentPage = $this->_pages[$this->_levels[1]][$pageType];
					} else {

						$this->_currentPage = $this->_pages[$this->_levels[1]];
					}
				} else {

					$this->_currentPage = $this->_pages[$this->_levels[1]];
				}
			}
		}

		try {
			if ($this->_execute) {

				$this->executePage();
			}
		} catch (ExecutePageException $e) {
			$e->processException();
		} catch (ImportPageException $e) {
			$e->processException();
		}

		try {
			$this->executeModule();
		} catch (ExecuteModuleException $e) {
			$e->processException();
		} catch (ImportModuleException $e) {
			$e->processException();
		}

		if ($this->_message != null) {
			SessionMessage::set($this->_message[0], $this->_message[1]);
		}

		if ($this->_redirect != null) {
			$this->redirect();
			return;
		}

		$this->_show();
	}

	public function redirect()
	{
		if ($this->_redirect !== null) {
			$this->_redirect = $this->_redirect === '/' ? '' : $this->_redirect;

			$baseUrl = defined('ADMINCP') ? ADMINCP_URL : BASE_URL;

			if (strpos($this->_redirect, 'http://') !== 0 && strpos($this->_redirect, 'https://') !== 0) {
				$this->_redirect = rtrim($baseUrl, '/') . '/' . ltrim($this->_redirect, '/');
			}

			if (!headers_sent()) {
				header('Location: ' . $this->_redirect);
				exit;
			}

			echo "<script>location.href='" . addslashes($this->_redirect) . "';</script>";
		}
	}

	public function setMessage($message)
	{
		$this->_message = $message;
	}

	public function setRedirect($redirect, $message = '')
	{
		$this->_redirect = $redirect;

		if ($message != '') {
			$this->_message = $message;
		}
	}

	public function getCurrentSEOUrl()
	{
		if ($this->_currentSEOUrl != null) {
			return $this->_currentSEOUrl;
		} else {
			$this->_currentSEOUrl = Url::getSEOUrl($this->_levels);

			return $this->_currentSEOUrl;
		}
	}

	public function getReferrerUrl()
	{
		return $_SERVER['HTTP_REFERER'];
	}

	public function enableAjax()
	{
		$this->_ajax = true;
	}

	public function disableAjax()
	{
		$this->_ajax = false;
	}


	private function _show()
	{

		ob_clean();

		if (substr_count($_SERVER['HTTP_ACCEPT_ENCODING'], 'gzip')) {
			ob_start('ob_gzhandler');
		} else {
			ob_start();
		}

		try {
			if ($this->_ajax) {
				$this->_templateFile = 'ajax';
			}

			importTemplate($this->_template, $this->_templateFile);
		} catch (ImportTemplateException $e) {
			$e->processException();
		}

		ob_end_flush();
	}
}
