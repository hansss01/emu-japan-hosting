<?php

namespace Core;

/**
 * Polyfill pendukung untuk kompatibilitas fungsi PHP 8 
 * jika server hosting masih menggunakan PHP versi 7.x
 */
if (!function_exists('str_starts_with')) {
    function str_starts_with(string $haystack, string $needle): bool {
        return $needle !== '' && strncmp($haystack, $needle, strlen($needle)) === 0;
    }
}

class Autoloader
{
    public static function register(): void
    {
        spl_autoload_register(function ($class) {

            // =====================================================
            // Core Namespace
            // =====================================================
            if (str_starts_with($class, 'Core\\')) {

                $relativeClass = substr($class, strlen('Core\\'));

                $file = defined('ROOT_PATH') 
                    ? ROOT_PATH . '/core/' . str_replace('\\', '/', $relativeClass) . '.php'
                    : __DIR__ . '/../core/' . str_replace('\\', '/', $relativeClass) . '.php';

                if (file_exists($file)) {
                    require_once $file;
                    return;
                }
            }

            // =====================================================
            // App Namespace
            // =====================================================
            if (str_starts_with($class, 'App\\')) {

                $relativeClass = substr($class, strlen('App\\'));

                $file = defined('ROOT_PATH') 
                    ? ROOT_PATH . '/app/' . str_replace('\\', '/', $relativeClass) . '.php'
                    : __DIR__ . '/../app/' . str_replace('\\', '/', $relativeClass) . '.php';

                if (file_exists($file)) {
                    require_once $file;
                    return;
                }
            }
        });
    }
}