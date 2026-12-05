/**
 * Admin Quiz Categories JavaScript Engine - EMU Japan
 * File: public/assets/js/admin/quiz-categoriess.js
 */

document.addEventListener('DOMContentLoaded', function() {
    initQuizCategoryFormModule();
});

/**
 * =========================================================================
 * 1. FORM MODULE (Interactive Drag & Drop Sort Order Preview)
 * =========================================================================
 */
function initQuizCategoryFormModule() {
    const sortHelpText = document.getElementById('sortOrderHelpText');
    const previewList = document.getElementById('sortOrderPreview');
    const categoryForm = document.getElementById('quizCategoryForm');
    const nameInput = document.getElementById('categoryNameInput');
    const sortOrderInput = document.getElementById('sortOrderInput');

    if (!categoryForm) return;

    const currentId = (window.EMU_CATEGORY_DATA && window.EMU_CATEGORY_DATA.categoryId) ?
        parseInt(window.EMU_CATEGORY_DATA.categoryId) : 0;
    const isEdit = currentId > 0;

    let baseUrl = (window.EMU_CATEGORY_DATA && window.EMU_CATEGORY_DATA.baseUrl) ?
        window.EMU_CATEGORY_DATA.baseUrl : '/';
    if (!baseUrl.endsWith('/')) {
        baseUrl += '/';
    }

    // Live update nama item baru/saat ini saat admin mengetik nama kategori
    if (nameInput) {
        nameInput.addEventListener('input', function() {
            const targetText = previewList.querySelector('.item-self-target .item-title-text');
            if (targetText) {
                const val = this.value.trim();
                targetText.textContent = val !== '' ? val : (isEdit ? 'Kategori Saat Ini' : '[ Kategori Baru ]');
            }
        });
    }

    // Muat pratinjau urutan kategori global secara otomatis
    fetchScopeCategoriesRealtime(baseUrl, currentId, isEdit, sortHelpText, previewList, nameInput, sortOrderInput);
}

/**
 * Fetch Data Scope Categories via AJAX Realtime
 */
function fetchScopeCategoriesRealtime(baseUrl, currentId, isEdit, helpText, previewList, nameInput, sortInput) {
    const apiUrl = `${baseUrl}admin/quiz-categories/api/scope-categories`;

    fetch(apiUrl, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(res => {
            if (!res.ok) throw new Error('HTTP Status ' + res.status);
            return res.json();
        })
        .then(res => {
            const categories = res.categories || res.data || [];
            renderDragDropPreviewList(categories, currentId, isEdit, previewList, nameInput, sortInput);
        })
        .catch(err => {
            console.error('[EMU Japan] Error fetching scope categories:', err);
            if (previewList) {
                previewList.innerHTML = `
                <li class="list-group-item bg-transparent py-2 px-0 border-0 text-danger text-center">
                    <i class="bi bi-exclamation-circle me-1"></i> Gagal memuat pratinjau urutan kategori kuis.
                </li>
            `;
            }
        });
}

/**
 * Render Item List dengan UI Card & Support Sortable.js
 */
function renderDragDropPreviewList(categories, currentId, isEdit, previewList, nameInput, sortInput) {
    if (!previewList) return;

    let listData = [];
    let selfItemAdded = false;

    categories.forEach(cat => {
        const catId = parseInt(cat.id);
        if (isEdit && catId === currentId) {
            selfItemAdded = true;
            listData.push({
                id: catId,
                name: (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : cat.name,
                isSelf: true
            });
        } else {
            listData.push({
                id: catId,
                name: cat.name,
                isSelf: false
            });
        }
    });

    // Jika membuat baru atau tidak ditemukan di list, sisipkan item target di akhir
    if (!selfItemAdded) {
        listData.push({
            id: isEdit ? currentId : 'new_item',
            name: (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : (isEdit ? 'Kategori Saat Ini' : '[ Kategori Baru ]'),
            isSelf: true
        });
    }

    let html = '';
    listData.forEach((item, index) => {
        const isSelf = item.isSelf;
        const displayName = escapeHtml(item.name);

        html += `
            <li class="list-group-item d-flex justify-content-between align-items-center py-2 px-3 mb-2 rounded border shadow-sm ${isSelf ? 'item-self-target bg-primary-subtle border-primary' : 'bg-white'}" 
                data-id="${item.id}" style="cursor: grab;">
                <div class="d-flex align-items-center">
                    <i class="bi bi-grip-vertical text-muted me-2 fs-5"></i>
                    <span class="fw-bold me-2 pos-num-badge">${index + 1}.</span>
                    <span class="item-title-text ${isSelf ? 'fw-bold text-primary' : 'text-dark'}">${displayName}</span>
                </div>
                ${isSelf ? '<span class="badge bg-primary rounded-pill px-2 py-1">Posisi Saat Ini</span>' : ''}
            </li>
        `;
    });

    previewList.innerHTML = html;

    // Aktifkan Drag and Drop menggunakan Sortable.js jika terinstall
    if (typeof Sortable !== 'undefined') {
        new Sortable(previewList, {
            animation: 150,
            ghostClass: 'bg-light',
            onEnd: function() {
                updatePositionIndices(previewList, sortInput);
            }
        });
    }

    // Set posisi awal pada hidden input
    updatePositionIndices(previewList, sortInput);
}

/**
 * Sync ulang nomor posisi dan update nilai ke input hidden sort_order
 */
function updatePositionIndices(previewList, sortInput) {
    if (!previewList) return;

    const items = previewList.querySelectorAll('li[data-id]');
    items.forEach((item, index) => {
        const posBadge = item.querySelector('.pos-num-badge');
        if (posBadge) {
            posBadge.textContent = (index + 1) + '.';
        }

        if (item.classList.contains('item-self-target')) {
            if (sortInput) {
                sortInput.value = index + 1;
            }
        }
    });
}

/**
 * Escape Helper HTML
 */
function escapeHtml(str) {
    if (!str) return '';
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
}