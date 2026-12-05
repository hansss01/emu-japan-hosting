<?php
/**
 * View Component: Character Learning Row & Cards
 * Combined Component: Row Header Box + Character Cards
 * System: EMU Japan Design System v2.3
 */

$characters = $characters ?? [];
$groupName  = $groupName ?? '';

// Formatting Label & Subtitle
$formattedGroupName = trim(str_replace(['_', '-'], ' ', $groupName));
$romajiList         = array_map(fn($c) => strtolower($c['romaji'] ?? ''), $characters);
$romajiSubtitle     = implode(' · ', array_filter($romajiList));

// Counter untuk slot kosong jika karakter kurang dari 5 (menjaga layout grid tetap seimbang)
$charCount   = count($characters);
$neededEmpty = 5 - $charCount;
?>

<div class="kana-learning-row mb-4" data-group-row="<?= e(strtolower($groupName)) ?>">
    
    <!-- Grid Container (Desktop: 6 Col | Mobile: 3+3 Col) -->
    <div class="kana-row-grid">

        <!-- 1. BOX PERTAMA: Header Identitas Baris (A, KA, SA, dll) -->
        <div class="kana-box kana-box-header d-flex flex-column justify-content-center align-items-center text-center p-2 rounded-3 border">
            <span class="header-title font-japanese fw-bold fs-5 line-height-1 mb-1">
                <?= e(strtoupper($formattedGroupName)) ?>
            </span>
            <?php if (!empty($romajiSubtitle)): ?>
                <span class="header-subtitle small text-truncate mw-100 px-1">
                    <?= e($romajiSubtitle) ?>
                </span>
            <?php endif; ?>
        </div>

        <!-- 2. BOX KARAKTER: Kartu Interaktif untuk Setiap Huruf -->
        <?php if (!empty($characters)): ?>
            <?php foreach ($characters as $char): ?>
                <?php
                $charId    = (int) ($char['id'] ?? 0);
                $isLearned = isset($char['is_completed']) ? ((int) $char['is_completed'] === 1) : (!empty($char['is_learned']));
                $charType  = strtolower($char['type'] ?? $currentType ?? 'hiragana');
                $charJp    = $char['character'] ?? '';
                $charRom   = strtolower($char['romaji'] ?? '');
                
                // Audio URL Handling
                $audioUrl  = $char['audio_url'] ?? $char['audio'] ?? '';
                ?>

                <div class="kana-box kana-card js-char-card position-relative border rounded-3 text-center cursor-pointer transition-all <?= $isLearned ? 'is-learned' : '' ?>"
                     role="button"
                     tabindex="0"
                     id="charCard-<?= $charId ?>"
                     data-id="<?= $charId ?>"
                     data-char="<?= e($charJp) ?>"
                     data-romaji="<?= e($charRom) ?>"
                     data-example="<?= e($char['example'] ?? $char['example_word'] ?? '') ?>"
                     data-meaning="<?= e($char['meaning'] ?? $char['example_meaning'] ?? '') ?>"
                     data-type="<?= e($charType) ?>"
                     data-group="<?= e($formattedGroupName) ?>"
                     data-audio="<?= e($audioUrl) ?>"
                     data-learned="<?= $isLearned ? '1' : '0' ?>">
                    
                    <!-- Indicator Aksentuasi Merah EMU (Check Badge) -->
                    <span class="learned-indicator position-absolute top-0 end-0 p-2 <?= $isLearned ? '' : 'd-none' ?>" 
                          id="learnedBadge-<?= $charId ?>">
                        <i class="bi bi-check-circle-fill fs-7"></i>
                    </span>

                    <!-- Main Character -->
                    <span class="char-jp d-block font-japanese fw-bold">
                        <?= e($charJp) ?>
                    </span>

                    <!-- Romaji Subtitle -->
                    <span class="char-romaji d-block small fw-medium">
                        <?= e($charRom) ?>
                    </span>

                    <!-- Quick Hover Cue -->
                    <span class="char-hover-label fs-8 fw-bold position-absolute bottom-0 start-50 translate-middle-x pb-1 opacity-0 transition-all">
                        Detail <i class="bi bi-arrow-right"></i>
                    </span>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>

        <!-- Filler Box (Jika baris memiliki < 5 karakter agar grid tetap seimbang) -->
        <?php if ($neededEmpty > 0 && $neededEmpty < 5): ?>
            <?php for ($i = 0; $i < $neededEmpty; $i++): ?>
                <div class="kana-box kana-box-empty border border-dashed rounded-3 d-none d-md-flex" aria-hidden="true"></div>
            <?php endfor; ?>
        <?php endif; ?>

    </div>
</div>