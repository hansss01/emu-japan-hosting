document.addEventListener('DOMContentLoaded', function() {
    // 1. Auto-scroll ke item quiz yang sedang aktif di sidebar
    const activeItem = document.getElementById('activeQuizSidebarItem');
    const scrollContainer = document.getElementById('sidebarQuizScroll');

    if (activeItem && scrollContainer) {
        const itemOffsetTop = activeItem.offsetTop;
        scrollContainer.scrollTop = itemOffsetTop - 20;
    }

    // 2. Fungsi Sorting Tabel Riwayat Percobaan (Skor & Tanggal: Default -> Asc -> Desc -> Default)
    const tableBody = document.getElementById('attemptHistoryBody');
    if (tableBody) {
        const rows = Array.from(tableBody.querySelectorAll('tr'));
        const sortHeaders = document.querySelectorAll('.sortable-header');

        let currentSortColumn = null; // 'date' atau 'score'
        let sortDirection = 0; // 0: Default, 1: Ascending, 2: Descending

        sortHeaders.forEach(header => {
            header.addEventListener('click', function() {
                const sortType = this.getAttribute('data-sort');

                if (currentSortColumn === sortType) {
                    sortDirection = (sortDirection + 1) % 3; // Siklus: 0 -> 1 -> 2 -> 0
                    if (sortDirection === 0) {
                        currentSortColumn = null;
                    }
                } else {
                    currentSortColumn = sortType;
                    sortDirection = 1; // Mulai dari Ascending saat pindah kolom
                }

                updateSortIcons();
                applySorting();
            });
        });

        function updateSortIcons() {
            const dateIcon = document.getElementById('sortDateIcon');
            const scoreIcon = document.getElementById('sortScoreIcon');

            if (!dateIcon || !scoreIcon) return;

            // Reset ikon ke default
            dateIcon.className = "bi bi-arrow-down-up text-muted ms-1 small";
            scoreIcon.className = "bi bi-arrow-down-up text-muted ms-1 small";

            if (currentSortColumn === 'date') {
                if (sortDirection === 1) dateIcon.className = "bi bi-sort-numeric-down text-danger ms-1 small";
                else if (sortDirection === 2) dateIcon.className = "bi bi-sort-numeric-up-alt text-danger ms-1 small";
            } else if (currentSortColumn === 'score') {
                if (sortDirection === 1) scoreIcon.className = "bi bi-sort-numeric-down text-danger ms-1 small";
                else if (sortDirection === 2) scoreIcon.className = "bi bi-sort-numeric-up-alt text-danger ms-1 small";
            }
        }

        function applySorting() {
            let sortedRows = [...rows];

            if (sortDirection === 0 || currentSortColumn === null) {
                // Kembali ke urutan default database
                sortedRows.sort((a, b) => parseInt(a.getAttribute('data-original-index')) - parseInt(b.getAttribute('data-original-index')));
            } else {
                sortedRows.sort((a, b) => {
                    let valA, valB;
                    if (currentSortColumn === 'date') {
                        valA = parseInt(a.getAttribute('data-date-time'));
                        valB = parseInt(b.getAttribute('data-date-time'));
                    } else if (currentSortColumn === 'score') {
                        valA = parseInt(a.getAttribute('data-score-val'));
                        valB = parseInt(b.getAttribute('data-score-val'));
                    }

                    if (sortDirection === 1) {
                        return valA - valB; // Ascending
                    } else {
                        return valB - valA; // Descending
                    }
                });
            }

            // Render ulang baris ke tabel
            tableBody.innerHTML = '';
            sortedRows.forEach(row => tableBody.appendChild(row));
        }
    }
});