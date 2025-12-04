<?php

/**
 * Fallback view to prevent missing-view exceptions when
 * controller tasks do not explicitly set another view.
 */
class NewsView extends View
{
    public function NewsView()
    {
    }

    public function run()
    {
        // Keep default template name ("news") so the lightweight
        // placeholder template can be rendered without errors.
    }
}

?>

