<?php

namespace Core;

class App
{
    protected Router $router;

    public function __construct()
    {
        $this->router = new Router();
    }

    public function run(): void
    {
        // 1. Load File Routing
        $routesFile = ROOT_PATH . '/routes/web.php';
        if (!file_exists($routesFile)) {
            // Fallback jika file routes.php lama masih di root
            $routesFile = ROOT_PATH . '/routes.php';
        }

        if (file_exists($routesFile)) {
            $router = $this->router;
            require_once $routesFile;
        }

        // 2. Ambil URI Bersih
        $uri = $this->parseUri();
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

        // 3. Dispatch Ke Controller
        $this->router->dispatch($method, $uri);
    }

    private function parseUri(): string
    {
        $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
        
        // Handling BASE_URL jika aplikasi dijalankan di sub-folder (misal /emu-japan/)
        if (defined('BASE_URL')) {
            $basePath = parse_url(BASE_URL, PHP_URL_PATH);
            if ($basePath && $basePath !== '/' && strpos($uri, $basePath) === 0) {
                $uri = substr($uri, strlen($basePath));
            }
        }

        return '/' . trim($uri, '/');
    }
}