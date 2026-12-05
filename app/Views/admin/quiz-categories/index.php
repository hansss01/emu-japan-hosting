<?php
/**
 * View: Quiz Categories Management - EMU Japan
 * File: app/Views/admin/quiz-categories/index.php
 *
 * @var array $categories Daftar kategori kuis
 * @var array $pagination Metadata paginasi
 * @var array $filters    Filter aktif
 */

use App\Constants\ContentStatus;

$searchVal       = htmlspecialchars($filters['search'] ?? '', ENT_QUOTES, 'UTF-8');
$selectedStatus  = isset($filters['status']) && $filters['status'] !== '' ? (int)$filters['status'] : '';
$selectedSort    = strtolower($filters['sort'] ?? 'asc');

$hasActiveFilter = !empty($searchVal) || $selectedStatus !== '' || $selectedSort !== 'asc';
$currentPage     = (int) ($pagination['current_page'] ?? 1);
$perPage         = (int) ($pagination['per_page'] ?? 10);
?>

<div class="quizzes-container">
    <!-- Header Halaman -->
    <?php include __DIR__ . '/partials/_header.php'; ?>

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
    <?php include __DIR__ . '/partials/_filters.php'; ?>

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
                                <th>TOTAL KUIS</th>
                                <th>STATUS</th>
                                <th class="text-end" style="width: 120px;">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($categories as $index => $cat): 
                                $catId        = (int) $cat['id'];
                                $catName      = htmlspecialchars($cat['name'] ?? '', ENT_QUOTES, 'UTF-8');
                                $desc         = !empty($cat['description']) ? htmlspecialchars($cat['description'], ENT_QUOTES, 'UTF-8') : '- Tidak ada deskripsi -';
                                $totalQuizzes = (int) ($cat['total_quizzes'] ?? 0);
                                $status       = (int) ($cat['status'] ?? ContentStatus::DRAFT);
                                $sortOrder    = (int) ($cat['sort_order'] ?? ($index + 1));
                                $quizzesList  = $cat['quizzes_list'] ?? [];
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
        <?= $catName ?>
    </div>
    <span class="text-muted fs-xs d-block text-truncate" style="max-width: 380px;">
        <?= $desc ?>
    </span>
</td>

                                    <!-- 3. Jumlah Kuis -->
                                    <td>
                                        <span class="badge bg-light text-dark border px-2 py-1 fs-xs">
                                            <i class="bi bi-patch-question me-1 text-primary"></i><?= $totalQuizzes ?> Kuis
                                        </span>
                                    </td>

                                    <!-- 4. Status -->
                                    <td>
                                        <span class="badge-admin <?= ContentStatus::badgeClass($status) ?>">
                                            <i class="bi <?= ContentStatus::icon($status) ?>" aria-hidden="true"></i>
                                            <span><?= ContentStatus::label($status) ?></span>
                                        </span>
                                    </td>

                                    <!-- 5. Action Buttons & Modals -->
<td class="text-end">
    <div class="btn-action-group justify-content-end">
        <!-- Shortcut: Tambah Kuis Langsung ke Kategori Ini -->
        <a href="<?= BASE_URL ?>admin/quizzes/create?category_id=<?= $catId ?>" 
           class="btn-action btn-action-add" 
           title="Tambah Kuis ke Kategori Ini">
            <i class="bi bi-plus-circle" aria-hidden="true"></i>
        </a>

        <!-- Read Detail Trigger (Modal Daftar Kuis) -->
        <button type="button" 
                class="btn-action btn-action-view" 
                data-bs-toggle="modal" 
                data-bs-target="#viewCatModal<?= $catId ?>"
                title="Lihat Daftar Kuis">
            <i class="bi bi-eye" aria-hidden="true"></i>
        </button>

        <!-- Edit Kategori -->
        <a href="<?= BASE_URL ?>admin/quiz-categories/<?= $catId ?>/edit" 
           class="btn-action btn-action-edit" 
           title="Edit Kategori">
            <i class="bi bi-pencil" aria-hidden="true"></i>
        </a>

        <!-- Delete Kategori -->
        <button type="button" 
                class="btn-action btn-action-delete" 
                data-bs-toggle="modal" 
                data-bs-target="#deleteCatModal<?= $catId ?>"
                title="Hapus Kategori">
            <i class="bi bi-trash" aria-hidden="true"></i>
        </button>
    </div>

    <!-- Load Modals via Partials -->
    <?php include __DIR__ . '/partials/_view_modal.php'; ?>
    <?php include __DIR__ . '/partials/_delete_modal.php'; ?>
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
                    <p class="text-muted fs-xs mb-0">Belum ada kategori kuis yang ditambahkan atau sesuaikan pencarian/filter Anda.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>