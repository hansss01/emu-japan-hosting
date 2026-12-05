<?php
/**
 * View Component: Modal Detail Karakter & Action Progress
 * File: app/Views/characters/modal.php
 * System: EMU Japan Design System v2.3
 */

$toggleEndpoint = function_exists('url') ? url('characters/toggle-learned') : '/characters/toggle-learned';
?>

<div class="modal fade" id="charDetailModal" tabindex="-1" aria-hidden="true" aria-labelledby="modalCharJp">
    <div class="modal-dialog modal-dialog-centered modal-md">
        
        <!-- MODAL CONTENT UTAMA -->
        <div class="modal-content character-modal-content border-0 shadow-lg rounded-4 overflow-visible position-relative">
            
            <!-- TOMBOL NAVIGASI PREV (KIRI) & NEXT (KANAN) MEMAKAI EVENT PREVENT & STOP PROPAGATION -->
            <button type="button" 
                    class="btn-char-nav btn-char-prev position-absolute top-50 translate-middle-y rounded-circle d-flex align-items-center justify-content-center shadow-md" 
                    id="btnCharPrev" 
                    title="Karakter Sebelumnya"
                    aria-label="Karakter Sebelumnya">
                <i class="bi bi-chevron-left fs-5"></i>
            </button>

            <button type="button" 
                    class="btn-char-nav btn-char-next position-absolute top-50 translate-middle-y rounded-circle d-flex align-items-center justify-content-center shadow-md" 
                    id="btnCharNext" 
                    title="Karakter Selanjutnya"
                    aria-label="Karakter Selanjutnya">
                <i class="bi bi-chevron-right fs-5"></i>
            </button>

            <!-- Modal Header -->
            <div class="modal-header border-0 pt-3 px-3 px-md-4 pb-0 d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <span class="emu-badge-type text-uppercase fw-bold" id="modalCharType">
                        Hiragana
                    </span>
                    <span class="emu-badge-group text-capitalize fw-normal" id="modalCharGroup">
                        Baris A
                    </span>
                </div>
                <button type="button" class="btn-close fs-7" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <!-- Modal Body -->
            <div class="modal-body text-center p-3 p-md-4">
                
                <!-- Display Card Utama Karakter + Tombol Audio TTS -->
                <div class="char-detail-display-card mb-3 p-3 p-md-4 rounded-4 border position-relative">
                    
                    <button type="button" 
                            class="btn-tts-main position-absolute top-0 end-0 m-2 m-md-3 border-0 d-flex align-items-center justify-content-center btn-tts" 
                            id="btnPlayAudio" 
                            data-text="あ"
                            data-rate="0.75"
                            title="Dengarkan Pengucapan">
                        <i class="bi bi-volume-up-fill fs-5"></i>
                    </button>

                    <div class="char-detail-jp fw-bold font-japanese" id="modalCharJp">あ</div>
                    <div class="char-detail-romaji fw-semibold mt-1" id="modalCharRomaji">a</div>
                </div>

                <!-- Box Contoh Penggunaan -->
                <div class="char-example-box p-3 p-md-4 rounded-4 text-start border mb-3">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="example-label text-uppercase fw-bold fs-7">Contoh Penggunaan</span>
                        
                        <button type="button" 
                                class="btn btn-link text-decoration-none p-0 border-0 btn-tts btn-tts-sub" 
                                id="btnPlayExampleAudio"
                                data-text="あさ"
                                data-rate="0.85"
                                title="Dengarkan Contoh">
                            <i class="bi bi-volume-up fs-5"></i>
                        </button>
                    </div>
                    
                    <div class="example-content d-flex flex-column gap-1">
                        <div class="example-japanese fw-bold font-japanese" id="modalCharExample">
                            あさ
                        </div>
                        <div class="example-meaning small" id="modalCharMeaning">
                            Pagi
                        </div>
                    </div>
                </div>

                <!-- Tombol Action Progress Pembelajaran -->
                <?php if (function_exists('isLoggedIn') && isLoggedIn()): ?>
                    <button type="button"
                            class="btn btn-emu-action w-100 rounded-pill py-2.5 fw-semibold btn-toggle-learned transition-all"
                            id="btnToggleLearned"
                            data-id=""
                            data-type=""
                            data-endpoint="<?= function_exists('e') ? e($toggleEndpoint) : htmlspecialchars($toggleEndpoint, ENT_QUOTES, 'UTF-8') ?>">
                        <i class="bi bi-circle me-1" id="btnLearnedIcon"></i>
                        <span id="btnLearnedText">Tandai Sudah Dipelajari</span>
                    </button>
                <?php else: ?>
                    <button type="button" 
                            class="btn btn-emu-action w-100 rounded-pill py-2.5 fw-semibold transition-all"
                            data-bs-toggle="modal" 
                            data-bs-target="#loginPromptModal"
                            onclick="if(typeof setLoginPromptMessage === 'function') setLoginPromptMessage('Silakan login terlebih dahulu untuk menyimpan progress belajar Anda.');">
                        <i class="bi bi-lock-fill me-1"></i>
                        <span>Tandai Sudah Dipelajari</span>
                    </button>
                <?php endif; ?>

            </div>
        </div>
    </div>
</div>