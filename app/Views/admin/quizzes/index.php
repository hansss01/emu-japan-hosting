<?php
/**
 * View: Quizzes Management Orchestrator - EMU Japan
 * File: app/Views/admin/quizzes/index.php
 *
 * @var array $kpi        KPI ringkasan kuis
 * @var array $quizzes    Daftar kuis hasil paginasi & filter
 * @var array $pagination Metadata paginasi
 * @var array $filters    Filter aktif
 * @var array $categories Daftar kategori kuis
 * @var array $levels     Daftar master level JLPT
 */

$flashSuccess = $_SESSION['flash_success'] ?? null;
$flashError   = $_SESSION['flash_error'] ?? null;
unset($_SESSION['flash_success'], $_SESSION['flash_error']);
?>

<div class="quizzes-container">

    <!-- Flash Messages Notification -->
    <?php if (!empty($flashSuccess)): ?>
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center" role="alert">
            <i class="bi bi-check-circle me-2 fs-5" aria-hidden="true"></i>
            <span><?= htmlspecialchars($flashSuccess, ENT_QUOTES, 'UTF-8') ?></span>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if (!empty($flashError)): ?>
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center" role="alert">
            <i class="bi bi-exclamation-triangle me-2 fs-5" aria-hidden="true"></i>
            <span><?= htmlspecialchars($flashError, ENT_QUOTES, 'UTF-8') ?></span>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- 1. Header Halaman -->
    <?php include __DIR__ . '/header.php'; ?>

    <!-- 2. Ringkasan KPI Overview -->
    <?php include __DIR__ . '/overview.php'; ?>

    <!-- 3. Form Filter & Pencarian -->
    <?php include __DIR__ . '/filter.php'; ?>

    <!-- 4. Tabel Kuis & Paginasi (AJAX Refresh Target Container) -->
    <div id="quizTableSection">
        <?php include __DIR__ . '/quiz-table.php'; ?>
        <?php include __DIR__ . '/pagination.php'; ?>
    </div>

</div>