<?php
/**
 * Sub-view: Quizzes Table Component - EMU Japan
 * File: app/Views/admin/quizzes/quiz-table.php
 *
 * @var array $quizzes    Daftar data kuis
 * @var array $pagination Metadata paginasi
 */

use App\Constants\ContentStatus;

$currentPage = (int) ($pagination['current_page'] ?? 1);
$perPage     = (int) ($pagination['per_page'] ?? 10);
?>

<div class="admin-card">
    <div class="admin-card-body p-0">
        <?php if (!empty($quizzes)): ?>
            <div class="table-responsive">
                <table class="table admin-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th style="width: 60px;" class="text-center">NO</th>
                            <th>JUDUL KUIS</th>
                            <th>KATEGORI</th>
                            <th>LEVEL</th>
                            <th class="text-center">SOAL</th>
                            <th class="text-center">DURASI</th>
                            <th>STATUS</th>
                            <th class="text-end" style="width: 120px;">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($quizzes as $index => $q): 
                            $qId             = (int) $q['id'];
                            $rowNum          = ($currentPage - 1) * $perPage + $index + 1;
                            $title           = htmlspecialchars($q['title'] ?? '', ENT_QUOTES, 'UTF-8');
                            $categoryName    = htmlspecialchars($q['category_name'] ?? 'Umum', ENT_QUOTES, 'UTF-8');
                            $levelName       = htmlspecialchars($q['level_name'] ?? 'All Level', ENT_QUOTES, 'UTF-8');
                            $actualQuestions = (int) ($q['actual_questions'] ?? $q['total_questions'] ?? 0);
                            $duration        = (int) ($q['duration_minutes'] ?? 0);
                            $status          = (int) ($q['status'] ?? ContentStatus::DRAFT);
                        ?>
                            <tr>
                                <!-- 1. Nomor Baris -->
                                <td class="text-center text-muted fs-xs">#<?= $rowNum ?></td>

                                <!-- 2. Judul Kuis (Clean: Tanpa ikon & deskripsi) -->
                                <td>
                                    <a href="<?= BASE_URL ?>admin/quizzes/<?= $qId ?>/show" class="fw-semibold text-dark text-decoration-none">
                                        <?= $title ?>
                                    </a>
                                </td>

                                <!-- 3. Kategori -->
                                <td>
                                    <span class="badge-admin badge-info">
                                        <?= $categoryName ?>
                                    </span>
                                </td>

                                <!-- 4. Level (Clean: Tanpa kata JLPT) -->
                                <td>
                                    <span class="badge bg-light text-dark border px-2 py-1 fs-xs fw-medium">
                                        <?= $levelName ?>
                                    </span>
                                </td>

                                <!-- 5. Jumlah Soal -->
                                <td class="text-center fs-xs fw-semibold text-dark">
                                    <?= $actualQuestions ?> Soal
                                </td>

                                <!-- 6. Durasi -->
                                <td class="text-center text-muted fs-xs">
                                    <?= $duration ?> Min
                                </td>

                                <!-- 7. Status -->
                                <td>
                                    <span class="badge-admin <?= ContentStatus::badgeClass($status) ?>">
                                        <i class="bi <?= ContentStatus::icon($status) ?>" aria-hidden="true"></i>
                                        <span><?= ContentStatus::label($status) ?></span>
                                    </span>
                                </td>

                                <!-- 8. Action Buttons -->
                                <td class="text-end">
                                    <div class="btn-action-group justify-content-end">
                                        <!-- View / Kelola Soal -->
                                        <a href="<?= BASE_URL ?>admin/quizzes/<?= $qId ?>/show" 
                                           class="btn-action btn-action-view" 
                                           title="Lihat Detail & Soal">
                                            <i class="bi bi-eye" aria-hidden="true"></i>
                                        </a>

                                        <!-- Edit -->
                                        <a href="<?= BASE_URL ?>admin/quizzes/<?= $qId ?>/edit" 
                                           class="btn-action btn-action-edit" 
                                           title="Edit Kuis">
                                            <i class="bi bi-pencil" aria-hidden="true"></i>
                                        </a>

                                        <!-- Delete -->
                                        <button type="button" 
                                                class="btn-action btn-action-delete" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#deleteQuizModal<?= $qId ?>"
                                                title="Hapus Kuis">
                                            <i class="bi bi-trash" aria-hidden="true"></i>
                                        </button>
                                    </div>

                                    <!-- Modal Delete Konfirmasi -->
                                    <div class="modal fade text-start" id="deleteQuizModal<?= $qId ?>" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered modal-sm">
                                            <div class="modal-content border-0 shadow">
                                                <div class="modal-body p-4 text-center">
                                                    <div class="rounded-circle bg-danger-subtle text-danger mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                                        <i class="bi bi-exclamation-triangle fs-4" aria-hidden="true"></i>
                                                    </div>
                                                    <h6 class="fw-bold text-dark mb-1">Hapus Kuis?</h6>
                                                    <p class="text-muted fs-xs mb-3">
                                                        Kuis <strong>"<?= $title ?>"</strong> beserta seluruh soal di dalamnya akan dihapus permanen.
                                                    </p>
                                                    <div class="d-flex gap-2">
                                                        <button type="button" class="btn-admin btn-admin-secondary w-100" data-bs-dismiss="modal">
                                                            Batal
                                                        </button>
                                                        <form method="POST" action="<?= BASE_URL ?>admin/quizzes/<?= $qId ?>/delete" class="w-100">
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
                <i class="bi bi-patch-question icon fs-1 text-muted d-block mb-3" aria-hidden="true"></i>
                <h5 class="fw-bold text-dark">Kuis Tidak Ditemukan</h5>
                <p class="text-muted fs-xs mb-0">Belum ada kuis yang dibuat atau sesuaikan pencarian filter Anda.</p>
            </div>
        <?php endif; ?>
    </div>
</div>