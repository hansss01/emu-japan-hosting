/**
 * EMU JAPAN WEB
 * Flashcard Module JavaScript - Refactored Standard
 * File: public/assets/js/pages/flashcard/flashcard.js
 */

document.addEventListener('DOMContentLoaded', function() {
    const filterForm = document.getElementById('flashcardFilterForm');
    const levelSelect = document.getElementById('levelSelect');
    const statusSelect = document.getElementById('statusSelect');
    const shuffleToggle = document.getElementById('shuffleToggle');
    const cardIndexInput = document.getElementById('cardIndexInput');
    const sceneContainer = document.getElementById('flashcard-scene-container');

    const learnedCountEl = document.getElementById('global-learned-count');
    const totalCountEl = document.getElementById('global-total-count');
    const percentDisplayEl = document.getElementById('global-percent-display');
    const progressBarFill = document.getElementById('progress-bar-fill');

    // Helper: Reset & Hentikan Suara TTS yang sedang berjalan
    function resetTTSEngine() {
        if (typeof EmuTTS !== 'undefined') {
            if (typeof EmuTTS.stop === 'function') EmuTTS.stop();
            if (typeof EmuTTS.init === 'function') EmuTTS.init();
        }
    }

    // ============================================================
    // 1. FETCH RESULTS (AJAX FILTER & NAVIGATION)
    // ============================================================
    function fetchResults() {
        if (!filterForm || !sceneContainer) return;

        // Hentikan audio TTS jika sedang diputar sebelum ganti kartu
        resetTTSEngine();

        const formData = new FormData(filterForm);
        const params = new URLSearchParams(formData).toString();

        sceneContainer.style.opacity = '0.4';
        sceneContainer.style.transition = 'opacity 0.2s ease';

        // Menembak ke filterForm.action (URL /flashcard)
        fetch(`${filterForm.action}?${params}`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(response => {
                if (!response.ok) throw new Error('Response network error');
                return response.text();
            })
            .then(html => {
                sceneContainer.innerHTML = html;
                sceneContainer.style.opacity = '1';

                // Re-inisialisasi TTS setelah DOM kartu baru disisipkan
                resetTTSEngine();

                // Sync URL di browser agar ramah bookmark/reload
                window.history.replaceState(null, "", `${filterForm.action}?${params}`);
            })
            .catch(error => {
                console.error('Error fetching flashcard:', error);
                sceneContainer.style.opacity = '1';
            });
    }

    // Listener Perubahan Dropdown / Switch Filter
    if (levelSelect) {
        levelSelect.addEventListener('change', () => {
            if (cardIndexInput) cardIndexInput.value = 0;
            fetchResults();
        });
    }

    if (statusSelect) {
        statusSelect.addEventListener('change', () => {
            if (cardIndexInput) cardIndexInput.value = 0;
            fetchResults();
        });
    }

    if (shuffleToggle) {
        shuffleToggle.addEventListener('change', () => {
            if (cardIndexInput) cardIndexInput.value = 0;
            fetchResults();
        });
    }

    // Navigasi Kartu (Tombol Prev / Next)
    document.addEventListener('click', function(e) {
        const navBtn = e.target.closest('.btn-nav-card');
        if (!navBtn || navBtn.disabled) return;

        e.preventDefault();
        const targetIndex = navBtn.getAttribute('data-index');
        if (targetIndex !== null && cardIndexInput) {
            cardIndexInput.value = targetIndex;
            fetchResults();
        }
    });

    // ============================================================
    // 2. TOGGLE COMPLETE (LEARNING PROGRESS) - HOSTING SAFE & REAL-TIME
    // ============================================================
    document.addEventListener('click', function(e) {
        const btn = e.target.closest('.btn-toggle-learn');
        if (!btn) return;

        e.preventDefault();
        const url = btn.getAttribute('data-url');
        if (!url || btn.disabled) return;

        btn.disabled = true;

        fetch(url, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(async response => {
                if (response.status === 401) {
                    alert('Silakan login terlebih dahulu untuk menandai progres belajar.');
                    window.location.reload();
                    throw new Error('Unauthorized');
                }

                // Ambil respons sebagai teks mentah untuk menghindari crash parsing JSON akibat spasi/warning hosting
                const rawText = await response.text();
                let data = {};

                try {
                    data = JSON.parse(rawText);
                } catch (parseErr) {
                    console.warn('Respon server bukan JSON murni:', rawText);
                    if (response.ok) {
                        data = { success: true };
                    } else {
                        throw new Error('Format respon server tidak valid.');
                    }
                }

                if (data.success || response.ok) {
                    const isLearned = typeof data.isLearned !== 'undefined' ?
                        Boolean(data.isLearned) :
                        !btn.classList.contains('btn-outline-secondary');

                    const icon = btn.querySelector('i');
                    const btnText = btn.querySelector('.btn-text');

                    if (isLearned) {
                        btn.className = 'btn btn-success text-white btn-lg rounded-pill px-5 fw-bold shadow-sm transition-all btn-toggle-learn';
                        if (icon) icon.className = 'bi bi-check-circle-fill me-1.5 icon-status';
                        if (btnText) btnText.textContent = 'Telah dipelajari';
                    } else {
                        btn.className = 'btn btn-outline-secondary border-light-subtle btn-lg rounded-pill px-5 fw-bold shadow-sm transition-all btn-toggle-learn';
                        if (icon) icon.className = 'bi bi-circle me-1.5 icon-status';
                        if (btnText) btnText.textContent = 'Tandai dipelajari';
                    }

                    // Sinkronisasi data statistik real-time presisi dari backend
                    if (data.stats) {
                        updateHeaderProgressRealtime(data.stats);
                    } else {
                        updateHeaderProgress(isLearned ? 1 : -1);
                    }
                } else {
                    alert(data.message || 'Gagal mengubah status hafalan.');
                }
            })
            .catch(err => {
                if (err.message !== 'Unauthorized') {
                    console.error('Error toggling progress:', err);
                    // Fallback reload otomatis jika terjadi gangguan jaringan/hosting agar sinkron
                    location.reload();
                }
            })
            .finally(() => {
                btn.disabled = false;
            });
    });

    function updateHeaderProgressRealtime(stats) {
        if (learnedCountEl && typeof stats.learned !== 'undefined') {
            learnedCountEl.textContent = stats.learned;
        }
        if (totalCountEl && typeof stats.total !== 'undefined') {
            totalCountEl.textContent = stats.total;
        }
        if (percentDisplayEl && typeof stats.percentage !== 'undefined') {
            percentDisplayEl.textContent = `${stats.percentage}%`;
        }
        if (progressBarFill && typeof stats.percentage !== 'undefined') {
            progressBarFill.style.width = `${stats.percentage}%`;
            progressBarFill.setAttribute('aria-valuenow', stats.percentage);
        }
    }

    function updateHeaderProgress(change) {
        if (!learnedCountEl || !totalCountEl) return;

        let learned = parseInt(learnedCountEl.textContent || '0', 10) + change;
        let total = parseInt(totalCountEl.textContent || '0', 10);

        learned = Math.max(0, Math.min(learned, total));
        learnedCountEl.textContent = learned;

        let percent = total > 0 ? Math.round((learned / total) * 100) : 0;

        if (percentDisplayEl) percentDisplayEl.textContent = `${percent}%`;
        if (progressBarFill) {
            progressBarFill.style.width = `${percent}%`;
            progressBarFill.setAttribute('aria-valuenow', percent);
        }
    }

    function updateHeaderProgress(change) {
        if (!learnedCountEl || !totalCountEl) return;

        let learned = parseInt(learnedCountEl.textContent || '0', 10) + change;
        let total = parseInt(totalCountEl.textContent || '0', 10);

        learned = Math.max(0, Math.min(learned, total));
        learnedCountEl.textContent = learned;

        let percent = total > 0 ? Math.round((learned / total) * 100) : 0;

        if (percentDisplayEl) percentDisplayEl.textContent = `${percent}%`;
        if (progressBarFill) {
            progressBarFill.style.width = `${percent}%`;
            progressBarFill.setAttribute('aria-valuenow', percent);
        }
    }

    // ============================================================
    // 3. FLIP CARD & KEYBOARD SHORTCUTS
    // ============================================================
    document.addEventListener('click', function(e) {
        const flashcardEl = document.getElementById('flashcardFlipWrapper');
        if (flashcardEl && flashcardEl.contains(e.target)) {
            // Jangan balik kartu jika tombol audio TTS atau aksi lainnya diklik
            if (!e.target.closest('button') && !e.target.closest('a') && !e.target.closest('input') && !e.target.closest('select')) {
                flashcardEl.classList.toggle('flipped');
            }
        }
    });

    document.addEventListener('keydown', function(e) {
        if (['INPUT', 'TEXTAREA', 'SELECT', 'BUTTON'].includes(document.activeElement.tagName)) return;

        const flashcardEl = document.getElementById('flashcardFlipWrapper');

        if (e.code === 'Space') {
            e.preventDefault();
            if (flashcardEl) flashcardEl.classList.toggle('flipped');
        } else if (e.code === 'ArrowLeft') {
            const currentIdx = parseInt(cardIndexInput ? cardIndexInput.value : 0, 10);
            const prevBtn = document.querySelector(`.btn-nav-card[data-index="${currentIdx - 1}"]`);
            if (prevBtn && !prevBtn.disabled) prevBtn.click();
        } else if (e.code === 'ArrowRight') {
            const currentIdx = parseInt(cardIndexInput ? cardIndexInput.value : 0, 10);
            const nextBtn = document.querySelector(`.btn-nav-card[data-index="${currentIdx + 1}"]`);
            if (nextBtn && !nextBtn.disabled) nextBtn.click();
        }
    });
});