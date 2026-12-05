<?php
/**
 * View Orchestrator: Articles Management - EMU Japan
 * File: app/Views/admin/articles/index.php
 */
?>

<div class="articles-container" data-base-url="<?= BASE_URL ?>">
    
    <!-- Flash Messages (Notifikasi Sukses / Error) -->
    <?php if (!empty($_SESSION['flash_success'])): ?>
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-3 d-flex align-items-center" role="alert">
            <i class="bi bi-check-circle me-2 fs-5" aria-hidden="true"></i>
            <span><?= htmlspecialchars($_SESSION['flash_success'], ENT_QUOTES, 'UTF-8') ?></span>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['flash_success']); ?>
    <?php endif; ?>

    <?php if (!empty($_SESSION['flash_error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-3 d-flex align-items-center" role="alert">
            <i class="bi bi-exclamation-triangle me-2 fs-5" aria-hidden="true"></i>
            <span><?= htmlspecialchars($_SESSION['flash_error'], ENT_QUOTES, 'UTF-8') ?></span>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['flash_error']); ?>
    <?php endif; ?>

    <!-- 1. HEADER HALAMAN RESPONSIF -->
    <?php include __DIR__ . '/header.php'; ?>

    <!-- 2. KPI OVERVIEW RINGKAS -->
    <?php include __DIR__ . '/overview.php'; ?>

    <!-- 3. FILTER & PENCARIAN -->
    <?php include __DIR__ . '/filter.php'; ?>

    <!-- 4. TABEL ARTIKEL & PAGINASI (DIBUNGKUS UNTUK UPDATE AJAX) -->
    <div id="articlesTableSection">
        <?php include __DIR__ . '/table.php'; ?>
        <?php include __DIR__ . '/pagination.php'; ?>
    </div>

</div>