<?php
/**
 * Sub-view: Content Growth Analytics (Tren & Breakdown Produksi Konten)
 * File: app/Views/admin/analytics/content-growth.php
 *
 * @var array $content
 * @var int   $selectedDays
 */

$selectedDays = (int) ($selectedDays ?? $_GET['days'] ?? 30);
$labelPeriode = $selectedDays . ' hari terakhir';

if ($selectedDays === 1) {
    $labelPeriode = 'hari ini';
} elseif ($selectedDays === 365) {
    $labelPeriode = '365 hari terakhir';
}

// Ambil total penambahan konten per modul dalam periode
$materialsNew  = (int) ($content['materials']['new_count'] ?? 0);
$quizzesNew    = (int) ($content['quizzes']['new_count'] ?? 0);
$flashcardsNew = (int) ($content['flashcards']['new_count'] ?? 0);
$vocabNew      = (int) ($content['vocabulary']['new_count'] ?? 0);
$howtoNew      = (int) ($content['howto']['new_count'] ?? 0);

$totalNewContent = $materialsNew + $quizzesNew + $flashcardsNew + $vocabNew + $howtoNew;
?>

<div class="row g-3 mb-4">

    <!-- 1. GRAFIK TREN PERTUMBUHAN KONTEN -->
    <div class="col-12 col-lg-8">
        <div class="card border-0 shadow-sm rounded-3 h-100">
            <div class="card-header bg-white border-bottom py-3 d-flex align-items-center justify-content-between">
                <h6 class="mb-0 fw-bold text-dark d-flex align-items-center">
                    <i class="bi bi-graph-up-arrow me-2 text-primary" aria-hidden="true"></i>
                    <span>Pertumbuhan Konten</span>
                </h6>
                <span class="text-muted fs-xs">
                    Penambahan materi & latihan
                </span>
            </div>
            <div class="card-body p-3">
                <div style="position: relative; height: 280px; width: 100%;">
                    <canvas id="contentGrowthChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. BREAKDOWN PRODUKSI KONTEN PER MODUL -->
    <div class="col-12 col-lg-4">
        <div class="card border-0 shadow-sm rounded-3 h-100">
            <div class="card-header bg-white border-bottom py-3 d-flex align-items-center justify-content-between">
                <h6 class="mb-0 fw-bold text-dark d-flex align-items-center">
                    <i class="bi bi-plus-circle me-2 text-primary" aria-hidden="true"></i>
                    <span>Konten Ditambahkan</span>
                </h6>
                <span class="text-muted fs-xs">
                    <?= htmlspecialchars($labelPeriode, ENT_QUOTES, 'UTF-8') ?>
                </span>
            </div>
            <div class="card-body p-3">
                <div class="d-flex flex-column gap-3">

                    <!-- Materi -->
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="fw-semibold small text-dark d-flex align-items-center">
                                <i class="bi bi-journal-text text-primary me-2" aria-hidden="true"></i> Materi
                            </span>
                            <span class="text-muted fs-xs">
                                +<?= number_format($materialsNew) ?>
                            </span>
                        </div>
                        <div class="progress" style="height: 6px; background-color: #f1f5f9;">
                            <?php $pctMat = $totalNewContent > 0 ? round(($materialsNew / $totalNewContent) * 100) : 0; ?>
                            <div class="progress-bar bg-primary rounded-pill" role="progressbar" style="width: <?= $pctMat ?>%;"></div>
                        </div>
                    </div>

                    <!-- Quiz -->
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="fw-semibold small text-dark d-flex align-items-center">
                                <i class="bi bi-patch-question text-warning me-2" aria-hidden="true"></i> Quiz
                            </span>
                            <span class="text-muted fs-xs">
                                +<?= number_format($quizzesNew) ?>
                            </span>
                        </div>
                        <div class="progress" style="height: 6px; background-color: #f1f5f9;">
                            <?php $pctQuiz = $totalNewContent > 0 ? round(($quizzesNew / $totalNewContent) * 100) : 0; ?>
                            <div class="progress-bar bg-warning rounded-pill" role="progressbar" style="width: <?= $pctQuiz ?>%;"></div>
                        </div>
                    </div>

                    <!-- Flashcard -->
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="fw-semibold small text-dark d-flex align-items-center">
                                <i class="bi bi-card-text text-info me-2" aria-hidden="true"></i> Flashcard
                            </span>
                            <span class="text-muted fs-xs">
                                +<?= number_format($flashcardsNew) ?>
                            </span>
                        </div>
                        <div class="progress" style="height: 6px; background-color: #f1f5f9;">
                            <?php $pctFlash = $totalNewContent > 0 ? round(($flashcardsNew / $totalNewContent) * 100) : 0; ?>
                            <div class="progress-bar bg-info rounded-pill" role="progressbar" style="width: <?= $pctFlash ?>%;"></div>
                        </div>
                    </div>

                    <!-- Kosakata -->
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="fw-semibold small text-dark d-flex align-items-center">
                                <i class="bi bi-collection text-teal me-2" aria-hidden="true"></i> Kosakata
                            </span>
                            <span class="text-muted fs-xs">
                                +<?= number_format($vocabNew) ?>
                            </span>
                        </div>
                        <div class="progress" style="height: 6px; background-color: #f1f5f9;">
                            <?php $pctVocab = $totalNewContent > 0 ? round(($vocabNew / $totalNewContent) * 100) : 0; ?>
                            <div class="progress-bar bg-teal rounded-pill" role="progressbar" style="width: <?= $pctVocab ?>%;"></div>
                        </div>
                    </div>

                    <!-- How-To -->
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="fw-semibold small text-dark d-flex align-items-center">
                                <i class="bi bi-file-text text-success me-2" aria-hidden="true"></i> How-To
                            </span>
                            <span class="text-muted fs-xs">
                                +<?= number_format($howtoNew) ?>
                            </span>
                        </div>
                        <div class="progress" style="height: 6px; background-color: #f1f5f9;">
                            <?php $pctHowto = $totalNewContent > 0 ? round(($howtoNew / $totalNewContent) * 100) : 0; ?>
                            <div class="progress-bar bg-success rounded-pill" role="progressbar" style="width: <?= $pctHowto ?>%;"></div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

</div>