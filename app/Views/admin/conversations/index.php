<?php
/**
 * View Orchestrator: Conversations Management - EMU Japan
 * File: app/Views/admin/conversations/index.php
 */
?>

<div class="quizzes-container" data-base-url="<?= BASE_URL ?>">
    
    <!-- 1. Header Hero -->
    <?php include __DIR__ . '/header.php'; ?>

    <!-- 2. KPI Overview Stats -->
    <?php include __DIR__ . '/overview.php'; ?>

    <!-- Flash Messages -->
    <?php if (!empty($_SESSION['flash_success'])): ?>
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center" role="alert">
            <i class="bi bi-check-circle me-2 fs-5"></i>
            <span><?= htmlspecialchars($_SESSION['flash_success'], ENT_QUOTES, 'UTF-8') ?></span>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['flash_success']); ?>
    <?php endif; ?>

    <?php if (!empty($_SESSION['flash_error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center" role="alert">
            <i class="bi bi-exclamation-triangle me-2 fs-5"></i>
            <span><?= htmlspecialchars($_SESSION['flash_error'], ENT_QUOTES, 'UTF-8') ?></span>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['flash_error']); ?>
    <?php endif; ?>

    <!-- 3. Filter Partial -->
    <?php include __DIR__ . '/filter.php'; ?>

    <!-- 4. Table Container -->
    <div class="admin-card">
        <div class="admin-card-body p-0" id="conversationsTableContainer">
            <?php include __DIR__ . '/table.php'; ?>
        </div>
    </div>

    <!-- 5. Pagination Container -->
    <div id="conversationsPaginationContainer" class="mt-3">
        <?php include __DIR__ . '/pagination.php'; ?>
    </div>

</div>