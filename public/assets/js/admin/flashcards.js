/**
 * Admin Flashcards JavaScript Engine - EMU Japan
 * File: public/assets/js/admin/flashcards.js
 */

document.addEventListener('DOMContentLoaded', function() {
    const container = document.querySelector('.quizzes-container');

    // Fallback URL Resolution
    let baseUrl = '/';
    if (container && container.getAttribute('data-base-url')) {
        baseUrl = container.getAttribute('data-base-url');
    } else {
        const pathSegments = window.location.pathname.split('/');
        if (pathSegments.length > 2 && pathSegments[1] !== 'admin') {
            baseUrl = '/' + pathSegments[1] + '/';
        }
    }
    if (!baseUrl.endsWith('/')) baseUrl += '/';

    const isEdit = container ? container.getAttribute('data-is-edit') === '1' : false;
    const currentId = container ? parseInt(container.getAttribute('data-current-id') || '0') : 0;

    // Filter Form Elements
    const filterForm = document.getElementById('flashcardsFilterForm');
    const searchInput = document.getElementById('searchInput');
    const levelFilter = document.getElementById('filterLevel');
    const statusFilter = document.getElementById('filterStatus');
    const sortFilter = document.getElementById('filterSort');
    const resetBtn = document.getElementById('resetFilterBtn');

    // Container Tables & Pagination
    const tableContainer = document.getElementById('flashcardsTableContainer');
    const paginationContainer = document.getElementById('flashcardsPaginationContainer');

    // Form Sort Elements
    const levelSelect = document.getElementById('levelSelect');
    const sortOrderSelect = document.getElementById('sortOrderSelect');
    const sortOrderHelpText = document.getElementById('sortOrderHelpText');
    const sortOrderPreview = document.getElementById('sortOrderPreview');

    // Dynamic Examples Container
    const examplesContainer = document.getElementById('examplesContainer');
    const addExampleBtn = document.getElementById('addExampleBtn');

    // =========================================================================
    // 1. FITUR FILTER AJAX TANPA RELOAD
    // =========================================================================
    let searchDebounceTimer = null;

    function applyFilterAjax(page = 1) {
        if (!filterForm || !tableContainer) return;

        const formData = new FormData(filterForm);
        const params = new URLSearchParams(formData);
        params.set('page', page);

        tableContainer.style.opacity = '0.4';

        fetch(`${baseUrl}admin/flashcards?${params.toString()}`, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(res => {
                if (!res.ok) throw new Error('Network response error');
                return res.json();
            })
            .then(data => {
                tableContainer.style.opacity = '1';

                if (data.table) tableContainer.innerHTML = data.table;
                if (data.pagination && paginationContainer) paginationContainer.innerHTML = data.pagination;

                checkFilterActiveState();
                bindPaginationEvents();
            })
            .catch(err => {
                tableContainer.style.opacity = '1';
                console.error('[EMU Japan] Filter Flashcards AJAX Error:', err);
            });
    }

    function checkFilterActiveState() {
        if (!resetBtn) return;
        const hasActive = (searchInput && searchInput.value.trim() !== '') ||
            (levelFilter && levelFilter.value !== '') ||
            (statusFilter && statusFilter.value !== '') ||
            (sortFilter && sortFilter.value !== 'asc');

        if (hasActive) {
            resetBtn.classList.remove('d-none');
        } else {
            resetBtn.classList.add('d-none');
        }
    }

    function bindPaginationEvents() {
        if (!paginationContainer) return;
        paginationContainer.querySelectorAll('.page-ajax').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const page = this.getAttribute('data-page');
                if (page) applyFilterAjax(page);
            });
        });
    }

    if (filterForm) {
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                clearTimeout(searchDebounceTimer);
                searchDebounceTimer = setTimeout(() => applyFilterAjax(1), 300);
            });
        }

        [levelFilter, statusFilter, sortFilter].forEach(elem => {
            if (elem) {
                elem.addEventListener('change', () => applyFilterAjax(1));
            }
        });

        if (resetBtn) {
            resetBtn.addEventListener('click', function() {
                if (searchInput) searchInput.value = '';
                if (levelFilter) levelFilter.value = '';
                if (statusFilter) statusFilter.value = '';
                if (sortFilter) sortFilter.value = 'asc';

                applyFilterAjax(1);
            });
        }

        bindPaginationEvents();
    }

    // =========================================================================
    // 2. LIVE PREVIEW SORT ORDER VIA AJAX SERVICE (FORM EDIT / CREATE)
    // =========================================================================
    if (levelSelect) {
        levelSelect.addEventListener('change', function() {
            const lvlId = this.value;
            if (!lvlId) {
                if (sortOrderSelect) {
                    sortOrderSelect.disabled = true;
                    sortOrderSelect.innerHTML = '<option value="1">Posisi Ke-1</option>';
                }
                if (sortOrderHelpText) {
                    sortOrderHelpText.textContent = 'Silakan pilih Level JLPT terlebih dahulu untuk mengatur posisi.';
                }
                if (sortOrderPreview) {
                    sortOrderPreview.innerHTML = `
                        <li class="list-group-item bg-transparent py-2 px-0 border-0 text-muted d-flex align-items-center">
                            <i class="bi bi-info-circle me-2 text-warning fs-6"></i>
                            <span>Pilih <strong>Level JLPT</strong> di atas untuk menampilkan pratinjau urutan.</span>
                        </li>
                    `;
                }
                return;
            }

            fetchScopeCardsRealtime(baseUrl, lvlId, currentId, isEdit, sortOrderSelect, sortOrderHelpText, sortOrderPreview);
        });

        if (levelSelect.value) {
            fetchScopeCardsRealtime(baseUrl, levelSelect.value, currentId, isEdit, sortOrderSelect, sortOrderHelpText, sortOrderPreview);
        }
    }

    // =========================================================================
    // 3. DYNAMIC EXAMPLES FORM MANAGER (FLASHCARD_EXAMPLES)
    // =========================================================================
    if (addExampleBtn && examplesContainer) {
        addExampleBtn.addEventListener('click', function() {
            const index = examplesContainer.querySelectorAll('.example-item').length;
            const newExampleHtml = `
                <div class="example-item p-3 bg-light rounded-3 border position-relative">
                    <button type="button" class="btn-close remove-example-btn position-absolute top-0 end-0 m-2" aria-label="Remove"></button>
                    <div class="row g-2">
                        <div class="col-12 col-md-6">
                            <label class="form-label fs-2xs fw-semibold text-dark">Kalimat Jepang (Kanji)</label>
                            <input type="text" name="examples[${index}][example_jp]" class="form-control-admin" placeholder="Contoh: 今日はいい天気です">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label fs-2xs fw-semibold text-dark">Hiragana / Furigana</label>
                            <input type="text" name="examples[${index}][example_hiragana]" class="form-control-admin" placeholder="Contoh: きょうはいいてんきです">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label fs-2xs fw-semibold text-dark">Romaji</label>
                            <input type="text" name="examples[${index}][example_romaji]" class="form-control-admin" placeholder="Contoh: Kyou wa ii tenki desu">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label fs-2xs fw-semibold text-dark">Arti (Bahasa Indonesia)</label>
                            <input type="text" name="examples[${index}][example_id]" class="form-control-admin" placeholder="Contoh: Hari ini cuacanya bagus">
                        </div>
                    </div>
                </div>
            `;
            examplesContainer.insertAdjacentHTML('beforeend', newExampleHtml);
        });

        examplesContainer.addEventListener('click', function(e) {
            if (e.target && e.target.classList.contains('remove-example-btn')) {
                const items = examplesContainer.querySelectorAll('.example-item');
                if (items.length > 1) {
                    e.target.closest('.example-item').remove();
                } else {
                    alert('Minimal harus ada 1 entri contoh kalimat.');
                }
            }
        });
    }
});

/**
 * Fetch Scope Cards untuk Live Preview Sort Order
 */
function fetchScopeCardsRealtime(baseUrl, levelId, currentId, isEdit, sortOrderSelect, sortOrderHelpText, sortOrderPreview) {
    const apiUrl = `${baseUrl}admin/flashcards/api/scope-cards?level_id=${levelId}`;
    const initialSelectedValue = sortOrderSelect ? parseInt(sortOrderSelect.value) : 0;

    fetch(apiUrl, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(res => res.json())
        .then(res => {
            const cards = res.cards || res.data || [];
            renderCardSortPreview(cards, sortOrderPreview, currentId, isEdit);
            renderCardSortOptions(cards, sortOrderSelect, sortOrderHelpText, currentId, isEdit, initialSelectedValue);
        })
        .catch(err => {
            console.error('[EMU Japan] Error fetching scope flashcards:', err);
        });
}

function renderCardSortPreview(items, previewList, currentId, isEdit) {
    if (!previewList) return;

    if (items.length === 0) {
        previewList.innerHTML = `
            <li class="list-group-item bg-transparent py-1 px-0 border-0 text-muted">
                Belum ada flashcard pada level ini. Kartu ini akan menjadi urutan ke-1.
            </li>
        `;
        return;
    }

    let html = '';
    items.forEach((item, index) => {
        const isSelf = isEdit && parseInt(item.id) === currentId;
        const pos = item.sort_order || (index + 1);
        const kj = escapeHtml(item.kanji || '');
        const mn = escapeHtml(item.meaning || '');

        html += `
            <li class="list-group-item bg-transparent d-flex justify-content-between align-items-center py-1.5 px-0 border-0">
                <span class="${isSelf ? 'fw-bold text-primary' : 'text-dark'}">
                    <i class="bi bi-grip-vertical me-1 text-muted"></i>
                    <strong>${pos}.</strong> ${kj} (${mn})
                </span>
                ${isSelf ? '<span class="badge bg-primary-subtle text-primary">Posisi Saat Ini</span>' : ''}
            </li>
        `;
    });

    previewList.innerHTML = html;
}

function renderCardSortOptions(items, sortOrderSelect, sortOrderHelpText, currentId, isEdit, initialSelectedValue) {
    if (!sortOrderSelect) return;

    sortOrderSelect.disabled = false;
    const count = items.length;
    const maxPos = isEdit ? count : count + 1;
    let html = '';

    for (let i = 1; i <= maxPos; i++) {
        let label = `Posisi Ke-${i}`;
        if (i === maxPos && !isEdit) {
            label += ' (Paling Bawah / Baru)';
        }
        const isSelected = (initialSelectedValue > 0 && initialSelectedValue === i) || (!isEdit && i === maxPos);
        html += `<option value="${i}" ${isSelected ? 'selected' : ''}>${label}</option>`;
    }

    sortOrderSelect.innerHTML = html;

    if (sortOrderHelpText) {
        sortOrderHelpText.textContent = 'Pilih nomor posisi target. Flashcard lain dalam level ini akan bergeser menyesuaikan.';
    }
}

function escapeHtml(str) {
    if (!str) return '';
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
}