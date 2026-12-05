/**
 * Script: Conversation List & Filter Manager
 * File: public/assets/js/pages/conversation/list.js
 * System: EMU Japan Design System v2.3
 */

document.addEventListener('DOMContentLoaded', function() {
    'use strict';

    // 1. Inisialisasi Elemen Filter Global
    const statusSelect = document.getElementById('selectConversationStatus');
    const levelSelect = document.getElementById('filterLevelSelect');
    const emptyState = document.getElementById('filterEmptyState');
    const categoryCards = document.querySelectorAll('.category-learning-card');

    /**
     * Fungsi Filter Global (Dropdown Status & Level JLPT)
     */
    function applyGlobalFilters() {
        const selectedStatus = statusSelect ? statusSelect.value : 'all';
        const selectedLevel = levelSelect ? levelSelect.value : 'all';

        let totalVisibleGlobalItems = 0;

        categoryCards.forEach(card => {
            const itemWrappers = card.querySelectorAll('.conversation-item-wrapper');
            let visibleInCard = 0;

            itemWrappers.forEach(wrapper => {
                const itemCompleted = wrapper.getAttribute('data-completed') === '1';
                const itemLevel = (wrapper.getAttribute('data-level') || '').toUpperCase();

                // Filter Status Logic
                let matchStatus = true;
                if (selectedStatus === 'completed') {
                    matchStatus = itemCompleted;
                } else if (selectedStatus === 'uncompleted') {
                    matchStatus = !itemCompleted;
                }

                // Filter Level Logic
                let matchLevel = true;
                if (selectedLevel !== 'all') {
                    matchLevel = (itemLevel === selectedLevel.toUpperCase());
                }

                if (matchStatus && matchLevel) {
                    wrapper.classList.remove('d-none');
                    visibleInCard++;
                    totalVisibleGlobalItems++;
                } else {
                    wrapper.classList.add('d-none');
                }
            });

            // Sembunyikan/Tampilkan Kartu Kategori berdasarkan ketersediaan item yang cocok
            if (visibleInCard > 0) {
                card.classList.remove('d-none');
            } else {
                card.classList.add('d-none');
            }
        });

        // Tampilkan State Kosong jika tidak ada data yang cocok dengan filter global
        if (emptyState) {
            if (totalVisibleGlobalItems === 0 && categoryCards.length > 0) {
                emptyState.classList.remove('d-none');
            } else {
                emptyState.classList.add('d-none');
            }
        }
    }

    // Bind Event Listener Dropdown Filter Global
    if (statusSelect) {
        statusSelect.addEventListener('change', applyGlobalFilters);
    }
    if (levelSelect) {
        levelSelect.addEventListener('change', applyGlobalFilters);
    }

    /**
     * 2. Filter Level Per-Kategori (Segmented Control / Tab Switcher)
     */
    const segmentedControls = document.querySelectorAll('.category-level-switcher');

    segmentedControls.forEach(switcher => {
        const buttons = switcher.querySelectorAll('.control-item');
        const cardBody = switcher.closest('.card-body');

        if (!cardBody) return;

        const itemWrappers = cardBody.querySelectorAll('.conversation-item-wrapper');
        const levelEmptyState = cardBody.querySelector('.level-empty-state');

        buttons.forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.stopPropagation(); // Mencegah trigger accordion collapse

                // Toggle active state antar tombol
                buttons.forEach(b => b.classList.remove('active'));
                this.classList.add('active');

                const filterLevel = (this.getAttribute('data-filter-level') || 'ALL').toUpperCase();
                let visibleCount = 0;

                itemWrappers.forEach(wrapper => {
                    const itemLevel = (wrapper.getAttribute('data-level') || '').toUpperCase();

                    if (filterLevel === 'ALL' || itemLevel === filterLevel) {
                        wrapper.classList.remove('d-none');
                        visibleCount++;
                    } else {
                        wrapper.classList.add('d-none');
                    }
                });

                // Tampilkan Empty State Khusus Kategori Jika Level yang Dipilih Kosong
                if (levelEmptyState) {
                    if (visibleCount === 0) {
                        levelEmptyState.classList.remove('d-none');
                    } else {
                        levelEmptyState.classList.add('d-none');
                    }
                }
            });
        });
    });

    // Jalankan filter saat halaman selesai dimuat untuk menyesuaikan state awal
    applyGlobalFilters();
});