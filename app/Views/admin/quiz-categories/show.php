<?php
/**
 * View: Detail Kategori Kuis & Daftar Kuis Terkait - EMU Japan
 * File: app/Views/admin/quiz-categories/show.php
 *
 * @var array $category  Data detail kategori
 * @var array $quizzes   Daftar kuis dalam kategori ini
 */

use App\Constants\ContentStatus;

$catId        = (int) $category['id'];
$catName      = htmlspecialchars($category['name'] ?? '', ENT_QUOTES, 'UTF-8');
$levelName    = htmlspecialchars($category['level_name'] ?? 'Umum / All Level', ENT_QUOTES, 'UTF-8');
$description  = htmlspecialchars($category['description'] ?? '-', ENT_QUOTES, 'UTF-8');
$status       = (int) ($category['status'] ?? ContentStatus::DRAFT);
$sortOrder    = (int) ($category['sort_order'] ?? 1);
?>

<div class="quizzes-container">
    <!-- Header Halaman -->
    <div class="admin-page-header">
        <div class="title-group">
            <h1 class="d-flex align-items-center">
                <i class="bi bi-folder2-open text-primary me-2" aria-hidden="true"></i>
                <span><?= $catName ?></span>
            </h1>
            <p>
                Level JLPT: <strong><?= $levelName ?></strong> &bull; 
                Urutan Tampil: <strong>Posisi ke-<?= $sortOrder ?></strong>
            </p>
        </div>

        <div class="admin-page-actions">
            <a href="<?= BASE_URL ?>admin/quiz-categories" class="btn-admin btn-admin-secondary">
                <i class="bi bi-arrow-left" aria-hidden="true"></i>
                <span>Kembali</span>
            </a>
            <a href="<?= BASE_URL ?>admin/quiz-categories/<?= $catId ?>/edit" class="btn-admin btn-admin-secondary">
                <i class="bi bi-pencil" aria-hidden="true"></i>
                <span>Edit Kategori</span>
            </a>
            <a href="<?= BASE_URL ?>admin/quizzes/create?category_id=<?= $catId ?>" class="btn-admin btn-admin-primary">
                <i class="bi bi-plus-lg" aria-hidden="true"></i>
                <span>Tambah Kuis</span>
            </a>
        </div>
    </div>

    <!-- Ringkasan Informasi Kategori -->
    <div class="admin-card mb-4">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div>
                <h6 class="fw-bold text-dark mb-1">Deskripsi Kategori:</h6>
                <p class="text-muted fs-xs mb-0"><?= $description ?></p>
            </div>
            <div>
                <span class="badge-admin <?= ContentStatus::badgeClass($status) ?> px-3 py-2 fs-xs">
                    <i class="bi <?= ContentStatus::icon($status) ?> me-1"></i>
                    Status: <?= ContentStatus::label($status) ?>
                </span>
            </div>
        </div>
    </div>

    <!-- Daftar Kuis dalam Kategori Ini -->
    <div class="admin-card">
        <div class="admin-card-header d-flex align-items-center justify-content-between mb-3 pb-3 border-bottom">
            <h6 class="admin-card-title fw-bold text-dark mb-0 d-flex align-items-center">
                <i class="bi bi-patch-question me-2 text-primary"></i>
                <span>Daftar Kuis Terkait (<?= count($quizzes) ?> Kuis)</span>
            </h6>
        </div>

        <div class="admin-card-body p-0">
            <?php if (!empty($quizzes)): ?>
                <div class="table-responsive">
                    <table class="table admin-table align-middle mb-0">
                        <thead>
                            <tr>
                                <th style="width: 70px;" class="text-center">URUTAN</th>
                                <th>JUDUL KUIS</th>
                                <th class="text-center">TARGET SOAL</th>
                                <th class="text-center">DURASI</th>
                                <th>STATUS</th>
                                <th class="text-end" style="width: 120px;">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($quizzes as $idx => $q): 
                                $qId       = (int) $q['id'];
                                $qTitle    = htmlspecialchars($q['title'] ?? '', ENT_QUOTES, 'UTF-8');
                                $targetQ   = (int) ($q['target_questions'] ?? $q['total_questions'] ?? 20);
                                $actualQ   = (int) ($q['actual_questions'] ?? 0);
                                $duration  = (int) ($q['duration_minutes'] ?? 15);
                                $qStatus   = (int) ($q['status'] ?? ContentStatus::DRAFT);
                                $qOrder    = (int) ($q['sort_order'] ?? ($idx + 1));
                            ?>
                                <tr>
                                    <td class="text-center">
                                        <span class="badge bg-light text-dark border px-2 py-1 fs-xs fw-bold">
                                            #<?= $qOrder ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="<?= BASE_URL ?>admin/quizzes/<?= $qId ?>/show" class="fw-bold text-dark text-decoration-none">
                                            <?= $qTitle ?>
                                        </a>
                                    </td>
                                    <td class="text-center">
                                        <span class="fw-semibold text-dark fs-7"><?= $actualQ ?> / <?= $targetQ ?></span>
                                        <small class="text-muted d-block fs-xs">Soal</small>
                                    </td>
                                    <td class="text-center">
                                        <span class="fw-semibold text-dark fs-7"><?= $duration ?></span>
                                        <small class="text-muted">Menit</small>
                                    </td>
                                    <td>
                                        <span class="badge-admin <?= ContentStatus::badgeClass($qStatus) ?>">
                                            <i class="bi <?= ContentStatus::icon($qStatus) ?> me-1"></i>
                                            <?= ContentStatus::label($qStatus) ?>
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <div class="btn-action-group">
                                            <a href="<?= BASE_URL ?>admin/quizzes/<?= $qId ?>/show" class="btn-action btn-action-view" title="Kelola Soal">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="<?= BASE_URL ?>admin/quizzes/<?= $qId ?>/edit" class="btn-action btn-action-edit" title="Edit Kuis">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="admin-empty-state py-5 text-center">
                    <i class="bi bi-patch-question icon fs-1 text-muted d-block mb-3"></i>
                    <h5 class="fw-bold text-dark mb-1">Belum Ada Kuis</h5>
                    <p class="text-muted fs-xs mb-3">Belum ada kuis yang didaftarkan ke dalam kategori ini.</p>
                    <a href="<?= BASE_URL ?>admin/quizzes/create?category_id=<?= $catId ?>" class="btn-admin btn-admin-primary">
                        <i class="bi bi-plus-lg me-1"></i> Tambah Kuis Pertama
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>