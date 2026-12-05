<?php
/**
 * Dashboard Main View - EMU Japan Workspace
 * File: app/Views/dashboard/index.php
 */

// Menghindari warning Undefined variable Intelephense
$rawSnapshot  = $snapshot ?? null;
$rawQuizStats = $quizStats ?? null;

// Normalisasi & Fallback Data
$snapshotData = is_array($rawSnapshot) ? $rawSnapshot : [
    'materi_completed'     => 0, 'total_materi'        => 0,
    'quiz_completed'       => 0, 'total_quiz'          => 0,
    'flashcard_learned'    => 0, 'total_flashcard'     => 0,
    'vocab_learned'        => 0, 'total_vocab'         => 0,
    'howto_completed'      => 0, 'total_howto'         => 0,
    'articles_completed'   => 0, 'total_articles'      => 0,
    'conversations_read'   => 0, 'total_conversations' => 0,
];

$quizStatsData = is_array($rawQuizStats) ? $rawQuizStats : [
    'total_score' => 0, 'max_possible_score' => 0,
    'avg_score'   => 0, 'quiz_completed'     => 0, 'total_quizzes' => 0
];

$loggedIn = !empty($loggedIn);
$getUrl   = function($path) {
    if (function_exists('url')) {
        return url($path);
    }
    return (defined('BASE_URL') ? BASE_URL : '/') . ltrim($path, '/');
};
?>

<main class="dashboard-workspace bg-emu-bg">
    
    <!-- ==========================================================
         01. BENTO HERO SHOWCASE (FULL WIDTH RED OVAL CANVAS #7D0802)
         ========================================================== -->
    <?php if (!empty($showHero)): ?>
        <section id="emuHeroBento" class="bento-hero-wrapper">
            <?php include __DIR__ . '/hero.php'; ?>
        </section>
    <?php endif; ?>

    <!-- CONTAINER UTAMA UNTUK SECTION DI BAWAH HERO -->
    <div class="container-emu d-flex flex-column gap-4 gap-lg-5 pb-5">
<!-- ==========================================================
     02. PROGRESS BELAJAR (USER LOGIN vs CLEAN GUEST BANNER)
     ========================================================== -->
<section id="emuProgressBento" class="bento-user-progress-wrapper my-4">
    <?php if ($loggedIn): ?>
        <!-- Komponen Progress Belajar User Login -->
        <?php include __DIR__ . '/user-progress.php'; ?>
    <?php else: ?>
        <!-- Clean, Spacious & Elegant Guest Progress Banner -->
        <div class="emu-guest-banner-card">
            <div class="emu-guest-banner-body">

                <!-- Headline -->
                <h2 class="emu-guest-title">
                    Pantau Progress Belajar Bahasa Jepangmu
                </h2>

                <!-- Subtitle Ringkas -->
                <p class="emu-guest-desc">
                    Simpan riwayat belajar, tandai materi & kosakata, serta pantau  hasil kuis dalam akun khusus untukmu.
                </p>

                <!-- Visual Feature Highlights (Pills) -->
                <div class="emu-guest-features">
                    <span class="emu-feature-pill">
                        <i class="bi bi-journal-check"></i> Progres Materi
                    </span>
                    <span class="emu-feature-pill">
                        <i class="bi bi-translate"></i> Hapalan Kosakata dan Kanji
                    </span>
                    <span class="emu-feature-pill">
                        <i class="bi bi-trophy"></i> Skor Kuis
                    </span>
                </div>

                <!-- CTA Actions -->
                <div class="emu-guest-actions">
                    <a href="<?= $getUrl('login') ?>" class="btn-emu-login-red">
                        <span>Masuk Sekarang </span>
                        <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                    <span class="emu-guest-register-text">
                        Belum punya akun? 
                        <a href="<?= $getUrl('register') ?>" class="emu-guest-register-link">Daftar Gratis</a>
                    </span>
                </div>

            </div>
        </div>
    <?php endif; ?>
</section>
        <!-- ==========================================================
             03. BENTO MULAI BELAJAR, BERLATIH & REFERENSI
             ========================================================== -->
        <?php if (!empty($showLearningMenu)): ?>
            <section id="emuLearningMenuBento" class="bento-learning-menu-wrapper">
                <?php include __DIR__ . '/learning-menu.php'; ?>
            </section>
        <?php endif; ?>


        <!-- ==========================================================
             04. LEARNING SNAPSHOT (PLATFORM PROOF)
             ========================================================== -->
        <?php if (!empty($showStatistics)): ?>
            <section id="emuSnapshotBento" class="bento-snapshot-wrapper">
                <?php include __DIR__ . '/stats-counter.php'; ?>
            </section>
        <?php endif; ?>


        <!-- ==========================================================
             05. BENTO COMMUNITY & EKOSISTEM
             ========================================================== -->
        <?php if (!empty($showCommunity)): ?>
            <section id="emuCommunityBento" class="bento-community-wrapper">
                <?php include __DIR__ . '/community.php'; ?>
            </section>
        <?php endif; ?>

    </div>
</main>