<?php
/**
 * ============================================================
 * EMU Japan Web
 * File        : app/views/admin/layouts/app.php
 * Deskripsi   : Layout Wrapper Utama untuk Panel Admin
 * ============================================================
 */

require_once ROOT_PATH . '/config/functions.php';

// Memuat komponen parsial admin
include ROOT_PATH . '/app/Views/admin/layouts/admin_head.php';
include ROOT_PATH . '/app/Views/admin/layouts/admin_sidebar.php';
include ROOT_PATH . '/app/Views/admin/layouts/admin_header.php';
?>

<!-- Area Konten Utama Admin -->
<main class="admin-content-area py-4 px-3">
    <?php
    if (function_exists('renderBreadcrumb')) {
        renderBreadcrumb();
    }

    if (isset($templateFile) && file_exists($templateFile)) {
        require $templateFile;
    } else {
        echo "<div class='alert alert-danger'>View template admin tidak dapat dimuat.</div>";
    }
    ?>
</main>

<?php
include ROOT_PATH . '/app/Views/admin/layouts/admin_footer.php';