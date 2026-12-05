<?php
/**
 * View Partial: Form Filter & Search Kosakata (EMU Japan Standard)
 * File: app/Views/dictionary/filter.php
 */
$baseUrl = rtrim(BASE_URL ?? '', '/');
$currentLevel = isset($level) && $level !== '' ? (int)$level : '';
?>

<div class="card border-0 shadow-sm rounded-4 mb-4 filter-card bg-white">
    <div class="card-body p-3 p-md-4">
        
        <!-- Header Filter with Mobile Collapse Toggle -->
        <div class="d-flex align-items-center justify-content-between mb-3">
            <div class="d-flex align-items-center gap-2 text-muted">
                <i class="bi bi-funnel-fill fs-6 text-danger"></i>
                <span class="fw-bold text-uppercase extra-small text-secondary" style="letter-spacing: 0.5px;">Filter & Pencarian</span>
            </div>
            
            <button class="btn btn-sm btn-light rounded-pill px-3 py-1.5 d-md-none text-muted border border-light-subtle fw-semibold" 
                    type="button" 
                    data-bs-toggle="collapse" 
                    data-bs-target="#filterCollapseArea" 
                    aria-expanded="false" 
                    aria-controls="filterCollapseArea">
                <i class="bi bi-sliders me-1"></i> Filter
            </button>
        </div>

        <div class="collapse d-md-block" id="filterCollapseArea">
            <form id="filterForm" method="GET" action="<?= function_exists('url') ? url('dictionary') : $baseUrl . '/dictionary' ?>">
                
                <!-- Layout Grid Presisi Full-Width (Kiri ke Kanan) -->
                <div class="row g-2.5 g-md-3 align-items-center">
                    
                    <!-- 1. Search Input (4/12 Col) -->
                    <div class="col-12 col-md-4">
                        <div class="input-group search-input-group rounded-3 overflow-hidden border border-light-subtle bg-light">
                            <span class="input-group-text bg-transparent border-0 text-muted ps-3 pe-2">
                                <i class="bi bi-search"></i>
                            </span>
                            <input id="searchInput" 
                                   type="text" 
                                   class="form-control bg-transparent border-0 ps-1 fs-6 text-dark" 
                                   name="search" 
                                   placeholder="Cari kata, kana, arti..." 
                                   value="<?= htmlspecialchars((string)($keyword ?? ''), ENT_QUOTES, 'UTF-8') ?>" 
                                   autocomplete="off">
                        </div>
                    </div>

                    <!-- 2. Filter Level JLPT (2/12 Col) -->
                    <div class="col-6 col-md-2">
                        <div class="position-relative">
                            <select id="levelSelect" class="form-select bg-light border border-light-subtle fs-6 rounded-3 filter-select shadow-2xs text-dark fw-medium" name="level">
                                <option value="" <?= $currentLevel === '' ? 'selected' : '' ?>>Semua Level</option>
                                <option value="1" <?= $currentLevel === 1 ? 'selected' : '' ?>>JLPT N5</option>
                                <option value="2" <?= $currentLevel === 2 ? 'selected' : '' ?>>JLPT N4</option>
                                <option value="3" <?= $currentLevel === 3 ? 'selected' : '' ?>>JLPT N3</option>
                                <option value="4" <?= $currentLevel === 4 ? 'selected' : '' ?>>JLPT N2</option>
                                <option value="5" <?= $currentLevel === 5 ? 'selected' : '' ?>>JLPT N1</option>
                            </select>
                        </div>
                    </div>

                    <!-- 3. Filter Kategori (2/12 Col) -->
                    <div class="col-6 col-md-2">
                        <div class="position-relative">
                            <select id="categorySelect" class="form-select bg-light border border-light-subtle fs-6 rounded-3 filter-select shadow-2xs text-dark fw-medium" name="category">
                                <option value="">Semua Kategori</option>
                                <?php if (!empty($categories) && is_array($categories)): ?>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?= (int)$cat['id'] ?>" <?= ((int)($category ?? 0)) === (int)$cat['id'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars((string)$cat['name'], ENT_QUOTES, 'UTF-8') ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                    </div>

                    <!-- 4. Filter Status Belajar (2/12 Col) -->
                    <div class="col-6 col-md-2">
                        <div class="position-relative">
                            <select id="statusLearnSelect" class="form-select bg-light border border-light-subtle fs-6 rounded-3 filter-select shadow-2xs text-dark fw-medium" name="learned_status">
                                <option value="all" <?= ($learnedStatus ?? 'all') === 'all' ? 'selected' : '' ?>>Tampilkan Semua</option>
                                <option value="unlearned" <?= ($learnedStatus ?? '') === 'unlearned' ? 'selected' : '' ?>>Belum Dipelajari</option>
                                <option value="learned" <?= ($learnedStatus ?? '') === 'learned' ? 'selected' : '' ?>>Telah Dipelajari</option>
                            </select>
                        </div>
                    </div>

                    <!-- 5. Filter Sortir (2/12 Col) -->
                    <div class="col-6 col-md-2">
                        <div class="position-relative">
                            <select id="sortSelect" class="form-select bg-light border border-light-subtle fs-6 rounded-3 filter-select shadow-2xs text-dark fw-medium" name="sort">
                                <option value="ASC" <?= strtoupper((string)($sort ?? 'ASC')) === 'ASC' ? 'selected' : '' ?>>Urutkan: A - Z</option>
                                <option value="DESC" <?= strtoupper((string)($sort ?? 'ASC')) === 'DESC' ? 'selected' : '' ?>>Urutkan: Z - A</option>
                            </select>
                        </div>
                    </div>

                </div>
            </form>
        </div>

    </div>
</div>