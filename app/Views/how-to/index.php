<?php
/**
 * View Utama: Listing Panduan Praktis (EMU Japan Standard)
 * File: app/Views/how-to/index.php
 */
$pageTemplate = 'how-to';
?>

<div class="container-emu py-4">

    <!-- Flash Messages Notifikasi -->
    <?php if (isset($_SESSION['flash_success'])): ?>
        <div class="alert alert-success alert-dismissible fade show rounded-4 mb-3 border-0 bg-success bg-opacity-10 text-success fw-semibold" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> <?= function_exists('e') ? e($_SESSION['flash_success']) : htmlspecialchars((string)$_SESSION['flash_success'], ENT_QUOTES, 'UTF-8') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['flash_success']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['flash_error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show rounded-4 mb-3 border-0 bg-danger bg-opacity-10 text-danger fw-semibold" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= function_exists('e') ? e($_SESSION['flash_error']) : htmlspecialchars((string)$_SESSION['flash_error'], ENT_QUOTES, 'UTF-8') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['flash_error']); ?>
    <?php endif; ?>

    <!-- 1. Banner Header Hero Progress -->
    <?php include ROOT_PATH . '/app/Views/how-to/header.php'; ?>

    <!-- 2. Filter Navigasi Status -->
    <?php include ROOT_PATH . '/app/Views/how-to/filter.php'; ?>

    <!-- 3. Grid Daftar Items Panduan -->
    <div class="row g-3 g-md-4" id="howto-list">
        <?php include ROOT_PATH . '/app/Views/how-to/items.php'; ?>
    </div>

</div>