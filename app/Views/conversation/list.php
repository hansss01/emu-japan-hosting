<?php
/**
 * View Component: Daftar Kategori & Item Percakapan
 * File: app/Views/conversation/list.php
 * System: EMU Japan Design System v2.3
 */

$categories = $categories ?? [];
$baseUrl    = rtrim(defined('BASE_URL') ? BASE_URL : '', '/');

// Mapping Hirarki Standar Level JLPT
$jlptOrder = ['N5' => 1, 'N4' => 2, 'N3' => 3, 'N2' => 4, 'N1' => 5];
?>

<div class="conversation-categories-grid" id="conversationCategoryGrid">
    <?php if (!empty($categories)): ?>
        <?php foreach ($categories as $index => $category): ?>
            <?php 
            $conversations = $category['conversations'] ?? [];
            if (empty($conversations)) continue;

            $catTotal     = (int)($category['total_conversation'] ?? count($conversations));
            $catCompleted = (int)($category['completed_conversation'] ?? 0);
            $levelList    = [];

            // Deteksi Level dari List Percakapan
            foreach ($conversations as $conv) {
                $lvl = '';
                if (!empty($conv['level_code'])) {
                    $lvl = strtoupper(trim($conv['level_code']));
                } elseif (!empty($conv['level_name'])) {
                    $lvl = strtoupper(trim($conv['level_name']));
                } elseif (!empty($conv['level_id'])) {
                    $lvl = 'N' . (int)$conv['level_id'];
                }

                $lvl = trim(str_replace('JLPT', '', $lvl));

                if (!empty($lvl) && isset($jlptOrder[$lvl])) {
                    $levelList[$lvl] = $jlptOrder[$lvl];
                }
            }

            // Deteksi Label Range Level Kategori Ringkas (N5 / N5 - N3)
            $levelBadgeText = '';
            if (!empty($levelList)) {
                asort($levelList);
                $sortedLevels = array_keys($levelList);

                if (count($sortedLevels) === 1) {
                    $levelBadgeText = reset($sortedLevels);
                } else {
                    $firstLevel = reset($sortedLevels);
                    $lastLevel  = end($sortedLevels);
                    $levelBadgeText = $firstLevel . ' – ' . $lastLevel;
                }
            }

            $catProgress = $catTotal > 0 ? (int)round(($catCompleted / $catTotal) * 100) : 0;
            $collapseId  = "convCollapse_" . (int)($category['id'] ?? $index);
            $isOpen      = ($index === 0);
            $catIcon     = $category['icon'] ?? 'bi bi-chat-quote-fill';
            $catName     = function_exists('e') ? e($category['title'] ?? $category['name'] ?? '') : htmlspecialchars($category['title'] ?? $category['name'] ?? '', ENT_QUOTES, 'UTF-8');
            $catDesc     = function_exists('e') ? e($category['description'] ?? '') : htmlspecialchars($category['description'] ?? '', ENT_QUOTES, 'UTF-8');
            ?>

            <div class="category-learning-card mb-3" data-category-id="<?= (int)($category['id'] ?? $index) ?>">
                <!-- Header Kategori -->
                <div class="category-header p-3 p-md-4 cursor-pointer"
                     data-bs-toggle="collapse"
                     data-bs-target="#<?= $collapseId ?>"
                     role="button"
                     aria-expanded="<?= $isOpen ? 'true' : 'false' ?>"
                     aria-controls="<?= $collapseId ?>">

                    <div class="d-flex align-items-center justify-content-between gap-2 gap-md-3">
                        
                        <!-- Bagian Kiri: Icon (Desktop) + Judul Kategori -->
                        <div class="category-content-left d-flex align-items-center gap-2-5 gap-md-3 min-w-0 flex-grow-1">
                            
                            <!-- Icon Avatar (Desktop Only) -->
                            <div class="category-icon-avatar d-none d-md-flex flex-shrink-0">
                                <i class="<?= function_exists('e') ? e($catIcon) : htmlspecialchars($catIcon, ENT_QUOTES, 'UTF-8') ?>"></i>
                            </div>
                            
                            <div class="min-w-0 flex-grow-1 overflow-hidden">
                                <h2 class="category-title h6 mb-1 text-truncate">
                                    <?= $catName ?>
                                </h2>

                                <!-- Deskripsi HANYA di Desktop (Mobile disembunyikan agar bersih) -->
                                <?php if (!empty($catDesc)): ?>
                                    <p class="category-desc mb-1 text-truncate d-none d-md-block">
                                        <?= $catDesc ?>
                                    </p>
                                <?php endif; ?>

                                <!-- Info Ringkas: XX dari XX Selesai -->
                                <span class="category-counter-text">
                                    <?= $catCompleted ?> / <?= $catTotal ?> Selesai
                                </span>
                            </div>
                        </div>

                        <!-- Bagian Kanan: Badge Level + Badge Persentase + Chevron Sejajar -->
                        <div class="category-indicators-right d-flex align-items-center gap-1-5 gap-md-2 flex-shrink-0 ms-2">
                            
                            <?php if (!empty($levelBadgeText)): ?>
                                <span class="category-level-badge-red">
                                    <?= $levelBadgeText ?>
                                </span>
                            <?php endif; ?>

                            <span class="category-percent-badge">
                                <?= $catProgress ?>%
                            </span>

                            <div class="toggle-icon-wrapper flex-shrink-0 ms-1">
                                <i class="bi bi-chevron-down toggle-icon"></i>
                            </div>
                        </div>

                    </div>

                    <!-- Progress Bar Kategori -->
                    <div class="progress category-progress mt-3">
                        <div class="progress-bar"
                             role="progressbar"
                             style="width: <?= $catProgress ?>%;"
                             aria-valuenow="<?= $catProgress ?>"
                             aria-valuemin="0"
                             aria-valuemax="100">
                        </div>
                    </div>
                </div>

                <!-- Collapse List Percakapan -->
                <div class="collapse <?= $isOpen ? 'show' : '' ?>" id="<?= $collapseId ?>">
                    <div class="card-body p-3 p-md-4 pt-2">
                        
                        <!-- Segmented Level Switcher (Semua Level, N5, N4, N3, N2, N1) -->
                        <div class="category-level-switcher mb-3" onclick="event.stopPropagation();">
                            <nav class="emu-segmented-control" aria-label="Filter Level Percakapan">
                                <button type="button" class="control-item active" data-filter-level="ALL">Semua Level</button>
                                <button type="button" class="control-item" data-filter-level="N5">N5</button>
                                <button type="button" class="control-item" data-filter-level="N4">N4</button>
                                <button type="button" class="control-item" data-filter-level="N3">N3</button>
                                <button type="button" class="control-item" data-filter-level="N2">N2</button>
                                <button type="button" class="control-item" data-filter-level="N1">N1</button>
                            </nav>
                        </div>

                        <!-- List Percakapan -->
                        <div class="conversation-items-list d-flex flex-column gap-2">
                            <?php foreach ($conversations as $conversation): ?>
                                <?php 
                                $isCompleted = !empty($conversation['is_completed']);
                                $convId      = $conversation['id'] ?? '';
                                $convSlug    = $conversation['slug'] ?? $convId;
                                $convUrl     = function_exists('url') ? url('conversation/' . $convSlug) : $baseUrl . '/conversation/' . $convSlug;

                                $rawLevel  = $conversation['level_code'] ?? $conversation['level_name'] ?? 'N5';
                                $levelCode = strtoupper(trim(str_replace('JLPT', '', $rawLevel)));
                                $titleSafe = function_exists('e') ? e($conversation['title'] ?? '') : htmlspecialchars($conversation['title'] ?? '', ENT_QUOTES, 'UTF-8');
                                ?>

                                <div class="conversation-item-wrapper" 
                                     data-completed="<?= $isCompleted ? '1' : '0' ?>"
                                     data-level="<?= function_exists('e') ? e($levelCode) : htmlspecialchars($levelCode, ENT_QUOTES, 'UTF-8') ?>">
                                    
                                    <a href="<?= $convUrl ?>" 
                                       class="conversation-item-row d-flex justify-content-between align-items-center p-3 rounded-3 text-decoration-none transition-all <?= $isCompleted ? 'is-completed' : '' ?>">
                                        
                                        <!-- Bagian Kiri: Bullet Status & Judul -->
                                        <div class="conversation-content-left d-flex align-items-center gap-2 gap-md-3">
                                            <span class="conversation-status-bullet flex-shrink-0 <?= $isCompleted ? 'is-done' : '' ?>">
                                                <?php if ($isCompleted): ?>
                                                    <i class="bi bi-check-lg"></i>
                                                <?php endif; ?>
                                            </span>

                                            <span class="conversation-title text-truncate">
                                                <?= $titleSafe ?>
                                            </span>
                                        </div>

                                        <!-- Bagian Kanan: Level Badge & Status -->
                                        <div class="conversation-indicators-right d-flex align-items-center gap-2 flex-shrink-0 ms-2">
                                            <span class="conversation-level-badge flex-shrink-0">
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

                        <!-- Empty State Per Kategori -->
                        <div class="level-empty-state d-none text-center py-4 text-muted small">
                            <i class="bi bi-chat-square-x fs-4 d-block mb-1 text-danger"></i>
                            Tidak ada percakapan untuk level ini.
                        </div>

                    </div>
                </div>
            </div>
        <?php endforeach; ?>

        <!-- Filter Empty State (Global) -->
        <div id="filterEmptyState" class="card border-0 shadow-sm rounded-4 p-4 p-md-5 text-center bg-white my-3 d-none">
            <div class="mb-2 text-muted opacity-50">
                <i class="bi bi-search fs-1"></i>
            </div>
            <h3 class="fw-bold text-dark fs-6 mb-1">Percakapan Tidak Ditemukan</h3>
            <p class="text-muted small mb-0">Coba ubah kombinasi status atau level filter kamu.</p>
        </div>Q
    <?php else: ?>
        <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 text-center bg-white">
            <div class="mb-2 text-danger opacity-75">
                <i class="bi bi-chat-square-text fs-1"></i>
            </div>
            <h3 class="fw-bold text-dark fs-6 mb-1">Belum Ada Percakapan</h3>
            <p class="text-muted small mb-0">Materi percakapan bahasa Jepang sedang dipersiapkan.</p>
        </div>
    <?php endif; ?>
</div>
<script src="<?= function_exists('asset') ? asset('js/pages/conversation/list.js') : '/assets/js/pages/conversation/list.js' ?>?v=<?= time() ?>"></script>