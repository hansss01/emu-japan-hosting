<?php
/**
 * View Partial: Dictionary Header
 * File: app/Views/admin/dictionary/partials/header.php
 */
?>
<div class="admin-page-header">
    <div class="title-group">
        <h1 class="d-flex align-items-center">
            <i class="bi bi-book text-primary me-2" aria-hidden="true"></i>
            <span>Kamus Kosakata</span>
        </h1>
        <p>
            Kelola entri kosakata bahasa Jepang, kana, romaji, arti, dan kategori materi terkait.
        </p>
    </div>

    <div class="admin-page-actions">
        <a href="<?= BASE_URL ?>admin/dictionary/categories" class="btn-admin btn-admin-secondary">
            <i class="bi bi-folder2-open" aria-hidden="true"></i>
            <span>Kategori Kamus</span>
        </a>
        <a href="<?= BASE_URL ?>admin/dictionary/create" class="btn-admin btn-admin-primary">
            <i class="bi bi-plus-lg" aria-hidden="true"></i>
            <span>Tambah Kosakata</span>
        </a>
    </div>
</div>