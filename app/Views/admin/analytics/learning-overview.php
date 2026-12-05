<?php
/**
 * Sub-view: Learning Analytics (Aktivitas Belajar & Materi Terpopuler)
 * File: app/Views/admin/analytics/learning-overview.php
 *
 * @var array $learning
 * @var int   $selectedDays
 */

$selectedDays = (int) ($selectedDays ?? $_GET['days'] ?? 30);
$labelPeriode = $selectedDays . ' hari terakhir';

if ($selectedDays === 1) {
    $labelPeriode = 'hari ini';
} elseif ($selectedDays === 365) {
    $labelPeriode = '365 hari terakhir';
}

$summary          = $learning['summary'] ?? [];
$activityRecords  = (int) ($summary['activity_records'] ?? 0);
$totalCompleted   = (int) ($summary['total_completed'] ?? 0);
$completionRate   = (float) ($summary['completion_rate'] ?? 0);

$topMaterials     = $learning['top_materials'] ?? [];
?>

<!-- 1. KPI RINGKASAN AKTIVITAS BELAJAR -->
<div class="row g-3 mb-4">

    <!-- Aktivitas Belajar -->
    <div class="col-12 col-md-4">
        <div class="card border-0 shadow-sm rounded-3 h-100">
            <div class="card-body p-3">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <span class="text-muted small fw-medium">Aktivitas Belajar</span>
                    <div class="rounded-2 p-2 bg-primary-subtle text-primary d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                        <i class="bi bi-journal-text fs-5" aria-hidden="true"></i>
                    </div>
                </div>
                <div class="fs-3 fw-bold text-dark"><?= number_format($activityRecords) ?></div>
                <div class="text-muted fs-xs mt-1">Interaksi materi · <?= htmlspecialchars($labelPeriode, ENT_QUOTES, 'UTF-8') ?></div>
            </div>
        </div>
    </div>

    <!-- Selesai Dipelajari -->
    <div class="col-12 col-md-4">
        <div class="card border-0 shadow-sm rounded-3 h-100">
            <div class="card-body p-3">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <span class="text-muted small fw-medium">Selesai Dipelajari</span>
                    <div class="rounded-2 p-2 bg-success-subtle text-success d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                        <i class="bi bi-check-circle fs-5" aria-hidden="true"></i>
                    </div>
                </div>
                <div class="fs-3 fw-bold text-dark"><?= number_format($totalCompleted) ?></div>
                <div class="text-muted fs-xs mt-1">Materi diselesaikan · <?= htmlspecialchars($labelPeriode, ENT_QUOTES, 'UTF-8') ?></div>
            </div>
        </div>
    </div>

    <!-- Completion Rate -->
    <div class="col-12 col-md-4">
        <div class="card border-0 shadow-sm rounded-3 h-100">
            <div class="card-body p-3">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <span class="text-muted small fw-medium">Completion Rate</span>
                    <div class="rounded-2 p-2 bg-info-subtle text-info d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                        <i class="bi bi-bar-chart-steps fs-5" aria-hidden="true"></i>
                    </div>
                </div>
                <div class="fs-3 fw-bold text-dark"><?= $completionRate ?>%</div>
                <div class="text-muted fs-xs mt-1">Rasio penyelesaian materi</div>
            </div>
        </div>
    </div>

</div>

<!-- 2. MATERI TERPOPULER -->
<div class="row g-3 mb-4">

    <!-- Top 5 Materi Paling Banyak Dipelajari -->
    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-3 h-100">
            <div class="card-header bg-white border-bottom py-3 d-flex align-items-center justify-content-between">
                <h6 class="mb-0 fw-bold text-dark d-flex align-items-center">
                    <i class="bi bi-trophy me-2 text-warning" aria-hidden="true"></i>
                    <span>Materi Paling Banyak Dipelajari</span>
                </h6>
                <span class="text-muted fs-xs"><?= htmlspecialchars($labelPeriode, ENT_QUOTES, 'UTF-8') ?></span>
            </div>
            <div class="card-body p-0">
                <?php if (!empty($topMaterials)): ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light text-muted fs-xs">
                                <tr>
                                    <th class="ps-3 border-0">JUDUL MATERI</th>
                                    <th class="text-center border-0">DILIHAT</th>
                                    <th class="text-center border-0">DISELESAIKAN</th>
                                    <th class="text-end pe-3 border-0">RASIO PENYELESAIAN</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($topMaterials as $mat): 
                                    $views     = (int) ($mat['view_count'] ?? 0);
                                    $completed = (int) ($mat['completed_count'] ?? 0);
                                    $rate      = $views > 0 ? round(($completed / $views) * 100) : 0;
                                ?>
                                    <tr>
                                        <td class="ps-3 fw-semibold text-dark fs-sm">
                                            <?= htmlspecialchars($mat['title'] ?? 'Materi', ENT_QUOTES, 'UTF-8') ?>
                                        </td>
                                        <td class="text-center text-muted fs-sm"><?= number_format($views) ?></td>
                                        <td class="text-center text-success fw-semibold fs-sm"><?= number_format($completed) ?></td>
                                        <td class="text-end pe-3">
                                            <span class="badge bg-primary-subtle text-primary fw-semibold"><?= $rate ?>%</span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="p-4 text-center text-muted small">
                        <i class="bi bi-journal-text d-block fs-3 mb-2 opacity-50" aria-hidden="true"></i>
                        Belum ada aktivitas materi pada periode ini.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

</div>