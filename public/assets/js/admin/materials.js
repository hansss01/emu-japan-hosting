/**
 * Materials Management Module JS - EMU Japan
 * File: public/assets/js/admin/materials.js
 */

document.addEventListener('DOMContentLoaded', function() {
    // 1. Inisialisasi Slider KPI Mobile (Tombol Panah Geser)
    initKpiSliderModule();

    // 2. Inisialisasi Modul Form (Drag & Drop Urutan + Sync Text Editor)
    initMaterialFormModule();

    // 3. Inisialisasi Modul Index / Tabel (Live Search & Filter Mobile & Desktop)
    initMaterialIndexFilterModule();
});

/**
 * =========================================================================
 * 1. KPI SLIDER MODULE (Mobile Navigation Buttons)
 * =========================================================================
 */
function initKpiSliderModule() {
    const sliderContainer = document.getElementById('kpiSliderContainer');
    const prevBtn = document.getElementById('kpiPrevBtn');
    const nextBtn = document.getElementById('kpiNextBtn');

    if (!sliderContainer || !prevBtn || !nextBtn) return;

    const scrollAmount = 240; // Jarak geser per klik tombol (px)

    prevBtn.addEventListener('click', function() {
        sliderContainer.scrollBy({
            left: -scrollAmount,
            behavior: 'smooth'
        });
    });

    nextBtn.addEventListener('click', function() {
        sliderContainer.scrollBy({
            left: scrollAmount,
            behavior: 'smooth'
        });
    });
}

/**
 * =========================================================================
 * 2. FORM MODULE (Drag & Drop Sort Order Preview & Editor Handler)
 * =========================================================================
 */
function initMaterialFormModule() {
    const categorySelect = document.getElementById('categorySelect');
    const sortHelpText = document.getElementById('sortOrderHelpText');
    const previewList = document.getElementById('sortOrderPreview');
    const materialForm = document.getElementById('materialForm');
    const titleInput = document.getElementById('materialTitle');
    const sortOrderInput = document.getElementById('sortOrderInput');

    if (!materialForm) return;

    // Ambil data global dari view
    const currentId = (window.EMU_MATERIAL_DATA && window.EMU_MATERIAL_DATA.materialId) ?
        parseInt(window.EMU_MATERIAL_DATA.materialId) : 0;
    const isEdit = currentId > 0;

    let baseUrl = (window.EMU_MATERIAL_DATA && window.EMU_MATERIAL_DATA.baseUrl) ?
        window.EMU_MATERIAL_DATA.baseUrl : '/';
    if (!baseUrl.endsWith('/')) {
        baseUrl += '/';
    }

    // Pastikan TinyMCE menyimpan konten terbaru ke textarea sebelum form disubmit
    materialForm.addEventListener('submit', function() {
        if (typeof tinymce !== 'undefined' && tinymce.get('editorContent')) {
            tinymce.get('editorContent').save();
        }
    });

    // Update teks judul pada urutan pratinjau secara realtime saat diketik
    if (titleInput && previewList) {
        titleInput.addEventListener('input', function() {
            const newItemText = previewList.querySelector('.item-self-target .item-title-text');
            if (newItemText) {
                const val = this.value.trim();
                newItemText.textContent = val !== '' ? val : (isEdit ? 'Materi Saat Ini' : '[ Materi Baru ]');
            }
        });
    }

    // Load daftar materi per kategori untuk fitur Drag & Drop
    if (categorySelect) {
        categorySelect.addEventListener('change', function() {
            const catId = this.value;
            if (!catId) {
                resetSortOrderToPrompt();
            } else {
                fetchScopeMaterialsRealtime(baseUrl, catId, currentId, isEdit, sortHelpText, previewList, titleInput, sortOrderInput);
            }
        });

        if (categorySelect.value) {
            fetchScopeMaterialsRealtime(baseUrl, categorySelect.value, currentId, isEdit, sortHelpText, previewList, titleInput, sortOrderInput);
        }
    }

    function resetSortOrderToPrompt() {
        if (!previewList) return;
        if (sortHelpText) {
            sortHelpText.textContent = 'Pilih kategori terlebih dahulu.';
        }

        previewList.innerHTML = `
            <li class="list-group-item bg-transparent py-3 text-muted text-center border-0">
                <i class="bi bi-info-circle me-1"></i>
                <span>Pilih kategori terlebih dahulu.</span>
            </li>
        `;
    }
}

function fetchScopeMaterialsRealtime(baseUrl, categoryId, currentId, isEdit, sortHelpText, previewList, titleInput, sortOrderInput) {
    const apiUrl = `${baseUrl}admin/materials/api/scope-materials?category_id=${categoryId}`;

    fetch(apiUrl)
        .then(response => {
            if (!response.ok) throw new Error(`HTTP Error Status: ${response.status}`);
            return response.json();
        })
        .then(res => {
            if (res.status === 'success') {
                const materials = res.materials || [];
                renderDragDropSortList(materials, previewList, currentId, isEdit, sortHelpText, titleInput, sortOrderInput);
            }
        })
        .catch(err => {
            console.error('[EMU Japan] Error fetching scope materials:', err);
        });
}

function renderDragDropSortList(materials, previewList, currentId, isEdit, sortHelpText, titleInput, sortOrderInput) {
    if (!previewList) return;
    previewList.innerHTML = '';

    if (sortHelpText) {
        sortHelpText.innerHTML = '<i class="bi bi-grip-vertical text-emu-red me-1"></i> Geser (drag & drop) item untuk menentukan urutan materi:';
    }

    let itemsData = [...materials];

    if (!isEdit) {
        const currentTitle = (titleInput && titleInput.value.trim() !== '') ? titleInput.value.trim() : '[ Materi Baru ]';
        itemsData.push({
            id: 'NEW_ITEM',
            title: currentTitle,
            sort_order: itemsData.length + 1,
            isNew: true
        });
    }

    itemsData.forEach((sm, index) => {
                const isSelf = (isEdit && parseInt(sm.id) === currentId) || sm.isNew;
                const li = document.createElement('li');

                li.className = `list-group-item bg-white my-1 p-2 border rounded-2 d-flex align-items-center justify-content-between draggable-item ${isSelf ? 'border-danger item-self-target' : ''}`;
                li.setAttribute('draggable', 'true');
                li.setAttribute('data-id', sm.id);

                let itemLabel = sm.title;
                if (sm.isNew) {
                    itemLabel = (titleInput && titleInput.value.trim() !== '') ? titleInput.value.trim() : '[ Materi Baru ]';
                }

                li.innerHTML = `
            <div class="d-flex align-items-center overflow-hidden me-2">
                <i class="bi bi-grip-vertical fs-6 text-muted me-2 drag-handle" style="cursor: grab;"></i>
                <span class="badge bg-secondary me-2 item-number-badge">${index + 1}</span>
                <span class="text-dark fw-medium text-truncate item-title-text">${escapeHtml(itemLabel)}</span>
            </div>
            ${isSelf ? `<span class="badge ${sm.isNew ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger'} border fs-micro">${sm.isNew ? 'Posisi Baru' : 'Posisi Saat Ini'}</span>` : ''}
        `;

        previewList.appendChild(li);
    });

    enableDragAndDropEvents(previewList, sortOrderInput);
    updateSortOrderValue(previewList, sortOrderInput);
}

function enableDragAndDropEvents(container, sortOrderInput) {
    let draggedItem = null;
    const items = container.querySelectorAll('.draggable-item');

    items.forEach(item => {
        item.addEventListener('dragstart', function() {
            draggedItem = this;
            setTimeout(() => this.classList.add('opacity-50'), 0);
        });

        item.addEventListener('dragend', function() {
            this.classList.remove('opacity-50');
            draggedItem = null;
            updateSortOrderValue(container, sortOrderInput);
        });

        item.addEventListener('dragover', function(e) {
            e.preventDefault();
            const afterElement = getDragAfterElement(container, e.clientY);
            if (afterElement == null) {
                container.appendChild(draggedItem);
            } else {
                container.insertBefore(draggedItem, afterElement);
            }
        });
    });
}

function getDragAfterElement(container, y) {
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

function updateSortOrderValue(container, sortOrderInput) {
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
 * 3. INDEX / LIST MODULE (Live Search & Filter Tanpa Reload + Mobile Sync)
 * =========================================================================
 */
function initMaterialIndexFilterModule() {
    const searchInput = document.getElementById('searchInput');
    const searchInputMobile = document.getElementById('searchInputMobile');
    const filterLevel = document.getElementById('filterLevel');
    const filterCat = document.getElementById('filterCategory');
    const filterStatus = document.getElementById('filterStatus');
    const filterSort = document.getElementById('filterSort');
    const resetBtn = document.getElementById('resetFilterBtn');
    const tableSection = document.getElementById('materialsTableSection');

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
                level_id: filterLevel ? filterLevel.value : '',
                category_id: filterCat ? filterCat.value : '',
                status: filterStatus ? filterStatus.value : '',
                sort: filterSort ? filterSort.value : 'desc',
                page: currentPage
            });

            const hasActiveFilter = (
                keyword !== '' ||
                (filterLevel && filterLevel.value !== '') ||
                (filterCat && filterCat.value !== '') ||
                (filterStatus && filterStatus.value !== '') ||
                (filterSort && filterSort.value !== 'desc')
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
                const newSection = doc.getElementById('materialsTableSection');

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

    if (filterLevel) filterLevel.addEventListener('change', () => { currentPage = 1; triggerLiveSearch(); });
    if (filterCat) filterCat.addEventListener('change', () => { currentPage = 1; triggerLiveSearch(); });
    if (filterStatus) filterStatus.addEventListener('change', () => { currentPage = 1; triggerLiveSearch(); });
    if (filterSort) filterSort.addEventListener('change', () => { currentPage = 1; triggerLiveSearch(); });

    if (resetBtn) {
        resetBtn.addEventListener('click', function(e) {
            e.preventDefault();
            if (searchInput) searchInput.value = '';
            if (searchInputMobile) searchInputMobile.value = '';
            if (filterLevel) filterLevel.value = '';
            if (filterCat) filterCat.value = '';
            if (filterStatus) filterStatus.value = '';
            if (filterSort) filterSort.value = 'desc';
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