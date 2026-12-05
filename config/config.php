<?php
/**
 * ============================================================
 * EMU Japan Web
 * File        : config.php
 * Deskripsi   : Konfigurasi utama aplikasi (Temporary Debug Mode for Deployment)
 * Author      : Raihan
 * ============================================================
 */

date_default_timezone_set('Asia/Jakarta');

// ============================================================
// URL & Path Dasar (Auto-Detect Environment Dinamis)
// ============================================================
if (!defined('BASE_URL')) {
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';

    // Cek apakah server berjalan di lokal (localhost / 127.0.0.1)
    if (strpos($host, 'localhost') !== false || strpos($host, '127.0.0.1') !== false) {
        // LOKAL: Paksa pakai HTTP (bukan HTTPS)
        define('BASE_URL', 'http://' . $host . '/emu-japan-hosting/');
    } else {
        // HOSTING: Gunakan HTTPS
        define('BASE_URL', 'https://emu-japan.online/');
    }
}

if (!defined('APP_PATH')) {
    define('APP_PATH', dirname(__DIR__));
}

// ============================================================
// Load Dynamic App Settings (Mencegah Kebocoran Variabel Global)
// ============================================================
$getAppSettings = function () {
    $file = __DIR__ . '/app_settings.php';
    if (file_exists($file)) {
        $data = include $file;
        if (is_array($data)) {
            return $data;
        }
    }
    return [];
};

$runtimeSettings = $getAppSettings();

// ============================================================
// Informasi Aplikasi (Otomatis Dinamis dari Admin Settings)
// ============================================================
if (!defined('APP_NAME')) {
    define('APP_NAME', $runtimeSettings['general']['app_name'] ?? 'EMU Japan');
}
if (!defined('APP_VERSION')) {
    define('APP_VERSION', $runtimeSettings['system']['app_version'] ?? '1.0.0');
}
if (!defined('APP_AUTHOR')) {
    define('APP_AUTHOR', 'LearnWith.Emu');
}
if (!defined('APP_DESCRIPTION')) {
    define('APP_DESCRIPTION', $runtimeSettings['general']['app_description'] ?? 'Website Pembelajaran Bahasa Jepang Dasar');
}
if (!defined('APP_LOGO')) {
    define('APP_LOGO', $runtimeSettings['general']['app_logo'] ?? 'uploads/settings/logo.png');
}
if (!defined('APP_FAVICON')) {
    define('APP_FAVICON', $runtimeSettings['general']['app_favicon'] ?? 'uploads/settings/favicon.ico');
}
if (!defined('MAINTENANCE_MODE')) {
    define('MAINTENANCE_MODE', (int) ($runtimeSettings['system']['maintenance_mode'] ?? 0));
}

// ============================================================
// Folder Upload
// ============================================================
// Path URL Publik
define('UPLOAD_PATH', 'uploads/');
define('PROFILE_PATH', 'uploads/profile/');
define('MATERIAL_PATH', 'uploads/materials/');
define('VOCABULARY_PATH', 'uploads/vocabulary/');
define('FLASHCARD_PATH', 'uploads/flashcard/');

// Absolute File-System Path (Di dalam folder public/uploads/)
define('ABS_UPLOAD_PATH', APP_PATH . '/public/uploads/');

// ============================================================
// Pengaturan Default & Debug (SANGAT PENTING: DEBUGGING SEMENTARA)
// ============================================================
define('DEFAULT_LANGUAGE', 'id');
define('DEFAULT_LEVEL', $runtimeSettings['learning']['default_level_id'] ?? 'N5');
define('ITEMS_PER_PAGE', 10);

// Paksa aktifkan laporan error lengkap di hosting
define('APP_DEBUG', true);

error_reporting(E_ALL);
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');

// ============================================================
// Google OAuth Configuration
// ============================================================
if (!defined('GOOGLE_CLIENT_ID')) {
    define('GOOGLE_CLIENT_ID', $runtimeSettings['google']['client_id'] ?? '');
}
if (!defined('GOOGLE_CLIENT_SECRET')) {
    define('GOOGLE_CLIENT_SECRET', $runtimeSettings['google']['client_secret'] ?? '');
}

// ============================================================
// Google OAuth Redirect URI Fix (Pasti Akurat)
// ============================================================
if (!defined('GOOGLE_REDIRECT_URI')) {
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    if (strpos($host, 'localhost') !== false || strpos($host, '127.0.0.1') !== false) {
        define('GOOGLE_REDIRECT_URI', 'http://' . $host . '/emu-japan-hosting/google-callback');
    } else {
        define('GOOGLE_REDIRECT_URI', 'https://emu-japan.online/google-callback');
    }
}