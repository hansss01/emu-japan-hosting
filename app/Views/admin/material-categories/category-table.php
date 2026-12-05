<?php
/**
 * Sub-view: Material Categories Table - EMU Japan
 * File: app/Views/admin/material-categories/category-table.php
 *
 * @var array $categories  Daftar data kategori dari MaterialCategoriesModel
 * @var array $pagination  Metadata paginasi (current_page, per_page, total_rows, total_pages)
 */

use App\Constants\ContentStatus;

$currentPage = (int) ($pagination['current_page'] ?? 1);
$perPage     = (int) ($pagination['per_page'] ?? 10);
?>

<div class="admin-table-container mb-3" id="categoryTableContainer">
    <?php if (!empty($categories)): ?>
        <div class="table-responsive">
            <table class="admin-table align-middle">
                <thead>
                    <tr>
                        <th style="width: 60px;" class="text-center">NO</th>
                        <th>KATEGORI</th>
                        <th style="width: 150px;" class="text-center">JUMLAH MATERI</th>
                        <th style="width: 130px;" class="text-center">STATUS</th>
                        <th class="text-end" style="width: 180px;">AKSI</th>
                    </tr>
                </thead>
                <tbody id="categoryTableBody">
                    <?php foreach ($categories as $index => $cat): 
                        $catId         = (int) $cat['id'];
                        $rowNum        = ($currentPage - 1) * $perPage + $index + 1;
                        $catName       = htmlspecialchars($cat['name'] ?? '', ENT_QUOTES, 'UTF-8');
                        $desc          = htmlspecialchars($cat['description'] ?? 'Belum ada deskripsi singkat.', ENT_QUOTES, 'UTF-8');
                        $status        = (int) ($cat['status'] ?? ContentStatus::DRAFT);
                        $totalMat      = (int) ($cat['total_materials'] ?? 0);
                        $materialsList = $cat['materials_list'] ?? [];
                    ?>
                        <tr>
                            <!-- 1. Nomor Urut -->
                            <td class="text-center">
                                <span class="fw-bold text-secondary fs-xs">
                                    <?= $rowNum ?>
                                </span>
                            </td>

                            <!-- 2. Nama & Deskripsi Kategori -->
                            <td>
                                <div class="fw-bold text-dark fs-sm mb-1">
                                    <?= $catName ?>
                                </div>
                                <p class="text-muted fs-xs mb-0 text-truncate" style="max-width: 450px;" title="<?= $desc ?>">
                                    <?= $desc ?>
                                </p>
                            </td>

                            <!-- 3. Jumlah Materi -->
                            <td class="text-center">
                                <span class="badge bg-light text-dark border px-2 py-1 fs-xs fw-medium">
                                    <i class="bi bi-journal-text me-1 text-emu-red"></i><?= $totalMat ?> Materi
                                </span>
                            </td>

                            <!-- 4. Status -->
                            <td class="text-center">
                                <span class="badge-admin <?= ContentStatus::badgeClass($status) ?>">
                                    <i class="bi <?= ContentStatus::icon($status) ?>" aria-hidden="true"></i>
                                    <span><?= ContentStatus::label($status) ?></span>
                                </span>
                            </td>

                            <!-- 5. Tombol Aksi -->
                            <td class="text-end">
                                <div class="btn-action-group justify-content-end gap-1">
                                    <!-- Tambah Materi ke Kategori Ini -->
                                    <a href="<?= BASE_URL ?>admin/materials/create?category_id=<?= $catId ?>" 
                                       class="btn-action text-success border-success-subtle" 
                                       title="Tambah Materi ke Kategori Ini">
                                        <i class="bi bi-plus-circle-fill" aria-hidden="true"></i>
                                    </a>

                                    <!-- Lihat Detail & Daftar Materi -->
                                    <button type="button" 
                                            class="btn-action btn-action-view" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#viewCatModal<?= $catId ?>"
                                            title="Lihat Daftar Materi">
                                        <i class="bi bi-eye" aria-hidden="true"></i>
                                    </button>

                                    <!-- Edit Kategori -->
                                    <a href="<?= BASE_URL ?>admin/materials/categories/<?= $catId ?>/edit" 
                                       class="btn-action btn-action-edit" 
                                       title="Edit Kategori">
                                        <i class="bi bi-pencil" aria-hidden="true"></i>
                                    </a>

                                    <!-- Hapus Kategori -->
                                    <button type="button" 
                                            class="btn-action btn-action-delete" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#deleteCatModal<?= $catId ?>"
                                            title="Hapus Kategori">
                                        <i class="bi bi-trash" aria-hidden="true"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- MODAL LIST & DELETE -->
        <?php foreach ($categories as $cat): 
            $catId         = (int) $cat['id'];
            $catName       = htmlspecialchars($cat['name'] ?? '', ENT_QUOTES, 'UTF-8');
            $desc          = htmlspecialchars($cat['description'] ?? 'Belum ada deskripsi singkat.', ENT_QUOTES, 'UTF-8');
            $status        = (int) ($cat['status'] ?? ContentStatus::DRAFT);
            $materialsList = $cat['materials_list'] ?? [];
        ?>
            <!-- MODAL 1: VIEW DETAIL KATEGORI & DAFTAR MATERI -->
            <div class="modal fade text-start" id="viewCatModal<?= $catId ?>" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 shadow-sm rounded-3">
                        <div class="modal-header border-bottom py-3">
                            <h6 class="modal-title fw-bold text-dark d-flex align-items-center mb-0">
                                <i class="bi bi-folder2-open text-emu-red me-2 fs-5"></i>
                                <span><?= $catName ?></span>
                            </h6>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-3">
                            <div class="mb-3">
                                <div class="text-muted fs-xs mb-1">Status: <strong><?= ContentStatus::label($status) ?></strong></div>
                                <p class="fs-xs text-dark mb-0 bg-light p-2 rounded-2 border"><?= $desc ?></p>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h6 class="fw-bold fs-xs text-dark mb-0">Daftar Materi Pembelajaran</h6>
                                <span class="badge bg-emu-red-subtle text-emu-red rounded-pill px-2"><?= count($materialsList) ?></span>
                            </div>

                            <?php if (!empty($materialsList)): ?>
                                <div class="list-group list-group-flush border rounded-2 max-vh-50 overflow-auto fs-xs">
                                    <?php foreach ($materialsList as $mItem): ?>
                                        <div class="list-group-item d-flex justify-content-between align-items-center py-2 px-3">
                                            <div>
                                                <span class="fw-bold text-emu-red me-1">#<?= (int)$mItem['sort_order'] ?></span>
                                                <span class="text-dark fw-medium"><?= htmlspecialchars($mItem['title'], ENT_QUOTES, 'UTF-8') ?></span>
                                            </div>
                                            <a href="<?= BASE_URL ?>admin/materials/<?= (int)$mItem['id'] ?>/show" class="btn btn-xs btn-admin-secondary py-0 px-2 rounded-1">
                                                Pratinjau
                                            </a>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <div class="text-center py-3 text-muted bg-light rounded-2 border fs-xs">
                                    Belum ada materi pembelajaran di dalam kategori ini.
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="modal-footer py-2 bg-light">
                            <button type="button" class="btn-admin btn-admin-secondary fs-xs" data-bs-dismiss="modal">Tutup</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- MODAL 2: KONFIRMASI HAPUS KATEGORI -->
            <div class="modal fade text-start" id="deleteCatModal<?= $catId ?>" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-sm">
                    <div class="modal-content border-0 shadow-sm rounded-3">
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
                                <form method="POST" action="<?= BASE_URL ?>admin/materials/categories/<?= $catId ?>/delete" class="w-100">
                                    <button type="submit" class="btn-admin btn-admin-primary bg-danger border-danger w-100">
                                        Ya, Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>

    <?php else: ?>
        <div class="admin-empty-state py-5 text-center">
            <i class="bi bi-folder-x icon fs-1 text-muted d-block mb-3" aria-hidden="true"></i>
            <h5 class="fw-bold text-dark">Kategori Tidak Ditemukan</h5>
            <p class="text-muted fs-xs mb-0">Belum ada kategori materi yang ditambahkan atau sesuaikan pencarian/filter Anda.</p>
        </div>
    <?php endif; ?>
</div>