<?php

class View
{
    public static function render(string $template, array $data = [])
    {
        extract($data);



        include template($template . '.php');
    }
}