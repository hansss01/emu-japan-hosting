<?php
/**
 * View Partial: List Panduan Praktis Memanjang Vertikal (EMU Japan Standard - Clean Minimalist)
 * File: app/Views/how-to/items.php
 */
$baseUrl = rtrim(BASE_URL ?? '', '/');
?>

<div class="col-12">
    <?php if (!empty($items)): ?>
        <div class="d-flex flex-column gap-3">
            <?php foreach ($items as $index => $item): ?>
                <?php $isCompleted = !empty($item['is_completed']); ?>
                
                <div class="card border-0 rounded-emu-lg shadow-emu-sm bg-white overflow-hidden transition-all hover-translate-y howto-item-card mb-2"
                     data-status="<?= $isCompleted ? 'completed' : 'uncompleted' ?>"
                     style="background-color: var(--emu-white, #FFFFFF); border: 1px solid rgba(0, 0, 0, 0.04);">
                    <div class="card-body p-3.5 p-md-4">
                        <div class="d-flex align-items-center justify-content-between gap-3">
                            
                            <!-- Sisi Kiri & Tengah: Nomor + Detail Teks (Tanpa Badge Atas) -->
                            <div class="d-flex align-items-center gap-3.5 flex-grow-1 min-w-0 overflow-hidden">
                                <div class="howto-icon-box flex-shrink-0 rounded-circle flex-center fw-bold fs-6" style="width: 48px; height: 48px; min-width: 48px; background-color: var(--emu-red-light, #FBEAE8); color: var(--emu-red, #9D0B03);">
                                    <?= sprintf('%02d', $index + 1) ?>
                                </div>
                                <div class="flex-grow-1 min-w-0 overflow-hidden">
                                    <h5 class="fw-bold mb-1 h6 text-truncate" style="color: var(--emu-text, #212529);">
                                        <a href="<?= $baseUrl ?>/how-to/<?= function_exists('e') ? e($item['slug']) : htmlspecialchars((string)$item['slug'], ENT_QUOTES, 'UTF-8') ?>" class="text-dark text-decoration-none stretched-link">
                                            <?= function_exists('e') ? e($item['title']) : htmlspecialchars((string)$item['title'], ENT_QUOTES, 'UTF-8') ?>
                                        </a>
                                    </h5>
                                    <?php if (!empty($item['description'])): ?>
                                        <p class="text-muted small mb-0 text-truncate" style="color: var(--emu-text-muted, #6C757D);">
                                            <?= function_exists('e') ? e($item['description']) : htmlspecialchars((string)$item['description'], ENT_QUOTES, 'UTF-8') ?>
                                        </p>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Sisi Kanan Minimalis: Indikator Status Ceklis / Panah Terkunci (Anti-Geser) -->
                            <div class="flex-shrink-0 position-relative z-2 ps-2 ms-auto">
                                <?php if ($isCompleted): ?>
                                    <div class="howto-status-icon bg-success bg-opacity-10 text-success rounded-circle flex-center flex-shrink-0" style="width: 40px; height: 40px; min-width: 40px;" title="Telah Dipelajari">
                                        <i class="bi bi-check-circle-fill fs-5"></i>
                                    </div>
                                <?php else: ?>
                                    <div class="howto-status-icon rounded-circle flex-center flex-shrink-0 transition-all" style="width: 40px; height: 40px; min-width: 40px; background-color: var(--emu-surface-soft, #F1F3F5); color: var(--emu-red, #9D0B03);">
                                        <i class="bi bi-chevron-right fs-6 arrow-icon"></i>
                                    </div>
                                <?php endif; ?>
                            </div>

                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="card border-0 rounded-emu-lg shadow-emu-sm bg-white p-5 text-center">
            <i class="bi bi-journal-x fs-1 text-muted opacity-50 mb-3"></i>
            <h5 class="fw-bold text-dark mb-1">Panduan Belum Tersedia</h5>
            <p class="text-muted small mb-0">Belum ada materi panduan praktis yang diterbitkan saat ini.</p>
        </div>
    <?php endif; ?>
</div>

<style>
/* Efek Interaktif Hover Kartu How-To */
.howto-item-card {
    transition: transform 0.2s cubic-bezier(0.4, 0, 0.2, 1), box-shadow 0.2s ease, border-color 0.2s ease;
}

.howto-item-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.05) !important;
    border-color: rgba(0, 0, 0, 0.08) !important;
}

.howto-item-card:hover .arrow-icon {
    transform: translateX(3px);
}

.arrow-icon {
    transition: transform 0.2s ease;
}
</style>