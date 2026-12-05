<?php
/**
 * View Partial: Modal Konfirmasi Hapus Kategori
 * File: app/Views/admin/quiz-categories/partials/_delete_modal.php
 *
 * @var int    $catId
 * @var string $catName
 */
?>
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
                    <form method="POST" action="<?= BASE_URL ?>admin/quiz-categories/<?= $catId ?>/delete" class="w-100">
                        <button type="submit" class="btn-admin btn-admin-primary bg-danger border-danger w-100">
                            Ya, Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>