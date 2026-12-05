<?php
/**
 * Sub-view: Material Categories Filter Component - EMU Japan
 * File: app/Views/admin/material-categories/filter.php
 */

use App\Constants\ContentStatus;

$searchVal      = htmlspecialchars($filters['search'] ?? '', ENT_QUOTES, 'UTF-8');
$selectedStatus = isset($filters['status']) && $filters['status'] !== '' ? (int)$filters['status'] : '';

$hasActiveFilter = !empty($searchVal) || $selectedStatus !== '';
?>

<div class="admin-filter mb-4">
    <form method="GET" action="<?= BASE_URL ?>admin/materials/categories" id="categoryFilterForm" class="w-100" onsubmit="return false;">
        
        <!-- BARIS ATAS MOBILE: Search Bar & Tombol Trigger Filter -->
        <div class="d-flex d-md-none gap-2 mb-2 align-items-center">
            <div class="admin-filter-search flex-grow-1">
                <i class="bi bi-search" aria-hidden="true"></i>
                <input type="text" 
                       name="search" 
                       id="searchInputMobile"
                       class="form-control-admin search-sync" 
                       placeholder="Cari kategori..." 
                       value="<?= $searchVal ?>"
                       autocomplete="off"
                       aria-label="Cari kategori">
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
                    
                    <!-- 1. Search Bar Utama (Mengambil 8 Kolom Desktop) -->
                    <div class="col-12 col-md-8 d-none d-md-block">
                        <div class="admin-filter-search">
                            <i class="bi bi-search" aria-hidden="true"></i>
                            <input type="text" 
                                   name="search" 
                                   id="searchInput"
                                   class="form-control-admin search-sync" 
                                   placeholder="Cari nama kategori atau deskripsi..." 
                                   value="<?= $searchVal ?>"
                                   autocomplete="off"
                                   aria-label="Cari kategori">
                        </div>
                    </div>

                    <!-- 2. Status & Reset (Dilebur dalam 1 Kontainer Flex - 4 Kolom Desktop) -->
                    <div class="col-12 col-md-4">
                        <div class="d-flex gap-2 align-items-center w-100">
                            <!-- Dropdown Status (Melebar Otomatis saat Reset Sembunyi) -->
                            <div class="flex-grow-1">
                                <label class="form-label text-muted fs-xs d-block d-md-none mb-1">Status</label>
                                <select name="status" id="filterStatus" class="form-select-admin w-100" aria-label="Filter Status">
                                    <option value="">Semua Status</option>
                                    <?php foreach (ContentStatus::options() as $val => $lbl): ?>
                                        <option value="<?= $val ?>" <?= $selectedStatus === $val ? 'selected' : '' ?>>
                                            <?= $lbl ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- Tombol Reset Filter (Hanya ambil space jika aktif) -->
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