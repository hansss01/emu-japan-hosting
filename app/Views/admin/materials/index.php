<?php
/**
 * Materials Management Orchestrator View - EMU Japan
 * File: app/Views/admin/materials/index.php
 *
 * Data dari MaterialsController:
 * @var array $kpi          KPI ringkasan materi (total_materials, published_count, draft_count, archived_count)
 * @var array $materials    Daftar materi hasil paginasi & filter
 * @var array $pagination   Metadata paginasi (total_rows, current_page, per_page, total_pages)
 * @var array $filters      Filter aktif (search, level_id, category_id, status, days, sort)
 * @var array $levels       Daftar master level JLPT
 * @var array $categories   Daftar kategori materi
 * @var int   $selectedDays Periode hari aktif terpilih (1, 7, 30, 365)
 */
?>
<?php
/**
 * Materials Management Orchestrator View - EMU Japan
 * File: app/Views/admin/materials/index.php
 */
?>

<div class="materials-container">
    <!-- Flash Messages (Notifikasi Sukses / Error) -->
    <?php if (!empty($_SESSION['flash_success'])): ?>
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center" role="alert">
            <i class="bi bi-check-circle me-2 fs-5" aria-hidden="true"></i>
            <span><?= htmlspecialchars($_SESSION['flash_success'], ENT_QUOTES, 'UTF-8') ?></span>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['flash_success']); ?>
    <?php endif; ?>

    <?php if (!empty($_SESSION['flash_error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center" role="alert">
            <i class="bi bi-exclamation-triangle me-2 fs-5" aria-hidden="true"></i>
            <span><?= htmlspecialchars($_SESSION['flash_error'], ENT_QUOTES, 'UTF-8') ?></span>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['flash_error']); ?>
    <?php endif; ?>

    <!-- 1. HEADER HALAMAN -->
    <?php include __DIR__ . '/header.php'; ?>

    <!-- 2. KPI OVERVIEW RINGKAS -->
    <?php include __DIR__ . '/overview.php'; ?>

    <!-- 3. FILTER & PENCARIAN -->
    <?php include __DIR__ . '/filter.php'; ?>

    <!-- 4. TABEL MATERI & PAGINASI (DIBUNGKUS UNTUK UPDATE AJAX) -->
    <div id="materialsTableSection">
        <?php include __DIR__ . '/material-table.php'; ?>
        <?php include __DIR__ . '/pagination.php'; ?>
    </div>
</div>