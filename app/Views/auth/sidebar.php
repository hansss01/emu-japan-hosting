<?php
/**
 * Auth Sidebar Component
 * File: app/Views/auth/sidebar.php
 * Bagian kiri yang berisi logo dan slogan, digunakan bersama oleh halaman Login dan Register.
 */

// Load App Settings jika belum dimuat
if (!isset($appSettings)) {
    $settingsFile = ROOT_PATH . '/config/app_settings.php';
    $appSettings  = file_exists($settingsFile) ? require $settingsFile : [];
}

$siteName = $appSettings['general']['app_name'] ?? (defined('APP_NAME') ? APP_NAME : 'EMU Japan');
$siteLogo = $appSettings['general']['app_logo'] ?? 'uploads/settings/logo_1786542072.png';
$baseUrl  = rtrim(BASE_URL, '/');

// Resolusi URL Logo Dinamis dari Uploads/Settings
$cleanLogoPath  = ltrim(str_replace('public/', '', $siteLogo), '/');
$dynamicLogoUrl = $baseUrl . '/public/' . $cleanLogoPath;
?>

<!-- Bagian Kiri: Brand/Slogan -->
<div class="col-12 col-lg-6 auth-brand d-none d-lg-flex flex-column justify-content-center align-items-center text-center p-5 position-relative overflow-hidden min-vh-100" style="background-color: var(--emu-red, #7D0802);">
    
    <!-- Dekorasi Teks Jepang di Background -->
    <div class="brand-decor position-absolute top-50 start-50 translate-middle pointer-events-none user-select-none" 
         style="opacity: 0.08; font-size: 14rem; font-weight: 900; color: var(--emu-white, #ffffff); white-space: nowrap; z-index: 0;">
        日本語
    </div>

    <!-- Konten Utama Sidebar -->
    <div class="brand-content position-relative z-1 d-flex flex-column align-items-center justify-content-center my-auto">
        
        <!-- Logo EMU Dinamis -->
        <div class="logo-wrapper mb-4 d-flex align-items-center justify-content-center">
            <img src="<?= $dynamicLogoUrl ?>" 
                 class="brand-logo bg-white p-3 rounded-circle shadow-lg" 
                 style="width: 120px; height: 120px; object-fit: contain;" 
                 alt="<?= htmlspecialchars($siteName, ENT_QUOTES, 'UTF-8') ?> Logo"
                 onerror="this.src='<?= $baseUrl ?>/public/uploads/settings/logo_1786542072.png'">
        </div>
        
        <!-- Judul dan Slogan -->
        <h1 class="text-white fw-bold mb-3 display-5 tracking-tight"><?= htmlspecialchars($siteName, ENT_QUOTES, 'UTF-8') ?></h1>
        <p class="text-white-50 fs-5 mb-0 lh-base" style="max-width: 420px;">
            Belajar Bahasa Jepang lebih mudah, <br class="d-none d-md-inline">
            lebih terstruktur, lebih menyenangkan.
        </p>

    </div>

</div>