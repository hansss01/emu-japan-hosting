document.addEventListener('DOMContentLoaded', function() {
    var wrapper = document.querySelector('.admin-wrapper');
    var sidebar = document.querySelector('.admin-sidebar');
    var collapseBtn = document.getElementById('sidebarCollapseBtn');
    var mobileToggleBtn = document.getElementById('sidebarMobileToggle');

    if (!wrapper || !sidebar) return;

    // ---------- Collapse (desktop) ----------
    var COLLAPSE_KEY = 'emu_admin_sidebar_collapsed';

    function applyCollapsedState(collapsed) {
        wrapper.classList.toggle('is-collapsed', collapsed);
    }

    // Catatan: localStorage TIDAK dipakai di lingkungan artifact/preview,
    // tapi aman dipakai di aplikasi PHP sungguhan (di luar Claude artifacts).
    var savedState = null;
    try {
        savedState = window.localStorage.getItem(COLLAPSE_KEY);
    } catch (e) {
        savedState = null;
    }

    if (savedState === '1') {
        applyCollapsedState(true);
    }

    if (collapseBtn) {
        collapseBtn.addEventListener('click', function() {
            var isCollapsed = wrapper.classList.toggle('is-collapsed');
            try {
                window.localStorage.setItem(COLLAPSE_KEY, isCollapsed ? '1' : '0');
            } catch (e) {
                /* abaikan jika localStorage tidak tersedia */
            }
        });
    }

    // ---------- Toggle mobile (overlay slide-in) ----------
    if (mobileToggleBtn) {
        mobileToggleBtn.addEventListener('click', function() {
            sidebar.classList.toggle('show');
        });

        document.addEventListener('click', function(e) {
            var isInsideSidebar = sidebar.contains(e.target);
            var isToggleBtn = mobileToggleBtn.contains(e.target);

            if (!isInsideSidebar && !isToggleBtn && sidebar.classList.contains('show')) {
                sidebar.classList.remove('show');
            }
        });
    }
});