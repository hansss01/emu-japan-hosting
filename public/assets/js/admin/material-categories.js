/**
 * Material Categories Management Module JS - EMU Japan
 * File: public/assets/js/admin/material-categories.js
 */

function initCategoryAllModules() {
    initCategoryFormModule();
    initCategoryIndexFilterModule();
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initCategoryAllModules);
} else {
    initCategoryAllModules();
}

/**
 * =========================================================================
 * 1. FORM MODULE (Interactive Drag & Drop Sort Order Preview)
 * =========================================================================
 */
function initCategoryFormModule() {
    const sortHelpText = document.getElementById('sortOrderHelpText');
    const previewList = document.getElementById('sortOrderPreview');
    const categoryForm = document.getElementById('materialCategoryForm') ||
        document.getElementById('categoryForm') ||
        document.getElementById('quizCategoryForm');
    const nameInput = document.getElementById('categoryNameInput');
    const sortOrderInput = document.getElementById('sortOrderInput');

    if (!categoryForm && !previewList) return;

    const currentId = (window.EMU_CATEGORY_DATA && window.EMU_CATEGORY_DATA.categoryId) ?
        parseInt(window.EMU_CATEGORY_DATA.categoryId) :
        0;
    const isEdit = currentId > 0;

    let baseUrl = (window.EMU_CATEGORY_DATA && window.EMU_CATEGORY_DATA.baseUrl) ?
        window.EMU_CATEGORY_DATA.baseUrl :
        '/';
    if (!baseUrl.endsWith('/')) {
        baseUrl += '/';
    }

    // Live update nama item baru/saat ini saat admin mengetik nama kategori
    if (nameInput && previewList) {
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

function fetchScopeCategoriesRealtime(baseUrl, currentId, isEdit, sortHelpText, previewList, nameInput, sortOrderInput) {
    const apiUrl = `${baseUrl}admin/materials/categories/api/scope-categories`;

    fetch(apiUrl)
        .then(response => {
            if (!response.ok) throw new Error(`HTTP Error Status: ${response.status}`);
            return response.json();
        })
        .then(res => {
            let categories = [];
            if (Array.isArray(res)) {
                categories = res;
            } else if (res.categories && Array.isArray(res.categories)) {
                categories = res.categories;
            } else if (res.data && Array.isArray(res.data)) {
                categories = res.data;
            }

            renderDragDropCategoryList(categories, previewList, currentId, isEdit, sortHelpText, nameInput, sortOrderInput);
        })
        .catch(err => {
            console.error('[EMU Japan] Error fetching scope categories:', err);
            if (previewList) {
                previewList.innerHTML = `
                    <li class="list-group-item bg-transparent py-3 text-center text-danger">
                        <i class="bi bi-exclamation-triangle me-2"></i> Gagal memuat pratinjau urutan kategori materi.
                    </li>
                `;
            }
        });
}

function renderDragDropCategoryList(categories, previewList, currentId, isEdit, sortHelpText, nameInput, sortOrderInput) {
    if (!previewList) return;
    previewList.innerHTML = '';

    if (sortHelpText) {
        sortHelpText.innerHTML = '<i class="bi bi-grip-vertical text-emu-red me-1"></i> Geser (drag & drop) item di bawah ini untuk menentukan urutan posisi kategori:';
    }

    let itemsData = [...categories];

    // Jika mode TAMBAH, sisipkan dummy item baru di urutan target/paling bawah
    if (!isEdit) {
        const currentName = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : '[ Kategori Baru ]';
        itemsData.push({
            id: 'NEW_CATEGORY',
            name: currentName,
            sort_order: itemsData.length + 1,
            isNew: true
        });
    }

    itemsData.forEach((sc, index) => {
                const isSelf = (isEdit && parseInt(sc.id) === currentId) || sc.isNew;
                const li = document.createElement('li');

                li.className = `list-group-item bg-white my-1 p-2 border rounded-2 d-flex align-items-center justify-content-between draggable-item ${isSelf ? 'border-danger item-self-target' : ''}`;
                li.setAttribute('draggable', 'true');
                li.setAttribute('data-id', sc.id);

                let itemLabel = sc.name;
                if (sc.isNew) {
                    itemLabel = (nameInput && nameInput.value.trim() !== '') ? nameInput.value.trim() : '[ Kategori Baru ]';
                }

                li.innerHTML = `
            <div class="d-flex align-items-center overflow-hidden me-2">
                <i class="bi bi-grip-vertical fs-6 text-muted me-2 drag-handle" style="cursor: grab;"></i>
                <span class="badge bg-secondary me-2 item-number-badge">${index + 1}</span>
                <span class="text-dark fw-medium text-truncate item-title-text">${escapeHtml(itemLabel)}</span>
            </div>
            ${isSelf ? `<span class="badge ${sc.isNew ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger'} border fs-micro">${sc.isNew ? 'Posisi Baru' : 'Posisi Saat Ini'}</span>` : ''}
        `;

        previewList.appendChild(li);
    });

    enableCategoryDragAndDrop(previewList, sortOrderInput);
    updateCategorySortOrderValue(previewList, sortOrderInput);
}

function enableCategoryDragAndDrop(container, sortOrderInput) {
    let draggedItem = null;

    const items = container.querySelectorAll('.draggable-item');

    items.forEach(item => {
        item.addEventListener('dragstart', function(e) {
            draggedItem = this;
            setTimeout(() => this.classList.add('opacity-50'), 0);
        });

        item.addEventListener('dragend', function() {
            this.classList.remove('opacity-50');
            draggedItem = null;
            updateCategorySortOrderValue(container, sortOrderInput);
        });

        item.addEventListener('dragover', function(e) {
            e.preventDefault();
            const afterElement = getCategoryDragAfterElement(container, e.clientY);
            if (afterElement == null) {
                container.appendChild(draggedItem);
            } else {
                container.insertBefore(draggedItem, afterElement);
            }
        });
    });
}

function getCategoryDragAfterElement(container, y) {
    const draggableElements = [...container.querySelectorAll('.draggable-item:not(.opacity-50)')];

    return draggableElements.reduce((closest, child) => {
        const box = child.getBoundingClientRect();
        const offset = y - box.top - box.height / 2;
        if (offset < 0 && offset > closest.offset) {
            return { offset: offset, element: child };
        } else {
            return closest;
        }
    }, { offset: Number.NEGATIVE_INFINITY }).element;
}

function updateCategorySortOrderValue(container, sortOrderInput) {
    const items = container.querySelectorAll('.draggable-item');
    let targetPosition = 1;

    items.forEach((item, index) => {
        const badge = item.querySelector('.item-number-badge');
        if (badge) badge.textContent = index + 1;

        if (item.classList.contains('item-self-target')) {
            targetPosition = index + 1;
        }
    });

    if (sortOrderInput) {
        sortOrderInput.value = targetPosition;
    }
}

/**
 * =========================================================================
 * 2. INDEX / LIST MODULE (Live Search & Filter Tanpa Reload + Mobile Sync)
 * =========================================================================
 */
function initCategoryIndexFilterModule() {
    const searchInput = document.getElementById('searchInput');
    const searchInputMobile = document.getElementById('searchInputMobile');
    const filterStatus = document.getElementById('filterStatus');
    const resetBtn = document.getElementById('resetFilterBtn');

    // Menerima ID kontainer tabel categoryTableSection atau categoryTableContainer
    const tableSection = document.getElementById('categoryTableSection') || document.getElementById('categoryTableContainer');

    if (!tableSection) return;

    let currentPage = 1;
    let debounceTimer = null;

    // Helper untuk mengambil keyword pencarian aktif dari desktop atau mobile
    const getSearchKeyword = () => {
        if (searchInput && searchInput.value.trim() !== '') return searchInput.value.trim();
        if (searchInputMobile && searchInputMobile.value.trim() !== '') return searchInputMobile.value.trim();
        return '';
    };

    const triggerLiveSearch = () => {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => {
            const keyword = getSearchKeyword();

            const queryParams = new URLSearchParams({
                search: keyword,
                status: filterStatus ? filterStatus.value : '',
                page: currentPage
            });

            const hasActiveFilter = (
                keyword !== '' ||
                (filterStatus && filterStatus.value !== '')
            );

            if (resetBtn) {
                if (hasActiveFilter) {
                    resetBtn.classList.remove('d-none');
                } else {
                    resetBtn.classList.add('d-none');
                }
            }

            const targetUrl = `${window.location.pathname}?${queryParams.toString()}`;
            window.history.pushState({}, '', targetUrl);

            tableSection.style.opacity = '0.4';

            fetch(targetUrl, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'text/html'
                }
            })
            .then(res => res.text())
            .then(html => {
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');

                const newSection = doc.getElementById('categoryTableSection') || doc.getElementById('categoryTableContainer');
                if (newSection) {
                    tableSection.innerHTML = newSection.innerHTML;
                    attachPaginationEvents();
                }

                tableSection.style.opacity = '1';
            })
            .catch(err => {
                console.error('[EMU Japan] Search error:', err);
                tableSection.style.opacity = '1';
            });
        }, 250);
    };

    function attachPaginationEvents() {
        const pageLinks = tableSection.querySelectorAll('.ajax-page-link');
        pageLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                currentPage = parseInt(this.getAttribute('data-page')) || 1;
                triggerLiveSearch();
            });
        });
    }

    // Sinkronisasi realtime antara search bar Mobile & Desktop
    if (searchInput && searchInputMobile) {
        searchInput.addEventListener('input', function() {
            searchInputMobile.value = this.value;
            currentPage = 1;
            triggerLiveSearch();
        });

        searchInputMobile.addEventListener('input', function() {
            searchInput.value = this.value;
            currentPage = 1;
            triggerLiveSearch();
        });
    } else {
        if (searchInput) searchInput.addEventListener('input', () => { currentPage = 1; triggerLiveSearch(); });
        if (searchInputMobile) searchInputMobile.addEventListener('input', () => { currentPage = 1; triggerLiveSearch(); });
    }

    if (filterStatus) filterStatus.addEventListener('change', () => {
        currentPage = 1;
        triggerLiveSearch();
    });

    if (resetBtn) {
        resetBtn.addEventListener('click', function(e) {
            e.preventDefault();
            if (searchInput) searchInput.value = '';
            if (searchInputMobile) searchInputMobile.value = '';
            if (filterStatus) filterStatus.value = '';
            currentPage = 1;

            triggerLiveSearch();
        });
    }

    attachPaginationEvents();
}

function escapeHtml(str) {
    if (str === null || str === undefined) return '';
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}