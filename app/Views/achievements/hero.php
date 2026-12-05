<?php
/**
 * Hero Card Ringkasan Achievement (Diseragamkan dengan dictionary/header.php)
 */
$unlocked = (int)($unlockedCount ?? 0);
$total    = (int)($totalBadges ?? 0);
$percent  = $total > 0 ? round(($unlocked / $total) * 100) : 0;
?>

<!-- Header & Progress Statistik Terintegrasi (EMU Standard) -->
<div class="achievement-hero-card card border-0 rounded-4 p-3 p-md-4 mb-4 bg-white shadow-sm position-relative overflow-hidden">
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3 mb-3">
        <div>
            <!-- Eyebrow Tag -->
            <div class="snapshot-eyebrow d-inline-flex align-items-center gap-2 mb-2 small">
                <i class="bi bi-trophy-fill text-danger fs-5"></i>
                <span class="fw-bold text-uppercase letter-spacing-1 text-danger">ACHIEVEMENT</span>
            </div>

            <!-- Judul & Subtitle -->
            <h1 class="achievement-hero-title mb-1 fs-4 fw-bold text-dark">Pencapaian Saya</h1>
            <p class="achievement-hero-sub text-muted mb-0 small">
                <strong class="text-dark"><?= $unlocked ?></strong> dari <strong class="text-dark"><?= $total ?></strong> Badge Penghargaan Telah Terbuka
            </p>
        </div>

        <!-- Indikator Persentase Kanan -->
        <div class="text-start text-sm-end flex-shrink-0">
            <span class="achievement-progress-percent fw-bold text-danger d-block fs-4">
                <?= $percent ?>%
            </span>
            <span class="text-muted small mb-0 fw-medium">Terbuka</span>
        </div>
    </div>

    <!-- Mini Smooth Progress Bar -->
    <div class="progress achievement-hero-progress rounded-pill bg-light" style="height: 6px;">
        <div class="progress-bar bg-danger rounded-pill transition-all" 
             role="progressbar" 
             style="width: <?= $percent ?>%;" 
             aria-valuenow="<?= $percent ?>" 
             aria-valuemin="0" 
             aria-valuemax="100">
        </div>
    </div>
</div>