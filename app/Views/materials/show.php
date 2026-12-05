<?php
/**
 * View: Detail Materi Pembelajaran (Material Show)
 * File: app/Views/materials/show.php
 * System: EMU Japan Design System v2.3
 */

$pageTemplate = 'material-detail';
$matId        = $material['id'] ?? '';
$matSlug      = $material['slug'] ?? $matId;
$completeUrl  = function_exists('url') 
    ? url('materials/' . $matSlug . '/complete') 
    : '/materials/' . $matSlug . '/complete';
$loggedIn     = !empty($isLoggedIn);
?>

<link rel="stylesheet" href="<?= function_exists('asset') ? asset('css/pages/materials/show.css') : '/assets/css/pages/materials/show.css' ?>?v=<?= time() ?>">

<?php 
// 1. Indikator Progress Membaca (Top Progress Bar)
if (file_exists(__DIR__ . '/components/reading-progress.php')) {
    include __DIR__ . '/components/reading-progress.php';
} elseif (file_exists(__DIR__ . '/partials/reading-progress.php')) {
    include __DIR__ . '/partials/reading-progress.php';
}
?>

<main class="material-page py-4">
    <div class="container-emu">
        
        <!-- Grid Layar: 8 Kolom Konten Utama, 4 Kolom Sidebar Navigator -->
        <div class="row g-3 g-md-4">

            <!-- MAIN CONTENT AREA (KIRI) -->
            <div class="col-12 col-lg-8">
                <article class="material-main">
                    <div class="material-reading-area">

                        <!-- 2. Header Detail Materi (Judul, Level Badge, Breadcrumb) -->
                        <?php 
                        if (file_exists(__DIR__ . '/components/header.php')) {
                            include __DIR__ . '/components/header.php';
                        } elseif (file_exists(__DIR__ . '/partials/header.php')) {
                            include __DIR__ . '/partials/header.php';
                        }
                        ?>
                        
                        <!-- 3. Isi Konten Teks / Viewer PDF / Custom Reader -->
                        <?php 
                        if (file_exists(__DIR__ . '/components/content.php')) {
                            include __DIR__ . '/components/content.php';
                        } elseif (file_exists(__DIR__ . '/partials/content.php')) {
                            include __DIR__ . '/partials/content.php';
                        }
                        ?>
                        
                        <!-- 4. Card Toggle Complete (Modern Minimalist Action) -->
                        <?php 
                        if (file_exists(__DIR__ . '/components/complete-toggle.php')) {
                            include __DIR__ . '/components/complete-toggle.php';
                        } elseif (file_exists(__DIR__ . '/components/complete-action.php')) {
                            include __DIR__ . '/components/complete-action.php';
                        } elseif (file_exists(__DIR__ . '/partials/complete-action.php')) {
                            include __DIR__ . '/partials/complete-action.php';
                        }
                        ?>
                        
                        <!-- 5. Navigasi Bab Prev / Next -->
                        <?php 
                        if (file_exists(__DIR__ . '/components/navigation.php')) {
                            include __DIR__ . '/components/navigation.php';
                        } elseif (file_exists(__DIR__ . '/partials/navigation.php')) {
                            include __DIR__ . '/partials/navigation.php';
                        }
                        ?>

                    </div>
                </article>
            </div>

            <!-- SIDEBAR: LEARNING NAVIGATOR (KANAN) -->
            <div class="col-12 col-lg-4">
                <?php 
                if (file_exists(__DIR__ . '/components/sidebar.php')) {
                    include __DIR__ . '/components/sidebar.php';
                } elseif (file_exists(__DIR__ . '/partials/sidebar.php')) {
                    include __DIR__ . '/partials/sidebar.php';
                }
                ?>
            </div>

        </div>
    </div>
</main>

<script src="<?= function_exists('asset') ? asset('js/pages/materials/show.js') : '/assets/js/pages/materials/show.js' ?>?v=<?= time() ?>"></script>