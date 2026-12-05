<?php
/**
 * Material Categories Orchestrator View - EMU Japan
 * File: app/Views/admin/material-categories/index.php
 */
?>

<div class="materials-container">
    <!-- Flash Messages -->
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
    <?php if (file_exists(__DIR__ . '/overview.php')): ?>
        <?php include __DIR__ . '/overview.php'; ?>
    <?php endif; ?>

    <!-- 3. FILTER & PENCARIAN -->
    <?php include __DIR__ . '/filter.php'; ?>

    <!-- 4. TABEL KATEGORI & PAGINASI (CONTAINER AJAX) -->
    <div id="categoryTableSection">
        <?php include __DIR__ . '/category-table.php'; ?>
        <?php include __DIR__ . '/pagination.php'; ?>
    </div>
</div>