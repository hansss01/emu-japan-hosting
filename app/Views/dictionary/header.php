<?php
/**
 * View Partial: Header & Progress Belajar Kosakata (EMU Japan Standard)
 * File: app/Views/dictionary/header.php
 */
$learned = (int)($learnedCount ?? 0);
$total   = (int)($totalVocabulary ?? 0);
$percent = $total > 0 ? round(($learned / $total) * 100) : 0;
?>

<!-- Header & Progress Statistik Terintegrasi (EMU Standard) -->
<div class="dictionary-hero-card card border-0 rounded-4 p-3 p-md-4 mb-4 bg-white shadow-sm position-relative overflow-hidden">
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3 mb-3">
        <div>
            <!-- Eyebrow Tag -->
            <div class="snapshot-eyebrow d-inline-flex align-items-center gap-2 mb-2 small">
                <i class="bi bi-book-half text-danger fs-5"></i>
                <span class="fw-bold text-uppercase letter-spacing-1 text-danger">DICTIONARY</span>
            </div>

            <!-- Judul & Subtitle -->
            <h1 class="dictionary-hero-title mb-1 fs-4 fw-bold text-dark">Kamus Kosakata</h1>
            <p class="dictionary-hero-sub text-muted mb-0 small">
                <strong class="text-dark" id="global-learned-count"><?= $learned ?></strong> dari <strong class="text-dark" id="global-total-count"><?= $total ?></strong> Kosakata Telah Dipelajari
            </p>
        </div>

        <!-- Indikator Persentase Kanan -->
        <div class="text-start text-sm-end flex-shrink-0">
            <span class="dictionary-progress-percent fw-bold text-danger d-block fs-4" id="global-percent-display">
                <?= $percent ?>%
            </span>
            <span class="text-muted small mb-0 fw-medium">Selesai</span>
        </div>
    </div>

    <!-- Mini Smooth Progress Bar -->
    <div class="progress dictionary-hero-progress rounded-pill bg-light" style="height: 6px;">
        <div id="progress-bar-fill" 
             class="progress-bar bg-danger rounded-pill transition-all" 
             role="progressbar" 
             style="width: <?= $percent ?>%;" 
             aria-valuenow="<?= $percent ?>" 
             aria-valuemin="0" 
             aria-valuemax="100">
        </div>
    </div>
</div>