<?php
/**
 * View: Form Tambah/Edit Kosakata - EMU Japan
 * File: app/Views/admin/dictionary/form.php
 */

use App\Constants\ContentStatus;

$isEdit    = $isEdit ?? false;
$wordId    = (int) ($word['id'] ?? 0);
$pageTitle = $isEdit ? 'Edit Kosakata' : 'Tambah Kosakata Baru';
$actionUrl = $isEdit 
    ? BASE_URL . "admin/dictionary/{$wordId}/edit" 
    : BASE_URL . "admin/dictionary/create";

// Populasi Data
$old          = $_SESSION['old_input'] ?? [];
$japaneseVal  = htmlspecialchars($old['japanese'] ?? $word['japanese'] ?? '', ENT_QUOTES, 'UTF-8');
$kanaVal      = htmlspecialchars($old['kana'] ?? $word['kana'] ?? '', ENT_QUOTES, 'UTF-8');
$romajiVal    = htmlspecialchars($old['romaji'] ?? $word['romaji'] ?? '', ENT_QUOTES, 'UTF-8');
$meaningVal   = htmlspecialchars($old['meaning'] ?? $word['meaning'] ?? '', ENT_QUOTES, 'UTF-8');
$categoryVal  = (int) ($old['category_id'] ?? $word['category_id'] ?? 0);
$levelVal     = (int) ($old['level_id'] ?? $word['level_id'] ?? 0);
$statusVal    = (int) ($old['status'] ?? $word['status'] ?? ContentStatus::PUBLISHED);
$sortOrderVal = (int) ($old['sort_order'] ?? $word['sort_order'] ?? 1);

$scopeWords = $scopeWords ?? [];
$maxLimit   = max(count($scopeWords) + ($isEdit ? 0 : 1), 1);

unset($_SESSION['old_input']);
?>

<div class="quizzes-container" 
     data-base-url="<?= BASE_URL ?>"
     data-is-edit="<?= $isEdit ? '1' : '0' ?>"
     data-current-id="<?= $wordId ?>">

    <!-- Header Halaman -->
    <div class="admin-page-header">
        <div class="title-group">
            <h1 class="d-flex align-items-center">
                <i class="bi bi-book text-primary me-2" aria-hidden="true"></i>
                <span><?= $pageTitle ?></span>
            </h1>
            <p>Kelola tulisan kanji/kana, cara baca romaji, dan pengelompokan materi.</p>
        </div>

        <div class="admin-page-actions">
            <a href="<?= BASE_URL ?>admin/dictionary" class="btn-admin btn-admin-secondary">
                <i class="bi bi-arrow-left" aria-hidden="true"></i>
                <span>Kembali</span>
            </a>
        </div>
    </div>

    <!-- Flash Messages -->
    <?php if (!empty($_SESSION['flash_error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center" role="alert">
            <i class="bi bi-exclamation-triangle me-2 fs-5"></i>
            <span><?= htmlspecialchars($_SESSION['flash_error'], ENT_QUOTES, 'UTF-8') ?></span>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['flash_error']); ?>
    <?php endif; ?>

    <!-- Form Utama -->
    <form method="POST" action="<?= $actionUrl ?>" id="dictionaryForm">
        
        <!-- CARD 1: INFORMASI UTAMA KOSAKATA -->
        <div class="admin-card mb-4">
            <div class="admin-card-header mb-3">
                <h6 class="admin-card-title d-flex align-items-center mb-0 fw-bold text-dark">
                    <i class="bi bi-pencil-square me-2 text-primary" aria-hidden="true"></i>
                    <span>1. Detail Kosakata & Cara Baca</span>
                </h6>
            </div>

            <div class="row g-3">
                <!-- Kanji / Japanese -->
                <div class="col-12 col-md-4">
                    <label class="form-label small fw-semibold text-dark">
                        Tulisan Jepang (Kanji/Kana) <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="japanese" class="form-control-admin fs-5" placeholder="Contoh: 食べる / 本" value="<?= $japaneseVal ?>" required autofocus>
                </div>

                <!-- Kana -->
                <div class="col-12 col-md-4">
                    <label class="form-label small fw-semibold text-dark">Furigana / Kana</label>
                    <input type="text" name="kana" class="form-control-admin" placeholder="Contoh: たべる / ほん" value="<?= $kanaVal ?>">
                </div>

                <!-- Romaji -->
                <div class="col-12 col-md-4">
                    <label class="form-label small fw-semibold text-dark">Romaji</label>
                    <input type="text" name="romaji" class="form-control-admin" placeholder="Contoh: taberu / hon" value="<?= $romajiVal ?>">
                </div>

                <!-- Arti / Meaning -->
                <div class="col-12 col-md-6">
                    <label class="form-label small fw-semibold text-dark">
                        Arti (Bahasa Indonesia) <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="meaning" class="form-control-admin" placeholder="Contoh: Makan / Buku" value="<?= $meaningVal ?>" required>
                </div>

                <!-- Kategori Kamus -->
                <div class="col-6 col-md-3">
                    <label class="form-label small fw-semibold text-dark">
                        Kategori Kamus <span class="text-danger">*</span>
                    </label>
                    <select name="category_id" id="categorySelect" class="form-select-admin" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php if (!empty($categories)): ?>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= (int)$cat['id'] ?>" <?= $categoryVal === (int)$cat['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($cat['name'], ENT_QUOTES, 'UTF-8') ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>

                <!-- Level JLPT -->
                <div class="col-6 col-md-3">
                    <label class="form-label small fw-semibold text-dark">
                        Level JLPT <span class="text-danger">*</span>
                    </label>
                    <select name="level_id" class="form-select-admin" required>
                        <option value="">-- Pilih Level --</option>
                        <?php if (!empty($levels)): ?>
                            <?php foreach ($levels as $lvl): ?>
                                <option value="<?= (int)$lvl['id'] ?>" <?= $levelVal === (int)$lvl['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($lvl['name'], ENT_QUOTES, 'UTF-8') ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>

                <!-- Status Publikasi -->
                <div class="col-12 col-md-4">
                    <label class="form-label small fw-semibold text-dark">Status Publikasi</label>
                    <select name="status" class="form-select-admin">
                        <?php foreach (ContentStatus::options() as $val => $lbl): ?>
                            <option value="<?= $val ?>" <?= $statusVal === $val ? 'selected' : '' ?>>
                                <?= $lbl ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </div>

        <!-- CARD 2: URUTAN POSISI (SORT ORDER SERVICE INTEGRATION) -->
        <div class="admin-card mb-4">
            <div class="admin-card-header mb-3">
                <h6 class="admin-card-title d-flex align-items-center mb-0 fw-bold text-dark">
                    <i class="bi bi-sort-numeric-down me-2 text-primary" aria-hidden="true"></i>
                    <span>2. Urutan Posisi Kosakata (Sort Order)</span>
                </h6>
            </div>

            <div class="row g-3">
                <div class="col-12 col-md-4">
                    <label class="form-label small fw-semibold text-dark">Posisi Urutan Target</label>
                    <select name="sort_order" id="sortOrderSelect" class="form-select-admin" <?= empty($categoryVal) ? 'disabled' : '' ?>>
                        <?php if (empty($categoryVal)): ?>
                            <option value="1">Posisi Ke-1</option>
                        <?php else: ?>
                            <?php for ($i = 1; $i <= $maxLimit; $i++): ?>
                                <option value="<?= $i ?>" <?= $sortOrderVal === $i ? 'selected' : '' ?>>
                                    Posisi Ke-<?= $i ?> <?= ($isEdit && $sortOrderVal === $i) ? ' (Saat Ini)' : '' ?>
                                </option>
                            <?php endfor; ?>
                        <?php endif; ?>
                    </select>
                    <span class="text-muted fs-xs d-block mt-2" id="sortOrderHelpText">
                        <?= empty($categoryVal) 
                            ? 'Silakan pilih Kategori Kamus terlebih dahulu untuk mengatur posisi.' 
                            : 'Pilih nomor posisi target. Kosakata lain dalam kategori ini akan bergeser menyesuaikan.' 
                        ?>
                    </span>
                </div>

                <div class="col-12 col-md-8">
                    <label class="form-label small fw-semibold text-dark">Daftar Kosakata Saat Ini Dalam Kategori Terpilih</label>
                    <div class="p-3 bg-light rounded-2 border" style="max-height: 220px; overflow-y: auto;">
                        <ul class="list-group list-group-flush fs-xs" id="sortOrderPreview">
                            <?php if (empty($categoryVal)): ?>
                                <li class="list-group-item bg-transparent py-2 px-0 border-0 text-muted d-flex align-items-center">
                                    <i class="bi bi-info-circle me-2 text-warning fs-6"></i>
                                    <span>Pilih <strong>Kategori Kamus</strong> di atas untuk menampilkan pratinjau urutan.</span>
                                </li>
                            <?php elseif (!empty($scopeWords)): ?>
                                <?php foreach ($scopeWords as $sc): 
                                    $isSelf = $isEdit && (int)$sc['id'] === $wordId;
                                ?>
                                    <li class="list-group-item bg-transparent d-flex justify-content-between align-items-center py-1.5 px-0 border-0">
                                        <span class="<?= $isSelf ? 'fw-bold text-primary' : 'text-dark' ?>">
                                            <i class="bi bi-grip-vertical me-1 text-muted"></i>
                                            <strong><?= (int)$sc['sort_order'] ?>.</strong> <?= htmlspecialchars($sc['japanese'], ENT_QUOTES, 'UTF-8') ?> (<?= htmlspecialchars($sc['meaning'], ENT_QUOTES, 'UTF-8') ?>)
                                        </span>
                                        <?php if ($isSelf): ?>
                                            <span class="badge bg-primary-subtle text-primary">Posisi Saat Ini</span>
                                        <?php endif; ?>
                                    </li>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <li class="list-group-item bg-transparent py-1 px-0 border-0 text-muted">
                                    Belum ada kosakata pada kategori ini. Kata ini akan menjadi urutan ke-1.
                                </li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tombol Aksi -->
        <div class="d-flex justify-content-end gap-2">
            <a href="<?= BASE_URL ?>admin/dictionary" class="btn-admin btn-admin-secondary">Batal</a>
            <button type="submit" class="btn-admin btn-admin-primary">
                <i class="bi bi-save me-1"></i> Simpan Kosakata
            </button>
        </div>

    </form>
</div>

<!-- Include JS Engine khusus Dictionary -->
<script src="<?= BASE_URL ?>assets/js/admin/dictionary.js?v=<?= time() ?>"></script>