document.addEventListener("DOMContentLoaded", () => {

    /*
    ==========================================
    1. FILTER OTOMATIS (ON CHANGE)
    ==========================================
    */
    const filterForm = document.getElementById("filterForm");

    if (filterForm) {
        const selects = filterForm.querySelectorAll("select");
        selects.forEach(select => {
            // Ketika dropdown diubah, form akan langsung disubmit otomatis
            select.addEventListener("change", () => {
                filterForm.submit();
            });
        });
    }

    /*
    ==========================================
    2. RESET PROGRESS
    ==========================================
    */
    const resetBtn = document.getElementById("btnResetProgress");

    if (resetBtn) {
        resetBtn.addEventListener("click", () => {
            const confirm1 = confirm("Semua progress quiz akan dihapus.\n\nLanjutkan?");
            if (!confirm1) return; // return di sini aman karena di dalam function listener

            const confirm2 = confirm("Progress tidak dapat dikembalikan.\n\nYakin ingin reset?");
            if (!confirm2) return;

            // Buat form post untuk action reset
            const form = document.createElement("form");
            form.method = "POST";

            // Gunakan BASE_URL agar link menuju rute yang tepat
            form.action = (typeof BASE_URL !== 'undefined' ? BASE_URL : '/') + "quiz/reset-progress";

            document.body.appendChild(form);
            form.submit();
        });
    }
    /**
     * Toggle Tampilan Skor Antara (Total Akumulasi) dan (Rata-Rata Poin)
     * @param {HTMLElement} btn - Elemen Tombol/Badge
     * @param {string} ratioText - Teks Rasio (contoh: "180/200")
     * @param {string} avgText   - Teks Rata-rata (contoh: "Rata-rata: 90")
     */
    function toggleScoreView(btn, ratioText, avgText) {
        // 1. Jalankan Animasi Scale Down
        btn.classList.add('is-animating');

        setTimeout(() => {
            // 2. Ganti Isi Teks
            const currentText = btn.getAttribute('data-mode') || 'ratio';

            if (currentText === 'ratio') {
                btn.innerHTML = `<i class="ph ph-chart-bar"></i> ${avgText}`;
                btn.setAttribute('data-mode', 'avg');
            } else {
                btn.innerHTML = `<i class="ph ph-trophy"></i> ${ratioText}`;
                btn.setAttribute('data-mode', 'ratio');
            }

            // 3. Kembalikan Animasi ke Semula (Scale Up)
            btn.classList.remove('is-animating');
        }, 120);
    }
});