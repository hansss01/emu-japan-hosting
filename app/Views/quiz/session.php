<?php
/**
 * File: app/Views/quiz/session.php
 * 
 * @var array $quiz
 * @var array $attempt
 * @var array $questions
 * @var int $attemptId
 */
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

$questions      = $questions ?? [];
$pageTemplate   = 'quiz-session';
$totalQuestions = count($questions);

// -------------------------------------------------------------
// HITUNG HITUNGAN WAKTU DURASI KUIS
// -------------------------------------------------------------
$durationMinutes  = (int)($quiz['duration_minutes'] ?? $quiz['time_limit_minutes'] ?? 10);
$durationSeconds  = $durationMinutes * 60;

$startedAt        = isset($attempt['started_at']) ? strtotime($attempt['started_at']) : time();
$elapsedSeconds   = time() - $startedAt;
$remainingSeconds = max(0, $durationSeconds - $elapsedSeconds);
?>

<div class="quiz-session">

    <!-- =====================================================
        HEADER (Judul Kuis & Timer Durasi Waktu)
    ====================================================== -->
    <div class="quiz-header shadow-sm mb-4 bg-white">
        <div class="container-emu d-flex justify-content-between align-items-center py-3">
            <div class="quiz-header-left">
                <h3 class="mb-1 fs-4 text-dark fw-bold"><?= function_exists('e') ? e($quiz['title'] ?? '') : htmlspecialchars($quiz['title'] ?? '', ENT_QUOTES, 'UTF-8') ?></h3>
                <small class="text-muted">
                    <?= function_exists('e') ? e($quiz['level_name'] ?? 'JLPT') : htmlspecialchars($quiz['level_name'] ?? 'JLPT', ENT_QUOTES, 'UTF-8') ?>
                    •
                    <?= function_exists('e') ? e($quiz['category_name'] ?? 'Kategori') : htmlspecialchars($quiz['category_name'] ?? 'Kategori', ENT_QUOTES, 'UTF-8') ?>
                </small>
            </div>

            <div class="quiz-header-right">
                <div class="timer-box d-flex align-items-center gap-2 px-3 py-2 bg-light rounded-pill border" title="Sisa Waktu Pengerjaan">
                    <i class="bi bi-clock-history text-danger fs-5"></i>
                    <span id="timer-display" class="fw-bold text-danger fs-5">00:00</span>
                </div>
            </div>
        </div>
    </div>

    <!-- =====================================================
        BODY UTAMA (Daftar Soal & Sidebar)
    ====================================================== -->
    <div class="container-emu pb-5">
        <div class="quiz-body">

            <!-- CONTENT KUIS -->
            <div class="quiz-content">
                <form id="quizForm" action="<?= function_exists('url') ? url("quiz/{$quiz['slug']}/submit") : '/quiz/' . ($quiz['slug'] ?? '') . '/submit' ?>" method="POST">
                    <input type="hidden" name="attempt_id" value="<?= $attemptId ?>">

                    <?php foreach ($questions as $index => $question): 
                        $questionId = (int)($question['question_id'] ?? $question['id']);
                    ?>
                        <div class="question-card" data-question="<?= $index ?>" <?= $index != 0 ? 'style="display:none;"' : '' ?>>
                            
                            <!-- Progress -->
                            <div class="question-progress text-muted small mb-3">
                                Pertanyaan ke-<span id="progress-current"><?= $index + 1 ?></span> dari <span><?= $totalQuestions ?></span>
                            </div>

                            <!-- Pertanyaan -->
                            <div class="question-title fw-bold fs-5 mb-4 text-dark">
                                <?= nl2br(function_exists('e') ? e($question['question'] ?? '') : htmlspecialchars($question['question'] ?? '', ENT_QUOTES, 'UTF-8')) ?>
                            </div>

                            <?php if (!empty($question['image'])): ?>
                                <div class="mb-4">
                                    <img src="<?= function_exists('asset') ? asset('uploads/questions/' . $question['image']) : '/uploads/questions/' . $question['image'] ?>" alt="Ilustrasi Soal" class="img-fluid rounded-3 border" style="max-height: 220px;">
                                </div>
                            <?php endif; ?>

                            <!-- Pilihan Jawaban -->
                            <div class="question-options">
                                <?php
                                $options = $question['shuffled_options'] ?? [
                                    'A' => $question['option_a'] ?? '',
                                    'B' => $question['option_b'] ?? '',
                                    'C' => $question['option_c'] ?? '',
                                    'D' => $question['option_d'] ?? ''
                                ];

                                foreach ($options as $letter => $value):
                                    if (trim((string)$value) === '') continue;
                                ?>
                                    <div class="option-item mb-3">
                                        <!-- FIX VALUE = $letter agar kunci A, B, C, D terkirim ke Controller -->
                                        <input class="answer-radio" 
                                               type="radio" 
                                               id="q<?= $questionId . '_' . $letter ?>" 
                                               name="answers[<?= $questionId ?>]" 
                                               value="<?= $letter ?>">
                                               
                                        <label class="option-label d-flex align-items-center p-3 border rounded-3 cursor-pointer" for="q<?= $questionId . '_' . $letter ?>">
                                            <span class="option-letter me-3 fw-bold rounded-circle border d-inline-flex align-items-center justify-content-center" style="width:32px; height:32px;"><?= $letter ?></span>
                                            <span class="option-text flex-grow-1"><?= function_exists('e') ? e($value) : htmlspecialchars($value, ENT_QUOTES, 'UTF-8') ?></span>
                                        </label>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>

                    <!-- Navigasi Tombol -->
                    <div class="question-navigation mt-4 d-flex justify-content-between">
                        <button type="button" class="btn btn-outline-secondary px-4 rounded-pill" id="btn-prev" disabled>
                            <i class="bi bi-arrow-left me-1"></i> Sebelumnya
                        </button>

                        <button type="button" class="btn btn-danger px-4 rounded-pill" id="btn-next">
                            Selanjutnya <i class="bi bi-arrow-right ms-1"></i>
                        </button>
                    </div>

                </form>
            </div>

            <!-- SIDEBAR NAVIGASI GRID -->
            <aside class="quiz-sidebar">
                <div class="sidebar-card p-4 bg-white border rounded-4 shadow-sm">

                    <h5 class="sidebar-title fw-bold border-bottom pb-2 mb-3">Progress Quiz</h5>

                    <div class="sidebar-info d-flex justify-content-between small mb-3">
                        <span>Total Soal:</span>
                        <strong><?= $totalQuestions ?> Soal</strong>
                    </div>

                    <div class="question-grid d-grid gap-2" id="question-grid" style="grid-template-columns: repeat(5, 1fr);">
                        <?php foreach ($questions as $index => $question): ?>
                            <button type="button" 
                                    class="question-number btn btn-sm btn-outline-secondary rounded-3 <?= $index == 0 ? 'active' : '' ?>" 
                                    data-target="<?= $index ?>" 
                                    id="nav-<?= $index ?>">
                                <?= $index + 1 ?>
                            </button>
                        <?php endforeach; ?>
                    </div>

                    <hr class="my-3">

                    <div class="sidebar-legend small text-muted d-flex flex-column gap-1 mb-4">
                        <div>
                            <span class="legend completed d-inline-block rounded-circle bg-success me-2" style="width:10px; height:10px;"></span> Dijawab
                        </div>
                        <div>
                            <span class="legend unanswered d-inline-block rounded-circle bg-secondary me-2" style="width:10px; height:10px;"></span> Belum
                        </div>
                        <div>
                            <span class="legend active d-inline-block rounded-circle bg-danger me-2" style="width:10px; height:10px;"></span> Sedang dibuka
                        </div>
                    </div>

                    <div class="sidebar-submit">
                        <button type="submit" form="quizForm" class="btn btn-danger w-100 rounded-pill py-2 fw-bold" id="btn-submit">
                            <i class="bi bi-check-circle me-1"></i> Selesai Quiz
                        </button>
                    </div>

                </div>
            </aside>

        </div>
    </div>

</div>

<!-- Modal Konfirmasi Submit -->
<div class="modal fade" id="quizConfirmModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-light border-bottom px-4 py-3">
                <h5 class="modal-title fw-bold text-dark" id="modalConfirmTitle">Konfirmasi Selesai</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body px-4 py-4">
                <p id="modalConfirmMessage" class="text-secondary fs-6 mb-0 leading-relaxed">
                    Apakah Anda yakin ingin menyelesaikan kuis ini? Pastikan seluruh soal telah Anda periksa kembali.
                </p>
            </div>
            <div class="modal-footer bg-light border-top px-4 py-3 gap-2">
                <button type="button" class="btn btn-outline-secondary px-4 rounded-pill" id="modalBtnCancel" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger px-4 rounded-pill" id="modalBtnOk">Ya, Selesaikan</button>
            </div>
        </div>
    </div>
</div>

<!-- Variabel Kompatibilitas untuk JS Durasi & CBT -->
<script>
    const QUIZ_DATA = {
        totalQuestions: <?= (int)$totalQuestions ?>,
        attemptId: <?= (int)$attemptId ?>,
        slug: "<?= function_exists('e') ? e($quiz['slug'] ?? '') : htmlspecialchars($quiz['slug'] ?? '', ENT_QUOTES, 'UTF-8') ?>",
        durationMinutes: <?= (int)$durationMinutes ?>,
        remainingSeconds: <?= (int)$remainingSeconds ?>
    };
</script>