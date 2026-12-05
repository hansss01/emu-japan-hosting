<?php
/**
 * Sub-view: Materials Table Component - EMU Japan
 * File: app/Views/admin/materials/material-table.php
 *
 * @var array $materials   Daftar data materi dari MaterialsModel
 * @var array $pagination  Metadata paginasi (current_page, per_page, total_rows, total_pages)
 */

use App\Constants\ContentStatus;

$currentPage = (int) ($pagination['current_page'] ?? 1);
$perPage     = (int) ($pagination['per_page'] ?? 10);
?>

<div class="admin-table-container mb-3" id="materialsTableContainer">
    <?php if (!empty($materials)): ?>
        <div class="table-responsive">
            <table class="admin-table align-middle">
                <thead>
                    <tr>
                        <th style="width: 60px;" class="text-center">NO</th>
                        <th>JUDUL MATERI</th>
                        <th style="width: 160px;">KATEGORI</th>
                        <th style="width: 100px;" class="text-center">LEVEL</th>
                        <th style="width: 120px;" class="text-center">STATUS</th>
                        <th style="width: 140px;">DIUBAH</th>
                        <th class="text-end" style="width: 150px;">AKSI</th>
                    </tr>
                </thead>
                <tbody id="materialsTableBody">
                    <?php foreach ($materials as $index => $m): 
                        $mId          = (int) $m['id'];
                        $rowNum       = ($currentPage - 1) * $perPage + $index + 1;
                        $title        = htmlspecialchars($m['title'] ?? '', ENT_QUOTES, 'UTF-8');
                        $desc         = htmlspecialchars($m['description'] ?? 'Belum ada deskripsi singkat.', ENT_QUOTES, 'UTF-8');
                        $categoryName = htmlspecialchars($m['category_name'] ?? 'Unassigned', ENT_QUOTES, 'UTF-8');
                        $levelName    = htmlspecialchars($m['level_name'] ?? '-', ENT_QUOTES, 'UTF-8');
                        $status       = (int) ($m['status'] ?? ContentStatus::DRAFT);
                        $updatedAt    = !empty($m['updated_at']) ? date('d M Y, H:i', strtotime($m['updated_at'])) : '-';
                    ?>
                        <tr>
                            <!-- 1. Nomor Urut -->
                            <td class="text-center">
                                <span class="fw-bold text-secondary fs-xs">
                                    <?= $rowNum ?>
                                </span>
                            </td>

                            <!-- 2. Judul & Deskripsi Ringkas -->
                            <td>
                                <a href="<?= BASE_URL ?>admin/materials/<?= $mId ?>/show" class="fw-bold text-dark fs-sm text-decoration-none d-block mb-1">
                                    <?= $title ?>
                                </a>
                                <p class="text-muted fs-xs mb-0 text-truncate" style="max-width: 380px;" title="<?= $desc ?>">
                                    <?= $desc ?>
                                </p>
                            </td>

                            <!-- 3. Kategori -->
                            <td>
                                <span class="badge bg-light text-dark border px-2 py-1 fs-xs fw-medium">
                                    <?= $categoryName ?>
                                </span>
                            </td>

                            <!-- 4. Level -->
                            <td class="text-center">
                                <span class="badge bg-primary-subtle text-primary rounded-pill px-2 fs-xs fw-semibold">
                                    <?= $levelName ?>
                                </span>
                            </td>

                            <!-- 5. Status Konten -->
                            <td class="text-center">
                                <span class="badge-admin <?= ContentStatus::badgeClass($status) ?>">
                                    <i class="bi <?= ContentStatus::icon($status) ?>" aria-hidden="true"></i>
                                    <span><?= ContentStatus::label($status) ?></span>
                                </span>
                            </td>

                            <!-- 6. Waktu Diubah -->
                            <td class="text-muted fs-xs"><?= $updatedAt ?></td>

                            <!-- 7. Tombol Aksi -->
                            <td class="text-end">
                                <div class="btn-action-group justify-content-end gap-1">
                                    <!-- Detail / Preview -->
                                    <a href="<?= BASE_URL ?>admin/materials/<?= $mId ?>/show" 
                                       class="btn-action btn-action-view" 
                                       title="Preview Materi">
                                        <i class="bi bi-eye" aria-hidden="true"></i>
                                    </a>

                                    <!-- Edit -->
                                    <a href="<?= BASE_URL ?>admin/materials/<?= $mId ?>/edit" 
                                       class="btn-action btn-action-edit" 
                                       title="Edit Materi">
                                        <i class="bi bi-pencil" aria-hidden="true"></i>
                                    </a>

                                    <!-- Delete Trigger -->
                                    <button type="button" 
                                            class="btn-action btn-action-delete" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#deleteMaterialModal<?= $mId ?>"
                                            title="Hapus Materi">
                                        <i class="bi bi-trash" aria-hidden="true"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- MODAL DELETE MATERI -->
        <?php foreach ($materials as $m): 
            $mId   = (int) $m['id'];
            $title = htmlspecialchars($m['title'] ?? '', ENT_QUOTES, 'UTF-8');
        ?>
            <div class="modal fade text-start" id="deleteMaterialModal<?= $mId ?>" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-sm">
                    <div class="modal-content border-0 shadow">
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
        <?php endforeach; ?>

    <?php else: ?>
        <div class="admin-empty-state py-5 text-center">
            <i class="bi bi-journal-x icon fs-1 text-muted d-block mb-3" aria-hidden="true"></i>
            <h5 class="fw-bold text-dark">Materi Tidak Ditemukan</h5>
            <p class="text-muted fs-xs mb-0">Coba ubah kata kunci pencarian atau sesuaikan filter level dan kategori yang digunakan.</p>
        </div>
    <?php endif; ?>
</div>