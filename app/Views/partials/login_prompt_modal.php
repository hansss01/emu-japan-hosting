<?php
/**
 * Global Reusable Login Prompt Modal - EMU Japan
 * File: app/Views/partials/login_prompt_modal.php
 */
$loginUrl = BASE_URL . 'login';
?>

<!-- Modal Global Ajakan Login -->
<div class="modal fade" id="loginPromptModal" tabindex="-1" aria-labelledby="loginPromptModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            
            <!-- Header Modal -->
            <div class="modal-header border-0 bg-danger-subtle pt-4 px-4 pb-3 text-center d-block position-relative">
                <button type="button" class="btn-close position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" aria-label="Close"></button>
                
                <!-- Circle Badge Icon Utama (Tema Merah EMU Japan) -->
                <div class="bg-danger text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-2 shadow-sm" style="width: 52px; height: 52px;">
                    <i class="bi bi-person-lock fs-3"></i>
                </div>
                
                <h6 class="modal-title fw-bold text-dark fs-6" id="loginPromptModalLabel">
                    Akses Dibatasi
                </h6>
            </div>

            <!-- Body Modal -->
            <div class="modal-body px-4 py-3 text-center">
                <p class="text-secondary fs-2xs mb-0" id="loginPromptMessage" style="line-height: 1.50;">
                    Silakan login terlebih dahulu untuk menandai materi ini sebagai selesai dan menyimpan progress belajar Anda.
                </p>
            </div>

            <!-- Footer Action Buttons -->
            <div class="modal-footer border-0 px-4 pb-4 pt-1 d-flex flex-column gap-2">
                <!-- Tombol Utama Login -->
                <a href="<?= $loginUrl ?>" class="btn btn-danger w-100 rounded-pill py-2 fw-bold fs-2xs d-flex align-items-center justify-content-center gap-1.5 shadow-sm">
                    <i class="bi bi-box-arrow-in-right fs-6"></i>
                    <span>Login Sekarang</span>
                </a>
                
                <!-- Tombol Tutup / Kembali -->
                <button type="button" class="btn btn-light text-muted w-100 rounded-pill py-2 fw-semibold fs-2xs border" data-bs-dismiss="modal">
                    Nanti Saja
                </button>
            </div>

        </div>
    </div>
</div>