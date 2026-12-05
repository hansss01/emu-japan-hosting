<?php
/** 
 * Component: Material Detail Header
 * File: app/Views/materials/components/header.php
 * System: EMU Japan Design System v2.3
 * 
 * @var array $material
 * @var bool $isCompleted
 */

$material    = $material ?? [];
$isCompleted = !empty($isCompleted);
$baseUrl     = rtrim(defined('BASE_URL') ? BASE_URL : '', '/');

$title       = function_exists('e') ? e($material['title'] ?? '') : htmlspecialchars($material['title'] ?? '', ENT_QUOTES, 'UTF-8');
$category    = function_exists('e') ? e($material['category_name'] ?? 'Materi') : htmlspecialchars($material['category_name'] ?? 'Materi', ENT_QUOTES, 'UTF-8');
$catSlug     = $material['category_slug'] ?? '';
$description = function_exists('e') ? e($material['description'] ?? '') : htmlspecialchars($material['description'] ?? '', ENT_QUOTES, 'UTF-8');

// Penentuan URL Kembali (Kembali ke Kategori jika tersedia, atau ke Index Utama Materials)
$backUrl     = !empty($catSlug) 
    ? (function_exists('url') ? url('materials/category/' . $catSlug) : $baseUrl . '/materials/category/' . $catSlug)
    : (function_exists('url') ? url('materials') : $baseUrl . '/materials');

$rawLevel    = $material['level_code'] ?? $material['level_name'] ?? 'N5';
$levelCode   = strtoupper(trim(str_replace('JLPT', '', $rawLevel)));
$levelBadge  = 'JLPT ' . $levelCode;
?>

<!-- Tombol Kembali Dynamic & Minimalis -->
<div class="mb-3">
    <a href="<?= $backUrl ?>" class="btn-back-link text-decoration-none text-emu-muted small d-inline-flex align-items-center gap-1.5 hover-emu-red transition-all">
        <i class="bi bi-arrow-left fs-6"></i>
        <span>Kembali ke <?= !empty($catSlug) ? 'Daftar Bab' : 'Koleksi Modul' ?></span>
    </a>
</div>

<!-- Header Detail Materi -->
<header class="material-detail-header mb-4 pb-3 border-bottom">
    
    <!-- Row Metadata Badges & Status Progress -->
    <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
        <span class="category-level-badge-red">
            <?= $levelBadge ?>
        </span>

        <span class="badge bg-emu-soft text-emu-secondary rounded-pill px-2.5 py-1 extra-small fw-semibold">
            <?= $category ?>
        </span>

        <span class="text-emu-muted extra-small">•</span>

        <div id="headerStatusWrapper" class="d-inline-flex align-items-center">
            <?php if ($isCompleted): ?>
                <span class="text-success fw-semibold extra-small d-inline-flex align-items-center gap-1.5">
                    <i class="bi bi-check-circle-fill fs-6"></i>
                    <span>Selesai</span>
                </span>
            <?php else: ?>
                <span class="text-emu-muted extra-small d-inline-flex align-items-center gap-1.5">
                    <i class="bi bi-circle fs-6"></i>
                    <span>Belum Selesai</span>
                </span>
            <?php endif; ?>
        </div>
    </div>

    <!-- Judul & Deskripsi Singkat -->
    <h1 class="material-detail-title h4 fw-bold text-dark mb-1.5 lh-sm">
        <?= $title ?>
    </h1>

    <?php if (!empty($description)): ?>
        <p class="material-detail-desc text-emu-muted small mb-0 lh-base">
            <?= $description ?>
        </p>
    <?php endif; ?>

</header>