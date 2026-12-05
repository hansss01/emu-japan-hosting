document.addEventListener('DOMContentLoaded', function() {
    const adminWrapper = document.getElementById('adminWrapper');
    const adminSidebar = document.getElementById('adminSidebar');
    const sidebarCollapseBtn = document.getElementById('sidebarCollapseBtn');
    const sidebarMobileToggle = document.getElementById('sidebarMobileToggle');

    // 1. Toggle Collapse (Desktop Layout)
    if (sidebarCollapseBtn && adminWrapper) {
        sidebarCollapseBtn.addEventListener('click', function(e) {
            e.preventDefault();
            adminWrapper.classList.toggle('is-collapsed');

            // Simpan preference user
            const isCollapsed = adminWrapper.classList.contains('is-collapsed');
            localStorage.setItem('admin_sidebar_state', isCollapsed ? 'collapsed' : 'expanded');
        });

        // Terapkan preferensi tersimpan
        if (localStorage.getItem('admin_sidebar_state') === 'collapsed' && window.innerWidth >= 992) {
            adminWrapper.classList.add('is-collapsed');
        }
    }

    // 2. Toggle Offcanvas Drawer (Mobile / Tablet)
    if (sidebarMobileToggle && adminSidebar) {
        sidebarMobileToggle.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            adminSidebar.classList.toggle('show');
        });

        // Tutup saat melakukan klik di luar sidebar pada layar seluler
        document.addEventListener('click', function(e) {
            if (window.innerWidth < 992 && adminSidebar.classList.contains('show')) {
                if (!adminSidebar.contains(e.target) && !sidebarMobileToggle.contains(e.target)) {
                    adminSidebar.classList.remove('show');
                }
            }
        });
    }
});