<?php
/**
 * View Component: Kategori Percakapan (Seamless, Responsive & Safe Truncate)
 * File: app/Views/conversation/categories.php
 */

$publishedConversations = $category['conversations'] ?? [];

// Hitung total & status selesai jika belum tersedia di array $category
$catTotal     = $category['total_conversation'] ?? count($publishedConversations);
$catCompleted = $category['completed_conversation'] ?? 0;

if (!isset($category['completed_conversation'])) {
    foreach ($publishedConversations as $conv) {
        if (!empty($conv['is_completed'])) {
            $catCompleted++;
        }
    }
}

$catProgress = $category['progress'] ?? ($catTotal > 0 ? (int)round(($catCompleted / $catTotal) * 100) : 0);
$collapseId  = "convCatCollapse_" . ($category['id'] ?? ($index ?? 0));
$isOpen      = isset($index) ? ($index === 0) : true; // Kategori pertama otomatis terbuka
$catIcon     = $category['icon'] ?? 'bi bi-chat-quote';
$catName     = htmlspecialchars($category['title'] ?? $category['name'] ?? '', ENT_QUOTES, 'UTF-8');
?>

<div class="category-learning-card card border-0 rounded-emu-lg overflow-hidden mb-4 bg-white shadow-emu-sm transition-all" data-category-id="<?= (int)($category['id'] ?? 0) ?>">
    <!-- Header Kategori -->
    <div class="category-header p-3 p-md-4 cursor-pointer unselectable"
         data-bs-toggle="collapse"
         data-bs-target="#<?= $collapseId ?>"
         role="button"
         aria-expanded="<?= $isOpen ? 'true' : 'false' ?>"
         aria-controls="<?= $collapseId ?>">

        <div class="d-flex align-items-center justify-content-between gap-3">
            
            <!-- Bagian Kiri: Icon & Informasi Kategori (Dikunci dengan Truncate Agar Tidak Keluar Box) -->
            <div class="category-content-left d-flex align-items-center gap-3 min-w-0 flex-grow-1">
                <div class="category-icon-avatar flex-shrink-0 rounded-circle flex-center" style="width: 44px; height: 44px; background-color: var(--emu-red-light, #FBEAE8); color: var(--emu-red, #9D0B03);">
                    <i class="<?= htmlspecialchars($catIcon, ENT_QUOTES, 'UTF-8') ?> fs-5"></i>
                </div>
                
                <div class="min-w-0 flex-grow-1 overflow-hidden">
                    <h2 class="h6 fw-bold mb-1 text-truncate" style="color: var(--emu-text, #212529);">
                        <?= $catName ?>
                    </h2>
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <span class="small fw-medium" style="color: var(--emu-text-muted, #6C757D); font-size: 0.8125rem;">
                            <?= (int)$catCompleted ?> / <?= (int)$catTotal ?> Percakapan Selesai
                        </span>
                        <!-- Badge Persentase Mobile (< 576px) -->
                        <span class="badge rounded-emu-pill px-2 py-0.5 extra-small fw-bold d-sm-none" style="background-color: var(--emu-red-light, #FBEAE8); color: var(--emu-red, #9D0B03);">
                            <?= (int)$catProgress ?>%
                        </span>
                    </div>
                </div>
            </div>

            <!-- Bagian Kanan: Indikator Persentase Desktop & Tombol Chevron Sejajar -->
            <div class="category-indicators-right d-flex align-items-center gap-3 flex-shrink-0 ms-2">
                <div class="text-end d-none d-sm-block">
                    <span class="badge rounded-emu-pill px-2.5 py-1 small fw-bold" style="background-color: var(--emu-red-light, #FBEAE8); color: var(--emu-red, #9D0B03);">
                        <?= (int)$catProgress ?>%
                    </span>
                </div>
                <div class="toggle-icon-wrapper flex-shrink-0">
                    <i class="bi bi-chevron-down toggle-icon fs-6 transition-transform" style="color: var(--emu-text-muted, #6C757D);"></i>
                </div>
            </div>

        </div>

        <!-- Mini Progress Bar Kategori -->
        <div class="progress category-progress mt-3 rounded-pill" style="height: 6px; background-color: var(--emu-surface-soft, #F1F3F5);">
            <div class="progress-bar rounded-pill transition-all"
                 role="progressbar"
                 style="width: <?= (int)$catProgress ?>%; background-color: var(--emu-red, #9D0B03);"
                 aria-valuenow="<?= (int)$catProgress ?>"
                 aria-valuemin="0"
                 aria-valuemax="100">
            </div>
        </div>
    </div>

    <!-- Collapse List Percakapan -->
    <div class="collapse <?= $isOpen ? 'show' : '' ?>" id="<?= $collapseId ?>">
        <div class="card-body p-3 p-md-4 pt-0">
            <?php if (!empty($publishedConversations)): ?>
                <!-- List Percakapan Bersih Tanpa Garis Kaku -->
                <div class="material-items-list d-flex flex-column gap-2.5 pt-2">
                    <?php 
                    $orderNum = 1;
                    foreach ($publishedConversations as $conversation): 
                        include __DIR__ . '/item.php';
                        $orderNum++;
                    endforeach; 
                    ?>
                </div>
            <?php else: ?>
                <div class="text-center py-3 small" style="color: var(--emu-text-muted, #6C757D);">
                    Belum ada item percakapan pada kategori ini.
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
/* Kunci Flex Kiri agar Teks Judul Kategori dipaksa memotong (...) jika terlalu panjang */
.category-content-left {
    min-width: 0 !important;
    overflow: hidden;
}

/* Kunci Flex Kanan agar Indikator Persentase & Panah TIDAK PERNAH terdorong */
.category-indicators-right {
    flex-shrink: 0 !important;
}

/* Animasi Putar Tombol Toggle Chevron */
.category-learning-card [aria-expanded="true"] .toggle-icon {
    transform: rotate(180deg);
    color: var(--emu-red, #9D0B03) !important;
}

.category-learning-card .transition-transform {
    transition: transform 0.25s cubic-bezier(0.4, 0, 0.2, 1);
}

.category-learning-card .category-header {
    background-color: transparent;
    transition: background-color 0.2s ease;
}

.category-learning-card .category-header:hover {
    background-color: var(--emu-surface-soft, #F1F3F5);
}
</style>