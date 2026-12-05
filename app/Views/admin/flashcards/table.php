<?php
/**
 * View Partial: Flashcards Table - EMU Japan
 * File: app/Views/admin/flashcards/table.php
 */

use App\Constants\ContentStatus;
?>

<?php if (!empty($cards)): ?>
    <div class="table-responsive">
        <table class="table admin-table align-middle mb-0">
            <thead>
                <tr>
                    <th style="width: 70px;" class="text-center">POSISI</th>
                    <th>KANJI & FURIGANA</th>
                    <th>ARTI & BACAAN (ON/KUN)</th>
                    <th>CONTOH</th>
                    <th>LEVEL</th>
                    <th>STATUS</th>
                    <th class="text-end" style="width: 120px;">AKSI</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cards as $index => $c): 
                    $cId           = (int) $c['id'];
                    $kanji         = htmlspecialchars($c['kanji'] ?? '', ENT_QUOTES, 'UTF-8');
                    $meaning       = htmlspecialchars($c['meaning'] ?? '', ENT_QUOTES, 'UTF-8');
                    $hiragana      = htmlspecialchars($c['hiragana'] ?? '', ENT_QUOTES, 'UTF-8');
                    $onyomi        = htmlspecialchars($c['onyomi'] ?? '-', ENT_QUOTES, 'UTF-8');
                    $kunyomi       = htmlspecialchars($c['kunyomi'] ?? '-', ENT_QUOTES, 'UTF-8');
                    $levelName     = htmlspecialchars($c['level_name'] ?? 'All Level', ENT_QUOTES, 'UTF-8');
                    $status        = (int) ($c['status'] ?? ContentStatus::DRAFT);
                    $sortOrder     = (int) ($c['sort_order'] ?? ($index + 1));
                    $totalExamples = (int) ($c['total_examples'] ?? 0);
                    $examples      = $c['examples'] ?? [];
                ?>
                    <tr>
                        <!-- 1. Posisi Sort Order -->
                        <td class="text-center">
                            <span class="badge bg-primary-subtle text-primary rounded-pill px-2 fs-xs fw-bold">
                                <?= $sortOrder ?>
                            </span>
                        </td>

                        <!-- 2. Kanji & Furigana -->
                        <td>
                            <div class="fw-bold text-dark fs-5 mb-0">
                                <?= $kanji ?>
                            </div>
                            <?php if (!empty($hiragana)): ?>
                                <span class="text-muted fs-2xs d-block">
                                    <?= $hiragana ?>
                                </span>
                            <?php endif; ?>
                        </td>

                        <!-- 3. Arti & Bacaan Onyomi/Kunyomi -->
                        <td>
                            <div class="fw-semibold text-dark fs-xs mb-1">
                                <?= $meaning ?>
                            </div>
                            <div class="d-flex gap-1 flex-wrap fs-2xs">
                                <span class="badge bg-light text-dark border">On: <?= $onyomi ?></span>
                                <span class="badge bg-light text-dark border">Kun: <?= $kunyomi ?></span>
                            </div>
                        </td>

                        <!-- 4. Jumlah Contoh Kalimat -->
                        <td>
                            <span class="badge bg-light text-dark border px-2 py-1 fs-xs">
                                <i class="bi bi-chat-quote me-1 text-primary"></i><?= $totalExamples ?> Kalimat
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
                                        data-bs-target="#viewCardModal<?= $cId ?>"
                                        title="Lihat Detail Flashcard">
                                    <i class="bi bi-eye" aria-hidden="true"></i>
                                </button>

                                <!-- Edit -->
                                <a href="<?= BASE_URL ?>admin/flashcards/<?= $cId ?>/edit" 
                                   class="btn-action btn-action-edit" 
                                   title="Edit Flashcard">
                                    <i class="bi bi-pencil" aria-hidden="true"></i>
                                </a>

                                <!-- Delete -->
                                <button type="button" 
                                        class="btn-action btn-action-delete" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#deleteCardModal<?= $cId ?>"
                                        title="Hapus Flashcard">
                                    <i class="bi bi-trash" aria-hidden="true"></i>
                                </button>
                            </div>

                            <!-- MODAL 1: VIEW DETAIL FLASHCARD -->
                            <div class="modal fade text-start" id="viewCardModal<?= $cId ?>" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-lg">
                                    <div class="modal-content border-0 shadow">
                                        <div class="modal-header border-bottom py-3">
                                            <h6 class="modal-title fw-bold text-dark d-flex align-items-center mb-0">
                                                <i class="bi bi-card-heading text-primary me-2 fs-5"></i>
                                                <span>Detail Flashcard</span>
                                            </h6>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body p-4">
                                            <div class="row g-3 mb-4">
                                                <div class="col-12 col-md-5 text-center bg-light p-3 rounded-3 border">
                                                    <h1 class="display-3 fw-bold text-dark mb-0"><?= $kanji ?></h1>
                                                    <p class="text-muted fs-sm mb-2"><?= $hiragana ?></p>
                                                    <span class="badge bg-primary px-3 py-1 fs-xs"><?= $meaning ?></span>
                                                </div>
                                                <div class="col-12 col-md-7">
                                                    <table class="table table-sm table-borderless fs-xs mb-0">
                                                        <tr>
                                                            <td class="text-muted" style="width: 110px;">Onyomi:</td>
                                                            <td class="fw-semibold text-dark"><?= $onyomi ?></td>
                                                        </tr>
                                                        <tr>
                                                            <td class="text-muted">Kunyomi:</td>
                                                            <td class="fw-semibold text-dark"><?= $kunyomi ?></td>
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
                                                        <tr>
                                                            <td class="text-muted">Catatan/Notes:</td>
                                                            <td class="text-muted"><?= htmlspecialchars($c['notes'] ?? '-', ENT_QUOTES, 'UTF-8') ?></td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>

                                            <h6 class="fw-bold fs-xs text-dark mb-2">Contoh Kalimat (<?= count($examples) ?>)</h6>
                                            <?php if (!empty($examples)): ?>
                                                <div class="list-group list-group-flush border rounded-2 max-vh-40 overflow-auto fs-xs">
                                                    <?php foreach ($examples as $ex): ?>
                                                        <div class="list-group-item py-2 px-3">
                                                            <div class="fw-bold text-dark"><?= htmlspecialchars($ex['example_jp'], ENT_QUOTES, 'UTF-8') ?></div>
                                                            <div class="text-muted fs-2xs"><?= htmlspecialchars($ex['example_hiragana'], ENT_QUOTES, 'UTF-8') ?> (<?= htmlspecialchars($ex['example_romaji'], ENT_QUOTES, 'UTF-8') ?>)</div>
                                                            <div class="text-primary fs-xs mt-0.5"><?= htmlspecialchars($ex['example_id'], ENT_QUOTES, 'UTF-8') ?></div>
                                                        </div>
                                                    <?php endforeach; ?>
                                                </div>
                                            <?php else: ?>
                                                <div class="text-center py-3 text-muted bg-light rounded-2 border fs-xs">
                                                    Belum ada contoh kalimat untuk flashcard ini.
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="modal-footer py-2 bg-light">
                                            <button type="button" class="btn-admin btn-admin-secondary text-xs" data-bs-dismiss="modal">Tutup</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- MODAL 2: KONFIRMASI HAPUS FLASHCARD -->
                            <div class="modal fade text-start" id="deleteCardModal<?= $cId ?>" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-sm">
                                    <div class="modal-content border-0 shadow">
                                        <div class="modal-body p-4 text-center">
                                            <div class="rounded-circle bg-danger-subtle text-danger mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                                <i class="bi bi-exclamation-triangle fs-4" aria-hidden="true"></i>
                                            </div>
                                            <h6 class="fw-bold text-dark mb-1">Hapus Flashcard?</h6>
                                            <p class="text-muted fs-xs mb-3">
                                                Flashcard <strong>"<?= $kanji ?>"</strong> beserta contoh kalimatnya akan dihapus permanen.
                                            </p>
                                            <div class="d-flex gap-2">
                                                <button type="button" class="btn-admin btn-admin-secondary w-100" data-bs-dismiss="modal">
                                                    Batal
                                                </button>
                                                <form method="POST" action="<?= BASE_URL ?>admin/flashcards/<?= $cId ?>/delete" class="w-100">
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
        <i class="bi bi-card-heading icon fs-1 text-muted d-block mb-3" aria-hidden="true"></i>
        <h5 class="fw-bold text-dark">Flashcard Tidak Ditemukan</h5>
        <p class="text-muted fs-xs mb-0">Belum ada flashcard yang ditambahkan atau sesuaikan pencarian/filter Anda.</p>
    </div>
<?php endif; ?>