<?php

/**
 * EMU Japan - Bootstrap File
 */

// 1. Definisi Root Path Utama
define('ROOT_PATH', __DIR__);

// 2. Load Composer Autoloader
if (file_exists(ROOT_PATH . '/vendor/autoload.php')) {
    require_once ROOT_PATH . '/vendor/autoload.php';
}

// 3. Load File Konfigurasi
$configFiles = [
    ROOT_PATH . '/app/Config/constants.php',
    ROOT_PATH . '/config/config.php',
    ROOT_PATH . '/config/app.php',
    ROOT_PATH . '/config/database.php',
    ROOT_PATH . '/config/functions.php',
];

foreach ($configFiles as $configFile) {
    if (file_exists($configFile)) {
        require_once $configFile;
    }
}

// 4. Register Autoloader Khusus Core & App
require_once ROOT_PATH . '/core/Autoloader.php';
Core\Autoloader::register();

// 5. Jalankan Session jika belum aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 6. PENGECEKAN MAINTENANCE MODE (Pastikan setelah config & session)
if (defined('MAINTENANCE_MODE') && MAINTENANCE_MODE === 1) {
    $userRole     = $_SESSION['role'] ?? '';
    $currentUri   = $_SERVER['REQUEST_URI'] ?? '';
    
    // Admin & Route Admin/Login dikecualikan dari maintenance
    $isAdminRoute = str_contains($currentUri, '/admin') || str_contains($currentUri, '/login');

    if ($userRole !== 'admin' && !$isAdminRoute) {
        http_response_code(503);
        $appName = defined('APP_NAME') ? APP_NAME : 'EMU Japan';

        echo '<!DOCTYPE html>
        <html lang="id">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Sistem Dalam Pemeliharaan - ' . htmlspecialchars($appName, ENT_QUOTES, 'UTF-8') . '</title>
            <style>
                body { display: flex; align-items: center; justify-content: center; min-height: 100vh; background: #f8f9fa; font-family: system-ui, sans-serif; text-align: center; margin: 0; padding: 1rem; }
                .m-card { background: #fff; padding: 2.5rem; border-radius: 1rem; box-shadow: 0 10px 25px rgba(0,0,0,0.05); max-width: 480px; width: 100%; border: 1px solid #e9ecef; }
                .m-icon { font-size: 3rem; margin-bottom: 1rem; display: block; }
                h1 { font-size: 1.5rem; color: #212529; margin-bottom: 0.5rem; }
                p { color: #6c757d; font-size: 0.95rem; line-height: 1.5; margin: 0; }
            </style>
        </head>
        <body>
            <div class="m-card">
                <span class="m-icon">🛠️</span>
                <h1>Website Sedang Dipelihara</h1>
                <p>Kami sedang melakukan perbaikan sistem pada <strong>' . htmlspecialchars($appName, ENT_QUOTES, 'UTF-8') . '</strong>. Silakan kembali beberapa saat lagi.</p>
            </div>
        </body>
        </html>';
        exit;
    }
}