<?php
/**
 * View Component: Hero Progress Belajar Materi Pembelajaran
 * File: app/Views/materials/components/hero.php
 * System: EMU Japan Design System v2.3
 */

// Inisialisasi variabel fallback untuk static analysis & keamanan runtime
$completedMaterials = (int) ($completedMaterials ?? $overall['completed'] ?? 0);
$totalMaterials     = (int) ($totalMaterials ?? $overall['total'] ?? 0);
$globalPercentage   = (int) ($globalPercentage ?? ($totalMaterials > 0 ? min(100, (int) round(($completedMaterials / $totalMaterials) * 100)) : 0));
?>

<div class="materials-hero-card mb-4" id="materialsHero">
    <div class="position-relative z-1">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2 gap-md-3 mb-3">
            
            <!-- Box Teks Rata Kiri -->
            <div class="text-start">
                <div class="snapshot-eyebrow d-inline-flex align-items-center gap-2 mb-1 mb-md-2">
                    <i class="bi bi-journal-bookmark-fill text-danger"></i>
                    <span class="fw-bold text-uppercase letter-spacing-1 text-danger">MODUL</span>
                </div>

                <h1 class="materials-hero-title mb-1 h3">Materi Pembelajaran</h1>
                <p class="materials-hero-sub text-muted mb-0 small">
                    Materi tersusun secara sistematis untuk mendampingi proses belajar bertahap kamu.
                </p>
            </div>

            <!-- Progress Counter (Mobile: Row Ringkas Horizontal, Desktop: Stacked Rata Kanan) -->
            <div class="materials-stats-wrapper flex-shrink-0">
                <div class="stat-percent-box">
                    <span class="materials-progress-percent lh-1 d-block" id="global-percent-display">
                        <?= $globalPercentage ?>%
                    </span>
                </div>
                <div class="stat-text-box">
                    <p class="text-muted small mb-0">
                        <strong class="text-dark"><?= function_exists('e') ? e($completedMaterials) : htmlspecialchars((string) $completedMaterials, ENT_QUOTES, 'UTF-8') ?></strong> 
                        dari 
                        <strong class="text-dark"><?= function_exists('e') ? e($totalMaterials) : htmlspecialchars((string) $totalMaterials, ENT_QUOTES, 'UTF-8') ?></strong> Selesai
                    </p>
                </div>
            </div>

        </div>

        <!-- Mini Smooth Progress Bar -->
        <div class="progress materials-hero-progress">
            <div class="progress-bar" 
                 role="progressbar" 
                 style="width: <?= $globalPercentage ?>%;" 
                 aria-valuenow="<?= $globalPercentage ?>" 
                 aria-valuemin="0" 
                 aria-valuemax="100">
            </div>
        </div>
    </div>
</div>