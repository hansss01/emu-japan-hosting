<?php
/**
 * View Partial: List Artikel Memanjang Vertikal (EMU Japan Standard - Clean Numbered)
 * File: app/Views/articles/items.php
 */
$baseUrl = rtrim(BASE_URL ?? '', '/');
?>

<div class="col-12">
    <?php if (!empty($articles)): ?>
        <div class="d-flex flex-column gap-3">
            <?php foreach ($articles as $index => $art): ?>
                <?php $isCompleted = !empty($art['is_completed']); ?>
                
                <div class="card border-0 rounded-emu-lg shadow-emu-sm bg-white overflow-hidden transition-all hover-translate-y article-item-card mb-2"
                     data-status="<?= $isCompleted ? 'completed' : 'uncompleted' ?>"
                     data-level="<?= htmlspecialchars($art['level'] ?? 'all', ENT_QUOTES, 'UTF-8') ?>"
                     style="background-color: var(--emu-white, #FFFFFF); border: 1px solid rgba(0, 0, 0, 0.04);">
                    <div class="card-body p-3.5 p-md-4">
                        <div class="d-flex align-items-center justify-content-between gap-3">
                            
                            <!-- Sisi Kiri & Tengah: Nomor Urut + Detail Teks (Tanpa Ikon & Tanpa Badge Atas) -->
                            <div class="d-flex align-items-center gap-3.5 flex-grow-1 min-w-0 overflow-hidden">
                                <div class="article-index-box flex-shrink-0 rounded-circle flex-center fw-bold fs-6" style="width: 48px; height: 48px; min-width: 48px; background-color: var(--emu-red-light, #FBEAE8); color: var(--emu-red, #9D0B03);">
                                    <?= sprintf('%02d', $index + 1) ?>
                                </div>
                                <div class="flex-grow-1 min-w-0 overflow-hidden">
                                    <!-- Meta Info (Level JLPT & Tanggal) -->
                                    <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                        <?php if (!empty($art['level'])): ?>
                                            <span class="badge bg-secondary bg-opacity-15 text-secondary rounded-emu-pill px-2 py-0.5 extra-small">
                                                JLPT <?= htmlspecialchars($art['level'], ENT_QUOTES, 'UTF-8') ?>
                                            </span>
                                        <?php endif; ?>
                                        <?php if (!empty($art['published_at'])): ?>
                                            <span class="text-muted extra-small">
                                                <i class="bi bi-calendar3 me-1"></i><?= date('d M Y', strtotime($art['published_at'])) ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>

                                    <h5 class="fw-bold mb-1 h6 text-truncate" style="color: var(--emu-text, #212529);">
                                        <a href="<?= $baseUrl ?>/articles/<?= htmlspecialchars($art['slug'], ENT_QUOTES, 'UTF-8') ?>" class="text-dark text-decoration-none stretched-link">
                                            <?= htmlspecialchars($art['title'], ENT_QUOTES, 'UTF-8') ?>
                                        </a>
                                    </h5>
                                    <?php if (!empty($art['description'])): ?>
                                        <p class="text-muted small mb-0 text-truncate" style="color: var(--emu-text-muted, #6C757D);">
                                            <?= htmlspecialchars($art['description'], ENT_QUOTES, 'UTF-8') ?>
                                        </p>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Sisi Kanan Minimalis: Indikator Status Ceklis / Panah Terkunci (Anti-Geser) -->
                            <div class="flex-shrink-0 position-relative z-2 ps-2 ms-auto">
                                <?php if ($isCompleted): ?>
                                    <div class="article-status-icon bg-success bg-opacity-10 text-success rounded-circle flex-center flex-shrink-0" style="width: 40px; height: 40px; min-width: 40px;" title="Telah Dibaca">
                                        <i class="bi bi-check-circle-fill fs-5"></i>
                                    </div>
                                <?php else: ?>
                                    <div class="article-status-icon rounded-circle flex-center flex-shrink-0 transition-all" style="width: 40px; height: 40px; min-width: 40px; background-color: var(--emu-surface-soft, #F1F3F5); color: var(--emu-red, #9D0B03);">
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
            <h5 class="fw-bold text-dark mb-1">Artikel Belum Tersedia</h5>
            <p class="text-muted small mb-0">Belum ada artikel publik yang diterbitkan saat ini.</p>
        </div>
    <?php endif; ?>
</div>

<style>
/* Efek Interaktif Hover Kartu Artikel */
.article-item-card {
    transition: transform 0.2s cubic-bezier(0.4, 0, 0.2, 1), box-shadow 0.2s ease, border-color 0.2s ease;
}

.article-item-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.05) !important;
    border-color: rgba(0, 0, 0, 0.08) !important;
}

.article-item-card:hover .arrow-icon {
    transform: translateX(3px);
}

.arrow-icon {
    transition: transform 0.2s ease;
}
</style>