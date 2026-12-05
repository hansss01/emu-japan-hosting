/**
 * Quizzes Management Module JS - EMU Japan
 * File: public/assets/js/admin/quizzes.js
 */
document.addEventListener('DOMContentLoaded', function() {
    const filterForm = document.getElementById('quizzesFilterForm');
    const resetBtn = document.getElementById('resetFilterBtn');
    const quizzesContainer = document.getElementById('quizzesTableContainer'); // Container pembungkus tabel & paginasi

    if (!filterForm) return;

    let searchTimeout = null;

    // Fungsi Pengambil Data AJAX
    function fetchFilteredQuizzes(page = 1) {
        const formData = new FormData(filterForm);
        const params = new URLSearchParams(formData);
        params.set('page', page);

        // Tampilkan indikator loading ringan jika ada
        if (quizzesContainer) quizzesContainer.style.opacity = '0.5';

        fetch(`${BASE_URL}admin/quizzes?${params.toString()}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.text())
            .then(html => {
                if (quizzesContainer) {
                    quizzesContainer.innerHTML = html;
                    quizzesContainer.style.opacity = '1';
                }

                // Perbarui URL browser tanpa reload (HTML5 History API)
                window.history.pushState({}, '', `${BASE_URL}admin/quizzes?${params.toString()}`);

                // Cek status tombol reset
                checkResetVisibility();
            })
            .catch(err => {
                console.error('[EMU Japan] Filter Fetch Error:', err);
                if (quizzesContainer) quizzesContainer.style.opacity = '1';
            });
    }

    // Cek Tombol Reset
    function checkResetVisibility() {
        const search = document.getElementById('searchInput').value;
        const level = document.getElementById('filterLevel').value;
        const category = document.getElementById('filterCategory').value;
        const status = document.getElementById('filterStatus').value;
        const sort = document.getElementById('filterSort').value;

        if (search || level || category || status || sort !== 'desc') {
            resetBtn.classList.remove('d-none');
        } else {
            resetBtn.classList.add('d-none');
        }
    }

    // Event Listener pada Select Filter
    filterForm.querySelectorAll('select').forEach(select => {
        select.addEventListener('change', function() {
            fetchFilteredQuizzes(1);
        });
    });

    // Event Listener pada Input Search (Debounce 400ms)
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                fetchFilteredQuizzes(1);
            }, 400);
        });
    }

    // Event Listener Reset
    if (resetBtn) {
        resetBtn.addEventListener('click', function() {
            filterForm.reset();
            document.getElementById('searchInput').value = '';
            document.getElementById('filterLevel').value = '';
            document.getElementById('filterCategory').value = '';
            document.getElementById('filterStatus').value = '';
            document.getElementById('filterSort').value = 'desc';
            fetchFilteredQuizzes(1);
        });
    }

    // Event Listener untuk Paginasi AJAX (Delegasi Event)
    document.addEventListener('click', function(e) {
        const pageLink = e.target.closest('.pagination-ajax a');
        if (pageLink) {
            e.preventDefault();
            const url = new URL(pageLink.href);
            const page = url.searchParams.get('page') || 1;
            fetchFilteredQuizzes(page);
        }
    });
});

function initQuizzesModule() {
    const searchInput = document.getElementById('searchInput');
    const filterCategory = document.getElementById('filterCategory');
    const filterStatus = document.getElementById('filterStatus');
    const filterSort = document.getElementById('filterSort');
    const resetBtn = document.getElementById('resetFilterBtn');

    const tableSection = document.getElementById('quizTableSection');

    if (!tableSection) return;

    let currentPage = 1;
    let debounceTimer = null;

    const triggerLiveSearch = () => {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => {
            const queryParams = new URLSearchParams({
                search: searchInput ? searchInput.value.trim() : '',
                category_id: filterCategory ? filterCategory.value : '',
                status: filterStatus ? filterStatus.value : '',
                sort: filterSort ? filterSort.value : 'desc',
                page: currentPage
            });

            const hasActiveFilter = (
                (searchInput && searchInput.value.trim() !== '') ||
                (filterCategory && filterCategory.value !== '') ||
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

                    const newSection = doc.getElementById('quizTableSection');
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

    if (searchInput) searchInput.addEventListener('input', () => {
        currentPage = 1;
        triggerLiveSearch();
    });
    if (filterCategory) filterCategory.addEventListener('change', () => {
        currentPage = 1;
        triggerLiveSearch();
    });
    if (filterStatus) filterStatus.addEventListener('change', () => {
        currentPage = 1;
        triggerLiveSearch();
    });
    if (filterSort) filterSort.addEventListener('change', () => {
        currentPage = 1;
        triggerLiveSearch();
    });

    if (resetBtn) {
        resetBtn.addEventListener('click', function(e) {
            e.preventDefault();
            if (searchInput) searchInput.value = '';
            if (filterCategory) filterCategory.value = '';
            if (filterStatus) filterStatus.value = '';
            if (filterSort) filterSort.value = 'desc';
            currentPage = 1;

            triggerLiveSearch();
        });
    }

    attachPaginationEvents();
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initQuizzesModule);
} else {
    initQuizzesModule();
}