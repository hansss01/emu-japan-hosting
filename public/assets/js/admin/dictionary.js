/**
 * Admin Dictionary JavaScript Engine - EMU Japan
 * File: public/assets/js/admin/dictionary.js
 */

document.addEventListener('DOMContentLoaded', function() {
    const container = document.querySelector('.quizzes-container');

    // Fallback deteksi URL dengan penanganan subfolder (misal: /emu-japan/)
    let baseUrl = '/';
    if (container && container.getAttribute('data-base-url')) {
        baseUrl = container.getAttribute('data-base-url');
    } else {
        // Ambil path root dari URL saat ini
        const pathSegments = window.location.pathname.split('/');
        if (pathSegments.length > 2 && pathSegments[1] !== 'admin') {
            baseUrl = '/' + pathSegments[1] + '/';
        }
    }
    if (!baseUrl.endsWith('/')) baseUrl += '/';

    const isEdit = container ? container.getAttribute('data-is-edit') === '1' : false;
    const currentId = container ? parseInt(container.getAttribute('data-current-id') || '0') : 0;

    // Filter Elements
    const filterForm = document.getElementById('dictionaryFilterForm');
    const searchInput = document.getElementById('searchInput');
    const categoryFilter = document.getElementById('filterCategory');
    const levelFilter = document.getElementById('filterLevel');
    const statusFilter = document.getElementById('filterStatus');
    const sortFilter = document.getElementById('filterSort');
    const resetBtn = document.getElementById('resetFilterBtn');

    // Container Tables & Pagination
    const tableContainer = document.getElementById('dictionaryTableContainer');
    const paginationContainer = document.getElementById('dictionaryPaginationContainer');

    // Form Edit/Create Sort Elements
    const categorySelect = document.getElementById('categorySelect');
    const sortOrderSelect = document.getElementById('sortOrderSelect');
    const sortOrderHelpText = document.getElementById('sortOrderHelpText');
    const sortOrderPreview = document.getElementById('sortOrderPreview');

    // =========================================================================
    // 1. FITUR FILTER AJAX TANPA RELOAD
    // =========================================================================
    let searchDebounceTimer = null;

    function applyFilterAjax(page = 1) {
        if (!filterForm || !tableContainer) return;

        const formData = new FormData(filterForm);
        const params = new URLSearchParams(formData);
        params.set('page', page);

        // Visual Feedback Loading
        tableContainer.style.opacity = '0.4';

        const requestUrl = `${baseUrl}admin/dictionary?${params.toString()}`;

        fetch(requestUrl, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(res => {
                if (!res.ok) throw new Error(`HTTP ${res.status}: ${res.statusText}`);
                return res.json();
            })
            .then(data => {
                tableContainer.style.opacity = '1';

                if (data.table) tableContainer.innerHTML = data.table;
                if (data.pagination && paginationContainer) paginationContainer.innerHTML = data.pagination;

                // Update Visibility Reset Button
                checkFilterActiveState();

                // Re-bind Event Listener Pagination
                bindPaginationEvents();
            })
            .catch(err => {
                tableContainer.style.opacity = '1';
                console.error('[EMU Japan] Filter AJAX Error:', err);
            });
    }

    function checkFilterActiveState() {
        if (!resetBtn) return;
        const hasActive = (searchInput && searchInput.value.trim() !== '') ||
            (categoryFilter && categoryFilter.value !== '') ||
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
        // Prevent Form Normal Submit
        filterForm.addEventListener('submit', function(e) {
            e.preventDefault();
            applyFilterAjax(1);
        });

        // Search Input Debounce
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                clearTimeout(searchDebounceTimer);
                searchDebounceTimer = setTimeout(() => applyFilterAjax(1), 300);
            });
        }

        // Dropdown Filters Change
        [categoryFilter, levelFilter, statusFilter, sortFilter].forEach(elem => {
            if (elem) {
                elem.addEventListener('change', () => applyFilterAjax(1));
            }
        });

        // Reset Filter Event
        if (resetBtn) {
            resetBtn.addEventListener('click', function() {
                if (searchInput) searchInput.value = '';
                if (categoryFilter) categoryFilter.value = '';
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
    if (categorySelect) {
        categorySelect.addEventListener('change', function() {
            const catId = this.value;
            if (!catId) {
                if (sortOrderSelect) {
                    sortOrderSelect.disabled = true;
                    sortOrderSelect.innerHTML = '<option value="1">Posisi Ke-1</option>';
                }
                if (sortOrderHelpText) {
                    sortOrderHelpText.textContent = 'Silakan pilih Kategori Kamus terlebih dahulu untuk mengatur posisi.';
                }
                if (sortOrderPreview) {
                    sortOrderPreview.innerHTML = `
                        <li class="list-group-item bg-transparent py-2 px-0 border-0 text-muted d-flex align-items-center">
                            <i class="bi bi-info-circle me-2 text-warning fs-6"></i>
                            <span>Pilih <strong>Kategori Kamus</strong> di atas untuk menampilkan pratinjau urutan.</span>
                        </li>
                    `;
                }
                return;
            }

            fetchScopeWordsRealtime(baseUrl, catId, currentId, isEdit, sortOrderSelect, sortOrderHelpText, sortOrderPreview);
        });

        if (categorySelect.value) {
            fetchScopeWordsRealtime(baseUrl, categorySelect.value, currentId, isEdit, sortOrderSelect, sortOrderHelpText, sortOrderPreview);
        }
    }
});

/**
 * Fetch Scope Words untuk Live Preview Sort Order
 */
function fetchScopeWordsRealtime(baseUrl, categoryId, currentId, isEdit, sortOrderSelect, sortOrderHelpText, sortOrderPreview) {
    const apiUrl = `${baseUrl}admin/dictionary/api/scope-words?category_id=${categoryId}`;
    const initialSelectedValue = sortOrderSelect ? parseInt(sortOrderSelect.value) : 0;

    fetch(apiUrl, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(res => res.json())
        .then(res => {
            const words = res.words || res.data || [];
            renderWordSortPreview(words, sortOrderPreview, currentId, isEdit);
            renderWordSortOptions(words, sortOrderSelect, sortOrderHelpText, currentId, isEdit, initialSelectedValue);
        })
        .catch(err => {
            console.error('[EMU Japan] Error fetching scope words:', err);
        });
}

function renderWordSortPreview(items, previewList, currentId, isEdit) {
    if (!previewList) return;

    if (items.length === 0) {
        previewList.innerHTML = `
            <li class="list-group-item bg-transparent py-1 px-0 border-0 text-muted">
                Belum ada kosakata pada kategori ini. Kata ini akan menjadi urutan ke-1.
            </li>
        `;
        return;
    }

    let html = '';
    items.forEach((item, index) => {
        const isSelf = isEdit && parseInt(item.id) === currentId;
        const pos = item.sort_order || (index + 1);
        const jp = escapeHtml(item.japanese || '');
        const mn = escapeHtml(item.meaning || '');

        html += `
            <li class="list-group-item bg-transparent d-flex justify-content-between align-items-center py-1.5 px-0 border-0">
                <span class="${isSelf ? 'fw-bold text-primary' : 'text-dark'}">
                    <i class="bi bi-grip-vertical me-1 text-muted"></i>
                    <strong>${pos}.</strong> ${jp} (${mn})
                </span>
                ${isSelf ? '<span class="badge bg-primary-subtle text-primary">Posisi Saat Ini</span>' : ''}
            </li>
        `;
    });

    previewList.innerHTML = html;
}

function renderWordSortOptions(items, sortOrderSelect, sortOrderHelpText, currentId, isEdit, initialSelectedValue) {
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
        sortOrderHelpText.textContent = 'Pilih nomor posisi target. Kosakata lain dalam kategori ini akan bergeser menyesuaikan.';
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