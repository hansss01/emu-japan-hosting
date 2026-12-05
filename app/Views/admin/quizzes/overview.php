<?php
/**
 * Sub-view: Quizzes Overview (KPI Ringkas) - EMU Japan
 * File: app/Views/admin/quizzes/overview.php
 *
 * @var array $kpi
 */

$totalQuizzes   = (int) ($kpi['total_quizzes'] ?? 0);
$totalPublished = (int) ($kpi['published_count'] ?? $kpi['published_quizzes'] ?? 0);
$totalQuestions = (int) ($kpi['total_questions'] ?? 0);
$totalAttempts  = (int) ($kpi['total_attempts'] ?? 0);
?>

<div class="row g-3 mb-4">

    <!-- Total Kuis -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="kpi-card">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="kpi-title">Total Kuis</span>
                <i class="bi bi-patch-question text-primary fs-5" aria-hidden="true"></i>
            </div>
            <div class="kpi-value mb-1"><?= number_format($totalQuizzes) ?></div>
            <div class="text-muted fs-xs">Keseluruhan modul latihan</div>
        </div>
    </div>

    <!-- Diterbitkan (Published) -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="kpi-card">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="kpi-title">Published</span>
                <i class="bi bi-check-circle text-success fs-5" aria-hidden="true"></i>
            </div>
            <div class="kpi-value mb-1"><?= number_format($totalPublished) ?></div>
            <div class="text-muted fs-xs">Siap dikerjakan oleh user</div>
        </div>
    </div>

    <!-- Total Soal / Pertanyaan -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="kpi-card">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="kpi-title">Total Pertanyaan</span>
                <i class="bi bi-journal-text text-warning fs-5" aria-hidden="true"></i>
            </div>
            <div class="kpi-value mb-1"><?= number_format($totalQuestions) ?></div>
            <div class="text-muted fs-xs">Terdaftar di seluruh kuis</div>
        </div>
    </div>

    <!-- Total Pengerjaan User -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="kpi-card">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="kpi-title">Total Pengerjaan</span>
                <i class="bi bi-people text-info fs-5" aria-hidden="true"></i>
            </div>
            <div class="kpi-value mb-1"><?= number_format($totalAttempts) ?></div>
            <div class="text-muted fs-xs">Aktivitas kuis selesai</div>
        </div>
    </div>

</div>