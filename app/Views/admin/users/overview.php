<?php
/**
 * Sub-view: Users Overview (KPI Ringkas) - EMU Japan
 * File: app/Views/admin/users/overview.php
 */

$selectedDays = (int) ($selectedDays ?? $_GET['days'] ?? 30);
$labelPeriode = $selectedDays . ' hari terakhir';

if ($selectedDays === 1) {
    $labelPeriode = 'hari ini';
} elseif ($selectedDays === 365) {
    $labelPeriode = '365 hari terakhir';
}

$totalUsers  = (int) ($kpi['total_users'] ?? 0);
$newUsers    = (int) ($kpi['new_users'] ?? 0);
$activeUsers = (int) ($kpi['active_users'] ?? 0);
?>

<div class="row g-3 mb-4">

    <!-- Total Pengguna -->
    <div class="col-12 col-md-4">
        <div class="kpi-card">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="kpi-title">Total Pengguna</span>
                <i class="bi bi-people text-primary fs-5" aria-hidden="true"></i>
            </div>
            <div class="kpi-value mb-1"><?= number_format($totalUsers) ?></div>
            <div class="text-muted fs-xs">Terdaftar di platform</div>
        </div>
    </div>

    <!-- Pengguna Baru -->
    <div class="col-12 col-md-4">
        <div class="kpi-card">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="kpi-title">Pengguna Baru</span>
                <i class="bi bi-person-plus text-success fs-5" aria-hidden="true"></i>
            </div>
            <div class="kpi-value mb-1">+<?= number_format($newUsers) ?></div>
            <div class="text-muted fs-xs"><?= htmlspecialchars($labelPeriode, ENT_QUOTES, 'UTF-8') ?></div>
        </div>
    </div>

    <!-- Pengguna Aktif -->
    <div class="col-12 col-md-4">
        <div class="kpi-card">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="kpi-title">Pengguna Aktif</span>
                <i class="bi bi-person-check text-info fs-5" aria-hidden="true"></i>
            </div>
            <div class="kpi-value mb-1"><?= number_format($activeUsers) ?></div>
            <div class="text-muted fs-xs">Login dalam <?= htmlspecialchars($labelPeriode, ENT_QUOTES, 'UTF-8') ?></div>
        </div>
    </div>

</div>