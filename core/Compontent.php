<?php

class Component
{
    /**
     * Render Component
     */
    public static function render($component, $data = [])
    {
        extract($data);

        $file = ROOT_PATH . '/includes/components/' . $component;

        if (file_exists($file)) {

            include $file;

            return;
        }

        include ROOT_PATH . '/includes/templates/error.php';
    }
}