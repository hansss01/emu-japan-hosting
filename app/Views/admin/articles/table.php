<?php
/**
 * View Partial: Articles Table - EMU Japan
 * File: app/Views/admin/articles/table.php
 *
 * @var array $items       Daftar data artikel dari ArticlesModel
 * @var array $pagination  Metadata paginasi (current_page, per_page, total_rows, total_pages)
 */

use App\Constants\ContentStatus;

$listItems   = $items ?? [];
$currentPage = (int) ($pagination['current_page'] ?? 1);
$perPage     = (int) ($pagination['per_page'] ?? 10);
?>

<div class="admin-table-container mb-3" id="articlesTableContainer">
    <?php if (!empty($listItems)): ?>
        <div class="table-responsive">
            <table class="admin-table align-middle">
                <thead>
                    <tr>
                        <th style="width: 60px;" class="text-center">NO</th>
                        <th>JUDUL ARTIKEL</th>
                        <th style="width: 120px;" class="text-center">LEVEL</th>
                        <th>DESKRIPSI</th>
                        <th style="width: 130px;" class="text-center">STATUS</th>
                        <th class="text-end" style="width: 140px;">AKSI</th>
                    </tr>
                </thead>
                <tbody id="articlesTableBody">
                    <?php foreach ($listItems as $index => $a): 
                        $aId         = (int) $a['id'];
                        $rowNum      = ($currentPage - 1) * $perPage + $index + 1;
                        $title       = htmlspecialchars($a['title'] ?? '', ENT_QUOTES, 'UTF-8');
                        $levelName   = htmlspecialchars($a['level_name'] ?? $a['level_code'] ?? 'Umum', ENT_QUOTES, 'UTF-8');
                        $description = !empty($a['description']) ? htmlspecialchars($a['description'], ENT_QUOTES, 'UTF-8') : 'Belum ada deskripsi singkat.';
                        $status      = (int) ($a['status'] ?? ContentStatus::DRAFT);
                        $contents    = $a['contents'] ?? [];
                    ?>
                        <tr>
                            <!-- 1. Nomor Urut -->
                            <td class="text-center">
                                <span class="fw-bold text-secondary fs-xs">
                                    <?= $rowNum ?>
                                </span>
                            </td>

                            <!-- 2. Judul Artikel -->
                            <td>
                                <div class="fw-bold text-dark fs-sm mb-1">
                                    <?= $title ?>
                                </div>
                            </td>

                            <!-- 3. Level / Tingkatan JLPT -->
                            <td class="text-center">
                                <span class="badge bg-light text-dark border px-2 py-1 fs-xs fw-medium">
                                   <?= $levelName ?>
                                </span>
                            </td>

                            <!-- 4. Deskripsi -->
                            <td>
                                <p class="text-muted fs-xs mb-0 text-truncate" style="max-width: 350px;" title="<?= $description ?>">
                                    <?= $description ?>
                                </p>
                            </td>

                            <!-- 5. Status -->
                            <td class="text-center">
                                <span class="badge-admin <?= ContentStatus::badgeClass($status) ?>">
                                    <i class="bi <?= ContentStatus::icon($status) ?>" aria-hidden="true"></i>
                                    <span><?= ContentStatus::label($status) ?></span>
                                </span>
                            </td>

                            <!-- 6. Tombol Aksi -->
                            <td class="text-end">
                                <div class="btn-action-group justify-content-end gap-1">
                                    <!-- Detail & Switcher 4 Versi Bahasa -->
                                    <button type="button" 
                                            class="btn-action btn-action-view" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#viewArticleModal<?= $aId ?>"
                                            title="Lihat Detail & 4 Versi Bahasa">
                                        <i class="bi bi-eye" aria-hidden="true"></i>
                                    </button>

                                    <!-- Edit Artikel -->
                                    <a href="<?= BASE_URL ?>admin/articles/<?= $aId ?>/edit" 
                                       class="btn-action btn-action-edit" 
                                       title="Edit Artikel">
                                        <i class="bi bi-pencil" aria-hidden="true"></i>
                                    </a>

                                    <!-- Hapus Artikel -->
                                    <button type="button" 
                                            class="btn-action btn-action-delete" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#deleteArticleModal<?= $aId ?>"
                                            title="Hapus Artikel">
                                        <i class="bi bi-trash" aria-hidden="true"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- MODALS DETIL & HAPUS -->
        <?php foreach ($listItems as $a): 
            $aId         = (int) $a['id'];
            $title       = htmlspecialchars($a['title'] ?? '', ENT_QUOTES, 'UTF-8');
            $levelName   = htmlspecialchars($a['level_name'] ?? $a['level_code'] ?? 'Umum', ENT_QUOTES, 'UTF-8');
            $description = !empty($a['description']) ? htmlspecialchars($a['description'], ENT_QUOTES, 'UTF-8') : 'Belum ada deskripsi singkat.';
            $status      = (int) ($a['status'] ?? ContentStatus::DRAFT);
            $contents    = $a['contents'] ?? [];
        ?>
            <!-- MODAL 1: VIEW DETAIL ARTIKEL (4 VERSI SWITCHER TAB) -->
            <div class="modal fade text-start" id="viewArticleModal<?= $aId ?>" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content border-0 shadow-sm rounded-3">
                        <div class="modal-header border-bottom py-3">
                            <h6 class="modal-title fw-bold text-dark d-flex align-items-center mb-0">
                                <i class="bi bi-newspaper text-emu-red me-2 fs-5"></i>
                                <span><?= $title ?></span>
                            </h6>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-3">
                            <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge bg-light text-dark border px-2 py-1 fs-xs fw-medium">
                                        Level: <?= $levelName ?>
                                    </span>
                                    <span class="badge-admin <?= ContentStatus::badgeClass($status) ?>">
                                        <?= ContentStatus::label($status) ?>
                                    </span>
                                </div>
                            </div>

                            <p class="fs-xs text-dark mb-3 bg-light p-2 rounded-2 border"><?= $description ?></p>

                            <!-- Tabs Switcher Versi Bahasa -->
                            <ul class="nav nav-pills nav-fill bg-light p-1 rounded-2 mb-3 fs-xs" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active py-1.5 fw-bold" id="tab-id-<?= $aId ?>" data-bs-toggle="tab" data-bs-target="#content-id-<?= $aId ?>" type="button" role="tab">
                                        🇮🇩 Indonesia
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link py-1.5 fw-bold" id="tab-easy-<?= $aId ?>" data-bs-toggle="tab" data-bs-target="#content-easy-<?= $aId ?>" type="button" role="tab">
                                        🇯🇵 Easy
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link py-1.5 fw-bold" id="tab-medium-<?= $aId ?>" data-bs-toggle="tab" data-bs-target="#content-medium-<?= $aId ?>" type="button" role="tab">
                                        🇯🇵 Medium
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link py-1.5 fw-bold" id="tab-hard-<?= $aId ?>" data-bs-toggle="tab" data-bs-target="#content-hard-<?= $aId ?>" type="button" role="tab">
                                        🇯🇵 Hard
                                    </button>
                                </li>
                            </ul>

                            <div class="tab-content border rounded-2 p-3 bg-white max-vh-50 overflow-auto fs-xs text-dark">
                                <?php 
                                $langLevels = [
                                    'id'     => 'Bahasa Indonesia',
                                    'easy'   => 'Jepang Easy',
                                    'medium' => 'Jepang Medium',
                                    'hard'   => 'Jepang Hard'
                                ];
                                foreach ($langLevels as $lvlKey => $lvlName): 
                                    $cItem  = $contents[$lvlKey] ?? null;
                                    $cTitle = htmlspecialchars($cItem['title'] ?? '-', ENT_QUOTES, 'UTF-8');
                                    $cBody  = $cItem['content'] ?? '<em>- Belum ada konten untuk versi ini -</em>';
                                ?>
                                    <div class="tab-pane fade <?= $lvlKey === 'id' ? 'show active' : '' ?>" id="content-<?= $lvlKey ?>-<?= $aId ?>" role="tabpanel">
                                        <h6 class="fw-bold text-emu-red border-bottom pb-2 mb-2"><?= $cTitle ?></h6>
                                        <div style="line-height: 1.6;"><?= $cBody ?></div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <div class="modal-footer py-2 bg-light">
                            <button type="button" class="btn-admin btn-admin-secondary fs-xs" data-bs-dismiss="modal">Tutup</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- MODAL 2: KONFIRMASI HAPUS ARTIKEL -->
            <div class="modal fade text-start" id="deleteArticleModal<?= $aId ?>" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-sm">
                    <div class="modal-content border-0 shadow-sm rounded-3">
                        <div class="modal-body p-4 text-center">
                            <div class="rounded-circle bg-danger-subtle text-danger mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                <i class="bi bi-exclamation-triangle fs-4" aria-hidden="true"></i>
                            </div>
                            <h6 class="fw-bold text-dark mb-1">Hapus Artikel?</h6>
                            <p class="text-muted fs-xs mb-3">
                                Artikel <strong>"<?= $title ?>"</strong> beserta 4 versi bahasanya akan dihapus permanen.
                            </p>
                            <div class="d-flex gap-2">
                                <button type="button" class="btn-admin btn-admin-secondary w-100" data-bs-dismiss="modal">
                                    Batal
                                </button>
                                <form method="POST" action="<?= BASE_URL ?>admin/articles/<?= $aId ?>/delete" class="w-100">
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
            <i class="bi bi-newspaper icon fs-1 text-muted d-block mb-3" aria-hidden="true"></i>
            <h5 class="fw-bold text-dark">Artikel Tidak Ditemukan</h5>
            <p class="text-muted fs-xs mb-0">Belum ada artikel yang ditambahkan atau sesuaikan pencarian/filter Anda.</p>
        </div>
    <?php endif; ?>
</div>