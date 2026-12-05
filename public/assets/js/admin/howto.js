/**
 * Admin How-To JavaScript Engine - EMU Japan
 * File: public/assets/js/admin/howto.js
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
    const filterForm = document.getElementById('howtoFilterForm');
    const searchInput = document.getElementById('searchInput');
    const statusFilter = document.getElementById('filterStatus');
    const sortFilter = document.getElementById('filterSort');
    const resetBtn = document.getElementById('resetFilterBtn');

    // Containers
    const tableContainer = document.getElementById('howtoTableContainer');
    const paginationContainer = document.getElementById('howtoPaginationContainer');

    // Form Sort & Slug Elements
    const titleInput = document.getElementById('titleInput');
    const slugInput = document.getElementById('slugInput');
    const sortOrderSelect = document.getElementById('sortOrderSelect');
    const sortOrderPreview = document.getElementById('sortOrderPreview');

    // HTML Content Preview Toggle Elements
    const togglePreviewBtn = document.getElementById('togglePreviewBtn');
    const contentInput = document.getElementById('contentInput');
    const previewCol = document.getElementById('previewCol');
    const contentPreviewBox = document.getElementById('contentPreviewBox');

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

        fetch(`${baseUrl}admin/howto?${params.toString()}`, {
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
                console.error('[EMU Japan] Filter How-To AJAX Error:', err);
            });
    }

    function checkFilterActiveState() {
        if (!resetBtn) return;
        const hasActive = (searchInput && searchInput.value.trim() !== '') ||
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

        [statusFilter, sortFilter].forEach(elem => {
            if (elem) {
                elem.addEventListener('change', () => applyFilterAjax(1));
            }
        });

        if (resetBtn) {
            resetBtn.addEventListener('click', function() {
                if (searchInput) searchInput.value = '';
                if (statusFilter) statusFilter.value = '';
                if (sortFilter) sortFilter.value = 'asc';

                applyFilterAjax(1);
            });
        }

        bindPaginationEvents();
    }

    // =========================================================================
    // 2. AUTO-GENERATE SLUG DARI JUDUL
    // =========================================================================
    if (titleInput && slugInput && !isEdit) {
        titleInput.addEventListener('input', function() {
            slugInput.value = slugify(this.value);
        });
    }

    // =========================================================================
    // 3. LIVE PREVIEW KONTEN HTML (FORM)
    // =========================================================================
    if (togglePreviewBtn && contentInput && previewCol && contentPreviewBox) {
        togglePreviewBtn.addEventListener('click', function() {
            if (previewCol.classList.contains('d-none')) {
                previewCol.classList.remove('d-none');
                contentPreviewBox.innerHTML = contentInput.value || '<em>- Tidak ada konten -</em>';
                togglePreviewBtn.innerHTML = '<i class="bi bi-eye-slash me-1"></i> Sembunyikan Preview';
            } else {
                previewCol.classList.add('d-none');
                togglePreviewBtn.innerHTML = '<i class="bi bi-eye me-1"></i> Preview Tampilan';
            }
        });

        contentInput.addEventListener('input', function() {
            if (!previewCol.classList.contains('d-none')) {
                contentPreviewBox.innerHTML = this.value || '<em>- Tidak ada konten -</em>';
            }
        });
    }

    // =========================================================================
    // 4. LIVE PREVIEW SORT ORDER VIA AJAX SERVICE
    // =========================================================================
    if (sortOrderSelect && sortOrderPreview) {
        fetchScopeHowToRealtime(baseUrl, currentId, isEdit, sortOrderSelect, sortOrderPreview);
    }
});

/**
 * Fetch Scope How-To untuk Live Preview Sort Order
 */
function fetchScopeHowToRealtime(baseUrl, currentId, isEdit, sortOrderSelect, sortOrderPreview) {
    const apiUrl = `${baseUrl}admin/howto/api/scope-items`;
    const initialSelectedValue = sortOrderSelect ? parseInt(sortOrderSelect.value) : 0;

    fetch(apiUrl, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(res => res.json())
        .then(res => {
            const items = res.items || res.data || [];
            renderHowToSortPreview(items, sortOrderPreview, currentId, isEdit);
            renderHowToSortOptions(items, sortOrderSelect, currentId, isEdit, initialSelectedValue);
        })
        .catch(err => {
            console.error('[EMU Japan] Error fetching scope howto:', err);
        });
}

function renderHowToSortPreview(items, previewList, currentId, isEdit) {
    if (!previewList) return;

    if (items.length === 0) {
        previewList.innerHTML = `
            <li class="list-group-item bg-transparent py-1 px-0 border-0 text-muted">
                Belum ada panduan. Panduan ini akan menjadi urutan ke-1.
            </li>
        `;
        return;
    }

    let html = '';
    items.forEach((item, index) => {
        const isSelf = isEdit && parseInt(item.id) === currentId;
        const pos = item.sort_order || (index + 1);
        const title = escapeHtml(item.title || '');

        html += `
            <li class="list-group-item bg-transparent d-flex justify-content-between align-items-center py-1.5 px-0 border-0">
                <span class="${isSelf ? 'fw-bold text-primary' : 'text-dark'}">
                    <i class="bi bi-grip-vertical me-1 text-muted"></i>
                    <strong>${pos}.</strong> ${title}
                </span>
                ${isSelf ? '<span class="badge bg-primary-subtle text-primary">Posisi Saat Ini</span>' : ''}
            </li>
        `;
    });

    previewList.innerHTML = html;
}

function renderHowToSortOptions(items, sortOrderSelect, currentId, isEdit, initialSelectedValue) {
    if (!sortOrderSelect) return;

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
}

function slugify(text) {
    return text.toString().toLowerCase()
        .replace(/\s+/g, '-')
        .replace(/[^\w\-]+/g, '')
        .replace(/\-\-+/g, '-')
        .replace(/^-+/, '')
        .replace(/-+$/, '');
}

function escapeHtml(str) {
    if (!str) return '';
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
}