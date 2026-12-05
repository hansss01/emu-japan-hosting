<?php
/**
 * View: Form Tambah/Edit Kategori Kamus - EMU Japan
 * File: app/Views/admin/dictionary-categories/form.php
 */

use App\Constants\ContentStatus;

$isEdit    = $isEdit ?? false;
$catId     = (int) ($category['id'] ?? 0);
$pageTitle = $isEdit ? 'Edit Kategori Kamus' : 'Tambah Kategori Kamus Baru';
$actionUrl = $isEdit 
    ? BASE_URL . "admin/dictionary/categories/{$catId}/edit" 
    : BASE_URL . "admin/dictionary/categories/create";

// Populasi Data
$old          = $_SESSION['old_input'] ?? [];
$nameVal      = htmlspecialchars($old['name'] ?? $category['name'] ?? '', ENT_QUOTES, 'UTF-8');
$descVal      = htmlspecialchars($old['description'] ?? $category['description'] ?? '', ENT_QUOTES, 'UTF-8');
$statusVal    = (int) ($old['status'] ?? $category['status'] ?? ContentStatus::PUBLISHED);
$sortOrderVal = (int) ($old['sort_order'] ?? $category['sort_order'] ?? 1);

$scopeCategories = $scopeCategories ?? [];
$maxLimit        = max(count($scopeCategories) + ($isEdit ? 0 : 1), 1);

unset($_SESSION['old_input']);
?>

<div class="quizzes-container" 
     data-base-url="<?= BASE_URL ?>"
     data-is-edit="<?= $isEdit ? '1' : '0' ?>"
     data-current-id="<?= $catId ?>">

    <!-- Header Halaman -->
    <div class="admin-page-header">
        <div class="title-group">
            <h1 class="d-flex align-items-center">
                <i class="bi bi-folder-plus text-primary me-2" aria-hidden="true"></i>
                <span><?= $pageTitle ?></span>
            </h1>
            <p>Atur informasi kelompok pengelompokan entri kosakata dan kamus.</p>
        </div>

        <div class="admin-page-actions">
            <a href="<?= BASE_URL ?>admin/dictionary/categories" class="btn-admin btn-admin-secondary">
                <i class="bi bi-arrow-left" aria-hidden="true"></i>
                <span>Kembali</span>
            </a>
        </div>
    </div>

    <!-- Flash Messages -->
    <?php if (!empty($_SESSION['flash_error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center" role="alert">
            <i class="bi bi-exclamation-triangle me-2 fs-5"></i>
            <span><?= htmlspecialchars($_SESSION['flash_error'], ENT_QUOTES, 'UTF-8') ?></span>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['flash_error']); ?>
    <?php endif; ?>

    <!-- Form Utama -->
    <form method="POST" action="<?= $actionUrl ?>" id="dictionaryCategoryForm">
        
        <!-- CARD 1: INFORMASI UTAMA KATEGORI -->
        <div class="admin-card mb-4">
            <div class="admin-card-header mb-3">
                <h6 class="admin-card-title d-flex align-items-center mb-0 fw-bold text-dark">
                    <i class="bi bi-folder2-open me-2 text-primary" aria-hidden="true"></i>
                    <span>1. Informasi Utama Kategori Kamus</span>
                </h6>
            </div>

            <div class="row g-3">
                <!-- Nama Kategori -->
                <div class="col-12 col-md-6">
                    <label class="form-label small fw-semibold text-dark">
                        Nama Kategori <span class="text-danger">*</span>
                    </label>
                    <input type="text" 
                           name="name" 
                           class="form-control-admin" 
                           placeholder="Contoh: Kata Benda, Kata Kerja (Doushi), Kata Sifat" 
                           value="<?= $nameVal ?>" 
                           required 
                           autofocus>
                </div>

                <!-- Status Publikasi -->
                <div class="col-12 col-md-6">
                    <label class="form-label small fw-semibold text-dark">Status Publikasi</label>
                    <select name="status" class="form-select-admin">
                        <?php foreach (ContentStatus::options() as $val => $lbl): ?>
                            <option value="<?= $val ?>" <?= $statusVal === $val ? 'selected' : '' ?>>
                                <?= $lbl ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Deskripsi Kategori -->
                <div class="col-12">
                    <label class="form-label small fw-semibold text-dark">Deskripsi Kategori</label>
                    <textarea name="description" 
                              class="form-control-admin" 
                              rows="2" 
                              placeholder="Penjelasan singkat pengelompokan entri kosakata ini..."><?= $descVal ?></textarea>
                </div>
            </div>
        </div>

        <!-- CARD 2: URUTAN POSISI KATEGORI (SORT ORDER SERVICE INTEGRATION) -->
        <div class="admin-card mb-4">
            <div class="admin-card-header mb-3">
                <h6 class="admin-card-title d-flex align-items-center mb-0 fw-bold text-dark">
                    <i class="bi bi-sort-numeric-down me-2 text-primary" aria-hidden="true"></i>
                    <span>2. Urutan Posisi Kategori (Sort Order)</span>
                </h6>
            </div>

            <div class="row g-3">
                <div class="col-12 col-md-4">
                    <label class="form-label small fw-semibold text-dark">Posisi Urutan Target</label>
                    <select name="sort_order" id="sortOrderSelect" class="form-select-admin">
                        <?php for ($i = 1; $i <= $maxLimit; $i++): ?>
                            <option value="<?= $i ?>" <?= $sortOrderVal === $i ? 'selected' : '' ?>>
                                Posisi Ke-<?= $i ?> <?= ($isEdit && $sortOrderVal === $i) ? ' (Saat Ini)' : '' ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                    <span class="text-muted fs-xs d-block mt-2">
                        Pilih nomor posisi target. Kategori lain akan bergeser menyesuaikan secara otomatis.
                    </span>
                </div>

                <div class="col-12 col-md-8">
                    <label class="form-label small fw-semibold text-dark">Daftar Kategori Kamus Saat Ini</label>
                    <div class="p-3 bg-light rounded-2 border" style="max-height: 220px; overflow-y: auto;">
                        <ul class="list-group list-group-flush fs-xs" id="sortOrderPreview">
                            <?php if (!empty($scopeCategories)): ?>
                                <?php foreach ($scopeCategories as $sc): 
                                    $isSelf = $isEdit && (int)$sc['id'] === $catId;
                                ?>
                                    <li class="list-group-item bg-transparent d-flex justify-content-between align-items-center py-1.5 px-0 border-0">
                                        <span class="<?= $isSelf ? 'fw-bold text-primary' : 'text-dark' ?>">
                                            <i class="bi bi-grip-vertical me-1 text-muted"></i>
                                            <strong><?= (int)$sc['sort_order'] ?>.</strong> <?= htmlspecialchars($sc['name'], ENT_QUOTES, 'UTF-8') ?>
                                        </span>
                                        <?php if ($isSelf): ?>
                                            <span class="badge bg-primary-subtle text-primary">Posisi Saat Ini</span>
                                        <?php endif; ?>
                                    </li>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <li class="list-group-item bg-transparent py-1 px-0 border-0 text-muted">
                                    Belum ada kategori kamus. Kategori ini akan menjadi urutan ke-1.
                                </li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tombol Aksi -->
        <div class="d-flex justify-content-end gap-2">
            <a href="<?= BASE_URL ?>admin/dictionary/categories" class="btn-admin btn-admin-secondary">Batal</a>
            <button type="submit" class="btn-admin btn-admin-primary">
                <i class="bi bi-save me-1"></i> Simpan Kategori
            </button>
        </div>

    </form>
</div>

<!-- JS Engine Khusus Dictionary Categories -->
<script src="<?= BASE_URL ?>assets/js/admin/dictionary-categories.js?v=<?= time() ?>"></script>