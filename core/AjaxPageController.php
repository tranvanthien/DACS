<?php

/**
 * @author dinhhien
 * @copyright 2011
 */

class AjaxPageController extends PageController
{
    public function AjaxPageController()
    {
        global $page;
        
        parent::__construct();
        
        $page->enableAjax();
    }
}

?>