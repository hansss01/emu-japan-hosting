<?php
/**
 * Sub-view: Flashcards Filter Component - EMU Japan
 * File: app/Views/admin/flashcards/filter.php
 */

use App\Constants\ContentStatus;

$searchVal       = htmlspecialchars($filters['search'] ?? '', ENT_QUOTES, 'UTF-8');
$selectedLevel   = (int) ($filters['level_id'] ?? 0);
$selectedStatus  = isset($filters['status']) && $filters['status'] !== '' ? (int)$filters['status'] : '';
$selectedSort    = strtolower($filters['sort'] ?? 'asc');

$hasActiveFilter = !empty($searchVal) || !empty($selectedLevel) || $selectedStatus !== '' || $selectedSort !== 'asc';
?>

<div class="admin-filter mb-4">
    <form method="GET" action="<?= BASE_URL ?>admin/flashcards" id="flashcardsFilterForm" class="w-100" onsubmit="return false;">
        <div class="row g-2 align-items-center">
            
            <!-- 1. Search Bar -->
            <div class="col-12 col-md-4">
                <div class="admin-filter-search">
                    <i class="bi bi-search" aria-hidden="true"></i>
                    <input type="text" 
                           name="search" 
                           id="searchInput" 
                           class="form-control-admin" 
                           placeholder="Cari kanji, arti, onyomi, kunyomi..." 
                           value="<?= $searchVal ?>"
                           autocomplete="off">
                </div>
            </div>

            <!-- 2. Level JLPT -->
            <div class="col-6 col-md-2">
                <select name="level_id" id="filterLevel" class="form-select-admin">
                    <option value="">Semua Level</option>
                    <?php if (!empty($levels)): ?>
                        <?php foreach ($levels as $lvl): ?>
                            <option value="<?= (int)$lvl['id'] ?>" <?= $selectedLevel === (int)$lvl['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($lvl['name'], ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>

            <!-- 3. Status -->
            <div class="col-6 col-md-2">
                <select name="status" id="filterStatus" class="form-select-admin">
                    <option value="">Semua Status</option>
                    <?php foreach (ContentStatus::options() as $val => $lbl): ?>
                        <option value="<?= $val ?>" <?= $selectedStatus === $val ? 'selected' : '' ?>>
                            <?= $lbl ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- 4. Urutkan & Reset Button -->
            <div class="col-12 col-md-4 d-flex gap-2 justify-content-end ms-auto">
                <select name="sort" id="filterSort" class="form-select-admin">
                    <option value="asc" <?= $selectedSort === 'asc' ? 'selected' : '' ?>>Urutan Posisi (1, 2, 3...)</option>
                    <option value="desc" <?= $selectedSort === 'desc' ? 'selected' : '' ?>>Terbaru ↓</option>
                </select>

                <button type="button" id="resetFilterBtn" class="btn-admin btn-admin-secondary text-nowrap <?= !$hasActiveFilter ? 'd-none' : '' ?>" title="Reset Filter">
                    <i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i>
                    <span>Reset</span>
                </button>
            </div>

        </div>
    </form>
</div>