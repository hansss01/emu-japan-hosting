/**
 * File: public/assets/js/pages/profile/profile.js
 * Interaktivitas Halaman Profil & Avatar Picker (Final Fix)
 */
(function() {
    'use strict';

    function initProfileScripts() {

        // ============================================================
        // 1. AVATAR PICKER SELECTION (GRID 1 - 12)
        // ============================================================
        const avatarOptions = document.querySelectorAll(".avatar-option");
        const inputAvatar = document.getElementById("inputSelectedAvatar");

        if (avatarOptions.length > 0 && inputAvatar) {
            avatarOptions.forEach(function(option) {
                option.addEventListener("click", function(e) {
                    e.preventDefault();

                    // Ambil path relatif avatar yang disimpan di data attribute
                    let selectedPath = this.getAttribute("data-avatar-path");

                    if (selectedPath) {
                        // Simpan ke input hidden untuk dikirim via form submit POST
                        inputAvatar.value = selectedPath;

                        // Reset tampilan visual border pada semua pilihan avatar
                        avatarOptions.forEach(function(el) {
                            el.classList.remove("border-danger", "border-3", "bg-danger", "bg-opacity-10", "active-avatar");
                            el.classList.add("border-light-subtle");
                        });

                        // Aktifkan border highlight merah pada avatar yang diklik
                        this.classList.remove("border-light-subtle");
                        this.classList.add("border-danger", "border-3", "bg-danger", "bg-opacity-10", "active-avatar");
                    }
                });
            });
        }

        // ============================================================
        // 2. VALIDASI FORM UBAH PASSWORD
        // ============================================================
        const formPassword = document.getElementById("formUpdatePassword");
        if (formPassword) {
            formPassword.addEventListener("submit", function(e) {
                const newPasswordInput = document.getElementById("new_password");
                const confirmPasswordInput = document.getElementById("confirm_password");

                const newPassword = newPasswordInput ? newPasswordInput.value.trim() : "";
                const confirmPassword = confirmPasswordInput ? confirmPasswordInput.value.trim() : "";

                if (newPassword.length < 6) {
                    e.preventDefault();
                    alert("Password baru minimal harus 6 karakter!");
                    if (newPasswordInput) newPasswordInput.focus();
                    return false;
                }

                if (newPassword !== confirmPassword) {
                    e.preventDefault();
                    alert("Konfirmasi password baru tidak cocok dengan password baru!");
                    if (confirmPasswordInput) confirmPasswordInput.focus();
                    return false;
                }
            });
        }

        // ============================================================
        // 3. VALIDASI FORM HAPUS AKUN PERMANEN
        // ============================================================
        const formDelete = document.getElementById("formDeleteAccount");
        if (formDelete) {
            formDelete.addEventListener("submit", function(e) {
                const confirmInput = document.getElementById("confirm_delete");
                const confirmVal = confirmInput ? confirmInput.value.trim().toUpperCase() : "";

                if (confirmVal !== "HAPUS") {
                    e.preventDefault();
                    alert('Teks konfirmasi salah. Silakan ketik kata "HAPUS" untuk melanjutkan.');
                    if (confirmInput) confirmInput.focus();
                    return false;
                }

                if (!confirm("Apakah Anda benar-benar yakin ingin menghapus akun secara permanen? Seluruh riwayat dan progres belajar Anda akan hilang!")) {
                    e.preventDefault();
                    return false;
                }
            });
        }

    }

    // Jalankan skrip ketika DOM siap
    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initProfileScripts);
    } else {
        initProfileScripts();
    }
})();