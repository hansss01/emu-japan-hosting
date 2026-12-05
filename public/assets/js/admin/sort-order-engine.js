/**
 * Universal Sort Order Engine Client - EMU Japan
 * File: public/js/admin/sort-order-engine.js
 */

document.addEventListener('DOMContentLoaded', function() {
    const container = document.querySelector('[data-base-url]');
    if (!container) return;

    const baseUrl = container.getAttribute('data-base-url');
    const isEdit = container.getAttribute('data-is-edit') === '1';
    const currentId = parseInt(container.getAttribute('data-current-id') || '0', 10);

    // Dynamic Element Target Selectors
    const parentSelect = document.querySelector('[data-sort-parent]');
    const sortSelect = document.getElementById('sortOrderSelect');
    const previewList = document.getElementById('sortOrderPreview');
    const helpText = document.getElementById('sortOrderHelpText');

    if (!sortSelect || !previewList) return;

    /**
     * Update UI Dropdown & Live Preview
     */
    function updateSortOrderUI(items, parentValueSelected) {
        if (!sortSelect || !previewList) return;

        const totalItems = items.length;
        const maxLimit = isEdit ? Math.max(totalItems, 1) : totalItems + 1;

        // 1. Simpan nilai terpilih saat ini
        const currentSelectedVal = parseInt(sortSelect.value, 10) || 1;

        // 2. Render Dropdown Options
        sortSelect.innerHTML = '';
        if (parentSelect && !parentValueSelected) {
            sortSelect.innerHTML = '<option value="1">Posisi Ke-1</option>';
            sortSelect.disabled = true;
            if (helpText) helpText.textContent = 'Pilih grup/parent terlebih dahulu untuk mengatur posisi.';
        } else {
            sortSelect.disabled = false;
            if (helpText) helpText.textContent = 'Pilih nomor posisi target. Item lain akan bergeser menyesuaikan.';

            for (let i = 1; i <= maxLimit; i++) {
                const opt = document.createElement('option');
                opt.value = i;
                let label = `Posisi Ke-${i}`;
                if (isEdit && currentSelectedVal === i) {
                    label += ' (Saat Ini)';
                }
                opt.textContent = label;
                if (currentSelectedVal === i) {
                    opt.selected = true;
                }
                sortSelect.appendChild(opt);
            }
        }

        // 3. Render Live List Preview
        previewList.innerHTML = '';
        if (parentSelect && !parentValueSelected) {
            previewList.innerHTML = `
                <li class="list-group-item bg-transparent py-2 px-0 border-0 text-muted d-flex align-items-center">
                    <i class="bi bi-info-circle me-2 text-warning fs-6"></i>
                    <span>Pilih grup/parent terlebih dahulu untuk menampilkan pratinjau urutan.</span>
                </li>`;
            return;
        }

        if (items.length === 0) {
            previewList.innerHTML = `
                <li class="list-group-item bg-transparent py-1 px-0 border-0 text-muted">
                    Belum ada data pada kelompok ini. Item ini akan menjadi urutan ke-1.
                </li>`;
            return;
        }

        items.forEach((item) => {
            const itemId = parseInt(item.id, 10);
            const isSelf = isEdit && itemId === currentId;
            const itemOrder = item.sort_order || item.order_column || 1;
            const itemName = item.name || item.title || 'Tanpa Nama';

            const li = document.createElement('li');
            li.className = 'list-group-item bg-transparent d-flex justify-content-between align-items-center py-1.5 px-0 border-0';

            li.innerHTML = `
                <span class="${isSelf ? 'fw-bold text-primary' : 'text-dark'}">
                    <i class="bi bi-grip-vertical me-1 text-muted" aria-hidden="true"></i>
                    <strong>${itemOrder}.</strong> ${escapeHtml(itemName)}
                </span>
                ${isSelf ? '<span class="badge bg-primary-subtle text-primary">Posisi Saat Ini</span>' : ''}
            `;

            previewList.appendChild(li);
        });
    }

    /**
     * Helper Escape HTML
     */
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    /**
     * AJAX Fetcher Scope Items Realtime
     */
    function fetchScopeData(apiUrl, parentParamName, parentValue) {
        if (!parentValue) {
            updateSortOrderUI([], false);
            return;
        }

        const url = `${baseUrl}${apiUrl}?${parentParamName}=${encodeURIComponent(parentValue)}`;

        fetch(url)
            .then(res => res.json())
            .then(data => {
                const items = data.categories || data.quizzes || data.materials || data.items || [];
                updateSortOrderUI(items, true);
            })
            .catch(err => {
                console.error('SortOrderEngine Error:', err);
            });
    }

    // Attach Event Handler ke Select Parent jika ada (contoh: category_id / level_id)
    if (parentSelect) {
        const apiUrl = parentSelect.getAttribute('data-api-url');
        const paramName = parentSelect.getAttribute('data-param-name') || 'parent_id';

        parentSelect.addEventListener('change', function() {
            fetchScopeData(apiUrl, paramName, this.value);
        });
    }
});