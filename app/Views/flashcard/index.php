<?php
/**
 * View: Flashcard Index (EMU Japan Standard)
 * File: app/Views/flashcard/index.php
 */
$baseUrl  = rtrim(BASE_URL ?? '', '/');
$resetUrl = function_exists('url') ? url('flashcard/reset?level=' . urlencode($selectedLevel ?? 'ALL')) : $baseUrl . '/flashcard/reset?level=' . urlencode($selectedLevel ?? 'ALL');
?>

<div class="container-emu" id="flashcard-container">

    <!-- Flash Message Notifikasi Sukses Reset -->
    <?php if (!empty($_SESSION['flash_message'])): ?>
        <div class="alert alert-success alert-dismissible fade show rounded-4 shadow-sm border-0 mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            <?= function_exists('e') ? e($_SESSION['flash_message']) : htmlspecialchars($_SESSION['flash_message']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['flash_message']); ?>
    <?php endif; ?>

    <!-- Header & Progress Statistik Terintegrasi -->
    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
        <div class="d-flex justify-content-between align-items-center mb-2 w-100">
            <div>
                <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3 py-1 fw-semibold small mb-2 d-inline-flex align-items-center">
                    <i class="bi bi-bar-chart-line me-1"></i> Progres Belajar
                </span>
                <h4 class="mb-1 fw-bold text-dark fs-4 d-flex align-items-center gap-2">
                    <i class="bi bi-journals text-danger"></i> Flashcard Kanji
                </h4>
                <p class="text-muted mb-0 small">
                    <strong id="global-learned-count"><?= (int)($learnedCount ?? 0) ?></strong> dari <strong id="global-total-count"><?= (int)($totalKanjiOverall ?? 0) ?></strong> Kanji Telah Dipelajari
                </p>
            </div>
            <div class="text-end">
                <span id="global-percent-display" class="fs-4 fw-bold text-success"><?= (int)($progressPercent ?? 0) ?>%</span>
                <span class="text-muted small d-block">Selesai</span>
            </div>
        </div>

        <!-- Progress Bar -->
        <div class="progress global-progress-bar mt-3 bg-light" style="height: 8px; border-radius: 8px;">
            <div id="progress-bar-fill" 
                 class="progress-bar bg-success rounded-pill transition-all" 
                 role="progressbar" 
                 style="width: <?= (int)($progressPercent ?? 0) ?>%;" 
                 aria-valuenow="<?= (int)($progressPercent ?? 0) ?>" 
                 aria-valuemin="0" 
                 aria-valuemax="100">
            </div>
        </div>
    </div>

<!-- Filter Form (Menembak Route Utama /flashcard via AJAX) -->
    <div class="flashcard-filter-bar mb-4">
        <div class="card border-0 rounded-emu-lg bg-emu-surface p-3 shadow-emu-sm transition-all">
            
            <!-- Mobile Toggle Bar (< 768px) -->
            <button type="button" 
                    class="d-flex d-md-none align-items-center justify-content-between w-100 bg-transparent border-0 p-0 text-start shadow-none" 
                    data-bs-toggle="collapse" 
                    data-bs-target="#mobileFlashcardFilterCollapse" 
                    aria-expanded="false" 
                    aria-controls="mobileFlashcardFilterCollapse">
                <div class="d-flex align-items-center gap-2.5">
                    <span class="icon-box-sm bg-emu-red-light text-emu-red rounded-circle flex-center" style="width: 32px; height: 32px;">
                        <i class="bi bi-funnel-fill extra-small"></i>
                    </span>
                    <span class="fw-semibold text-dark small">Filter & Pengaturan Flashcard</span>
                </div>
                <i class="bi bi-chevron-down text-emu-muted extra-small transition-transform filter-chevron"></i>
            </button>

            <!-- Filter Form Body (Bersih Tanpa Garis Border Pemisah) -->
            <div class="collapse d-md-block" id="mobileFlashcardFilterCollapse">
                <form id="flashcardFilterForm" method="GET" action="<?= function_exists('url') ? url('flashcard') : $baseUrl . '/flashcard' ?>">
                    <input type="hidden" name="index" id="cardIndexInput" value="<?= (int)($currentIndex ?? 0) ?>">

                    <div class="d-flex flex-column flex-md-row align-items-stretch align-items-md-center justify-content-between gap-3 pt-3 pt-md-0 mt-2 mt-md-0">
                        
                        <!-- Label Kiri (Desktop Only) -->
                        <div class="d-none d-md-flex align-items-center gap-2 text-dark small fw-semibold flex-shrink-0">
                            <i class="bi bi-funnel-fill text-emu-red"></i>
                            <span>Filter:</span>
                        </div>

                        <!-- Control Dropdowns & Options dengan Spasi Lega -->
                        <div class="filter-group-wrapper d-flex flex-column flex-md-row align-items-stretch align-items-md-center gap-2.5 w-100 justify-content-md-end">
                            
                            <!-- 1. Filter Level JLPT -->
                            <div class="filter-select-wrapper">
                                <select id="levelSelect" class="form-select form-select-sm rounded-emu-pill fw-medium text-emu-secondary border-0 bg-emu-soft shadow-none px-3" name="level">
                                    <option value="ALL" <?= ($selectedLevel ?? 'ALL') === 'ALL' ? 'selected' : '' ?>>Semua Level</option>
                                    <option value="N5" <?= ($selectedLevel ?? '') === 'N5' ? 'selected' : '' ?>>JLPT N5</option>
                                    <option value="N4" <?= ($selectedLevel ?? '') === 'N4' ? 'selected' : '' ?>>JLPT N4</option>
                                    <option value="N3" <?= ($selectedLevel ?? '') === 'N3' ? 'selected' : '' ?>>JLPT N3</option>
                                    <option value="N2" <?= ($selectedLevel ?? '') === 'N2' ? 'selected' : '' ?>>JLPT N2</option>
                                    <option value="N1" <?= ($selectedLevel ?? '') === 'N1' ? 'selected' : '' ?>>JLPT N1</option>
                                </select>
                            </div>

                            <!-- 2. Filter Status Belajar -->
                            <div class="filter-select-wrapper">
                                <select id="statusSelect" class="form-select form-select-sm rounded-emu-pill fw-medium text-emu-secondary border-0 bg-emu-soft shadow-none px-3" name="status">
                                    <option value="all" <?= ($selectedStatus ?? 'all') === 'all' ? 'selected' : '' ?>>Semua Status</option>
                                    <option value="unlearned" <?= ($selectedStatus ?? '') === 'unlearned' ? 'selected' : '' ?>>Belum Dipelajari</option>
                                    <option value="learned" <?= ($selectedStatus ?? '') === 'learned' ? 'selected' : '' ?>>Telah Dipelajari</option>
                                </select>
                            </div>

                            <!-- 3. Toggle Mode Acak (Diselaraskan Bentuk Pill-nya) -->
                            <div class="filter-switch-wrapper d-flex align-items-center justify-content-between justify-content-md-center px-3 py-2 rounded-emu-pill bg-emu-soft">
                                <label class="form-check-label fw-medium text-emu-secondary small cursor-pointer order-2 order-md-1" for="shuffleToggle">Mode Acak</label>
                                <input class="form-check-input cursor-pointer order-1 order-md-2 ms-md-2 mt-0 shadow-none" type="checkbox" name="shuffle" value="1" id="shuffleToggle" <?= !empty($isShuffle) ? 'checked' : '' ?>>
                            </div>

                            <!-- 4. Tombol Reset Progress -->
                            <div class="filter-btn-wrapper">
                                <button type="button" 
                                        onclick="confirmResetProgress('<?= function_exists('e') ? e($resetUrl) : htmlspecialchars($resetUrl) ?>', '<?= function_exists('e') ? e($selectedLevel ?? 'ALL') : htmlspecialchars($selectedLevel ?? 'ALL') ?>')" 
                                        class="btn btn-sm btn-outline-danger rounded-emu-pill w-100 py-2 fw-semibold shadow-none small d-flex align-items-center justify-content-center gap-1.5 px-3">
                                    <i class="bi bi-arrow-counterclockwise"></i> <span>Reset Progres</span>
                                </button>
                            </div>

                        </div>

                    </div>
                </form>
            </div>

        </div>
    </div>

<style>
/* Animasi Chevron Toggle Mobile */
.flashcard-filter-bar [aria-expanded="true"] .filter-chevron {
    transform: rotate(180deg);
}
.flashcard-filter-bar .filter-chevron {
    transition: transform 0.25s ease;
}

/* Penataan Wrapper Filter Agar Rapi dan Responsif */
.filter-group-wrapper {
    gap: 0.75rem !important;
}

.filter-select-wrapper,
.filter-switch-wrapper,
.filter-btn-wrapper {
    width: 100%;
}

@media (min-width: 768px) {
    .filter-select-wrapper {
        width: auto;
        min-width: 150px;
    }
    .filter-switch-wrapper {
        width: auto;
        min-width: 125px;
    }
    .filter-btn-wrapper {
        width: auto;
    }
}

.filter-select-wrapper select {
    font-size: 0.8125rem;
    cursor: pointer;
    height: 38px;
    border: none !important;
    outline: none !important;
    transition: background-color 0.2s cubic-bezier(0.4, 0, 0.2, 1);
}

.filter-select-wrapper select:focus {
    background-color: var(--emu-red-light, #FBEAE8) !important;
    color: var(--emu-red, #9D0B03) !important;
    box-shadow: none !important;
}

.filter-switch-wrapper {
    font-size: 0.8125rem;
    height: 38px;
    border: none !important;
}

.filter-switch-wrapper .form-check-input {
    cursor: pointer;
    width: 2.25em;
    height: 1.15em;
}

.filter-switch-wrapper .form-check-input:checked {
    background-color: var(--emu-red, #9D0B03);
    border-color: var(--emu-red, #9D0B03);
}
</style>

    <!-- Sub-View Flashcard Scene Container -->
    <div id="flashcard-scene-container" class="w-100">
        <?php include __DIR__ . '/show.php'; ?>
    </div>

</div>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
function confirmResetProgress(resetUrl, level) {
    const levelText = level === 'ALL' ? 'SELURUH Level' : `Level ${level}`;

    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: 'Reset Progres Belajar?',
            html: `Apakah Anda yakin ingin mengembalikan progres <strong>${levelText}</strong> ke <strong>0%</strong>? Tindakan ini tidak dapat dibatalkan.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '<i class="bi bi-trash-fill me-1"></i> Ya, Reset Sekarang!',
            cancelButtonText: 'Batal',
            customClass: {
                popup: 'rounded-4 shadow',
                confirmButton: 'rounded-pill px-4',
                cancelButton: 'rounded-pill px-4'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = resetUrl;
            }
        });
    } else {
        if (confirm(`Apakah Anda yakin ingin me-reset progres ${levelText} ke 0%?`)) {
            window.location.href = resetUrl;
        }
    }
}
</script>