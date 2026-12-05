<?php
/**
 * View Utama: Detail Artikel Multi-Level Bahasa (EMU Japan Standard - Responsive & Seamless)
 * File: app/Views/articles/show.php
 */
$baseUrl   = rtrim(BASE_URL ?? '', '/');
$isLearned = (int)($article['is_completed'] ?? 0) === 1;
?>

<div class="container-emu py-4">

    <!-- Navigasi Kembali -->
    <div class="mb-3">
        <a href="<?= $baseUrl ?>/articles" class="text-muted small text-decoration-none d-inline-flex align-items-center gap-1 hover-danger">
            <i class="bi bi-arrow-left"></i>
            <span>Kembali ke Semua Artikel</span>
        </a>
    </div>

    <!-- KARTU UTAMA ARTIKEL (Header, Switcher & Konten Terintegrasi) -->
    <div class="card border-0 rounded-emu-lg shadow-emu-sm bg-white overflow-hidden mb-4 article-main-card">
        
        <!-- Header Artikel -->
        <div class="p-4 p-md-5 border-bottom border-light-subtle bg-white">
            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                <span class="badge rounded-emu-pill px-3 py-1 text-uppercase fw-semibold small" style="background-color: var(--emu-red-light, #FBEAE8); color: var(--emu-red, #9D0B03);">
                    Artikel Bahasa Jepang
                </span>
                <?php if (!empty($article['published_at'])): ?>
                    <span class="text-muted extra-small ms-1">
                        <i class="bi bi-calendar3 me-1"></i><?= date('d M Y', strtotime($article['published_at'])) ?>
                    </span>
                <?php endif; ?>
            </div>

            <h1 class="article-detail-title fw-bold text-dark mb-3" style="font-size: clamp(1.35rem, 2.5vw, 1.85rem); line-height: 1.4;"><?= htmlspecialchars($article['title'], ENT_QUOTES, 'UTF-8') ?></h1>
            
            <?php if (!empty($article['description'])): ?>
                <p class="article-detail-lead text-muted mb-0 lh-base" style="font-size: 0.95rem;"><?= htmlspecialchars($article['description'], ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>
        </div>

        <!-- Switcher Mode Bahasa Artikel & Action Toolbar (Responsif & Rapi di Mobile) -->
        <div class="p-3 p-md-3.5 border-bottom border-light-subtle d-flex flex-column flex-md-row align-items-stretch align-items-md-center justify-content-between gap-3" style="background-color: var(--emu-surface, #F8F9FA);">
            
            <!-- Filter Navigasi Bahasa -->
            <div class="d-flex align-items-center gap-1.5 flex-wrap">
                <span class="text-muted extra-small fw-bold text-uppercase me-1 tracking-wider">Bahasa:</span>
                
                <button type="button" class="btn btn-sm rounded-emu-pill px-3 py-1.5 fw-semibold btn-level-switch active" data-level="id" style="font-size: 0.8125rem;">
                    🇮🇩 Indonesia
                </button>
                <button type="button" class="btn btn-sm rounded-emu-pill px-3 py-1.5 fw-semibold btn-level-switch text-secondary" data-level="easy" style="font-size: 0.8125rem;">
                    🇯🇵 JP Easy
                </button>
                <button type="button" class="btn btn-sm rounded-emu-pill px-3 py-1.5 fw-semibold btn-level-switch text-secondary" data-level="medium" style="font-size: 0.8125rem;">
                    🇯🇵 JP Medium
                </button>
                <button type="button" class="btn btn-sm rounded-emu-pill px-3 py-1.5 fw-semibold btn-level-switch text-secondary" data-level="hard" style="font-size: 0.8125rem;">
                    🇯🇵 JP Hard
                </button>
            </div>

            <!-- Tombol Audio Text-to-Speech (TTS) -->
            <div class="d-flex align-items-center gap-2 flex-shrink-0">
                <button type="button" id="btnPlayArticleTTS" class="btn btn-sm rounded-emu-pill px-3 py-1.5 fw-semibold d-inline-flex align-items-center gap-1.5 shadow-none" style="background-color: var(--emu-red-light, #FBEAE8); color: var(--emu-red, #9D0B03); border: none;">
                    <i class="bi bi-volume-up-fill fs-6" id="ttsIcon"></i>
                    <span id="ttsText" class="small">Dengarkan Audio</span>
                </button>
            </div>

        </div>

        <!-- Area Konten Artikel (Berubah Sesuai Switcher) -->
        <div class="p-4 p-md-5 bg-white article-reader-area">
            <?php 
            $levels = ['id', 'easy', 'medium', 'hard'];
            foreach ($levels as $lvl): 
                $contentData = $contents[$lvl] ?? null;
            ?>
                <article data-content-level="<?= $lvl ?>" class="article-content-body" <?= $lvl !== 'id' ? 'hidden' : '' ?>>
                    <?php if ($contentData && !empty($contentData['title'])): ?>
                        <h3 class="fw-bold mb-4 fs-4" style="color: var(--emu-red, #9D0B03);"><?= htmlspecialchars($contentData['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                    <?php endif; ?>

                    <?php if ($contentData && !empty($contentData['content'])): ?>
                        <div class="lh-lg text-dark article-formatted-text font-japanese" style="font-size: 0.975rem;">
                            <?= $contentData['content'] ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5 text-muted">
                            <i class="bi bi-info-circle fs-2 mb-2 d-block opacity-50"></i>
                            <p class="mb-0 small">Versi bahasa ini belum tersedia untuk artikel ini.</p>
                        </div>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>

    </div>

    <!-- Kosakata Artikel (Dari Tabel Dictionary - Responsif & Rapi) -->
    <?php if (!empty($vocabulary)): ?>
        <div class="card border-0 rounded-emu-lg shadow-emu-sm mb-4 p-4 p-md-5 bg-white">
            <h5 class="fw-bold text-dark mb-4 d-flex align-items-center gap-2 border-bottom border-light-subtle pb-3 h6">
                <i class="bi bi-journal-bookmark-fill fs-5" style="color: var(--emu-red, #9D0B03);"></i>
                <span>Kosakata Penting Artikel Ini</span>
            </h5>
            <div class="row g-2.5 g-md-3">
                <?php foreach ($vocabulary as $vocab): ?>
                    <div class="col-12 col-md-6">
                        <div class="p-3 border-0 rounded-emu-md bg-emu-soft d-flex align-items-center justify-content-between h-100" style="background-color: var(--emu-surface, #F8F9FA);">
                            <div class="min-w-0 flex-grow-1 pe-2">
                                <div class="d-flex flex-wrap align-items-baseline gap-2 mb-1 min-w-0">
                                    <span class="fw-bold fs-6 text-dark font-japanese text-truncate">
                                        <?= htmlspecialchars($vocab['japanese'], ENT_QUOTES, 'UTF-8') ?>
                                    </span>
                                    <span class="text-secondary small text-truncate" style="font-size: 0.8125rem;">
                                        (<?= htmlspecialchars($vocab['kana'], ENT_QUOTES, 'UTF-8') ?> · <?= htmlspecialchars($vocab['romaji'], ENT_QUOTES, 'UTF-8') ?>)
                                    </span>
                                </div>
                                <div class="fw-medium small text-truncate" style="color: var(--emu-red, #9D0B03); font-size: 0.8125rem;">
                                    <?= htmlspecialchars($vocab['meaning'], ENT_QUOTES, 'UTF-8') ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- Action Bar / Mark Completed -->
    <div class="card border-0 rounded-emu-lg shadow-emu-sm p-4 p-md-5 bg-white text-center d-flex flex-column align-items-center justify-content-center my-4">
        <h6 class="fw-bold text-dark mb-3 small" style="font-size: 0.95rem;">Sudah selesai membaca dan mempelajari artikel ini?</h6>
        
        <?php 
            $isUserLoggedIn = $loggedIn ?? (isset($_SESSION['user_id']) || isset($_SESSION['user']));
            
            $baseUrlClean = defined('BASE_URL') ? rtrim(BASE_URL, '/') : rtrim($baseUrl ?? '', '/');
            $articleId    = (int)($article['id'] ?? 0);
            $toggleUrl    = $baseUrlClean . "/articles/{$articleId}/toggle-complete";
        ?>

        <?php if ($isUserLoggedIn): ?>
            <button type="button" 
                    class="btn btn-toggle-learn <?= !empty($isLearned) ? 'btn-success text-white' : 'btn-outline-danger' ?> rounded-emu-pill px-5 py-2.5 fw-bold shadow-none transition-all fs-6"
                    id="btnToggleComplete"
                    data-id="<?= $articleId ?>"
                    data-endpoint="<?= $toggleUrl ?>"
                    data-url="<?= $toggleUrl ?>"
                    style="<?= !empty($isLearned) ? 'background-color: #198754; border-color: #198754;' : 'border-color: var(--emu-red, #9D0B03); color: var(--emu-red, #9D0B03);' ?>">
                <i class="bi <?= !empty($isLearned) ? 'bi-check-circle-fill' : 'bi-circle' ?> me-2" id="completeIcon" aria-hidden="true"></i>
                <span id="completeText" class="btn-text"><?= !empty($isLearned) ? 'Telah dipelajari' : 'Tandai telah dipelajari' ?></span>
            </button>
        <?php else: ?>
            <button type="button" 
                    class="btn rounded-emu-pill px-5 py-2.5 fw-bold shadow-none transition-all fs-6"
                    data-bs-toggle="modal" 
                    data-bs-target="#loginPromptModal"
                    onclick="if(typeof setLoginPromptMessage === 'function') setLoginPromptMessage('Silakan login terlebih dahulu untuk menyimpan status riwayat artikel yang telah Anda pelajari.');"
                    style="border: 2px solid var(--emu-red, #9D0B03); color: var(--emu-red, #9D0B03);">
                <i class="bi bi-lock-fill me-2" aria-hidden="true"></i>
                <span>Tandai telah dipelajari</span>
            </button>
        <?php endif; ?>
    </div>

</div>

<style>
/* Styling Tambahan untuk Tombol Level Switcher Aktif */
.btn-level-switch.active {
    background-color: var(--emu-red, #9D0B03) !important;
    color: #ffffff !important;
    border-color: var(--emu-red, #9D0B03) !important;
    box-shadow: none !important;
}

.btn-level-switch {
    border: none;
    background-color: transparent;
    transition: all 0.2s ease;
}

.btn-level-switch:hover:not(.active) {
    background-color: rgba(0, 0, 0, 0.04);
}
</style>