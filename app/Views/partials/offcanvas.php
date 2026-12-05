<?php
/**
 * File: partials/offcanvas.php
 * Offcanvas Navigation Drawer (Updated Brand Theme)
 */

$cssOffcanvasPath = ROOT_PATH . '/public/assets/css/layouts/offcanvas-menu.css';
$cssVersion       = file_exists($cssOffcanvasPath) ? filemtime($cssOffcanvasPath) : time();

// Helper untuk memeriksa status URL aktif
$currentUri = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
if (!function_exists('isNavActive')) {
    function isNavActive($path, $currentUri) {
        $cleanPath = trim($path, '/');
        if ($cleanPath === '' && ($currentUri === '' || $currentUri === 'index.php')) {
            return true;
        }
        return $cleanPath !== '' && strpos($currentUri, $cleanPath) === 0;
    }
}

// Load App Settings untuk Logo & Nama Website
if (!isset($appSettings)) {
    $settingsFile = ROOT_PATH . '/config/app_settings.php';
    $appSettings  = file_exists($settingsFile) ? require $settingsFile : [];
}

$siteName = $appSettings['general']['app_name'] ?? (defined('APP_NAME') ? APP_NAME : 'EMU Japan');
$siteLogo = $appSettings['general']['app_logo'] ?? 'uploads/settings/logo.png';
$baseUrl  = rtrim(BASE_URL, '/');

// Resolusi Logo Dynamic
$cleanLogoPath  = ltrim(str_replace('public/', '', $siteLogo), '/');
$dynamicLogoUrl = $baseUrl . '/public/' . $cleanLogoPath . '?v=' . time();

$isUserLoggedIn = function_exists('isLoggedIn') ? isLoggedIn() : isset($_SESSION['user_id']);
$user           = function_exists('currentUser') ? currentUser() : [];

$userName   = htmlspecialchars($user['name'] ?? $_SESSION['name'] ?? $_SESSION['user']['name'] ?? 'User', ENT_QUOTES, 'UTF-8');
$userHandle = htmlspecialchars($user['username'] ?? $_SESSION['username'] ?? $_SESSION['user']['username'] ?? 'user', ENT_QUOTES, 'UTF-8');
$rawAvatar  = $user['avatar'] ?? $_SESSION['avatar'] ?? $_SESSION['user']['avatar'] ?? null;
$userAvatar = function_exists('get_avatar_url') ? get_avatar_url($rawAvatar) : $baseUrl . '/public/assets/images/default-avatar.png';
?>

<!-- ==========================================================
     OFFCANVAS NAVIGATION DRAWER
========================================================== -->
<div class="offcanvas offcanvas-start emu-offcanvas"
     tabindex="-1"
     id="mainMenu"
     aria-labelledby="mainMenuLabel">

    <!-- HEADER LOGO AREA -->
    <div class="offcanvas-header border-bottom px-4 py-3 d-flex align-items-center justify-content-between">
        <a href="<?= function_exists('url') ? url() : BASE_URL ?>" class="d-flex align-items-center text-decoration-none">
            <img src="<?= $dynamicLogoUrl ?>"
                 class="logo-img me-2 object-fit-contain"
                 alt="<?= htmlspecialchars($siteName, ENT_QUOTES, 'UTF-8') ?> Logo"
                 width="34"
                 height="34">
            <span class="logo-title fw-bold mb-0">
                <?= htmlspecialchars($siteName, ENT_QUOTES, 'UTF-8') ?>
            </span>
        </a>

        <button type="button"
                class="btn-close text-reset shadow-none"
                data-bs-dismiss="offcanvas"
                aria-label="Tutup Menu">
        </button>
    </div>

    <!-- BODY NAVIGATION -->
    <div class="offcanvas-body px-3 py-4 d-flex flex-column">

        <!-- NAV UTAMA: BERANDA -->
        <div class="nav-group mb-3">
            <ul class="nav-menu-list list-unstyled m-0 p-0">
                <li>
                    <a href="<?= function_exists('url') ? url() : BASE_URL ?>" class="nav-menu-link <?= isNavActive('', $currentUri) ? 'active' : '' ?>">
                        <i class="bi bi-house nav-icon"></i>
                        <span class="nav-menu-label">Beranda</span>
                    </a>
                </li>
            </ul>
        </div>

        <!-- GROUP 1: BELAJAR -->
        <div class="nav-group mb-4">
            <span class="nav-group-title text-uppercase tracking-wider micro-text fw-bold px-3 mb-2 d-block">
                Belajar
            </span>
            <ul class="nav-menu-list list-unstyled m-0 p-0">
                <li>
                    <a href="<?= function_exists('url') ? url('materials') : BASE_URL . 'materials' ?>" class="nav-menu-link <?= isNavActive('materials', $currentUri) ? 'active' : '' ?>">
                        <i class="bi bi-journal-text nav-icon"></i>
                        <span class="nav-menu-label">Materi</span>
                    </a>
                </li>
                <li>
                    <a href="<?= function_exists('url') ? url('conversation') : BASE_URL . 'conversation' ?>" class="nav-menu-link <?= isNavActive('conversation', $currentUri) ? 'active' : '' ?>">
                        <i class="bi bi-chat-quote nav-icon"></i>
                        <span class="nav-menu-label">Percakapan</span>
                    </a>
                </li>
                <li>
                    <a href="<?= function_exists('url') ? url('huruf-hiragana') : BASE_URL . 'huruf-hiragana' ?>" class="nav-menu-link <?= isNavActive('huruf-hiragana', $currentUri) ? 'active' : '' ?>">
                        <i class="bi bi-type nav-icon"></i>
                        <span class="nav-menu-label">Hiragana</span>
                    </a>
                </li>
                <li>
                    <a href="<?= function_exists('url') ? url('huruf-katakana') : BASE_URL . 'huruf-katakana' ?>" class="nav-menu-link <?= isNavActive('huruf-katakana', $currentUri) ? 'active' : '' ?>">
                        <i class="bi bi-type-bold nav-icon"></i>
                        <span class="nav-menu-label">Katakana</span>
                    </a>
                </li>
            </ul>
        </div>

        <!-- GROUP 2: LATIHAN -->
        <div class="nav-group mb-4">
            <span class="nav-group-title text-uppercase tracking-wider micro-text fw-bold px-3 mb-2 d-block">
                Latihan
            </span>
            <ul class="nav-menu-list list-unstyled m-0 p-0">
                <li>
                    <a href="<?= function_exists('url') ? url('quiz') : BASE_URL . 'quiz' ?>" class="nav-menu-link <?= isNavActive('quiz', $currentUri) ? 'active' : '' ?>">
                        <i class="bi bi-patch-question nav-icon"></i>
                        <span class="nav-menu-label">Quiz</span>
                    </a>
                </li>
                <li>
                    <a href="<?= function_exists('url') ? url('flashcard') : BASE_URL . 'flashcard' ?>" class="nav-menu-link <?= isNavActive('flashcard', $currentUri) ? 'active' : '' ?>">
                        <i class="bi bi-layers nav-icon"></i>
                        <span class="nav-menu-label">Flashcard</span>
                    </a>
                </li>
            </ul>
        </div>

        <!-- GROUP 3: REFERENSI -->
        <div class="nav-group mb-4">
            <span class="nav-group-title text-uppercase tracking-wider micro-text fw-bold px-3 mb-2 d-block">
                Referensi
            </span>
            <ul class="nav-menu-list list-unstyled m-0 p-0">
                <li>
                    <a href="<?= function_exists('url') ? url('dictionary') : BASE_URL . 'dictionary' ?>" class="nav-menu-link <?= isNavActive('dictionary', $currentUri) ? 'active' : '' ?>">
                        <i class="bi bi-translate nav-icon"></i>
                        <span class="nav-menu-label">Kamus</span>
                    </a>
                </li>
            </ul>
        </div>

        <!-- GROUP 4: LAINNYA -->
        <div class="nav-group mb-4">
            <span class="nav-group-title text-uppercase tracking-wider micro-text fw-bold px-3 mb-2 d-block">
                Lainnya
            </span>
            <ul class="nav-menu-list list-unstyled m-0 p-0">
                <li>
                    <a href="<?= function_exists('url') ? url('articles') : BASE_URL . 'articles' ?>" class="nav-menu-link <?= isNavActive('articles', $currentUri) ? 'active' : '' ?>">
                        <i class="bi bi-newspaper nav-icon"></i>
                        <span class="nav-menu-label">Artikel</span>
                    </a>
                </li>
                <li>
                    <a href="<?= function_exists('url') ? url('how-to') : BASE_URL . 'how-to' ?>" class="nav-menu-link <?= isNavActive('how-to', $currentUri) ? 'active' : '' ?>">
                        <i class="bi bi-compass nav-icon"></i>
                        <span class="nav-menu-label">Panduan</span>
                    </a>
                </li>
                <li>
                    <a href="<?= function_exists('url') ? url('about') : BASE_URL . 'about' ?>" class="nav-menu-link <?= isNavActive('about', $currentUri) ? 'active' : '' ?>">
                        <i class="bi bi-info-circle nav-icon"></i>
                        <span class="nav-menu-label">Tentang EMU</span>
                    </a>
                </li>
                <li>
                    <a href="<?= function_exists('url') ? url('contact') : BASE_URL . 'contact' ?>" class="nav-menu-link <?= isNavActive('contact', $currentUri) ? 'active' : '' ?>">
                        <i class="bi bi-envelope nav-icon"></i>
                        <span class="nav-menu-label">Kontak</span>
                    </a>
                </li>
            </ul>
        </div>

        <!-- AUTHENTICATION / PROFILE AREA -->
        <div class="mt-auto pt-3 border-top">
            <?php if ($isUserLoggedIn) : ?>
                <div class="mb-2">
                    <a href="<?= function_exists('url') ? url('profile') : BASE_URL . 'profile' ?>" class="d-flex align-items-center text-decoration-none p-2 rounded-3 hover-bg-light mb-1">
                        <img src="<?= $userAvatar ?>"
                             class="rounded-circle border me-2 flex-shrink-0 object-fit-cover"
                             width="36"
                             height="36"
                             alt="Avatar">
                        <div class="overflow-hidden">
                            <span class="d-block text-truncate fw-bold micro-text">
                                <?= $userName ?>
                            </span>
                            <span class="text-muted d-block text-truncate micro-text">
                                @<?= $userHandle ?>
                            </span>
                        </div>
                    </a>

                    <!-- Sub-menu Profil & Pencapaian -->
                    <ul class="nav-menu-list list-unstyled m-0 p-0 ps-2">
                        <li>
                            <a href="<?= function_exists('url') ? url('profile') : BASE_URL . 'profile' ?>" class="nav-menu-link py-1.5 <?= isNavActive('profile', $currentUri) ? 'active' : '' ?>">
                                <i class="bi bi-person nav-icon"></i>
                                <span class="nav-menu-label">Profil Saya</span>
                            </a>
                        </li>
                        <li>
                            <a href="<?= function_exists('url') ? url('achievements') : BASE_URL . 'achievements' ?>" class="nav-menu-link py-1.5 <?= isNavActive('achievements', $currentUri) ? 'active' : '' ?>">
                                <i class="bi bi-trophy nav-icon"></i>
                                <span class="nav-menu-label">Pencapaian</span>
                            </a>
                        </li>
                        <li>
                            <a href="<?= function_exists('url') ? url('logout') : BASE_URL . 'logout' ?>" class="nav-menu-link py-1.5 text-danger">
                                <i class="bi bi-box-arrow-right nav-icon text-danger"></i>
                                <span class="nav-menu-label text-danger">Keluar</span>
                            </a>
                        </li>
                    </ul>
                </div>
            <?php else : ?>
                <div class="d-flex align-items-center gap-2">
                    <a href="<?= function_exists('url') ? url('login') : BASE_URL . 'login' ?>" class="btn btn-light w-50 fw-semibold extra-small py-2 border">
                        Masuk
                    </a>
                    <a href="<?= function_exists('url') ? url('register') : BASE_URL . 'register' ?>" class="btn btn-danger-emu w-50 fw-semibold extra-small py-2">
                        Daftar
                    </a>
                </div>
            <?php endif; ?>

            <!-- FOOTER BRANDING RINGKAS -->
            <div class="text-center mt-3 pt-2">
                <span class="micro-text text-muted">© <?= date('Y') ?> <?= htmlspecialchars($siteName, ENT_QUOTES, 'UTF-8') ?></span>
            </div>
        </div>

    </div>

</div>