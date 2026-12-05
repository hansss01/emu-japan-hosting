/**
 * ============================================================
 * EMU Japan Web
 * File        : public/assets/js/pages/materials/material.js
 * Deskripsi   : Material Filter Engine & Auto-Submit (Hybrid Server/Client)
 * System      : EMU Japan Design System v2.3
 * ============================================================
 */

document.addEventListener('DOMContentLoaded', function() {
    initUnifiedMaterialFilter();
    initMaterialFormAutoSubmit();
    initMobileFilterChevron();
});

/**
 * 1. FILTER CLIENT-SIDE (Real-time DOM filtering & Segmented Controls)
 */
function initUnifiedMaterialFilter() {
    const statusSelect = document.getElementById('selectMaterialStatus');
    const levelSelect = document.getElementById('selectMaterialLevel');
    const categoryCards = document.querySelectorAll('.category-learning-card');
    const globalEmptyState = document.getElementById('filterEmptyState');

    /**
     * Helper: Normalisasi string Level ke format standar (e.g. "N5", "ALL")
     */
    function normalizeLevel(val) {
        if (!val) return 'ALL';
        let str = String(val).trim().toUpperCase();
        str = str.replace('JLPT', '').replace('-', '').trim();
        if (str === 'ALL' || str === '' || str === '*') return 'ALL';
        if (!str.startsWith('N') && !isNaN(str)) {
            str = 'N' + str;
        }
        return str;
    }

    /**
     * Terapkan Filter & Evaluasi Tampilan Item
     */
    function applyFilters() {
        const globalStatus = statusSelect ? statusSelect.value.toLowerCase().trim() : 'all';
        const globalLevelFilter = levelSelect ? normalizeLevel(levelSelect.value) : 'ALL';

        let totalVisibleGlobal = 0;

        categoryCards.forEach((card) => {
            const materialItems = card.querySelectorAll('.material-item-row');
            const catEmptyState = card.querySelector('.level-empty-state');

            // 1. Dapatkan level aktif dari Segmented Switcher kategori ini
            const activeSwitcherBtn = card.querySelector('.emu-segmented-control .control-item.active');
            const categoryLocalLevel = activeSwitcherBtn ?
                normalizeLevel(activeSwitcherBtn.getAttribute('data-filter-level')) :
                'ALL';

            let visibleInCat = 0;

            materialItems.forEach((item) => {
                // Read data-completed (support boolean string / number)
                const rawCompleted = item.getAttribute('data-completed');
                const isCompleted = rawCompleted === '1' || rawCompleted === 'true';

                // Read data-level
                const itemLevel = normalizeLevel(item.getAttribute('data-level'));

                // Evaluasi Status
                let matchStatus = false;
                if (globalStatus === 'all') {
                    matchStatus = true;
                } else if (globalStatus === 'completed' && isCompleted) {
                    matchStatus = true;
                } else if (globalStatus === 'uncompleted' && !isCompleted) {
                    matchStatus = true;
                }

                // Evaluasi Level (Cocokkan dengan switcher lokal kategori)
                let matchLevel = false;
                if (categoryLocalLevel === 'ALL' || itemLevel === categoryLocalLevel) {
                    matchLevel = true;
                }

                // Hasil Filter per Item
                if (matchStatus && matchLevel) {
                    item.classList.remove('d-none');
                    item.style.removeProperty('display');
                    visibleInCat++;
                } else {
                    item.classList.add('d-none');
                }
            });

            // Tampilkan Empty State khusus di dalam kategori jika item 0
            if (catEmptyState) {
                if (visibleInCat === 0 && materialItems.length > 0) {
                    catEmptyState.classList.remove('d-none');
                } else {
                    catEmptyState.classList.add('d-none');
                }
            }

            // Sembunyikan/Tampilkan Kartu Kategori secara utuh
            if (visibleInCat > 0) {
                card.classList.remove('d-none');
            } else {
                card.classList.add('d-none');
            }

            totalVisibleGlobal += visibleInCat;
        });

        // Global Empty State saat seluruh item di semua kategori tidak ada yang cocok
        if (globalEmptyState) {
            if (totalVisibleGlobal === 0) {
                globalEmptyState.classList.remove('d-none');
            } else {
                globalEmptyState.classList.add('d-none');
            }
        }
    }

    // Event: Dropdown Status Belajar Berubah
    if (statusSelect) {
        statusSelect.addEventListener('change', applyFilters);
    }

    // Event: Dropdown Level Global Berubah -> SINKRONKAN SELURUH SWITCHER LOKAL
    if (levelSelect) {
        levelSelect.addEventListener('change', function() {
            const selectedLevel = normalizeLevel(this.value);

            categoryCards.forEach((card) => {
                const switcherBtns = card.querySelectorAll('.emu-segmented-control .control-item');
                let foundMatch = false;

                switcherBtns.forEach((btn) => {
                    const btnLvl = normalizeLevel(btn.getAttribute('data-filter-level'));
                    if (btnLvl === selectedLevel) {
                        btn.classList.add('active');
                        foundMatch = true;
                    } else {
                        btn.classList.remove('active');
                    }
                });

                // Jika level yang dipilih tidak ada pada switcher kategori ini, aktifkan 'ALL'
                if (!foundMatch) {
                    switcherBtns.forEach((btn) => {
                        const btnLvl = normalizeLevel(btn.getAttribute('data-filter-level'));
                        if (btnLvl === 'ALL') {
                            btn.classList.add('active');
                        }
                    });
                }
            });

            applyFilters();
        });
    }

    // Event: Switcher Level Per-Kategori Diklik
    categoryCards.forEach((card) => {
        const switcherBtns = card.querySelectorAll('.emu-segmented-control .control-item');

        switcherBtns.forEach((btn) => {
            btn.addEventListener('click', function(e) {
                e.stopPropagation(); // Cegah event toggle lain (misal Accordion)

                // Set Active State pada Switcher Kategori Ini
                switcherBtns.forEach((b) => b.classList.remove('active'));
                this.classList.add('active');

                applyFilters();
            });
        });
    });

    // Jalankan kalkulasi awal saat halaman selesai dimuat
    applyFilters();
}

/**
 * 2. FILTER SERVER-SIDE (Auto-Submit Form pada OnChange)
 */
function initMaterialFormAutoSubmit() {
    const materialFilterForm = document.getElementById('materialFilterForm');

    if (materialFilterForm) {
        const selects = materialFilterForm.querySelectorAll('select');
        selects.forEach((select) => {
            select.addEventListener('change', () => {
                materialFilterForm.submit();
            });
        });
    }
}

/**
 * 3. UI ANIMASI (Rotasi Chevron Collapse Mobile)
 */
function initMobileFilterChevron() {
    const mobileCollapse = document.getElementById('mobileMaterialFilterCollapse');
    const filterChevron = document.querySelector('.filter-chevron');

    if (mobileCollapse && filterChevron) {
        mobileCollapse.addEventListener('show.bs.collapse', () => {
            filterChevron.style.transform = 'rotate(180deg)';
        });

        mobileCollapse.addEventListener('hide.bs.collapse', () => {
            filterChevron.style.transform = 'rotate(0deg)';
        });
    }
}