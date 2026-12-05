<?php
/**
 * View Partial: How-To Table - EMU Japan
 * File: app/Views/admin/howto/table.php
 */

use App\Constants\ContentStatus;

$listItems = $items ?? [];
?>

<?php if (!empty($listItems)): ?>
    <div class="table-responsive">
        <table class="table admin-table align-middle mb-0">
            <thead>
                <tr>
                    <th style="width: 70px;" class="text-center">NO</th>
                    <th>JUDUL PANDUAN</th>
                    <th>DESKRIPSI</th>
                    <th>STATUS</th>
                    <th class="text-end" style="width: 120px;">AKSI</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($listItems as $index => $h): 
                    $hId         = (int) $h['id'];
                    $title       = htmlspecialchars($h['title'] ?? '', ENT_QUOTES, 'UTF-8');
                    $slug        = htmlspecialchars($h['slug'] ?? '', ENT_QUOTES, 'UTF-8');
                    $description = !empty($h['description']) ? htmlspecialchars($h['description'], ENT_QUOTES, 'UTF-8') : '- Tidak ada deskripsi -';
                    $status      = (int) ($h['status'] ?? ContentStatus::DRAFT);
                    $sortOrder   = (int) ($h['sort_order'] ?? ($index + 1));
                ?>
                    <tr>
                        <!-- 1. No / Sort Order -->
                        <td class="text-center">
                            <span class="badge bg-primary-subtle text-primary rounded-pill px-2 fs-xs fw-bold">
                                <?= $sortOrder ?>
                            </span>
                        </td>

                        <!-- 2. Judul Panduan -->
                        <td>
                            <div class="fw-bold text-dark fs-6 mb-0">
                                <?= $title ?>
                            </div>
                        </td>

                        <!-- 3. Deskripsi -->
                        <td>
                            <span class="text-muted fs-xs d-block text-truncate" style="max-width: 380px;">
                                <?= $description ?>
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
                                <!-- Read Detail Modal -->
                                <button type="button" 
                                        class="btn-action btn-action-view" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#viewHowToModal<?= $hId ?>"
                                        title="Lihat Detail Panduan">
                                    <i class="bi bi-eye" aria-hidden="true"></i>
                                </button>

                                <!-- Edit -->
                                <a href="<?= BASE_URL ?>admin/howto/<?= $hId ?>/edit" 
                                   class="btn-action btn-action-edit" 
                                   title="Edit Panduan">
                                    <i class="bi bi-pencil" aria-hidden="true"></i>
                                </a>

                                <!-- Delete -->
                                <button type="button" 
                                        class="btn-action btn-action-delete" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#deleteHowToModal<?= $hId ?>"
                                        title="Hapus Panduan">
                                    <i class="bi bi-trash" aria-hidden="true"></i>
                                </button>
                            </div>

                            <!-- MODAL 1: VIEW DETAIL PANDUAN -->
                            <div class="modal fade text-start" id="viewHowToModal<?= $hId ?>" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-lg">
                                    <div class="modal-content border-0 shadow">
                                        <div class="modal-header border-bottom py-3">
                                            <h6 class="modal-title fw-bold text-dark d-flex align-items-center mb-0">
                                                <i class="bi bi-compass text-primary me-2 fs-5"></i>
                                                <span><?= $title ?></span>
                                            </h6>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body p-4">
                                            <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                                                <span class="badge-admin <?= ContentStatus::badgeClass($status) ?>">
                                                    <?= ContentStatus::label($status) ?>
                                                </span>
                                            </div>

                                            <div class="mb-3">
                                                <label class="fw-bold fs-xs text-muted mb-1">DESKRIPSI:</label>
                                                <p class="fs-xs text-dark bg-light p-2.5 rounded border mb-0"><?= $description ?></p>
                                            </div>

                                            <div>
                                                <label class="fw-bold fs-xs text-muted mb-2">KONTEN ISI PANDUAN:</label>
                                                <div class="p-3 bg-white rounded border max-vh-50 overflow-auto fs-xs text-dark" style="line-height: 1.6;">
                                                    <?= $h['content'] ?? '<em>- Tidak ada konten -</em>' ?>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer py-2 bg-light">
                                            <button type="button" class="btn-admin btn-admin-secondary text-xs" data-bs-dismiss="modal">Tutup</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- MODAL 2: KONFIRMASI HAPUS PANDUAN -->
                            <div class="modal fade text-start" id="deleteHowToModal<?= $hId ?>" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-sm">
                                    <div class="modal-content border-0 shadow">
                                        <div class="modal-body p-4 text-center">
                                            <div class="rounded-circle bg-danger-subtle text-danger mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                                <i class="bi bi-exclamation-triangle fs-4" aria-hidden="true"></i>
                                            </div>
                                            <h6 class="fw-bold text-dark mb-1">Hapus Panduan?</h6>
                                            <p class="text-muted fs-xs mb-3">
                                                Panduan <strong>"<?= $title ?>"</strong> akan dihapus permanen.
                                            </p>
                                            <div class="d-flex gap-2">
                                                <button type="button" class="btn-admin btn-admin-secondary w-100" data-bs-dismiss="modal">
                                                    Batal
                                                </button>
                                                <form method="POST" action="<?= BASE_URL ?>admin/howto/<?= $hId ?>/delete" class="w-100">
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
        <i class="bi bi-compass icon fs-1 text-muted d-block mb-3" aria-hidden="true"></i>
        <h5 class="fw-bold text-dark">Panduan Tidak Ditemukan</h5>
        <p class="text-muted fs-xs mb-0">Belum ada panduan pembelajaran yang ditambahkan atau sesuaikan pencarian/filter Anda.</p>
    </div>
<?php endif; ?>