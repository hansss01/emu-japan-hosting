<?php
/**
 * View Component: Hero Progress Belajar Kuis
 * File: app/Views/quiz/components/hero.php
 * System: EMU Japan Design System v2.3
 */

// Inisialisasi variabel fallback untuk static analysis & keamanan runtime
$completedQuiz    = (int) ($completedQuiz ?? $overall['completed'] ?? 0);
$totalQuiz        = (int) ($totalQuiz ?? $overall['total'] ?? 0);$globalPercentage = (int) ($globalPercentage ?? ($totalQuiz > 0 ? min(100, (int) round(($completedQuiz / $totalQuiz) * 100)) : 0));
$averageScore     = (float) ($averageScore ?? 0);
$totalUserScore   = (float) ($totalUserScore ?? 0);
$maxPossibleScore = (float) ($maxPossibleScore ?? 0);
?>

<div class="quiz-hero-card materials-hero-card mb-4" id="quizHero">
    <div class="position-relative z-1">
        
        <!-- ROW UTAMA HERO (100% SERAGAM) -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2 gap-md-3 mb-3">
            
            <!-- Box Teks Rata Kiri -->
            <div class="text-start">
                <div class="snapshot-eyebrow d-inline-flex align-items-center gap-2 mb-1 mb-md-2">
                    <i class="bi bi-patch-question-fill text-danger"></i>
                    <span class="fw-bold text-uppercase letter-spacing-1 text-danger">QUIZ</span>
                </div>

                <h1 class="quiz-hero-title mb-1 h3">Latihan Soal & Kuis</h1>
                <p class="quiz-hero-sub text-muted mb-0 small">
                    Uji dan latih pemahaman tata bahasa & kosakata Jepang kamu secara bertahap.
                </p>
            </div>

            <!-- Progress Counter -->
            <div class="quiz-stats-wrapper flex-shrink-0">
                <div class="stat-percent-box">
                    <span class="quiz-progress-percent lh-1 d-block" id="global-percent-display">
                        <?= $globalPercentage ?>%
                    </span>
                </div>
                <div class="stat-text-box">
                    <p class="text-muted small mb-0">
                        <strong class="text-dark"><?= function_exists('e') ? e($completedQuiz) : htmlspecialchars((string)$completedQuiz, ENT_QUOTES, 'UTF-8') ?></strong> 
                        dari 
                        <strong class="text-dark"><?= function_exists('e') ? e($totalQuiz) : htmlspecialchars((string)$totalQuiz, ENT_QUOTES, 'UTF-8') ?></strong> Selesai
                    </p>
                </div>
            </div>

        </div>

        <!-- Mini Smooth Progress Bar -->
        <div class="progress quiz-hero-progress">
            <div class="progress-bar" 
                 role="progressbar" 
                 style="width: <?= $globalPercentage ?>%;" 
                 aria-valuenow="<?= $globalPercentage ?>" 
                 aria-valuemin="0" 
                 aria-valuemax="100">
            </div>
        </div>

        <!-- Toggle Dropdown Detail per Kategori -->
        <div class="d-flex justify-content-end mt-3">
            <button class="btn btn-sm btn-link text-decoration-none text-danger p-0 fw-semibold extra-small d-inline-flex align-items-center gap-1" 
                    type="button" 
                    data-bs-toggle="collapse" 
                    data-bs-target="#progressDetailsCollapse" 
                    aria-expanded="false" 
                    aria-controls="progressDetailsCollapse">
                <i class="bi bi-bar-chart-line-fill"></i>
                <span>Detail Statistik Kategori</span>
                <i class="bi bi-chevron-down extra-small ms-0.5"></i>
            </button>
        </div>

        <!-- AREA COLLAPSE: STATISTIK RINGKAS & BARIS DETAILED SIMETRIS -->
        <div class="collapse mt-3" id="progressDetailsCollapse">
            
            <!-- Ringkasan Statistik Overall -->
            <div class="row g-2 mb-3 pt-3 border-top">
                <div class="col-12 col-sm-4">
                    <div class="p-2 px-3 rounded-3 bg-light border d-flex align-items-center justify-content-between">
                        <span class="text-muted extra-small">Kuis Dikerjakan</span>
                        <strong class="text-dark extra-small"><?= $completedQuiz ?> / <?= $totalQuiz ?></strong>
                    </div>
                </div>
                <div class="col-12 col-sm-4">
                    <div class="p-2 px-3 rounded-3 bg-light border d-flex align-items-center justify-content-between">
                        <span class="text-muted extra-small">Rata-rata Nilai</span>
                        <strong class="text-danger extra-small"><?= number_format($averageScore, 1) ?>%</strong>
                    </div>
                </div>
                <div class="col-12 col-sm-4">
                    <div class="p-2 px-3 rounded-3 bg-light border d-flex align-items-center justify-content-between">
                        <span class="text-muted extra-small">Akumulasi Poin</span>
                        <strong class="text-dark extra-small"><?= number_format($totalUserScore, 0) ?> / <?= number_format($maxPossibleScore, 0) ?></strong>
                    </div>
                </div>
            </div>

            <!-- List Baris Detail Kategori (Simetris & Alignment Presisi) -->
            <div class="d-flex flex-column gap-2 pt-2 border-top">
                <?php if (!empty($levels)): ?>
                    <?php foreach ($levels as$lvl): ?>
                        <?php if (!empty($lvl['categories'])): ?>
                            <?php foreach ($lvl['categories'] as$cat): ?>
                                <?php 
                                    $cTotal     = (int)($cat['total_quiz'] ?? count($cat['quizzes'] ?? []));$cCompleted = (int)($cat['completed_quiz'] ?? 0);$cAvgScore  = (float)($cat['average_score'] ?? $cat['avg_score'] ?? 0);
                                    
                                    // Perhitungan Skor Murni
                                    $obtainedScore = (float)($cat['total_user_score'] ?? ($cAvgScore * $cCompleted));
                                    $maxScore      =$cCompleted * 100;

                                    $catName  = function_exists('e') ? e($cat['name'] ?? 'Kategori') : htmlspecialchars($cat['name'] ?? 'Kategori', ENT_QUOTES, 'UTF-8');
                                    $lvlBadge = strtoupper(trim(str_replace('JLPT', '',$lvl['name'] ?? 'N5')));
                                ?>

                                <div class="quiz-stat-row p-2 p-sm-2.5 px-2.5 px-sm-3 rounded-3 border bg-white d-flex align-items-center justify-content-between gap-2 gap-sm-3 transition-all">
                                    
                                    <!-- Bagian Kiri: Badge Level (Desktop Only) & Judul Kategori -->
                                    <div class="d-flex align-items-center gap-1.5 gap-sm-2 quiz-stat-left">
                                        <!-- Badge Level disembunyikan di Mobile (d-none d-sm-inline-flex) -->
                                        <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-2 py-0.5 extra-small fw-bold flex-shrink-0 d-none d-sm-inline-flex">
                                            <?= $lvlBadge ?>
                                        </span>
                                        <span class="fw-semibold text-dark extra-small text-truncate quiz-stat-name" title="<?= $catName ?>">
                                            <?= $catName ?>
                                        </span>
                                    </div>

                                    <!-- Bagian Kanan: Fixed Grid Layout (Presisi & Sejajar) -->
                                    <div class="stat-right-grid d-flex align-items-center justify-content-end gap-2 gap-sm-3 flex-shrink-0">
                                        
                                        <!-- Kuantitas: x dari xx -->
                                        <span class="text-muted extra-small text-nowrap text-end stat-quantity-col">
                                            <strong class="text-dark"><?= $cCompleted ?></strong> <span class="d-none d-xs-inline">dari</span><span class="d-inline d-xs-none">/</span><?= $cTotal ?>
                                        </span>

                                        <!-- Badge Skor Interaktif -->
                                        <div class="stat-score-col text-end">
                                            <?php if ($cCompleted > 0): ?>
                                                <button type="button" 
                                                        class="btn p-0 border-0 shadow-none bg-transparent" 
                                                        data-bs-toggle="popover" 
                                                        data-bs-trigger="focus"
                                                        data-bs-placement="left"
                                                        title="Detail Poin: <?= $catName ?>" 
                                                        data-bs-content="Skor: <?= number_format($obtainedScore, 0) ?>/<?= number_format($maxScore, 0) ?> Poin (Rata-rata <?= number_format($cAvgScore, 0) ?>%).">
                                                    <span class="badge bg-danger text-white rounded-pill px-2 px-sm-2.5 py-1 extra-small fw-semibold cursor-pointer transition-all hover-opacity">
                                                        Skor: <?= number_format($cAvgScore, 0) ?>%
                                                    </span>
                                                </button>
                                            <?php else: ?>
                                                <span class="badge bg-light text-muted border rounded-pill px-2 px-sm-2.5 py-1 extra-small fw-normal">
                                                    Belum
                                                </span>
                                            <?php endif; ?>
                                        </div>

                                    </div>

                                </div>

                            <?php endforeach; ?>
                        <?php endif; ?>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-center text-muted py-2 extra-small">
                        Belum ada statistik kategori yang tersedia.
                    </div>
                <?php endif; ?>
            </div>

        </div>

    </div>
</div>

<script>
// Inisialisasi Popover Bootstrap untuk Detail Skor
document.addEventListener('DOMContentLoaded', function () {
    const popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    popoverTriggerList.map(function (popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl);
    });
});
</script>