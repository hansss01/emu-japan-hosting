<?php
/**
 * View: Form Tambah / Edit Kuis - EMU Japan
 * File: app/Views/admin/quizzes/form.php
 *
 * @var array|null $quiz          Data kuis (null jika mode Create)
 * @var array      $categories    Daftar master kategori kuis
 * @var array      $levels        Daftar level JLPT
 * @var array      $scopeQuizzes  Pratinjau kuis dalam kategori
 * @var int        $nextSortOrder Urutan rekomendasi berikutnya
 */

use App\Constants\ContentStatus;

$isEdit     = !empty($quiz) && isset($quiz['id']);
$formAction = $isEdit 
    ? BASE_URL . "admin/quizzes/{$quiz['id']}/edit" 
    : BASE_URL . "admin/quizzes/create";

$old = $_SESSION['old_input'] ?? [];
unset($_SESSION['old_input']);

// Binding data kuis
$title              = htmlspecialchars($old['title'] ?? $quiz['title'] ?? '', ENT_QUOTES, 'UTF-8');
$categoryId         = (int) ($old['category_id'] ?? $quiz['category_id'] ?? 0);
$levelId            = (int) ($old['level_id'] ?? $quiz['level_id'] ?? 0);
$description        = htmlspecialchars($old['description'] ?? $quiz['description'] ?? '', ENT_QUOTES, 'UTF-8');
$durationMinutes    = (int) ($old['duration_minutes'] ?? $quiz['duration_minutes'] ?? 15);
$targetQuestions    = (int) ($old['target_questions'] ?? $quiz['target_questions'] ?? 20);
$isShuffleQuestions = (int) ($old['is_shuffle_questions'] ?? $quiz['is_shuffle_questions'] ?? 1);
$isShuffleOptions   = (int) ($old['is_shuffle_options'] ?? $quiz['is_shuffle_options'] ?? 1);
$sortOrder          = (int) ($old['sort_order'] ?? $quiz['sort_order'] ?? $nextSortOrder ?? 1);
$status             = (int) ($old['status'] ?? $quiz['status'] ?? ContentStatus::DRAFT);

$actualQuestions    = (int) ($quiz['actual_questions'] ?? 0);
$totalScope         = count($scopeQuizzes ?? []);
$maxLimit           = $isEdit ? max($totalScope, 1) : ($totalScope + 1);
?>

<div class="quizzes-container max-w-5xl mx-auto">
    
    <!-- HEADER HALAMAN -->
    <div class="admin-page-header mb-4">
        <div class="title-group">
            <h1 class="d-flex align-items-center fs-4 fw-bold text-dark mb-1">
                <i class="bi bi-patch-question text-primary me-2" aria-hidden="true"></i>
                <span><?= $isEdit ? 'Edit Informasi Kuis' : 'Tambah Kuis Baru' ?></span>
            </h1>
            <p class="text-muted fs-xs mb-0">
                <?= $isEdit ? 'Perbarui konfigurasi utama kuis, durasi pengerjaan, dan status publikasi.' : 'Atur konfigurasi kuis, pengacakan soal, serta metode pengisian soal secara fleksibel.' ?>
            </p>
        </div>
        <div class="admin-page-actions">
            <a href="<?= BASE_URL ?>admin/quizzes" class="btn-admin btn-admin-secondary">
                <i class="bi bi-arrow-left" aria-hidden="true"></i>
                <span>Kembali</span>
            </a>
        </div>
    </div>

    <!-- ALERT ERROR -->
    <?php if (!empty($_SESSION['flash_error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center" role="alert">
            <i class="bi bi-exclamation-triangle me-2 fs-5" aria-hidden="true"></i>
            <span class="fs-xs"><?= htmlspecialchars($_SESSION['flash_error'], ENT_QUOTES, 'UTF-8') ?></span>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['flash_error']); ?>
    <?php endif; ?>

    <!-- FORM UTAMA (Diberi novalidate untuk menghindari blokir validasi elemen tersembunyi) -->
    <form method="POST" action="<?= $formAction ?>" id="quizMainForm" enctype="multipart/form-data" novalidate>
        
        <!-- PANEL 1: INFORMASI UMUM & KONFIGURASI KUIS -->
        <div class="admin-card mb-4">
            <div class="admin-card-header mb-3 pb-2 border-bottom">
                <h6 class="admin-card-title d-flex align-items-center mb-0 fw-bold text-dark fs-sm">
                    <i class="bi bi-card-heading me-2 text-primary" aria-hidden="true"></i>
                    <span>Informasi Umum Kuis</span>
                </h6>
            </div>

            <div class="row g-3">
                <!-- Judul Kuis -->
                <div class="col-12 col-md-8">
                    <label class="form-label fs-2xs fw-semibold text-secondary text-uppercase tracking-wider">Judul Kuis <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control-admin" value="<?= $title ?>" required placeholder="Contoh: Latihan Hiragana Level 1 - Dasar Kanji">
                </div>

                <!-- Status Publikasi -->
                <div class="col-12 col-md-4">
                    <label class="form-label fs-2xs fw-semibold text-secondary text-uppercase tracking-wider">Status Publikasi</label>
                    <select name="status" class="form-select-admin">
                        <?php foreach (ContentStatus::options() as $val => $lbl): ?>
                            <option value="<?= $val ?>" <?= $status === $val ? 'selected' : '' ?>>
                                <?= $lbl ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Kategori Kuis -->
                <div class="col-12 col-md-6">
                    <label class="form-label fs-2xs fw-semibold text-secondary text-uppercase tracking-wider">Kategori <span class="text-danger">*</span></label>
                    <select name="category_id" id="categorySelect" class="form-select-admin" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php if (!empty($categories)): ?>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= (int)$cat['id'] ?>" <?= $categoryId === (int)$cat['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($cat['name'], ENT_QUOTES, 'UTF-8') ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>

                <!-- Level JLPT -->
                <div class="col-12 col-md-6">
                    <label class="form-label fs-2xs fw-semibold text-secondary text-uppercase tracking-wider">Level JLPT</label>
                    <select name="level_id" class="form-select-admin">
                        <option value="">Semua Level</option>
                        <?php if (!empty($levels)): ?>
                            <?php foreach ($levels as $lvl): ?>
                                <option value="<?= (int)$lvl['id'] ?>" <?= $levelId === (int)$lvl['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($lvl['name'], ENT_QUOTES, 'UTF-8') ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>

                <!-- Deskripsi Ringkas -->
                <div class="col-12">
                    <label class="form-label fs-2xs fw-semibold text-secondary text-uppercase tracking-wider">Deskripsi Ringkas</label>
                    <textarea name="description" class="form-control-admin" rows="2" placeholder="Instruksi singkat atau cakupan materi latihan kuis ini..."><?= $description ?></textarea>
                </div>

                <!-- Durasi Pengerjaan & Preset -->
                <div class="col-12 col-md-6">
                    <label class="form-label fs-2xs fw-semibold text-secondary text-uppercase tracking-wider">Durasi (Menit)</label>
                    <input type="number" name="duration_minutes" id="durationMinutesInput" class="form-control-admin mb-2" value="<?= $durationMinutes ?>" min="1" max="180" required>
                    <div class="d-flex align-items-center gap-1 flex-wrap">
                        <small class="text-muted fs-2xs me-1">Preset Durasi:</small>
                        <?php foreach ([10, 15, 20, 30, 45, 60] as $dur): ?>
                            <button type="button" class="btn btn-xs btn-outline-secondary py-0 px-2 fs-2xs rounded-1 btn-duration-preset" data-val="<?= $dur ?>">
                                <?= $dur ?>m
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Target Jumlah Soal -->
                <div class="col-12 col-md-6">
                    <label class="form-label fs-2xs fw-semibold text-secondary text-uppercase tracking-wider">Target Soal</label>
                    <div class="input-group mb-2">
                        <input type="number" name="target_questions" id="targetQuestionsInput" class="form-control-admin" value="<?= $targetQuestions ?>" min="1" max="100" required>
                        <?php if (!$isEdit): ?>
                            <button type="button" class="btn-admin btn-admin-secondary text-nowrap" id="btnSyncQuestionRows" title="Sesuaikan jumlah baris soal manual di bawah">
                                <i class="bi bi-arrow-repeat me-1"></i> Terapkan
                            </button>
                        <?php endif; ?>
                    </div>
                    <div class="d-flex align-items-center gap-1 flex-wrap">
                        <small class="text-muted fs-2xs me-1">Preset Soal:</small>
                        <?php foreach ([10, 15, 20, 25, 30, 50] as $qCount): ?>
                            <button type="button" class="btn btn-xs btn-outline-primary py-0 px-2 fs-2xs rounded-1 btn-question-preset" data-val="<?= $qCount ?>">
                                <?= $qCount ?> Soal
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- PANEL 2: PENGATURAN SHUFFLE (ACAK SOAL & OPSI) -->
        <div class="admin-card mb-4">
            <div class="admin-card-header mb-3 pb-2 border-bottom">
                <h6 class="admin-card-title d-flex align-items-center mb-0 fw-bold text-dark fs-sm">
                    <i class="bi bi-shuffle me-2 text-primary" aria-hidden="true"></i>
                    <span>Pengaturan Pengacakan (Shuffle)</span>
                </h6>
            </div>

            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <div class="d-flex align-items-center justify-content-between p-3 rounded border bg-light-subtle">
                        <div class="me-3">
                            <label for="switchShuffleQ" class="fw-semibold text-dark fs-xs mb-0 d-block cursor-pointer">Acak Urutan Soal</label>
                            <span class="text-muted fs-2xs">Urutan soal akan diacak otomatis setiap kali pengguna memulai kuis ini.</span>
                        </div>
                        <div class="form-check form-switch m-0">
                            <input class="form-check-input" type="checkbox" role="switch" id="switchShuffleQ" name="is_shuffle_questions" value="1" <?= $isShuffleQuestions ? 'checked' : '' ?>>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <div class="d-flex align-items-center justify-content-between p-3 rounded border bg-light-subtle">
                        <div class="me-3">
                            <label for="switchShuffleO" class="fw-semibold text-dark fs-xs mb-0 d-block cursor-pointer">Acak Opsi Jawaban</label>
                            <span class="text-muted fs-2xs">Posisi pilihan A, B, C, D diacak otomatis saat soal ditampilkan.</span>
                        </div>
                        <div class="form-check form-switch m-0">
                            <input class="form-check-input" type="checkbox" role="switch" id="switchShuffleO" name="is_shuffle_options" value="1" <?= $isShuffleOptions ? 'checked' : '' ?>>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- PANEL 3: URUTAN POSISI KUIS (DRAG & DROP SORTABLE) -->
        <div class="admin-card mb-4">
            <div class="admin-card-header mb-3 pb-2 border-bottom">
                <h6 class="admin-card-title d-flex align-items-center mb-0 fw-bold text-dark fs-sm">
                    <i class="bi bi-arrows-move me-2 text-primary" aria-hidden="true"></i>
                    <span>Urutan Posisi Kuis</span>
                </h6>
            </div>

            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label fs-2xs fw-semibold text-secondary text-uppercase tracking-wider mb-2">
                        Atur Posisi Kuis dalam Kategori Terpilih
                    </label>

                    <input type="hidden" name="sort_order" id="sortOrderInput" value="<?= $sortOrder ?>">

                    <div class="p-3 bg-light-subtle rounded-3 border">
                        <ul class="list-group fs-xs gap-2" id="sortOrderList">
                            <li class="list-group-item bg-white rounded border py-2.5 px-3 text-muted d-flex align-items-center justify-content-center fs-2xs" id="sortOrderPlaceholder">
                                <i class="bi bi-info-circle me-2 text-primary fs-6"></i>
                                <span>Pilih <strong>Kategori Kuis</strong> di atas untuk memuat daftar urutan.</span>
                            </li>
                        </ul>
                    </div>

                    <span class="text-muted fs-2xs d-block mt-2" id="sortOrderHelpText">
                        Tahan dan geser (<i class="bi bi-grip-vertical"></i>) item kuis di atas untuk menyesuaikan urutan tampilan.
                    </span>
                </div>
            </div>
        </div>

        <!-- PANEL 4: METODE INPUT SOAL (CREATE MODE ONLY) -->
        <?php if (!$isEdit): ?>
            <div class="admin-card mb-4">
                <div class="admin-card-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3 pb-2 border-bottom">
                    <div>
                        <h6 class="admin-card-title d-flex align-items-center mb-0 fw-bold text-dark fs-sm">
                            <i class="bi bi-file-earmark-spreadsheet me-2 text-primary" aria-hidden="true"></i>
                            <span>Input Pertanyaan Kuis</span>
                        </h6>
                        <span class="text-muted fs-2xs">
                            Pilih metode pengisian soal: Manual Form atau Upload berkas Excel/CSV.
                        </span>
                    </div>

                    <div class="nav nav-pills custom-pills-sm" id="questionModeTab" role="tablist">
                        <button class="nav-link active fs-2xs py-1 px-3 fw-semibold" id="tab-manual" data-bs-toggle="pill" data-bs-target="#mode-manual" type="button" role="tab">
                            <i class="bi bi-pencil-square me-1"></i> Input Manual
                        </button>
                        <button class="nav-link fs-2xs py-1 px-3 fw-semibold" id="tab-excel" data-bs-toggle="pill" data-bs-target="#mode-excel" type="button" role="tab">
                            <i class="bi bi-file-earmark-excel me-1"></i> Import Excel / CSV
                        </button>
                    </div>
                </div>

                <div class="tab-content" id="questionModeTabContent">
                    
                    <!-- MODE 1: MANUAL DYNAMIC REPEATER -->
                    <div class="tab-pane fade show active" id="mode-manual" role="tabpanel" aria-labelledby="tab-manual">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-muted fs-2xs">
                                Jumlah baris soal otomatis menyesuaikan target (<strong id="questionsCountLabel"><?= $targetQuestions ?></strong> Soal).
                            </span>
                            <button type="button" class="btn-admin btn-admin-secondary fs-2xs py-1" id="btnAddSingleRow">
                                <i class="bi bi-plus-lg me-1"></i> Tambah 1 Baris
                            </button>
                        </div>

                        <div id="questionsContainer" class="d-flex flex-column gap-3">
                            <!-- Soal-Soal Di-generate via JS -->
                        </div>
                    </div>

                    <!-- MODE 2: IMPORT VIA EXCEL / CSV -->
                    <div class="tab-pane fade" id="mode-excel" role="tabpanel" aria-labelledby="tab-excel">
                        <div class="bg-light-subtle p-3 rounded-3 border mb-3">
                            <div class="d-flex align-items-start gap-2 mb-2">
                                <i class="bi bi-question-circle-fill text-primary fs-5 mt-0.5"></i>
                                <div>
                                    <h6 class="fw-bold text-dark fs-xs mb-1">Ketentuan Berkas Excel / CSV</h6>
                                    <p class="text-muted fs-2xs mb-2 lh-base">
                                        Pastikan baris pertama (Header) berisi susunan nama kolom berikut secara berurutan:
                                    </p>
                                    <div class="table-responsive">
                                        <table class="table table-sm table-bordered text-center align-middle bg-white fs-2xs mb-2">
                                            <thead class="bg-light text-secondary">
                                                <tr>
                                                    <th>question</th>
                                                    <th>option_a</th>
                                                    <th>option_b</th>
                                                    <th>option_c</th>
                                                    <th>option_d</th>
                                                    <th>correct_answer</th>
                                                    <th>explanation</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td class="text-start">Apa arti dari こんにちは?</td>
                                                    <td>Selamat Pagi</td>
                                                    <td>Halo / Siang</td>
                                                    <td>Selamat Malam</td>
                                                    <td>Terima Kasih</td>
                                                    <td><strong class="text-success">B</strong></td>
                                                    <td class="text-start">Salam di siang hari.</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <ul class="text-muted fs-2xs ps-3 mb-0">
                                        <li>Kolom <strong>correct_answer</strong> wajib diisi huruf opsi tunggal: <code>A</code>, <code>B</code>, <code>C</code>, atau <code>D</code>.</li>
                                        <li>Format berkas disarankan <strong>CSV (Comma Delimited)</strong>.</li>
                                        <li>Kolom <strong>explanation</strong> bersifat opsional.</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fs-2xs fw-semibold text-secondary text-uppercase tracking-wider">Unggah Berkas Excel / CSV <span class="text-danger">*</span></label>
                            <input type="file" name="excel_file" id="excelFileInput" class="form-control-admin" accept=".csv, .xlsx, .xls">
                        </div>

                        <!-- KOTAK VERIFIKATOR DETEKSI BERKAS (BARU) -->
                        <div id="excelFileVerifier" class="d-none border rounded-3 p-3 bg-white shadow-sm">
                            <div class="d-flex align-items-center justify-content-between mb-2 pb-2 border-bottom">
                                <div class="d-flex align-items-center gap-2">
                                    <i class="bi bi-file-earmark-check-fill text-success fs-5" id="verifierIcon"></i>
                                    <div>
                                        <h6 class="fw-bold text-dark fs-xs mb-0" id="verifierStatusTitle">Analisis Berkas</h6>
                                        <span class="text-muted fs-2xs" id="verifierFileName">-</span>
                                    </div>
                                </div>
                                <span class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1.5 rounded-pill fs-2xs fw-bold" id="verifierBadge">
                                    0 Soal Terdeteksi
                                </span>
                            </div>

                            <div id="verifierAlertBox" class="alert alert-info py-2 px-3 fs-2xs mb-2 d-none"></div>

                            <!-- PRATINJAU RINGKAS SOAL -->
                            <div class="table-responsive max-h-48 overflow-y-auto" id="verifierPreviewWrapper">
                                <table class="table table-sm table-hover text-start align-middle fs-2xs mb-0">
                                    <thead class="bg-light sticky-top">
                                        <tr>
                                            <th style="width: 40px;">#</th>
                                            <th>Pertanyaan</th>
                                            <th style="width: 70px;" class="text-center">Kunci</th>
                                        </tr>
                                    </thead>
                                    <tbody id="verifierPreviewBody">
                                        <!-- Rows injected via JS -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        <?php else: ?>
            <div class="admin-card mb-4 bg-light-subtle border">
                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-info-circle text-primary fs-4 me-3"></i>
                        <div>
                            <h6 class="fw-bold text-dark fs-xs mb-0.5">Pengelolaan Soal Terpisah</h6>
                            <p class="text-muted fs-2xs mb-0">
                                Kuis ini saat ini memiliki <strong><?= $actualQuestions ?> dari <?= $targetQuestions ?> target soal</strong>. Pengelolaan detail soal dilakukan secara langsung di halaman detail kuis.
                            </p>
                        </div>
                    </div>
                    <a href="<?= BASE_URL ?>admin/quizzes/<?= $quiz['id'] ?>/show" class="btn-admin btn-admin-primary fs-xs text-nowrap">
                        <i class="bi bi-list-task me-1"></i> Kelola Daftar Soal
                    </a>
                </div>
            </div>
        <?php endif; ?>

        <!-- FOOTER SUBMIT -->
        <div class="d-flex align-items-center justify-content-between pt-3 border-top mt-4 mb-5">
            <span class="text-muted fs-2xs">
                <i class="bi bi-shield-check me-1 text-success"></i> Pastikan seluruh bidang bertanda <span class="text-danger">*</span> terisi dengan benar.
            </span>
            <div class="d-flex gap-2">
                <a href="<?= BASE_URL ?>admin/quizzes" class="btn-admin btn-admin-secondary">Batal</a>
                <button type="submit" class="btn-admin btn-admin-primary" id="btnSubmitQuiz">
                    <i class="bi bi-check-lg me-1" aria-hidden="true"></i>
                    <span><?= $isEdit ? 'Simpan Perubahan' : 'Simpan Kuis & Soal' ?></span>
                </button>
            </div>
        </div>

    </form>
</div>

<!-- Inject Data Global untuk JS -->
<script>
    window.EMU_QUIZ_DATA = {
        baseUrl: '<?= BASE_URL ?>',
        quizId: <?= $isEdit ? (int)$quiz['id'] : 0 ?>
    };
</script>