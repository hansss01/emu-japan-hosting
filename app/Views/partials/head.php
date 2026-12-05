<?php
/**
 * Global App Settings Loader + Layout Head - EMU Japan
 * File: app/Views/partials/head.php
 */

if (!isset($appSettings)) {
    $settingsFile = ROOT_PATH . '/config/app_settings.php';
    $appSettings  = file_exists($settingsFile) ? require $settingsFile : [];
}

$siteName    = $appSettings['general']['app_name'] ?? (defined('APP_NAME') ? APP_NAME : 'EMU Japan');
$siteDesc    = $appSettings['general']['app_description'] ?? (defined('APP_DESCRIPTION') ? APP_DESCRIPTION : 'Website Pembelajaran Bahasa Jepang Dasar');
$siteFavicon = $appSettings['general']['app_favicon'] ?? 'uploads/settings/favicon.ico';
$baseUrl     = rtrim(BASE_URL, '/');

$publicUploadUrl = function (string $path) use ($baseUrl): string {
    $cleanPath = ltrim($path, '/');
    if (str_starts_with($cleanPath, 'public/')) {
        $cleanPath = substr($cleanPath, 7);
    }
    return $baseUrl . '/public/' . $cleanPath;
};

// Auto-update cache setiap kali file diubah
$assetVer = time(); 
$faviconUrl = $publicUploadUrl($siteFavicon) . '?v=' . $assetVer;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title><?= function_exists('e') ? e($pageTitle ?? $siteName) : htmlspecialchars($pageTitle ?? $siteName, ENT_QUOTES, 'UTF-8') ?></title>
    <meta name="description" content="<?= function_exists('e') ? e($siteDesc) : htmlspecialchars($siteDesc, ENT_QUOTES, 'UTF-8') ?>">

    <!-- Dynamic Favicon -->
    <link rel="shortcut icon" href="<?= $faviconUrl ?>" type="image/x-icon">
    <link rel="icon" href="<?= $faviconUrl ?>" type="image/x-icon">

    <!-- 1. VENDOR CSS (Bootstrap & Icons) -->
    <link rel="stylesheet" href="<?= asset('vendor/bootstrap/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- 2. MAIN BUNDLE CSS (Otomatis memuat variables, reset, layout, & header) -->
    <link rel="stylesheet" href="<?= asset('css/app.css') ?>?v=<?= $assetVer ?>">
<link rel="stylesheet" href="<?= asset('css/components/achievement-notification.css') ?>?v=<?= $assetVer ?>">
    <!-- 3. PAGE-SPECIFIC CSS (Hanya CSS khusus halaman tertentu jika ada) -->
    <?php if (!empty($styles)): ?>
        <?php foreach ($styles as $style): ?>
            <link rel="stylesheet" href="<?= asset($style) ?>?v=<?= $assetVer ?>">
        <?php endforeach; ?>
    <?php endif; ?>
</head>