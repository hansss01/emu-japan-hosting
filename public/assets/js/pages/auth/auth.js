/**
 * ==========================================================================
 * EMU JAPAN - GLOBAL AUTH JS (FIXED FORM SUBMISSION)
 * ==========================================================================
 */

document.addEventListener("DOMContentLoaded", () => {

    /* ======================================================================
       Toggle Show / Hide Password
       Dipakai Login & Register
       ====================================================================== */
    document.querySelectorAll(".btn-password").forEach((button) => {

        button.addEventListener("click", function(e) {
            e.preventDefault();

            const targetId = this.dataset.target || this.getAttribute("data-target");
            const input = document.getElementById(targetId);

            if (!input) return;

            const icon = this.querySelector("i");

            if (input.type === "password") {
                input.type = "text";
                if (icon) {
                    icon.classList.remove("bi-eye");
                    icon.classList.add("bi-eye-slash");
                }
                this.setAttribute("aria-label", "Sembunyikan kata sandi");
            } else {
                input.type = "password";
                if (icon) {
                    icon.classList.remove("bi-eye-slash");
                    icon.classList.add("bi-eye");
                }
                this.setAttribute("aria-label", "Tampilkan kata sandi");
            }
        });

    });


    /* ======================================================================
       Global Form Loading (FIX: Menggunakan setTimeout agar POST terkirim)
       ====================================================================== */
    document.querySelectorAll("form").forEach((form) => {

        form.addEventListener("submit", function(e) {

            if (!this.checkValidity()) {
                return;
            }

            const button = this.querySelector("button[type='submit']");

            if (!button) return;

            // 1. Ubah Teks/Spinner secara langsung
            button.innerHTML =
                '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>' +
                'Memproses...';

            // 2. Disable tombol secara ASYNCHRONOUS agar Request HTTP POST tidak dibatalkan browser
            setTimeout(() => {
                button.disabled = true;
            }, 10);
        });

    });


    /* ======================================================================
       OTP
       ====================================================================== */
    const otpContainer = document.querySelector(".otp-container");

    if (otpContainer) {

        const otpInputs = otpContainer.querySelectorAll(".otp-input");
        const fullOtpInput = document.getElementById("fullOtpInput");
        const otpForm = document.getElementById("otpForm");

        const updateFullOtp = () => {
            let code = "";
            otpInputs.forEach((input) => {
                code += input.value;
            });

            if (fullOtpInput) {
                fullOtpInput.value = code;
            }
        };

        otpInputs.forEach((input, index) => {

            input.addEventListener("input", () => {
                const value = input.value;

                if (!/^[0-9]$/.test(value)) {
                    input.value = "";
                    return;
                }

                if (value.length === 1 && index < otpInputs.length - 1) {
                    otpInputs[index + 1].focus();
                }

                updateFullOtp();
            });

            input.addEventListener("keydown", (event) => {

                if (event.key === "Backspace") {
                    if (input.value === "" && index > 0) {
                        otpInputs[index - 1].focus();
                        otpInputs[index - 1].value = "";
                    } else {
                        input.value = "";
                    }
                    updateFullOtp();
                }

                if (event.key === "ArrowLeft" && index > 0) {
                    otpInputs[index - 1].focus();
                }

                if (event.key === "ArrowRight" && index < otpInputs.length - 1) {
                    otpInputs[index + 1].focus();
                }

            });

            input.addEventListener("paste", (event) => {
                event.preventDefault();

                const pasted = (event.clipboardData || window.clipboardData)
                    .getData("text")
                    .trim();

                if (!/^\d{6}$/.test(pasted)) {
                    return;
                }

                const digits = pasted.split("");

                otpInputs.forEach((input, i) => {
                    input.value = digits[i] || "";
                });

                otpInputs[otpInputs.length - 1].focus();

                updateFullOtp();
            });

        });

        if (otpForm) {
            otpForm.addEventListener("submit", (event) => {
                updateFullOtp();

                if (fullOtpInput && fullOtpInput.value.length < 6) {
                    event.preventDefault();
                    alert("Harap masukkan 6 digit kode OTP secara lengkap.");
                }
            });
        }

    }


    /* ======================================================================
       OTP RESEND COUNTDOWN
       ====================================================================== */
    const countdown = document.getElementById("countdown");
    const btnResend = document.getElementById("btnResend");
    const timerContainer = document.getElementById("timerContainer");

    if (countdown && btnResend) {

        let timeLeft = 60;

        const timer = setInterval(() => {
            timeLeft--;
            countdown.textContent = timeLeft;

            if (timeLeft <= 0) {
                clearInterval(timer);
                btnResend.disabled = false;

                if (timerContainer) {
                    timerContainer.style.display = "none";
                }
            }

        }, 1000);

    }

});