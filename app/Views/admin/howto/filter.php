<?php
/**
 * Sub-view: How-To Filter Component - EMU Japan
 * File: app/Views/admin/howto/filter.php
 */

use App\Constants\ContentStatus;

$searchVal       = htmlspecialchars($filters['search'] ?? '', ENT_QUOTES, 'UTF-8');
$selectedStatus  = isset($filters['status']) && $filters['status'] !== '' ? (int)$filters['status'] : '';
$selectedSort    = strtolower($filters['sort'] ?? 'asc');

$hasActiveFilter = !empty($searchVal) || $selectedStatus !== '' || $selectedSort !== 'asc';
?>

<div class="admin-filter mb-4">
    <form method="GET" action="<?= BASE_URL ?>admin/howto" id="howtoFilterForm" class="w-100" onsubmit="return false;">
        <div class="row g-2 align-items-center">
            
            <!-- 1. Search Bar -->
            <div class="col-12 col-md-5">
                <div class="admin-filter-search">
                    <i class="bi bi-search" aria-hidden="true"></i>
                    <input type="text" 
                           name="search" 
                           id="searchInput" 
                           class="form-control-admin" 
                           placeholder="Cari judul, ringkasan, atau isi panduan..." 
                           value="<?= $searchVal ?>"
                           autocomplete="off">
                </div>
            </div>

            <!-- 2. Status -->
            <div class="col-6 col-md-3">
                <select name="status" id="filterStatus" class="form-select-admin">
                    <option value="">Semua Status</option>
                    <?php foreach (ContentStatus::options() as $val => $lbl): ?>
                        <option value="<?= $val ?>" <?= $selectedStatus === $val ? 'selected' : '' ?>>
                            <?= $lbl ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- 3. Urutkan & Reset Button -->
            <div class="col-6 col-md-4 d-flex gap-2 justify-content-end ms-auto">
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