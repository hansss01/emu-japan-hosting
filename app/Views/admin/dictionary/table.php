<?php
/**
 * View Partial: Dictionary Table
 * File: app/Views/admin/dictionary/partials/table.php
 */

use App\Constants\ContentStatus;
?>

<?php if (!empty($words)): ?>
    <div class="table-responsive">
        <table class="table admin-table align-middle mb-0">
            <thead>
                <tr>
                    <th style="width: 70px;" class="text-center">POSISI</th>
                    <th>JEPANG (KANJI / KANA)</th>
                    <th>ROMAJI & ARTI</th>
                    <th>KATEGORI</th>
                    <th>LEVEL</th>
                    <th>STATUS</th>
                    <th class="text-end" style="width: 120px;">AKSI</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($words as $index => $w): 
                    $wId          = (int) $w['id'];
                    $japanese     = htmlspecialchars($w['japanese'] ?? '', ENT_QUOTES, 'UTF-8');
                    $kana         = htmlspecialchars($w['kana'] ?? '', ENT_QUOTES, 'UTF-8');
                    $romaji       = htmlspecialchars($w['romaji'] ?? '', ENT_QUOTES, 'UTF-8');
                    $meaning      = htmlspecialchars($w['meaning'] ?? '', ENT_QUOTES, 'UTF-8');
                    $categoryName = htmlspecialchars($w['category_name'] ?? 'Umum', ENT_QUOTES, 'UTF-8');
                    $levelName    = htmlspecialchars($w['level_name'] ?? 'All Level', ENT_QUOTES, 'UTF-8');
                    $status       = (int) ($w['status'] ?? ContentStatus::DRAFT);
                    $sortOrder    = (int) ($w['sort_order'] ?? ($index + 1));
                ?>
                    <tr>
                        <!-- 1. Posisi Sort Order -->
                        <td class="text-center">
                            <span class="badge bg-primary-subtle text-primary rounded-pill px-2 fs-xs fw-bold">
                                <?= $sortOrder ?>
                            </span>
                        </td>

                        <!-- 2. Jepang (Kanji & Kana) -->
                        <td>
                            <div class="fw-bold text-dark fs-6 mb-0">
                                <?= $japanese ?>
                            </div>
                            <?php if (!empty($kana)): ?>
                                <span class="text-muted fs-2xs d-block">
                                    <?= $kana ?>
                                </span>
                            <?php endif; ?>
                        </td>

                        <!-- 3. Romaji & Arti -->
                        <td>
                            <div class="fw-semibold text-primary fs-xs mb-0">
                                <?= $romaji ?: '-' ?>
                            </div>
                            <span class="text-muted fs-xs d-block text-truncate" style="max-width: 250px;">
                                <?= $meaning ?>
                            </span>
                        </td>

                        <!-- 4. Kategori -->
                        <td>
                            <span class="badge bg-light text-dark border px-2 py-1 fs-xs">
                                <i class="bi bi-folder2 text-primary me-1"></i><?= $categoryName ?>
                            </span>
                        </td>

                        <!-- 5. Level JLPT -->
                        <td>
                            <span class="badge-admin badge-info">
                                <?= $levelName ?>
                            </span>
                        </td>

                        <!-- 6. Status -->
                        <td>
                            <span class="badge-admin <?= ContentStatus::badgeClass($status) ?>">
                                <i class="bi <?= ContentStatus::icon($status) ?>" aria-hidden="true"></i>
                                <span><?= ContentStatus::label($status) ?></span>
                            </span>
                        </td>

                        <!-- 7. Action Buttons -->
                        <td class="text-end">
                            <div class="btn-action-group justify-content-end">
                                <!-- Read Detail Trigger -->
                                <button type="button" 
                                        class="btn-action btn-action-view" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#viewWordModal<?= $wId ?>"
                                        title="Lihat Detail Kosakata">
                                    <i class="bi bi-eye" aria-hidden="true"></i>
                                </button>

                                <!-- Edit -->
                                <a href="<?= BASE_URL ?>admin/dictionary/<?= $wId ?>/edit" 
                                   class="btn-action btn-action-edit" 
                                   title="Edit Kosakata">
                                    <i class="bi bi-pencil" aria-hidden="true"></i>
                                </a>

                                <!-- Delete -->
                                <button type="button" 
                                        class="btn-action btn-action-delete" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#deleteWordModal<?= $wId ?>"
                                        title="Hapus Kosakata">
                                    <i class="bi bi-trash" aria-hidden="true"></i>
                                </button>
                            </div>

                            <!-- MODAL 1: VIEW DETAIL KOSAKATA -->
                            <div class="modal fade text-start" id="viewWordModal<?= $wId ?>" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content border-0 shadow">
                                        <div class="modal-header border-bottom py-3">
                                            <h6 class="modal-title fw-bold text-dark d-flex align-items-center mb-0">
                                                <i class="bi bi-book text-primary me-2 fs-5"></i>
                                                <span>Detail Kosakata</span>
                                            </h6>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body p-4">
                                            <div class="text-center py-3 bg-light rounded-3 mb-3 border">
                                                <h2 class="fw-bold text-dark mb-1"><?= $japanese ?></h2>
                                                <p class="text-muted fs-sm mb-1"><?= $kana ?></p>
                                                <span class="badge bg-primary text-white rounded-pill px-3 py-1"><?= $romaji ?></span>
                                            </div>

                                            <table class="table table-sm table-borderless fs-xs mb-0">
                                                <tr>
                                                    <td class="text-muted" style="width: 100px;">Arti / Meaning:</td>
                                                    <td class="fw-semibold text-dark"><?= $meaning ?></td>
                                                </tr>
                                                <tr>
                                                    <td class="text-muted">Kategori:</td>
                                                    <td><span class="badge bg-light text-dark border"><?= $categoryName ?></span></td>
                                                </tr>
                                                <tr>
                                                    <td class="text-muted">Level JLPT:</td>
                                                    <td><span class="badge-admin badge-info"><?= $levelName ?></span></td>
                                                </tr>
                                                <tr>
                                                    <td class="text-muted">Status:</td>
                                                    <td>
                                                        <span class="badge-admin <?= ContentStatus::badgeClass($status) ?>">
                                                            <?= ContentStatus::label($status) ?>
                                                        </span>
                                                    </td>
                                                </tr>
                                            </table>
                                        </div>
                                        <div class="modal-footer py-2 bg-light">
                                            <button type="button" class="btn-admin btn-admin-secondary text-xs" data-bs-dismiss="modal">Tutup</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- MODAL 2: KONFIRMASI HAPUS KOSAKATA -->
                            <div class="modal fade text-start" id="deleteWordModal<?= $wId ?>" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-sm">
                                    <div class="modal-content border-0 shadow">
                                        <div class="modal-body p-4 text-center">
                                            <div class="rounded-circle bg-danger-subtle text-danger mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                                <i class="bi bi-exclamation-triangle fs-4" aria-hidden="true"></i>
                                            </div>
                                            <h6 class="fw-bold text-dark mb-1">Hapus Kosakata?</h6>
                                            <p class="text-muted fs-xs mb-3">
                                                Kosakata <strong>"<?= $japanese ?>"</strong> akan dihapus permanen.
                                            </p>
                                            <div class="d-flex gap-2">
                                                <button type="button" class="btn-admin btn-admin-secondary w-100" data-bs-dismiss="modal">
                                                    Batal
                                                </button>
                                                <form method="POST" action="<?= BASE_URL ?>admin/dictionary/<?= $wId ?>/delete" class="w-100">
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
        <i class="bi bi-book icon fs-1 text-muted d-block mb-3" aria-hidden="true"></i>
        <h5 class="fw-bold text-dark">Kosakata Tidak Ditemukan</h5>
        <p class="text-muted fs-xs mb-0">Belum ada kosakata yang ditambahkan atau sesuaikan pencarian/filter Anda.</p>
    </div>
<?php endif; ?>