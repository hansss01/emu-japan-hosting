<?php
/**
 * View: Form Tambah / Edit Kategori Materi - EMU Japan
 * File: app/Views/admin/materials/categories/form.php
 *
 * @var array|null $category        Data kategori materi (jika edit)
 * @var int|null   $nextSortOrder   Urutan posisi berikutnya (jika tambah)
 */

use App\Constants\ContentStatus;

$isEdit = !empty($category) && isset($category['id']);
$formAction = $isEdit 
    ? BASE_URL . "admin/material-categories/{$category['id']}/edit" 
    : BASE_URL . "admin/material-categories/create";

$old = $_SESSION['old_input'] ?? [];
unset($_SESSION['old_input']);

$name        = htmlspecialchars($old['name'] ?? $category['name'] ?? '', ENT_QUOTES, 'UTF-8');
$description = htmlspecialchars($old['description'] ?? $category['description'] ?? '', ENT_QUOTES, 'UTF-8');
$sortOrder   = (int) ($old['sort_order'] ?? $category['sort_order'] ?? $nextSortOrder ?? 1);
$status      = (int) ($old['status'] ?? $category['status'] ?? ContentStatus::PUBLISHED);
?>

<div class="material-categories-container">
    <!-- HEADER HALAMAN -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h4 fw-bold text-dark mb-1">
                <i class="bi bi-folder2-open me-2 text-emu-red"></i>
                <?= $isEdit ? 'Edit Kategori Materi' : 'Tambah Kategori Baru' ?>
            </h1>
            <p class="text-muted fs-xs mb-0">
                <?= $isEdit ? 'Perbarui informasi dan urutan posisi kategori materi.' : 'Tambahkan kelompok atau topik materi pembelajaran baru.' ?>
            </p>
        </div>
        <div>
            <a href="<?= BASE_URL ?>admin/material-categories" class="btn-admin btn-admin-secondary">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>

    <!-- FLASH NOTIFIKASI ERROR -->
    <?php if (!empty($_SESSION['flash_error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center" role="alert">
            <i class="bi bi-exclamation-triangle me-2 fs-5"></i>
            <span><?= htmlspecialchars($_SESSION['flash_error'], ENT_QUOTES, 'UTF-8') ?></span>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['flash_error']); ?>
    <?php endif; ?>

    <form method="POST" action="<?= $formAction ?>" id="materialCategoryForm">
        <!-- INPUT HIDDEN UNTUK POSISI POSISI TARGET -->
        <input type="hidden" name="sort_order" id="sortOrderInput" value="<?= $sortOrder ?>">
        
        <!-- BAGIAN 1: INFORMASI KATEGORI MATERI -->
        <div class="admin-card mb-4">
            <div class="border-bottom pb-2 mb-3">
                <h6 class="fw-bold text-dark mb-0">Informasi Kategori</h6>
            </div>

            <div class="row g-3">
                <!-- NAMA KATEGORI -->
                <div class="col-12 col-md-8">
                    <label class="form-label fs-xs fw-semibold text-dark">Nama Kategori <span class="text-danger">*</span></label>
                    <input type="text" 
                           name="name" 
                           id="categoryNameInput" 
                           class="form-control-admin" 
                           value="<?= $name ?>" 
                           required 
                           placeholder="Masukkan nama kategori...">
                </div>

                <!-- STATUS PUBLIKASI -->
                <div class="col-12 col-md-4">
                    <label class="form-label fs-xs fw-semibold text-dark">Status</label>
                    <select name="status" class="form-select-admin" aria-label="Pilih Status">
                        <?php foreach (ContentStatus::options() as $val => $lbl): ?>
                            <option value="<?= $val ?>" <?= $status === $val ? 'selected' : '' ?>>
                                <?= $lbl ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- DESKRIPSI -->
                <div class="col-12">
                    <label class="form-label fs-xs fw-semibold text-dark">Deskripsi Ringkas</label>
                    <textarea name="description" 
                              class="form-control-admin" 
                              rows="3" 
                              placeholder="Penjelasan singkat mengenai kategori ini..."><?= $description ?></textarea>
                </div>
            </div>
        </div>

        <!-- BAGIAN 2: URUTAN POSISI KATEGORI -->
        <div class="admin-card mb-4">
            <div class="border-bottom pb-2 mb-2">
                <h6 class="fw-bold text-dark mb-0">Urutan Kategori</h6>
            </div>

            <p class="text-muted fs-xs mb-2" id="sortOrderHelpText">
                Geser (drag & drop) item untuk menyesuaikan urutan posisi kategori.
            </p>

            <div class="p-2 bg-light rounded-3 border">
                <ul class="list-group list-group-flush fs-xs" id="sortOrderPreview" style="min-height: 80px;">
                    <li class="list-group-item bg-transparent py-3 text-muted text-center border-0">
                        <i class="bi bi-info-circle me-1"></i>
                        <span>Memuat urutan kategori...</span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- TOMBOL AKSI -->
        <div class="d-flex align-items-center justify-content-end gap-2 pt-2">
            <a href="<?= BASE_URL ?>admin/material-categories" class="btn-admin btn-admin-secondary">Batal</a>
            <button type="submit" class="btn-admin btn-admin-primary">
                <i class="bi bi-check-lg me-1"></i>
                <span>Simpan Kategori</span>
            </button>
        </div>

    </form>
</div>

<!-- INJECT DATA GLOBAL JS -->
<script>
    window.EMU_CATEGORY_DATA = {
        baseUrl: '<?= BASE_URL ?>',
        categoryId: <?= $isEdit ? (int)$category['id'] : 0 ?>
    };
</script>

<script src="<?= BASE_URL ?>public/assets/js/admin/material-categories.js?v=<?= time() ?>"></script>