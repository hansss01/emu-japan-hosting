<?php
/**
 * View Partial: Render Flashcard (EMU Japan Standard - Linter Fixed)
 * File: app/Views/flashcard/show.php
 */
$baseUrl        = rtrim(BASE_URL ?? '', '/');
$currentIndex   = $currentIndex ?? 0;
$totalCards     = $totalCards ?? 0;
$currentDisplay = $currentDisplay ?? ($totalCards > 0 ? ($currentIndex + 1) : 0);
$isLearned      = $isLearned ?? false;
$loggedIn       = (function_exists('isLoggedIn') && isLoggedIn()) || !empty($isLoggedIn);
?>

<div class="container py-2">
<?php if (empty($card)): ?>
    <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white my-4 mx-auto" style="max-width: 900px;">
        <i class="bi bi-folder-x fs-1 text-muted opacity-50 mb-3" aria-hidden="true"></i>
        <h4 class="fw-bold text-dark mb-2">Flashcard Tidak Ditemukan</h4>
        <p class="text-muted small mb-4">
            Tidak ada data kartu Kanji yang sesuai dengan filter level atau status yang dipilih.
        </p>
        <div>
            <a href="<?= function_exists('url') ? url('flashcard?level=ALL&status=all') : $baseUrl . '/flashcard?level=ALL&status=all' ?>" class="btn btn-danger rounded-pill px-4 py-2 fw-bold shadow-sm">
                <i class="bi bi-arrow-counterclockwise me-1" aria-hidden="true"></i> Reset Semua Filter
            </a>
        </div>
    </div>
<?php else: ?>

    <!-- WIDGET CONTAINER FLASHCARD FLIP -->
    <div class="w-100 d-flex justify-content-center my-2">
        <div class="flashcard-wrapper mb-4 w-100" style="max-width: 900px; perspective: 1000px; cursor: pointer;">
            
            <div id="flashcardFlipWrapper" class="flashcard">

                <!-- 1. SISI DEPAN (FRONT): KANJI HIGHLIGHT & CENTER (BERSIH) -->
                <div class="flashcard-face flashcard-front d-flex flex-column justify-content-between align-items-center text-center p-4">
                    <div class="w-100 d-flex justify-content-between align-items-center mb-auto">
                        <span class="badge bg-danger bg-opacity-10 text-danger border border-danger-subtle rounded-pill px-3 py-1 fw-bold">
                            <?= function_exists('e') ? e($card['level_name'] ?? $card['jlpt_level'] ?? $selectedLevel ?? 'N5') : htmlspecialchars((string)($card['jlpt_level'] ?? 'N5'), ENT_QUOTES, 'UTF-8') ?>
                        </span>
                        <span class="text-muted small fw-bold">
                            <?= $currentDisplay ?> / <?= $totalCards ?>
                        </span>
                    </div>

                    <div class="my-auto py-3 text-center">
                        <div class="text-muted small mb-2 text-uppercase fw-semibold tracking-wider">Kanji</div>
                        
                        <div class="d-inline-flex align-items-center justify-content-center gap-2">
                            <h1 class="kanji-display-front mb-0 text-dark display-1 fw-bold user-select-none">
                                <?= function_exists('e') ? e($card['kanji']) : htmlspecialchars((string)$card['kanji'], ENT_QUOTES, 'UTF-8') ?>
                            </h1>
                        </div>

                        <p class="text-muted small mt-3 mb-0">
                            <i class="bi bi-arrow-repeat me-1" aria-hidden="true"></i> Klik kartu untuk melihat detail
                        </p>
                    </div>

                    <div class="w-100 text-center text-muted small mt-auto">
                        <kbd class="bg-light text-dark border">Space</kbd> / <kbd class="bg-light text-dark border">Klik</kbd> untuk membalik kartu
                    </div>
                </div>

                <!-- 2. SISI BELAKANG (BACK): STRUKTUR SESUAI DICTIONARY SHUFFLE -->
                <div class="flashcard-face flashcard-back p-4">
                    <div class="flashcard-back-grid w-100 h-100">
                        
                        <!-- Panel Kiri -->
                        <div class="flashcard-left-pane d-flex flex-column justify-content-between text-center pe-md-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge bg-danger bg-opacity-10 text-danger border border-danger-subtle rounded-pill px-3 py-1 fw-bold">
                                    <?= function_exists('e') ? e($card['level_name'] ?? $card['jlpt_level'] ?? $selectedLevel ?? 'N5') : htmlspecialchars((string)($card['jlpt_level'] ?? 'N5'), ENT_QUOTES, 'UTF-8') ?>
                                </span>
                                <span class="text-muted small fw-bold">
                                    <?= $currentDisplay ?> / <?= $totalCards ?>
                                </span>
                            </div>

                            <div class="my-auto py-2 text-center w-100 d-flex flex-column align-items-center justify-content-center">
                                
                                <?php 
                                    $japaneseText = $card['kanji'] ?? '';
                                    $kanaText     = $card['hiragana'] ?? '';
                                    $ttsText      = !empty($kanaText) ? $kanaText : $japaneseText;
                                ?>

                                <!-- 1. Tombol Audio TTS -->
                                <?php if (!empty($ttsText)): ?>
                                    <div class="mb-3">
                                        <button type="button" 
                                                class="btn btn-outline-danger btn-sm rounded-circle p-2 shadow-2xs btn-tts" 
                                                data-text="<?= htmlspecialchars((string)$ttsText, ENT_QUOTES, 'UTF-8') ?>"
                                                style="width: 46px; height: 46px;"
                                                title="Dengarkan pengucapan"
                                                onclick="event.stopPropagation(); playDirectTTS('<?= addslashes((string)$ttsText) ?>');">
                                            <i class="bi bi-volume-up-fill fs-4" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                <?php endif; ?>

                                <!-- 2. Romaji Badge -->
                                <?php if (!empty($card['romaji'])): ?>
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-3 py-1.5 fw-bold font-monospace extra-small mb-3 d-inline-block text-uppercase" style="letter-spacing: 1px;">
                                        <?= htmlspecialchars((string)($card['romaji'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                                    </span>
                                <?php endif; ?>

                                <!-- 3. Huruf Jepang Utama -->
                                <div class="mb-2">
                                    <h1 class="display-3 fw-bold text-dark mb-0 letter-spacing-1">
                                        <?= htmlspecialchars((string)$japaneseText, ENT_QUOTES, 'UTF-8') ?>
                                    </h1>
                                </div>

                                <!-- 4. Kana Reading -->
                                <?php if (!empty($kanaText)): ?>
                                    <h4 class="text-danger mb-3 fw-semibold fs-5">
                                        <?= htmlspecialchars((string)$kanaText, ENT_QUOTES, 'UTF-8') ?>
                                    </h4>
                                <?php endif; ?>

                                <hr class="w-25 mx-auto my-3 opacity-25 border-danger">

                                <!-- 5. Arti Bahasa Indonesia -->
                                <h5 class="fw-bold text-dark mb-0 fs-5">
                                    <?= htmlspecialchars((string)($card['meaning'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                                </h5>

                            </div>
                        </div>

                        <!-- Panel Kanan: Cara Baca & Contoh Kalimat -->
                        <div class="flashcard-right-pane d-flex flex-column text-start ps-md-2">
                            
                            <!-- Box Reading (Onyomi / Kunyomi) -->
                            <div class="reading-section-box mb-3 p-3 bg-light rounded-3 border-0">
                                <h6 class="fw-bold text-dark border-bottom pb-2 mb-2" style="font-size: 0.825rem;">
                                    <i class="bi bi-book me-1 text-danger" aria-hidden="true"></i> CARA BACA
                                </h6>
                                <div class="row g-2">
                                    <div class="col-6">
                                        <small class="text-danger fw-bold d-block text-uppercase" style="font-size: 0.75rem;">Onyomi</small>
                                        <span class="fs-6 fw-bold text-dark"><?= function_exists('e') ? e($card['onyomi'] ?? '-') : htmlspecialchars((string)($card['onyomi'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></span>
                                    </div>
                                    <div class="col-6">
                                        <small class="text-primary fw-bold d-block text-uppercase" style="font-size: 0.75rem;">Kunyomi</small>
                                        <span class="fs-6 fw-bold text-dark"><?= function_exists('e') ? e($card['kunyomi'] ?? '-') : htmlspecialchars((string)($card['kunyomi'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></span>
                                    </div>
                                </div>
                            </div>

                            <!-- Box Contoh Kalimat -->
                            <div class="example-container flex-grow-1 overflow-y-auto">
                                <h6 class="fw-bold text-dark border-bottom pb-2 mb-2" style="font-size: 0.825rem;">
                                    <i class="bi bi-journal-text me-2 text-danger" aria-hidden="true"></i>CONTOH PENGGUNAAN
                                </h6>
                                <div>
                                    <?php if (!empty($examples)): ?>
                                        <?php foreach ($examples as $example): 
                                            $jpText = $example['japanese_word'] ?? $example['example_jp'] ?? $example['word'] ?? $example['japanese'] ?? '';
                                            $idText = $example['meaning'] ?? $example['example_id'] ?? $example['indonesian_meaning'] ?? '';
                                        ?>
                                            <div class="example-item p-2 mb-2 rounded-3 bg-light border border-light-subtle d-flex justify-content-between align-items-center gap-2">
                                                <div>
                                                    <div class="fw-semibold text-dark fs-6"><?= function_exists('e') ? e($jpText) : htmlspecialchars((string)$jpText, ENT_QUOTES, 'UTF-8') ?></div>
                                                    <small class="text-muted"><?= function_exists('e') ? e($idText) : htmlspecialchars((string)$idText, ENT_QUOTES, 'UTF-8') ?></small>
                                                </div>

                                                <?php if (!empty($jpText)): ?>
                                                    <button type="button" 
                                                            class="btn btn-outline-danger btn-sm rounded-circle p-1 shadow-2xs btn-tts flex-shrink-0" 
                                                            style="width: 32px; height: 32px;"
                                                            data-text="<?= htmlspecialchars((string)$jpText, ENT_QUOTES, 'UTF-8') ?>" 
                                                            title="Dengarkan Contoh"
                                                            onclick="event.stopPropagation(); playDirectTTS('<?= addslashes((string)$jpText) ?>');">
                                                        <i class="bi bi-volume-up-fill" aria-hidden="true"></i>
                                                    </button>
                                                <?php endif; ?>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <div class="text-center py-4 text-muted my-auto">
                                            <i class="bi bi-journal-x fs-2 opacity-50 mb-2 d-block" aria-hidden="true"></i>
                                            <p class="small mb-0">Belum ada contoh kalimat.</p>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- KONTROL ACTION & NAVIGASI -->
    <div class="mx-auto" style="max-width: 900px;">
        <div class="text-center my-3">
            <?php if ($loggedIn): ?>
                <?php 
                    $baseUrlClean = defined('BASE_URL') ? BASE_URL : ($baseUrl ?? '/');
                    $toggleUrl = rtrim($baseUrlClean, '/') . "/flashcard/toggle-complete/" . (int)$card['id'];
                ?>
                <button type="button" 
                        id="btnToggleLearn"
                        class="btn <?= $isLearned ? 'btn-success text-white' : 'btn-outline-secondary border-light-subtle' ?> btn-lg rounded-pill px-5 fw-bold shadow-sm transition-all btn-toggle-learn"
                        data-id="<?= (int)$card['id'] ?>"
                        data-url="<?= $toggleUrl ?>">
                    <i class="bi <?= $isLearned ? 'bi-check-circle-fill' : 'bi-circle' ?> me-1.5 icon-status" aria-hidden="true"></i>
                    <span class="btn-text"><?= $isLearned ? 'Telah dipelajari' : 'Tandai dipelajari' ?></span>
                </button>
            <?php else: ?>
                <button type="button" 
                        class="btn btn-outline-secondary border-light-subtle btn-lg rounded-pill px-5 fw-bold shadow-sm transition-all"
                        data-bs-toggle="modal" 
                        data-bs-target="#loginPromptModal"
                        onclick="if(typeof setLoginPromptMessage === 'function') setLoginPromptMessage('Silakan login terlebih dahulu untuk menyimpan status hafalan flashcard Anda.');">
                    <i class="bi bi-lock-fill me-1.5" aria-hidden="true"></i>
                    <span>Tandai dipelajari</span>
                </button>
            <?php endif; ?>
        </div>

        <div class="row mt-4 align-items-center">
            <div class="col-4">
                <button type="button" 
                        class="btn btn-outline-secondary w-100 rounded-pill py-2 fw-bold shadow-sm btn-nav-card" 
                        data-index="<?= $currentIndex - 1 ?>"
                        <?= ($currentIndex <= 0) ? 'disabled opacity-50' : '' ?>>
                    <i class="bi bi-chevron-left me-1" aria-hidden="true"></i> <span class="nav-text">Sebelumnya</span>
                </button>
            </div>

            <div class="col-4 text-center">
                <span class="fw-bold text-muted">
                    <?= $currentDisplay ?> / <?= $totalCards ?>
                </span>
            </div>

            <div class="col-4">
                <button type="button" 
                        class="btn btn-danger w-100 rounded-pill py-2 fw-bold shadow-sm btn-nav-card" 
                        data-index="<?= $currentIndex + 1 ?>"
                        <?= ($currentIndex >= $totalCards - 1 || $totalCards === 0) ? 'disabled opacity-50' : '' ?>>
                    <span class="nav-text">Selanjutnya</span> <i class="bi bi-chevron-right ms-1" aria-hidden="true"></i>
                </button>
            </div>
        </div>
    </div>
<?php endif; ?>
</div>

<script>
function playDirectTTS(text) {
    if (typeof EmuTTS !== 'undefined' && typeof EmuTTS.speak === 'function') {
        EmuTTS.speak(text, { rate: 0.85 });
    } else if ('speechSynthesis' in window) {
        window.speechSynthesis.cancel();
        const speechClass = window['SpeechSynthesisUtterance'];
        const utterance = new speechClass(text);
        utterance.lang = 'ja-JP';
        utterance.rate = 0.85;
        
        const voices = window.speechSynthesis.getVoices();
        const jaVoice = voices.find(v => v.lang.toLowerCase().replace('_', '-').startsWith('ja'));
        if (jaVoice) utterance.voice = jaVoice;
        
        window.speechSynthesis.speak(utterance);
    } else {
        alert('Browser Anda tidak mendukung fitur pemutaran audio (TTS).');
    }
}
</script>