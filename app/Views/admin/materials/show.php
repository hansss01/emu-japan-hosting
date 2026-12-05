<?php
/**
 * View: Detail & Preview Materi Pembelajaran (Admin View) - EMU Japan
 * File: app/Views/admin/materials/show.php
 *
 * @var array $material Data materi dari MaterialsModel
 */

use App\Constants\ContentStatus;

$mId          = (int) $material['id'];
$title        = htmlspecialchars($material['title'] ?? 'Tanpa Judul', ENT_QUOTES, 'UTF-8');
$slug         = htmlspecialchars($material['slug'] ?? '', ENT_QUOTES, 'UTF-8');
$description  = htmlspecialchars($material['description'] ?? '', ENT_QUOTES, 'UTF-8');
$content      = $material['content'] ?? '<p class="text-muted fst-italic">Konten belum diisi.</p>';
$contentType  = $material['content_type'] ?? 'text';
$filePath     = $material['file_path'] ?? '';
$categoryName = htmlspecialchars($material['category_name'] ?? 'Umum', ENT_QUOTES, 'UTF-8');
$levelName    = htmlspecialchars($material['level_name'] ?? '-', ENT_QUOTES, 'UTF-8');
$status       = (int) ($material['status'] ?? ContentStatus::DRAFT);

$createdAt = !empty($material['created_at']) ? date('d M Y, H:i', strtotime($material['created_at'])) : '-';
$updatedAt = !empty($material['updated_at']) ? date('d M Y, H:i', strtotime($material['updated_at'])) : '-';
?>

<style>
.pdf-reader-card {
    border-radius: 12px;
    overflow: hidden;
    background: #ffffff;
    border: 1px solid var(--emu-border);
}

.pdf-toolbar {
    background: #f8fafc;
    border-bottom: 1px solid var(--emu-border);
    padding: 12px 18px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
}

.pdf-scroll-container {
    width: 100%;
    height: 750px;
    background-color: #525659;
    overflow: hidden;
}

.pdf-scroll-container object,
.pdf-scroll-container embed,
.pdf-scroll-container iframe {
    width: 100%;
    height: 100%;
    border: none;
    display: block;
}

.reading-progress-track {
    height: 4px;
    width: 100%;
    background: #e2e8f0;
}

.reading-progress-bar {
    height: 100%;
    width: 0%;
    background: var(--emu-red);
    transition: width 0.1s linear;
}
</style>

<div class="materials-container">
    <!-- HEADER HALAMAN -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <a href="<?= BASE_URL ?>admin/materials" class="text-decoration-none text-muted fs-xs d-inline-flex align-items-center hover-emu-red">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
                <span class="text-muted fs-xs">•</span>
                <span class="badge bg-light text-dark border fs-xs fw-semibold"><?= $categoryName ?></span>
                <span class="badge bg-emu-red-subtle text-emu-red fs-xs fw-semibold"><?= $levelName ?></span>
            </div>
            <h1 class="h4 fw-bold mb-0 text-dark"><?= $title ?></h1>
        </div>

        <!-- TOMBOL AKSI UTAMA -->
        <div class="d-flex gap-2">
            <a href="<?= BASE_URL ?>admin/materials/<?= $mId ?>/edit" class="btn-admin btn-admin-secondary">
                <i class="bi bi-pencil me-1"></i> Edit
            </a>
            <button type="button" 
                    class="btn-admin btn-admin-primary bg-danger border-danger"
                    data-bs-toggle="modal" 
                    data-bs-target="#deleteMaterialModal<?= $mId ?>">
                <i class="bi bi-trash me-1"></i> Hapus
            </button>
        </div>
    </div>

    <div class="row g-4">
        <!-- AREA PRATINJAU UTAMA -->
        <div class="col-12 col-lg-8">
            <div class="pdf-reader-card mb-4 shadow-sm">
                
                <!-- Toolbar Header Pratinjau -->
                <div class="pdf-toolbar">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi <?= $contentType === 'pdf' ? 'bi-file-earmark-pdf-fill text-emu-red' : 'bi-file-text text-dark' ?> fs-5"></i>
                        <span class="fw-bold text-dark fs-xs">Pratinjau Materi</span>
                        <span class="badge bg-light text-dark border fs-xs text-uppercase ms-1">
                            <?= $contentType ?>
                        </span>
                    </div>

                    <?php if ($contentType === 'pdf' && !empty($filePath)): ?>
                        <div class="d-flex align-items-center gap-2">
                            <a href="<?= BASE_URL . $filePath ?>" download class="btn btn-sm btn-admin-secondary py-1 px-3 fs-xs rounded-pill">
                                <i class="bi bi-download me-1"></i> Unduh
                            </a>
                            <a href="<?= BASE_URL . $filePath ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-admin-primary py-1 px-3 fs-xs rounded-pill">
                                <i class="bi bi-box-arrow-up-right me-1"></i> Tab Baru
                            </a>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Progress Track Reading -->
                <div class="reading-progress-track">
                    <div class="reading-progress-bar" id="readingProgressBar"></div>
                </div>

                <!-- Ringkasan Deskripsi Singkat -->
                <?php if (!empty($description)): ?>
                    <div class="p-3 bg-light border-bottom fs-xs text-dark">
                        <span class="fw-bold text-muted d-block mb-1 fs-xs">RINGKASAN</span>
                        <?= $description ?>
                    </div>
                <?php endif; ?>

                <!-- TAMPILAN KONTEN UTAMA -->
                <?php if ($contentType === 'pdf' && !empty($filePath)): ?>
                    <!-- PDF Viewer Mode Full Height -->
                    <div class="pdf-scroll-container">
                        <object data="<?= BASE_URL . $filePath ?>#toolbar=0&navpanes=0" type="application/pdf">
                            <iframe src="<?= BASE_URL . $filePath ?>#toolbar=0&navpanes=0"></iframe>
                        </object>
                    </div>
                <?php else: ?>
                    <!-- Pratinjau Teks Rendered -->
                    <div class="material-rendered-content p-4 bg-white" style="min-height: 450px;">
                        <?= $content ?>
                    </div>
                <?php endif; ?>

            </div>
        </div>

        <!-- SIDEBAR INFORMASI MODUL -->
        <div class="col-12 col-lg-4">
            <div class="admin-card">
                <div class="border-bottom pb-2 mb-3">
                    <h6 class="fw-bold text-dark mb-0">Informasi Modul</h6>
                </div>
                
                <div class="d-flex flex-column gap-2 fs-xs">
                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                        <span class="text-muted">Status</span>
                        <span class="badge-admin <?= ContentStatus::badgeClass($status) ?>">
                            <i class="bi <?= ContentStatus::icon($status) ?>"></i>
                            <span><?= ContentStatus::label($status) ?></span>
                        </span>
                    </div>

                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                        <span class="text-muted">Level JLPT</span>
                        <span class="fw-semibold text-dark"><?= $levelName ?></span>
                    </div>

                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                        <span class="text-muted">Kategori</span>
                        <span class="fw-semibold text-dark"><?= $categoryName ?></span>
                    </div>

                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                        <span class="text-muted">Format</span>
                        <span class="text-uppercase fw-semibold text-dark"><?= $contentType ?></span>
                    </div>

                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                        <span class="text-muted">URL Slug</span>
                        <code class="text-emu-red fs-xs bg-light px-2 py-0.5 rounded text-truncate" style="max-width: 160px;" title="<?= $slug ?>">/<?= $slug ?></code>
                    </div>

                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                        <span class="text-muted">Dibuat</span>
                        <span class="text-dark fw-medium"><?= $createdAt ?></span>
                    </div>

                    <div class="d-flex justify-content-between align-items-center pt-1">
                        <span class="text-muted">Diperbarui</span>
                        <span class="text-dark fw-medium"><?= $updatedAt ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MODAL KONFIRMASI HAPUS MATERI -->
<div class="modal fade text-start" id="deleteMaterialModal<?= $mId ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow-sm">
            <div class="modal-body p-4 text-center">
                <div class="rounded-circle bg-danger-subtle text-danger mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                    <i class="bi bi-exclamation-triangle fs-4" aria-hidden="true"></i>
                </div>
                <h6 class="fw-bold text-dark mb-1">Hapus Materi?</h6>
                <p class="text-muted fs-xs mb-3">
                    Materi <strong>"<?= $title ?>"</strong> akan dihapus permanen.
                </p>
                <div class="d-flex gap-2">
                    <button type="button" class="btn-admin btn-admin-secondary w-100" data-bs-dismiss="modal">
                        Batal
                    </button>
                    <form method="POST" action="<?= BASE_URL ?>admin/materials/<?= $mId ?>/delete" class="w-100">
                        <button type="submit" class="btn-admin btn-admin-primary bg-danger border-danger w-100">
                            Ya, Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>