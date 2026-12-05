<?php
/**
 * Sub-view: Quiz Performance Analytics (Performa Quiz, Populer & Tersulit)
 * File: app/Views/admin/analytics/quiz-performance.php
 *
 * @var array $quiz
 * @var int   $selectedDays
 */

$selectedDays = (int) ($selectedDays ?? $_GET['days'] ?? 30);
$labelPeriode = $selectedDays . ' hari terakhir';

if ($selectedDays === 1) {
    $labelPeriode = 'hari ini';
} elseif ($selectedDays === 365) {
    $labelPeriode = '365 hari terakhir';
}

$summary        = $quiz['summary'] ?? [];
$totalAttempts  = (int) ($summary['total_attempts'] ?? 0);
$averageScore   = (float) ($summary['average_score'] ?? 0);
$passRate       = (float) ($summary['pass_rate'] ?? 0);

$popularQuizzes = $quiz['popular_quizzes'] ?? [];
$hardestQuizzes = $quiz['hardest_quizzes'] ?? [];
?>

<!-- 1. KPI RINGKASAN PERFORMA QUIZ -->
<div class="row g-3 mb-4">

    <!-- Total Pengerjaan -->
    <div class="col-12 col-md-4">
        <div class="card border-0 shadow-sm rounded-3 h-100">
            <div class="card-body p-3">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <span class="text-muted small fw-medium">Total Pengerjaan</span>
                    <div class="rounded-2 p-2 bg-primary-subtle text-primary d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                        <i class="bi bi-clipboard-check fs-5" aria-hidden="true"></i>
                    </div>
                </div>
                <div class="fs-3 fw-bold text-dark"><?= number_format($totalAttempts) ?></div>
                <div class="text-muted fs-xs mt-1">Selesai dikerjakan · <?= htmlspecialchars($labelPeriode, ENT_QUOTES, 'UTF-8') ?></div>
            </div>
        </div>
    </div>

    <!-- Rata-rata Skor -->
    <div class="col-12 col-md-4">
        <div class="card border-0 shadow-sm rounded-3 h-100">
            <div class="card-body p-3">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <span class="text-muted small fw-medium">Rata-rata Skor</span>
                    <div class="rounded-2 p-2 bg-warning-subtle text-warning d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                        <i class="bi bi-trophy fs-5" aria-hidden="true"></i>
                    </div>
                </div>
                <div class="fs-3 fw-bold text-dark"><?= $averageScore ?></div>
                <div class="text-muted fs-xs mt-1">Skor rata-rata pengguna</div>
            </div>
        </div>
    </div>

    <!-- Pass Rate -->
    <div class="col-12 col-md-4">
        <div class="card border-0 shadow-sm rounded-3 h-100">
            <div class="card-body p-3">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <span class="text-muted small fw-medium">Tingkat Kelulusan</span>
                    <div class="rounded-2 p-2 bg-success-subtle text-success d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                        <i class="bi bi-check-circle fs-5" aria-hidden="true"></i>
                    </div>
                </div>
                <div class="fs-3 fw-bold text-dark"><?= $passRate ?>%</div>
                <div class="text-muted fs-xs mt-1">Lulus (Skor &ge; 60)</div>
            </div>
        </div>
    </div>

</div>

<!-- 2. GRAFIK TREN PENGERJAAN QUIZ -->
<div class="row g-3 mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-3 h-100">
            <div class="card-header bg-white border-bottom py-3 d-flex align-items-center justify-content-between">
                <h6 class="mb-0 fw-bold text-dark d-flex align-items-center">
                    <i class="bi bi-graph-up-arrow me-2 text-warning" aria-hidden="true"></i>
                    <span>Tren Pengerjaan Quiz</span>
                </h6>
                <span class="text-muted fs-xs">Aktivitas kuis &amp; skor</span>
            </div>
            <div class="card-body p-3">
                <div style="position: relative; height: 280px; width: 100%;">
                    <canvas id="quizTrendChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 3. TABEL QUIZ TERPOPULER & QUIZ TERSULIT -->
<div class="row g-3 mb-4">

    <!-- Top 5 Quiz Terpopuler -->
    <div class="col-12 col-lg-6">
        <div class="card border-0 shadow-sm rounded-3 h-100">
            <div class="card-header bg-white border-bottom py-3 d-flex align-items-center justify-content-between">
                <h6 class="mb-0 fw-bold text-dark d-flex align-items-center">
                    <i class="bi bi-patch-question me-2 text-primary" aria-hidden="true"></i>
                    <span>Quiz Terpopuler</span>
                </h6>
                <span class="text-muted fs-xs">Paling banyak dikerjakan</span>
            </div>
            <div class="card-body p-0">
                <?php if (!empty($popularQuizzes)): ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light text-muted fs-xs">
                                <tr>
                                    <th class="ps-3 border-0">JUDUL QUIZ</th>
                                    <th class="text-center border-0">PENGERJAAN</th>
                                    <th class="text-end pe-3 border-0">RATA-RATA SKOR</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($popularQuizzes as $q): 
                                    $attempts = (int) ($q['attempt_count'] ?? 0);
                                    $avg = (float) ($q['avg_score'] ?? 0);
                                ?>
                                    <tr>
                                        <td class="ps-3 fw-semibold text-dark fs-sm">
                                            <?= htmlspecialchars($q['title'] ?? 'Quiz', ENT_QUOTES, 'UTF-8') ?>
                                        </td>
                                        <td class="text-center text-muted fs-sm"><?= number_format($attempts) ?>x</td>
                                        <td class="text-end pe-3">
                                            <span class="badge bg-warning-subtle text-dark fw-semibold"><?= $avg ?></span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="p-4 text-center text-muted small">
                        <i class="bi bi-patch-question d-block fs-3 mb-2 opacity-50" aria-hidden="true"></i>
                        Belum ada pengerjaan kuis pada periode ini.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Top 5 Quiz Tersulit -->
    <div class="col-12 col-lg-6">
        <div class="card border-0 shadow-sm rounded-3 h-100">
            <div class="card-header bg-white border-bottom py-3 d-flex align-items-center justify-content-between">
                <h6 class="mb-0 fw-bold text-dark d-flex align-items-center">
                    <i class="bi bi-exclamation-triangle me-2 text-danger" aria-hidden="true"></i>
                    <span>Quiz Tersulit</span>
                </h6>
                <span class="text-muted fs-xs">Rata-rata skor terendah</span>
            </div>
            <div class="card-body p-0">
                <?php if (!empty($hardestQuizzes)): ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light text-muted fs-xs">
                                <tr>
                                    <th class="ps-3 border-0">JUDUL QUIZ</th>
                                    <th class="text-center border-0">PENGERJAAN</th>
                                    <th class="text-end pe-3 border-0">RATA-RATA SKOR</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($hardestQuizzes as $q): 
                                    $attempts = (int) ($q['attempt_count'] ?? 0);
                                    $avg = (float) ($q['avg_score'] ?? 0);
                                ?>
                                    <tr>
                                        <td class="ps-3 fw-semibold text-dark fs-sm">
                                            <?= htmlspecialchars($q['title'] ?? 'Quiz', ENT_QUOTES, 'UTF-8') ?>
                                        </td>
                                        <td class="text-center text-muted fs-sm"><?= number_format($attempts) ?>x</td>
                                        <td class="text-end pe-3">
                                            <span class="badge bg-danger-subtle text-danger fw-semibold"><?= $avg ?></span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="p-4 text-center text-muted small">
                        <i class="bi bi-patch-question d-block fs-3 mb-2 opacity-50" aria-hidden="true"></i>
                        Belum ada data skor kuis pada periode ini.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

</div>