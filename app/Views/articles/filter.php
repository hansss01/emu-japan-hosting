<?php
/**
 * View Component: Filter Navigasi Halaman Artikel (EMU Japan Standard - Responsive & Seamless)
 * File: app/Views/articles/filter.php
 */
$selectedStatus = $_GET['status'] ?? 'all';
$selectedLevel  = $_GET['level'] ?? 'all';
?>

<div class="article-filter-bar mb-4">
    <div class="card border-0 rounded-emu-lg bg-emu-surface p-3 shadow-emu-sm transition-all">
        
        <!-- Mobile Toggle Button (< 768px) dengan Jarak Ikon & Teks yang Lega -->
        <button type="button" 
                class="d-flex d-md-none align-items-center justify-content-between w-100 bg-transparent border-0 p-0 text-start shadow-none" 
                data-bs-toggle="collapse" 
                data-bs-target="#mobileFilterCollapse" 
                aria-expanded="false" 
                aria-controls="mobileFilterCollapse">
            <div class="d-flex align-items-center gap-2.5">
                <span class="icon-box-sm bg-emu-red-light text-emu-red rounded-circle flex-center" style="width: 32px; height: 32px;">
                    <i class="bi bi-funnel-fill extra-small"></i>
                </span>
                <span class="fw-semibold text-dark small">Filter & Urutkan Artikel</span>
            </div>
            <i class="bi bi-chevron-down text-emu-muted extra-small transition-transform filter-chevron"></i>
        </button>

        <!-- Filter Form Body (Bersih Tanpa Garis Border Pemisah) -->
        <div class="collapse d-md-block" id="mobileFilterCollapse">
            <div class="d-flex flex-column flex-md-row align-items-stretch align-items-md-center justify-content-between gap-3 pt-3 pt-md-0 mt-2 mt-md-0">
                
                <!-- Label Kiri (Desktop Only) -->
                <div class="d-none d-md-flex align-items-center gap-2 text-dark small fw-semibold flex-shrink-0">
                    <i class="bi bi-funnel-fill text-emu-red"></i>
                    <span>Filter:</span>
                </div>

                <!-- Control Dropdowns dengan Spasi Lega dan Ukuran Responsif -->
                <div class="filter-group-wrapper d-flex flex-column flex-sm-row align-items-stretch align-items-sm-center gap-2.5 w-100 justify-content-md-end">
                    
                    <!-- Dropdown Status Belajar -->
                    <div class="filter-select-wrapper">
                        <select id="selectArticleStatus" class="form-select form-select-sm rounded-emu-pill fw-medium text-emu-secondary border-0 bg-emu-soft shadow-none px-3">
                            <option value="all" <?= $selectedStatus === 'all' ? 'selected' : '' ?>>Semua Status</option>
                            <option value="uncompleted" <?= $selectedStatus === 'uncompleted' ? 'selected' : '' ?>>Belum Dipelajari</option>
                            <option value="completed" <?= $selectedStatus === 'completed' ? 'selected' : '' ?>>Sudah Dipelajari</option>
                        </select>
                    </div>

                    <!-- Dropdown Level JLPT -->
                    <div class="filter-select-wrapper">
                        <select id="selectArticleLevel" class="form-select form-select-sm rounded-emu-pill fw-medium text-emu-secondary border-0 bg-emu-soft shadow-none px-3">
                            <option value="all" <?= $selectedLevel === 'all' ? 'selected' : '' ?>>Semua Level</option>
                            <option value="N5" <?= $selectedLevel === 'N5' ? 'selected' : '' ?>>JLPT N5</option>
                            <option value="N4" <?= $selectedLevel === 'N4' ? 'selected' : '' ?>>JLPT N4</option>
                            <option value="N3" <?= $selectedLevel === 'N3' ? 'selected' : '' ?>>JLPT N3</option>
                            <option value="N2" <?= $selectedLevel === 'N2' ? 'selected' : '' ?>>JLPT N2</option>
                            <option value="N1" <?= $selectedLevel === 'N1' ? 'selected' : '' ?>>JLPT N1</option>
                        </select>
                    </div>

                </div>

            </div>
        </div>

    </div>
</div>

<style>
/* Animasi Chevron Toggle Mobile */
.article-filter-bar [aria-expanded="true"] .filter-chevron {
    transform: rotate(180deg);
}
.article-filter-bar .filter-chevron {
    transition: transform 0.25s ease;
}

/* Penataan Wrapper Select Tanpa Border & Spasi Presisi */
.filter-group-wrapper {
    gap: 0.75rem !important;
}

.filter-select-wrapper {
    width: 100%;
}

@media (min-width: 576px) {
    .filter-select-wrapper {
        width: auto;
        min-width: 170px;
    }
}

.filter-select-wrapper select {
    font-size: 0.8125rem;
    cursor: pointer;
    height: 38px;
    border: none !important;
    outline: none !important;
    transition: background-color 0.2s cubic-bezier(0.4, 0, 0.2, 1);
}

.filter-select-wrapper select:focus {
    background-color: var(--emu-red-light, #FBEAE8) !important;
    color: var(--emu-red, #9D0B03) !important;
    box-shadow: none !important;
}
</style>