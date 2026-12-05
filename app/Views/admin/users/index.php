<?php
/**
 * User Management Dashboard Orchestrator - EMU Japan
 * File: app/Views/admin/users/index.php
 */
?>

<div class="users-container">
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
    <?php include __DIR__ . '/overview.php'; ?>

    <!-- 3. FILTER & PENCARIAN -->
    <?php include __DIR__ . '/filters.php'; ?>

    <!-- 4. TABEL PENGGUNA -->
    <?php include __DIR__ . '/table.php'; ?>

    <!-- 5. PAGINASI -->
    <?php include __DIR__ . '/pagination.php'; ?>
</div>