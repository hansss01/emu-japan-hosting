<?php
/**
 * View Orchestrator: Halaman Detail Percakapan (Show)
 * File: app/Views/conversation/show.php
 */
?>

<main class="conversation-detail-page py-4">
    <div class="container-emu">
        <div class="row g-4">
                        <div class="col-lg-8">
                <?php include __DIR__ . '/show/content.php'; ?>
            </div>
            <!-- Sidebar Daftar Percakapan (Kiri) -->
            <div class="col-lg-4">
                <?php include __DIR__ . '/show/sidebar.php'; ?>
            </div>

            <!-- Konten Dialog utama (Kanan) -->


        </div>
    </div>
</main>