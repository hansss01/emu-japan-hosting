<?php
/**
 * Sub-view: How-To Header Component - EMU Japan
 * File: app/Views/admin/howto/header.php
 */
?>
<div class="admin-page-header">
    <div class="title-group">
        <h1 class="d-flex align-items-center">
            <i class="bi bi-compass text-primary me-2" aria-hidden="true"></i>
            <span>Panduan Pembelajaran (How-To)</span>
        </h1>
        <p>
            Kelola petunjuk langkah demi langkah, panduan cara perkenalan diri, tata cara belajar, dan tips efektif.
        </p>
    </div>

    <div class="admin-page-actions">
        <a href="<?= BASE_URL ?>admin/howto/create" class="btn-admin btn-admin-primary">
            <i class="bi bi-plus-lg" aria-hidden="true"></i>
            <span>Tambah Panduan</span>
        </a>
    </div>
</div>