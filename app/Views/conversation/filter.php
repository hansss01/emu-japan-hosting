<?php
/**
 * View Component: Filter Navigasi Halaman Percakapan (Universal Filter Integration)
 * File: app/Views/conversation/filter.php
 * System: EMU Japan Design System v2.3
 */
?>

<div class="emu-filter-bar mb-3">
    <!-- Card Utama Seamless Tanpa Border -->
    <div class="card border-0 rounded-4 bg-white p-3 shadow-sm">
        
        <!-- Mobile Toggle Bar (< 768px) -->
        <button type="button" 
                class="d-flex d-md-none align-items-center justify-content-between w-100 bg-transparent border-0 p-0 text-start shadow-none" 
                data-bs-toggle="collapse" 
                data-bs-target="#mobileFilterCollapse" 
                aria-expanded="false" 
                aria-controls="mobileFilterCollapse">
            <div class="d-flex align-items-center gap-2">
                <span class="emu-filter-icon-box">
                    <i class="bi bi-funnel-fill"></i>
                </span>
                <span class="fw-semibold text-dark small">Filter & Urutkan Percakapan</span>
            </div>
            <i class="bi bi-chevron-down text-muted small filter-chevron"></i>
        </button>

        <!-- Filter Form Body -->
        <div class="collapse d-md-block" id="mobileFilterCollapse">
            <div class="d-flex flex-column flex-md-row align-items-stretch align-items-md-center justify-content-between gap-3 pt-3 pt-md-0 mt-2 mt-md-0">
                
                <!-- Label Kiri (Desktop Only) -->
                <div class="d-none d-md-flex align-items-center gap-2 text-dark small fw-semibold flex-shrink-0">
                    <i class="bi bi-funnel-fill text-danger"></i>
                    <span>Filter:</span>
                </div>

                <!-- Dropdown Controls -->
                <div class="filter-group-wrapper d-flex flex-column flex-sm-row align-items-stretch align-items-sm-center gap-2 w-100 justify-content-md-end">
                    
                    <!-- Dropdown Status -->
                    <div class="filter-select-wrapper">
                        <select id="selectConversationStatus" class="form-select form-select-sm rounded-pill fw-medium text-secondary border-0 bg-light shadow-none px-3">
                            <option value="all" selected>Semua Status</option>
                            <option value="uncompleted">Belum Dipelajari</option>
                            <option value="completed">Sudah Dipelajari</option>
                        </select>
                    </div>

                    <!-- Dropdown Level JLPT -->
                    <div class="filter-select-wrapper">
                        <select id="filterLevelSelect" class="form-select form-select-sm rounded-pill fw-medium text-secondary border-0 bg-light shadow-none px-3">
                            <option value="all" selected>Semua Level</option>
                            <option value="N5">JLPT N5</option>
                            <option value="N4">JLPT N4</option>
                            <option value="N3">JLPT N3</option>
                            <option value="N2">JLPT N2</option>
                            <option value="N1">JLPT N1</option>
                        </select>
                    </div>

                </div>

            </div>
        </div>

    </div>
</div>