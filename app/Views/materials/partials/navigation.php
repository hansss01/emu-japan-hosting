<?php
/**
 * View Component: Module Bottom Navigation (Prev / Next)
 * File: app/Views/materials/components/navigation.php
 * System: EMU Japan Design System v2.3
 * 
 * @var array|null $previous 
 * @var array|null $next 
 * @var array|null $material 
 */

$baseUrl = rtrim(defined('BASE_URL') ? BASE_URL : '', '/');

// Helper URL Generator Safe
$getNavUrl = function($item) use ($baseUrl) {
    if (empty($item)) {
        return function_exists('url') ? url('materials') : $baseUrl . '/materials';
    }
    $targetSlug = $item['slug'] ?? $item['id'] ?? '';
    return function_exists('url') ? url('materials/' . $targetSlug) : $baseUrl . '/materials/' . $targetSlug;
};

$prevUrl   = $getNavUrl($previous);
$nextUrl   = $getNavUrl($next);

$prevTitle = !empty($previous['title']) 
    ? (function_exists('e') ? e($previous['title']) : htmlspecialchars($previous['title'], ENT_QUOTES, 'UTF-8'))
    : 'Daftar Materi';

$nextTitle = !empty($next['title']) 
    ? (function_exists('e') ? e($next['title']) : htmlspecialchars($next['title'], ENT_QUOTES, 'UTF-8'))
    : 'Semua Materi';
?>

<!-- NAVIGATION (PREVIOUS / NEXT) -->
<nav class="material-navigation pt-3 border-top-emu-light" aria-label="Navigasi Materi">
    <div class="row g-2.5 g-md-3">

        <!-- TOMBOL SEBELUMNYA (KIRI) -->
        <div class="col-6">
            <a href="<?= $prevUrl ?>" class="nav-card-link text-decoration-none d-block h-100">
                <div class="nav-card p-3 rounded-emu-lg border-emu bg-white shadow-emu-sm hover-border-emu-red transition-all d-flex flex-column justify-content-between h-100">
                    <span class="extra-small text-emu-muted fw-semibold d-inline-flex align-items-center gap-1 mb-1">
                        <i class="bi bi-arrow-left fs-6"></i>
                        <span><?= $previous ? 'Sebelumnya' : 'Kembali' ?></span>
                    </span>
                    <div class="fw-bold text-dark text-truncate extra-small fs-md-6 lh-sm">
                        <?= $prevTitle ?>
                    </div>
                </div>
            </a>
        </div>

        <!-- TOMBOL BERIKUTNYA (KANAN) -->
        <div class="col-6 text-end">
            <a href="<?= $nextUrl ?>" class="nav-card-link text-decoration-none d-block h-100">
                <div class="nav-card p-3 rounded-emu-lg border-emu bg-white shadow-emu-sm hover-border-emu-red transition-all d-flex flex-column justify-content-between h-100 align-items-end">
                    <span class="extra-small <?= $next ? 'text-emu-muted' : 'text-success' ?> fw-semibold d-inline-flex align-items-center gap-1 mb-1">
                        <span><?= $next ? 'Berikutnya' : 'Selesai Modul' ?></span>
                        <i class="bi <?= $next ? 'bi-arrow-right' : 'bi-check-circle-fill' ?> fs-6"></i>
                    </span>
                    <div class="fw-bold text-dark text-truncate extra-small fs-md-6 lh-sm text-end w-100">
                        <?= $nextTitle ?>
                    </div>
                </div>
            </a>
        </div>

    </div>
</nav>