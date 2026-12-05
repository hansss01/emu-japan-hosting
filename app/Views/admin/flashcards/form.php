<?php
/**
 * View: Form Tambah/Edit Flashcard - EMU Japan
 * File: app/Views/admin/flashcards/form.php
 */

use App\Constants\ContentStatus;

$isEdit    = $isEdit ?? false;
$cardId    = (int) ($card['id'] ?? 0);
$pageTitle = $isEdit ? 'Edit Flashcard' : 'Tambah Flashcard Baru';
$actionUrl = $isEdit 
    ? BASE_URL . "admin/flashcards/{$cardId}/edit" 
    : BASE_URL . "admin/flashcards/create";

// Populasi Data
$old          = $_SESSION['old_input'] ?? [];
$kanjiVal     = htmlspecialchars($old['kanji'] ?? $card['kanji'] ?? '', ENT_QUOTES, 'UTF-8');
$hiraganaVal  = htmlspecialchars($old['hiragana'] ?? $card['hiragana'] ?? '', ENT_QUOTES, 'UTF-8');
$meaningVal   = htmlspecialchars($old['meaning'] ?? $card['meaning'] ?? '', ENT_QUOTES, 'UTF-8');
$onyomiVal    = htmlspecialchars($old['onyomi'] ?? $card['onyomi'] ?? '', ENT_QUOTES, 'UTF-8');
$kunyomiVal   = htmlspecialchars($old['kunyomi'] ?? $card['kunyomi'] ?? '', ENT_QUOTES, 'UTF-8');
$notesVal     = htmlspecialchars($old['notes'] ?? $card['notes'] ?? '', ENT_QUOTES, 'UTF-8');
$levelVal     = (int) ($old['level_id'] ?? $card['level_id'] ?? 0);
$statusVal    = (int) ($old['status'] ?? $card['status'] ?? ContentStatus::PUBLISHED);
$sortOrderVal = (int) ($old['sort_order'] ?? $card['sort_order'] ?? 1);

$examplesVal  = $old['examples'] ?? $card['examples'] ?? [];

$scopeCards = $scopeCards ?? [];
$maxLimit   = max(count($scopeCards) + ($isEdit ? 0 : 1), 1);

unset($_SESSION['old_input']);
?>

<div class="quizzes-container" 
     data-base-url="<?= BASE_URL ?>"
     data-is-edit="<?= $isEdit ? '1' : '0' ?>"
     data-current-id="<?= $cardId ?>">

    <!-- Header Halaman -->
    <div class="admin-page-header">
        <div class="title-group">
            <h1 class="d-flex align-items-center">
                <i class="bi bi-card-heading text-primary me-2" aria-hidden="true"></i>
                <span><?= $pageTitle ?></span>
            </h1>
            <p>Kelola karakter kanji, bacaan furigana, onyomi, kunyomi, dan contoh kalimat pendukung.</p>
        </div>

        <div class="admin-page-actions">
            <a href="<?= BASE_URL ?>admin/flashcards" class="btn-admin btn-admin-secondary">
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
    <form method="POST" action="<?= $actionUrl ?>" id="flashcardForm">
        
        <!-- CARD 1: INFORMASI UTAMA FLASHCARD -->
        <div class="admin-card mb-4">
            <div class="admin-card-header mb-3">
                <h6 class="admin-card-title d-flex align-items-center mb-0 fw-bold text-dark">
                    <i class="bi bi-pencil-square me-2 text-primary" aria-hidden="true"></i>
                    <span>1. Detail Karakter Kanji & Cara Baca</span>
                </h6>
            </div>

            <div class="row g-3">
                <!-- Kanji -->
                <div class="col-12 col-md-4">
                    <label class="form-label small fw-semibold text-dark">
                        Karakter Kanji / Kata <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="kanji" class="form-control-admin fs-4" placeholder="Contoh: 日 / 本 / 食べる" value="<?= $kanjiVal ?>" required autofocus>
                </div>

                <!-- Hiragana / Furigana -->
                <div class="col-12 col-md-4">
                    <label class="form-label small fw-semibold text-dark">Hiragana / Furigana</label>
                    <input type="text" name="hiragana" class="form-control-admin" placeholder="Contoh: ひ / ほん / たべる" value="<?= $hiraganaVal ?>">
                </div>

                <!-- Arti / Meaning -->
                <div class="col-12 col-md-4">
                    <label class="form-label small fw-semibold text-dark">
                        Arti (Bahasa Indonesia) <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="meaning" class="form-control-admin" placeholder="Contoh: Hari / Buku / Makan" value="<?= $meaningVal ?>" required>
                </div>

                <!-- Onyomi -->
                <div class="col-12 col-md-4">
                    <label class="form-label small fw-semibold text-dark">Onyomi (音読み)</label>
                    <input type="text" name="onyomi" class="form-control-admin" placeholder="Contoh: ニチ, ジツ" value="<?= $onyomiVal ?>">
                </div>

                <!-- Kunyomi -->
                <div class="col-12 col-md-4">
                    <label class="form-label small fw-semibold text-dark">Kunyomi (訓読み)</label>
                    <input type="text" name="kunyomi" class="form-control-admin" placeholder="Contoh: ひ, -び, か" value="<?= $kunyomiVal ?>">
                </div>

                <!-- Level JLPT -->
                <div class="col-6 col-md-2">
                    <label class="form-label small fw-semibold text-dark">
                        Level JLPT <span class="text-danger">*</span>
                    </label>
                    <select name="level_id" id="levelSelect" class="form-select-admin" required>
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
                <div class="col-6 col-md-2">
                    <label class="form-label small fw-semibold text-dark">Status Publikasi</label>
                    <select name="status" class="form-select-admin">
                        <?php foreach (ContentStatus::options() as $val => $lbl): ?>
                            <option value="<?= $val ?>" <?= $statusVal === $val ? 'selected' : '' ?>>
                                <?= $lbl ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Catatan Tambahan -->
                <div class="col-12">
                    <label class="form-label small fw-semibold text-dark">Catatan / Mnemonic (Optional)</label>
                    <textarea name="notes" class="form-control-admin" rows="2" placeholder="Trik hafalan, konteks penggunaan, atau mnemnonik..."><?= $notesVal ?></textarea>
                </div>
            </div>
        </div>

        <!-- CARD 2: CONTOH KALIMAT (FLASHCARD EXAMPLES DYNAMIC FORM) -->
        <div class="admin-card mb-4">
            <div class="admin-card-header mb-3 d-flex justify-content-between align-items-center">
                <h6 class="admin-card-title d-flex align-items-center mb-0 fw-bold text-dark">
                    <i class="bi bi-chat-quote me-2 text-primary" aria-hidden="true"></i>
                    <span>2. Contoh Kalimat & Penggunaan (flashcard_examples)</span>
                </h6>
                <button type="button" id="addExampleBtn" class="btn btn-sm btn-outline-primary rounded-2">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Contoh
                </button>
            </div>

            <div id="examplesContainer" class="d-flex flex-column gap-3">
                <?php if (!empty($examplesVal)): ?>
                    <?php foreach ($examplesVal as $idx => $ex): 
                        $exJp   = htmlspecialchars($ex['example_jp'] ?? '', ENT_QUOTES, 'UTF-8');
                        $exHira = htmlspecialchars($ex['example_hiragana'] ?? '', ENT_QUOTES, 'UTF-8');
                        $exRoma = htmlspecialchars($ex['example_romaji'] ?? '', ENT_QUOTES, 'UTF-8');
                        $exId   = htmlspecialchars($ex['example_id'] ?? '', ENT_QUOTES, 'UTF-8');
                    ?>
                        <div class="example-item p-3 bg-light rounded-3 border position-relative">
                            <button type="button" class="btn-close remove-example-btn position-absolute top-0 end-0 m-2" aria-label="Remove"></button>
                            <div class="row g-2">
                                <div class="col-12 col-md-6">
                                    <label class="form-label fs-2xs fw-semibold text-dark">Kalimat Jepang (Kanji)</label>
                                    <input type="text" name="examples[<?= $idx ?>][example_jp]" class="form-control-admin" placeholder="Contoh: 今日はいい me-2 です" value="<?= $exJp ?>">
                                </div>
                                <div class="col-12 col-md-6">
                                    <label class="form-label fs-2xs fw-semibold text-dark">Hiragana / Furigana</label>
                                    <input type="text" name="examples[<?= $idx ?>][example_hiragana]" class="form-control-admin" placeholder="Contoh: きょうはいいてんきです" value="<?= $exHira ?>">
                                </div>
                                <div class="col-12 col-md-6">
                                    <label class="form-label fs-2xs fw-semibold text-dark">Romaji</label>
                                    <input type="text" name="examples[<?= $idx ?>][example_romaji]" class="form-control-admin" placeholder="Contoh: Kyou wa ii tenki desu" value="<?= $exRoma ?>">
                                </div>
                                <div class="col-12 col-md-6">
                                    <label class="form-label fs-2xs fw-semibold text-dark">Arti (Bahasa Indonesia)</label>
                                    <input type="text" name="examples[<?= $idx ?>][example_id]" class="form-control-admin" placeholder="Contoh: Hari ini cuacanya bagus" value="<?= $exId ?>">
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="example-item p-3 bg-light rounded-3 border position-relative">
                        <button type="button" class="btn-close remove-example-btn position-absolute top-0 end-0 m-2" aria-label="Remove"></button>
                        <div class="row g-2">
                            <div class="col-12 col-md-6">
                                <label class="form-label fs-2xs fw-semibold text-dark">Kalimat Jepang (Kanji)</label>
                                <input type="text" name="examples[0][example_jp]" class="form-control-admin" placeholder="Contoh: 今日はいい天気です">
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label fs-2xs fw-semibold text-dark">Hiragana / Furigana</label>
                                <input type="text" name="examples[0][example_hiragana]" class="form-control-admin" placeholder="Contoh: きょうはいいてんきです">
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label fs-2xs fw-semibold text-dark">Romaji</label>
                                <input type="text" name="examples[0][example_romaji]" class="form-control-admin" placeholder="Contoh: Kyou wa ii tenki desu">
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label fs-2xs fw-semibold text-dark">Arti (Bahasa Indonesia)</label>
                                <input type="text" name="examples[0][example_id]" class="form-control-admin" placeholder="Contoh: Hari ini cuacanya bagus">
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- CARD 3: URUTAN POSISI (SORT ORDER SERVICE INTEGRATION) -->
        <div class="admin-card mb-4">
            <div class="admin-card-header mb-3">
                <h6 class="admin-card-title d-flex align-items-center mb-0 fw-bold text-dark">
                    <i class="bi bi-sort-numeric-down me-2 text-primary" aria-hidden="true"></i>
                    <span>3. Urutan Posisi Flashcard (Sort Order)</span>
                </h6>
            </div>

            <div class="row g-3">
                <div class="col-12 col-md-4">
                    <label class="form-label small fw-semibold text-dark">Posisi Urutan Target</label>
                    <select name="sort_order" id="sortOrderSelect" class="form-select-admin" <?= empty($levelVal) ? 'disabled' : '' ?>>
                        <?php if (empty($levelVal)): ?>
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
                        <?= empty($levelVal) 
                            ? 'Silakan pilih Level JLPT terlebih dahulu untuk mengatur posisi.' 
                            : 'Pilih nomor posisi target. Flashcard lain dalam level ini akan bergeser menyesuaikan.' 
                        ?>
                    </span>
                </div>

                <div class="col-12 col-md-8">
                    <label class="form-label small fw-semibold text-dark">Daftar Flashcard Saat Ini Dalam Level Terpilih</label>
                    <div class="p-3 bg-light rounded-2 border" style="max-height: 220px; overflow-y: auto;">
                        <ul class="list-group list-group-flush fs-xs" id="sortOrderPreview">
                            <?php if (empty($levelVal)): ?>
                                <li class="list-group-item bg-transparent py-2 px-0 border-0 text-muted d-flex align-items-center">
                                    <i class="bi bi-info-circle me-2 text-warning fs-6"></i>
                                    <span>Pilih <strong>Level JLPT</strong> di atas untuk menampilkan pratinjau urutan.</span>
                                </li>
                            <?php elseif (!empty($scopeCards)): ?>
                                <?php foreach ($scopeCards as $sc): 
                                    $isSelf = $isEdit && (int)$sc['id'] === $cardId;
                                ?>
                                    <li class="list-group-item bg-transparent d-flex justify-content-between align-items-center py-1.5 px-0 border-0">
                                        <span class="<?= $isSelf ? 'fw-bold text-primary' : 'text-dark' ?>">
                                            <i class="bi bi-grip-vertical me-1 text-muted"></i>
                                            <strong><?= (int)$sc['sort_order'] ?>.</strong> <?= htmlspecialchars($sc['kanji'], ENT_QUOTES, 'UTF-8') ?> (<?= htmlspecialchars($sc['meaning'], ENT_QUOTES, 'UTF-8') ?>)
                                        </span>
                                        <?php if ($isSelf): ?>
                                            <span class="badge bg-primary-subtle text-primary">Posisi Saat Ini</span>
                                        <?php endif; ?>
                                    </li>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <li class="list-group-item bg-transparent py-1 px-0 border-0 text-muted">
                                    Belum ada flashcard pada level ini. Kartu ini akan menjadi urutan ke-1.
                                </li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tombol Aksi -->
        <div class="d-flex justify-content-end gap-2">
            <a href="<?= BASE_URL ?>admin/flashcards" class="btn-admin btn-admin-secondary">Batal</a>
            <button type="submit" class="btn-admin btn-admin-primary">
                <i class="bi bi-save me-1"></i> Simpan Flashcard
            </button>
        </div>

    </form>
</div>

<!-- JS Engine Khusus Flashcards -->
<script src="<?= BASE_URL ?>assets/js/admin/flashcards.js?v=<?= time() ?>"></script>