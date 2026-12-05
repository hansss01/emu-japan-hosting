<?php
/**
 * View: Kelola Pertanyaan & Detail Kuis - EMU Japan
 * File: app/Views/admin/quizzes/show.php
 *
 * @var array $quiz        Data detail kuis
 * @var array $questions   Daftar pertanyaan kuis
 */

use App\Constants\ContentStatus;

$quizId             = (int) $quiz['id'];
$quizTitle          = htmlspecialchars($quiz['title'] ?? '', ENT_QUOTES, 'UTF-8');
$quizSlug           = htmlspecialchars($quiz['slug'] ?? '', ENT_QUOTES, 'UTF-8');
$description        = htmlspecialchars($quiz['description'] ?? '', ENT_QUOTES, 'UTF-8');
$categoryName       = htmlspecialchars($quiz['category_name'] ?? 'Umum', ENT_QUOTES, 'UTF-8');
$levelName          = htmlspecialchars($quiz['level_name'] ?? 'Semua Level', ENT_QUOTES, 'UTF-8');
$durationMinutes    = (int) ($quiz['duration_minutes'] ?? 15);
$totalQuestions     = (int) ($quiz['total_questions'] ?? 20);
$actualQuestions    = count($questions);
$isShuffleQuestions = (int) ($quiz['is_shuffle_questions'] ?? 1);
$isShuffleOptions   = (int) ($quiz['is_shuffle_options'] ?? 1);
$status             = (int) ($quiz['status'] ?? ContentStatus::DRAFT);
$createdAt          = !empty($quiz['created_at']) ? date('d M Y, H:i', strtotime($quiz['created_at'])) : '-';
$updatedAt          = !empty($quiz['updated_at']) ? date('d M Y, H:i', strtotime($quiz['updated_at'])) : '-';
?>

<div class="quizzes-container">

    <!-- Flash Messages -->
    <?php if (!empty($_SESSION['flash_success'])): ?>
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center" role="alert">
            <i class="bi bi-check-circle me-2 fs-5" aria-hidden="true"></i>
            <span><?= htmlspecialchars($_SESSION['flash_success'], ENT_QUOTES, 'UTF-8') ?></span>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['flash_success']); ?>
    <?php endif; ?>

    <?php if (!empty($_SESSION['flash_error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center" role="alert">
            <i class="bi bi-exclamation-triangle me-2 fs-5" aria-hidden="true"></i>
            <span><?= htmlspecialchars($_SESSION['flash_error'], ENT_QUOTES, 'UTF-8') ?></span>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['flash_error']); ?>
    <?php endif; ?>

    <!-- 1. HEADER HALAMAN -->
    <div class="admin-page-header mb-4">
        <div class="title-group">
            <h1 class="d-flex align-items-center">
                <i class="bi bi-patch-question text-primary me-2" aria-hidden="true"></i>
                <span><?= $quizTitle ?></span>
            </h1>
            <p class="text-muted mb-0">
                Kelola soal latihan, pilihan jawaban, dan pengaturan kuis.
            </p>
        </div>

        <div class="admin-page-actions d-flex flex-wrap gap-2">
            <a href="<?= BASE_URL ?>admin/quizzes" class="btn-admin btn-admin-secondary">
                <i class="bi bi-arrow-left" aria-hidden="true"></i>
                <span>Kembali</span>
            </a>
            <a href="<?= BASE_URL ?>admin/quizzes/<?= $quizId ?>/edit" class="btn-admin btn-admin-secondary">
                <i class="bi bi-pencil" aria-hidden="true"></i>
                <span>Edit Kuis</span>
            </a>
            <button type="button" class="btn-admin btn-admin-primary" data-bs-toggle="modal" data-bs-target="#addQuestionModal">
                <i class="bi bi-plus-lg" aria-hidden="true"></i>
                <span>Tambah Soal</span>
            </button>
        </div>
    </div>

    <!-- 2. LAYOUT GRID RESPONSIVE (MOBILE: INFO KUIS DI ATAS, DESKTOP: SIDEBAR KANAN) -->
    <div class="row g-4">

        <!-- KANAN / MOBILE ATAS: SINGLE PANEL INFORMASI KUIS UTAMA -->
        <div class="col-12 col-lg-4 order-1 order-lg-2">
            <div class="admin-card">
                <div class="admin-card-header mb-3 pb-2 border-bottom">
                    <h6 class="admin-card-title fw-bold text-dark mb-0 d-flex align-items-center">
                        <i class="bi bi-info-circle me-2 text-primary"></i>
                        <span>Informasi Kuis</span>
                    </h6>
                </div>

                <div class="admin-card-body">
                    <ul class="list-unstyled mb-0 fs-xs d-flex flex-column gap-2.5">
                        <li class="d-flex justify-content-between align-items-center py-1 border-bottom">
                            <span class="text-muted">Status</span>
                            <span class="badge-admin <?= ContentStatus::badgeClass($status) ?>">
                                <?= ContentStatus::label($status) ?>
                            </span>
                        </li>
                        <li class="d-flex justify-content-between align-items-center py-1 border-bottom">
                            <span class="text-muted">Kategori</span>
                            <span class="fw-semibold text-dark"><?= $categoryName ?></span>
                        </li>
                        <li class="d-flex justify-content-between align-items-center py-1 border-bottom">
                            <span class="text-muted">Level</span>
                            <span class="badge bg-light text-dark border px-2 py-0.5 fw-medium"><?= $levelName ?></span>
                        </li>
                        <li class="d-flex justify-content-between align-items-center py-1 border-bottom">
                            <span class="text-muted">Durasi</span>
                            <span class="fw-semibold text-dark"><?= $durationMinutes ?> Menit</span>
                        </li>
                        <li class="d-flex justify-content-between align-items-center py-1 border-bottom">
                            <span class="text-muted">Total Soal</span>
                            <span class="fw-semibold text-dark"><?= $totalQuestions ?> Soal</span>
                        </li>
                        <li class="d-flex justify-content-between align-items-center py-1 border-bottom">
                            <span class="text-muted">Slug URL</span>
                            <span class="font-monospace text-muted text-break ms-2"><?= $quizSlug ?></span>
                        </li>
                        <li class="d-flex justify-content-between align-items-center py-1 border-bottom">
                            <span class="text-muted">Dibuat</span>
                            <span class="text-dark"><?= $createdAt ?></span>
                        </li>
                        <li class="d-flex justify-content-between align-items-center py-1 border-bottom">
                            <span class="text-muted">Diperbarui</span>
                            <span class="text-dark"><?= $updatedAt ?></span>
                        </li>
                        <li class="py-2 border-bottom">
                            <span class="text-muted d-block mb-1">Deskripsi</span>
                            <p class="text-dark mb-0 lh-base">
                                <?= !empty($description) ? nl2br($description) : '<em class="text-muted">Tidak ada deskripsi.</em>' ?>
                            </p>
                        </li>

                        <!-- FITUR SHUFFLE SAKLAR TOGGLE -->
                        <li class="pt-2">
                            <div class="d-flex justify-content-between align-items-center mb-2.5">
                                <span class="text-dark fw-semibold d-flex align-items-center">
                                    Acak Soal
                                    <i class="bi bi-question-circle text-muted ms-1 fs-2xs" 
                                       data-bs-toggle="tooltip" 
                                       data-bs-placement="top" 
                                       title="Urutan soal akan diacak setiap kali user memulai kuis ini."></i>
                                </span>
                                <div class="form-check form-switch m-0">
                                    <input class="form-check-input quiz-toggle-switch" 
                                           type="checkbox" 
                                           role="switch" 
                                           data-field="is_shuffle_questions" 
                                           data-quiz-id="<?= $quizId ?>"
                                           <?= $isShuffleQuestions ? 'checked' : '' ?>>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-dark fw-semibold d-flex align-items-center">
                                    Acak Opsi
                                    <i class="bi bi-question-circle text-muted ms-1 fs-2xs" 
                                       data-bs-toggle="tooltip" 
                                       data-bs-placement="top" 
                                       title="Posisi pilihan A, B, C, D diacak otomatis saat kuis ditampilkan."></i>
                                </span>
                                <div class="form-check form-switch m-0">
                                    <input class="form-check-input quiz-toggle-switch" 
                                           type="checkbox" 
                                           role="switch" 
                                           data-field="is_shuffle_options" 
                                           data-quiz-id="<?= $quizId ?>"
                                           <?= $isShuffleOptions ? 'checked' : '' ?>>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- KIRI / MOBILE BAWAH: DAFTAR SOAL -->
        <div class="col-12 col-lg-8 order-2 order-lg-1">
            <div class="admin-card">
                <div class="admin-card-header d-flex align-items-center justify-content-between mb-3 pb-3 border-bottom">
                    <h6 class="admin-card-title fw-bold text-dark mb-0 d-flex align-items-center">
                        <i class="bi bi-list-ol me-2 text-primary" aria-hidden="true"></i>
                        <span>Daftar Soal Latihan (<?= $actualQuestions ?> Soal)</span>
                    </h6>
                    <button type="button" class="btn btn-sm btn-outline-primary fs-2xs px-2 py-1 fw-semibold" data-bs-toggle="modal" data-bs-target="#addQuestionModal">
                        <i class="bi bi-plus-circle me-1"></i> Tambah Soal
                    </button>
                </div>

                <div class="admin-card-body p-0">
                    <?php if (!empty($questions)): ?>
                        <div class="d-flex flex-column gap-3">
                            <?php foreach ($questions as $idx => $q): 
                                $qId     = (int) $q['id'];
                                $qText   = htmlspecialchars($q['question'] ?? '', ENT_QUOTES, 'UTF-8');
                                $optA    = htmlspecialchars($q['option_a'] ?? '', ENT_QUOTES, 'UTF-8');
                                $optB    = htmlspecialchars($q['option_b'] ?? '', ENT_QUOTES, 'UTF-8');
                                $optC    = htmlspecialchars($q['option_c'] ?? '', ENT_QUOTES, 'UTF-8');
                                $optD    = htmlspecialchars($q['option_d'] ?? '', ENT_QUOTES, 'UTF-8');
                                $explain = htmlspecialchars($q['explanation'] ?? '', ENT_QUOTES, 'UTF-8');
                                $sort    = (int) ($q['sort_order'] ?? ($idx + 1));
                                
                                // Pencocokan Kunci Jawaban Presisi
                                $rawCorrect = strtoupper(trim($q['correct_answer'] ?? 'A'));
                                $isA = ($rawCorrect === 'A' || $rawCorrect === strtoupper(trim($q['option_a'] ?? '')));
                                $isB = ($rawCorrect === 'B' || $rawCorrect === strtoupper(trim($q['option_b'] ?? '')));
                                $isC = ($rawCorrect === 'C' || $rawCorrect === strtoupper(trim($q['option_c'] ?? '')));
                                $isD = ($rawCorrect === 'D' || $rawCorrect === strtoupper(trim($q['option_d'] ?? '')));
                            ?>
                                <div class="p-3 bg-light-subtle rounded-3 border">
                                    
                                    <!-- Header Pertanyaan & Aksi -->
                                    <div class="d-flex justify-content-between align-items-start gap-3 mb-3 pb-2 border-bottom">
                                        <div class="d-flex align-items-start gap-2">
                                            <span class="badge bg-primary text-white rounded-pill px-2 py-1 fs-2xs fw-bold mt-0.5">
                                                #<?= $idx + 1 ?>
                                            </span>
                                            <p class="fw-bold text-dark mb-0 fs-sm lh-base">
                                                <?= $qText ?>
                                            </p>
                                        </div>

                                        <div class="btn-action-group flex-shrink-0">
                                            <button type="button" 
                                                    class="btn-action btn-action-edit" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#editQuestionModal<?= $qId ?>" 
                                                    title="Edit Soal">
                                                <i class="bi bi-pencil" aria-hidden="true"></i>
                                            </button>
                                            <button type="button" 
                                                    class="btn-action btn-action-delete" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#deleteQuestionModal<?= $qId ?>" 
                                                    title="Hapus Soal">
                                                <i class="bi bi-trash" aria-hidden="true"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Grid Pilihan Jawaban -->
                                    <div class="row g-2">
                                        <div class="col-12 col-md-6">
                                            <div class="p-2 rounded border fs-xs <?= $isA ? 'bg-success-subtle border-success text-success fw-bold' : 'bg-white text-dark' ?>">
                                                <span class="me-1">A.</span> <?= $optA ?> <?= $isA ? '<i class="bi bi-check-circle-fill ms-1"></i>' : '' ?>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-6">
                                            <div class="p-2 rounded border fs-xs <?= $isB ? 'bg-success-subtle border-success text-success fw-bold' : 'bg-white text-dark' ?>">
                                                <span class="me-1">B.</span> <?= $optB ?> <?= $isB ? '<i class="bi bi-check-circle-fill ms-1"></i>' : '' ?>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-6">
                                            <div class="p-2 rounded border fs-xs <?= $isC ? 'bg-success-subtle border-success text-success fw-bold' : 'bg-white text-dark' ?>">
                                                <span class="me-1">C.</span> <?= $optC ?> <?= $isC ? '<i class="bi bi-check-circle-fill ms-1"></i>' : '' ?>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-6">
                                            <div class="p-2 rounded border fs-xs <?= $isD ? 'bg-success-subtle border-success text-success fw-bold' : 'bg-white text-dark' ?>">
                                                <span class="me-1">D.</span> <?= $optD ?> <?= $isD ? '<i class="bi bi-check-circle-fill ms-1"></i>' : '' ?>
                                            </div>
                                        </div>
                                    </div>

                                    <?php if (!empty($explain)): ?>
                                        <div class="mt-2 p-2 bg-white rounded border text-muted fs-xs">
                                            <i class="bi bi-info-circle text-primary me-1"></i><strong>Pembahasan:</strong> <?= $explain ?>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <!-- MODAL EDIT PERTANYAAN -->
                                <div class="modal fade text-start" id="editQuestionModal<?= $qId ?>" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered modal-lg">
                                        <div class="modal-content border-0 shadow">
                                            <div class="modal-header border-bottom py-3">
                                                <h6 class="modal-title fw-bold text-dark mb-0">
                                                    <i class="bi bi-pencil-square text-primary me-2"></i>Edit Pertanyaan #<?= $idx + 1 ?>
                                                </h6>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <form method="POST" action="<?= BASE_URL ?>admin/quizzes/questions/<?= $qId ?>/edit">
                                                <div class="modal-body p-4">
                                                    <div class="row g-3">
                                                        <div class="col-12">
                                                            <label class="form-label small fw-semibold text-dark">Pertanyaan <span class="text-danger">*</span></label>
                                                            <textarea name="question" class="form-control-admin" rows="2" required><?= $qText ?></textarea>
                                                        </div>
                                                        <div class="col-6">
                                                            <label class="form-label small fw-semibold text-dark">Pilihan A <span class="text-danger">*</span></label>
                                                            <input type="text" name="option_a" class="form-control-admin" value="<?= $optA ?>" required>
                                                        </div>
                                                        <div class="col-6">
                                                            <label class="form-label small fw-semibold text-dark">Pilihan B <span class="text-danger">*</span></label>
                                                            <input type="text" name="option_b" class="form-control-admin" value="<?= $optB ?>" required>
                                                        </div>
                                                        <div class="col-6">
                                                            <label class="form-label small fw-semibold text-dark">Pilihan C <span class="text-danger">*</span></label>
                                                            <input type="text" name="option_c" class="form-control-admin" value="<?= $optC ?>" required>
                                                        </div>
                                                        <div class="col-6">
                                                            <label class="form-label small fw-semibold text-dark">Pilihan D <span class="text-danger">*</span></label>
                                                            <input type="text" name="option_d" class="form-control-admin" value="<?= $optD ?>" required>
                                                        </div>
                                                        <div class="col-12 col-md-6">
                                                            <label class="form-label small fw-semibold text-dark">Kunci Jawaban <span class="text-danger">*</span></label>
                                                            <select name="correct_answer" class="form-select-admin fw-bold text-success" required>
                                                                <option value="A" <?= $isA ? 'selected' : '' ?>>Opsi A</option>
                                                                <option value="B" <?= $isB ? 'selected' : '' ?>>Opsi B</option>
                                                                <option value="C" <?= $isC ? 'selected' : '' ?>>Opsi C</option>
                                                                <option value="D" <?= $isD ? 'selected' : '' ?>>Opsi D</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-12 col-md-6">
                                                            <label class="form-label small fw-semibold text-dark">Urutan Posisi</label>
                                                            <input type="number" name="sort_order" class="form-control-admin" value="<?= $sort ?>" min="1">
                                                        </div>
                                                        <div class="col-12">
                                                            <label class="form-label small fw-semibold text-dark">Penjelasan Jawaban</label>
                                                            <textarea name="explanation" class="form-control-admin" rows="2"><?= $explain ?></textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer bg-light border-top p-3">
                                                    <button type="button" class="btn-admin btn-admin-secondary" data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn-admin btn-admin-primary">Simpan Perubahan</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                <!-- MODAL DELETE PERTANYAAN -->
                                <div class="modal fade text-start" id="deleteQuestionModal<?= $qId ?>" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered modal-sm">
                                        <div class="modal-content border-0 shadow">
                                            <div class="modal-body p-4 text-center">
                                                <div class="rounded-circle bg-danger-subtle text-danger mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                                    <i class="bi bi-exclamation-triangle fs-4"></i>
                                                </div>
                                                <h6 class="fw-bold text-dark mb-1">Hapus Soal #<?= $idx + 1 ?>?</h6>
                                                <p class="text-muted fs-xs mb-3">Soal ini akan dihapus permanen dari kuis.</p>
                                                <div class="d-flex gap-2">
                                                    <button type="button" class="btn-admin btn-admin-secondary w-100" data-bs-dismiss="modal">Batal</button>
                                                    <form method="POST" action="<?= BASE_URL ?>admin/quizzes/questions/<?= $qId ?>/delete" class="w-100">
                                                        <button type="submit" class="btn-admin btn-admin-primary bg-danger border-danger w-100">Ya, Hapus</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="admin-empty-state py-5 text-center">
                            <i class="bi bi-patch-question icon fs-1 text-muted d-block mb-3"></i>
                            <h5 class="fw-bold text-dark mb-1">Belum Ada Pertanyaan</h5>
                            <p class="text-muted fs-xs mb-3">Mulai tambahkan pertanyaan kuis pertama untuk kuis ini.</p>
                            <button type="button" class="btn-admin btn-admin-primary" data-bs-toggle="modal" data-bs-target="#addQuestionModal">
                                <i class="bi bi-plus-lg me-1"></i> Tambah Soal Pertama
                            </button>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- MODAL TAMBAH PERTANYAAN BARU -->
<div class="modal fade text-start" id="addQuestionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom py-3">
                <h6 class="modal-title fw-bold text-dark mb-0">
                    <i class="bi bi-plus-circle text-primary me-2"></i>Tambah Pertanyaan Baru
                </h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="<?= BASE_URL ?>admin/quizzes/<?= $quizId ?>/questions/create">
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label small fw-semibold text-dark">Pertanyaan <span class="text-danger">*</span></label>
                            <textarea name="question" class="form-control-admin" rows="2" required placeholder="Masukkan kalimat soal..."></textarea>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold text-dark">Pilihan A <span class="text-danger">*</span></label>
                            <input type="text" name="option_a" class="form-control-admin" required placeholder="Pilihan A">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold text-dark">Pilihan B <span class="text-danger">*</span></label>
                            <input type="text" name="option_b" class="form-control-admin" required placeholder="Pilihan B">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold text-dark">Pilihan C <span class="text-danger">*</span></label>
                            <input type="text" name="option_c" class="form-control-admin" required placeholder="Pilihan C">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold text-dark">Pilihan D <span class="text-danger">*</span></label>
                            <input type="text" name="option_d" class="form-control-admin" required placeholder="Pilihan D">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-dark">Kunci Jawaban <span class="text-danger">*</span></label>
                            <select name="correct_answer" class="form-select-admin fw-bold text-success" required>
                                <option value="A">Opsi A</option>
                                <option value="B">Opsi B</option>
                                <option value="C">Opsi C</option>
                                <option value="D">Opsi D</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-dark">Urutan Posisi Soal</label>
                            <input type="number" name="sort_order" class="form-control-admin" value="<?= count($questions) + 1 ?>" min="1">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold text-dark">Penjelasan Jawaban</label>
                            <textarea name="explanation" class="form-control-admin" rows="2" placeholder="Penjelasan saat pengguna melihat pembahasan..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-top p-3">
                    <button type="button" class="btn-admin btn-admin-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-admin btn-admin-primary">Simpan Pertanyaan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Script Tooltip & Robust AJAX Toggle Engine -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Inisialisasi Tooltip Bootstrap
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Safe AJAX Toggle Switch Handler
    document.querySelectorAll('.quiz-toggle-switch').forEach(sw => {
        sw.addEventListener('change', function () {
            const currentSwitch = this;
            const quizId = currentSwitch.getAttribute('data-quiz-id');
            const field = currentSwitch.getAttribute('data-field');
            const isChecked = currentSwitch.checked ? 1 : 0;

            currentSwitch.disabled = true;

            fetch(`<?= BASE_URL ?>admin/quizzes/${quizId}/toggle-setting`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({ field: field, value: isChecked })
            })
            .then(async response => {
                const rawText = await response.text();
                let data = {};
                try {
                    data = JSON.parse(rawText);
                } catch (e) {
                    console.error('[EMU Japan] Controller Output is not valid JSON:', rawText);
                    throw new Error('Server returned invalid JSON response');
                }

                if (!response.ok || !data.success) {
                    throw new Error(data.message || 'Failed to update setting');
                }

                currentSwitch.disabled = false;
            })
            .catch(err => {
                console.error('[EMU Japan] Toggle Error:', err);
                currentSwitch.disabled = false;
                currentSwitch.checked = !isChecked; // Revert jika terjadi kesalahan
            });
        });
    });
});
</script>