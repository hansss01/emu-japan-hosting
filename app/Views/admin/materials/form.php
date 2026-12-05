<?php
/**
 * View: Form Tambah / Edit Materi Pembelajaran - EMU Japan
 * File: app/Views/admin/materials/form.php
 */

use App\Constants\ContentStatus;

$isEdit = !empty($material) && isset($material['id']);
$formAction = $isEdit 
    ? BASE_URL . "admin/materials/{$material['id']}/edit" 
    : BASE_URL . "admin/materials/create";

$old = $_SESSION['old_input'] ?? [];
unset($_SESSION['old_input']);

$title       = htmlspecialchars($old['title'] ?? $material['title'] ?? '', ENT_QUOTES, 'UTF-8');
$slug        = htmlspecialchars($old['slug'] ?? $material['slug'] ?? '', ENT_QUOTES, 'UTF-8');
$levelId     = (int) ($old['level_id'] ?? $material['level_id'] ?? 0);
$categoryId  = (int) ($old['category_id'] ?? $material['category_id'] ?? 0);
$description = htmlspecialchars($old['description'] ?? $material['description'] ?? '', ENT_QUOTES, 'UTF-8');
$contentType = $old['content_type'] ?? $material['content_type'] ?? 'text';
$filePath    = htmlspecialchars($old['file_path'] ?? $material['file_path'] ?? '', ENT_QUOTES, 'UTF-8');
$content     = $old['content'] ?? $material['content'] ?? '';
$status      = (int) ($old['status'] ?? $material['status'] ?? ContentStatus::DRAFT);
$sortOrder   = (int) ($old['sort_order'] ?? $material['sort_order'] ?? $nextSortOrder ?? 1);
?>

<div class="materials-container">
    <!-- HEADER HALAMAN -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h4 fw-bold text-dark mb-1">
                <i class="bi bi-journal-bookmark me-2 text-emu-red"></i>
                <?= $isEdit ? 'Edit Materi' : 'Tambah Materi Baru' ?>
            </h1>
            <p class="text-muted fs-xs mb-0">
                <?= $isEdit ? 'Perbarui informasi dasar, format, dan urutan materi.' : 'Kelola dan tambahkan materi pembelajaran baru ke dalam sistem.' ?>
            </p>
        </div>
        <div>
            <a href="<?= BASE_URL ?>admin/materials" class="btn-admin btn-admin-secondary">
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

    <form method="POST" action="<?= $formAction ?>" id="materialForm" enctype="multipart/form-data">
        <!-- HIDDEN FIELDS -->
        <input type="hidden" name="slug" id="materialSlug" value="<?= $slug ?>">
        <input type="hidden" name="sort_order" id="sortOrderInput" value="<?= $sortOrder ?>">

        <!-- BAGIAN 1: INFORMASI UTAMA -->
        <div class="admin-card mb-4">
            <div class="border-bottom pb-2 mb-3">
                <h6 class="fw-bold text-dark mb-0">Informasi Utama</h6>
            </div>

            <div class="row g-3">
                <!-- JUDUL MATERI -->
                <div class="col-12 col-md-8">
                    <label class="form-label fs-xs fw-semibold text-dark">Judul Materi <span class="text-danger">*</span></label>
                    <input type="text" 
                           name="title" 
                           id="materialTitle"
                           class="form-control-admin" 
                           value="<?= $title ?>" 
                           required 
                           placeholder="Masukkan judul materi...">
                </div>

                <!-- STATUS PUBLIKASI -->
                <div class="col-12 col-md-4">
                    <label class="form-label fs-xs fw-semibold text-dark">Status</label>
                    <select name="status" class="form-select-admin">
                        <?php foreach (ContentStatus::options() as $val => $lbl): ?>
                            <option value="<?= $val ?>" <?= $status === $val ? 'selected' : '' ?>>
                                <?= $lbl ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- LEVEL -->
                <div class="col-12 col-md-6">
                    <label class="form-label fs-xs fw-semibold text-dark">Level JLPT <span class="text-danger">*</span></label>
                    <select name="level_id" id="levelSelect" class="form-select-admin" required>
                        <option value="">Pilih Level</option>
                        <?php if (!empty($levels)): ?>
                            <?php foreach ($levels as $lvl): ?>
                                <option value="<?= (int)$lvl['id'] ?>" <?= $levelId === (int)$lvl['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($lvl['name'], ENT_QUOTES, 'UTF-8') ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>

                <!-- KATEGORI MATERI -->
                <div class="col-12 col-md-6">
                    <label class="form-label fs-xs fw-semibold text-dark">Kategori <span class="text-danger">*</span></label>
                    <select name="category_id" id="categorySelect" class="form-select-admin" required>
                        <option value="">Pilih Kategori</option>
                        <?php if (!empty($categories)): ?>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= (int)$cat['id'] ?>" <?= $categoryId === (int)$cat['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($cat['name'], ENT_QUOTES, 'UTF-8') ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>

                <!-- DESKRIPSI RINGKAS -->
                <div class="col-12">
                    <label class="form-label fs-xs fw-semibold text-dark">Deskripsi Ringkas</label>
                    <textarea name="description" 
                              class="form-control-admin" 
                              rows="2" 
                              placeholder="Ringkasan singkat isi materi..."><?= $description ?></textarea>
                </div>
            </div>
        </div>

        <!-- BAGIAN 2: FORMAT & ISI PEMBELAJARAN -->
        <div class="admin-card mb-4">
            <div class="border-bottom pb-2 mb-3">
                <h6 class="fw-bold text-dark mb-0">Konten Pembelajaran</h6>
            </div>

            <!-- TOGGLE FORMAT KONTEN -->
            <div class="mb-3">
                <label class="form-label fs-xs fw-semibold text-dark d-block mb-2">Format Konten</label>
                <div class="btn-group w-100" role="group">
                    <input type="radio" class="btn-check" name="content_type" id="typeText" value="text" autocomplete="off" <?= $contentType === 'text' ? 'checked' : '' ?>>
                    <label class="btn btn-admin-outline-emu py-2 fs-xs fw-semibold" for="typeText">
                        <i class="bi bi-file-text me-1"></i> Teks Berformat (Editor)
                    </label>

                    <input type="radio" class="btn-check" name="content_type" id="typePdf" value="pdf" autocomplete="off" <?= $contentType === 'pdf' ? 'checked' : '' ?>>
                    <label class="btn btn-admin-outline-emu py-2 fs-xs fw-semibold" for="typePdf">
                        <i class="bi bi-file-earmark-pdf me-1"></i> Berkas PDF
                    </label>
                </div>
            </div>

            <!-- EDITOR TEKS -->
            <div id="contentTypeTextSection" class="content-type-pane <?= $contentType === 'text' ? '' : 'd-none' ?>">
                <textarea name="content" id="editorContent" class="form-control-admin"><?= htmlspecialchars($content, ENT_QUOTES, 'UTF-8') ?></textarea>
            </div>

            <!-- UPLOAD PDF -->
            <div id="contentTypePdfSection" class="content-type-pane <?= $contentType === 'pdf' ? '' : 'd-none' ?>">
                <div class="p-3 bg-light rounded-3 border">
                    <label class="form-label fs-xs fw-semibold text-dark">Unggah Berkas PDF (Maksimal 20MB)</label>
                    <input type="file" name="pdf_file" id="pdfFileInput" class="form-control-admin mb-2" accept="application/pdf">

                    <?php if ($contentType === 'pdf' && !empty($filePath)): ?>
                        <div class="d-flex align-items-center gap-2 p-2 bg-white rounded-2 border">
                            <i class="bi bi-file-earmark-pdf-fill text-emu-red fs-5"></i>
                            <div class="overflow-hidden">
                                <span class="d-block text-truncate fw-semibold fs-xs"><?= basename($filePath) ?></span>
                                <a href="<?= BASE_URL . $filePath ?>" target="_blank" rel="noopener noreferrer" class="fs-xs text-emu-red text-decoration-none">
                                    <i class="bi bi-box-arrow-up-right me-1"></i> Pratinjau Berkas
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- BAGIAN 3: URUTAN PEMBELAJARAN -->
        <div class="admin-card mb-4">
            <div class="border-bottom pb-2 mb-2">
                <h6 class="fw-bold text-dark mb-0">Urutan Materi</h6>
            </div>

            <p class="text-muted fs-xs mb-2" id="sortOrderHelpText">
                Pilih kategori untuk menampilkan dan menyesuaikan urutan posisi materi.
            </p>

            <div class="p-2 bg-light rounded-3 border">
                <ul class="list-group list-group-flush fs-xs" id="sortOrderPreview" style="min-height: 60px;">
                    <li class="list-group-item bg-transparent py-3 text-muted text-center border-0">
                        <i class="bi bi-info-circle me-1"></i>
                        <span>Pilih kategori terlebih dahulu.</span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- TOMBOL AKSI -->
        <div class="d-flex align-items-center justify-content-end gap-2 pt-2">
            <a href="<?= BASE_URL ?>admin/materials" class="btn-admin btn-admin-secondary">Batal</a>
            <button type="submit" class="btn-admin btn-admin-primary">
                <i class="bi bi-check-lg me-1"></i>
                <span>Simpan Materi</span>
            </button>
        </div>
    </form>
</div>

<script>
    window.EMU_MATERIAL_DATA = {
        baseUrl: '<?= BASE_URL ?>',
        materialId: <?= $isEdit ? (int)$material['id'] : 0 ?>
    };
</script>

<!-- TINYMCE 6 -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/6.8.2/tinymce.min.js" referrerpolicy="origin"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Inisialisasi TinyMCE Editor
    tinymce.init({
        selector: '#editorContent',
        height: 480,
        menubar: 'file edit view insert format table tools help',
        plugins: [
            'advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'preview',
            'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
            'insertdatetime', 'media', 'table', 'wordcount', 'nonbreaking', 'emoticons'
        ],
        toolbar1: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | forecolor backcolor | alignleft aligncenter alignright alignjustify',
        toolbar2: 'bullist numlist outdent indent | table link image media emoticons charmap | subscript superscript removeformat | code fullscreen preview',
        font_size_formats: '8pt 9pt 10pt 11pt 12pt 14pt 16pt 18pt 20pt 24pt 30pt 36pt 48pt',
        font_family_formats: 'Arial=arial,helvetica,sans-serif; Courier New=courier new,courier,monospace; Georgia=georgia,palatino; Tahoma=tahoma,arial,helvetica,sans-serif; Times New Roman=times new roman,times; Verdana=verdana,geneva; MS Gothic=ms gothic,sans-serif; MS Mincho=ms mincho,serif',
        content_style: 'body { font-family: Arial, sans-serif; font-size: 14px; line-height: 1.6; }',
        branding: false,
        promotion: false,
        setup: function (editor) {
            editor.on('change', function () {
                editor.save();
            });
        }
    });

    // Generator Slug Otomatis
    const titleInput = document.getElementById('materialTitle');
    const slugInput  = document.getElementById('materialSlug');

    if (titleInput && slugInput) {
        titleInput.addEventListener('input', function () {
            if (!<?= $isEdit ? 'true' : 'false' ?> || slugInput.value.trim() === '') {
                slugInput.value = this.value
                    .toLowerCase()
                    .replace(/[^a-z0-9 -]/g, '')
                    .replace(/\s+/g, '-')
                    .replace(/-+/g, '-');
            }
        });
    }

    // Toggle Tipe Konten (Text / PDF)
    const radioText = document.getElementById('typeText');
    const radioPdf  = document.getElementById('typePdf');
    const secText   = document.getElementById('contentTypeTextSection');
    const secPdf    = document.getElementById('contentTypePdfSection');

    function toggleContentType() {
        if (radioPdf.checked) {
            secText.classList.add('d-none');
            secPdf.classList.remove('d-none');
        } else {
            secPdf.classList.add('d-none');
            secText.classList.remove('d-none');
        }
    }

    if (radioText && radioPdf) {
        radioText.addEventListener('change', toggleContentType);
        radioPdf.addEventListener('change', toggleContentType);
    }
});
</script>

<script src="<?= BASE_URL ?>public/assets/js/admin/materials.js?v=<?= time() ?>"></script>