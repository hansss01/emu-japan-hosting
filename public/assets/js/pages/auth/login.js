/* ==========================================================================
   EMU JAPAN - LOGIN PAGE JS (Fixed Toggle Password & Auto Focus)
   File: public/assets/js/pages/auth/login.js
   ========================================================================== */

document.addEventListener("DOMContentLoaded", function() {

    // ------------------------------------------------------------------
    // 1. AUTO FOCUS INPUT UTAMA (login field)
    // ------------------------------------------------------------------
    const loginInput = document.querySelector('input[name="login"]');
    if (loginInput) {
        loginInput.focus();
    }

    // ------------------------------------------------------------------
    // 2. TOGGLE SHOW / HIDE PASSWORD (Eye Icon)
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

    // ------------------------------------------------------------------
    // 3. HANDLER SUBMIT FORM (Efek Loading pada Tombol)
    // ------------------------------------------------------------------
    const loginForm = document.getElementById("loginForm");
    if (loginForm) {
        loginForm.addEventListener("submit", function() {
            const btnSubmit = this.querySelector('button[type="submit"]');
            if (btnSubmit) {
                btnSubmit.innerHTML =
                    '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>' +
                    'Memproses...';
            }
        });
    }
});