/*
=========================================================
EMU JAPAN
Quiz Session CBT - Refactored (Realtime Countdown Timer)
File: public/assets/js/pages/quiz/session.js
=========================================================
*/

document.addEventListener("DOMContentLoaded", () => {
    // Memastikan QUIZ_DATA dari view telah didefinisikan
    if (typeof QUIZ_DATA === "undefined") return;

    const cards = document.querySelectorAll(".question-card");
    const navButtons = document.querySelectorAll(".question-number");
    const radios = document.querySelectorAll(".answer-radio");

    const btnPrev = document.getElementById("btn-prev");
    const btnNext = document.getElementById("btn-next");
    const btnSubmit = document.getElementById("btn-submit");

    const timerDisplay = document.getElementById("timer-display");
    const timerBox = document.getElementById("timer-box");
    const quizForm = document.getElementById("quizForm");

    const totalQuestions = QUIZ_DATA.totalQuestions || cards.length;
    const slug = QUIZ_DATA.slug;
    const attemptId = QUIZ_DATA.attemptId;

    let current = 0;
    let isQuizSubmitted = false; // Flag untuk mencegah beacon terkirim saat user submit normal

    /*
    ========================================================
    BEACON & EXPIRE HANDLER
    ========================================================
    */
    function sendExpireBeacon() {
        if (isQuizSubmitted) return; // Jangan kirim beacon jika kuis sukses disubmit
        if (!navigator.sendBeacon) return;

        // Path dinamis agar aman di localhost maupun hosting
        const currentPath = window.location.pathname.split('/quiz/')[0];
        const expireUrl = `${window.location.origin}${currentPath}/quiz/${slug}/expire`;

        const formData = new FormData();
        formData.append('attempt_id', attemptId);
        formData.append('is_beacon', '1');

        navigator.sendBeacon(expireUrl, formData);
    }

    // Event beforeunload (saat user refresh, tutup tab, atau navigasi keluar)
    window.addEventListener("beforeunload", () => {
        sendExpireBeacon();
    });

    // Event visibilitychange (tangkap saat tab disembunyikan)
    document.addEventListener("visibilitychange", () => {
        if (document.visibilityState === 'hidden') {
            sendExpireBeacon();
        }
    });

    /*
    =========================================================
    COUNTDOWN TIMER (REMAINING TIME ENGINE)
    =========================================================
    */
    // Menggunakan sisa detik dari backend (fallback: 10 menit jika tidak didefinisikan)
    let remainingSeconds = typeof QUIZ_DATA.remainingSeconds !== 'undefined' ?
        parseInt(QUIZ_DATA.remainingSeconds, 10) :
        (QUIZ_DATA.durationMinutes || 10) * 60;

    function updateTimerUI() {
        if (remainingSeconds <= 0) {
            if (timerDisplay) timerDisplay.textContent = "00:00";
            clearInterval(timerInterval);

            isQuizSubmitted = true;
            alert("Waktu pengerjaan kuis telah habis! Jawaban Anda akan otomatis dikumpulkan.");

            if (quizForm) {
                quizForm.submit();
            }
            return;
        }

        const m = String(Math.floor(remainingSeconds / 60)).padStart(2, "0");
        const s = String(remainingSeconds % 60).padStart(2, "0");

        if (timerDisplay) {
            timerDisplay.textContent = `${m}:${s}`;
        }

        // Peringatan visual jika sisa waktu kurang dari 2 menit (120 detik)
        if (remainingSeconds <= 120 && timerBox) {
            timerBox.classList.remove('bg-light');
            timerBox.classList.add('bg-danger', 'text-white');
            if (timerDisplay) {
                timerDisplay.classList.remove('text-danger');
                timerDisplay.classList.add('text-white');
            }
        }

        remainingSeconds--;
    }

    // Jalankan timer saat pertama di-load lalu update per detik
    updateTimerUI();
    const timerInterval = setInterval(updateTimerUI, 1000);

    /*
    =========================================================
    SHOW QUESTION
    =========================================================
    */
    function showQuestion(index) {
        if (index < 0 || index >= cards.length) return;

        cards.forEach(card => {
            card.style.display = "none";
        });

        if (cards[index]) {
            cards[index].style.display = "block";
        }

        navButtons.forEach(btn => {
            btn.classList.remove("active");
        });

        if (navButtons[index]) {
            navButtons[index].classList.add("active");
        }

        current = index;
        updateButtons();
    }

    /*
    =========================================================
    UPDATE BUTTONS
    =========================================================
    */
    function updateButtons() {
        if (btnPrev) {
            btnPrev.disabled = (current === 0);
        }

        if (btnNext) {
            if (current === totalQuestions - 1) {
                btnNext.style.display = "none";
            } else {
                btnNext.style.display = "inline-block";
            }
        }
    }

    /*
    =========================================================
    NEXT & PREVIOUS HANDLERS
    =========================================================
    */
    if (btnNext) {
        btnNext.addEventListener("click", () => {
            if (current < totalQuestions - 1) {
                showQuestion(current + 1);
            }
        });
    }

    if (btnPrev) {
        btnPrev.addEventListener("click", () => {
            if (current > 0) {
                showQuestion(current - 1);
            }
        });
    }

    /*
    =========================================================
    SIDEBAR CLICK
    =========================================================
    */
    navButtons.forEach((button, index) => {
        button.addEventListener("click", () => {
            showQuestion(index);
        });
    });

    /*
    =========================================================
    PROGRESS TRACKING
    =========================================================
    */
    function updateProgress() {
        cards.forEach((card, index) => {
            if (!navButtons[index]) return;

            const checked = card.querySelector("input:checked");

            navButtons[index].classList.remove("completed", "unanswered");

            if (checked) {
                navButtons[index].classList.add("completed");
            } else {
                navButtons[index].classList.add("unanswered");
            }
        });

        if (navButtons[current]) {
            navButtons[current].classList.add("active");
        }
    }

    /*
    =========================================================
    RADIO CHANGE & AUTO NEXT
    =========================================================
    */
    radios.forEach(radio => {
        radio.addEventListener("change", () => {
            updateProgress();

            // AUTO NEXT: Pindah otomatis ke soal berikutnya setelah memilih jawaban
            if (current < totalQuestions - 1) {
                setTimeout(() => {
                    showQuestion(current + 1);
                }, 250);
            }
        });
    });

    /*
    =========================================================
    CUSTOM CONFIRMATION MODAL HANDLER
    =========================================================
    */
    function showCustomConfirm(title, message, callbackOk, callbackCancel, okText = "Ya, Lanjutkan", cancelText = "Batal", isDanger = true) {
        const modalEl = document.getElementById('quizConfirmModal');
        const titleEl = document.getElementById('modalConfirmTitle');
        const msgEl = document.getElementById('modalConfirmMessage');
        const btnOk = document.getElementById('modalBtnOk');
        const btnCancel = document.getElementById('modalBtnCancel');

        if (!modalEl || typeof bootstrap === 'undefined') {
            if (confirm(message)) {
                if (callbackOk) callbackOk();
            } else {
                if (callbackCancel) callbackCancel();
            }
            return;
        }

        if (titleEl) titleEl.textContent = title;
        if (msgEl) msgEl.innerHTML = message.replace(/\n/g, '<br>');

        if (btnOk) {
            btnOk.textContent = okText;
            btnOk.className = isDanger ? "btn btn-danger px-4 rounded-pill" : "btn btn-success px-4 rounded-pill";
        }
        if (btnCancel) {
            btnCancel.textContent = cancelText;
        }

        const bootstrapModal = new bootstrap.Modal(modalEl);

        if (btnOk && btnCancel) {
            const newBtnOk = btnOk.cloneNode(true);
            const newBtnCancel = btnCancel.cloneNode(true);
            btnOk.parentNode.replaceChild(newBtnOk, btnOk);
            btnCancel.parentNode.replaceChild(newBtnCancel, btnCancel);

            newBtnOk.addEventListener('click', () => {
                bootstrapModal.hide();
                if (callbackOk) callbackOk();
            });

            newBtnCancel.addEventListener('click', () => {
                bootstrapModal.hide();
                if (callbackCancel) callbackCancel();
            });
        }

        bootstrapModal.show();
    }

    /*
    =========================================================
    SUBMIT HANDLER
    =========================================================
    */
    const handleFormSubmit = function(e) {
        if (e) e.preventDefault();

        let unanswered = [];
        cards.forEach((card, index) => {
            const checked = card.querySelector("input:checked");
            if (!checked) {
                unanswered.push(index);
            }
        });

        // 1. Jika masih ada soal yang belum dijawab
        if (unanswered.length > 0) {
            const msg = `Masih ada ${unanswered.length} soal yang belum dijawab.\n\nKlik "Ke Soal Kosong" untuk memeriksa, atau abaikan jika ingin tetap mengumpulkan.`;

            showCustomConfirm(
                "Peringatan Soal Belum Lengkap",
                msg,
                () => { showQuestion(unanswered[0]); },
                () => {},
                "Ke Soal Kosong",
                "Tetap Di Sini",
                false
            );
            return;
        }

        // 2. Konfirmasi akhir sebelum submit jika semua soal terisi
        showCustomConfirm(
            "Konfirmasi Penyelesaian Kuis",
            "Apakah kamu yakin ingin menyelesaikan kuis ini sekarang? Pastikan semua jawaban sudah benar.",
            () => {
                isQuizSubmitted = true;
                if (btnSubmit) {
                    btnSubmit.disabled = true;
                    btnSubmit.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Mengirim...';
                }

                if (quizForm) {
                    quizForm.submit();
                }
            },
            () => {},
            "Ya, Selesaikan",
            "Batal",
            true
        );
    };

    if (btnSubmit) {
        btnSubmit.addEventListener("click", handleFormSubmit);
    }

    /*
    =========================================================
    INIT
    =========================================================
    */
    updateProgress();
    showQuestion(0);
});