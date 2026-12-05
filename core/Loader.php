<?php

class Loader
{
    /**
     * Load Template
     */
    public static function template(string $file)
    {
        include template($file);
    }

    /**
     * Load Component
     */
    public static function component(string $file)
    {
        include component($file);
    }

    /**
     * Load Data
     */
    public static function data(string $file)
    {
        include data($file);
    }

    /**
     * Load Layout
     */
    public static function layout(string $file)
    {
        include layout($file);
    }
}