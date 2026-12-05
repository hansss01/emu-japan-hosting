/**
 * ============================================================
 * EMU JAPAN WEB - Conversation Interactive Script
 * File: public/assets/js/pages/conversation/conversation.js
 * ============================================================
 */

document.addEventListener('DOMContentLoaded', function() {
    initCompleteToggle();
    initClientFilter();
});

/**
 * Handling AJAX Toggle Status Progress (Hosting-Safe)
 */
function initCompleteToggle() {
    const btnToggle = document.getElementById('btnToggleComplete');
    if (!btnToggle) return;

    btnToggle.addEventListener('click', function(e) {
        e.preventDefault();

        const endpoint = this.getAttribute('data-endpoint');
        if (!endpoint) return;

        this.disabled = true;

        fetch(endpoint, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                }
            })
            .then(async response => {
                const rawText = await response.text();
                let data = {};

                try {
                    data = JSON.parse(rawText);
                } catch (err) {
                    console.warn('Respon server bukan JSON murni:', rawText);
                    if (response.ok) {
                        data = { success: true };
                    }
                }

                btnToggle.disabled = false;

                if (data.success || response.ok) {
                    const isCompleted = (typeof data.is_completed !== 'undefined') ?
                        Boolean(data.is_completed) :
                        !btnToggle.classList.contains('btn-success');

                    const icon = document.getElementById('completeIcon');
                    const text = document.getElementById('completeText');

                    if (isCompleted) {
                        btnToggle.className = 'btn btn-success rounded-pill px-5 py-2.5 fw-bold transition-all shadow-2xs';
                        if (icon) icon.className = 'bi bi-check-circle-fill me-1';
                        if (text) text.textContent = '✓ Sudah Dipelajari (Klik untuk Batal)';
                    } else {
                        btnToggle.className = 'btn btn-outline-danger rounded-pill px-5 py-2.5 fw-bold transition-all shadow-2xs';
                        if (icon) icon.className = 'bi bi-circle me-1';
                        if (text) text.textContent = 'Tandai Selesai Dipelajari';
                    }

                    // Update Hero Progress real-time jika elemennya ada
                    if (data.stats) {
                        const globalPercent = document.getElementById('global-percent-display');
                        const globalCompleted = document.getElementById('global-completed-count');
                        const progressBarFill = document.getElementById('progress-bar-fill');

                        if (globalPercent) globalPercent.textContent = `${data.stats.progress}%`;
                        if (globalCompleted) globalCompleted.textContent = data.stats.completed;
                        if (progressBarFill) progressBarFill.style.width = `${data.stats.progress}%`;
                    }
                } else {
                    alert(data.message || 'Gagal memperbarui progres.');
                }
            })
            .catch(err => {
                btnToggle.disabled = false;
                console.error('[Conversation Module]', err);
                // Fallback reload otomatis agar sinkron dengan database jika terjadi gangguan jaringan/hosting
                location.reload();
            });
    });
}

/**
 * Handling Filter Client-Side (Status Dropdown & Level Dropdown)
 */
function initClientFilter() {
    const statusSelect = document.getElementById('selectConversationStatus');
    const levelSelect = document.getElementById('filterLevelSelect');
    const itemWrappers = document.querySelectorAll('.conversation-item-wrapper');
    const emptyState = document.getElementById('filterEmptyState');
    const categoryBlocks = document.querySelectorAll('.conversation-category-block');

    if (!itemWrappers.length) return;

    function applyFilters() {
        const activeStatus = statusSelect ? statusSelect.value.toLowerCase().trim() : 'all';
        const activeLevel = levelSelect ? levelSelect.value.toUpperCase().replace('JLPT', '').trim() : 'all';
        let totalVisible = 0;

        categoryBlocks.forEach(block => {
            let blockVisibleCount = 0;
            const itemsInBlock = block.querySelectorAll('.conversation-item-wrapper');

            itemsInBlock.forEach(item => {
                const itemCompleted = item.getAttribute('data-completed');
                const itemLevel = (item.getAttribute('data-level') || '').toUpperCase().replace('JLPT', '').trim();

                // 1. Check Filter Status
                let matchStatus = false;
                if (activeStatus === 'all') {
                    matchStatus = true;
                } else if (activeStatus === 'completed' && itemCompleted === '1') {
                    matchStatus = true;
                } else if (activeStatus === 'uncompleted' && itemCompleted === '0') {
                    matchStatus = true;
                }

                // 2. Check Filter Level
                let matchLevel = false;
                if (activeLevel === 'ALL' || itemLevel === activeLevel) {
                    matchLevel = true;
                }

                // 3. Kombinasi Filter (AND)
                if (matchStatus && matchLevel) {
                    item.classList.remove('d-none');
                    blockVisibleCount++;
                    totalVisible++;
                } else {
                    item.classList.add('d-none');
                }
            });

            // Sembunyikan kategori block jika tidak ada item yang cocok di dalamnya
            if (blockVisibleCount === 0) {
                block.classList.add('d-none');
            } else {
                block.classList.remove('d-none');
            }
        });

        // Tampilkan State Kosong jika total hasil 0
        if (emptyState) {
            if (totalVisible === 0) {
                emptyState.classList.remove('d-none');
            } else {
                emptyState.classList.add('d-none');
            }
        }
    }

    // Event Listener Dropdown Status
    if (statusSelect) {
        statusSelect.addEventListener('change', applyFilters);
    }

    // Event Listener Dropdown Level JLPT
    if (levelSelect) {
        levelSelect.addEventListener('change', applyFilters);
    }
}