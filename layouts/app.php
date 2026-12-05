<?php
require_once __DIR__ . '/../config/functions.php';

include __DIR__ . '/../includes/head.php';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';

if (function_exists('renderBreadcrumb')) { renderBreadcrumb(); } 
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
include __DIR__ . '/../includes/footer.php'; 
?>