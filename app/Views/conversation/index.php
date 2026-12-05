<?php
/**
 * View Orchestrator: Halaman Utama Percakapan
 * File: app/Views/conversation/index.php
 * System: EMU Japan Design System v2.3
 */

$pageTemplate = 'conversation-list';
?>

<link rel="stylesheet" href="<?= function_exists('asset') ? asset('css/pages/conversation/conversation.css') : '/assets/css/pages/conversation/conversation.css' ?>?v=<?= time() ?>">

<main class="conversation-page py-4">
    <div class="container-emu">

        <!-- 1. Hero Progress Belajar -->
        <?php include __DIR__ . '/hero.php'; ?>

        <!-- 2. Filter Navigasi Universal -->
        <?php include __DIR__ . '/filter.php'; ?>

        <!-- 3. Daftar Kategori & Item Percakapan -->
        <?php include __DIR__ . '/list.php'; ?>

    </div>
</main>