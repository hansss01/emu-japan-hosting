<?php
/**
 * File: app/Views/dashboard/learning-menu.php
 * View Pusat Pembelajaran (Learning Menu) - Mobile-First & Desktop Refined
 * System: EMU Japan Design System v2.3
 */

$getUrl = function($path) {
    return function_exists('url') ? url($path) : (defined('BASE_URL') ? BASE_URL . ltrim($path, '/') : '/' . ltrim($path, '/'));
};
?>

<div class="emu-learning-hub-wrapper">

    <!-- HEADER SECTION -->
    <div class="emu-hub-header mb-4">
        <div class="emu-hub-eyebrow mb-1">
            <span class="emu-hub-dot"></span>
            <span>LEARNING MENU</span>
        </div>
        <h2 class="emu-hub-title">Pusat Pembelajaran</h2>
        <p class="emu-hub-sub">Pilih konten apa yang ingin kamu pelajari.</p>
    </div>

    <div class="d-flex flex-column gap-4">

        <!-- LEVEL 1: HERO MATERI UTAMA -->
        <div class="emu-hub-hero-card">
            <a href="<?= $getUrl('materials') ?>" class="emu-hub-hero-link text-decoration-none">
                <span class="emu-hub-hero-kanji">日本語</span>
                
                <div class="row align-items-center position-relative z-1 g-3 text-center text-md-start">
                    <div class="col-md-8 col-lg-9">
                        <div class="emu-hub-hero-badge mb-2">
                            <span>Modul Utama</span>
                        </div>
                        <h3 class="emu-hub-hero-title">Materi Bahasa Jepang</h3>
                        <p class="emu-hub-hero-desc">Pelajari bahasa Jepang secara bertahap dari nol mulai dari sini.</p>
                    </div>
                    <div class="col-md-4 col-lg-3 text-center text-md-end mt-3 mt-md-0">
                        <span class="btn-emu-login-red w-100 w-md-auto justify-content-center">
                            <span>Mulai Belajar</span>
                            <i class="bi bi-arrow-right ms-2"></i>
                        </span>
                    </div>
                </div>
            </a>
        </div>

        <!-- LEVEL 2: HURUF DASAR -->
        <div class="emu-hub-group">
            <div class="emu-group-header mb-3">
                <h3 class="emu-group-title text-center text-md-start">Huruf Dasar</h3>
            </div>

            <div class="row g-3">
                <!-- Hiragana -->
                <div class="col-12 col-sm-6">
                    <a href="<?= $getUrl('huruf-hiragana') ?>" class="emu-hub-card">
                        <div class="emu-card-icon-wrapper">
                            <span class="emu-kana-display">あ</span>
                        </div>
                        <div class="emu-card-content">
                            <h4 class="emu-card-title">Hiragana</h4>
                            <p class="emu-card-desc">Hafalkan huruf dasar untuk kata asli bahasa Jepang.</p>
                        </div>
                    </a>
                </div>

                <!-- Katakana -->
                <div class="col-12 col-sm-6">
                    <a href="<?= $getUrl('huruf-katakana') ?>" class="emu-hub-card">
                        <div class="emu-card-icon-wrapper">
                            <span class="emu-kana-display">ア</span>
                        </div>
                        <div class="emu-card-content">
                            <h4 class="emu-card-title">Katakana</h4>
                            <p class="emu-card-desc">Hafalkan huruf dasar untuk kosakata serapan asing.</p>
                        </div>
                    </a>
                </div>
            </div>
        </div>

        <!-- LEVEL 3: LATIHAN -->
        <div class="emu-hub-group">
            <div class="emu-group-header mb-3">
                <h3 class="emu-group-title text-center text-md-start">Latihan</h3>
            </div>

            <div class="row g-3">
                <!-- Flashcard -->
                <div class="col-12 col-sm-6">
                    <a href="<?= $getUrl('flashcard') ?>" class="emu-hub-card">
                        <div class="emu-card-icon-wrapper">
                            <div class="emu-icon-box">
                                <i class="bi bi-layers-fill"></i>
                            </div>
                        </div>
                        <div class="emu-card-content">
                            <h4 class="emu-card-title">Flashcard</h4>
                            <p class="emu-card-desc">Pelajari dan hafalkan Kanji dengan kartu flashcard.</p>
                        </div>
                    </a>
                </div>

                <!-- Quiz -->
                <div class="col-12 col-sm-6">
                    <a href="<?= $getUrl('quiz') ?>" class="emu-hub-card">
                        <div class="emu-card-icon-wrapper">
                            <div class="emu-icon-box">
                                <i class="bi bi-patch-check-fill"></i>
                            </div>
                        </div>
                        <div class="emu-card-content">
                            <h4 class="emu-card-title">Kuis</h4>
                            <p class="emu-card-desc">Uji pemahamanmu melalui berbagai latihan soal.</p>
                        </div>
                    </a>
                </div>
            </div>
        </div>

        <!-- LEVEL 4: LAINNYA -->
        <div class="emu-hub-group">
            <div class="emu-group-header mb-3">
                <h3 class="emu-group-title text-center text-md-start">Lainnya</h3>
            </div>

            <div class="row g-3">
                <!-- Percakapan -->
                <div class="col-12 col-sm-6 col-lg-3">
                    <a href="<?= $getUrl('conversation') ?>" class="emu-hub-card">
                        <div class="emu-card-icon-wrapper">
                            <div class="emu-icon-box">
                                <i class="bi bi-chat-quote-fill"></i>
                            </div>
                        </div>
                        <div class="emu-card-content">
                            <h4 class="emu-card-title">Percakapan</h4>
                            <p class="emu-card-desc">Pelajari contoh dialog percakapan sehari-hari.</p>
                        </div>
                    </a>
                </div>

                <!-- Kamus -->
                <div class="col-12 col-sm-6 col-lg-3">
                    <a href="<?= $getUrl('dictionary') ?>" class="emu-hub-card">
                        <div class="emu-card-icon-wrapper">
                            <div class="emu-icon-box">
                                <i class="bi bi-journal-text"></i>
                            </div>
                        </div>
                        <div class="emu-card-content">
                            <h4 class="emu-card-title">Kamus Kosakata</h4>
                            <p class="emu-card-desc">Cari dan temukan himpunan kata bahasa Jepang.</p>
                        </div>
                    </a>
                </div>

                <!-- How-To -->
                <div class="col-12 col-sm-6 col-lg-3">
                    <a href="<?= $getUrl('how-to') ?>" class="emu-hub-card">
                        <div class="emu-card-icon-wrapper">
                            <div class="emu-icon-box">
                                <i class="bi bi-compass-fill"></i>
                            </div>
                        </div>
                        <div class="emu-card-content">
                            <h4 class="emu-card-title">Panduan</h4>
                            <p class="emu-card-desc">Pelajari panduan praktis penggunaan bahasa.</p>
                        </div>
                    </a>
                </div>

                <!-- Artikel -->
                <div class="col-12 col-sm-6 col-lg-3">
                    <a href="<?= $getUrl('articles') ?>" class="emu-hub-card">
                        <div class="emu-card-icon-wrapper">
                            <div class="emu-icon-box">
                                <i class="bi bi-newspaper"></i>
                            </div>
                        </div>
                        <div class="emu-card-content">
                            <h4 class="emu-card-title">Artikel</h4>
                            <p class="emu-card-desc">Baca artikel kebudayaan dan wawasan Jepang.</p>
                        </div>
                    </a>
                </div>
            </div>
        </div>

    </div>

</div>