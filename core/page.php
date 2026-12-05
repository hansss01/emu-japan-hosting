<?php

class Page
{
    public static function render(array $config = [])
    {
        $pageTitle = $config['title'] ?? 'EMU Japan';

        if (!empty($config['data'])) {

            extract($config['data']);

        }

        Template::render($config['template'], get_defined_vars());
    }
}