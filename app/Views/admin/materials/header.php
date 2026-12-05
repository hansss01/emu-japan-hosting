<?php
/**
 * Sub-view: Materials Header - EMU Japan
 * File: app/Views/admin/materials/header.php
 */
?>

<div class="admin-page-header mb-3 mb-md-4">
    <!-- TEKS JUDUL & DESKRIPSI (Khusus Desktop) -->
    <div class="title-group d-none d-md-block">
        <h1 class="d-flex align-items-center h4 fw-bold text-dark mb-1">
            <i class="bi bi-journal-text me-2 text-emu-red"></i>
            <span>Manajemen Materi Pembelajaran</span>
        </h1>
        <p class="text-muted fs-xs mb-0">
            Kelola modul materi, bab pembelajaran, level JLPT, serta pantau status publikasi konten.
        </p>
    </div>

    <!-- TOMBOL AKSI UTAMA (Mobile & Desktop) -->
    <div class="admin-page-actions w-100 w-md-auto d-flex gap-2 justify-content-end">
        <!-- Kelola Kategori -->
        <a href="<?= BASE_URL ?>admin/materials/categories" class="btn-admin btn-admin-secondary flex-fill flex-md-grow-0 text-center">
            <i class="bi bi-folder2-open me-1" aria-hidden="true"></i>
            <span>Kategori</span>
        </a>

        <!-- Tambah Materi Baru -->
        <a href="<?= BASE_URL ?>admin/materials/create" class="btn-admin btn-admin-primary flex-fill flex-md-grow-0 text-center">
            <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>
            <span>Tambah Materi</span>
        </a>
    </div>
</div>