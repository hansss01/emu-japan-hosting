<?php
/**
 * File: app/Views/quiz/result.php
 * 
 * @var array $quiz
 * @var array $attempt
 * @var array $questions
 */

header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

$questions      = $questions ?? [];
$pageTemplate   = 'quiz-result';
$totalQuestions = count($questions);
?>

<div class="quiz-session">

    <!-- =====================================================
        HEADER (Judul Kuis & Total Waktu)
    ====================================================== -->
    <div class="quiz-header shadow-sm mb-4 bg-white">
        <div class="container-emu d-flex justify-content-between align-items-center py-3">
            <div class="quiz-header-left">
                <h3 class="mb-1 fs-4 text-dark fw-bold"><?= function_exists('e') ? e($quiz['title'] ?? '') : htmlspecialchars($quiz['title'] ?? '', ENT_QUOTES, 'UTF-8') ?></h3>
                <small class="text-muted">
                    <?= function_exists('e') ? e($quiz['level_name'] ?? 'Level') : htmlspecialchars($quiz['level_name'] ?? 'Level', ENT_QUOTES, 'UTF-8') ?>
                    •
                    Review Hasil Ujian
                </small>
            </div>

            <div class="quiz-header-right">
                <div class="timer-box d-flex align-items-center gap-2 px-3 py-2 bg-light rounded-pill border" title="Total Waktu Pengerjaan">
                    <i class="bi bi-stopwatch-fill text-danger"></i>
                    <span class="fw-bold">
                        <?php 
                            $seconds = (int)($attempt['duration_seconds'] ?? 0);
                            echo $seconds >= 3600 ? gmdate("H:i:s", $seconds) : gmdate("i:s", $seconds);
                        ?>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- =====================================================
        BODY UTAMA (Container Pembungkus)
    ====================================================== -->
    <div class="container-emu pb-5">
        <div class="quiz-body">

            <!-- CONTENT KUIS (READ-ONLY REVIEW) -->
            <div class="quiz-content">
                <div id="cbtQuizContainer">
                    <?php foreach ($questions as $index => $question): 
                        $questionNum   = $index + 1;
                        $userAnswer    = trim($question['selected_answer'] ?? '');
                        $correctAnswer = trim($question['correct_answer'] ?? '');
                        $isCorrect     = (int)($question['is_correct'] ?? 0) === 1;
                    ?>
                        <div class="question-card <?= $index === 0 ? 'active-question' : '' ?>"
                             data-question="<?= $index ?>"
                             id="question-box-<?= $questionNum ?>"
                             <?= $index != 0 ? 'style="display:none;"' : '' ?>>
                            
                            <!-- Progress Status -->
                            <div class="question-progress text-muted small mb-3">
                                <span id="progress-current"><?= $questionNum ?></span>/<span><?= $totalQuestions ?></span>
                                <div class="mt-2">
                                    <?php if ($isCorrect): ?>
                                        <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-1">
                                            <i class="bi bi-check-circle-fill me-1"></i> Benar
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-3 py-1">
                                            <i class="bi bi-x-circle-fill me-1"></i> Salah
                                        </span>
                                    <?php endif; ?>
                                </div>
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

                            <!-- Pilihan Jawaban (Mendukung Opsi Acak / Shuffled) -->
                            <div class="question-options">
                                <?php
                                $options = isset($question['shuffled_options']) && is_array($question['shuffled_options']) 
                                    ? $question['shuffled_options'] 
                                    : [
                                        'A' => $question['option_a'] ?? '',
                                        'B' => $question['option_b'] ?? '',
                                        'C' => $question['option_c'] ?? '',
                                        'D' => $question['option_d'] ?? ''
                                    ];

                                foreach ($options as $letter => $value):
                                    if (trim((string)$value) === '') continue;

                                    $valTrimmed = trim((string)$value);
                                    
                                    $isThisUserChoice = ($userAnswer === (string)$letter || ($userAnswer !== '' && $userAnswer === $valTrimmed));
                                    $isThisCorrect    = ($correctAnswer === (string)$letter || ($correctAnswer !== '' && $correctAnswer === $valTrimmed));

                                    $reviewClass = '';
                                    if ($isThisCorrect) {
                                        $reviewClass = 'correct'; 
                                    } elseif ($isThisUserChoice && !$isThisCorrect) {
                                        $reviewClass = 'wrong';   
                                    }
                                ?>
                                    <div class="option-label <?= $reviewClass ?> mb-3">
                                        <div class="option-letter"><?= $letter ?></div>
                                        <div class="option-text flex-grow-1"><?= function_exists('e') ? e($value) : htmlspecialchars($value, ENT_QUOTES, 'UTF-8') ?></div>
                                        <div class="small fw-bold">
                                            <?php if ($isThisCorrect): ?>
                                                <span class="text-success"><i class="bi bi-check-lg me-1"></i> Benar</span>
                                            <?php endif; ?>
                                            <?php if ($isThisUserChoice && !$isThisCorrect): ?>
                                                <span class="text-danger"><i class="bi bi-x-lg me-1"></i> Jawaban Anda</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <!-- Penjelasan / Pembahasan -->
                            <?php if (!empty($question['explanation'])): ?>
                                <div class="p-3 bg-info-subtle border border-info-subtle rounded-3 text-info-emphasis mt-4 small">
                                    <strong><i class="bi bi-info-circle-fill me-1"></i> Penjelasan:</strong><br>
                                    <?= nl2br(function_exists('e') ? e($question['explanation']) : htmlspecialchars($question['explanation'], ENT_QUOTES, 'UTF-8')) ?>
                                </div>
                            <?php endif; ?>

                        </div>
                    <?php endforeach; ?>

                    <!-- Navigasi Tombol (Sebelumnya / Selanjutnya) -->
                    <div class="question-navigation mt-4">
                        <button type="button" class="btn btn-outline-secondary px-4 rounded-pill" id="btn-prev" disabled>
                            <i class="bi bi-arrow-left me-1"></i> Sebelumnya
                        </button>

                        <button type="button" class="btn btn-danger px-4 rounded-pill" id="btn-next">
                            Selanjutnya <i class="bi bi-arrow-right ms-1"></i>
                        </button>
                    </div>

                </div>
            </div>

            <!-- SIDEBAR (Statistik & Navigasi Nomor) -->
            <aside class="quiz-sidebar">
                <div class="sidebar-card">

                    <h5 class="sidebar-title border-bottom pb-2 mb-3">
                        <i class="bi bi-bar-chart-fill me-2 text-danger"></i> Statistik Hasil
                    </h5>

                    <div class="sidebar-info small mb-2 d-flex justify-content-between">
                        <span>Skor Total:</span>
                        <strong class="text-danger"><?= $attempt['score'] ?? 0 ?> / 100</strong>
                    </div>
                    <div class="sidebar-info small mb-2 d-flex justify-content-between">
                        <span>Jawaban Benar:</span>
                        <strong class="text-success"><?= $attempt['correct_answers'] ?? 0 ?> Soal</strong>
                    </div>
                    <div class="sidebar-info small mb-2 d-flex justify-content-between">
                        <span>Jawaban Salah:</span>
                        <strong class="text-danger"><?= $attempt['wrong_answers'] ?? 0 ?> Soal</strong>
                    </div>
                    <div class="sidebar-info small mb-3 d-flex justify-content-between">
                        <span>Total Waktu:</span>
                        <strong class="text-dark">
                            <?php 
                                $seconds = (int)($attempt['duration_seconds'] ?? 0);
                                echo $seconds >= 3600 ? gmdate("H:i:s", $seconds) : gmdate("i:s", $seconds);
                            ?>
                        </strong>
                    </div>

                    <div class="sidebar-title border-top pt-3 mb-2">
                        <i class="bi bi-grid-3x3-gap-fill me-2 text-danger"></i> Navigasi Soal
                    </div>

                    <div class="question-grid" id="question-grid">
                        <?php foreach ($questions as $index => $question): 
                            $isCorrect   = (int)($question['is_correct'] ?? 0) === 1;
                            $statusClass = $isCorrect ? 'correct' : 'wrong';
                        ?>
                            <button type="button" 
                                    class="question-number question-number-btn <?= $statusClass ?> <?= $index == 0 ? 'active' : '' ?>" 
                                    data-target="<?= $index ?>" 
                                    data-index="<?= $index ?>" 
                                    id="nav-<?= $index ?>">
                                <?= $index + 1 ?>
                            </button>
                        <?php endforeach; ?>
                    </div>

                    <hr class="my-3">

                    <div class="sidebar-legend">
                        <div>
                            <span class="legend" style="background: #16a34a;"></span> Benar
                        </div>
                        <div>
                            <span class="legend" style="background: #dc2626;"></span> Salah
                        </div>
                        <div>
                            <span class="legend active" style="background: #9d0b03;"></span> Sedang dibuka
                        </div>
                    </div>

                    <div class="sidebar-submit mt-3">
                        <a href="<?= function_exists('url') ? url('quiz/' . ($quiz['slug'] ?? '')) : '/quiz/' . ($quiz['slug'] ?? '') ?>" class="btn btn-dark w-100 rounded-pill fw-bold py-2">
                            <i class="bi bi-box-arrow-right me-1"></i> Selesai & Kembali
                        </a>
                    </div>

                </div>
            </aside>

        </div>
    </div>

</div>