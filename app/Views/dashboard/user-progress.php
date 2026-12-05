<?php
/**
 * File: app/Views/dashboard/user-progress.php
 * View Personal Learning Dashboard - Upgraded Bento Box Layout
 * System: EMU Japan Design System v2.3
 */

// 1. Ambil Array Utama
$userProgressData = $userProgress ?? $data['userProgress'] ?? [];

// 2. Ekstrak Quiz Stats
$quizStatsData = $quizStats 
    ?? $data['quizStats'] 
    ?? $userProgressData['quiz_stats'] 
    ?? [];

$quizStats = [
    'avg_score'      => (float)($quizStatsData['avg_score'] ?? $quizStatsData['average_score'] ?? 0),
    'quiz_completed' => (int)($quizStatsData['quiz_completed'] ?? $quizStatsData['completed'] ?? 0),
    'total_quizzes'  => (int)($quizStatsData['total_quizzes'] ?? $quizStatsData['total'] ?? 1)
];

// 3. Ekstrak Continue Learning & Snapshot
$continue = $userProgressData['continue_learning'] ?? $continueLearning ?? null;
$snapshot = $userProgressData['snapshot'] ?? $snapshot ?? [
    'materi_completed'  => 0, 'total_materi'   => 48,
    'quiz_completed'    => 0, 'total_quiz'     => 20,
    'flashcard_learned' => 0, 'total_flashcard'=> 100,
    'vocab_learned'     => 0, 'total_vocab'    => 150
];

$timeline = $userProgressData['recent_timeline'] ?? $recentTimeline ?? [];

$hasContinue     = !empty($continue) && is_array($continue);
$continueTitle   = $continue['title'] ?? 'Materi Belajar';
$continueUrl     = $continue['url'] ?? '#';
$continueType    = $continue['type'] ?? 'Modul';
$continueTime    = $continue['last_time'] ?? 'Baru saja';
$continuePercent = isset($continue['progress_percent']) ? (int)$continue['progress_percent'] : 0;

// Helper kalkulasi persentase aman
$calcPercent = function($completed, $total) {
    if ((int)$total <= 0) return 0;
    return min(100, (int)round(((int)$completed / (int)$total) * 100));
};

$materiPercent    = $calcPercent($snapshot['materi_completed'], $snapshot['total_materi']);
$quizPercent      = $calcPercent($snapshot['quiz_completed'], $snapshot['total_quiz']);
$flashcardPercent = $calcPercent($snapshot['flashcard_learned'], $snapshot['total_flashcard']);
$vocabPercent     = $calcPercent($snapshot['vocab_learned'], $snapshot['total_vocab']);

$getUrl = function($path) {
    return function_exists('url') ? url($path) : (defined('BASE_URL') ? BASE_URL . ltrim($path, '/') : '/' . ltrim($path, '/'));
};
?>

<div class="emu-user-progress-wrapper">
    
    <!-- HEADER SECTION (REVISED LABELS & TITLES) -->
    <div class="emu-progress-header mb-4">
        <div class="emu-progress-eyebrow mb-1">
            <span class="emu-progress-dot"></span>
            <span>ACTIVITY</span>
        </div>
        <h2 class="emu-progress-section-title">Progress Belajarmu</h2>
        <p class="emu-progress-section-sub">Lihat riwayat belajarmu dan mari lanjutkan belajarnya sekarang.</p>
    </div>

    <!-- 1. PRIMARY HERO BENTO CARD: TERAKHIR DIPELAJARI (HIGHLIGHTED) -->
    <div class="emu-continue-hero-card mb-4">
        <?php if ($hasContinue): ?>
            <div class="d-flex flex-column flex-md-row justify-content-md-between align-items-md-center gap-2 mb-2">
                <span class="emu-continue-tagline">TERAKHIR DIPELAJARI</span>
                <span class="emu-continue-percent-badge"><?= $continuePercent ?>% Selesai</span>
            </div>

            <!-- Content Highlight: Judul Materi Dibuat Dominan & Besar -->
            <div class="mb-3">
                <span class="emu-continue-type-badge mb-2 d-inline-block"><?= htmlspecialchars($continueType, ENT_QUOTES, 'UTF-8') ?></span>
                <h3 class="emu-continue-title-highlight mb-1"><?= htmlspecialchars($continueTitle, ENT_QUOTES, 'UTF-8') ?></h3>
            </div>

            <div class="emu-progress-track mb-3">
                <div class="emu-progress-bar-fill" style="width: <?= $continuePercent ?>%;"></div>
            </div>

            <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 pt-1">
                <span class="emu-continue-time">
                    <i class="bi bi-clock-history me-1"></i> <?= htmlspecialchars($continueTime, ENT_QUOTES, 'UTF-8') ?>
                </span>
                <a href="<?= htmlspecialchars($continueUrl, ENT_QUOTES, 'UTF-8') ?>" class="btn-emu-login-red">
                    <span>Lanjutkan Belajar</span>
                    <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        <?php else: ?>
            <div class="py-2 text-center text-sm-start">
                <span class="emu-continue-tagline mb-2 d-block">TERAKHIR DIPELAJARI</span>
                <h3 class="emu-continue-title-highlight mb-2">Belum Ada Riwayat Belajar</h3>
                <p class="emu-continue-desc mb-3">Pilih modul materi pertama kamu untuk mulai mencatat progres belajar secara otomatis.</p>
                <a href="<?= $getUrl('materials') ?>" class="btn-emu-login-red">
                    <span>Mulai Belajar Pertama</span>
                    <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        <?php endif; ?>
    </div>

    <!-- 2. MODULES PROGRESS CARDS (REVISED: RINGKASAN CAPAIAN) -->
    <div class="mb-4">
        <h3 class="emu-subsection-title mb-3">Catatan Belajar</h3>
        
        <div class="row g-3">
            <!-- Card Materi -->
            <div class="col-6 col-lg-3">
                <a href="<?= $getUrl('materials') ?>" class="emu-progress-mini-card">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="emu-mini-card-label"><i class="bi bi-journal-bookmark me-1"></i> Materi</span>
                        <span class="emu-mini-card-percent"><?= $materiPercent ?>%</span>
                    </div>
                    <div class="emu-mini-card-value mb-2">
                        <?= $snapshot['materi_completed'] ?> <span class="emu-total-muted">/ <?= $snapshot['total_materi'] ?></span>
                    </div>
                    <div class="emu-progress-track-sm">
                        <div class="emu-progress-bar-fill" style="width: <?= $materiPercent ?>%;"></div>
                    </div>
                </a>
            </div>

            <!-- Card Kuis -->
            <div class="col-6 col-lg-3">
                <a href="<?= $getUrl('quiz') ?>" class="emu-progress-mini-card">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="emu-mini-card-label"><i class="bi bi-patch-check me-1"></i> Kuis</span>
                        <span class="emu-mini-card-percent"><?= $quizPercent ?>%</span>
                    </div>
                    <div class="emu-mini-card-value mb-2">
                        <?= $snapshot['quiz_completed'] ?> <span class="emu-total-muted">/ <?= $snapshot['total_quiz'] ?></span>
                    </div>
                    <div class="emu-progress-track-sm">
                        <div class="emu-progress-bar-fill" style="width: <?= $quizPercent ?>%;"></div>
                    </div>
                </a>
            </div>

            <!-- Card Flashcard -->
            <div class="col-6 col-lg-3">
                <a href="<?= $getUrl('flashcard') ?>" class="emu-progress-mini-card">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="emu-mini-card-label"><i class="bi bi-layers me-1"></i> Flashcard</span>
                        <span class="emu-mini-card-percent"><?= $flashcardPercent ?>%</span>
                    </div>
                    <div class="emu-mini-card-value mb-2">
                        <?= $snapshot['flashcard_learned'] ?> <span class="emu-total-muted">/ <?= $snapshot['total_flashcard'] ?></span>
                    </div>
                    <div class="emu-progress-track-sm">
                        <div class="emu-progress-bar-fill" style="width: <?= $flashcardPercent ?>%;"></div>
                    </div>
                </a>
            </div>

            <!-- Card Kosakata -->
            <div class="col-6 col-lg-3">
                <a href="<?= $getUrl('dictionary') ?>" class="emu-progress-mini-card">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="emu-mini-card-label"><i class="bi bi-translate me-1"></i> Kosakata</span>
                        <span class="emu-mini-card-percent"><?= $vocabPercent ?>%</span>
                    </div>
                    <div class="emu-mini-card-value mb-2">
                        <?= $snapshot['vocab_learned'] ?> <span class="emu-total-muted">/ <?= $snapshot['total_vocab'] ?></span>
                    </div>
                    <div class="emu-progress-track-sm">
                        <div class="emu-progress-bar-fill" style="width: <?= $vocabPercent ?>%;"></div>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <!-- 3. LOWER BENTO SECTION: AKTIVITAS TERAKHIR & HASIL KUIS -->
    <div class="row g-4 align-items-stretch">
        
        <!-- Sisi Kiri: Aktivitas Terakhir (Timeline Clean Layout) -->
        <div class="col-lg-8">
            <div class="emu-dashboard-panel h-100 d-flex flex-column justify-content-between">
                <div>
                    <h3 class="emu-subsection-title mb-3">Aktivitas Terakhir</h3>
                    
                    <div class="emu-timeline-scroll-container">
                        <?php if (!empty($timeline)): ?>
                            <div class="emu-timeline">
                                <?php foreach ($timeline as $item): ?>
                                    <div class="emu-timeline-entry">
                                        <div class="emu-timeline-dot"></div>
                                        <div class="d-flex align-items-center justify-content-between gap-2">
                                            <div class="text-truncate">
                                                <div class="emu-timeline-title text-truncate"><?= htmlspecialchars($item['title'] ?? '', ENT_QUOTES, 'UTF-8') ?></div>
                                                <span class="emu-timeline-type"><?= htmlspecialchars($item['type'] ?? '', ENT_QUOTES, 'UTF-8') ?></span>
                                            </div>
                                            <span class="emu-timeline-time">
                                                <?= htmlspecialchars($item['time'] ?? 'Baru saja', ENT_QUOTES, 'UTF-8') ?>
                                            </span>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="py-4 text-center">
                                <p class="emu-empty-text mb-2">Belum ada aktivitas belajar yang terekam.</p>
                                <a href="<?= $getUrl('materials') ?>" class="emu-empty-link">
                                    Mulai Belajar Sekarang &rarr;
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sisi Kanan: Hasil Kuis (Modern Clean Design) -->
        <div class="col-lg-4">
            <div class="emu-dashboard-panel h-100 d-flex flex-column justify-content-between text-center text-lg-start">
                <div>
                    <h3 class="emu-subsection-title mb-3">Hasil Kuis</h3>
                    
                    <div class="emu-quiz-score-box p-3 my-2 text-center rounded-emu-md">
                        <span class="emu-score-number">
                            <?= number_format($quizStats['avg_score'], ($quizStats['avg_score'] == (int)$quizStats['avg_score'] ? 0 : 1)) ?>
                        </span>
                        <span class="emu-score-label d-block">Rata-rata Nilai Kuis</span>
                    </div>

                    <div class="emu-quiz-meta-info py-2 my-2">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="emu-meta-label">Total Kuis Diselesaikan</span>
                            <span class="emu-meta-value"><?= $quizStats['quiz_completed'] ?> / <?= $quizStats['total_quizzes'] ?></span>
                        </div>
                    </div>
                </div>

                <div class="pt-2">
                    <a href="<?= $getUrl('quiz') ?>" class="btn-emu-outline w-100 text-center">
                        Terus Berlatih <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>

    </div>

</div>