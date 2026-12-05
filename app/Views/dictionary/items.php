<?php
/**
 * View Partial: Grid Items Kosakata Kamus (TTS & Palette Upgrade)
 * File: app/Views/dictionary/items.php
 */

// Pastikan BASE_URL selalu bersih dan presisi
$baseUrlClean = defined('BASE_URL') ? rtrim(BASE_URL, '/') : rtrim($baseUrl ?? '', '/');

// Cek status login (dukung variabel $loggedIn atau Session PHP secara langsung)
$isUserLoggedIn = $loggedIn ?? (isset($_SESSION['user_id']) || isset($_SESSION['user']));
?>

<?php if (!empty($words)): ?>
    <?php foreach ($words as $word): ?>
        <?php 
            $wordId    = (int)($word['id'] ?? 0);
            $isLearned = (int)($word['is_completed'] ?? 0) === 1; 
            
            // Tentukan teks untuk dibaca oleh engine TTS
            $ttsText   = !empty($word['kana']) ? $word['kana'] : ($word['japanese'] ?? '');

            // Buat URL yang presisi menggunakan BASE_URL
            $toggleUrl = $baseUrlClean . "/dictionary/{$wordId}/toggle-complete";
        ?>
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden dictionary-item-card transition-all <?= $isLearned ? 'border border-success-subtle bg-success-subtle-light' : 'bg-white border border-light-subtle' ?>" id="vocab-card-<?= $wordId ?>">

                <div class="card-body p-4 d-flex flex-column h-100 position-relative">

                    <!-- Top Bar Header: Badges (Kiri Atas) & Checkmark Button (Kanan Atas) -->
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        
                        <!-- Badges Kiri Atas: Level & Kategori -->
                        <div class="d-flex align-items-center gap-1.5 flex-wrap">
                            <span class="badge bg-dark bg-opacity-85 rounded-pill px-2.5 py-1 extra-small fw-semibold">
                                <?= htmlspecialchars($word['level_name'] ?? 'JLPT', ENT_QUOTES, 'UTF-8') ?>
                            </span>
                            <span class="badge bg-primary bg-opacity-10 text-primary border border-primary-subtle rounded-pill px-2.5 py-1 extra-small fw-semibold">
                                <?= htmlspecialchars($word['category_name'] ?? 'Umum', ENT_QUOTES, 'UTF-8') ?>
                            </span>
                        </div>

                        <!-- Tombol Ceklis Kanan Atas (Compact Icon Action) -->
                        <?php if ($isUserLoggedIn): ?>
                            <button type="button" 
                                    class="btn btn-link p-0 text-decoration-none btn-toggle-learn shadow-none"
                                    data-id="<?= $wordId ?>"
                                    data-url="<?= $toggleUrl ?>"
                                    title="<?= $isLearned ? 'Tandai belum dipelajari' : 'Tandai telah dipelajari' ?>"
                                    aria-label="<?= $isLearned ? 'Tandai belum dipelajari' : 'Tandai telah dipelajari' ?>">
                                <i class="bi <?= $isLearned ? 'bi-check-circle-fill text-success' : 'bi-circle text-muted' ?> fs-4 icon-check" aria-hidden="true"></i>
                            </button>
                        <?php else: ?>
                            <button type="button" 
                                    class="btn btn-link p-0 text-decoration-none shadow-none"
                                    data-bs-toggle="modal" 
                                    data-bs-target="#loginPromptModal"
                                    title="Login untuk menyimpan progres"
                                    aria-label="Login untuk menyimpan progres"
                                    onclick="if(typeof setLoginPromptMessage === 'function') setLoginPromptMessage('Silakan login terlebih dahulu untuk menyimpan status progres belajar Anda.');">
                                <i class="bi bi-circle text-muted opacity-50 fs-4" aria-hidden="true"></i>
                            </button>
                        <?php endif; ?>
                    </div>

                    <!-- Japanese Content Container -->
                    <div class="text-center flex-grow-1 d-flex flex-column justify-content-center my-2 bg-light bg-opacity-50 rounded-3 p-3 position-relative border border-light">

                        <!-- Tombol Audio TTS (Kanan Atas Box Jepang) -->
                        <?php if (!empty($ttsText)): ?>
                            <div class="position-absolute top-0 end-0 mt-2 me-2">
                                <button type="button" 
                                        class="btn btn-sm btn-white shadow-xs rounded-circle p-0 d-inline-flex align-items-center justify-content-center border btn-tts" 
                                        data-text="<?= htmlspecialchars($ttsText, ENT_QUOTES, 'UTF-8') ?>"
                                        title="Dengarkan Pelafalan"
                                        style="width: 32px; height: 32px;">
                                    <i class="bi bi-volume-up-fill text-danger fs-6"></i>
                                </button>
                            </div>
                        <?php endif; ?>

                        <!-- Romaji -->
                        <div class="text-muted extra-small mb-1 font-monospace text-uppercase tracking-wider">
                            <?= htmlspecialchars($word['romaji'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                        </div>

                        <!-- Kanji / Japanese -->
                        <h2 class="fw-bold mb-1 text-dark dictionary-japanese display-6" style="font-family: 'Noto Sans JP', sans-serif; line-height: 1.2;">
                            <?= htmlspecialchars($word['japanese'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                        </h2>

                        <!-- Kana -->
                        <?php if (!empty($word['kana'])): ?>
                            <div class="dictionary-kana text-danger fw-semibold fs-6 mt-1">
                                <?= htmlspecialchars($word['kana'], ENT_QUOTES, 'UTF-8') ?>
                            </div>
                        <?php endif; ?>

                    </div>

                    <!-- Meaning Content -->
                    <div class="border-top pt-3 mt-2 text-center">
                        <div class="fw-semibold fs-5 text-dark">
                            <?= htmlspecialchars($word['meaning'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    <?php endforeach; ?>

<?php else: ?>

    <!-- TAMPILAN JIKA KOSAKATA KOSONG -->
    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-4 bg-white">
            <div class="card-body text-center py-5">
                <i class="bi bi-search fs-1 text-muted opacity-50 mb-3 d-block"></i>
                <h5 class="fw-bold mb-2 text-dark">
                    Kosakata tidak ditemukan
                </h5>
                <p class="text-muted small mb-0">
                    Coba gunakan kata kunci lain atau ubah filter pencarian kamu.
                </p>
            </div>
        </div>
    </div>

<?php endif; ?>