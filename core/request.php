<?php

class Request
{
    /**
     * GET
     */
    public static function get($key = null)
    {
        if ($key === null) {

            return $_GET;

        }

        return $_GET[$key] ?? null;
    }

    /**
     * POST
     */
    public static function post($key = null)
    {
        if ($key === null) {

            return $_POST;

        }

        return $_POST[$key] ?? null;
    }

    /**
     * REQUEST METHOD
     */
    public static function method()
    {
        return $_SERVER['REQUEST_METHOD'];
    }

    /**
     * IS POST
     */
    public static function isPost()
    {
        return self::method() === 'POST';
    }

    /**
     * IS GET
     */
    public static function isGet()
    {
        return self::method() === 'GET';
    }
}