<?php
/**
 * View Component: Galeri Achievement & Badge Pengguna
 * File        : app/Views/achievements/index.php
 * Deskripsi   : Halaman Daftar Pencapaian (Achievements) Pengguna - EMU Japan Standard
 */

$allAchievements = $achievements ?? [];
$unlockedCount   = 0;

foreach ($allAchievements as $badge) {
    if (!empty($badge['is_unlocked'])) {
        $unlockedCount++;
    }
}
$totalBadges = count($allAchievements);
$percent     = $totalBadges > 0 ? round(($unlockedCount / $totalBadges) * 100) : 0;
$baseUrl     = rtrim(BASE_URL ?? '', '/');
?>

<main class="achievements-page py-4 py-md-5">
    <div class="container-emu">



        <!-- Header Hero Banner Ringkasan Badge (Diseragamkan dengan Dictionary Header) -->
        <div class="achievement-hero-card card border-0 rounded-4 p-3 p-md-4 mb-4 bg-white shadow-sm position-relative overflow-hidden">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3 mb-3">
                <div>
                    <!-- Eyebrow Tag -->
                    <div class="snapshot-eyebrow d-inline-flex align-items-center gap-2 mb-2 small">
                        <i class="bi bi-trophy-fill text-danger fs-5"></i>
                        <span class="fw-bold text-uppercase letter-spacing-1 text-danger">ACHIEVEMENT & BADGE</span>
                    </div>

                    <!-- Judul & Subtitle -->
                    <h1 class="achievement-hero-title mb-1 fs-4 fw-bold text-dark">Pencapaian Saya</h1>
                    <p class="achievement-hero-sub text-muted mb-0 small">
                        <strong class="text-dark" id="global-unlocked-count"><?= $unlockedCount ?></strong> dari <strong class="text-dark" id="global-total-count"><?= $totalBadges ?></strong> Badge Penghargaan Telah Terbuka
                    </p>
                </div>

                <!-- Indikator Persentase Kanan -->
                <div class="text-start text-sm-end flex-shrink-0">
                    <span class="achievement-progress-percent fw-bold text-danger d-block fs-4" id="global-percent-display">
                        <?= $percent ?>%
                    </span>
                    <span class="text-muted small mb-0 fw-medium">Terbuka</span>
                </div>
            </div>

            <!-- Mini Smooth Progress Bar -->
            <div class="progress achievement-hero-progress rounded-pill bg-light" style="height: 6px;">
                <div id="progress-bar-fill" 
                     class="progress-bar bg-danger rounded-pill transition-all" 
                     role="progressbar" 
                     style="width: <?= $percent ?>%;" 
                     aria-valuenow="<?= $percent ?>" 
                     aria-valuemin="0" 
                     aria-valuemax="100">
                </div>
            </div>
        </div>

        <!-- Filter Tab Modul -->
        <div class="d-flex flex-wrap align-items-center gap-2 mb-4">
            <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-3 py-1.5 fw-bold active js-badge-filter" data-filter="all">
                Semua (<?= $totalBadges ?>)
            </button>
            <button type="button" class="btn btn-sm btn-light rounded-pill px-3 py-1.5 fw-bold text-secondary border border-light-subtle js-badge-filter" data-filter="hiragana">
                Hiragana
            </button>
            <button type="button" class="btn btn-sm btn-light rounded-pill px-3 py-1.5 fw-bold text-secondary border border-light-subtle js-badge-filter" data-filter="katakana">
                Katakana
            </button>
            <button type="button" class="btn btn-sm btn-light rounded-pill px-3 py-1.5 fw-bold text-secondary border border-light-subtle js-badge-filter" data-filter="kanji">
                Kanji
            </button>
            <button type="button" class="btn btn-sm btn-light rounded-pill px-3 py-1.5 fw-bold text-secondary border border-light-subtle js-badge-filter" data-filter="vocabulary">
                Vocabulary
            </button>
        </div>

        <!-- Grid Kartu Badge -->
        <div class="row g-3 g-md-4" id="achievementGrid">
            <?php if (!empty($allAchievements)): ?>
                <?php foreach ($allAchievements as $badge): ?>
                    <?php 
                    $module      = strtolower(trim((string)($badge['module'] ?? 'general')));
                    $isUnlocked  = !empty($badge['is_unlocked']);
                    $currentProg = (int)($badge['current_progress'] ?? 0);
                    $targetVal   = (int)($badge['target_value'] ?? 1);
                    $badgePerc   = (int)($badge['progress_percent'] ?? 0);
                    $iconClass   = $badge['icon'] ?? 'bi-award-fill';

                    // Formatting Tanggal Unlocked
                    $unlockedDate = '-';
                    if ($isUnlocked && !empty($badge['unlocked_at'])) {
                        $ts = strtotime($badge['unlocked_at']);
                        if ($ts !== false) {
                            $unlockedDate = date('d M Y', $ts);
                        }
                    }
                    ?>
                    <div class="col-6 col-md-4 col-lg-3 js-badge-card" data-module="<?= htmlspecialchars((string)$module, ENT_QUOTES, 'UTF-8') ?>">
                        <div class="card h-100 border-0 rounded-4 p-3 p-md-4 text-center position-relative transition-all shadow-sm border border-light-subtle <?= $isUnlocked ? 'bg-white' : 'bg-light bg-opacity-50' ?>">
                            
                            <!-- Status Badge Label (Unlocked / Locked) -->
                            <div class="position-absolute top-0 end-0 m-3">
                                <?php if ($isUnlocked): ?>
                                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill extra-small px-2.5 py-1 fw-bold">
                                        <i class="bi bi-check-circle-fill me-1"></i> Terbuka
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill extra-small px-2.5 py-1 fw-bold">
                                        <i class="bi bi-lock-fill me-1"></i> Terkunci
                                    </span>
                                <?php endif; ?>
                            </div>

                            <!-- Icon Visual Badge -->
                            <div class="my-3 py-2">
                                <div class="d-inline-flex align-items-center justify-content-center rounded-circle p-3 transition-all <?= $isUnlocked ? 'bg-warning bg-opacity-10 text-warning border border-warning-subtle shadow-2xs' : 'bg-secondary bg-opacity-10 text-muted border border-light-subtle opacity-50' ?>" style="width: 72px; height: 72px;">
                                    <i class="bi <?= htmlspecialchars((string)$iconClass, ENT_QUOTES, 'UTF-8') ?> fs-1"></i>
                                </div>
                            </div>

                            <!-- Nama Badge & Deskripsi -->
                            <h6 class="fw-bold mb-1 text-dark fs-6"><?= htmlspecialchars((string)($badge['name'] ?? 'Badge'), ENT_QUOTES, 'UTF-8') ?></h6>
                            <p class="text-muted extra-small mb-3 line-clamp-2 px-1"><?= htmlspecialchars((string)($badge['description'] ?? ''), ENT_QUOTES, 'UTF-8') ?></p>

                            <!-- Progress Bar / Status Tanggal Diperoleh -->
                            <div class="mt-auto pt-2 border-top border-light-subtle">
                                <?php if ($isUnlocked): ?>
                                    <div class="d-flex align-items-center justify-content-center gap-1 extra-small text-success fw-bold">
                                        <i class="bi bi-calendar-check me-1"></i>
                                        <span><?= $unlockedDate ?></span>
                                    </div>
                                <?php else: ?>
                                    <div class="d-flex justify-content-between align-items-center extra-small text-muted mb-1.5 fw-semibold">
                                        <span>Progres</span>
                                        <strong class="text-dark"><?= $currentProg ?> / <?= $targetVal ?></strong>
                                    </div>
                                    <div class="progress rounded-pill bg-secondary bg-opacity-10" style="height: 6px;">
                                        <div class="progress-bar bg-danger rounded-pill transition-all" style="width: <?= min(100, max(0, $badgePerc)) ?>%;"></div>
                                    </div>
                                <?php endif; ?>
                            </div>

                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <!-- Empty State -->
                <div class="col-12 text-center py-5">
                    <div class="card border-0 rounded-4 bg-white p-5 shadow-sm border border-light-subtle">
                        <i class="bi bi-award text-muted fs-1 d-block mb-3 opacity-50"></i>
                        <h5 class="fw-bold text-dark mb-1">Belum Ada Achievement</h5>
                        <p class="text-muted small mb-0">Belum ada badge achievement yang tersedia untuk modul ini saat ini.</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>

    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const filterButtons = document.querySelectorAll('.js-badge-filter');
    const badgeCards    = document.querySelectorAll('.js-badge-card');

    filterButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            // Update Active State pada Filter Button
            filterButtons.forEach(b => {
                b.classList.remove('btn-outline-danger', 'active');
                b.classList.add('btn-light', 'text-secondary', 'border', 'border-light-subtle');
            });

            this.classList.remove('btn-light', 'text-secondary', 'border', 'border-light-subtle');
            this.classList.add('btn-outline-danger', 'active');

            const filter = this.getAttribute('data-filter');

            // Filter Grid Items
            badgeCards.forEach(card => {
                const module = card.getAttribute('data-module');
                if (filter === 'all' || module === filter) {
                    card.classList.remove('d-none');
                } else {
                    card.classList.add('d-none');
                }
            });
        });
    });
});
</script>