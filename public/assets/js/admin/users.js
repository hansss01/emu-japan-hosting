/**
 * File: public/assets/js/admin/users.js
 * User Management Interactivity & Live Search (EMU Japan)
 */

(function() {
    function initUsersFilter() {
        const searchInput = document.querySelector('#usersFilterForm input[name="search"]');
        const filterForm = document.getElementById('usersFilterForm');

        if (!searchInput || !filterForm) return;

        // Auto-focus & tempatkan kursor di akhir teks jika pengguna sedang melakukan pencarian
        if (searchInput.value.length > 0) {
            searchInput.focus();
            const valLen = searchInput.value.length;
            searchInput.setSelectionRange(valLen, valLen);
        }

        // Live Search dengan Debounce 500ms
        let debounceTimer;
        searchInput.addEventListener('input', function() {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(function() {
                filterForm.submit();
            }, 500);
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initUsersFilter);
    } else {
        initUsersFilter();
    }
})();