/**
 * ==========================================================================
 * EMU JAPAN - REGISTER PAGE JS (Fixed Form Validation & Native Submit)
 * File: public/assets/js/pages/auth/register.js
 * ==========================================================================
 */

document.addEventListener("DOMContentLoaded", function() {
    const registerForm = document.getElementById("registerForm");
    if (!registerForm) return;

    const nameInput = document.getElementById("name");
    const usernameInput = document.getElementById("username");
    const emailInput = document.getElementById("email");
    const birthDateInput = document.getElementById("birth_date");
    const passwordInput = document.getElementById("password");
    const confirmPasswordInput = document.getElementById("confirm_password");
    const passwordFeedback = document.getElementById("passwordFeedback");
    const btnSubmit = document.getElementById("btnSubmit");

    // Pastikan tombol submit TIDAK dikunci dari awal agar selalu merespons klik
    if (btnSubmit) {
        btnSubmit.disabled = false;
    }

    // ------------------------------------------------------------------
    // 1. TOGGLE SHOW / HIDE PASSWORD (Eye Icon)
    // ------------------------------------------------------------------
    document.querySelectorAll(".btn-password").forEach(function(btn) {
        btn.addEventListener("click", function(e) {
            e.preventDefault();
            e.stopPropagation();

            const targetId = this.getAttribute("data-target");
            const input = document.getElementById(targetId);
            if (!input) return;

            const icon = this.querySelector("i");

            if (input.type === "password") {
                input.type = "text";
                if (icon) icon.className = "bi bi-eye-slash";
                this.setAttribute("aria-label", "Sembunyikan kata sandi");
            } else {
                input.type = "password";
                if (icon) icon.className = "bi bi-eye";
                this.setAttribute("aria-label", "Tampilkan kata sandi");
            }
        });
    });

    // Helper Validasi Format Email
    function isValidEmail(email) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    }

    // ------------------------------------------------------------------
    // 2. CHECK MATCH PASSWORD REAL-TIME
    // ------------------------------------------------------------------
    function checkPasswordMatch() {
        if (!passwordInput || !confirmPasswordInput || !passwordFeedback) return;

        const passVal = passwordInput.value;
        const confirmVal = confirmPasswordInput.value;

        if (confirmVal.length > 0) {
            passwordFeedback.classList.remove("d-none");

            if (passVal !== confirmVal) {
                passwordFeedback.className = "form-text mt-1 text-danger fw-semibold";
                passwordFeedback.textContent = "✕ Konfirmasi kata sandi tidak cocok.";
            } else if (passVal.length < 8) {
                passwordFeedback.className = "form-text mt-1 text-danger fw-semibold";
                passwordFeedback.textContent = "✕ Kata sandi minimal 8 karakter.";
            } else {
                passwordFeedback.className = "form-text mt-1 text-success fw-semibold";
                passwordFeedback.textContent = "✓ Kata sandi cocok.";
            }
        } else {
            passwordFeedback.classList.add("d-none");
        }
    }

    if (passwordInput && confirmPasswordInput) {
        passwordInput.addEventListener("input", checkPasswordMatch);
        confirmPasswordInput.addEventListener("input", checkPasswordMatch);
    }

    // ------------------------------------------------------------------
    // 3. HANDLER SUBMIT FORM (Validasi Lengkap Sebelum Post)
    // ------------------------------------------------------------------
    registerForm.addEventListener("submit", function(e) {
        const nameVal = nameInput ? nameInput.value.trim() : "";
        const usernameVal = usernameInput ? usernameInput.value.trim() : "";
        const emailVal = emailInput ? emailInput.value.trim() : "";
        const birthDateVal = birthDateInput ? birthDateInput.value.trim() : "";
        const passVal = passwordInput ? passwordInput.value : "";
        const confirmVal = confirmPasswordInput ? confirmPasswordInput.value : "";

        // Pengecekan 1: Kolom Wajib Diisi
        if (!nameVal || !usernameVal || !emailVal || !birthDateVal || !passVal || !confirmVal) {
            e.preventDefault();
            alert("Harap lengkapi semua kolom formulir yang wajib diisi.");
            return;
        }

        // Pengecekan 2: Format Email Valid
        if (!isValidEmail(emailVal)) {
            e.preventDefault();
            alert("Format email tidak valid. Contoh: nama@gmail.com");
            if (emailInput) emailInput.focus();
            return;
        }

        // Pengecekan 3: Panjang Kata Sandi Minimal 8 Karakter
        if (passVal.length < 8) {
            e.preventDefault();
            alert("Kata sandi minimal harus 8 karakter.");
            if (passwordInput) passwordInput.focus();
            return;
        }

        // Pengecekan 4: Kesesuaian Konfirmasi Kata Sandi
        if (passVal !== confirmVal) {
            e.preventDefault();
            alert("Konfirmasi kata sandi tidak cocok dengan kata sandi Anda.");
            if (confirmPasswordInput) confirmPasswordInput.focus();
            return;
        }

        // Jika Seluruh Validasi Lolos: Tampilkan Efek Loading tanpa Mengunci Request POST
        if (btnSubmit) {
            btnSubmit.innerHTML =
                '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>' +
                'Mendaftarkan...';
        }
    });
});