<?php

/**
 * @author 
 * @copyright 2011
 */

class ListNewsView extends View
{
    private $_pageSize = 15;

    public function ListNewsView() {}

    public function run()
    {
        global $page;

        $currentPage = getInt('page', 1);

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


        $this->assignData('listnews', News::getNewsByCategoryPaging($categorySlug, $currentPage, $total, $this->_pageSize));

        $category = Category::getCategoryBySlug($sCategorySlug != '' ? $categorySlug[1] : $categorySlug, $sCategorySlug != '' ? 2 : 1);

        $page->concatTitle($category->Name);

        //if(sanitize_title($category->Name) == 'giao-an-dien-tu')
        //{
        //$this->setTemplateName('ListDocument');
        //}        

        $this->assignData('category', $category);

        //@Set parameters for paging
        $page->setParameter('currentPage', $currentPage);

        $page->setParameter('totalItem', $total);

        $page->setParameter('pageSize', $this->_pageSize);

        $page->setParameter('pageUrl', $page->getCurrentSEOUrl());

        $pageNav = $page->executeCustomModule('Common.Paging');

        $this->assignData('pageNav', $pageNav);
    }
}
