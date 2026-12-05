/*
=========================================================
EMU JAPAN
Quiz Result & Review CBT Handler
=========================================================
*/

document.addEventListener("DOMContentLoaded", () => {
    // Selector elemen kartu soal dan tombol navigasi nomor
    const cards = document.querySelectorAll(".question-card");
    const navButtons = document.querySelectorAll(".question-number-btn, .question-number");

    const btnPrev = document.getElementById("btn-prev");
    const btnNext = document.getElementById("btn-next");

    // Menghitung total soal dari window.QUIZ_DATA atau fallback ke jumlah kartu di DOM
    const totalQuestions = (typeof QUIZ_DATA !== 'undefined' && QUIZ_DATA.totalQuestions) ?
        QUIZ_DATA.totalQuestions :
        cards.length;

    let current = 0;

    /*
    =========================================================
    1. SHOW QUESTION (SLIDE PAGINATION MODE)
    =========================================================
    */
    function showQuestion(index) {
        if (index < 0 || index >= cards.length) return;

        // Sembunyikan semua kartu soal dan lepas class active dari tombol navigasi
        cards.forEach((card, i) => {
            card.classList.toggle("active-question", i === index);
            card.style.display = (i === index) ? "block" : "none";
        });

        navButtons.forEach((btn, i) => {
            btn.classList.toggle("active", i === index);
        });

        current = index;
        updateButtons();
    }

    /*
    =========================================================
    2. UPDATE NAV BUTTONS STATE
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
    3. NEXT & PREVIOUS EVENT HANDLERS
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
    4. SIDEBAR NUMBER CLICK HANDLER
    =========================================================
    */
    navButtons.forEach((button, index) => {
        button.addEventListener("click", () => {
            showQuestion(index);
        });
    });

    /*
    =========================================================
    5. OPTIONAL: SMOOTH SCROLL FOR RESULT ANCHORS
    (Untuk mendukung navigasi tipe href="#question-box-X")
    =========================================================
    */
    document.querySelectorAll('.result-nav-btn').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const targetId = this.getAttribute('href');
            if (targetId && targetId.startsWith('#')) {
                e.preventDefault();
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    targetElement.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            }
        });
    });

    /*
    =========================================================
    6. INITIALIZATION
    =========================================================
    */
    if (cards.length > 0) {
        showQuestion(0);
    }
});