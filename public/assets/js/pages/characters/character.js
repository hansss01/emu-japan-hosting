/**
 * ============================================================================
 * MODULE: CHARACTER PROGRESS TRACKER, LIVE SWITCHER, NAV & TTS INTEGRATION
 * EMU Japan - Japanese Learning Reference Interface
 * ============================================================================
 */

document.addEventListener('DOMContentLoaded', function() {
    setupCharacterModal();
    setupResetProgress();
    setupAksaraSwitcher();
    setupCharacterNavigation();
});

let isCharacterModalInitialized = false;

/**
 * HELPER: Ambil semua kartu karakter di halaman yang aktif
 */
function getActiveCharCards() {
    return Array.from(document.querySelectorAll('.js-char-card'));
}

/**
 * HELPER: Update isi modal berdasarkan elemen kartu tertentu
 */
function populateModalWithCardData(card) {
    if (!card) return;

    const modalJp = document.getElementById('modalCharJp');
    const modalRomaji = document.getElementById('modalCharRomaji');
    const modalExample = document.getElementById('modalCharExample');
    const modalMeaning = document.getElementById('modalCharMeaning');
    const modalType = document.getElementById('modalCharType');
    const modalGroup = document.getElementById('modalCharGroup');
    const btnToggleLearned = document.getElementById('btnToggleLearned');

    const id = card.getAttribute('data-id') || '';
    const char = card.getAttribute('data-char') || '-';
    const romaji = card.getAttribute('data-romaji') || '-';
    const example = card.getAttribute('data-example') || '-';
    const meaning = card.getAttribute('data-meaning') || '-';
    const type = card.getAttribute('data-type') || 'hiragana';
    const group = card.getAttribute('data-group') || '';
    const isLearned = card.getAttribute('data-learned') === '1';

    if (modalJp) modalJp.textContent = char;
    if (modalRomaji) modalRomaji.textContent = romaji;
    if (modalMeaning) modalMeaning.textContent = meaning;
    if (modalType) modalType.textContent = type;
    if (modalGroup) modalGroup.textContent = group ? `Baris ${group}` : 'Dasar';

    if (modalExample) {
        modalExample.innerHTML = highlightCharacterInExample(example, char);
    }

    // TTS Audio Update
    const btnPlayAudio = document.getElementById('btnPlayAudio');
    if (btnPlayAudio) {
        btnPlayAudio.setAttribute('data-text', char);
    }

    const btnPlayExampleAudio = document.getElementById('btnPlayExampleAudio');
    if (btnPlayExampleAudio) {
        btnPlayExampleAudio.setAttribute('data-text', (example !== '-' && example !== '') ? example : '');
    }

    if (btnToggleLearned) {
        btnToggleLearned.setAttribute('data-id', id);
        btnToggleLearned.setAttribute('data-type', type.toLowerCase());
        updateModalButtonState(isLearned);
    }

    // Simpan referensi kartu yang sedang aktif pada elemen modal
    const modalElement = document.getElementById('charDetailModal');
    if (modalElement) {
        modalElement.setAttribute('data-current-id', id);
    }

    // Update state tombol prev/next (disable jika di ujung)
    updateNavButtonsState(card);
}

/**
 * Update Status Disabled pada Tombol Navigasi Prev / Next
 */
function updateNavButtonsState(currentCard) {
    const cards = getActiveCharCards();
    const currentIndex = cards.indexOf(currentCard);

    const btnPrev = document.getElementById('btnCharPrev');
    const btnNext = document.getElementById('btnCharNext');

    if (btnPrev) {
        btnPrev.disabled = currentIndex <= 0;
        btnPrev.classList.toggle('disabled', currentIndex <= 0);
    }

    if (btnNext) {
        btnNext.disabled = currentIndex >= cards.length - 1 || currentIndex === -1;
        btnNext.classList.toggle('disabled', currentIndex >= cards.length - 1 || currentIndex === -1);
    }
}

/**
 * FITUR TOMBOL PREV & NEXT (LUAR MODAL)
 */
function setupCharacterNavigation() {
    const btnPrev = document.getElementById('btnCharPrev');
    const btnNext = document.getElementById('btnCharNext');
    const modalElement = document.getElementById('charDetailModal');

    if (!modalElement) return;

    // Cegah event click pada tombol nav menjalar hingga menutup modal
    [btnPrev, btnNext].forEach(btn => {
        if (btn) {
            btn.addEventListener('click', function(e) {
                e.stopPropagation();
                e.preventDefault();

                const currentId = modalElement.getAttribute('data-current-id');
                const cards = getActiveCharCards();
                let currentIndex = cards.findIndex(c => c.getAttribute('data-id') === currentId);

                if (currentIndex === -1) return;

                if (this.id === 'btnCharPrev' && currentIndex > 0) {
                    currentIndex--;
                } else if (this.id === 'btnCharNext' && currentIndex < cards.length - 1) {
                    currentIndex++;
                }

                const targetCard = cards[currentIndex];
                if (targetCard) {
                    populateModalWithCardData(targetCard);
                }
            });
        }
    });
}

/**
 * 1. SET UP MODAL DETAIL & TOGGLE LEARNED (SAVE PROGRESS + TTS INTEGRATION)
 */
function setupCharacterModal() {
    const modalElement = document.getElementById('charDetailModal');
    if (!modalElement || isCharacterModalInitialized) return;

    isCharacterModalInitialized = true;
    const btnToggleLearned = document.getElementById('btnToggleLearned');

    // A. DELEGATION KLIK KARTU KARAKTER
    document.addEventListener('click', function(e) {
        const card = e.target.closest('.js-char-card');
        if (!card) return;

        populateModalWithCardData(card);

        const charModal = bootstrap.Modal.getInstance(modalElement) || new bootstrap.Modal(modalElement);
        charModal.show();
    });

    // B. SIMPAN / TANDAI SUDAH DIPELAJARI VIA AJAX
    if (btnToggleLearned) {
        btnToggleLearned.addEventListener('click', function(e) {
            e.preventDefault();

            const itemId = this.getAttribute('data-id') || '';
            const charType = this.getAttribute('data-type') || 'hiragana';
            const targetEndpoint = this.getAttribute('data-endpoint') || '/characters/toggle-learned';

            if (!itemId || itemId === '0') {
                alert('ID Karakter tidak valid.');
                return;
            }

            this.disabled = true;

            const formData = new FormData();
            formData.append('item_id', itemId);
            formData.append('type', charType);

            fetch(targetEndpoint, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                })
                .then(async res => {
                    const rawText = await res.text();
                    let data = {};

                    try {
                        data = JSON.parse(rawText);
                    } catch (parseErr) {
                        console.warn('Respon server bukan JSON murni:', rawText);
                        if (res.ok) {
                            data = { success: true };
                        } else {
                            throw new Error('Format respon server tidak valid.');
                        }
                    }

                    btnToggleLearned.disabled = false;

                    if (data.success || res.ok) {
                        const isLearned = (typeof data.is_completed !== 'undefined') ?
                            Boolean(data.is_completed) :
                            !btnToggleLearned.classList.contains('btn-success');

                        // Update tombol & status kartu
                        updateModalButtonState(isLearned);

                        const activeCard = document.querySelector(`.js-char-card[data-id="${itemId}"]`);
                        if (activeCard) {
                            activeCard.setAttribute('data-learned', isLearned ? '1' : '0');
                            activeCard.dataset.learned = isLearned ? '1' : '0';

                            const indicator = activeCard.querySelector('.learned-indicator');
                            if (isLearned) {
                                activeCard.classList.add('is-learned');
                                if (indicator) indicator.classList.remove('d-none');
                            } else {
                                activeCard.classList.remove('is-learned');
                                if (indicator) indicator.classList.add('d-none');
                            }
                        }

                        // Update Progress Bar
                        if (data.stats) {
                            updateProgressUI(data.stats);
                        }

                        // Notification Handlers
                        if (data.achievements && window.EmuNotifier) {
                            window.EmuNotifier.handleResponse(data);
                        }
                    } else {
                        alert(data.message || 'Gagal memperbarui status.');
                    }
                })
                .catch(err => {
                    btnToggleLearned.disabled = false;
                    console.error('Fetch Error:', err);
                    location.reload();
                });
        });
    }
}

/**
 * 2. FITUR RESET PROGRESS BELAJAR VIA AJAX
 */
function setupResetProgress() {
    const btnReset = document.getElementById('btnResetProgress');
    if (!btnReset) return;

    btnReset.addEventListener('click', function(e) {
        e.preventDefault();

        const charType = this.getAttribute('data-type') || 'hiragana';
        const targetEndpoint = this.getAttribute('data-endpoint') || '/characters/reset';

        if (!confirm(`Apakah Anda yakin ingin mereset seluruh progres ${charType.toUpperCase()}?`)) {
            return;
        }

        const formData = new FormData();
        formData.append('type', charType);

        fetch(targetEndpoint, {
                method: 'POST',
                body: formData,
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    document.querySelectorAll(`.js-char-card[data-type="${charType}"]`).forEach(card => {
                        card.setAttribute('data-learned', '0');
                        card.dataset.learned = '0';
                        card.classList.remove('is-learned');
                        const indicator = card.querySelector('.learned-indicator');
                        if (indicator) indicator.classList.add('d-none');
                    });

                    if (data.stats) {
                        updateProgressUI(data.stats);
                    } else {
                        updateProgressUI({ learned: 0, total: 46, percentage: 0 });
                    }

                    updateModalButtonState(false);
                    alert(data.message || 'Progres berhasil direset.');
                } else {
                    alert(data.message || 'Gagal mereset progres.');
                }
            })
            .catch(err => {
                console.error('Reset Error:', err);
                alert('Terjadi kesalahan koneksi saat mereset.');
            });
    });
}

/**
 * 3. SWITCHER OTOMATIS (HIRAGANA / KATAKANA) TANPA RELOAD
 */
function setupAksaraSwitcher() {
    const controlItems = document.querySelectorAll('.character-segmented-control .control-item');
    if (!controlItems.length) return;

    controlItems.forEach(item => {
        item.addEventListener('click', function(e) {
            e.preventDefault();

            const targetUrl = this.getAttribute('href') || this.getAttribute('data-url');
            const targetTab = this.getAttribute('data-tab');
            const title = this.getAttribute('data-title');
            const jpText = this.getAttribute('data-jp');
            const watermark = this.getAttribute('data-watermark');

            controlItems.forEach(btn => {
                btn.classList.remove('active', 'bg-danger', 'text-white', 'shadow-none');
                btn.classList.add('text-secondary', 'bg-transparent');
            });

            this.classList.add('active', 'bg-danger', 'text-white', 'shadow-none');
            this.classList.remove('text-secondary', 'bg-transparent');

            const heroTitle = document.getElementById('heroTitle');
            const heroJapanese = document.getElementById('heroJapanese');
            const heroWatermark = document.getElementById('heroWatermark');
            const btnReset = document.getElementById('btnResetProgress');
            const btnResetText = document.getElementById('btnResetText');

            if (heroTitle) heroTitle.textContent = title;
            if (heroJapanese) heroJapanese.textContent = jpText;
            if (heroWatermark) heroWatermark.textContent = watermark;

            if (btnReset) {
                btnReset.setAttribute('data-type', targetTab);
                if (btnResetText) btnResetText.textContent = `Reset Progres ${title}`;
            }

            fetch(targetUrl, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                })
                .then(res => res.text())
                .then(html => {
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');

                    const selectorList = '#characterContent, .character-content-container, #characterGridContainer, .character-cards-wrapper';

                    let newContainer = doc.querySelector(selectorList);
                    let currentContainer = document.querySelector(selectorList);

                    if (!currentContainer) {
                        const firstRow = document.querySelector('.kana-learning-row');
                        if (firstRow) currentContainer = firstRow.parentElement;
                    }
                    if (!newContainer) {
                        const firstNewRow = doc.querySelector('.kana-learning-row');
                        if (firstNewRow) newContainer = firstNewRow.parentElement;
                    }

                    if (newContainer && currentContainer) {
                        currentContainer.innerHTML = newContainer.innerHTML;
                    } else {
                        const newRows = doc.querySelectorAll('.kana-learning-row');
                        if (newRows.length > 0 && currentContainer) {
                            currentContainer.innerHTML = '';
                            newRows.forEach(row => currentContainer.appendChild(row.cloneNode(true)));
                        }
                    }

                    const newPercent = doc.getElementById('global-percent-display');
                    const newLearned = doc.getElementById('global-learned-count');
                    const newTotal = doc.getElementById('global-total-count');
                    const newFill = doc.getElementById('progress-bar-fill');

                    if (newPercent && document.getElementById('global-percent-display')) {
                        document.getElementById('global-percent-display').textContent = newPercent.textContent;
                    }
                    if (newLearned && document.getElementById('global-learned-count')) {
                        document.getElementById('global-learned-count').textContent = newLearned.textContent;
                    }
                    if (newTotal && document.getElementById('global-total-count')) {
                        document.getElementById('global-total-count').textContent = newTotal.textContent;
                    }
                    if (newFill && document.getElementById('progress-bar-fill')) {
                        document.getElementById('progress-bar-fill').style.width = newFill.style.width;
                    }

                    history.pushState({ type: targetTab }, '', targetUrl);
                })
                .catch(err => {
                    console.error('Switcher Error:', err);
                    window.location.href = targetUrl;
                });
        });
    });
}

/**
 * HELPER: UPDATE PROGRESS BAR BANNER
 */
function updateProgressUI(stats) {
    const fillBar = document.getElementById('progress-bar-fill');
    const percentText = document.getElementById('global-percent-display');
    const learnedCount = document.getElementById('global-learned-count');
    const totalCount = document.getElementById('global-total-count');

    if (fillBar) fillBar.style.width = `${stats.percentage}%`;
    if (percentText) percentText.textContent = `${stats.percentage}%`;
    if (learnedCount) learnedCount.textContent = stats.learned;
    if (totalCount) totalCount.textContent = stats.total;
}

/**
 * HELPER: HIGHLIGHT KARAKTER DI MODAL
 */
function highlightCharacterInExample(exampleText, targetChar) {
    if (!exampleText || exampleText === '-') return '-';
    if (!targetChar) return exampleText;
    const escapedTarget = targetChar.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
    const regex = new RegExp(escapedTarget, 'g');
    return exampleText.replace(regex, `<span class="char-highlight-badge">${targetChar}</span>`);
}

/**
 * HELPER: MODAL BUTTON TOGGLE STATE
 */
function updateModalButtonState(isLearned) {
    const btnToggleLearned = document.getElementById('btnToggleLearned');
    const btnLearnedText = document.getElementById('btnLearnedText');
    const btnLearnedIcon = document.getElementById('btnLearnedIcon');

    if (!btnToggleLearned) return;

    if (isLearned) {
        btnToggleLearned.className = 'btn btn-success w-100 rounded-pill py-2.5 fw-semibold btn-toggle-learned';
        if (btnLearnedText) btnLearnedText.textContent = 'Sudah Dipelajari';
        if (btnLearnedIcon) btnLearnedIcon.className = 'bi bi-check-circle-fill me-1';
    } else {
        btnToggleLearned.className = 'btn btn-outline-danger w-100 rounded-pill py-2.5 fw-semibold btn-toggle-learned';
        if (btnLearnedText) btnLearnedText.textContent = 'Tandai Sudah Dipelajari';
        if (btnLearnedIcon) btnLearnedIcon.className = 'bi bi-circle me-1';
    }
}

/**
 * HELPER / FALLBACK: AUDIO TTS
 */
function playCharacterSound() {
    const modalCharJp = document.getElementById('modalCharJp');
    if (modalCharJp && typeof EmuTTS !== 'undefined') {
        const charText = modalCharJp.textContent.trim();
        if (charText && charText !== '-') {
            EmuTTS.speak(charText, { rate: 0.75 });
        }
    }
}