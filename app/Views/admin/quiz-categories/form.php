<?php
/**
 * View: Form Tambah / Edit Kategori Kuis - EMU Japan
 * File: app/Views/admin/quiz-categories/form.php
 *
 * @var array|null $category        Data kategori kuis (jika edit)
 * @var int|null   $nextSortOrder   Urutan posisi berikutnya (jika tambah)
 */

use App\Constants\ContentStatus;

$isEdit = !empty($category) && isset($category['id']);
$formAction =$isEdit 
    ? BASE_URL . "admin/quiz-categories/{$category['id']}/edit" 
    : BASE_URL . "admin/quiz-categories/create";

$old =$_SESSION['old_input'] ?? [];
unset($_SESSION['old_input']);

$name        = htmlspecialchars($old['name'] ?? $category['name'] ?? '', ENT_QUOTES, 'UTF-8');$description = htmlspecialchars($old['description'] ?? $category['description'] ?? '', ENT_QUOTES, 'UTF-8');
$sortOrder   = (int) ($old['sort_order'] ?? $category['sort_order'] ?? $nextSortOrder ?? 1);
$status      = (int) ($old['status'] ?? $category['status'] ?? ContentStatus::PUBLISHED);
?>

<div class="quizzes-container">
    <div class="admin-page-header">
        <div class="title-group">
            <h1 class="d-flex align-items-center">
                <i class="bi bi-folder2-open text-primary me-2" aria-hidden="true"></i>
                <span><?= $isEdit ? 'Edit Kategori Kuis' : 'Tambah Kategori Baru' ?></span>
            </h1>
            <p>
                <?= $isEdit ? 'Perbarui informasi kelompok kategori kuis latihan.' : 'Isi formulir di bawah untuk menambahkan kategori kuis baru.' ?>
            </p>
        </div>
        <div class="admin-page-actions">
            <a href="<?= BASE_URL ?>admin/quiz-categories" class="btn-admin btn-admin-secondary">
                <i class="bi bi-arrow-left" aria-hidden="true"></i>
                <span>Kembali ke Daftar</span>
            </a>
        </div>
    </div>

    <?php if (!empty($_SESSION['flash_error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center" role="alert">
            <i class="bi bi-exclamation-triangle me-2 fs-5" aria-hidden="true"></i>
            <span><?= htmlspecialchars($_SESSION['flash_error'], ENT_QUOTES, 'UTF-8') ?></span>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['flash_error']); ?>
    <?php endif; ?>

    <form method="POST" action="<?= $formAction ?>" id="quizCategoryForm">
        <!-- INPUT HIDDEN UNTUK MENYIMPAN URUTAN POSISI TARGET -->
        <input type="hidden" name="sort_order" id="sortOrderInput" value="<?= $sortOrder ?>">
        
        <!-- CARD 1: INFORMASI KATEGORI -->
        <div class="admin-card mb-4">
            <div class="admin-card-header mb-3">
                <h6 class="admin-card-title d-flex align-items-center mb-0 fw-bold">
                    <i class="bi bi-folder-plus me-2 text-primary" aria-hidden="true"></i>
                    <span>Informasi Kategori</span>
                </h6>
            </div>

            <div class="row g-3">
                <div class="col-12 col-md-8">
                    <label class="form-label small fw-semibold text-dark">Nama Kategori <span class="text-danger">*</span></label>
                    <input type="text" name="name" id="categoryNameInput" class="form-control-admin" value="<?= $name ?>" required placeholder="Masukkan nama kategori (contoh: Kanji N5, Bunpou Dasar, Choukai)" autofocus>
                </div>

                <div class="col-12 col-md-4">
                    <label class="form-label small fw-semibold text-dark">Status Publikasi</label>
                    <select name="status" class="form-select-admin" aria-label="Pilih Status Publikasi">
                        <?php foreach (ContentStatus::options() as $val =>$lbl): ?>
                            <option value="<?= $val ?>" <?= $status ===$val ? 'selected' : '' ?>>
                                <?= $lbl ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-12">
                    <label class="form-label small fw-semibold text-dark">Deskripsi Kategori</label>
                    <textarea name="description" class="form-control-admin" rows="3" placeholder="Deskripsi singkat mengenai kelompok kuis di dalam kategori ini..."><?= $description ?></textarea>
                </div>
            </div>
        </div>

        <!-- CARD 2: ATUR URUTAN POSISI KATEGORI (DRAG & DROP) -->
        <div class="admin-card mb-4">
            <div class="admin-card-header mb-3">
                <h6 class="admin-card-title d-flex align-items-center mb-0 fw-bold">
                    <i class="bi bi-arrow-down-up me-2 text-primary" aria-hidden="true"></i>
                    <span>Atur Posisi & Urutan Kategori (Drag & Drop)</span>
                </h6>
            </div>

            <div class="row g-3">
                <div class="col-12">
                    <p class="text-muted small mb-2" id="sortOrderHelpText">
                        <i class="bi bi-hand-index-thumb me-1 text-primary"></i> <strong>Petunjuk:</strong> Klik dan geser (drag & drop) item di bawah ini untuk menentukan urutan tampilan kategori kuis.
                    </p>
                    <div class="p-3 bg-light rounded-2 border">
                        <ul class="list-group list-group-flush fs-xs" id="sortOrderPreview" style="min-height: 100px;">
                            <li class="list-group-item bg-transparent py-3 px-0 border-0 text-muted text-center d-flex align-items-center justify-content-center">
                                <i class="bi bi-info-circle me-2 text-warning fs-6"></i>
                                <span>Memuat pratinjau urutan kategori kuis...</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- BUTTONS -->
        <div class="d-flex align-items-center justify-content-end gap-2 pt-3 border-top">
            <a href="<?= BASE_URL ?>admin/quiz-categories" class="btn-admin btn-admin-secondary">Batal</a>
            <button type="submit" class="btn-admin btn-admin-primary">
                <i class="bi bi-check-lg me-1" aria-hidden="true"></i>
                <span>Simpan Kategori</span>
            </button>
        </div>

    </form>
</div>

<!-- Inject Data Global untuk JS Drag & Drop Engine -->
<script>
    window.EMU_CATEGORY_DATA = {
        baseUrl: '<?= BASE_URL ?>',
        categoryId: <?= $isEdit ? (int)$category['id'] : 0 ?>
    };
</script>

<script src="<?= BASE_URL ?>public/assets/js/admin/quiz-categoriess.js?v=<?= time() ?>"></script>