<?php
/**
 * ============================================================
 * EMU Japan Web
 * File        : layouts/auth.php
 * Deskripsi   : Layout Wrapper Khusus Halaman Auth (Login/Register)
 * ============================================================
 */

require_once ROOT_PATH . '/config/functions.php';

// Pastikan variabel $pageTemplate tersetting agar css/templates/auth.css termuat di head
if (!isset($pageTemplate)) {
    $pageTemplate = 'auth';
}

include ROOT_PATH . '/includes/head.php';
?>

<body class="auth-page">

    <main class="auth-container">
        <?php
        // 1. Jika dipanggil dari Controller MVC Baru (AuthController)
        if (isset($templateFile) && file_exists($templateFile)) {
            require $templateFile;
        } 
        // 2. Jika dipanggil dari sistem procedural lama
        elseif (isset($content)) {
            echo $content;
        } 
        // 3. Fallback jika template tidak ditemukan
        else {
            echo "<div class='alert alert-danger'>Template autentikasi tidak ditemukan.</div>";
        }
        ?>
    </main>

    <script src="<?= asset('js/auth.js') ?>"></script>

</body>
</html>