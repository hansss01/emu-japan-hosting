/**
 * Admin Dictionary Categories JavaScript Engine - EMU Japan
 * File: public/assets/js/admin/dictionary-categories.js
 */

document.addEventListener('DOMContentLoaded', function () {
    const container = document.querySelector('.quizzes-container');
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

    const sortOrderSelect = document.getElementById('sortOrderSelect');
    const sortOrderPreview = document.getElementById('sortOrderPreview');

    // Fetch realtime scope categories saat form loaded
    if (sortOrderSelect && sortOrderPreview) {
        fetchScopeCategoriesRealtime(baseUrl, currentId, isEdit, sortOrderSelect, sortOrderPreview);
    }
});

/**
 * Fetch Scope Categories untuk Live Preview Sort Order
 */
function fetchScopeCategoriesRealtime(baseUrl, currentId, isEdit, sortOrderSelect, sortOrderPreview) {
    const apiUrl = `${baseUrl}admin/dictionary/categories/api/scope-categories`;
    const initialSelectedValue = sortOrderSelect ? parseInt(sortOrderSelect.value) : 0;

    fetch(apiUrl, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(res => res.json())
    .then(res => {
        const categories = res.categories || res.data || [];
        renderCategorySortPreview(categories, sortOrderPreview, currentId, isEdit);
        renderCategorySortOptions(categories, sortOrderSelect, currentId, isEdit, initialSelectedValue);
    })
    .catch(err => {
        console.error('[EMU Japan] Error fetching scope dictionary categories:', err);
    });
}

function renderCategorySortPreview(items, previewList, currentId, isEdit) {
    if (!previewList) return;

    if (items.length === 0) {
        previewList.innerHTML = `
            <li class="list-group-item bg-transparent py-1 px-0 border-0 text-muted">
                Belum ada kategori kamus. Kategori ini akan menjadi urutan ke-1.
            </li>
        `;
        return;
    }

    let html = '';
    items.forEach((item, index) => {
        const isSelf = isEdit && parseInt(item.id) === currentId;
        const pos = item.sort_order || (index + 1);
        const name = escapeHtml(item.name || '');

        html += `
            <li class="list-group-item bg-transparent d-flex justify-content-between align-items-center py-1.5 px-0 border-0">
                <span class="${isSelf ? 'fw-bold text-primary' : 'text-dark'}">
                    <i class="bi bi-grip-vertical me-1 text-muted"></i>
                    <strong>${pos}.</strong> ${name}
                </span>
                ${isSelf ? '<span class="badge bg-primary-subtle text-primary">Posisi Saat Ini</span>' : ''}
            </li>
        `;
    });

    previewList.innerHTML = html;
}

function renderCategorySortOptions(items, sortOrderSelect, currentId, isEdit, initialSelectedValue) {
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

function escapeHtml(str) {
    if (!str) return '';
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
}