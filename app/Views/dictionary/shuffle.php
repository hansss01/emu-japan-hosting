<?php
/**
 * View Partial: Random / Shuffle Vocabulary Card (EMU Japan Standard)
 * File: app/Views/dictionary/shuffle.php
 */

// Pastikan BASE_URL selalu bersih dan valid
$baseUrlClean = defined('BASE_URL') ? rtrim(BASE_URL, '/') : rtrim($baseUrl ?? '', '/');

// Cek status login (dukung variabel $loggedIn atau session langsung)
$isUserLoggedIn = $loggedIn ?? (isset($_SESSION['user_id']) || isset($_SESSION['user']));
?>

<div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden dictionary-card bg-white">
    
    <!-- Card Header Accordion Toggle -->
    <div class="card-header bg-white border-0 p-3 p-md-4 d-flex justify-content-between align-items-center" 
         data-bs-toggle="collapse" 
         data-bs-target="#randomWordPanel" 
         role="button" 
         aria-expanded="true" 
         aria-controls="randomWordPanel">
        
        <div class="d-flex align-items-center gap-3">
            <div class="category-icon-box bg-danger bg-opacity-10 p-2.5 rounded-3 text-danger d-flex align-items-center justify-content-center" style="width: 42px; height: 42px;">
                <i class="bi bi-shuffle fs-5"></i>
            </div>
            <div>
                <h6 class="mb-0 fw-bold text-dark">Kosakata Acak Hari Ini</h6>
                <span class="text-muted small">Latih ingatan dan pengucapan kosakata kamu secara acak</span>
            </div>
        </div>

        <div class="d-flex align-items-center gap-2">
            <span class="text-muted extra-small fw-semibold d-none d-sm-inline-block">Tampilkan / Sembunyikan</span>
            <div class="toggle-icon-wrapper rounded-circle p-1 bg-light text-muted d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                <i class="bi bi-chevron-down toggle-icon text-muted fs-6 transition-all"></i>
            </div>
        </div>
    </div>
    
    <!-- Card Body Content -->
    <div class="collapse show border-top border-light-subtle" id="randomWordPanel">
        <div class="card-body p-4 p-md-5 bg-light bg-opacity-50 text-center" id="shuffle-card-container">
            <?php if (!empty($randomWord)): ?>
                <?php 
                    $wordId          = (int)($randomWord['id'] ?? 0);
                    $randomIsLearned = (int)($randomWord['is_completed'] ?? 0) === 1; 
                    $japaneseText    = $randomWord['japanese'] ?? '';
                    $kanaText        = $randomWord['kana'] ?? '';
                    $ttsText         = !empty($kanaText) ? $kanaText : $japaneseText;

                    // Buat URL yang presisi dengan BASE_URL
                    $toggleUrl = $baseUrlClean . "/dictionary/{$wordId}/toggle-complete";
                    $nextRandomUrl = $baseUrlClean . "/dictionary/random";
                ?>

                <!-- 1. Tombol Audio TTS -->
                <div class="mb-3">
                    <button type="button" 
                            class="btn btn-outline-danger btn-sm rounded-circle p-2 shadow-2xs btn-tts" 
                            id="shuffle-tts-btn"
                            data-text="<?= htmlspecialchars((string)$ttsText, ENT_QUOTES, 'UTF-8') ?>"
                            data-rate="0.85"
                            style="width: 46px; height: 46px;"
                            title="Dengarkan pengucapan">
                        <i class="bi bi-volume-up-fill fs-4"></i>
                    </button>
                </div>
                
                <!-- 2. Romaji Badge -->
                <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-3 py-1.5 fw-bold font-monospace extra-small mb-3 d-inline-block text-uppercase" style="letter-spacing: 1px;" id="shuffle-romaji">
                    <?= htmlspecialchars((string)($randomWord['romaji'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                </span>

                <!-- 3. Huruf Jepang Utama -->
                <div class="mb-2">
                    <h1 class="display-3 fw-bold text-dark mb-0 letter-spacing-1" id="shuffle-japanese">
                        <?= htmlspecialchars((string)$japaneseText, ENT_QUOTES, 'UTF-8') ?>
                    </h1>
                </div>

                <!-- 4. Kana Reading -->
                <h4 class="text-danger mb-3 fw-semibold fs-5" id="shuffle-kana">
                    <?= htmlspecialchars((string)$kanaText, ENT_QUOTES, 'UTF-8') ?>
                </h4>

                <hr class="w-25 mx-auto my-3 opacity-25 border-danger">

                <!-- 5. Arti Bahasa Indonesia -->
                <h5 class="fw-bold text-dark mb-4 fs-5" id="shuffle-meaning">
                    <?= htmlspecialchars((string)($randomWord['meaning'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                </h5>
                
                <!-- Action Buttons Area -->
                <div class="d-flex align-items-center gap-2 flex-wrap justify-content-center">
                    
                    <!-- Tombol Tandai Telah Dipelajari -->
                    <?php if ($isUserLoggedIn): ?>
                        <button type="button" 
                                class="btn btn-sm rounded-pill px-4 py-2 fw-bold transition-all btn-toggle-learn <?= $randomIsLearned ? 'btn-success text-white' : 'btn-outline-secondary border-light-subtle' ?>"
                                id="shuffle-learn-btn"
                                data-id="<?= $wordId ?>"
                                data-url="<?= $toggleUrl ?>">
                            <i class="bi <?= $randomIsLearned ? 'bi-check-circle-fill' : 'bi-circle' ?> me-1.5" aria-hidden="true"></i>
                            <span class="btn-text"><?= $randomIsLearned ? 'Telah dipelajari' : 'Tandai dipelajari' ?></span>
                        </button>
                    <?php else: ?>
                        <button type="button" 
                                class="btn btn-sm btn-outline-secondary border-light-subtle rounded-pill px-4 py-2 fw-bold transition-all"
                                data-bs-toggle="modal" 
                                data-bs-target="#loginPromptModal"
                                onclick="if(typeof setLoginPromptMessage === 'function') setLoginPromptMessage('Silakan login terlebih dahulu untuk menyimpan status progres belajar Anda.');">
                            <i class="bi bi-lock-fill me-1.5" aria-hidden="true"></i>
                            <span>Tandai dipelajari</span>
                        </button>
                    <?php endif; ?>

                    <!-- Tombol Acak Selanjutnya -->
                    <button type="button" 
                            id="btn-next-shuffle"
                            class="btn btn-sm btn-danger rounded-pill px-4 py-2 fw-bold shadow-2xs transition-all"
                            data-url="<?= $nextRandomUrl ?>">
                        <i class="bi bi-shuffle me-1.5"></i> Acak Selanjutnya
                    </button>

                </div>
            <?php else: ?>
                <!-- Empty State -->
                <div class="text-center py-4">
                    <i class="bi bi-book text-muted fs-1 d-block mb-2 opacity-50"></i>
                    <p class="text-muted small mb-0">Belum ada kosakata yang tersedia saat ini.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    if (typeof EmuTTS !== 'undefined' && typeof EmuTTS.init === 'function') {
        EmuTTS.init();
    }
});
</script>