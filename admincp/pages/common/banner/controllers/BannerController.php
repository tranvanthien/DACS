<?php

/**
 * @author dinhhien
 * @copyright 2011
 */
class BannerController extends PageController
{
    public function BannerController()
    {
        global $page;

        parent::__construct();

        $this->setDefaultTask('showForm');
        $this->registerTask('save', 'save');
    }


    public function showForm()
    {
        $this->setView('Banner');
    }

    public function save()
    {

    }
}

?>