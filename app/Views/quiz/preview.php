<?php
/**
 * File: app/Views/quiz/preview.php
 * Halaman Preview / Detail Persiapan Kuis (EMU Japan Style)
 * 
 * @var array $quiz
 * @var array $quizStatistic
 * @var array $attemptHistory
 * @var array $sidebarQuiz
 * @var array $questions
 */

$pageTemplate   = 'quiz';

$quizStatistic  = $quizStatistic ?? [];
$attemptHistory = $attemptHistory ?? [];
$sidebarQuiz    = $sidebarQuiz ?? [];
$questions      = $questions ?? [];

// Paksa casting ke float/int agar nilai tidak tertinggal jika berupa string
$bestScore     = isset($quizStatistic['best_score']) ? (float)$quizStatistic['best_score'] : 0;
$totalAttempts = isset($quizStatistic['total_attempts']) ? (int)$quizStatistic['total_attempts'] : 0;
$lastAttempt   = $quizStatistic['last_attempt'] ?? null;
$isLoggedIn    = isset($_SESSION['user_id']) || isset($_SESSION['user']['id']);
$baseUrl       = rtrim(function_exists('url') ? url('') : (BASE_URL ?? ''), '/');

/**
 * Helper ringkas untuk badge warna skor.
 */
if (!function_exists('getScoreBadgeClass')) {
    function getScoreBadgeClass(float $score): string {
        if ($score >= 90)  return 'bg-success text-white border-success';
        if ($score >= 70)  return 'bg-primary text-white border-primary';
        if ($score >= 50)  return 'bg-warning text-dark border-warning';
        return 'bg-danger text-white border-danger';
    }
}
?>

<main class="quiz-preview-page py-4">
    <div class="container-emu">
        <div class="row g-4 align-items-start">

            <!-- CONTENT UTAMA PREVIEW -->
            <div class="col-lg-8">

                <!-- Card Info Kuis & Statistik Utama -->
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4" style="border: 1px solid rgba(0,0,0,0.06) !important;">
                    
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-3 py-1 fw-semibold">
                            <?= function_exists('e') ? e($quiz['level_name'] ?? 'Level') : htmlspecialchars($quiz['level_name'] ?? 'Level', ENT_QUOTES, 'UTF-8') ?>
                        </span>
                        <span class="text-muted">•</span>
                        <span class="text-muted small"><?= function_exists('e') ? e($quiz['category_name'] ?? 'Kategori') : htmlspecialchars($quiz['category_name'] ?? 'Kategori', ENT_QUOTES, 'UTF-8') ?></span>
                    </div>

                    <h2 class="fw-bold mb-2 text-dark"><?= function_exists('e') ? e($quiz['title'] ?? 'Judul Kuis') : htmlspecialchars($quiz['title'] ?? 'Judul Kuis', ENT_QUOTES, 'UTF-8') ?></h2>

                    <?php if (!empty($quiz['description'])): ?>
                        <p class="text-muted mb-4 small"><?= function_exists('e') ? e($quiz['description']) : htmlspecialchars($quiz['description'], ENT_QUOTES, 'UTF-8') ?></p>
                    <?php endif; ?>

                    <h6 class="fw-bold mb-3 text-dark border-top pt-3">Statistik & Info Kuis</h6>

                    <div class="row g-3">
                        <div class="col-md-3 col-6">
                            <div class="p-3 border rounded-3 d-flex flex-column justify-content-center h-100 bg-light-subtle">
                                <small class="text-muted fw-semibold mb-1" style="font-size: 0.78rem;">Total Soal</small>
                                <strong class="fs-6 text-dark"><?= $quiz['total_questions'] ?? count($questions) ?> Soal</strong>
                            </div>
                        </div>

                        <div class="col-md-3 col-6">
                            <div class="p-3 border rounded-3 d-flex flex-column justify-content-center h-100 bg-light-subtle">
                                <small class="text-muted fw-semibold mb-1" style="font-size: 0.78rem;">Durasi</small>
                                <strong class="fs-6 text-dark"><?= (int)($quiz['duration_minutes'] ?? $quiz['time_limit_minutes'] ?? 10) ?> Menit</strong>
                            </div>
                        </div>

                        <div class="col-md-3 col-6">
                            <div class="p-3 border rounded-3 d-flex flex-column justify-content-center h-100 bg-light-subtle">
                                <small class="text-muted fw-semibold mb-1" style="font-size: 0.78rem;">Skor Tertinggi</small>
                                <div>
                                    <?php if ($bestScore > 0): ?>
                                        <span class="badge <?= getScoreBadgeClass($bestScore) ?> border rounded-pill px-3 py-1 fs-6">
                                            <?= $bestScore ?>/100
                                        </span>
                                    <?php else: ?>
                                        <span class="text-muted fw-bold">-</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3 col-6">
                            <div class="p-3 border rounded-3 d-flex flex-column justify-content-center h-100 bg-light-subtle">
                                <small class="text-muted fw-semibold mb-1" style="font-size: 0.78rem;">Percobaan</small>
                                <span class="fw-bold text-dark fs-6"><?= $totalAttempts ?> kali</span>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="p-3 border rounded-3 d-flex justify-content-between align-items-center bg-light-subtle">
                                <small class="text-muted fw-semibold" style="font-size: 0.78rem;">Terakhir Dikerjakan</small>
                                <span class="fw-semibold text-dark small">
                                    <?= $lastAttempt ? date("d M Y - H:i", strtotime($lastAttempt)) : "-" ?>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card Riwayat Percobaan -->
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4" style="border: 1px solid rgba(0,0,0,0.06) !important;">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold mb-0 text-dark h6">Riwayat Percobaan</h5>
                        <?php if (!empty($attemptHistory)): ?>
                            <small class="text-muted" style="font-size: 0.75rem;">Klik kolom Tanggal atau Skor untuk mengurutkan</small>
                        <?php endif; ?>
                    </div>

                    <?php if (!empty($attemptHistory)): ?>
                        <div class="attempt-history-scroll border rounded-3">
                            <div class="table-responsive mb-0">
                                <table class="table table-hover align-middle mb-0" id="attemptHistoryTable">
                                    <thead class="table-light sticky-top">
                                        <tr>
                                            <th style="width: 30%;">#</th>
                                            <th style="width: 40%;" class="sortable-header" data-sort="date">
                                                Tanggal <i class="bi bi-arrow-down-up text-muted ms-1 small" id="sortDateIcon"></i>
                                            </th>
                                            <th style="width: 30%;" class="sortable-header" data-sort="score">
                                                Skor <i class="bi bi-arrow-down-up text-muted ms-1 small" id="sortScoreIcon"></i>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody id="attemptHistoryBody">
                                        <?php 
                                        $originalCount = count($attemptHistory);
                                        foreach ($attemptHistory as $index => $attempt): 
                                            $scoreVal = (float)($attempt['score'] ?? 0);
                                        ?>
                                            <tr data-original-index="<?= $index ?>" 
                                                data-date-time="<?= strtotime($attempt['created_at']) ?>" 
                                                data-score-val="<?= $scoreVal ?>">
                                                <td class="fw-semibold text-muted attempt-no-label">Percobaan <?= $originalCount - $index ?></td>
                                                <td class="small"><?= date("d M Y, H:i", strtotime($attempt['created_at'])) ?></td>
                                                <td>
                                                    <span class="badge <?= getScoreBadgeClass($scoreVal) ?> border rounded-pill px-3 py-1">
                                                        <?= $scoreVal ?> / 100
                                                    </span>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-4 text-muted border rounded-3 bg-light">
                            <i class="bi bi-journal-x fs-2 opacity-50"></i>
                            <p class="mt-2 mb-0 small">Kamu belum pernah mengerjakan quiz ini.</p>
                        </div>
                    <?php endif; ?>
                </div>

<!-- ACTION BAR: AKSES KUIS ATAU STATE BELUM LOGIN -->
<div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4" style="border: 1px solid rgba(0,0,0,0.06) !important;">
    <div class="d-sm-flex align-items-center justify-content-between gap-3 text-center text-sm-start">
        <div>
            <h6 class="fw-bold mb-1 text-dark">Sudah siap menguji pemahamanmu?</h6>
            <p class="text-muted small mb-0">Kerjakan kuis untuk menyimpan skor dan progres belajarmu.</p>
        </div>
        <div class="mt-3 mt-sm-0 flex-shrink-0">
            <?php if ($isLoggedIn): ?>
                <a href="<?= function_exists('url') ? url('quiz/start/' . ($quiz['slug'] ?? '')) : '/quiz/start/' . ($quiz['slug'] ?? '') ?>" 
                   class="btn btn-danger rounded-pill px-4 py-2.5 fw-bold shadow-sm transition-all">
                    <i class="bi bi-play-circle-fill me-1.5"></i> Mulai Quiz
                </a>
            <?php else: ?>
                <button type="button" 
                        class="btn btn-danger rounded-pill px-4 py-2.5 fw-bold shadow-sm transition-all"
                        data-bs-toggle="modal" 
                        data-bs-target="#loginPromptModal"
                        onclick="if(typeof setLoginPromptMessage === 'function') setLoginPromptMessage('Silakan login terlebih dahulu untuk memulai kuis dan mencatat skor jawaban Anda.');">
                    <i class="bi bi-lock-fill me-1.5"></i>
                    <span>Mulai Quiz</span>
                </button>
            <?php endif; ?>
        </div>
    </div>
</div>

            </div>

            <!-- SIDEBAR DAFTAR QUIZ (NAVIGATOR DISERAGAMKAN) -->
            <div class="col-lg-4">
                <aside class="sidebar-navigator card border-0 shadow-sm rounded-4 bg-white overflow-hidden sticky-lg-top" style="top: 2rem; border: 1px solid rgba(0,0,0,0.06) !important;">
                    
                    <!-- SIDEBAR HEADER -->
                    <div class="p-3 bg-white border-bottom d-flex align-items-center justify-content-between">
                        <div>
                            <small class="text-uppercase tracking-wider text-muted fw-bold d-block mb-1" style="font-size: 0.68rem; letter-spacing: 0.5px;">
                                PEMBELAJARAN
                            </small>
                            <h6 class="mb-0 fw-bold text-dark">Daftar Quiz <?= function_exists('e') ? e($quiz['level_name'] ?? '') : htmlspecialchars($quiz['level_name'] ?? '', ENT_QUOTES, 'UTF-8') ?></h6>
                        </div>
                    </div>

                    <!-- NAVIGATOR CATEGORIES & ITEMS -->
                    <div class="navigator-list" style="max-height: calc(100vh - 200px); overflow-y: auto;">
                        <?php if (!empty($sidebarQuiz)): ?>
                            <?php foreach ($sidebarQuiz as $catIndex => $category): ?>
                                <?php 
                                $hasActiveQuiz = false;
                                if (!empty($category['quizzes'])) {
                                    foreach ($category['quizzes'] as $qItem) {
                                        if (!empty($qItem['active'])) {
                                            $hasActiveQuiz = true;
                                            break;
                                        }
                                    }
                                }
                                $collapseId = "categoryCollapse_" . $catIndex;
                                ?>
                                <div class="border-bottom">
                                    <div class="sidebar-category-toggle p-3 d-flex align-items-center justify-content-between bg-light-subtle cursor-pointer"
                                         data-bs-toggle="collapse" 
                                         data-bs-target="#<?= $collapseId ?>" 
                                         aria-expanded="<?= $hasActiveQuiz ? 'true' : 'false' ?>"
                                         aria-controls="<?= $collapseId ?>">
                                        <span class="fw-bold text-dark small">
                                            <?= function_exists('e') ? e($category['name'] ?? '') : htmlspecialchars($category['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                        </span>
                                        <i class="bi bi-chevron-down chevron-icon small text-muted"></i>
                                    </div>

                                    <div class="collapse <?= $hasActiveQuiz ? 'show' : '' ?>" id="<?= $collapseId ?>">
                                        <div class="d-flex flex-column bg-white">
                                            <?php if (!empty($category['quizzes'])): ?>
                                                <?php foreach ($category['quizzes'] as $item): 
                                                    $itemScore   = (float)($item['score'] ?? 0);
                                                    $isActive    = !empty($item['active']);
                                                    $isCompleted = !empty($item['completed']);
                                                    $itemUrl     = function_exists('url') ? url('quiz/' . ($item['slug'] ?? '')) : '/quiz/' . ($item['slug'] ?? '');
                                                ?>
                                                    <a href="<?= $itemUrl ?>" 
                                                       class="navigator-item d-flex align-items-center justify-content-between p-3 text-decoration-none border-top transition-all <?= $isActive ? 'bg-light active' : 'hover-bg-light' ?>">
                                                        
                                                        <!-- Judul + Ikon dengan Jarak yang Pas (gap-3 & flex-shrink-0) -->
                                                        <div class="d-flex align-items-center gap-3 me-2 overflow-hidden">
                                                            <span class="navigator-status-icon flex-shrink-0 d-inline-flex align-items-center justify-content-center" style="width: 20px;">
                                                                <?php if ($isCompleted): ?>
                                                                    <i class="bi bi-check-circle-fill text-success fs-6" title="Sudah Dipelajari"></i>
                                                                <?php elseif ($isActive): ?>
                                                                    <i class="bi bi-record-circle-fill text-danger fs-6" title="Sedang Dibuka"></i>
                                                                <?php else: ?>
                                                                    <i class="bi bi-circle text-muted fs-6" title="Belum Dipelajari"></i>
                                                                <?php endif; ?>
                                                            </span>
                                                            
                                                            <span class="text-truncate <?= $isActive ? 'fw-bold text-dark' : ($isCompleted ? 'fw-semibold text-dark' : 'fw-normal text-secondary') ?>" style="font-size: 0.875rem;">
                                                                <?= function_exists('e') ? e($item['title'] ?? '') : htmlspecialchars($item['title'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                                            </span>
                                                        </div>

                                                        <div class="d-flex align-items-center gap-1.5 flex-shrink-0">
                                                            <?php if ($isCompleted && !$isActive): ?>
                                                                <span class="badge <?= getScoreBadgeClass($itemScore) ?> border rounded-pill px-2 py-0.5" style="font-size: 0.68rem;">
                                                                    <?= $itemScore ?>
                                                                </span>
                                                            <?php endif; ?>

                                                            <?php if ($isActive): ?>
                                                                <span class="badge bg-danger-subtle text-danger fw-bold px-2 py-0.5" style="font-size: 0.68rem;">
                                                                    Sedang Dibuka
                                                                </span>
                                                            <?php endif; ?>
                                                        </div>
                                                    </a>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="text-muted small p-3 text-center">Tidak ada quiz lainnya.</div>
                        <?php endif; ?>
                    </div>

                </aside>
            </div>

        </div>
    </div>
</main>