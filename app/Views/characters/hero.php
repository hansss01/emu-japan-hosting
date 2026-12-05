<?php
/**
 * View Component: Character Hero Section
 * Integrated Card Layout with Live SPA Switcher & Reset Progress
 * EMU Japan Modern Component (Uniform Design System v2.3)
 */

$currentType   = strtolower($type ?? 'hiragana');
$isHiragana    = ($currentType === 'hiragana');
$typeTitle     = $isHiragana ? 'Hiragana' : 'Katakana';
$typeJapanese  = $isHiragana ? 'ひらがな' : 'カタカナ';
$watermarkText = $isHiragana ? 'ひら' : 'カナ';

$statsData = [
    'learned'    => (int) ($stats['learned'] ?? $stats['learned_count'] ?? $learnedCount ?? 0),
    'total'      => (int) ($stats['total'] ?? $stats['total_count'] ?? $totalKanjiOverall ?? 46),
    'percentage' => (int) ($stats['percentage'] ?? $stats['percent'] ?? $progressPercent ?? 0)
];

$hiraganaUrl   = function_exists('url') ? url('huruf-hiragana') : '/huruf-hiragana';
$katakanaUrl   = function_exists('url') ? url('huruf-katakana') : '/huruf-katakana';
$resetEndpoint = function_exists('url') ? url('characters/reset') : '/characters/reset';
?>

<div class="character-hero-wrapper mb-4" id="characterHero">

    <!-- 1. Switcher: Center di Mobile, Rata Kiri di Desktop -->
    <div class="d-flex justify-content-center justify-content-md-start align-items-center mb-3">
        <nav class="character-segmented-control" aria-label="Pilih Aksara">
            <a href="<?= e($hiraganaUrl) ?>" 
               class="control-item <?= $isHiragana ? 'active' : '' ?>"
               data-tab="hiragana"
               data-title="Hiragana"
               data-jp="ひらがな"
               data-watermark="ひら"
               data-url="<?= e($hiraganaUrl) ?>">
                <span>Hiragana</span>
                <span class="jp-sub font-japanese ms-1">ひらがな</span>
            </a>
            <a href="<?= e($katakanaUrl) ?>" 
               class="control-item <?= !$isHiragana ? 'active' : '' ?>"
               data-tab="katakana"
               data-title="Katakana"
               data-jp="カタカナ"
               data-watermark="カナ"
               data-url="<?= e($katakanaUrl) ?>">
                <span>Katakana</span>
                <span class="jp-sub font-japanese ms-1">カタカナ</span>
            </a>
        </nav>
    </div>

    <!-- 2. Primary Card Progress -->
    <div class="character-hero-card">
        
        <!-- Watermark Background -->
        <div class="hero-card-watermark font-japanese select-none pe-none" aria-hidden="true" id="heroWatermark">
            <?= $watermarkText ?>
        </div>

        <div class="position-relative z-1">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2 gap-md-3 mb-3">
                
                <!-- Box Teks Rata Kiri -->
                <div class="text-start">
                    <!-- Eyebrow Tag -->
<div class="snapshot-eyebrow d-inline-flex align-items-center gap-2 mb-1 mb-md-2">
    <i class="bi bi-translate text-danger"></i>
    <span class="fw-bold text-uppercase letter-spacing-1 text-danger">CHARACTER</span>
</div>

                    <!-- Title & Japanese Sub -->
                    <h1 class="character-hero-title mb-1 h3 d-flex align-items-center gap-2">
                        <span id="heroTitle">Huruf <?= e($typeTitle) ?></span>
                        <span class="japanese-label font-japanese fs-5 fw-normal ms-1" id="heroJapanese">
                            <?= e($typeJapanese) ?>
                        </span>
                    </h1>

                    <!-- Description -->
                    <p class="character-hero-sub text-muted mb-0 small" id="heroDescriptionContainer">
                        Kuasai bentuk huruf dan cara baca <?= e($typeTitle) ?> untuk memperkuat fondasi membaca bahasa Jepangmu.
                    </p>
                </div>

                <!-- Progress Counter (Mobile: Row Ringkas, Desktop: Normal Asli) -->
                <div class="character-stats-wrapper flex-shrink-0">
                    <div class="stat-percent-box">
                        <span class="character-progress-percent lh-1 d-block" id="global-percent-display">
                            <?= $statsData['percentage'] ?>%
                        </span>
                    </div>
                    <div class="stat-text-box">
                        <p class="text-muted small mb-0">
                            <strong class="text-dark" id="global-learned-count"><?= $statsData['learned'] ?></strong> 
                            dari 
                            <strong class="text-dark" id="global-total-count"><?= $statsData['total'] ?></strong> Selesai
                        </p>
                    </div>
                </div>

            </div>

            <!-- Mini Smooth Progress Bar -->
            <div class="progress character-hero-progress">
                <div class="progress-bar" 
                     id="progress-bar-fill"
                     role="progressbar" 
                     style="width: <?= $statsData['percentage'] ?>%;" 
                     aria-valuenow="<?= $statsData['percentage'] ?>" 
                     aria-valuemin="0" 
                     aria-valuemax="100">
                </div>
            </div>
        </div>

    </div>
</div>