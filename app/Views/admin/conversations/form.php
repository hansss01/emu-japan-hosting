<?php
/**
 * View: Form Tambah/Edit Percakapan (Interactive Chat Builder) - EMU Japan
 * File: app/Views/admin/conversations/form.php
 */

use App\Constants\ContentStatus;

$isEdit    = $isEdit ?? false;
$itemId    = (int) ($item['id'] ?? 0);
$pageTitle = $isEdit ? 'Edit Percakapan (Kaiwa)' : 'Tambah Percakapan Baru';
$actionUrl = $isEdit 
    ? BASE_URL . "admin/conversations/{$itemId}/edit" 
    : BASE_URL . "admin/conversations/create";

// Populasi Data
$old          = $_SESSION['old_input'] ?? [];
$titleVal     = htmlspecialchars($old['title'] ?? $item['title'] ?? '', ENT_QUOTES, 'UTF-8');
$descVal      = htmlspecialchars($old['description'] ?? $item['description'] ?? '', ENT_QUOTES, 'UTF-8');
$categoryVal  = (int) ($old['category_id'] ?? $item['category_id'] ?? 0);
$levelVal     = (int) ($old['level_id'] ?? $item['level_id'] ?? 0);
$estMinutes   = (int) ($old['estimated_minutes'] ?? $item['estimated_minutes'] ?? 5);
$statusVal    = (int) ($old['status'] ?? $item['status'] ?? ContentStatus::PUBLISHED);
$sortOrderVal = (int) ($old['sort_order'] ?? $item['sort_order'] ?? 1);

$linesVal     = $old['lines'] ?? $item['lines'] ?? [];

// Ekstrak Aktor Unik jika dalam Mode Edit/Old Input
$existingActors = [];
if (!empty($linesVal)) {
    foreach ($linesVal as $line) {
        $spk = trim($line['speaker'] ?? '');
        if (!empty($spk) && !in_array($spk, $existingActors)) {
            $existingActors[] = $spk;
        }
    }
}
if (empty($existingActors)) {
    $existingActors = ['Tanaka', 'Yamada']; // Default Template 2 Orang
}

$scopeItems = $scopeItems ?? [];
$maxLimit   = max(count($scopeItems) + ($isEdit ? 0 : 1), 1);

unset($_SESSION['old_input']);
?>

<style>
    .actor-badge {
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .actor-badge:hover {
        transform: translateY(-2px);
    }
    .chat-bubble-card {
        border-left: 4px solid #0d6efd;
        background-color: #ffffff;
        transition: all 0.2s ease;
    }
    .chat-bubble-card.actor-alt-1 { border-left-color: #0d6efd; } /* Blue */
    .chat-bubble-card.actor-alt-2 { border-left-color: #198754; } /* Green */
    .chat-bubble-card.actor-alt-3 { border-left-color: #fd7e14; } /* Orange */
    .chat-bubble-card.actor-alt-4 { border-left-color: #6f42c1; } /* Purple */
</style>

<div class="quizzes-container" 
     data-base-url="<?= BASE_URL ?>"
     data-is-edit="<?= $isEdit ? '1' : '0' ?>"
     data-current-id="<?= $itemId ?>">

    <!-- Header Halaman -->
    <div class="admin-page-header">
        <div class="title-group">
            <h1 class="d-flex align-items-center">
                <i class="bi bi-chat-dots text-primary me-2" aria-hidden="true"></i>
                <span><?= $pageTitle ?></span>
            </h1>
            <p>Atur judul, kategori, template aktor penutur, dan susunan dialog percakapan visual.</p>
        </div>

        <div class="admin-page-actions">
            <a href="<?= BASE_URL ?>admin/conversations" class="btn-admin btn-admin-secondary">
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
    <form method="POST" action="<?= $actionUrl ?>" id="conversationForm">
        
        <!-- CARD 1: INFORMASI UTAMA PERCAKAPAN -->
        <div class="admin-card mb-4">
            <div class="admin-card-header mb-3">
                <h6 class="admin-card-title d-flex align-items-center mb-0 fw-bold text-dark">
                    <i class="bi bi-pencil-square me-2 text-primary" aria-hidden="true"></i>
                    <span>1. Informasi Utama Percakapan</span>
                </h6>
            </div>

            <div class="row g-3">
                <!-- Judul -->
                <div class="col-12 col-md-6">
                    <label class="form-label small fw-semibold text-dark">
                        Judul Percakapan <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="title" class="form-control-admin" placeholder="Contoh: Perkenalan di Kantor Baru" value="<?= $titleVal ?>" required autofocus>
                </div>

                <!-- Kategori -->
                <div class="col-6 col-md-3">
                    <label class="form-label small fw-semibold text-dark">
                        Kategori Percakapan <span class="text-danger">*</span>
                    </label>
                    <select name="category_id" id="categorySelect" class="form-select-admin" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php if (!empty($categories)): ?>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= (int)$cat['id'] ?>" <?= $categoryVal === (int)$cat['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($cat['title'], ENT_QUOTES, 'UTF-8') ?>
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

                <!-- Estimasi Menit -->
                <div class="col-6 col-md-3">
                    <label class="form-label small fw-semibold text-dark">Estimasi Durasi (Menit)</label>
                    <input type="number" name="estimated_minutes" class="form-control-admin" min="1" max="120" value="<?= $estMinutes ?>">
                </div>

                <!-- Status Publikasi -->
                <div class="col-6 col-md-3">
                    <label class="form-label small fw-semibold text-dark">Status Publikasi</label>
                    <select name="status" class="form-select-admin">
                        <?php foreach (ContentStatus::options() as $val => $lbl): ?>
                            <option value="<?= $val ?>" <?= $statusVal === $val ? 'selected' : '' ?>>
                                <?= $lbl ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Deskripsi -->
                <div class="col-12">
                    <label class="form-label small fw-semibold text-dark">Deskripsi Ringkas</label>
                    <textarea name="description" class="form-control-admin" rows="2" placeholder="Skenario atau konteks situasi percakapan ini..."><?= $descVal ?></textarea>
                </div>
            </div>
        </div>

        <!-- CARD 2: MANAJEMEN AKTOR & CHAT BUILDER (INTERAKTIF) -->
        <div class="admin-card mb-4">
            <div class="admin-card-header mb-3 border-bottom pb-3">
                <h6 class="admin-card-title d-flex align-items-center mb-0 fw-bold text-dark">
                    <i class="bi bi-people me-2 text-primary" aria-hidden="true"></i>
                    <span>2. Template & Manajemen Penutur (Aktor)</span>
                </h6>
            </div>

            <!-- Preset Template Quick Choice -->
            <div class="row g-3 mb-4 align-items-center bg-light p-3 rounded-3 border mx-0">
                <div class="col-12 col-md-4">
                    <label class="form-label fs-2xs fw-bold text-dark mb-1">PILIH TEMPLATE PENUTUR:</label>
                    <select id="presetTemplateSelect" class="form-select-admin">
                        <option value="2_tanaka_yamada">2 Orang: Tanaka & Yamada</option>
                        <option value="2_pelayan_pembeli">2 Orang: Pelayan & Pembeli</option>
                        <option value="3_orang">3 Orang: Tanaka, Yamada & Sato</option>
                        <option value="custom">Custom (Atur Sendiri)</option>
                    </select>
                </div>
                <div class="col-12 col-md-8">
                    <label class="form-label fs-2xs fw-bold text-dark mb-1">DAFTAR AKTOR AKTIF (KLIK UNTUK TAMBAH BALON CHAT):</label>
                    <div class="d-flex flex-wrap gap-2 align-items-center" id="actorsBadgeList">
                        <!-- Rendered by JS -->
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold fs-xs text-dark mb-0">
                    <i class="bi bi-chat-left-text me-1 text-primary"></i> Susunan Balon Chat Percakapan
                </h6>
                <span class="text-muted fs-2xs">Klik salah satu aktor di atas untuk menambah balon chat baru.</span>
            </div>

          <!-- CARD 2: MANAJEMEN AKTOR & CHAT BUILDER (INTERAKTIF) -->
        <div class="admin-card mb-4">
            <div class="admin-card-header mb-3 border-bottom pb-3">
                <h6 class="admin-card-title d-flex align-items-center mb-0 fw-bold text-dark">
                    <i class="bi bi-people me-2 text-primary" aria-hidden="true"></i>
                    <span>2. Template & Manajemen Penutur (Aktor)</span>
                </h6>
            </div>

            <!-- Preset Template & Daftar Aktor Aktif -->
            <div class="row g-3 mb-4 align-items-center bg-light p-3 rounded-3 border mx-0">
                <div class="col-12 col-md-4">
                    <label class="form-label fs-2xs fw-bold text-dark mb-1">PILIH TEMPLATE PENUTUR:</label>
                    <select id="presetTemplateSelect" class="form-select-admin">
                        <option value="2_tanaka_yamada">2 Orang: Tanaka & Yamada</option>
                        <option value="2_pelayan_pembeli">2 Orang: Pelayan & Pembeli</option>
                        <option value="3_orang">3 Orang: Tanaka, Yamada & Sato</option>
                        <option value="custom">Custom (Atur Sendiri)</option>
                    </select>
                </div>
                <div class="col-12 col-md-8">
                    <label class="form-label fs-2xs fw-bold text-dark mb-1">DAFTAR AKTOR AKTIF (KLIK UNTUK TAMBAH BALON CHAT):</label>
                    <div class="d-flex flex-wrap gap-2 align-items-center" id="actorsBadgeList">
                        <!-- Rendered via JS -->
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold fs-xs text-dark mb-0">
                    <i class="bi bi-chat-left-text me-1 text-primary"></i> Susunan Balon Chat Percakapan
                </h6>
                <span class="text-muted fs-2xs">Klik salah satu aktor di atas untuk menambah balon chat baru.</span>
            </div>

            <!-- Container Chat Bubbles -->
            <div id="linesContainer" class="d-flex flex-column gap-3 min-vh-20">
                <?php if (!empty($linesVal)): ?>
                    <?php foreach ($linesVal as $idx => $line): 
                        $spk  = htmlspecialchars($line['speaker'] ?? 'Tanaka', ENT_QUOTES, 'UTF-8');
                        $jp   = htmlspecialchars($line['japanese'] ?? '', ENT_QUOTES, 'UTF-8');
                        $hira = htmlspecialchars($line['kana'] ?? '', ENT_QUOTES, 'UTF-8');
                        $roma = htmlspecialchars($line['romaji'] ?? '', ENT_QUOTES, 'UTF-8');
                        $indo = htmlspecialchars($line['indonesia'] ?? '', ENT_QUOTES, 'UTF-8');
                    ?>
                        <div class="chat-bubble-card p-3 rounded-3 shadow-sm position-relative line-item">
                            <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                                <span class="badge bg-primary text-white fw-semibold fs-xs line-speaker-badge">
                                    <i class="bi bi-person-fill me-1"></i><span class="speaker-text"><?= $spk ?></span>
                                </span>
                                <div class="d-flex gap-2 align-items-center">
                                    <button type="button" class="btn btn-sm btn-link text-muted p-0 move-up-btn" title="Geser Ke Atas"><i class="bi bi-arrow-up-circle fs-6"></i></button>
                                    <button type="button" class="btn btn-sm btn-link text-muted p-0 move-down-btn" title="Geser Ke Bawah"><i class="bi bi-arrow-down-circle fs-6"></i></button>
                                    <button type="button" class="btn-close remove-line-btn ms-2" aria-label="Remove"></button>
                                </div>
                            </div>
                            <input type="hidden" name="lines[<?= $idx ?>][speaker]" class="speaker-input" value="<?= $spk ?>">
                            
                            <div class="row g-2">
                                <div class="col-12 col-md-6">
                                    <label class="form-label fs-2xs fw-semibold text-dark">Kalimat Jepang (Kanji)</label>
                                    <input type="text" name="lines[<?= $idx ?>][japanese]" class="form-control-admin fw-bold" placeholder="Contoh: 初めまして、田中です。" value="<?= $jp ?>" required>
                                </div>
                                <div class="col-12 col-md-6">
                                    <label class="form-label fs-2xs fw-semibold text-dark">Kana / Furigana</label>
                                    <input type="text" name="lines[<?= $idx ?>][kana]" class="form-control-admin" placeholder="Contoh: はじめまして、たなかです。" value="<?= $hira ?>">
                                </div>
                                <div class="col-12 col-md-6">
                                    <label class="form-label fs-2xs fw-semibold text-dark">Romaji</label>
                                    <input type="text" name="lines[<?= $idx ?>][romaji]" class="form-control-admin" placeholder="Contoh: Hajimemashite, Tanaka desu." value="<?= $roma ?>">
                                </div>
                                <div class="col-12 col-md-6">
                                    <label class="form-label fs-2xs fw-semibold text-dark">Terjemahan Indonesia</label>
                                    <input type="text" name="lines[<?= $idx ?>][indonesia]" class="form-control-admin" placeholder="Contoh: Salam kenal, saya Tanaka." value="<?= $indo ?>">
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <!-- MODAL SEDERHANA TAMBAH AKTOR BARU -->
        <div class="modal fade" id="addActorModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-sm">
                <div class="modal-content border-0 shadow">
                    <div class="modal-header py-2.5 bg-light border-bottom">
                        <h6 class="modal-title fw-bold fs-xs text-dark d-flex align-items-center mb-0">
                            <i class="bi bi-person-plus text-primary me-2 fs-6"></i>
                            <span>Tambah Penutur Baru</span>
                        </h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-3">
                        <label class="form-label fs-2xs fw-semibold text-dark">Nama Penutur / Aktor</label>
                        <input type="text" id="newActorInput" class="form-control-admin" placeholder="Contoh: Sato / Guruu" maxlength="30" autocomplete="off">
                    </div>
                    <div class="modal-footer py-2 bg-light border-top d-flex gap-2">
                        <button type="button" class="btn-admin btn-admin-secondary text-xs w-50" data-bs-dismiss="modal">Batal</button>
                        <button type="button" class="btn-admin btn-admin-primary text-xs w-50" id="confirmAddActorBtn">Tambah</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- CARD 3: URUTAN POSISI PERCAKAPAN -->
        <div class="admin-card mb-4">
            <div class="admin-card-header mb-3">
                <h6 class="admin-card-title d-flex align-items-center mb-0 fw-bold text-dark">
                    <i class="bi bi-sort-numeric-down me-2 text-primary" aria-hidden="true"></i>
                    <span>3. Urutan Posisi Percakapan (Sort Order)</span>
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
                            ? 'Silakan pilih Kategori Percakapan terlebih dahulu untuk mengatur posisi.' 
                            : 'Pilih nomor posisi target. Percakapan lain dalam kategori ini akan bergeser menyesuaikan.' 
                        ?>
                    </span>
                </div>

                <div class="col-12 col-md-8">
                    <label class="form-label small fw-semibold text-dark">Daftar Percakapan Saat Ini Dalam Kategori Terpilih</label>
                    <div class="p-3 bg-light rounded-2 border" style="max-height: 220px; overflow-y: auto;">
                        <ul class="list-group list-group-flush fs-xs" id="sortOrderPreview">
                            <?php if (empty($categoryVal)): ?>
                                <li class="list-group-item bg-transparent py-2 px-0 border-0 text-muted d-flex align-items-center">
                                    <i class="bi bi-info-circle me-2 text-warning fs-6"></i>
                                    <span>Pilih <strong>Kategori Percakapan</strong> di atas untuk menampilkan pratinjau urutan.</span>
                                </li>
                            <?php elseif (!empty($scopeItems)): ?>
                                <?php foreach ($scopeItems as $sc): 
                                    $isSelf = $isEdit && (int)$sc['id'] === $itemId;
                                ?>
                                    <li class="list-group-item bg-transparent d-flex justify-content-between align-items-center py-1.5 px-0 border-0">
                                        <span class="<?= $isSelf ? 'fw-bold text-primary' : 'text-dark' ?>">
                                            <i class="bi bi-grip-vertical me-1 text-muted"></i>
                                            <strong><?= (int)$sc['sort_order'] ?>.</strong> <?= htmlspecialchars($sc['title'], ENT_QUOTES, 'UTF-8') ?>
                                        </span>
                                        <?php if ($isSelf): ?>
                                            <span class="badge bg-primary-subtle text-primary">Posisi Saat Ini</span>
                                        <?php endif; ?>
                                    </li>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <li class="list-group-item bg-transparent py-1 px-0 border-0 text-muted">
                                    Belum ada percakapan pada kategori ini. Percakapan ini akan menjadi urutan ke-1.
                                </li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tombol Aksi -->
        <div class="d-flex justify-content-end gap-2">
            <a href="<?= BASE_URL ?>admin/conversations" class="btn-admin btn-admin-secondary">Batal</a>
            <button type="submit" class="btn-admin btn-admin-primary">
                <i class="bi bi-save me-1"></i> Simpan Percakapan
            </button>
        </div>

    </form>
</div>

<!-- passing initial actors -->
<script>
    window.initialActors = <?= json_encode($existingActors) ?>;
</script>

<!-- JS Engine Khusus Conversations -->
<script src="<?= BASE_URL ?>assets/js/admin/conversations.js?v=<?= time() ?>"></script>