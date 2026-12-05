<?php
// config/functions.php tidak perlu di-require lagi di sini 
// karena sudah dimuat secara global melalui bootstrap.php/index.php

include ROOT_PATH . '/app/Views/partials/head.php';
include ROOT_PATH . '/app/Views/partials/header.php';
include ROOT_PATH . '/app/Views/partials/navbar.php';

if (function_exists('renderBreadcrumb')) { 
    renderBreadcrumb(); 
} 
?>

<main class="main-content">
    <?php
    // 1. Jika dipanggil dari MVC Controller (Sistem Baru)
    if (isset($templateFile) && file_exists($templateFile)) {
        require $templateFile;
    } 
    // 2. Jika dipanggil dari file page procedural lama (Sistem Lama)
    elseif (isset($content)) {
        echo $content;
    } 
    // 3. Jika dua-duanya tidak ada
    else {
        echo "<div class='container py-5'><div class='alert alert-danger'>View template atau konten tidak ditemukan.</div></div>";
    }
    ?>
</main>

<?php
include ROOT_PATH . '/app/Views/partials/footer.php'; 
?>