<?php
/**
 * Sub-view: Quiz Questions Table - EMU Japan
 * File: app/Views/admin/quizzes/questions-table.php
 *
 * @var array $questions
 * @var array $quiz
 */

$quizId = (int) $quiz['id'];
?>

<div class="card border-0 shadow-sm rounded-3 mb-4">
    <div class="card-header bg-white border-0 pt-3 px-3 d-flex justify-content-between align-items-center">
        <h6 class="fw-bold text-dark mb-0">
            <i class="bi bi-list-ol text-primary me-1" aria-hidden="true"></i>
            Daftar Soal (<?= count($questions) ?>)
        </h6>
        <a href="<?= BASE_URL ?>admin/quizzes/<?= $quizId ?>/questions/create" class="btn btn-sm btn-primary fw-medium d-inline-flex align-items-center gap-2 shadow-sm rounded-2">
            <i class="bi bi-plus-lg fs-6" aria-hidden="true"></i>
            <span>Tambah Soal</span>
        </a>
    </div>

    <div class="card-body p-0">
        <?php if (!empty($questions)): ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-muted fs-xs">
                        <tr>
                            <th class="ps-3 py-3 border-0" style="width: 50px;">#</th>
                            <th class="py-3 border-0">PERTANYAAN</th>
                            <th class="py-3 border-0 text-center" style="width: 140px;">JAWABAN BENAR</th>
                            <th class="pe-3 py-3 border-0 text-end" style="min-width: 100px;">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($questions as $index => $qq):
                            $questionId   = (int) $qq['id'];
                            $questionText = htmlspecialchars($qq['question'] ?? '', ENT_QUOTES, 'UTF-8');
                            $correct      = strtoupper($qq['correct_answer'] ?? '');
                            $optionMap = [
                                'A' => $qq['option_a'] ?? '',
                                'B' => $qq['option_b'] ?? '',
                                'C' => $qq['option_c'] ?? '',
                                'D' => $qq['option_d'] ?? '',
                            ];
                            $correctText = htmlspecialchars($optionMap[$correct] ?? '', ENT_QUOTES, 'UTF-8');
                        ?>
                            <tr>
                                <td class="ps-3 py-3 text-muted fs-7">
                                    #<?= $index + 1 ?>
                                </td>
                                <td class="py-3">
                                    <span class="fw-medium text-dark fs-7 d-block"><?= $questionText ?></span>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 fw-semibold" title="<?= $correctText ?>">
                                        <?= $correct ?>. <?= mb_strimwidth($correctText, 0, 24, '...') ?>
                                    </span>
                                </td>
                                <td class="pe-3 text-end">
                                    <div class="d-inline-flex align-items-center gap-1">
                                        <a href="<?= BASE_URL ?>admin/quizzes/questions/<?= $questionId ?>/edit"
                                           class="btn btn-sm btn-icon btn-light text-warning rounded-2"
                                           title="Edit Soal" aria-label="Edit Soal">
                                            <i class="bi bi-pencil fs-6" aria-hidden="true"></i>
                                        </a>
                                        <button type="button"
                                                class="btn btn-sm btn-icon btn-light text-danger rounded-2"
                                                data-bs-toggle="modal"
                                                data-bs-target="#deleteQuestionModal<?= $questionId ?>"
                                                title="Hapus Soal" aria-label="Hapus Soal">
                                            <i class="bi bi-trash fs-6" aria-hidden="true"></i>
                                        </button>
                                    </div>

                                    <!-- Modal Delete Soal -->
                                    <div class="modal fade text-start" id="deleteQuestionModal<?= $questionId ?>" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered modal-sm">
                                            <div class="modal-content border-0 shadow">
                                                <div class="modal-body p-4 text-center">
                                                    <div class="rounded-circle bg-danger-subtle text-danger mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                                        <i class="bi bi-exclamation-triangle fs-4" aria-hidden="true"></i>
                                                    </div>
                                                    <h6 class="fw-bold text-dark mb-1">Hapus Soal?</h6>
                                                    <p class="text-muted fs-xs mb-3">
                                                        Soal #<?= $index + 1 ?> akan dihapus permanen dari kuis ini.
                                                    </p>
                                                    <div class="d-flex gap-2">
                                                        <button type="button" class="btn btn-sm btn-light w-100 fw-medium" data-bs-dismiss="modal">
                                                            Batal
                                                        </button>
                                                        <form method="POST" action="<?= BASE_URL ?>admin/quizzes/questions/<?= $questionId ?>/delete" class="w-100">
                                                            <button type="submit" class="btn btn-sm btn-danger w-100 fw-medium">
                                                                Ya, Hapus
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="p-5 text-center text-muted">
                <i class="bi bi-list-ol d-block fs-1 mb-2 opacity-50" aria-hidden="true"></i>
                <h6 class="fw-semibold text-dark mb-1">Belum Ada Soal</h6>
                <p class="fs-xs mb-3">Kuis ini belum memiliki soal. Tambahkan soal pertama sekarang.</p>
                <a href="<?= BASE_URL ?>admin/quizzes/<?= $quizId ?>/questions/create" class="btn btn-sm btn-primary fw-medium d-inline-flex align-items-center gap-2 rounded-2">
                    <i class="bi bi-plus-lg fs-6" aria-hidden="true"></i>
                    <span>Tambah Soal</span>
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>