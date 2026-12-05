<?php
/**
 * View Utama: Dictionary Index - EMU Japan
 * File: app/Views/dictionary/index.php
 */
?>

<div class="container-emu py-4">

    <!-- 1. Header & Progress Statistik -->
    <?php include ROOT_PATH . '/app/Views/dictionary/header.php'; ?>

    <!-- 2. Panel Kosakata Acak Hari Ini -->
    <?php include ROOT_PATH . '/app/Views/dictionary/shuffle.php'; ?>

    <!-- 3. Form Filter & Search Kosakata -->
    <?php include ROOT_PATH . '/app/Views/dictionary/filter.php'; ?>

    <!-- 4. Area Render Items Grid Kosakata -->
    <div class="row g-3 g-md-4" id="dictionary-list">
        <?php include ROOT_PATH . '/app/Views/dictionary/items.php'; ?>
    </div>

</div>