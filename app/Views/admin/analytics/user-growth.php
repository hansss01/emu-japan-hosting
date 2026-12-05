<?php
/**
 * Sub-view: User Growth & Level Distribution
 * File: app/Views/admin/analytics/user-growth.php
 *
 * @var array $user
 * @var int   $selectedDays
 */

$levels = $user['level_distribution'] ?? [];

// Hitung total pengguna yang memiliki level secara eksplisit
$totalUsersWithLevel = 0;
foreach ($levels as $lvl) {
    $totalUsersWithLevel += (int) ($lvl['total_users'] ?? 0);
}
?>

<div class="row g-3 mb-4">

    <!-- 1. GRAFIK PERTUMBUHAN PENGGUNA -->
    <div class="col-12 col-lg-8">
        <div class="card border-0 shadow-sm rounded-3 h-100">
            <div class="card-header bg-white border-bottom py-3 d-flex align-items-center justify-content-between">
                <h6 class="mb-0 fw-bold text-dark d-flex align-items-center">
                    <i class="bi bi-graph-up me-2 text-primary" aria-hidden="true"></i>
                    <span>Pertumbuhan Pengguna</span>
                </h6>
                <span class="text-muted fs-xs">
                    Pendaftaran pengguna
                </span>
            </div>
            <div class="card-body p-3">
                <div style="position: relative; height: 280px; width: 100%;">
                    <canvas id="userGrowthChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. DISTRIBUSI LEVEL PENGGUNA -->
    <div class="col-12 col-lg-4">
        <div class="card border-0 shadow-sm rounded-3 h-100">
            <div class="card-header bg-white border-bottom py-3 d-flex align-items-center justify-content-between">
                <h6 class="mb-0 fw-bold text-dark d-flex align-items-center">
                    <i class="bi bi-layers me-2 text-primary" aria-hidden="true"></i>
                    <span>Distribusi Level Pengguna</span>
                </h6>
                <span class="text-muted fs-xs">
                    Berdasarkan level
                </span>
            </div>
            <div class="card-body p-3">
                <?php if (!empty($levels)): ?>
                    <div class="d-flex flex-column gap-3">
                        <?php foreach ($levels as $lvl): 
                            $count = (int) ($lvl['total_users'] ?? 0);
                            $percentage = $totalUsersWithLevel > 0 ? round(($count / $totalUsersWithLevel) * 100, 1) : 0;
                            $levelName = !empty($lvl['level_name']) ? $lvl['level_name'] : 'Tanpa Level';
                        ?>
                            <div>
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="fw-semibold small text-dark">
                                        <?= htmlspecialchars($levelName, ENT_QUOTES, 'UTF-8') ?>
                                    </span>
                                    <span class="text-muted fs-xs">
                                        <?= number_format($count) ?> user (<?= $percentage ?>%)
                                    </span>
                                </div>
                                <div class="progress" style="height: 6px; background-color: #f1f5f9;">
                                    <div class="progress-bar bg-primary rounded-pill" 
                                         role="progressbar" 
                                         style="width: <?= $percentage ?>%;" 
                                         aria-valuenow="<?= $percentage ?>" 
                                         aria-valuemin="0" 
                                         aria-valuemax="100">
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="p-4 text-center text-muted small">
                        <i class="bi bi-layers d-block fs-3 mb-2 opacity-50" aria-hidden="true"></i>
                        Belum ada data distribusi level pengguna.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

</div>