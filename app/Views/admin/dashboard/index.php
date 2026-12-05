<?php
/**
 * View: Dashboard Index Orchestrator - EMU Japan
 * File: app/Views/admin/dashboard/index.php
 */
$selectedDays = (int) ($selectedDays ?? $_GET['days'] ?? 30);
?>

<div class="w-100">

    <!-- Page Header & Filter Segmented Control -->
    <div class="admin-page-header">
        <div class="title-group">
            <h1>Overview Dashboard</h1>
            <p>Ringkasan aktivitas dan pertumbuhan platform EMU Japan.</p>
        </div>

        <!-- Filter Segmented Control -->
        <div class="btn-group border rounded-2 p-1 bg-white" role="group" aria-label="Periode Analytics">
            <a href="?days=1" class="btn btn-sm <?= ($selectedDays === 1) ? 'btn-admin-primary' : 'btn-admin-secondary' ?>">1 Hari</a>
            <a href="?days=7" class="btn btn-sm <?= ($selectedDays === 7) ? 'btn-admin-primary' : 'btn-admin-secondary' ?>">7 Hari</a>
            <a href="?days=30" class="btn btn-sm <?= ($selectedDays === 30) ? 'btn-admin-primary' : 'btn-admin-secondary' ?>">30 Hari</a>
            <a href="?days=365" class="btn btn-sm <?= ($selectedDays === 365) ? 'btn-admin-primary' : 'btn-admin-secondary' ?>">1 Tahun</a>
        </div>
    </div>

    <!-- 1. STATS (KPI Cards & Growth Chart) -->
    <?php include __DIR__ . '/stats.php'; ?>

    <!-- 2. ACTIVITY FEED & QUICK ACTIONS -->
    <div class="row g-4">
        <div class="col-12 col-lg-8">
            <?php include __DIR__ . '/activity.php'; ?>
        </div>
        <div class="col-12 col-lg-4">
            <?php include __DIR__ . '/quick-actions.php'; ?>
        </div>
    </div>

</div>