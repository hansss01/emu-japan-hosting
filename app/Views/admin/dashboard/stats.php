<?php
/** 
 * @var array $kpi 
 * @var int $selectedDays
 * @var string|array $growthData
 */

$labelPeriode = $selectedDays . ' hari';
if ($selectedDays === 1) $labelPeriode = 'hari ini';
if ($selectedDays === 365) $labelPeriode = 'tahun ini';

$rawGrowthJson = is_array($growthData) ? json_encode($growthData) : ($growthData ?? '{}');
?>

<!-- 1. KPI CARDS (Grid 5 Kolom yang Fleksibel) -->
<div class="row g-3 mb-4 row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-xl-5">
    
    <!-- Users -->
    <div class="col">
        <div class="kpi-card kpi-card-clickable active-kpi" data-metric="users" role="button">
            <div class="d-flex flex-column w-100 justify-content-between h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="kpi-title">Users</span>
                    <i class="bi bi-people text-primary fs-5" aria-hidden="true"></i>
                </div>
                <div class="kpi-value mb-2"><?= number_format($kpi['users']['total'] ?? 0) ?></div>
                <div>
                    <span class="badge-admin badge-success">
                        +<?= number_format($kpi['users']['new_period'] ?? 0) ?> <?= $labelPeriode ?>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Materi -->
    <div class="col">
        <div class="kpi-card kpi-card-clickable" data-metric="materials" role="button">
            <div class="d-flex flex-column w-100 justify-content-between h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="kpi-title">Materi</span>
                    <i class="bi bi-journal-text text-danger fs-5" aria-hidden="true"></i>
                </div>
                <div class="kpi-value mb-2"><?= number_format($kpi['materials']['total'] ?? 0) ?></div>
                <div>
                    <span class="badge-admin badge-danger">
                        +<?= number_format($kpi['materials']['new_period'] ?? 0) ?> <?= $labelPeriode ?>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Quiz -->
    <div class="col">
        <div class="kpi-card kpi-card-clickable" data-metric="quizzes" role="button">
            <div class="d-flex flex-column w-100 justify-content-between h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="kpi-title">Quiz</span>
                    <i class="bi bi-patch-question text-warning fs-5" aria-hidden="true"></i>
                </div>
                <div class="kpi-value mb-2"><?= number_format($kpi['quizzes']['total'] ?? 0) ?></div>
                <div>
                    <span class="badge-admin badge-warning">
                        +<?= number_format($kpi['quizzes']['new_period'] ?? 0) ?> <?= $labelPeriode ?>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Flashcard -->
    <div class="col">
        <div class="kpi-card kpi-card-clickable" data-metric="flashcards" role="button">
            <div class="d-flex flex-column w-100 justify-content-between h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="kpi-title">Flashcard</span>
                    <i class="bi bi-card-text text-info fs-5" aria-hidden="true"></i>
                </div>
                <div class="kpi-value mb-2"><?= number_format($kpi['flashcards']['total'] ?? 0) ?></div>
                <div>
                    <span class="badge-admin badge-info">
                        +<?= number_format($kpi['flashcards']['new_period'] ?? 0) ?> <?= $labelPeriode ?>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Kosakata -->
    <div class="col">
        <div class="kpi-card kpi-card-clickable" data-metric="vocab" role="button">
            <div class="d-flex flex-column w-100 justify-content-between h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="kpi-title">Kosakata</span>
                    <i class="bi bi-collection text-primary fs-5" aria-hidden="true"></i>
                </div>
                <div class="kpi-value mb-2"><?= number_format($kpi['vocab']['total'] ?? 0) ?></div>
                <div>
                    <span class="badge-admin badge-info">
                        +<?= number_format($kpi['vocab']['new_period'] ?? 0) ?> <?= $labelPeriode ?>
                    </span>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- 2. GROWTH CHART CARD -->
<div class="admin-card mb-4">
    <div class="admin-card-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <h6 class="admin-card-title d-flex align-items-center mb-0">
            <i class="bi bi-graph-up-arrow me-2 text-primary" aria-hidden="true"></i>
            <span>Grafik Pertumbuhan: <strong id="selected-metric-title" class="text-primary">Users</strong></span>
        </h6>
        
        <!-- Metric Selector Buttons -->
        <div class="btn-group border rounded-2 p-1 bg-light" id="chart-metric-selector" role="tablist">
            <button class="btn btn-sm btn-admin-primary" data-metric="users" type="button">Users</button>
            <button class="btn btn-sm btn-admin-secondary" data-metric="materials" type="button">Materi</button>
            <button class="btn btn-sm btn-admin-secondary" data-metric="quizzes" type="button">Quiz</button>
            <button class="btn btn-sm btn-admin-secondary" data-metric="flashcards" type="button">Flashcard</button>
            <button class="btn btn-sm btn-admin-secondary" data-metric="vocab" type="button">Kosakata</button>
        </div>
    </div>

    <div class="card-body p-0">
        <script>
            window.EMU_GROWTH_DATA = <?= $rawGrowthJson ?>;
        </script>

        <div class="chart-canvas-wrapper" style="position: relative; height: 320px; width: 100%;">
            <canvas id="growthChart"></canvas>
        </div>
    </div>
</div>