<?php

namespace Core;

/**
 * Kompatibilitas fungsi string untuk server hosting dengan PHP versi lama (< 8.0)
 */
if (!function_exists('str_contains')) {
    function str_contains(string $haystack, string $needle): bool {
        return $needle !== '' && mb_strpos($haystack, $needle) !== false;
    }
}

if (!function_exists('str_istr')) {
    function str_istr(string $haystack, string $needle): bool {
        return str_contains(mb_strtolower($haystack), mb_strtolower($needle));
    }
}

/**
 * EMU Japan - Hybrid Router
 * Mendukung panggilan static Router::get(), instance $router->get(),
 * Controller MVC, Closure, dan Fallback file legacy pages/
 */
class Router
{
    private static array $routes = [
        'GET'  => [],
        'POST' => []
    ];

    /**
     * Register Route GET (Static / Non-Static)
     */
    public static function get(string $uri, $handler): void
    {
        self::addRoute('GET', $uri, $handler);
    }

    /**
     * Register Route POST (Static / Non-Static)
     */
    public static function post(string $uri, $handler): void
    {
        self::addRoute('POST', $uri, $handler);
    }

    private static function addRoute(string $method, string $uri, $handler): void
    {
        $cleanUri = '/' . trim($uri, '/');
        self::$routes[$method][$cleanUri] = $handler;
    }

    /**
     * Normalisasi URI: Menghapus subfolder lokal (misal: /emu-japan-hosting)
     */
    private function normalizeUri(string $uri): string
    {
        $pathOnly = parse_url($uri, PHP_URL_PATH) ?? $uri;

        // Otomatis deteksi & potong subfolder script jika berjalan di localhost
        $scriptDir = dirname($_SERVER['SCRIPT_NAME'] ?? '');
        if ($scriptDir !== '/' && $scriptDir !== '\\' && str_istr($pathOnly, $scriptDir)) {
            $pathOnly = substr($pathOnly, strlen($scriptDir));
        }

        $clean = '/' . trim($pathOnly, '/');
        return $clean;
    }

    /**
     * Eksekusi Route Berdasarkan Method & URI dari App.php
     */
    public function dispatch(string $method, string $uri): void
    {
        $routes   = self::$routes[$method] ?? [];
        $cleanUri = $this->normalizeUri($uri);

        // 1. MATCHING RUTE STATIS (Termasuk Root "/")
        if (isset($routes[$cleanUri])) {
            self::executeHandler($routes[$cleanUri], []);
            return;
        }

        // 2. MATCHING RUTE DINAMIS ({id}, {slug}, dll)
        foreach ($routes as $route => $handler) {
            $pattern = preg_replace('#\{([a-zA-Z0-9_]+)\}#', '([^/]+)', $route);
            $pattern = '#^' . $pattern . '$#';

            if (preg_match($pattern, $cleanUri, $matches)) {
                array_shift($matches);

                preg_match_all('/\{([a-zA-Z0-9_]+)\}/', $route, $keys);

                $params = [];
                foreach ($keys[1] as $i => $key) {
                    $params[$key] = $matches[$i] ?? null;
                }

                // Inject ke $_GET agar file legacy di pages/ tetap bisa baca parameter URL
                $_GET['route_params'] = $params;
                foreach ($params as $k => $v) {
                    $_GET[$k] = $v;
                }

                self::executeHandler($handler, $params);
                return;
            }
        }

        self::error404();
    }

    /**
     * Handlers Executor (Closure / Controller Array / Controller String / Legacy Pages File)
     */
    private static function executeHandler($handler, array $params = []): void
    {
        // A. Closure Function
        if (is_callable($handler)) {
            call_user_func_array($handler, array_values($params));
            return;
        }

        // B. Array Controller: [CharacterController::class, 'hiragana']
        if (is_array($handler)) {
            [$controllerName, $methodName] = $handler;
            self::invokeController($controllerName, $methodName, $params);
            return;
        }

        // C. String Controller: "CharacterController@hiragana"
        if (is_string($handler) && str_contains($handler, '@')) {
            [$controllerName, $methodName] = explode('@', $handler);
            self::invokeController($controllerName, $methodName, $params);
            return;
        }

        // D. FALLBACK LEGACY: File PHP biasa ("pages/materials/show.php")
        if (is_string($handler)) {
            $rootPath = defined('ROOT_PATH') ? ROOT_PATH : dirname(__DIR__);
            $fullPath = $rootPath . '/' . ltrim($handler, '/');

            if (file_exists($fullPath)) {
                extract($params);
                require $fullPath;
                return;
            }
        }

        die("<b>Error Router:</b> Handler rute tidak valid atau file tidak ditemukan.");
    }

    /**
     * Method untuk Memanggil Controller
     */
    private static function invokeController(string $controllerName, string $methodName, array $params = []): void
    {
        if (!class_exists($controllerName)) {
            $namespacedClass = "App\\Controllers\\" . $controllerName;
            if (class_exists($namespacedClass)) {
                $controllerName = $namespacedClass;
            }
        }

        if (class_exists($controllerName)) {
            $controller = new $controllerName();
            if (method_exists($controller, $methodName)) {
                call_user_func_array([$controller, $methodName], array_values($params));
                return;
            }
            die("<b>Error Router:</b> Method <code>{$methodName}</code> tidak ditemukan di <code>{$controllerName}</code>.");
        }

        die("<b>Error Router:</b> Class Controller <code>{$controllerName}</code> tidak ditemukan.");
    }

    /**
     * Redirect Helper
     */
    public static function redirect(string $url): void
    {
        $target = (str_contains($url, '://')) ? $url : BASE_URL . ltrim($url, '/');
        header('Location: ' . $target);
        exit;
    }

    /**
     * Error 404
     */
    public static function error404(): void
    {
        http_response_code(404);
        $rootPath  = defined('ROOT_PATH') ? ROOT_PATH : dirname(__DIR__);
        $errorFile = $rootPath . '/app/Views/errors/404.php';
        $legacyFile= $rootPath . '/includes/templates/errors/404.php';

        if (file_exists($errorFile)) {
            require_once $errorFile;
        } elseif (file_exists($legacyFile)) {
            require_once $legacyFile;
        } else {
            echo "<h1 style='text-align:center; padding-top:50px;'>404 - Halaman Tidak Ditemukan</h1>";
        }
        exit;
    }
}