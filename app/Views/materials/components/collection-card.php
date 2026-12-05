<?php
/**
 * Component: Bento Book Collection Card (Mode Cover Buku Modern v2.5)
 * File: app/Views/materials/components/collection-card.php
 * System: EMU Japan Design System v2.3
 */

$category = $category ?? $collection ?? [];

// Filter materi terpublikasi & hitung statistik progres
$publishedMaterials = array_filter($category['materials'] ?? [], function($m) {
    return isset($m['status']) && (int)$m['status'] === 1;
});

$catTotal     = (int)($category['total_material'] ?? count($publishedMaterials));
$catCompleted = (int)($category['completed_material'] ?? 0);
$catProgress  = (int)($category['progress'] ?? ($catTotal > 0 ? min(100, (int)round(($catCompleted / $catTotal) * 100)) : 0));

// Mapping Range Level JLPT
$jlptOrder = ['N5' => 1, 'N4' => 2, 'N3' => 3, 'N2' => 4, 'N1' => 5];
$levelList = [];

foreach ($publishedMaterials as $mat) {
    $lvl = '';
    if (!empty($mat['level_code'])) {
        $lvl = strtoupper(trim($mat['level_code']));
    } elseif (!empty($mat['level_name'])) {
        $lvl = strtoupper(trim($mat['level_name']));
    } elseif (!empty($mat['level_id'])) {
        $lvl = 'N' . (int)$mat['level_id'];
    }

    $lvl = trim(str_replace('JLPT', '', $lvl));

    if (!empty($lvl) && isset($jlptOrder[$lvl])) {
        $levelList[$lvl] = $jlptOrder[$lvl];
    }
}

$levelsText = 'N5 - N1';
if (!empty($levelList)) {
    asort($levelList);
    $sortedLevels = array_keys($levelList);
    if (count($sortedLevels) === 1) {
        $levelsText = reset($sortedLevels);
    } else {
        $levelsText = reset($sortedLevels) . ' – ' . end($sortedLevels);
    }
}

$catName = function_exists('e') ? e($category['name'] ?? $category['title'] ?? 'Modul') : htmlspecialchars($category['name'] ?? $category['title'] ?? 'Modul', ENT_QUOTES, 'UTF-8');
$catDesc = function_exists('e') ? e($category['description'] ?? '') : htmlspecialchars($category['description'] ?? '', ENT_QUOTES, 'UTF-8');
$catSlug = $category['slug'] ?? $category['id'] ?? '';
$catUrl  = function_exists('url') ? url('materials/category/' . $catSlug) : '#';

// Gradasi Soft Warna Sampul Buku Khas EMU Japan (Harmonis & Soft)
$bgAccents = [
    'linear-gradient(135deg, #FFF5F5 0%, #FED7D7 100%)', // Crimson Soft
    'linear-gradient(135deg, #FDF2F2 0%, #F87171 100%)', // Coral Soft
    'linear-gradient(135deg, #FFF5F7 0%, #FBCFE8 100%)', // Sakura Soft
    'linear-gradient(135deg, #FEF3C7 0%, #FDE68A 100%)', // Amber Soft
    'linear-gradient(135deg, #F3F4F6 0%, #E5E7EB 100%)'  // Slate Soft
];
$randomBg = $bgAccents[((int)($category['id'] ?? 0)) % count($bgAccents)];
?>

<div class="bento-book-card border-emu rounded-emu-lg bg-white shadow-emu-sm overflow-hidden d-flex flex-column h-100 transition-all">
    
    <!-- 1. Header Sampul Buku (Banner Lebih Tinggi: 110px) -->
    <div class="bento-card-banner position-relative p-3 p-sm-4 d-flex align-items-start justify-content-end overflow-hidden flex-shrink-0" style="background: <?= $randomBg ?>;">
        
        <!-- Efek Garis Jilid Buku (Book Spine) Kiri -->
        <div class="book-spine-line"></div>

        <!-- Watermark Tulisan Kanji Jepang di Background Banner -->
        <span class="banner-watermark-kanji position-absolute unselectable" aria-hidden="true">日本語</span>

        <!-- Badge Jumlah Bab (Di Kanan Atas) -->
        <span class="badge bg-white text-emu-red shadow-xs rounded-pill px-3 py-1.5 fw-bold extra-small z-1 d-inline-flex align-items-center gap-1 border border-emu-light">
            <i class="bi bi-journal-text"></i>
            <span><?= $catTotal ?> Bab</span>
        </span>

    </div>

    <!-- 2. Konten Utama Buku (Flex-Grow 1 untuk Mengunci Ketinggian Sama Rata) -->
    <div class="bento-card-body p-3 p-sm-4 d-flex flex-column justify-content-between flex-grow-1 bg-white">
        
        <!-- Area Teks Modul (Mengambil Sisa Ruang Flexbox) -->
        <div class="bento-card-text-wrapper flex-grow-1">
            <!-- Judul Modul / Buku -->
            <h3 class="bento-card-title h6 fw-bold text-dark mb-2 text-truncate-2" title="<?= $catName ?>">
                <?= $catName ?>
            </h3>

            <!-- Deskripsi Modul -->
            <p class="bento-card-desc extra-small text-emu-muted mb-0 text-truncate-2" title="<?= !empty($catDesc) ? $catDesc : 'Kumpulan materi pembelajaran dan referensi modul bahasa Jepang.' ?>">
                <?= !empty($catDesc) ? $catDesc : 'Kumpulan materi pembelajaran dan referensi modul bahasa Jepang.' ?>
            </p>
        </div>

        <!-- 3. Footer Kartu (Memberi Jarak mt-3 & pt-3 Agar Line Tidak Menempel) -->
        <div class="bento-card-footer mt-3 pt-3 border-top-emu-light flex-shrink-0">
            <!-- Progress Bar Baca -->
            <div class="d-flex align-items-center justify-content-between mb-1.5">
                <span class="extra-small text-emu-muted fw-medium"><?= $catCompleted ?>/<?= $catTotal ?> Selesai</span>
                <span class="extra-small fw-bold text-emu-red"><?= $catProgress ?>%</span>
            </div>
            <div class="progress category-progress mb-3" style="height: 5px;">
                <div class="progress-bar bg-emu-red" role="progressbar" style="width: <?= $catProgress ?>%;" aria-valuenow="<?= $catProgress ?>" aria-valuemin="0" aria-valuemax="100"></div>
            </div>

            <!-- Bottom Action Row: Badge Level (Kiri) & Tombol Icon Panah Minimalis (Kanan) -->
            <div class="d-flex align-items-center justify-content-between gap-2">
                <!-- Kiri Bawah: Badge Level JLPT -->
                <span class="badge bg-emu-soft text-emu-secondary extra-small px-2.5 py-1.5 rounded-emu-sm fw-semibold border border-emu-light">
                    <?= $levelsText ?>
                </span>

                <!-- Kanan Bawah: Tombol Icon Panah Minimalis -->
                <a href="<?= $catUrl ?>" class="btn-icon-arrow d-inline-flex align-items-center justify-content-center rounded-circle text-white shadow-xs" title="Buka Modul">
                    <i class="bi bi-arrow-right fs-6"></i>
                </a>
            </div>
        </div>

    </div>
</div>