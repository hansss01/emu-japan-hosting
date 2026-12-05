<?php
/**
 * View Utama: Katalog Artikel Publik (EMU Japan Standard)
 * File: app/Views/articles/index.php
 */
?>

<div class="container-emu py-4">

    <!-- 1. Banner Header -->
    <?php include ROOT_PATH . '/app/Views/articles/header.php'; ?>

    <!-- 2. Form Pencarian -->
    <?php include ROOT_PATH . '/app/Views/articles/filter.php'; ?>

    <!-- 3. Grid Daftar Artikel -->
    <div class="row g-3 g-md-4" id="articles-list">
        <?php include ROOT_PATH . '/app/Views/articles/items.php'; ?>
    </div>

</div>