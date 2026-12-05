<?php
/**
 * View: Dictionary Categories Management - EMU Japan
 * File: app/Views/admin/dictionary-categories/index.php
 */

use App\Constants\ContentStatus;

$searchVal       = htmlspecialchars($filters['search'] ?? '', ENT_QUOTES, 'UTF-8');
$selectedStatus  = isset($filters['status']) && $filters['status'] !== '' ? (int)$filters['status'] : '';
$selectedSort    = strtolower($filters['sort'] ?? 'asc');

$hasActiveFilter = !empty($searchVal) || $selectedStatus !== '' || $selectedSort !== 'asc';
?>

<div class="quizzes-container">
    <!-- Header Halaman -->
    <div class="admin-page-header">
        <div class="title-group">
            <h1 class="d-flex align-items-center">
                <i class="bi bi-folder2-open text-primary me-2" aria-hidden="true"></i>
                <span>Kategori Kamus Kosakata</span>
            </h1>
            <p>Kelola kelompok kategori untuk mengklasifikasikan entri kamus dan kosakata.</p>
        </div>

        <div class="admin-page-actions">
            <a href="<?= BASE_URL ?>admin/dictionary" class="btn-admin btn-admin-secondary">
                <i class="bi bi-book" aria-hidden="true"></i>
                <span>Kelola Kosakata</span>
            </a>
            <a href="<?= BASE_URL ?>admin/dictionary/categories/create" class="btn-admin btn-admin-primary">
                <i class="bi bi-plus-lg" aria-hidden="true"></i>
                <span>Tambah Kategori</span>
            </a>
        </div>
    </div>

    <!-- Flash Messages -->
    <?php if (!empty($_SESSION['flash_success'])): ?>
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center" role="alert">
            <i class="bi bi-check-circle me-2 fs-5"></i>
            <span><?= htmlspecialchars($_SESSION['flash_success'], ENT_QUOTES, 'UTF-8') ?></span>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['flash_success']); ?>
    <?php endif; ?>

    <?php if (!empty($_SESSION['flash_error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center" role="alert">
            <i class="bi bi-exclamation-triangle me-2 fs-5"></i>
            <span><?= htmlspecialchars($_SESSION['flash_error'], ENT_QUOTES, 'UTF-8') ?></span>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['flash_error']); ?>
    <?php endif; ?>

    <!-- Filter Component -->
    <div class="admin-filter mb-4">
        <form method="GET" action="<?= BASE_URL ?>admin/dictionary/categories" id="categoryFilterForm" class="w-100">
            <div class="row g-2 align-items-center">
                
                <div class="col-12 col-md-4">
                    <div class="admin-filter-search">
                        <i class="bi bi-search" aria-hidden="true"></i>
                        <input type="text" name="search" class="form-control-admin" placeholder="Cari nama kategori..." value="<?= $searchVal ?>" autocomplete="off">
                    </div>
                </div>

                <div class="col-6 col-md-3">
                    <select name="status" class="form-select-admin" onchange="this.form.submit()">
                        <option value="">Semua Status</option>
                        <?php foreach (ContentStatus::options() as $val => $lbl): ?>
                            <option value="<?= $val ?>" <?= $selectedStatus === $val ? 'selected' : '' ?>>
                                <?= $lbl ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-6 col-md-5 d-flex gap-2 justify-content-end ms-auto">
                    <select name="sort" class="form-select-admin" onchange="this.form.submit()">
                        <option value="asc" <?= $selectedSort === 'asc' ? 'selected' : '' ?>>Urutan Posisi (1-9)</option>
                        <option value="desc" <?= $selectedSort === 'desc' ? 'selected' : '' ?>>Terbaru ↓</option>
                    </select>

                    <?php if ($hasActiveFilter): ?>
                        <a href="<?= BASE_URL ?>admin/dictionary/categories" class="btn-admin btn-admin-secondary text-nowrap" title="Reset Filter">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    <?php endif; ?>
                </div>

            </div>
        </form>
    </div>

    <!-- Tabel Data Kategori -->
    <div class="admin-card">
        <div class="admin-card-body p-0">
            <?php if (!empty($categories)): ?>
                <div class="table-responsive">
                    <table class="table admin-table align-middle mb-0">
                        <thead>
                            <tr>
                                <th style="width: 70px;" class="text-center">POSISI</th>
                                <th>NAMA KATEGORI</th>
                                <th>TOTAL KOSAKATA</th>
                                <th>STATUS</th>
                                <th class="text-end" style="width: 120px;">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($categories as $index => $cat): 
                                $catId      = (int) $cat['id'];
                                $catName    = htmlspecialchars($cat['name'] ?? '', ENT_QUOTES, 'UTF-8');
                                $desc       = !empty($cat['description']) ? htmlspecialchars($cat['description'], ENT_QUOTES, 'UTF-8') : '- Tidak ada deskripsi -';
                                $totalWords = (int) ($cat['total_words'] ?? 0);
                                $status     = (int) ($cat['status'] ?? ContentStatus::DRAFT);
                                $sortOrder  = (int) ($cat['sort_order'] ?? ($index + 1));
                                $wordsList  = $cat['words_list'] ?? [];
                            ?>
                                <tr>
                                    <!-- 1. Posisi Sort Order -->
                                    <td class="text-center">
                                        <span class="badge bg-primary-subtle text-primary rounded-pill px-2 fs-xs fw-bold">
                                            <?= $sortOrder ?>
                                        </span>
                                    </td>

                                    <!-- 2. Nama Kategori & Deskripsi -->
                                    <td>
                                        <div class="fw-semibold text-dark mb-1">
                                            <i class="bi bi-folder2 text-primary me-1" aria-hidden="true"></i>
                                            <?= $catName ?>
                                        </div>
                                        <span class="text-muted fs-xs d-block text-truncate" style="max-width: 380px;">
                                            <?= $desc ?>
                                        </span>
                                    </td>

                                    <!-- 3. Jumlah Kosakata -->
                                    <td>
                                        <span class="badge bg-light text-dark border px-2 py-1 fs-xs">
                                            <i class="bi bi-book me-1 text-primary"></i><?= $totalWords ?> Kata
                                        </span>
                                    </td>

                                    <!-- 4. Status -->
                                    <td>
                                        <span class="badge-admin <?= ContentStatus::badgeClass($status) ?>">
                                            <i class="bi <?= ContentStatus::icon($status) ?>" aria-hidden="true"></i>
                                            <span><?= ContentStatus::label($status) ?></span>
                                        </span>
                                    </td>

                                    <!-- 5. Action Buttons -->
                                    <td class="text-end">
                                        <div class="btn-action-group justify-content-end">
                                            <!-- Read Detail Trigger -->
                                            <button type="button" 
                                                    class="btn-action btn-action-view" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#viewCatModal<?= $catId ?>"
                                                    title="Lihat Daftar Kata">
                                                <i class="bi bi-eye" aria-hidden="true"></i>
                                            </button>

                                            <!-- Edit -->
                                            <a href="<?= BASE_URL ?>admin/dictionary/categories/<?= $catId ?>/edit" 
                                               class="btn-action btn-action-edit" 
                                               title="Edit Kategori">
                                                <i class="bi bi-pencil" aria-hidden="true"></i>
                                            </a>

                                            <!-- Delete -->
                                            <button type="button" 
                                                    class="btn-action btn-action-delete" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#deleteCatModal<?= $catId ?>"
                                                    title="Hapus Kategori">
                                                <i class="bi bi-trash" aria-hidden="true"></i>
                                            </button>
                                        </div>

                                        <!-- MODAL 1: VIEW DETAIL KATEGORI & DAFTAR KOSAKATA -->
                                        <div class="modal fade text-start" id="viewCatModal<?= $catId ?>" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content border-0 shadow">
                                                    <div class="modal-header border-bottom py-3">
                                                        <h6 class="modal-title fw-bold text-dark d-flex align-items-center mb-0">
                                                            <i class="bi bi-folder2-open text-primary me-2 fs-5"></i>
                                                            <span><?= $catName ?></span>
                                                        </h6>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body p-3">
                                                        <div class="mb-3">
                                                            <div class="text-muted fs-xs mb-1">
                                                                Status: <strong><?= ContentStatus::label($status) ?></strong>
                                                            </div>
                                                            <p class="fs-xs text-dark mb-0 bg-light p-2 rounded"><?= $desc ?></p>
                                                        </div>

                                                        <h6 class="fw-bold fs-xs text-dark mb-2 d-flex justify-content-between align-items-center">
                                                            <span>Daftar Kosakata Dalam Kategori Ini</span>
                                                            <span class="badge bg-primary rounded-pill"><?= count($wordsList) ?></span>
                                                        </h6>

                                                        <?php if (!empty($wordsList)): ?>
                                                            <div class="list-group list-group-flush border rounded-2 max-vh-50 overflow-auto fs-xs">
                                                                <?php foreach ($wordsList as $wItem): ?>
                                                                    <div class="list-group-item d-flex justify-content-between align-items-center py-2 px-3">
                                                                        <div>
                                                                            <span class="fw-bold text-primary me-1">#<?= (int)($wItem['sort_order'] ?? 1) ?></span>
                                                                            <span class="text-dark fw-bold"><?= htmlspecialchars($wItem['japanese'], ENT_QUOTES, 'UTF-8') ?></span>
                                                                            <span class="text-muted ms-1">(<?= htmlspecialchars($wItem['meaning'], ENT_QUOTES, 'UTF-8') ?>)</span>
                                                                        </div>
                                                                        <a href="<?= BASE_URL ?>admin/dictionary/<?= (int)$wItem['id'] ?>/edit" class="btn btn-xs btn-outline-primary py-0 px-2 rounded-1">
                                                                            Edit
                                                                        </a>
                                                                    </div>
                                                                <?php endforeach; ?>
                                                            </div>
                                                        <?php else: ?>
                                                            <div class="text-center py-3 text-muted bg-light rounded-2 border fs-xs">
                                                                Belum ada kosakata yang dibuat di dalam kategori ini.
                                                            </div>
                                                        <?php endif; ?>
                                                    </div>
                                                    <div class="modal-footer py-2 bg-light">
                                                        <button type="button" class="btn-admin btn-admin-secondary text-xs" data-bs-dismiss="modal">Tutup</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- MODAL 2: KONFIRMASI HAPUS KATEGORI -->
                                        <div class="modal fade text-start" id="deleteCatModal<?= $catId ?>" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered modal-sm">
                                                <div class="modal-content border-0 shadow">
                                                    <div class="modal-body p-4 text-center">
                                                        <div class="rounded-circle bg-danger-subtle text-danger mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                                            <i class="bi bi-exclamation-triangle fs-4" aria-hidden="true"></i>
                                                        </div>
                                                        <h6 class="fw-bold text-dark mb-1">Hapus Kategori?</h6>
                                                        <p class="text-muted fs-xs mb-3">
                                                            Kategori <strong>"<?= $catName ?>"</strong> akan dihapus permanen.
                                                        </p>
                                                        <div class="d-flex gap-2">
                                                            <button type="button" class="btn-admin btn-admin-secondary w-100" data-bs-dismiss="modal">
                                                                Batal
                                                            </button>
                                                            <form method="POST" action="<?= BASE_URL ?>admin/dictionary/categories/<?= $catId ?>/delete" class="w-100">
                                                                <button type="submit" class="btn-admin btn-admin-primary bg-danger border-danger w-100">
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
                <div class="admin-empty-state py-5 text-center">
                    <i class="bi bi-folder-x icon fs-1 text-muted d-block mb-3" aria-hidden="true"></i>
                    <h5 class="fw-bold text-dark">Kategori Tidak Ditemukan</h5>
                    <p class="text-muted fs-xs mb-0">Belum ada kategori kamus yang ditambahkan atau sesuaikan pencarian/filter Anda.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>