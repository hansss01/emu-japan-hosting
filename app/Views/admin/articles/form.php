<?php
/**
 * View: Form Tambah/Edit Artikel (4 Switcher CKEditor) - EMU Japan
 * File: app/Views/admin/articles/form.php
 *
 * @var bool       $isEdit       Flag status edit artikel
 * @var array|null $item         Data artikel (jika edit)
 * @var array      $levels       Master data level JLPT
 * @var array      $scopeItems   Daftar artikel untuk urutan posisi
 */

use App\Constants\ContentStatus;

$isEdit    = $isEdit ?? false;
$itemId    = (int) ($item['id'] ?? 0);
$pageTitle = $isEdit ? 'Edit Artikel & Berita' : 'Tambah Artikel Baru';
$actionUrl = $isEdit 
    ? BASE_URL . "admin/articles/{$itemId}/edit" 
    : BASE_URL . "admin/articles/create";

// Populasi Data Utama
$old          = $_SESSION['old_input'] ?? [];
$titleVal     = htmlspecialchars($old['title'] ?? $item['title'] ?? '', ENT_QUOTES, 'UTF-8');
$levelIdVal   = (int) ($old['level_id'] ?? $item['level_id'] ?? 0);
$descVal      = htmlspecialchars($old['description'] ?? $item['description'] ?? '', ENT_QUOTES, 'UTF-8');
$statusVal    = (int) ($old['status'] ?? $item['status'] ?? ContentStatus::PUBLISHED);
$sortOrderVal = (int) ($old['sort_order'] ?? $item['sort_order'] ?? 1);

// Populasi Data 4 Versi Bahasa (id, easy, medium, hard)
$contents   = $item['contents'] ?? [];
$levelsData = $levels ?? [];

unset($_SESSION['old_input']);
?>

<!-- Load CKEditor 5 CDN -->
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>

<div class="articles-container" 
     data-base-url="<?= BASE_URL ?>"
     data-is-edit="<?= $isEdit ? '1' : '0' ?>"
     data-current-id="<?= $itemId ?>">

    <!-- HEADER HALAMAN -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h4 fw-bold text-dark mb-1">
                <i class="bi bi-newspaper me-2 text-emu-red"></i>
                <?= $pageTitle ?>
            </h1>
            <p class="text-muted fs-xs mb-0">
                <?= $isEdit ? 'Perbarui informasi, tingkatan JLPT, dan 4 versi bahasa artikel.' : 'Buat artikel membaca baru lengkap dengan 4 tingkatan bahasa.' ?>
            </p>
        </div>
        <div>
            <a href="<?= BASE_URL ?>admin/articles" class="btn-admin btn-admin-secondary">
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

    <!-- FORM UTAMA -->
    <form method="POST" action="<?= $actionUrl ?>" id="articleForm">
        
        <!-- INPUT HIDDEN UNTUK DRAG & DROP SORT ORDER -->
        <input type="hidden" name="sort_order" id="sortOrderInput" value="<?= $sortOrderVal ?>">

        <!-- BAGIAN 1: INFORMASI UTAMA ARTIKEL -->
        <div class="admin-card mb-4">
            <div class="border-bottom pb-2 mb-3">
                <h6 class="fw-bold text-dark mb-0">Informasi Utama</h6>
            </div>

            <div class="row g-3">
                <!-- JUDUL UTAMA -->
                <div class="col-12 col-md-5">
                    <label class="form-label fs-xs fw-semibold text-dark">
                        Judul Utama Artikel <span class="text-danger">*</span>
                    </label>
                    <input type="text" 
                           name="title" 
                           id="articleTitleInput"
                           class="form-control-admin" 
                           placeholder="Masukkan judul artikel..." 
                           value="<?= $titleVal ?>" 
                           required 
                           autofocus>
                </div>

                <!-- LEVEL JLPT -->
                <div class="col-12 col-md-3">
                    <label class="form-label fs-xs fw-semibold text-dark">
                        Level JLPT <span class="text-danger">*</span>
                    </label>
                    <select name="level_id" class="form-select-admin" required aria-label="Pilih Level JLPT">
                        <option value="">Pilih Level</option>
                        <?php if (!empty($levelsData)): ?>
                            <?php foreach ($levelsData as $lvl): ?>
                                <option value="<?= $lvl['id'] ?>" <?= $levelIdVal === (int)$lvl['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($lvl['name'], ENT_QUOTES, 'UTF-8') ?>
                                </option>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <option value="1" <?= $levelIdVal === 1 ? 'selected' : '' ?>>N5</option>
                            <option value="2" <?= $levelIdVal === 2 ? 'selected' : '' ?>>N4</option>
                            <option value="3" <?= $levelIdVal === 3 ? 'selected' : '' ?>>N3</option>
                            <option value="4" <?= $levelIdVal === 4 ? 'selected' : '' ?>>N2</option>
                            <option value="5" <?= $levelIdVal === 5 ? 'selected' : '' ?>>N1</option>
                        <?php endif; ?>
                    </select>
                </div>

                <!-- STATUS PUBLIKASI -->
                <div class="col-12 col-md-4">
                    <label class="form-label fs-xs fw-semibold text-dark">Status</label>
                    <select name="status" class="form-select-admin" aria-label="Pilih Status">
                        <?php foreach (ContentStatus::options() as $val => $lbl): ?>
                            <option value="<?= $val ?>" <?= $statusVal === $val ? 'selected' : '' ?>>
                                <?= $lbl ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- DESKRIPSI RINGKAS -->
                <div class="col-12">
                    <label class="form-label fs-xs fw-semibold text-dark">Deskripsi Ringkas</label>
                    <textarea name="description" 
                              class="form-control-admin" 
                              rows="2" 
                              placeholder="Ringkasan singkat yang muncul pada pratinjau artikel..."><?= $descVal ?></textarea>
                </div>
            </div>
        </div>

        <!-- BAGIAN 2: KONTEN 4 TINGKATAN BAHASA (CKEDITOR) -->
        <div class="admin-card mb-4">
            <div class="border-bottom pb-2 mb-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold text-dark mb-0">Konten Multibahasa</h6>
                <span class="text-muted fs-xs">Pilih tab bahasa di bawah untuk mengisi materi.</span>
            </div>

            <!-- TAB SWITCHER NAV -->
            <ul class="nav nav-pills nav-fill bg-light p-1.5 rounded-3 mb-3" id="languageTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active fw-bold fs-xs py-2" id="tab-id" data-bs-toggle="tab" data-bs-target="#panel-id" type="button" role="tab">
                        🇮🇩 Indonesia
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link fw-bold fs-xs py-2" id="tab-easy" data-bs-toggle="tab" data-bs-target="#panel-easy" type="button" role="tab">
                        🇯🇵 Easy (N5-N4)
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link fw-bold fs-xs py-2" id="tab-medium" data-bs-toggle="tab" data-bs-target="#panel-medium" type="button" role="tab">
                        🇯🇵 Medium (N3)
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link fw-bold fs-xs py-2" id="tab-hard" data-bs-toggle="tab" data-bs-target="#panel-hard" type="button" role="tab">
                        🇯🇵 Hard (N2-N1)
                    </button>
                </li>
            </ul>

            <!-- TAB CONTENT PANELS -->
            <div class="tab-content">
                <?php 
                $contentLevels = [
                    'id'     => ['label' => 'Bahasa Indonesia', 'placeholder_title' => 'Judul Artikel (Indonesia)', 'placeholder_content' => 'Tulis konten dalam Bahasa Indonesia...'],
                    'easy'   => ['label' => 'Jepang Easy', 'placeholder_title' => '星はなぜきれいに見えるの？', 'placeholder_content' => 'Tulis konten versi Jepang Easy...'],
                    'medium' => ['label' => 'Jepang Medium', 'placeholder_title' => '星はなぜきれいに見えるの？', 'placeholder_content' => 'Tulis konten versi Jepang Medium...'],
                    'hard'   => ['label' => 'Jepang Hard', 'placeholder_title' => '星はなぜ夜空で美しく輝いて見えるのでしょうか？', 'placeholder_content' => 'Tulis konten versi Jepang Hard...']
                ];

                foreach ($contentLevels as $lvlKey => $lvlMeta): 
                    $cData    = $contents[$lvlKey] ?? [];
                    $cTitle   = htmlspecialchars($old['contents'][$lvlKey]['title'] ?? $cData['title'] ?? '', ENT_QUOTES, 'UTF-8');
                    $cContent = $old['contents'][$lvlKey]['content'] ?? $cData['content'] ?? '';
                ?>
                    <div class="tab-pane fade <?= $lvlKey === 'id' ? 'show active' : '' ?>" id="panel-<?= $lvlKey ?>" role="tabpanel">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label fs-xs fw-semibold text-dark">
                                    Judul Versi <?= $lvlMeta['label'] ?>
                                </label>
                                <input type="text" 
                                       name="contents[<?= $lvlKey ?>][title]" 
                                       class="form-control-admin" 
                                       placeholder="<?= $lvlMeta['placeholder_title'] ?>" 
                                       value="<?= $cTitle ?>">
                            </div>
                            <div class="col-12">
                                <label class="form-label fs-xs fw-semibold text-dark">
                                    Isi Artikel Versi <?= $lvlMeta['label'] ?>
                                </label>
                                <textarea name="contents[<?= $lvlKey ?>][content]" 
                                          id="editor_<?= $lvlKey ?>" 
                                          class="form-control-admin ck-editor-target"><?= htmlspecialchars($cContent, ENT_QUOTES, 'UTF-8') ?></textarea>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- BAGIAN 3: URUTAN POSISI ARTIKEL (DRAG & DROP ENGINE) -->
        <div class="admin-card mb-4">
            <div class="border-bottom pb-2 mb-2">
                <h6 class="fw-bold text-dark mb-0">Urutan Artikel</h6>
            </div>

            <p class="text-muted fs-xs mb-2" id="sortOrderHelpText">
                Geser (drag & drop) item untuk menentukan urutan posisi artikel.
            </p>

            <div class="p-2 bg-light rounded-3 border">
                <ul class="list-group list-group-flush fs-xs" id="sortOrderPreview" style="min-height: 80px;">
                    <li class="list-group-item bg-transparent py-3 text-muted text-center border-0">
                        <i class="bi bi-info-circle me-1"></i>
                        <span>Memuat urutan artikel...</span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- TOMBOL AKSI -->
        <div class="d-flex align-items-center justify-content-end gap-2 pt-2">
            <a href="<?= BASE_URL ?>admin/articles" class="btn-admin btn-admin-secondary">Batal</a>
            <button type="submit" class="btn-admin btn-admin-primary">
                <i class="bi bi-check-lg me-1"></i>
                <span>Simpan Artikel</span>
            </button>
        </div>

    </form>
</div>

<!-- INTI INISIALISASI CKEDITOR 5 -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const editors = {};
        const targets = ['editor_id', 'editor_easy', 'editor_medium', 'editor_hard'];

        targets.forEach(id => {
            const elem = document.getElementById(id);
            if (elem) {
                ClassicEditor
                    .create(elem, {
                        toolbar: [
                            'heading', '|',
                            'bold', 'italic', 'underline', 'strikethrough', 'link', '|',
                            'bulletedList', 'numberedList', 'blockQuote', '|',
                            'alignment', 'insertTable', 'mediaEmbed', '|',
                            'undo', 'redo'
                        ]
                    })
                    .then(editor => {
                        editors[id] = editor;
                    })
                    .catch(err => {
                        console.error(`[EMU Japan] Error initializing editor ${id}:`, err);
                    });
            }
        });

        const form = document.getElementById('articleForm');
        if (form) {
            form.addEventListener('submit', () => {
                targets.forEach(id => {
                    const elem = document.getElementById(id);
                    if (elem && editors[id]) {
                        elem.value = editors[id].getData();
                    }
                });
            });
        }
    });
</script>

<!-- INJECT DATA GLOBAL UTK JS ARTICLES DRAG & DROP ENGINE -->
<script>
    window.EMU_ARTICLE_DATA = {
        baseUrl: '<?= BASE_URL ?>',
        articleId: <?= $isEdit ? $itemId : 0 ?>
    };
</script>