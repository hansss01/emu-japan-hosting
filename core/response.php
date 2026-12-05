<?php

class Response
{
    public static function redirect(string $url)
    {
        header("Location: " . url($url));
        exit;
    }

    public static function json(array $data)
    {
        header('Content-Type: application/json');

        echo json_encode($data);

        exit;
    }

    public static function back()
    {
        header("Location: " . $_SERVER['HTTP_REFERER']);

        exit;
    }

    public static function code(int $code)
    {
        http_response_code($code);
    }
}