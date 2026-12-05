<?php
/**
 * View: Detail Flashcard - EMU Japan
 * File: app/Views/admin/flashcards/show.php
 */

use App\Constants\ContentStatus;

$statusVal = (int) ($flashcard['status'] ?? ContentStatus::DRAFT);
$baseUrl   = rtrim(BASE_URL, '/');
?>

<div class="quizzes-container">
    <!-- Header Page -->
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 gap-3">
        <div>
            <h1 class="h3 fw-bold mb-1 text-dark d-flex align-items-center">
                <i class="bi bi-card-heading text-primary me-2"></i>
                <span>Detail Flashcard</span>
            </h1>
            <p class="text-muted small mb-0">Informasi detail aksara, cara baca, dan contoh penggunaan kalimat.</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="<?= $baseUrl ?>/admin/flashcards" class="btn btn-outline-secondary btn-sm fw-medium d-inline-flex align-items-center gap-1.5 rounded-2">
                <i class="bi bi-arrow-left"></i>
                <span>Kembali</span>
            </a>
            <a href="<?= $baseUrl ?>/admin/flashcards/<?= (int)$flashcard['id'] ?>/edit" class="btn btn-primary btn-sm fw-medium d-inline-flex align-items-center gap-1.5 rounded-2 shadow-sm">
                <i class="bi bi-pencil"></i>
                <span>Edit Flashcard</span>
            </a>
        </div>
    </div>

    <div class="row g-4">
        <!-- Visual Card (Kanji & Level) -->
        <div class="col-12 col-lg-4">
            <div class="card border-0 shadow-sm rounded-3 text-center p-4 mb-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-3 py-1 fw-bold">
                        <?= htmlspecialchars($flashcard['level_name'] ?? 'JLPT', ENT_QUOTES, 'UTF-8') ?>
                    </span>
                    <span class="badge <?= ContentStatus::badgeClass($statusVal) ?> border rounded-pill px-3 py-1">
                        <i class="bi <?= ContentStatus::icon($statusVal) ?> me-1"></i>
                        <?= ContentStatus::label($statusVal) ?>
                    </span>
                </div>

                <!-- Aksara Kanji Besar -->
                <div class="my-2 py-4 bg-light rounded-3 border">
                    <span class="display-1 fw-bold text-dark d-block mb-1" style="font-family: 'Noto Sans JP', sans-serif;">
                        <?= htmlspecialchars($flashcard['kanji'], ENT_QUOTES, 'UTF-8') ?>
                    </span>
                    <h5 class="text-muted fw-normal mb-0"><?= htmlspecialchars($flashcard['hiragana'] ?? '-', ENT_QUOTES, 'UTF-8') ?></h5>
                </div>

                <h4 class="fw-bold text-dark mt-2 mb-1"><?= htmlspecialchars($flashcard['meaning'], ENT_QUOTES, 'UTF-8') ?></h4>
                <p class="text-muted extra-small mb-0">Urutan Tampil: #<?= (int) ($flashcard['sort_order'] ?? 1) ?></p>
            </div>
        </div>

        <!-- Cara Baca & Contoh Kalimat -->
        <div class="col-12 col-lg-8">
            <div class="card border-0 shadow-sm rounded-3 mb-4">
                <div class="card-header bg-white border-0 pt-3 px-4">
                    <h6 class="fw-bold mb-0 text-dark">Cara Baca & Catatan</h6>
                </div>
                <div class="card-body p-4 pt-1">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="p-3 rounded-2 bg-light border">
                                <span class="text-muted extra-small d-block fw-bold text-uppercase mb-1">Onyomi (音読み)</span>
                                <span class="fs-6 fw-bold text-dark"><?= htmlspecialchars($flashcard['onyomi'] ?? '-', ENT_QUOTES, 'UTF-8') ?></span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 rounded-2 bg-light border">
                                <span class="text-muted extra-small d-block fw-bold text-uppercase mb-1">Kunyomi (訓読み)</span>
                                <span class="fs-6 fw-bold text-dark"><?= htmlspecialchars($flashcard['kunyomi'] ?? '-', ENT_QUOTES, 'UTF-8') ?></span>
                            </div>
                        </div>
                        <?php if (!empty($flashcard['notes'])): ?>
                            <div class="col-12 mt-2">
                                <span class="text-muted extra-small d-block fw-bold text-uppercase mb-1">Catatan / Mnemonik</span>
                                <div class="p-3 rounded-2 bg-warning-subtle text-dark border border-warning-subtle small">
                                    <?= nl2br(htmlspecialchars($flashcard['notes'], ENT_QUOTES, 'UTF-8')) ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Contoh Kalimat (Diselaraskan nama kolom DB) -->
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-white border-0 pt-3 px-4 d-flex align-items-center justify-content-between">
                    <h6 class="fw-bold mb-0 text-dark">Daftar Contoh Kalimat</h6>
                    <span class="badge bg-secondary-subtle text-secondary rounded-pill">
                        <?= count($flashcard['examples'] ?? []) ?> Kalimat
                    </span>
                </div>
                <div class="card-body p-4 pt-1">
                    <?php if (!empty($flashcard['examples'])): ?>
                        <div class="list-group list-group-flush">
                            <?php foreach ($flashcard['examples'] as $idx => $ex): ?>
                                <div class="list-group-item px-0 py-3 border-bottom">
                                    <div class="d-flex align-items-start">
                                        <span class="badge bg-light text-dark border rounded-circle me-3 mt-1" style="width: 26px; height: 26px; line-height: 16px;">
                                            <?= $idx + 1 ?>
                                        </span>
                                        <div class="flex-grow-1">
                                            <!-- Teks Jepang (example_jp) -->
                                            <h6 class="fw-bold text-dark mb-1 fs-6" style="font-family: 'Noto Sans JP', sans-serif;">
                                                <?= htmlspecialchars($ex['example_jp'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                                <?php if (!empty($ex['example_hiragana'])): ?>
                                                    <span class="text-muted fs-7 fw-normal ms-1">(<?= htmlspecialchars($ex['example_hiragana'], ENT_QUOTES, 'UTF-8') ?>)</span>
                                                <?php endif; ?>
                                            </h6>

                                            <!-- Romaji (example_romaji) -->
                                            <?php if (!empty($ex['example_romaji'])): ?>
                                                <p class="text-muted extra-small mb-1 font-monospace"><?= htmlspecialchars($ex['example_romaji'], ENT_QUOTES, 'UTF-8') ?></p>
                                            <?php endif; ?>

                                            <!-- Arti Bahasa Indonesia (example_id) -->
                                            <p class="text-secondary mb-0 small fw-medium"><?= htmlspecialchars($ex['example_id'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-4 text-muted">
                            <i class="bi bi-chat-square-dots fs-2 d-block mb-2"></i>
                            Belum ada contoh kalimat untuk flashcard ini.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>