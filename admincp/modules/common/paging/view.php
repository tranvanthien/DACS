<?php

/**
 * @author 
 * @copyright 2011
 */
class PagingView extends View
{
	private $_firstButtonEnable = true;
	private $_lastButtonEnable = true;
	private $_prevButtonEnable = true;
	private $_nextButtonEnable = true;
	private $_prevDotButtonEnable = false;
	private $_nextDotButtonEnable = false;
	private $_start;
	private $_end;
	private $_visible = true;
	private $_totalPage;
	private $_totalItem;
	private $_pageUrl;
	private $_pageSize;
	private $_currentPage;
	private $_maxPageNavigation = 10;
	
	private $_firstPage = 1;
	private $_prevPage;
	private $_nextPage;
	private $_prevDotPage;
	private $_nextDotPage;
	private $_lastPage;
	
	public function PagingView()
	{

	}
	
	public function getParameter()
	{
		global $page;
		
		$this->_currentPage = $page->getParameter('currentPage');
		$this->_totalItem = $page->getParameter('totalItem');
		$this->_pageSize = $page->getParameter('pageSize');
		$this->_pageUrl = $page->getParameter('pageUrl');
			
	}
	
	public function setData()
	{		
		$this->assignData('firstPage', $this->setPageNumberToUrl($this->_firstPage));
		$this->assignData('prevPage', $this->setPageNumberToUrl($this->_prevPage));
		$this->assignData('nextPage', $this->setPageNumberToUrl($this->_nextPage));
		$this->assignData('lastPage', $this->setPageNumberToUrl($this->_lastPage));
		$this->assignData('prevDotPage', $this->setPageNumberToUrl($this->_prevDotPage));
		$this->assignData('nextDotPage', $this->setPageNumberToUrl($this->_nextDotPage));
		
		$this->assignData('firstButtonEnable', $this->_firstButtonEnable);
		$this->assignData('prevButtonEnable', $this->_prevButtonEnable);
		$this->assignData('prevDotButtonEnable', $this->_prevDotButtonEnable);
		$this->assignData('nextButtonEnable', $this->_nextButtonEnable);
		$this->assignData('nextDotButtonEnable', $this->_nextDotButtonEnable);
		$this->assignData('lastButtonEnable', $this->_lastButtonEnable);
		
		$this->assignData('visible', $this->_visible);
		$this->assignData('currentPage', $this->_currentPage);
		$this->assignData('start', $this->_start);
		$this->assignData('end', $this->_end);
		
		$this->assignData('pageUrl', $this->_pageUrl);
	}
	
	public function setPageNumberToUrl($page)
	{
		return $this->_pageUrl."trang-$page/";
	}
	
	public function run()
	{
		$this->getParameter();
		
	    if($this->_totalItem == 0 || $this->_pageSize == 0) return;
	
		
		$this->_totalPage = ceil($this->_totalItem / $this->_pageSize);
		
		if($this->_currentPage <= 0 || $this->_currentPage > $this->_totalPage || $this->_totalPage == 0 || $this->_totalPage == 1)
		{
			$this->_visible = false;
		}
		else
		{
			if($this->_currentPage == 1)
			{
				$this->_firstButtonEnable = false;
				$this->_prevButtonEnable = false;
			}
			else
			{
				$this->_prevPage = $this->_currentPage - 1;
			}
			
			if($this->_currentPage == $this->_totalPage)
			{
				$this->_nextButtonEnable = false;
				$this->_lastButtonEnable = false;
			}
			else
			{
				$this->_nextPage = $this->_currentPage +1;
				$this->_lastPage = $this->_totalPage;
			}
			
			
			if($this->_currentPage - $this->_maxPageNavigation < 0)
			{
				$this->_start = 1;
			}
			else
			{
				$this->_start = $this->_currentPage - floor($this->_maxPageNavigation/2);
			}
			
			if($this->_totalPage > $this->_start + $this->_maxPageNavigation - 1)
			{
				$this->_end = $this->_start + $this->_maxPageNavigation - 1;
			}
			else
			{
				$this->_end = $this->_totalPage;
			}
			
			if($this->_end - $this->_start < $this->_maxPageNavigation)
			{
				$this->_start = $this->_end - $this->_maxPageNavigation + 1;
				
				if($this->_start < 1)
				{
					$this->_start = 1;
				} 
			}
		}
		
		$this->setData();
	}
}
	
?>