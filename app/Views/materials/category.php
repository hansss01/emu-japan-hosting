<?php
/**
 * View: Detail Modul / Kategori Pembelajaran (Daftar Isi Bab)
 * File: app/Views/materials/category.php
 * System: EMU Japan Design System v2.3
 */

// Inisialisasi variabel & fallback data
$catName       = htmlspecialchars($category['name'] ?? $category['title'] ?? 'Modul Pembelajaran', ENT_QUOTES, 'UTF-8');
$catDesc       = htmlspecialchars($category['description'] ?? '', ENT_QUOTES, 'UTF-8');
$catIcon       = $category['icon'] ?? 'bi bi-journal-bookmark-fill';
$catTotal      = (int) ($totalCount ?? count($publishedMaterials ?? []));
$catCompleted  = (int) ($completedCount ?? 0);
$catProgress   = $catTotal > 0 ? (int) round(($catCompleted / $catTotal) * 100) : 0;
$baseUrl       = rtrim(defined('BASE_URL') ? BASE_URL : '', '/');
?>

<link rel="stylesheet" href="<?= function_exists('asset') ? asset('css/pages/materials/materials.css') : '/assets/css/pages/materials/materials.css' ?>?v=<?= time() ?>">

<main class="material-category-detail-page py-4">
    <div class="container-emu">
        
        <!-- BREADCRUMB NAVIGASI -->
        <div class="mb-3">
            <a href="<?= function_exists('url') ? url('materials') : $baseUrl . '/materials' ?>" class="text-decoration-none text-emu-muted small d-inline-flex align-items-center hover-emu-red transition-all">
                <i class="bi bi-arrow-left me-1.5"></i> Kembali ke Koleksi Modul
            </a>
        </div>

        <!-- 1. HERO PROGRESS HEADER MODUL (Seragam dengan Hero Components) -->
        <div class="materials-hero-card mb-4" id="categoryHero">
            <div class="position-relative z-1">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2 gap-md-3 mb-3">
                    
                    <!-- Box Teks Rata Kiri -->
                    <div class="text-start min-w-0 flex-grow-1">
                        <div class="snapshot-eyebrow d-inline-flex align-items-center gap-2 mb-1 mb-md-2">
                            <i class="<?= htmlspecialchars($catIcon, ENT_QUOTES, 'UTF-8') ?> text-danger"></i>
                            <span class="fw-bold text-uppercase letter-spacing-1 text-danger">MODUL PEMBELAJARAN</span>
                        </div>

                        <h1 class="materials-hero-title mb-1 h3 text-truncate"><?= $catName ?></h1>
                        <?php if (!empty($catDesc)): ?>
                            <p class="materials-hero-sub text-muted mb-0 small">
                                <?= $catDesc ?>
                            </p>
                        <?php endif; ?>
                    </div>

                    <!-- Progress Counter -->
                    <div class="materials-stats-wrapper flex-shrink-0">
                        <div class="stat-percent-box">
                            <span class="materials-progress-percent lh-1 d-block" id="category-percent-display">
                                <?= $catProgress ?>%
                            </span>
                        </div>
                        <div class="stat-text-box">
                            <p class="text-muted small mb-0">
                                <strong class="text-dark"><?= $catCompleted ?></strong> 
                                dari 
                                <strong class="text-dark"><?= $catTotal ?></strong> Selesai
                            </p>
                        </div>
                    </div>

                </div>

                <!-- Mini Smooth Progress Bar -->
                <div class="progress materials-hero-progress">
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

        <!-- 2. DAFTAR ISI MATERI / BAB (Card List Style Seragam) -->
        <div class="category-learning-card mb-4">
            <div class="card-body p-3 p-md-4">
                
                <!-- Header Daftar Bab -->
                <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                    <h2 class="category-title h6 mb-0 d-flex align-items-center gap-2">
                        <i class="bi bi-list-nested text-danger"></i>
                        <span>Daftar Bab & Pembahasan</span>
                    </h2>
                    <span class="category-counter-text">
                        Total <?= $catTotal ?> Bab
                    </span>
                </div>

                <?php if (!empty($publishedMaterials)): ?>
                    <!-- List Item Row Bab/Materi -->
                    <div class="materials-items-list d-flex flex-column gap-2">
                        <?php foreach ($publishedMaterials as $material): ?>
                            <?php 
                            $isCompleted = !empty($material['is_completed']);
                            $matId       = $material['id'] ?? '';
                            $matSlug     = $material['slug'] ?? $matId;
                            $matUrl      = function_exists('url') ? url('materials/' . $matSlug) : $baseUrl . '/materials/' . $matSlug;

                            $rawLevel    = $material['level_code'] ?? $material['level_name'] ?? 'N5';
                            $levelCode   = strtoupper(trim(str_replace('JLPT', '', $rawLevel)));
                            $titleSafe   = function_exists('e') ? e($material['title'] ?? '') : htmlspecialchars($material['title'] ?? '', ENT_QUOTES, 'UTF-8');
                            $contentType = $material['content_type'] ?? 'text';
                            ?>

                            <div class="material-item-wrapper" 
                                 data-completed="<?= $isCompleted ? '1' : '0' ?>" 
                                 data-level="<?= htmlspecialchars($levelCode, ENT_QUOTES, 'UTF-8') ?>">
                                
                                <a href="<?= $matUrl ?>" 
                                   class="material-item-row d-flex justify-content-between align-items-center p-3 rounded-3 text-decoration-none transition-all <?= $isCompleted ? 'is-completed' : '' ?>">
                                    
                                    <!-- Bagian Kiri: Status Bullet, Format Icon & Judul -->
                                    <div class="material-content-left d-flex align-items-center gap-2 gap-md-3 min-w-0">
                                        <span class="material-status-bullet flex-shrink-0 <?= $isCompleted ? 'is-done' : '' ?>">
                                            <?php if ($isCompleted): ?>
                                                <i class="bi bi-check-lg"></i>
                                            <?php endif; ?>
                                        </span>

                                        <!-- Indikator Berkas PDF vs Teks -->
                                        <i class="bi <?= $contentType === 'pdf' ? 'bi-file-earmark-pdf-fill text-danger' : 'bi-journal-text text-primary' ?> flex-shrink-0 fs-6" title="Format: <?= strtoupper($contentType) ?>"></i>

                                        <span class="material-title text-truncate">
                                            <?= $titleSafe ?>
                                        </span>
                                    </div>

                                    <!-- Bagian Kanan: Level Badge & Status -->
                                    <div class="material-indicators-right d-flex align-items-center gap-2 flex-shrink-0 ms-2">
                                        <span class="material-level-badge flex-shrink-0">
                                            <?= $levelCode ?>
                                        </span>

                                        <?php if ($isCompleted): ?>
                                            <span class="status-badge done-badge d-inline-flex align-items-center gap-1 flex-shrink-0">
                                                <i class="bi bi-check-circle-fill"></i>
                                                <span class="d-none d-sm-inline">Selesai</span>
                                            </span>
                                        <?php else: ?>
                                            <i class="bi bi-arrow-right action-arrow flex-shrink-0 ms-1"></i>
                                        <?php endif; ?>
                                    </div>
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <!-- Empty State jika Belum Ada Materi -->
                    <div class="text-center py-5">
                        <div class="mb-2 text-danger opacity-75">
                            <i class="bi bi-journal-x fs-1"></i>
                        </div>
                        <h3 class="fw-bold text-dark fs-6 mb-1">Belum Ada Materi</h3>
                        <p class="text-muted small mb-0">Materi atau bab untuk modul ini sedang dipersiapkan.</p>
                    </div>
                <?php endif; ?>

            </div>
        </div>

    </div>
</main>