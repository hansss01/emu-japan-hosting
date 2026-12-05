<header class="admin-header">
    <div class="header-left d-flex align-items-center">
        <button type="button" class="sidebar-toggle-btn d-none d-lg-inline-flex align-items-center justify-content-center" id="sidebarCollapseBtn" title="Kecilkan/Perbesar Sidebar">
            <i class="bi bi-layout-sidebar-inset"></i>
        </button>

        <button type="button" class="sidebar-toggle-btn d-inline-flex d-lg-none align-items-center justify-content-center" id="sidebarMobileToggle" aria-label="Toggle Navigation">
            <i class="bi bi-list"></i>
        </button>

        <div class="header-context align-items-center ms-2 ms-lg-3">
            <span class="context-title fw-semibold text-dark fs-6"><?= htmlspecialchars($pageTitle ?? 'Control Center') ?></span>
        </div>
    </div>

    <div class="header-right d-flex align-items-center">
        <div class="dropdown" id="profileDropdownWrapper" style="position: relative;">
            <button type="button" class="header-user-btn border-0 bg-transparent p-1 d-flex align-items-center gap-2" id="profileDropdownBtn">
                <div class="user-avatar bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 36px; height: 36px; font-size: 0.875rem;">
                    <?= strtoupper(substr($_SESSION['name'] ?? 'A', 0, 1)) ?>
                </div>
                <div class="user-info d-none d-md-flex flex-column text-start">
                    <span class="user-name fw-semibold text-dark" style="font-size: 0.8125rem; line-height: 1.2;"><?= htmlspecialchars($_SESSION['name'] ?? 'Administrator') ?></span>
                    <span class="user-role text-muted" style="font-size: 0.725rem; line-height: 1.2;">Super Admin</span>
                </div>
                <i class="bi bi-chevron-down text-muted ms-1" style="font-size: 0.75rem;"></i>
            </button>

            <ul class="dropdown-menu dropdown-menu-end shadow-sm" id="profileDropdownMenu">
                <li>
                    <a class="dropdown-item py-2 d-flex align-items-center" href="<?= BASE_URL ?>admin/profile">
                        <i class="bi bi-person-circle me-2 text-muted fs-6"></i>
                        <span>Profil Saya</span>
                    </a>
                </li>
                <li>
                    <a class="dropdown-item py-2 d-flex align-items-center" href="<?= BASE_URL ?>admin/settings">
                        <i class="bi bi-gear me-2 text-muted fs-6"></i>
                        <span>Pengaturan</span>
                    </a>
                </li>
                <li><hr class="dropdown-divider my-1"></li>
                <li>
                    <a class="dropdown-item text-danger py-2 d-flex align-items-center" href="<?= BASE_URL ?>logout">
                        <i class="bi bi-box-arrow-right me-2 fs-6"></i>
                        <span>Keluar</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</header>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // -------------------------------------------------------------
    // 1. SIDEBAR TOGGLE HANDLER (DESKTOP COLLAPSE & MOBILE DRAWER)
    // -------------------------------------------------------------
    const mobileToggleBtn = document.getElementById('sidebarMobileToggle');
    const desktopToggleBtn = document.getElementById('sidebarCollapseBtn');
    
    // Auto-detect elemen sidebar & overlay
    const sidebar = document.querySelector('.admin-sidebar') || document.querySelector('#sidebar') || document.querySelector('#adminSidebar');
    const overlay = document.querySelector('.sidebar-overlay') || document.querySelector('#sidebarOverlay');

    // Toggle Sidebar di Mobile
    if (mobileToggleBtn && sidebar) {
        mobileToggleBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            sidebar.classList.toggle('show');
            if (overlay) overlay.classList.toggle('show');
        });
    }

    // Toggle Sidebar Collapse di Desktop
    if (desktopToggleBtn && sidebar) {
        desktopToggleBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            sidebar.classList.toggle('collapsed');
            document.body.classList.toggle('sidebar-collapsed');
        });
    }

    // Tutup sidebar mobile saat overlay diklik
    if (overlay && sidebar) {
        overlay.addEventListener('click', function () {
            sidebar.classList.remove('show');
            overlay.classList.remove('show');
        });
    }

    // -------------------------------------------------------------
    // 2. PROFILE DROPDOWN HANDLER (VANILLA JS SAFE TOGGLE)
    // -------------------------------------------------------------
    const profileBtn = document.getElementById('profileDropdownBtn');
    const profileMenu = document.getElementById('profileDropdownMenu');

    if (profileBtn && profileMenu) {
        // Toggle submenu saat tombol/avatar diklik
        profileBtn.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            
            // Menggunakan kelas 'show'
            const isShown = profileMenu.classList.contains('show');
            
            // Tutup semua dropdown terbuka lainnya jika ada
            document.querySelectorAll('.dropdown-menu.show').forEach(menu => {
                menu.classList.remove('show');
            });

            // Jika sebelumnya belum terbuka, buka sekarang
            if (!isShown) {
                profileMenu.classList.add('show');
            }
        });

        // Mencegah klik di dalam menu menutup dirinya sendiri kecuali diklik link/tombol
        profileMenu.addEventListener('click', function (e) {
            e.stopPropagation();
        });
    }

    // Tutup dropdown profil jika mengeklik di mana saja di luar area profil
    document.addEventListener('click', function (e) {
        if (profileMenu && profileMenu.classList.contains('show')) {
            profileMenu.classList.remove('show');
        }
    });
});
</script>