<?php

class Template
{
    /**
     * Render Template
     */
    public static function render($template, $data = [])
    {
        extract($data);

        $file = ROOT_PATH . '/includes/templates/' . $template;

        if (file_exists($file)) {

            include $file;

            return;
        }

        include ROOT_PATH . '/includes/templates/error.php';
    }
}