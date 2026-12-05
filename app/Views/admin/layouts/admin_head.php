<?php
/**
 * View: Head Admin Panel (Global Core Header)
 * File: app/Views/admin/partials/head.php
 */

// Load Settings Dinamis
if (!isset($appSettings)) {
    $settingsFile = ROOT_PATH . '/config/app_settings.php';
    $appSettings  = file_exists($settingsFile) ? require $settingsFile : [];
}

$siteName    = $appSettings['general']['app_name'] ?? (defined('APP_NAME') ? APP_NAME : 'EMU Japan');
$siteFavicon = $appSettings['general']['app_favicon'] ?? 'uploads/settings/favicon.ico';
$baseUrl     = rtrim(BASE_URL, '/');

// Resolusi URL Favicon Dinamis untuk Admin
$cleanFaviconPath = ltrim(str_replace('public/', '', $siteFavicon), '/');
$dynamicFaviconUrl = $baseUrl . '/public/' . $cleanFaviconPath . '?v=' . time();

// Judul Halaman Dinamis
$titleText = isset($pageTitle) 
    ? htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') 
    : (isset($title) ? htmlspecialchars($title, ENT_QUOTES, 'UTF-8') . ' - ' . htmlspecialchars($siteName, ENT_QUOTES, 'UTF-8') . ' Admin' : 'Admin Panel - ' . htmlspecialchars($siteName, ENT_QUOTES, 'UTF-8'));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $titleText ?></title>

    <!-- Dynamic Favicon dari Settings Admin -->
    <link rel="shortcut icon" href="<?= $dynamicFaviconUrl ?>" type="image/x-icon">
    <link rel="icon" href="<?= $dynamicFaviconUrl ?>" type="image/x-icon">

    <!-- Font: Montserrat -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <?php 
    // Cache Buster version universal
    $v = time(); 
    ?>

    <!-- ========================================================= -->
    <!-- 1. GLOBAL ADMIN CORE CSS (PASTI DILOAD DI SEMUA HALAMAN)  -->
    <!-- ========================================================= -->
    <link rel="stylesheet" href="<?= BASE_URL ?>public/assets/css/admin/admin-core.css?v=<?= $v ?>">
    <link rel="stylesheet" href="<?= BASE_URL ?>public/assets/css/admin/admin-layout.css?v=<?= $v ?>">
    <link rel="stylesheet" href="<?= BASE_URL ?>public/assets/css/admin/admin-header.css?v=<?= $v ?>">
    <link rel="stylesheet" href="<?= BASE_URL ?>public/assets/css/admin/admin-sidebar.css?v=<?= $v ?>">
    <link rel="stylesheet" href="<?= BASE_URL ?>public/assets/css/admin/admin-components.css?v=<?= $v ?>">

    <!-- ========================================================= -->
    <!-- 2. PAGE SPECIFIC CSS (DINAMIS DARI CONTROLLER)           -->
    <!-- ========================================================= -->
    <?php if (!empty($styles) && is_array($styles)): ?>
        <?php foreach ($styles as $style): ?>
            <link rel="stylesheet" href="<?= BASE_URL ?>public/assets/<?= ltrim($style, '/') ?>">
        <?php endforeach; ?>
    <?php endif; ?>
</head>
<body>

<div class="admin-wrapper" id="adminWrapper">