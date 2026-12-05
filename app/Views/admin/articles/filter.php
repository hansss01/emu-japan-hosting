<?php
/**
 * Sub-view: Articles Filter Component - EMU Japan
 * File: app/Views/admin/articles/filter.php
 */

use App\Constants\ContentStatus;

$searchVal       = htmlspecialchars($filters['search'] ?? '', ENT_QUOTES, 'UTF-8');
$selectedLevel   = (int) ($filters['level_id'] ?? 0);
$selectedStatus  = isset($filters['status']) && $filters['status'] !== '' ? (int)$filters['status'] : '';
$selectedSort    = strtolower($filters['sort'] ?? 'asc');

$hasActiveFilter = !empty($searchVal) || !empty($selectedLevel) || $selectedStatus !== '' || $selectedSort !== 'asc';
?>

<div class="admin-filter mb-4">
    <form method="GET" action="<?= BASE_URL ?>admin/articles" id="articlesFilterForm" class="w-100" onsubmit="return false;">
        
        <!-- BARIS ATAS MOBILE: Search Bar & Tombol Trigger Filter -->
        <div class="d-flex d-md-none gap-2 mb-2 align-items-center">
            <div class="admin-filter-search flex-grow-1">
                <i class="bi bi-search" aria-hidden="true"></i>
                <input type="text" 
                       name="search" 
                       id="searchInputMobile"
                       class="form-control-admin search-sync" 
                       placeholder="Cari artikel..." 
                       value="<?= $searchVal ?>"
                       autocomplete="off"
                       aria-label="Cari artikel">
            </div>
            
            <button type="button" 
                    class="btn-admin btn-admin-secondary position-relative text-nowrap px-3" 
                    data-bs-toggle="collapse" 
                    data-bs-target="#mobileFilterCollapse" 
                    aria-expanded="false" 
                    aria-controls="mobileFilterCollapse">
                <i class="bi bi-funnel-fill me-1" aria-hidden="true"></i>
                <span>Filter</span>
                <?php if ($hasActiveFilter): ?>
                    <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle">
                        <span class="visually-hidden">Filter Aktif</span>
                    </span>
                <?php endif; ?>
            </button>
        </div>

        <!-- KONTAINER FILTER (Collapse di Mobile, Selalu Terbuka di Desktop) -->
        <div class="collapse d-md-block" id="mobileFilterCollapse">
            <div class="p-3 p-md-0 bg-light-subtle rounded-3 border-mobile-only mb-3 mb-md-0">
                <div class="row g-2 align-items-center">
                    
                    <!-- 1. Search Bar Utama (Khusus Desktop) -->
                    <div class="col-12 col-md-3 d-none d-md-block">
                        <div class="admin-filter-search">
                            <i class="bi bi-search" aria-hidden="true"></i>
                            <input type="text" 
                                   name="search" 
                                   id="searchInput"
                                   class="form-control-admin search-sync" 
                                   placeholder="Cari judul artikel..." 
                                   value="<?= $searchVal ?>"
                                   autocomplete="off"
                                   aria-label="Cari artikel">
                        </div>
                    </div>

                    <!-- 2. Level / Tingkatan -->
                    <div class="col-6 col-md-2">
                        <label class="form-label text-muted fs-xs d-block d-md-none mb-1">Level</label>
                        <select name="level_id" id="filterLevel" class="form-select-admin w-100">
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
                    <div class="col-6 col-md-3">
                        <label class="form-label text-muted fs-xs d-block d-md-none mb-1">Status</label>
                        <select name="status" id="filterStatus" class="form-select-admin w-100">
                            <option value="">Semua Status</option>
                            <?php foreach (ContentStatus::options() as $val => $lbl): ?>
                                <option value="<?= $val ?>" <?= $selectedStatus === $val ? 'selected' : '' ?>>
                                    <?= $lbl ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- 4. Urutkan & Tombol Reset (Flexbox Sejajar Tanpa Gap Kosong) -->
                    <div class="col-12 col-md-4">
                        <div class="d-flex gap-2 align-items-end justify-content-end w-100">
                            <div class="w-100">
                                <label class="form-label text-muted fs-xs d-block d-md-none mb-1">Urutan</label>
                                <select name="sort" id="filterSort" class="form-select-admin">
                                    <option value="asc" <?= $selectedSort === 'asc' ? 'selected' : '' ?>>Urutan Posisi (1, 2, 3...)</option>
                                    <option value="desc" <?= $selectedSort === 'desc' ? 'selected' : '' ?>>Terbaru ↓</option>
                                </select>
                            </div>

                            <button type="button" 
                                    id="resetFilterBtn" 
                                    class="btn-admin btn-admin-secondary text-nowrap flex-shrink-0 <?= !$hasActiveFilter ? 'd-none' : '' ?>" 
                                    title="Reset Filter">
                                <i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i>
                                <span class="d-none d-xl-inline ms-1">Reset</span>
                            </button>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        
    </form>
</div>