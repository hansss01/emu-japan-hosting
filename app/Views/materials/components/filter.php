<?php
/**
 * Component: Filter Status & Level JLPT Materi
 * File: app/Views/materials/components/filter.php
 * System: EMU Japan Design System v2.3
 */

$selectedStatus = function_exists('request') && request()->getGet('status') 
    ? trim(request()->getGet('status')) 
    : ($_GET['status'] ?? 'all');

$selectedLevel = function_exists('request') && request()->getGet('level') 
    ? trim(request()->getGet('level')) 
    : ($_GET['level'] ?? '');

$levels =$levels ?? [];
?>

<div class="emu-filter-bar mb-4">
    <!-- Card Utama Seamless -->
    <div class="card border border-emu-light rounded-emu-lg bg-white p-3 shadow-emu-sm transition-all">
        
        <!-- Mobile Toggle Bar (< 768px) -->
        <button type="button" 
                class="d-flex d-md-none align-items-center justify-content-between w-100 bg-transparent border-0 p-0 text-start shadow-none" 
                data-bs-toggle="collapse" 
                data-bs-target="#mobileMaterialFilterCollapse" 
                aria-expanded="false" 
                aria-controls="mobileMaterialFilterCollapse">
            <div class="d-flex align-items-center gap-2">
                <span class="icon-box-sm bg-danger bg-opacity-10 text-danger rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                    <i class="bi bi-funnel-fill extra-small"></i>
                </span>
                <span class="fw-semibold text-dark small">Filter Materi</span>
            </div>
            <i class="bi bi-chevron-down text-muted extra-small transition-transform filter-chevron"></i>
        </button>

        <!-- Filter Form Body -->
        <div class="collapse d-md-block" id="mobileMaterialFilterCollapse">
            <form method="GET" action="<?= function_exists('url') ? url('materials') : 'index.php' ?>" id="materialFilterForm" class="w-100 m-0 p-0">
                <div class="d-flex flex-column flex-md-row align-items-stretch align-items-md-center justify-content-between gap-3 pt-3 pt-md-0 mt-2 mt-md-0">
                    
                    <!-- Label Kiri (Desktop Only) -->
                    <div class="d-none d-md-flex align-items-center gap-2 text-dark small fw-semibold flex-shrink-0">
                        <i class="bi bi-funnel-fill text-danger"></i>
                        <span>Filter Materi:</span>
                    </div>

                    <!-- Dropdown Controls -->
                    <div class="filter-group-wrapper d-flex flex-column flex-sm-row align-items-stretch align-items-sm-center gap-2 w-100 justify-content-md-end">
                        
                        <!-- Dropdown Status Belajar -->
                        <div class="filter-select-wrapper">
                            <select name="status" 
                                    id="selectMaterialStatus" 
                                    class="form-select form-select-sm rounded-pill fw-medium text-secondary border bg-light shadow-none px-3 py-1.5 extra-small cursor-pointer" 
                                    onchange="this.form.submit()">
                                <option value="all" <?= $selectedStatus === 'all' ? 'selected' : '' ?>>Semua Status</option>
                                <option value="uncompleted" <?= $selectedStatus === 'uncompleted' ? 'selected' : '' ?>>Belum Selesai</option>
                                <option value="completed" <?= $selectedStatus === 'completed' ? 'selected' : '' ?>>Sudah Selesai</option>
                            </select>
                        </div>

                        <!-- Dropdown Level JLPT -->
                        <div class="filter-select-wrapper">
                            <select name="level" 
                                    id="selectMaterialLevel" 
                                    class="form-select form-select-sm rounded-pill fw-medium text-secondary border bg-light shadow-none px-3 py-1.5 extra-small cursor-pointer" 
                                    onchange="this.form.submit()">
                                <option value="" <?= empty($selectedLevel) ? 'selected' : '' ?>>Semua Level</option>
                                <?php if (!empty($levels)): ?>
                                    <?php foreach ($levels as$lvlOption): ?>
                                        <?php 
                                            $val = is_array($lvlOption) ? ($lvlOption['code'] ?? $lvlOption['id'] ?? '') :$lvlOption;
                                            $lbl = is_array($lvlOption) ? ($lvlOption['name'] ?? $val) :$lvlOption;
                                        ?>
                                        <option value="<?= $val ?>" <?= (string)$selectedLevel === (string)$val ? 'selected' : '' ?>>
                                            <?= function_exists('e') ? e($lbl) : htmlspecialchars($lbl, ENT_QUOTES, 'UTF-8') ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <option value="N5" <?= $selectedLevel === 'N5' ? 'selected' : '' ?>>JLPT N5</option>
                                    <option value="N4" <?= $selectedLevel === 'N4' ? 'selected' : '' ?>>JLPT N4</option>
                                    <option value="N3" <?= $selectedLevel === 'N3' ? 'selected' : '' ?>>JLPT N3</option>
                                    <option value="N2" <?= $selectedLevel === 'N2' ? 'selected' : '' ?>>JLPT N2</option>
                                    <option value="N1" <?= $selectedLevel === 'N1' ? 'selected' : '' ?>>JLPT N1</option>
                                <?php endif; ?>
                            </select>
                        </div>

                    </div>

                </div>
            </form>
        </div>

    </div>
</div>