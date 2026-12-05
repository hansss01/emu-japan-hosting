<?php
/**
 * View: Form Tambah/Edit Panduan How-To (CKEditor Integrated) - EMU Japan
 * File: app/Views/admin/howto/form.php
 */

use App\Constants\ContentStatus;

$isEdit    = $isEdit ?? false;
$itemId    = (int) ($item['id'] ?? 0);
$pageTitle = $isEdit ? 'Edit Panduan Pembelajaran' : 'Tambah Panduan Pembelajaran Baru';
$actionUrl = $isEdit 
    ? BASE_URL . "admin/howto/{$itemId}/edit" 
    : BASE_URL . "admin/howto/create";

// Populasi Data
$old          = $_SESSION['old_input'] ?? [];
$titleVal     = htmlspecialchars($old['title'] ?? $item['title'] ?? '', ENT_QUOTES, 'UTF-8');
$descVal      = htmlspecialchars($old['description'] ?? $item['description'] ?? '', ENT_QUOTES, 'UTF-8');
$contentVal   = $old['content'] ?? $item['content'] ?? '';
$statusVal    = (int) ($old['status'] ?? $item['status'] ?? ContentStatus::PUBLISHED);
$sortOrderVal = (int) ($old['sort_order'] ?? $item['sort_order'] ?? 1);

$scopeItems = $scopeItems ?? [];
$maxLimit   = max(count($scopeItems) + ($isEdit ? 0 : 1), 1);

unset($_SESSION['old_input']);
?>

<!-- Load CKEditor 5 CDN -->
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
<style>
    .ck-editor__editable_inline {
        min-height: 280px;
        border-bottom-left-radius: 0.5rem !important;
        border-bottom-right-radius: 0.5rem !important;
    }
    .ck-toolbar {
        border-top-left-radius: 0.5rem !important;
        border-top-right-radius: 0.5rem !important;
    }
</style>

<div class="quizzes-container" 
     data-base-url="<?= BASE_URL ?>"
     data-is-edit="<?= $isEdit ? '1' : '0' ?>"
     data-current-id="<?= $itemId ?>">

    <!-- Header Halaman -->
    <div class="admin-page-header">
        <div class="title-group">
            <h1 class="d-flex align-items-center">
                <i class="bi bi-compass text-primary me-2" aria-hidden="true"></i>
                <span><?= $pageTitle ?></span>
            </h1>
            <p>Atur judul, deskripsi, isi panduan interaktif, dan posisi urutan panduan.</p>
        </div>

        <div class="admin-page-actions">
            <a href="<?= BASE_URL ?>admin/howto" class="btn-admin btn-admin-secondary">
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
    <form method="POST" action="<?= $actionUrl ?>" id="howtoForm">
        
        <!-- CARD 1: INFORMASI UTAMA PANDUAN -->
        <div class="admin-card mb-4">
            <div class="admin-card-header mb-3">
                <h6 class="admin-card-title d-flex align-items-center mb-0 fw-bold text-dark">
                    <i class="bi bi-pencil-square me-2 text-primary" aria-hidden="true"></i>
                    <span>1. Detail Utama Panduan</span>
                </h6>
            </div>

            <div class="row g-3">
                <!-- Judul -->
                <div class="col-12 col-md-8">
                    <label class="form-label small fw-semibold text-dark">
                        Judul Panduan <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="title" id="titleInput" class="form-control-admin" placeholder="Contoh: Cara Perkenalan Diri (Jikoshoukai) I" value="<?= $titleVal ?>" required autofocus>
                </div>

                <!-- Status Publikasi -->
                <div class="col-12 col-md-4">
                    <label class="form-label small fw-semibold text-dark">Status Publikasi</label>
                    <select name="status" class="form-select-admin">
                        <?php foreach (ContentStatus::options() as $val => $lbl): ?>
                            <option value="<?= $val ?>" <?= $statusVal === $val ? 'selected' : '' ?>>
                                <?= $lbl ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Deskripsi Ringkasan -->
                <div class="col-12">
                    <label class="form-label small fw-semibold text-dark">Deskripsi Ringkas</label>
                    <textarea name="description" class="form-control-admin" rows="2" placeholder="Ringkasan singkat yang akan muncul di kartu daftar panduan..."><?= $descVal ?></textarea>
                </div>
            </div>
        </div>

        <!-- CARD 2: ISI PEMBELAJARAN (CKEDITOR RICH TEXT CONTENT) -->
        <div class="admin-card mb-4">
            <div class="admin-card-header mb-3">
                <h6 class="admin-card-title d-flex align-items-center mb-0 fw-bold">
                    <i class="bi bi-file-earmark-richtext me-2 text-primary" aria-hidden="true"></i>
                    <span>Isi Pembelajaran (Rich Text Content)</span>
                </h6>
            </div>

            <div class="col-12">
                <textarea name="content" id="editorContent" class="form-control-admin"><?= htmlspecialchars($contentVal, ENT_QUOTES, 'UTF-8') ?></textarea>
            </div>
        </div>

        <!-- CARD 3: URUTAN POSISI -->
        <div class="admin-card mb-4">
            <div class="admin-card-header mb-3">
                <h6 class="admin-card-title d-flex align-items-center mb-0 fw-bold text-dark">
                    <i class="bi bi-sort-numeric-down me-2 text-primary" aria-hidden="true"></i>
                    <span>3. Urutan Posisi Tampil (Sort Order)</span>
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
                        Pilih nomor posisi target. Panduan lain akan bergeser menyesuaikan secara otomatis.
                    </span>
                </div>

                <div class="col-12 col-md-8">
                    <label class="form-label small fw-semibold text-dark">Daftar Panduan Saat Ini</label>
                    <div class="p-3 bg-light rounded-2 border" style="max-height: 220px; overflow-y: auto;">
                        <ul class="list-group list-group-flush fs-xs" id="sortOrderPreview">
                            <?php if (!empty($scopeItems)): ?>
                                <?php foreach ($scopeItems as $sc): 
                                    $isSelf = $isEdit && (int)$sc['id'] === $itemId;
                                ?>
                                    <li class="list-group-item bg-transparent d-flex justify-content-between align-items-center py-1.5 px-0 border-0">
                                        <span class="<?= $isSelf ? 'fw-bold text-primary' : 'text-dark' ?>">
                                            <i class="bi bi-grip-vertical me-1 text-muted"></i>
                                            <strong><?= (int)$sc['sort_order'] ?>.</strong> <?= htmlspecialchars($sc['title'], ENT_QUOTES, 'UTF-8') ?>
                                        </span>
                                        <?php if ($isSelf): ?>
                                            <span class="badge bg-primary-subtle text-primary">Posisi Saat Ini</span>
                                        <?php endif; ?>
                                    </li>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <li class="list-group-item bg-transparent py-1 px-0 border-0 text-muted">
                                    Belum ada panduan. Panduan ini akan menjadi urutan ke-1.
                                </li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tombol Aksi -->
        <div class="d-flex justify-content-end gap-2">
            <a href="<?= BASE_URL ?>admin/howto" class="btn-admin btn-admin-secondary">Batal</a>
            <button type="submit" class="btn-admin btn-admin-primary">
                <i class="bi bi-save me-1"></i> Simpan Panduan
            </button>
        </div>

    </form>
</div>

<!-- Inisialisasi CKEditor 5 -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const editorElement = document.querySelector('#editorContent');
        if (editorElement) {
            ClassicEditor
                .create(editorElement, {
                    toolbar: [
                        'heading', '|',
                        'bold', 'italic', 'underline', 'link', '|',
                        'bulletedList', 'numberedList', 'blockQuote', '|',
                        'insertTable', 'undo', 'redo'
                    ]
                })
                .then(editor => {
                    // Update textarea saat form di-submit
                    const form = document.querySelector('#howtoForm');
                    if (form) {
                        form.addEventListener('submit', () => {
                            editorElement.value = editor.getData();
                        });
                    }
                })
                .catch(error => {
                    console.error('[EMU Japan] CKEditor Initialization Error:', error);
                });
        }
    });
</script>

<!-- JS Engine Khusus How-To -->
<script src="<?= BASE_URL ?>assets/js/admin/howto.js?v=<?= time() ?>"></script>