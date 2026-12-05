<?php
/**
 * View Partial: Modal View Detail Kategori & Daftar Kuis
 * File: app/Views/admin/quiz-categories/partials/_view_modal.php
 *
 * @var int    $catId
 * @var string $catName
 * @var string $desc
 * @var int    $status
 * @var array  $quizzesList
 */

use App\Constants\ContentStatus;
?>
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
                    <span>Daftar Kuis Dalam Kategori Ini</span>
                    <span class="badge bg-primary rounded-pill"><?= count($quizzesList) ?></span>
                </h6>

                <?php if (!empty($quizzesList)): ?>
                    <div class="list-group list-group-flush border rounded-2 max-vh-50 overflow-auto fs-xs">
                        <?php foreach ($quizzesList as $qItem): ?>
                            <div class="list-group-item d-flex justify-content-between align-items-center py-2 px-3">
                                <div>
                                    <span class="fw-bold text-primary me-1">#<?= (int)($qItem['sort_order'] ?? 1) ?></span>
                                    <span class="text-dark fw-medium"><?= htmlspecialchars($qItem['title'], ENT_QUOTES, 'UTF-8') ?></span>
                                </div>
                                <a href="<?= BASE_URL ?>admin/quizzes/<?= (int)$qItem['id'] ?>/show" class="btn btn-xs btn-outline-primary py-0 px-2 rounded-1">
                                    Buka
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-3 text-muted bg-light rounded-2 border fs-xs">
                        Belum ada kuis yang dibuat di dalam kategori ini.
                    </div>
                <?php endif; ?>
            </div>
            <div class="modal-footer py-2 bg-light">
                <button type="button" class="btn-admin btn-admin-secondary text-xs" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>