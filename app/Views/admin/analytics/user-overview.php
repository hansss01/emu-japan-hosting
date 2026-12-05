<?php
/**
 * Sub-view: User Overview (KPI Ringkasan User Analytics)
 * File: app/Views/admin/analytics/user-overview.php
 *
 * @var array $user
 * @var int   $selectedDays
 */

$selectedDays = (int) ($selectedDays ?? $_GET['days'] ?? 30);
$labelPeriode = $selectedDays . ' hari terakhir';

if ($selectedDays === 1) {
    $labelPeriode = 'hari ini';
} elseif ($selectedDays === 365) {
    $labelPeriode = '365 hari terakhir';
}

$totalUsers  = (int) ($user['summary']['total_users'] ?? 0);
$newUsers    = (int) ($user['summary']['new_users'] ?? 0);
$activeUsers = (int) ($user['summary']['active_users'] ?? 0);
?>

<div class="row g-3 mb-4">

    <!-- Total Pengguna -->
    <div class="col-12 col-md-4">
        <div class="card border-0 shadow-sm rounded-3 h-100">
            <div class="card-body p-3">

                <div class="d-flex align-items-center justify-content-between mb-3">
                    <span class="text-muted small fw-medium">
                        Total Pengguna
                    </span>

                    <div class="rounded-2 p-2 bg-primary-subtle text-primary d-flex align-items-center justify-content-center"
                         style="width: 36px; height: 36px;">
                        <i class="bi bi-people fs-5" aria-hidden="true"></i>
                    </div>
                </div>

                <div class="fs-3 fw-bold text-dark">
                    <?= number_format($totalUsers) ?>
                </div>

                <div class="text-muted fs-xs mt-1">
                    Seluruh pengguna terdaftar
                </div>

            </div>
        </div>
    </div>

    <!-- Pengguna Baru -->
    <div class="col-12 col-md-4">
        <div class="card border-0 shadow-sm rounded-3 h-100">
            <div class="card-body p-3">

                <div class="d-flex align-items-center justify-content-between mb-3">
                    <span class="text-muted small fw-medium">
                        Pengguna Baru
                    </span>

                    <div class="rounded-2 p-2 bg-success-subtle text-success d-flex align-items-center justify-content-center"
                         style="width: 36px; height: 36px;">
                        <i class="bi bi-person-plus fs-5" aria-hidden="true"></i>
                    </div>
                </div>

                <div class="fs-3 fw-bold text-dark">
                    +<?= number_format($newUsers) ?>
                </div>

                <div class="text-muted fs-xs mt-1">
                    Pengguna baru · <?= htmlspecialchars($labelPeriode, ENT_QUOTES, 'UTF-8') ?>
                </div>

            </div>
        </div>
    </div>

    <!-- Pengguna Aktif -->
    <div class="col-12 col-md-4">
        <div class="card border-0 shadow-sm rounded-3 h-100">
            <div class="card-body p-3">

                <div class="d-flex align-items-center justify-content-between mb-3">
                    <span class="text-muted small fw-medium">
                        Pengguna Aktif
                    </span>

                    <div class="rounded-2 p-2 bg-info-subtle text-info d-flex align-items-center justify-content-center"
                         style="width: 36px; height: 36px;">
                        <i class="bi bi-person-check fs-5" aria-hidden="true"></i>
                    </div>
                </div>

                <div class="fs-3 fw-bold text-dark">
                    <?= number_format($activeUsers) ?>
                </div>

                <div class="text-muted fs-xs mt-1">
                    Login dalam <?= htmlspecialchars($labelPeriode, ENT_QUOTES, 'UTF-8') ?>
                </div>

            </div>
        </div>
    </div>

</div>