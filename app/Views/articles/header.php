<?php
/**
 * View Component: Hero Progress Belajar Global (Artikel)
 * File: app/Views/articles/header.php
 */
$percent   = (int)($articlePercent ?? $overall['progress'] ?? 0);
$completed = (int)($completedArticles ?? $overall['completed'] ?? 0);
$total     = (int)($totalArticles ?? $overall['total'] ?? 0);
?>

<!-- ============================================================
     1. HERO PROGRESS BANNER (EMU JAPAN STANDARD)
     ============================================================ -->
<div class="article-hero-card card border-0 rounded-4 bg-white p-3 p-md-4 mb-3 position-relative overflow-hidden shadow-sm">
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3 mb-3">
        <div>
            <!-- Eyebrow Tag -->
            <div class="snapshot-eyebrow d-inline-flex align-items-center gap-2 mb-2 small">
                <i class="bi bi-journal-text text-danger fs-5"></i>
                <span class="fw-bold text-uppercase letter-spacing-1 text-danger">ARTICLE</span>
            </div>

            <!-- Judul Utama & Subtitle -->
            <h1 class="article-hero-title mb-1">Artikel </h1>
            <p class="article-hero-sub text-muted mb-0">
                Tingkatkan pemahaman tata bahasa, kanji, dan budaya Jepang dengan artikel pilihan dalam 4 tingkat bacaan.
            </p>
        </div>

        <!-- Progress Counter (Sisi Kanan) -->
        <div class="text-start text-sm-end flex-shrink-0">
            <span class="article-progress-percent fw-bold text-danger d-block" id="global-percent-display">
                <?= $percent ?>%
            </span>
            <p class="text-muted small mb-0">
                <strong class="text-dark" id="global-completed-count"><?= function_exists('e') ? e($completed) : htmlspecialchars((string)$completed, ENT_QUOTES, 'UTF-8') ?></strong> 
                dari 
                <strong class="text-dark" id="global-total-count"><?= function_exists('e') ? e($total) : htmlspecialchars((string)$total, ENT_QUOTES, 'UTF-8') ?></strong> Selesai
            </p>
        </div>
    </div>

    <!-- Mini Smooth Progress Bar -->
    <div class="progress article-hero-progress rounded-pill bg-light" style="height: 6px;">
        <div class="progress-bar bg-danger rounded-pill transition-all" 
             id="progress-bar-fill"
             role="progressbar" 
             style="width: <?= $percent ?>%;" 
             aria-valuenow="<?= $percent ?>" 
             aria-valuemin="0" 
             aria-valuemax="100">
        </div>
    </div>
</div>