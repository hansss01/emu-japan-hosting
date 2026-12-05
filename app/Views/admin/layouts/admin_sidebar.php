<?php
/**
 * View: Sidebar Admin Panel - EMU Japan
 * File: app/Views/admin/partials/sidebar.php
 */

// Fallback aman jika fungsi isActiveMenu belum terdefinisi di Helper global
if (!function_exists('isActiveMenu')) {
    function isActiveMenu($path, $current) {
        return (strpos($current, $path) !== false) ? 'active' : '';
    }
}

// 1. Load Dynamic App Settings (Logo & Nama Website)
if (!isset($appSettings)) {
    $settingsFile = defined('ROOT_PATH') ? ROOT_PATH . '/config/app_settings.php' : dirname(__DIR__, 3) . '/config/app_settings.php';
    $appSettings  = file_exists($settingsFile) ? require $settingsFile : [];
}

$siteName = $appSettings['general']['app_name'] ?? (defined('APP_NAME') ? APP_NAME : 'EMU Japan');
$siteLogo = $appSettings['general']['app_logo'] ?? 'uploads/settings/logo.png';
$baseUrl  = rtrim(BASE_URL, '/');

// Resolusi URL Gambar Logo
$cleanLogoPath  = ltrim(str_replace('public/', '', $siteLogo), '/');
$dynamicLogoUrl = $baseUrl . '/public/' . $cleanLogoPath . '?v=' . time();

$currentPath = trim($_SERVER['REQUEST_URI'] ?? '', '/');
?>

<aside class="admin-sidebar" id="adminSidebar">
    
    <!-- BRAND / LOGO AREA DINAMIS -->
    <div class="sidebar-brand d-flex align-items-center gap-2 px-3 py-3 border-bottom">
        <?php if (!empty($siteLogo)): ?>
            <img src="<?= $dynamicLogoUrl ?>" 
                 alt="Logo" 
                 width="32" 
                 height="32" 
                 class="brand-logo-img object-fit-contain rounded-1">
        <?php else: ?>
            <div class="brand-icon bg-primary text-white fw-bold rounded-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; font-size: 0.85rem;">
                <?= strtoupper(substr($siteName, 0, 2)) ?>
            </div>
        <?php endif; ?>

        <div class="brand-text d-flex flex-column lh-sm overflow-hidden">
            <strong class="text-white text-truncate fs-6 fw-bold"><?= htmlspecialchars(strtoupper($siteName), ENT_QUOTES, 'UTF-8') ?></strong>
            <span class="text-muted fs-xs">Admin Panel</span>
        </div>
    </div>

    <nav class="sidebar-nav" aria-label="Admin navigation">

        <!-- SECTION: MAIN -->
        <div class="nav-section-title">Main</div>
        <a href="<?= BASE_URL ?>admin/dashboard"
           class="nav-link <?= (strpos($currentPath, 'admin/dashboard') !== false || $currentPath === 'admin') ? 'active' : '' ?>">
            <i class="bi bi-speedometer2" aria-hidden="true"></i>
            <span>Dashboard</span>
        </a>

        <a href="<?= BASE_URL ?>admin/analytics"
           class="nav-link <?= isActiveMenu('admin/analytics', $currentPath) ?>">
            <i class="bi bi-bar-chart" aria-hidden="true"></i>
            <span>Analytics</span>
        </a>

        <!-- SECTION: MANAGEMENT -->
        <div class="nav-section-title">Management</div>
        <a href="<?= BASE_URL ?>admin/users"
           class="nav-link <?= isActiveMenu('admin/users', $currentPath) ?>">
            <i class="bi bi-people" aria-hidden="true"></i>
            <span>Users</span>
        </a>

        <!-- SECTION: LEARNING CONTENT -->
        <div class="nav-section-title">Learning Content</div>
        
        <!-- 1. Materi Pembelajaran -->
        <a href="<?= BASE_URL ?>admin/materials"
           class="nav-link <?= isActiveMenu('admin/materials', $currentPath) ?>">
            <i class="bi bi-journal-text" aria-hidden="true"></i>
            <span>Materi Pembelajaran</span>
        </a>

        <!-- 2. Kuis & Soal -->
        <a href="<?= BASE_URL ?>admin/quizzes"
           class="nav-link <?= (isActiveMenu('admin/quizzes', $currentPath) || isActiveMenu('admin/quiz-categories', $currentPath)) ? 'active' : '' ?>">
            <i class="bi bi-patch-question" aria-hidden="true"></i>
            <span>Kuis & Soal</span>
        </a>

        <!-- 3. Kamus Kosakata -->
        <a href="<?= BASE_URL ?>admin/dictionary"
           class="nav-link <?= (isActiveMenu('admin/dictionary', $currentPath) || isActiveMenu('admin/vocabulary', $currentPath)) ? 'active' : '' ?>">
            <i class="bi bi-book" aria-hidden="true"></i>
            <span>Kamus Kosakata</span>
        </a>

        <!-- 4. Flashcards Kanji -->
        <a href="<?= BASE_URL ?>admin/flashcards"
           class="nav-link <?= isActiveMenu('admin/flashcards', $currentPath) ?>">
            <i class="bi bi-card-heading" aria-hidden="true"></i>
            <span>Flashcards</span>
        </a>

        <!-- 5. Panduan How-To -->
        <a href="<?= BASE_URL ?>admin/howto"
           class="nav-link <?= (isActiveMenu('admin/howto', $currentPath) || isActiveMenu('admin/how-to', $currentPath)) ? 'active' : '' ?>">
            <i class="bi bi-compass" aria-hidden="true"></i>
            <span>Panduan (How-To)</span>
        </a>

        <!-- 6. Percakapan (Kaiwa) -->
        <a href="<?= BASE_URL ?>admin/conversations"
           class="nav-link <?= (isActiveMenu('admin/conversations', $currentPath) || isActiveMenu('admin/kaiwa', $currentPath)) ? 'active' : '' ?>">
            <i class="bi bi-chat-dots" aria-hidden="true"></i>
            <span>Percakapan </span>
        </a>

        <!-- 7. Artikel & Berita -->
        <a href="<?= BASE_URL ?>admin/articles"
           class="nav-link <?= (isActiveMenu('admin/articles', $currentPath) || isActiveMenu('admin/blog', $currentPath)) ? 'active' : '' ?>">
            <i class="bi bi-newspaper" aria-hidden="true"></i>
            <span>Artikel</span>
        </a>

        <!-- SECTION: SYSTEM -->
        <div class="nav-section-title">System</div>
        <a href="<?= BASE_URL ?>admin/settings"
           class="nav-link <?= isActiveMenu('admin/settings', $currentPath) ?>">
            <i class="bi bi-gear" aria-hidden="true"></i>
            <span>Settings</span>
        </a>

        <div class="nav-divider"></div>
        <a href="<?= BASE_URL ?>logout"
           class="nav-link nav-link-logout">
            <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
            <span>Logout</span>
        </a>

    </nav>
</aside>