<?php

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

// ==========================================================
// LOAD DYNAMIC APP SETTINGS (UNTUK LOGO & NAMA WEBSITE)
// ==========================================================
if (!isset($appSettings)) {
    $settingsFile = ROOT_PATH . '/config/app_settings.php';
    $appSettings  = file_exists($settingsFile) ? require $settingsFile : [];
}

$siteName    = $appSettings['general']['app_name'] ?? (defined('APP_NAME') ? APP_NAME : 'EMU Japan');
$siteDesc    = $appSettings['general']['app_description'] ?? 'Learn Japanese Easily';
$siteLogo    = $appSettings['general']['app_logo'] ?? 'uploads/settings/logo.png';
$baseUrl     = rtrim(BASE_URL, '/');

// Resolusi URL Gambar Logo
$cleanLogoPath  = ltrim(str_replace('public/', '', $siteLogo), '/');
$dynamicLogoUrl = $baseUrl . '/public/' . $cleanLogoPath . '?v=' . time();

$isUserLoggedIn = function_exists('isLoggedIn') ? isLoggedIn() : isset($_SESSION['user_id']);
$user           = function_exists('currentUser') ? currentUser() : [];

$userName   = htmlspecialchars($user['name'] ?? $_SESSION['name'] ?? $_SESSION['user']['name'] ?? 'User', ENT_QUOTES, 'UTF-8');
$rawAvatar  = $user['avatar'] ?? $_SESSION['avatar'] ?? $_SESSION['user']['avatar'] ?? null;
$userAvatar = function_exists('get_avatar_url') ? get_avatar_url($rawAvatar) : $baseUrl . '/public/assets/images/default-avatar.png';

// Deteksi status aktif untuk grup "Lainnya"
$isMoreActive = isNavActive('articles', $currentUri) || 
               isNavActive('how-to', $currentUri) || 
               isNavActive('about', $currentUri) || 
               isNavActive('contact', $currentUri);

// Deteksi status aktif untuk grup "Belajar"
$isLearnActive = isNavActive('materials', $currentUri) || 
                isNavActive('conversation', $currentUri) || 
                isNavActive('huruf-hiragana', $currentUri) || 
                isNavActive('huruf-katakana', $currentUri);

// Deteksi status aktif untuk grup "Latihan"
$isPracticeActive = isNavActive('quiz', $currentUri) || 
                   isNavActive('flashcard', $currentUri);
?>

<!-- ==========================================================
     APP HEADER / NAVBAR
========================================================== -->
<header class="app-header sticky-top">
    <!-- Menggunakan container-emu yang diselaraskan atau .container / .container-xl -->
    <div class="container-emu container-xl d-flex justify-content-between align-items-center h-100">

        <!-- KIRI: BRAND LOGO -->
        <a href="<?= function_exists('url') ? url() : BASE_URL; ?>" class="brand-logo d-flex align-items-center text-decoration-none me-4">
            <img src="<?= $dynamicLogoUrl; ?>" 
                 alt="<?= htmlspecialchars($siteName, ENT_QUOTES, 'UTF-8'); ?> Logo" 
                 width="32" 
                 height="32" 
                 class="brand-img me-2 object-fit-contain">
            
            <span class="brand-title">
                <?= htmlspecialchars($siteName, ENT_QUOTES, 'UTF-8'); ?>
            </span>
        </a>

        <!-- KANAN: DESKTOP NAVIGATION (RATA KANAN) -->
        <div class="d-none d-xl-flex align-items-center gap-4 ms-auto h-100">
            
            <nav class="emu-nav h-100">
                <ul class="nav-list m-0 p-0 d-flex align-items-center gap-4 h-100">
                    
                    <!-- BERANDA -->
                    <li class="nav-item h-100">
                        <a class="emu-nav-link <?= isNavActive('', $currentUri) ? 'active' : '' ?>" href="<?= function_exists('url') ? url() : BASE_URL ?>">
                            Beranda
                        </a>
                    </li>

                    <!-- BELAJAR -->
                    <li class="nav-item dropdown h-100">
                        <a class="emu-nav-link dropdown-toggle <?= $isLearnActive ? 'active' : '' ?>" 
                           href="#" id="learnDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Belajar
                        </a>
                        <ul class="dropdown-menu emu-dropdown-menu" aria-labelledby="learnDropdown">
                            <li>
                                <a class="dropdown-item <?= isNavActive('materials', $currentUri) ? 'active' : '' ?>" href="<?= function_exists('url') ? url('materials') : BASE_URL . 'materials' ?>">
                                    Materi
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item <?= isNavActive('conversation', $currentUri) ? 'active' : '' ?>" href="<?= function_exists('url') ? url('conversation') : BASE_URL . 'conversation' ?>">
                                    Percakapan
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item <?= isNavActive('huruf-hiragana', $currentUri) ? 'active' : '' ?>" href="<?= function_exists('url') ? url('huruf-hiragana') : BASE_URL . 'huruf-hiragana' ?>">
                                    Hiragana
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item <?= isNavActive('huruf-katakana', $currentUri) ? 'active' : '' ?>" href="<?= function_exists('url') ? url('huruf-katakana') : BASE_URL . 'huruf-katakana' ?>">
                                    Katakana
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- LATIHAN -->
                    <li class="nav-item dropdown h-100">
                        <a class="emu-nav-link dropdown-toggle <?= $isPracticeActive ? 'active' : '' ?>" 
                           href="#" id="practiceDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Latihan
                        </a>
                        <ul class="dropdown-menu emu-dropdown-menu" aria-labelledby="practiceDropdown">
                            <li>
                                <a class="dropdown-item <?= isNavActive('quiz', $currentUri) ? 'active' : '' ?>" href="<?= function_exists('url') ? url('quiz') : BASE_URL . 'quiz' ?>">
                                    Quiz
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item <?= isNavActive('flashcard', $currentUri) ? 'active' : '' ?>" href="<?= function_exists('url') ? url('flashcard') : BASE_URL . 'flashcard' ?>">
                                    Flashcard
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- KAMUS -->
                    <li class="nav-item h-100">
                        <a class="emu-nav-link <?= isNavActive('dictionary', $currentUri) ? 'active' : '' ?>" href="<?= function_exists('url') ? url('dictionary') : BASE_URL . 'dictionary' ?>">
                            Kamus
                        </a>
                    </li>

                    <!-- LAINNYA -->
                    <li class="nav-item dropdown h-100">
                        <a class="emu-nav-link dropdown-toggle <?= $isMoreActive ? 'active' : '' ?>" 
                           href="#" id="moreDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Lainnya
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end emu-dropdown-menu" aria-labelledby="moreDropdown">
                            <li>
                                <a class="dropdown-item <?= isNavActive('articles', $currentUri) ? 'active' : '' ?>" href="<?= function_exists('url') ? url('articles') : BASE_URL . 'articles' ?>">
                                    Artikel
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item <?= isNavActive('how-to', $currentUri) ? 'active' : '' ?>" href="<?= function_exists('url') ? url('how-to') : BASE_URL . 'how-to' ?>">
                                    Panduan
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item <?= isNavActive('about', $currentUri) ? 'active' : '' ?>" href="<?= function_exists('url') ? url('about') : BASE_URL . 'about' ?>">
                                    Tentang EMU
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item <?= isNavActive('contact', $currentUri) ? 'active' : '' ?>" href="<?= function_exists('url') ? url('contact') : BASE_URL . 'contact' ?>">
                                    Kontak
                                </a>
                            </li>
                        </ul>
                    </li>

                </ul>
            </nav>

            <!-- AUTH / USER PROFILE -->
            <div class="user-action-area border-start ps-3 ms-2">
                <?php if ($isUserLoggedIn): ?>
                    <div class="dropdown">
                        <button class="btn-profile dropdown-toggle border-0 bg-transparent p-0 d-flex align-items-center gap-2" type="button" id="userMenuDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <img src="<?= $userAvatar ?>" class="profile-avatar rounded-circle object-fit-cover" width="32" height="32" alt="Avatar">
                            <span class="profile-name"><?= $userName ?></span>
                        </button>
                        
                        <ul class="dropdown-menu dropdown-menu-end emu-dropdown-menu" aria-labelledby="userMenuDropdown">
                            <li>
                                <a class="dropdown-item <?= isNavActive('profile', $currentUri) ? 'active' : '' ?>" href="<?= function_exists('url') ? url('profile') : BASE_URL . 'profile' ?>">
                                    Profil
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item <?= isNavActive('achievements', $currentUri) ? 'active' : '' ?>" href="<?= function_exists('url') ? url('achievements') : BASE_URL . 'achievements' ?>">
                                    Pencapaian
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item text-danger-emu" href="<?= function_exists('url') ? url('logout') : BASE_URL . 'logout' ?>">
                                    Keluar
                                </a>
                            </li>
                        </ul>
                    </div>
                <?php else: ?>
                    <div class="d-flex align-items-center gap-2">
                        <a href="<?= function_exists('url') ? url('login') : BASE_URL . 'login' ?>" class="btn-link-auth text-decoration-none fw-medium text-secondary">
                            Masuk
                        </a>
                        <a href="<?= function_exists('url') ? url('register') : BASE_URL . 'register' ?>" class="btn-primary-emu btn btn-sm rounded-2 text-white fw-medium">
                            Daftar
                        </a>
                    </div>
                <?php endif; ?>
            </div>

        </div>

        <!-- HAMBURGER BUTTON (MOBILE / TABLET < 1200px) -->
        <button class="btn-hamburger d-xl-none ms-auto border-0 bg-transparent fs-3 p-0" 
                type="button" 
                data-bs-toggle="offcanvas" 
                data-bs-target="#mainMenu" 
                aria-controls="mainMenu" 
                aria-label="Toggle Navigation"
                title="Buka Menu">
            <i class="bi bi-list"></i>
        </button>

    </div>
</header>