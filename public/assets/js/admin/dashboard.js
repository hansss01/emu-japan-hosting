document.addEventListener('DOMContentLoaded', function() {
    // Fallback Manual Dropdown jika Bootstrap JS tidak aktif/error
    const dropdownToggles = document.querySelectorAll('[data-bs-toggle="dropdown"]');

    dropdownToggles.forEach(toggle => {
        toggle.addEventListener('click', function(e) {
            e.stopPropagation();
            const parentDropdown = this.closest('.dropdown');
            const menu = parentDropdown.querySelector('.dropdown-menu');

            // Tutup dropdown lain yang sedang terbuka
            document.querySelectorAll('.dropdown-menu.show').forEach(openMenu => {
                if (openMenu !== menu) openMenu.classList.remove('show');
            });

            // Toggle menu saat ini
            menu.classList.toggle('show');
        });
    });

    // Tutup dropdown jika klik di luar area menu
    document.addEventListener('click', function() {
        document.querySelectorAll('.dropdown-menu.show').forEach(menu => {
            menu.classList.remove('show');
        });
    });
});