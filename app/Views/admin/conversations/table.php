<?php
/**
 * View Partial: Conversations Table - EMU Japan
 * File: app/Views/admin/conversations/table.php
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
                    <th>JUDUL PERCAKAPAN / DESKRIPSI</th>
                    <th>KATEGORI</th>
                    <th>STATUS</th>
                    <th class="text-end" style="width: 120px;">AKSI</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($listItems as $index => $c): 
                    $cId          = (int) $c['id'];
                    $title        = htmlspecialchars($c['title'] ?? '', ENT_QUOTES, 'UTF-8');
                    $description  = !empty($c['description']) ? htmlspecialchars($c['description'], ENT_QUOTES, 'UTF-8') : '- Tidak ada deskripsi -';
                    $categoryName = htmlspecialchars($c['category_name'] ?? 'Umum', ENT_QUOTES, 'UTF-8');
                    $levelName    = htmlspecialchars($c['level_name'] ?? 'All Level', ENT_QUOTES, 'UTF-8');
                    $status       = (int) ($c['status'] ?? ContentStatus::DRAFT);
                    $sortOrder    = (int) ($c['sort_order'] ?? ($index + 1));
                    $totalLines   = (int) ($c['total_lines'] ?? 0);
                    $lines        = $c['lines'] ?? [];
                ?>
                    <tr>
                        <!-- 1. No / Sort Order -->
                        <td class="text-center">
                            <span class="badge bg-primary-subtle text-primary rounded-pill px-2 fs-xs fw-bold">
                                <?= $sortOrder ?>
                            </span>
                        </td>

                        <!-- 2. Judul Percakapan & Deskripsi -->
                        <td>
                            <div class="fw-bold text-dark fs-6 mb-0">
                                <?= $title ?>
                            </div>
                            <span class="text-muted fs-xs d-block text-truncate" style="max-width: 380px;">
                                <?= $description ?>
                            </span>
                        </td>

                        <!-- 3. Kategori & Level -->
                        <td>
                            <div class="d-flex flex-column gap-1 align-items-start">
                                <span class="badge bg-light text-dark border px-2 py-1 fs-xs">
                                    <i class="bi bi-folder2 text-primary me-1"></i><?= $categoryName ?>
                                </span>
                                <span class="badge-admin badge-info">
                                    <?= $levelName ?>
                                </span>
                            </div>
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
                                        data-bs-target="#viewConvModal<?= $cId ?>"
                                        title="Lihat Detail Percakapan">
                                    <i class="bi bi-eye" aria-hidden="true"></i>
                                </button>

                                <!-- Edit -->
                                <a href="<?= BASE_URL ?>admin/conversations/<?= $cId ?>/edit" 
                                   class="btn-action btn-action-edit" 
                                   title="Edit Percakapan">
                                    <i class="bi bi-pencil" aria-hidden="true"></i>
                                </a>

                                <!-- Delete -->
                                <button type="button" 
                                        class="btn-action btn-action-delete" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#deleteConvModal<?= $cId ?>"
                                        title="Hapus Percakapan">
                                    <i class="bi bi-trash" aria-hidden="true"></i>
                                </button>
                            </div>

                            <!-- MODAL 1: VIEW DETAIL PERCAKAPAN (DIALOG LINES) -->
                            <div class="modal fade text-start" id="viewConvModal<?= $cId ?>" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-lg">
                                    <div class="modal-content border-0 shadow">
                                        <div class="modal-header border-bottom py-3">
                                            <h6 class="modal-title fw-bold text-dark d-flex align-items-center mb-0">
                                                <i class="bi bi-chat-dots text-primary me-2 fs-5"></i>
                                                <span><?= $title ?></span>
                                            </h6>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body p-4">
                                            <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                                                <span class="badge-admin <?= ContentStatus::badgeClass($status) ?>">
                                                    <?= ContentStatus::label($status) ?>
                                                </span>
                                                <span class="text-muted fs-xs">Estimasi: <strong><?= (int)($c['estimated_minutes'] ?? 5) ?> Menit</strong></span>
                                            </div>

                                            <p class="fs-xs text-dark bg-light p-2.5 rounded border mb-3"><?= $description ?></p>

                                            <h6 class="fw-bold fs-xs text-dark mb-2">Baris Dialog Percakapan (<?= count($lines) ?>)</h6>
                                            <?php if (!empty($lines)): ?>
                                                <div class="list-group list-group-flush border rounded-2 max-vh-50 overflow-auto fs-xs">
                                                    <?php foreach ($lines as $line): ?>
                                                        <div class="list-group-item py-2.5 px-3">
                                                            <div class="d-flex align-items-center gap-2 mb-1">
                                                                <span class="badge bg-primary px-2 py-0.5 rounded-1 fs-2xs"><?= htmlspecialchars($line['speaker'] ?? 'Penutur', ENT_QUOTES, 'UTF-8') ?></span>
                                                            </div>
                                                            <div class="fw-bold text-dark fs-6"><?= htmlspecialchars($line['japanese'], ENT_QUOTES, 'UTF-8') ?></div>
                                                            <div class="text-muted fs-2xs"><?= htmlspecialchars($line['kana'], ENT_QUOTES, 'UTF-8') ?> (<?= htmlspecialchars($line['romaji'], ENT_QUOTES, 'UTF-8') ?>)</div>
                                                            <div class="text-primary fs-xs mt-1"><?= htmlspecialchars($line['indonesia'], ENT_QUOTES, 'UTF-8') ?></div>
                                                        </div>
                                                    <?php endforeach; ?>
                                                </div>
                                            <?php else: ?>
                                                <div class="text-center py-3 text-muted bg-light rounded-2 border fs-xs">
                                                    Belum ada baris dialog pada percakapan ini.
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="modal-footer py-2 bg-light">
                                            <button type="button" class="btn-admin btn-admin-secondary text-xs" data-bs-dismiss="modal">Tutup</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- MODAL 2: KONFIRMASI HAPUS PERCAKAPAN -->
                            <div class="modal fade text-start" id="deleteConvModal<?= $cId ?>" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-sm">
                                    <div class="modal-content border-0 shadow">
                                        <div class="modal-body p-4 text-center">
                                            <div class="rounded-circle bg-danger-subtle text-danger mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                                <i class="bi bi-exclamation-triangle fs-4" aria-hidden="true"></i>
                                            </div>
                                            <h6 class="fw-bold text-dark mb-1">Hapus Percakapan?</h6>
                                            <p class="text-muted fs-xs mb-3">
                                                Percakapan <strong>"<?= $title ?>"</strong> beserta seluruh dialognya akan dihapus permanen.
                                            </p>
                                            <div class="d-flex gap-2">
                                                <button type="button" class="btn-admin btn-admin-secondary w-100" data-bs-dismiss="modal">
                                                    Batal
                                                </button>
                                                <form method="POST" action="<?= BASE_URL ?>admin/conversations/<?= $cId ?>/delete" class="w-100">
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
        <i class="bi bi-chat-dots icon fs-1 text-muted d-block mb-3" aria-hidden="true"></i>
        <h5 class="fw-bold text-dark">Percakapan Tidak Ditemukan</h5>
        <p class="text-muted fs-xs mb-0">Belum ada percakapan yang ditambahkan atau sesuaikan pencarian/filter Anda.</p>
    </div>
<?php endif; ?>