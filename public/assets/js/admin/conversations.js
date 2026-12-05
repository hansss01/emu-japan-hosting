/**
 * Admin Conversations JavaScript Engine - EMU Japan
 * File: public/assets/js/admin/conversations.js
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

    // Filter Elements
    const filterForm = document.getElementById('conversationsFilterForm');
    const searchInput = document.getElementById('searchInput');
    const categoryFilter = document.getElementById('filterCategory');
    const levelFilter = document.getElementById('filterLevel');
    const statusFilter = document.getElementById('filterStatus');
    const sortFilter = document.getElementById('filterSort');
    const resetBtn = document.getElementById('resetFilterBtn');

    const tableContainer = document.getElementById('conversationsTableContainer');
    const paginationContainer = document.getElementById('conversationsPaginationContainer');

    // Form Sort Elements
    const categorySelect = document.getElementById('categorySelect');
    const sortOrderSelect = document.getElementById('sortOrderSelect');
    const sortOrderHelpText = document.getElementById('sortOrderHelpText');
    const sortOrderPreview = document.getElementById('sortOrderPreview');

    // Dynamic Chat Builder Elements
    const presetTemplateSelect = document.getElementById('presetTemplateSelect');
    const actorsBadgeList = document.getElementById('actorsBadgeList');
    const linesContainer = document.getElementById('linesContainer');

    let currentActors = window.initialActors || ['Tanaka', 'Yamada'];
    const actorColorClasses = ['actor-alt-1', 'actor-alt-2', 'actor-alt-3', 'actor-alt-4'];
    const badgeBgClasses = ['bg-primary', 'bg-success', 'bg-warning text-dark', 'bg-purple text-white'];

    // =========================================================================
    // 1. MANAJEMEN AKTOR & TEMPLATE CHAT BUILDER
    // =========================================================================
    function renderActorsBadgeList() {
        if (!actorsBadgeList) return;

        let html = '';
        currentActors.forEach((actor, idx) => {
            const bgClass = badgeBgClasses[idx % badgeBgClasses.length];
            html += `
                <span class="badge ${bgClass} p-2 fs-xs rounded-2 actor-badge d-inline-flex align-items-center gap-1" data-actor="${escapeHtml(actor)}" title="Klik untuk tambah chat ${escapeHtml(actor)}">
                    <i class="bi bi-chat-plus-fill"></i>
                    <span>+ ${escapeHtml(actor)}</span>
                </span>
            `;
        });

        // Button Tambah Aktor Custom
        html += `
            <button type="button" class="btn btn-sm btn-outline-secondary py-1 px-2 fs-xs rounded-2" id="addCustomActorBtn">
                <i class="bi bi-person-plus-fill me-1"></i> Tambah Aktor
            </button>
        `;

        actorsBadgeList.innerHTML = html;

        // Event Click Badge Aktor -> Tambah Chat Bubble
        actorsBadgeList.querySelectorAll('.actor-badge').forEach(badge => {
            badge.addEventListener('click', function() {
                const actorName = this.getAttribute('data-actor');
                addChatBubble(actorName);
            });
        });

        const addCustomBtn = document.getElementById('addCustomActorBtn');
        if (addCustomBtn) {
            addCustomBtn.addEventListener('click', function() {
                const newActor = prompt('Masukkan nama penutur/aktor baru:');
                if (newActor && newActor.trim() !== '') {
                    const cleanName = newActor.trim();
                    if (!currentActors.includes(cleanName)) {
                        currentActors.push(cleanName);
                        renderActorsBadgeList();
                    }
                }
            });
        }
    }

    if (presetTemplateSelect) {
        presetTemplateSelect.addEventListener('change', function() {
            const val = this.value;
            if (val === '2_tanaka_yamada') {
                currentActors = ['Tanaka', 'Yamada'];
            } else if (val === '2_pelayan_pembeli') {
                currentActors = ['Pelayan (Tenin)', 'Pembeli (Kyaku)'];
            } else if (val === '3_orang') {
                currentActors = ['Tanaka', 'Yamada', 'Sato'];
            }
            renderActorsBadgeList();
        });

        renderActorsBadgeList();
    }

    // Fungsi Tambah Balon Chat
    function addChatBubble(speakerName) {
        if (!linesContainer) return;

        const index = linesContainer.querySelectorAll('.line-item').length;
        const actorIndex = Math.max(0, currentActors.indexOf(speakerName));
        const colorClass = actorColorClasses[actorIndex % actorColorClasses.length];

        const html = `
            <div class="chat-bubble-card p-3 rounded-3 shadow-sm position-relative line-item ${colorClass}">
                <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                    <span class="badge bg-primary text-white fw-semibold fs-xs line-speaker-badge">
                        <i class="bi bi-person-fill me-1"></i><span class="speaker-text">${escapeHtml(speakerName)}</span>
                    </span>
                    <div class="d-flex gap-2 align-items-center">
                        <button type="button" class="btn btn-sm btn-link text-muted p-0 move-up-btn" title="Geser Ke Atas"><i class="bi bi-arrow-up-circle fs-6"></i></button>
                        <button type="button" class="btn btn-sm btn-link text-muted p-0 move-down-btn" title="Geser Ke Bawah"><i class="bi bi-arrow-down-circle fs-6"></i></button>
                        <button type="button" class="btn-close remove-line-btn ms-2" aria-label="Remove"></button>
                    </div>
                </div>
                <input type="hidden" name="lines[${index}][speaker]" class="speaker-input" value="${escapeHtml(speakerName)}">
                
                <div class="row g-2">
                    <div class="col-12 col-md-6">
                        <label class="form-label fs-2xs fw-semibold text-dark">Kalimat Jepang (Kanji)</label>
                        <input type="text" name="lines[${index}][japanese]" class="form-control-admin fw-bold" placeholder="Contoh: 初めまして、田中です。" required autofocus>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label fs-2xs fw-semibold text-dark">Kana / Furigana</label>
                        <input type="text" name="lines[${index}][kana]" class="form-control-admin" placeholder="Contoh: はじめまして、たなかです。">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label fs-2xs fw-semibold text-dark">Romaji</label>
                        <input type="text" name="lines[${index}][romaji]" class="form-control-admin" placeholder="Contoh: Hajimemashite, Tanaka desu.">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label fs-2xs fw-semibold text-dark">Terjemahan Indonesia</label>
                        <input type="text" name="lines[${index}][indonesia]" class="form-control-admin" placeholder="Contoh: Salam kenal, saya Tanaka.">
                    </div>
                </div>
            </div>
        `;

        linesContainer.insertAdjacentHTML('beforeend', html);
        reindexLineInputs();
    }

    // Event Delegation (Reorder & Remove Bubble)
    if (linesContainer) {
        linesContainer.addEventListener('click', function(e) {
            const item = e.target.closest('.line-item');
            if (!item) return;

            // Remove
            if (e.target.classList.contains('remove-line-btn')) {
                item.remove();
                reindexLineInputs();
                return;
            }

            // Move Up
            if (e.target.closest('.move-up-btn')) {
                const prev = item.previousElementSibling;
                if (prev) {
                    linesContainer.insertBefore(item, prev);
                    reindexLineInputs();
                }
                return;
            }

            // Move Down
            if (e.target.closest('.move-down-btn')) {
                const next = item.nextElementSibling;
                if (next) {
                    linesContainer.insertBefore(next, item);
                    reindexLineInputs();
                }
                return;
            }
        });
    }

    function reindexLineInputs() {
        if (!linesContainer) return;
        const items = linesContainer.querySelectorAll('.line-item');
        items.forEach((item, idx) => {
            item.querySelectorAll('input').forEach(input => {
                const name = input.getAttribute('name');
                if (name) {
                    input.setAttribute('name', name.replace(/lines\[\d+\]/, `lines[${idx}]`));
                }
            });
        });
    }

    // Auto add 1st bubble jika kosong saat buat baru
    if (linesContainer && linesContainer.children.length === 0 && !isEdit) {
        addChatBubble('Tanaka');
    }

    // =========================================================================
    // 2. FITUR FILTER AJAX TANPA RELOAD
    // =========================================================================
    let searchDebounceTimer = null;

    function applyFilterAjax(page = 1) {
        if (!filterForm || !tableContainer) return;

        const formData = new FormData(filterForm);
        const params = new URLSearchParams(formData);
        params.set('page', page);

        tableContainer.style.opacity = '0.4';

        fetch(`${baseUrl}admin/conversations?${params.toString()}`, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(res => res.json())
            .then(data => {
                tableContainer.style.opacity = '1';

                if (data.table) tableContainer.innerHTML = data.table;
                if (data.pagination && paginationContainer) paginationContainer.innerHTML = data.pagination;

                checkFilterActiveState();
                bindPaginationEvents();
            })
            .catch(err => {
                tableContainer.style.opacity = '1';
                console.error('[EMU Japan] Filter Conversations AJAX Error:', err);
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
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                clearTimeout(searchDebounceTimer);
                searchDebounceTimer = setTimeout(() => applyFilterAjax(1), 300);
            });
        }

        [categoryFilter, levelFilter, statusFilter, sortFilter].forEach(elem => {
            if (elem) {
                elem.addEventListener('change', () => applyFilterAjax(1));
            }
        });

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
    // 3. LIVE PREVIEW SORT ORDER VIA AJAX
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
                    sortOrderHelpText.textContent = 'Silakan pilih Kategori Percakapan terlebih dahulu untuk mengatur posisi.';
                }
                if (sortOrderPreview) {
                    sortOrderPreview.innerHTML = `
                        <li class="list-group-item bg-transparent py-2 px-0 border-0 text-muted d-flex align-items-center">
                            <i class="bi bi-info-circle me-2 text-warning fs-6"></i>
                            <span>Pilih <strong>Kategori Percakapan</strong> di atas untuk menampilkan pratinjau urutan.</span>
                        </li>
                    `;
                }
                return;
            }

            fetchScopeConversationsRealtime(baseUrl, catId, currentId, isEdit, sortOrderSelect, sortOrderHelpText, sortOrderPreview);
        });

        if (categorySelect.value) {
            fetchScopeConversationsRealtime(baseUrl, categorySelect.value, currentId, isEdit, sortOrderSelect, sortOrderHelpText, sortOrderPreview);
        }
    }
});

function fetchScopeConversationsRealtime(baseUrl, categoryId, currentId, isEdit, sortOrderSelect, sortOrderHelpText, sortOrderPreview) {
    const apiUrl = `${baseUrl}admin/conversations/api/scope-items?category_id=${categoryId}`;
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
            renderConvSortPreview(items, sortOrderPreview, currentId, isEdit);
            renderConvSortOptions(items, sortOrderSelect, sortOrderHelpText, currentId, isEdit, initialSelectedValue);
        })
        .catch(err => {
            console.error('[EMU Japan] Error fetching scope conversations:', err);
        });
}

function renderConvSortPreview(items, previewList, currentId, isEdit) {
    if (!previewList) return;

    if (items.length === 0) {
        previewList.innerHTML = `
            <li class="list-group-item bg-transparent py-1 px-0 border-0 text-muted">
                Belum ada percakapan pada kategori ini. Percakapan ini akan menjadi urutan ke-1.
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

function renderConvSortOptions(items, sortOrderSelect, sortOrderHelpText, currentId, isEdit, initialSelectedValue) {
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
        sortOrderHelpText.textContent = 'Pilih nomor posisi target. Percakapan lain dalam kategori ini akan bergeser menyesuaikan.';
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