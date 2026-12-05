<?php
/**
 * Sub-view: Materials Filter Component - EMU Japan
 * File: app/Views/admin/materials/filter.php
 */

use App\Constants\ContentStatus;

$searchVal        = htmlspecialchars($filters['search'] ?? '', ENT_QUOTES, 'UTF-8');
$selectedLevel    = (int) ($filters['level_id'] ?? 0);
$selectedCategory = (int) ($filters['category_id'] ?? 0);
$selectedStatus   = isset($filters['status']) && $filters['status'] !== '' ? (int)$filters['status'] : '';
$selectedSort     = strtolower($filters['sort'] ?? 'desc');

$hasActiveFilter = !empty($searchVal) || !empty($selectedLevel) || !empty($selectedCategory) || $selectedStatus !== '' || $selectedSort !== 'desc';
?>

<div class="admin-filter mb-4">
    <form method="GET" action="<?= BASE_URL ?>admin/materials" id="materialsFilterForm" class="w-100" onsubmit="return false;">
        
        <!-- BARIS ATAS MOBILE: Search Bar Utama & Tombol Trigger Toggle Filter -->
        <div class="d-flex d-md-none gap-2 mb-2 align-items-center">
            <div class="admin-filter-search flex-grow-1">
                <i class="bi bi-search" aria-hidden="true"></i>
                <input type="text" 
                       name="search" 
                       id="searchInputMobile"
                       class="form-control-admin search-sync" 
                       placeholder="Cari materi..." 
                       value="<?= $searchVal ?>"
                       autocomplete="off">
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
                    <span class="position-absolute top-0 start-100 translate-middle p-1 bg-emu-red rounded-circle">
                        <span class="visually-hidden">Filter Aktif</span>
                    </span>
                <?php endif; ?>
            </button>
        </div>

        <!-- KONTAINER FILTER (Collapse di Mobile, Terbuka Otomatis di Desktop) -->
        <div class="collapse d-md-block" id="mobileFilterCollapse">
            <div class="p-3 p-md-0 bg-mobile-filter rounded-3 mb-3 mb-md-0">
                <div class="row g-2 align-items-center">
                    
                    <!-- 1. Search Bar (Khusus Desktop) -->
                    <div class="col-12 col-md-3 d-none d-md-block">
                        <div class="admin-filter-search">
                            <i class="bi bi-search" aria-hidden="true"></i>
                            <input type="text" 
                                   name="search" 
                                   id="searchInput"
                                   class="form-control-admin search-sync" 
                                   placeholder="Cari judul, deskripsi..." 
                                   value="<?= $searchVal ?>"
                                   autocomplete="off">
                        </div>
                    </div>

                    <!-- 2. Level JLPT -->
                    <div class="col-6 col-md-2">
                        <label class="form-label text-muted fs-xs d-block d-md-none mb-1">Level</label>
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

                    <!-- 3. Kategori -->
                    <div class="col-6 col-md-2">
                        <label class="form-label text-muted fs-xs d-block d-md-none mb-1">Kategori</label>
                        <select name="category_id" id="filterCategory" class="form-select-admin">
                            <option value="">Semua Kategori</option>
                            <?php if (!empty($categories)): ?>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= (int)$cat['id'] ?>" data-level="<?= (int)($cat['level_id'] ?? 0) ?>" <?= $selectedCategory === (int)$cat['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($cat['name'], ENT_QUOTES, 'UTF-8') ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>

                    <!-- 4. Status -->
                    <div class="col-6 col-md-2">
                        <label class="form-label text-muted fs-xs d-block d-md-none mb-1">Status</label>
                        <select name="status" id="filterStatus" class="form-select-admin">
                            <option value="">Semua Status</option>
                            <?php foreach (ContentStatus::options() as $val => $lbl): ?>
                                <option value="<?= $val ?>" <?= $selectedStatus === $val ? 'selected' : '' ?>>
                                    <?= $lbl ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- 5. Urutkan & Tombol Reset -->
                    <div class="col-6 col-md-3 d-flex gap-2 justify-content-end align-items-end">
                        <div class="w-100">
                            <label class="form-label text-muted fs-xs d-block d-md-none mb-1">Urutan</label>
                            <select name="sort" id="filterSort" class="form-select-admin">
                                <option value="desc" <?= $selectedSort === 'desc' ? 'selected' : '' ?>>Terbaru Diperbarui ↓</option>
                                <option value="asc" <?= $selectedSort === 'asc' ? 'selected' : '' ?>>Terlama Dibuat ↑</option>
                                <option value="order" <?= $selectedSort === 'order' ? 'selected' : '' ?>>Urutan Posisi (1, 2, 3...)</option>
                            </select>
                        </div>

                        <button type="button" id="resetFilterBtn" class="btn-admin btn-admin-secondary text-nowrap <?= !$hasActiveFilter ? 'd-none' : '' ?>" title="Reset Filter">
                            <i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i>
                            <span class="d-none d-xl-inline">Reset</span>
                        </button>
                    </div>

                </div>
            </div>
        </div>
        
    </form>
</div>