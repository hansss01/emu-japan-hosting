<?php
/**
 * View: Index Utama Koleksi Buku & Modul Pembelajaran (Public View)
 * File: app/Views/materials/index.php
 * System: EMU Japan Design System v2.3
 */

use App\Constants\ContentStatus;

$pageTemplate = 'material-list';

// Data Progress Global
$completedMaterials = (int) ($overall['completed'] ?? 0);
$totalMaterials     = (int) ($overall['total'] ?? 0);
$globalPercentage   = $totalMaterials > 0 ? min(100, (int) round(($completedMaterials / $totalMaterials) * 100)) : 0;
?>

<link rel="stylesheet" href="<?= function_exists('asset') ? asset('css/pages/materials/materials.css') : '/assets/css/pages/materials/materials.css' ?>?v=<?= time() ?>">
<link rel="stylesheet" href="<?= function_exists('asset') ? asset('css/pages/materials/collection-card.css') : '/assets/css/pages/materials/collection-card.css' ?>?v=<?= time() ?>">

<main class="material-page py-4">
    <div class="container-emu">

        <!-- 1. Hero Progress Global -->
        <?php 
        if (file_exists(__DIR__ . '/components/hero.php')) {
            include __DIR__ . '/components/hero.php'; 
        }
        ?>

        <!-- 2. Filter Bar Universal -->
        <?php 
        if (file_exists(__DIR__ . '/components/filter.php')) {
            include __DIR__ . '/components/filter.php'; 
        }
        ?>

        <!-- 3. Grid Kategori / Modul Pembelajaran (Bento Grid 3 Kolom) -->
        <div class="row g-3 g-md-4 mt-2" id="materialsCategoryGrid">
            <?php 
            $hasCategories = false;

            if (!empty($categories)): 
                foreach ($categories as $index => $category): 
                    // Tampilkan hanya kategori yang berstatus PUBLISHED
                    if (isset($category['status']) && (int) $category['status'] !== ContentStatus::PUBLISHED) {
                        continue;
                    }

                    $hasCategories = true;
                    ?>
                    
                    <!-- Responsive Grid: 12 (HP), 6 (Tablet = 2 Kolom), 4 (Desktop = 3 Kolom) -->
                    <div class="col-12 col-sm-6 col-lg-4 d-flex align-items-stretch">
                        <?php 
                        if (file_exists(__DIR__ . '/components/collection-card.php')) {
                            include __DIR__ . '/components/collection-card.php'; 
                        }
                        ?>
                    </div>

                <?php 
                endforeach; 
            endif; 
            ?>

            <!-- Empty State jika tidak ada kategori publikasi -->
            <?php if (!$hasCategories): ?>
                <div class="col-12">
                    <?php 
                    if (file_exists(__DIR__ . '/components/empty-state.php')) {
                        include __DIR__ . '/components/empty-state.php'; 
                    } else {
                    ?>
                        <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 text-center bg-white my-3">
                            <div class="mb-2 text-muted opacity-50">
                                <i class="bi bi-journal-album fs-1"></i>
                            </div>
                            <h3 class="fw-bold text-dark fs-6 mb-1">Belum Ada Kategori Materi</h3>
                            <p class="text-muted small mb-0">Koleksi modul dan buku pembelajaran bahasa Jepang sedang dipersiapkan.</p>
                        </div>
                    <?php 
                    } 
                    ?>
                </div>
            <?php endif; ?>
        </div>

    </div>
</main>

<script src="<?= function_exists('asset') ? asset('js/pages/materials/material.js') : '/assets/js/pages/materials/material.js' ?>?v=<?= time() ?>"></script>