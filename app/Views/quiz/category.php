<?php
/**
 * View: Detail Kategori Kuis (Daftar Soal Kuis per Kategori - Clean Divider List Style)
 * File: app/Views/quiz/category.php
 * System: EMU Japan Design System v2.3
 */

$catName      = function_exists('e') ? e($category['name'] ?? 'Kategori Kuis') : htmlspecialchars($category['name'] ?? 'Kategori Kuis', ENT_QUOTES, 'UTF-8');
$catDesc      = function_exists('e') ? e($category['description'] ?? '') : htmlspecialchars($category['description'] ?? '', ENT_QUOTES, 'UTF-8');
$catTotal     = (int) ($totalCount ?? count($publishedQuizzes ?? []));
$catCompleted = (int) ($completedCount ?? 0);
$catProgress  = $catTotal > 0 ? (int) round(($catCompleted / $catTotal) * 100) : 0;
$baseUrl      = rtrim(defined('BASE_URL') ? BASE_URL : '', '/');
$levelName    = strtoupper(trim(str_replace('JLPT', '', $category['level_name'] ?? $category['level_code'] ?? 'N5')));
?>

<link rel="stylesheet" href="<?= function_exists('asset') ? asset('css/pages/quiz/quiz.css') : '/assets/css/pages/quiz/quiz.css' ?>?v=<?= time() ?>">

<main class="quiz-category-detail-page py-3 py-md-4">
    <div class="container-emu">
        
        <!-- BREADCRUMB NAVIGASI KEMBALI -->
        <div class="mb-3">
            <a href="<?= function_exists('url') ? url('quiz') : $baseUrl . '/quiz' ?>" class="text-decoration-none text-emu-muted small d-inline-flex align-items-center gap-1.5 hover-emu-red transition-all">
                <i class="bi bi-arrow-left fs-6"></i>
                <span>Kembali ke Koleksi Kuis</span>
            </a>
        </div>

        <!-- HERO HEADER KATEGORI KUIS -->
<div class="quiz-hero-card mb-4" id="categoryHero">
    <div class="position-relative z-1">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2 gap-md-3 mb-3">
            
            <div class="text-start min-w-0 flex-grow-1">
                <!-- Tambahkan gap-2 dan ms-1 agar ada space presisi antara ikon dan teks -->
                <div class="snapshot-eyebrow d-inline-flex align-items-center gap-2 mb-1 mb-md-2">
                    <i class="bi bi-patch-question-fill text-danger fs-6 me-1"></i>
                    <span class="fw-bold text-uppercase letter-spacing-1 text-danger">KATEGORI KUIS</span>
                </div>

                <h1 class="quiz-hero-title mb-1 h3 text-truncate"><?= $catName ?></h1>
                <?php if (!empty($catDesc)): ?>
                    <p class="quiz-hero-sub text-muted mb-0 small line-clamp-2">
                        <?= $catDesc ?>
                    </p>
                <?php endif; ?>
            </div>

            <!-- Progress Counter Header -->
            <div class="quiz-stats-wrapper flex-shrink-0">
                <div class="stat-percent-box">
                    <span class="quiz-progress-percent lh-1 d-block">
                        <?= $catProgress ?>%
                    </span>
                </div>
                <div class="stat-text-box">
                    <p class="text-muted small mb-0">
                        <strong class="text-dark"><?= $catCompleted ?></strong> 
                        <span class="d-none d-xs-inline">dari</span><span class="d-inline d-xs-none">/</span>
                        <strong class="text-dark"><?= $catTotal ?></strong> Selesai
                    </p>
                </div>
            </div>

        </div>

        <!-- Mini Progress Bar Header -->
        <div class="progress quiz-hero-progress">
            <div class="progress-bar" 
                 role="progressbar" 
                 style="width: <?= $catProgress ?>%;" 
                 aria-valuenow="<?= $catProgress ?>" 
                 aria-valuemin="0" 
                 aria-valuemax="100">
            </div>
        </div>
    </div>
</div>

        <!-- SECTION DAFTAR SOAL KUIS (MODERN CLEAN LIST) -->
        <div class="quiz-list-container bg-white rounded-4 p-3 p-md-4 shadow-sm">
            
            <!-- HEADER SECTION: RAPI, SIMPLE & MODERN -->
            <div class="d-flex align-items-center justify-content-between pb-3 mb-2 border-bottom border-1">
                <div class="d-flex align-items-center gap-2">
                    <div class="quiz-header-icon-pill bg-danger bg-opacity-10 text-danger rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                        <i class="bi bi-list-check fs-6"></i>
                    </div>
                    <h2 class="h6 fw-bold text-dark mb-0">Daftar Latihan Soal</h2>
                </div>
                <span class="badge bg-light text-muted border border-emu-light rounded-pill px-2.5 py-1 extra-small fw-normal">
                    Total <?= $catTotal ?> Soal
                </span>
            </div>

            <?php if (!empty($publishedQuizzes)): ?>
                <!-- DAFTAR ITEM DENGAN GARIS PEMISAH DI BAWAH (BORDER-BOTTOM ONLY) -->
                <div class="quiz-clean-list">
                    <?php foreach ($publishedQuizzes as $index => $quiz): ?>
                        <?php 
                            $isCompleted = !empty($quiz['is_completed']);
                            $quizId      = $quiz['id'] ?? '';
                            $quizSlug    = $quiz['slug'] ?? $quizId;
                            $quizUrl     = function_exists('url') ? url('quiz/' . $quizSlug) : $baseUrl . '/quiz/' . $quizSlug;
                            $titleSafe   = function_exists('e') ? e($quiz['title'] ?? '') : htmlspecialchars($quiz['title'] ?? '', ENT_QUOTES, 'UTF-8');
                            $score       = isset($quiz['best_score']) ? (float)$quiz['best_score'] : null;
                        ?>

                        <a href="<?= $quizUrl ?>" class="quiz-clean-item text-decoration-none d-flex align-items-center justify-content-between py-3 px-2 transition-all border-bottom border-emu-light">
                            
                            <!-- 1. KIRI: IKON BULAT & JUDUL -->
                            <div class="d-flex align-items-center gap-2.5 gap-md-3 min-w-0 flex-grow-1 me-2">
                                <!-- Ikon Bulat Status -->
                                <span class="quiz-status-bullet flex-shrink-0 d-inline-flex align-items-center justify-content-center <?= $isCompleted ? 'is-done' : '' ?>">
                                    <?php if ($isCompleted): ?>
                                        <i class="bi bi-check-lg lh-1"></i>
                                    <?php endif; ?>
                                </span>

                                <!-- Judul Soal (Truncate Titik-Titik di Mobile) -->
                                <span class="quiz-item-title text-truncate fw-medium text-dark">
                                    <?= $titleSafe ?>
                                </span>
                            </div>

                            <!-- 2. KANAN: STATUS SEJAJAR (SKOR jika selesai, PANAH jika belum) -->
                            <div class="quiz-item-status-col flex-shrink-0 d-flex align-items-center justify-content-end ms-2">
                                <?php if ($isCompleted && $score !== null): ?>
                                    <!-- Status Skor (Sudah Dikerjakan) -->
                                    <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill extra-small fw-bold px-2.5 py-1">
                                        <span class="d-none d-sm-inline me-1">Skor:</span><?= number_format($score, 0) ?>
                                    </span>
                                <?php else: ?>
                                    <!-- Status Panah (Belum Dikerjakan) -->
                                    <span class="action-arrow-icon d-inline-flex align-items-center justify-content-center rounded-circle">
                                        <i class="bi bi-chevron-right fs-6"></i>
                                    </span>
                                <?php endif; ?>
                            </div>

                        </a>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <div class="mb-2 text-danger opacity-75">
                        <i class="bi bi-inbox fs-1"></i>
                    </div>
                    <h3 class="fw-bold text-dark fs-6 mb-1">Belum Ada Kuis</h3>
                    <p class="text-emu-muted small mb-0">Latihan soal untuk kategori ini sedang dipersiapkan.</p>
                </div>
            <?php endif; ?>

        </div>

    </div>
</main>