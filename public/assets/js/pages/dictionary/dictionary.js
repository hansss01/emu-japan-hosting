/**
 * EMU JAPAN WEB
 * Dictionary Module JavaScript - Refactored Standard (Fix Icon & URL Subfolder)
 */

document.addEventListener('DOMContentLoaded', function() {
    const filterForm = document.getElementById('filterForm');
    const searchInput = document.getElementById('searchInput');
    const levelSelect = document.getElementById('levelSelect');
    const categorySelect = document.getElementById('categorySelect');
    const statusLearnSelect = document.getElementById('statusLearnSelect');
    const sortSelect = document.getElementById('sortSelect');
    const dictionaryList = document.getElementById('dictionary-list');

    const learnedCountEl = document.getElementById('global-learned-count');
    const totalCountEl = document.getElementById('global-total-count');
    const percentDisplayEl = document.getElementById('global-percent-display');
    const progressBarFill = document.getElementById('progress-bar-fill');

    let debounceTimer;

    // ============================================================
    // 1. FETCH RESULTS (AJAX FILTER)
    // ============================================================
    function fetchResults() {
        if (!filterForm || !dictionaryList) return;

        const formData = new FormData(filterForm);
        const params = new URLSearchParams(formData).toString();

        dictionaryList.style.opacity = '0.4';
        dictionaryList.style.transition = 'opacity 0.2s ease';

        fetch(`${filterForm.action}?${params}`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(response => {
                if (!response.ok) throw new Error('Response network error');
                return response.text();
            })
            .then(html => {
                dictionaryList.innerHTML = html;
                dictionaryList.style.opacity = '1';
            })
            .catch(error => {
                console.error('Error fetching items:', error);
                dictionaryList.style.opacity = '1';
            });
    }

    if (filterForm) {
        filterForm.addEventListener('submit', e => {
            e.preventDefault();
            fetchResults();
        });
    }

    if (searchInput) {
        searchInput.addEventListener('input', () => {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(fetchResults, 400);
        });
    }

    if (levelSelect) levelSelect.addEventListener('change', fetchResults);
    if (categorySelect) categorySelect.addEventListener('change', fetchResults);
    if (statusLearnSelect) statusLearnSelect.addEventListener('change', fetchResults);
    if (sortSelect) sortSelect.addEventListener('change', fetchResults);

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

                // Ambil respons mentah untuk mencegah crash JSON akibat spasi/warning hosting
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
                    const isLearned = (typeof data.isLearned !== 'undefined') ?
                        Boolean(data.isLearned) :
                        (btn.classList.contains('btn-outline-secondary') || btn.querySelector('.bi-circle'));

                    const icon = btn.querySelector('i');
                    const btnText = btn.querySelector('.btn-text');
                    const card = btn.closest('.dictionary-item-card');

                    // Cek Tipe Tombol: Tombol Utama / Shuffle vs Tombol Ceklis Kecil Grid
                    const isPillButton = btn.classList.contains('rounded-pill') && btnText !== null;

                    if (isPillButton) {
                        // --- OPSI A: HANDLE TOMBOL PILL UTAMA / SHUFFLE ---
                        if (isLearned) {
                            btn.className = 'btn btn-sm rounded-pill px-4 py-2 fw-bold transition-all btn-toggle-learn btn-success text-white';
                            if (icon) icon.className = 'bi bi-check-circle-fill me-1.5';
                            if (btnText) btnText.textContent = 'Telah dipelajari';
                        } else {
                            btn.className = 'btn btn-sm rounded-pill px-4 py-2 fw-bold transition-all btn-toggle-learn btn-outline-secondary border-light-subtle';
                            if (icon) icon.className = 'bi bi-circle me-1.5';
                            if (btnText) btnText.textContent = 'Tandai dipelajari';
                        }
                    } else {
                        // --- OPSI B: HANDLE TOMBOL CEKLIS KECIL DI GRID ITEMS ---
                        if (isLearned) {
                            if (icon) icon.className = 'bi bi-check-circle-fill text-success fs-4 icon-check';
                            btn.setAttribute('title', 'Tandai belum dipelajari');
                            if (card) card.classList.add('border-success-subtle', 'bg-success-subtle-light');
                        } else {
                            if (icon) icon.className = 'bi bi-circle text-muted fs-4 icon-check';
                            btn.setAttribute('title', 'Tandai telah dipelajari');
                            if (card) card.classList.remove('border-success-subtle', 'bg-success-subtle-light');
                        }
                    }

                    // Sinkronisasi Progress Counter & Progress Bar secara Real-Time
                    if (data.stats) {
                        updateDictionaryProgressRealtime(data.stats);
                    } else if (typeof updateHeaderProgress === 'function') {
                        updateHeaderProgress(isLearned ? 1 : -1);
                    }
                } else {
                    alert(data.message || 'Gagal mengubah status hafalan.');
                }
            })
            .catch(err => {
                if (err.message !== 'Unauthorized') {
                    console.error('Error toggling progress:', err);
                    // Fallback aman: jika hosting benar-benar bermasalah, lakukan reload agar tersinkronisasi
                    location.reload();
                }
            })
            .finally(() => {
                btn.disabled = false;
            });
    });

    function updateDictionaryProgressRealtime(stats) {
        const learnedCountEl = document.getElementById('global-learned-count');
        const totalCountEl = document.getElementById('global-total-count');
        const percentDisplayEl = document.getElementById('global-percent-display');
        const progressBarFill = document.getElementById('progress-bar-fill');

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

    // ============================================================
    // 3. SHUFFLE / NEXT RANDOM WORD (AJAX)
    // ============================================================
    document.addEventListener('click', function(e) {
        const nextBtn = e.target.closest('#btn-next-shuffle');
        if (!nextBtn) return;

        const levelVal = levelSelect ? levelSelect.value : 1;
        const fetchUrl = `${nextBtn.getAttribute('data-url')}?level=${levelVal}`;

        nextBtn.disabled = true;

        fetch(fetchUrl, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success && data.word) {
                    const w = data.word;
                    document.getElementById('shuffle-romaji').textContent = w.romaji || '';
                    document.getElementById('shuffle-japanese').textContent = w.japanese || '';
                    document.getElementById('shuffle-kana').textContent = w.kana || '';
                    document.getElementById('shuffle-meaning').textContent = w.meaning || '';

                    const learnBtn = document.getElementById('shuffle-learn-btn');
                    if (learnBtn) {
                        const isLearned = parseInt(w.is_completed || 0, 10) === 1;

                        // Dapatkan path dasar yang presisi dari origin + pathname (mencegah bug subfolder)
                        const currentPath = window.location.pathname.split('/dictionary')[0];
                        const toggleUrl = `${window.location.origin}${currentPath}/dictionary/${w.id}/toggle-complete`;

                        learnBtn.setAttribute('data-id', w.id);
                        learnBtn.setAttribute('data-url', toggleUrl);

                        const btnIcon = learnBtn.querySelector('i');
                        const btnText = learnBtn.querySelector('.btn-text');

                        if (isLearned) {
                            learnBtn.className = 'btn btn-sm rounded-pill px-4 py-2 fw-bold transition-all btn-toggle-learn btn-success text-white';
                            if (btnIcon) btnIcon.className = 'bi bi-check-circle-fill me-1.5';
                            if (btnText) btnText.textContent = 'Telah dipelajari';
                        } else {
                            learnBtn.className = 'btn btn-sm rounded-pill px-4 py-2 fw-bold transition-all btn-toggle-learn btn-outline-secondary border-light-subtle';
                            if (btnIcon) btnIcon.className = 'bi bi-circle me-1.5';
                            if (btnText) btnText.textContent = 'Tandai dipelajari';
                        }
                    }
                }
            })
            .catch(err => console.error('Error fetching next random word:', err))
            .finally(() => {
                nextBtn.disabled = false;
            });
    });
});