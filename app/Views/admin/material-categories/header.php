<?php
/**
 * Sub-view: Material Categories Header - EMU Japan
 * File: app/Views/admin/material-categories/header.php
 */
?>

<div class="admin-page-header mb-3 mb-md-4">
    <!-- TEKS JUDUL & DESKRIPSI (Khusus Desktop) -->
    <div class="title-group d-none d-md-block">
        <h1 class="d-flex align-items-center h4 fw-bold text-dark mb-1">
            <i class="bi bi-folder2-open me-2 text-emu-red"></i>
            <span>Kategori Materi</span>
        </h1>
        <p class="text-muted fs-xs mb-0">
            Kelola kelompok dan topik pembelajaran berdasarkan level JLPT serta atur status publikasi.
        </p>
    </div>

    <!-- TOMBOL AKSI UTAMA (Mobile & Desktop) -->
    <div class="admin-page-actions w-100 w-md-auto d-flex gap-2 justify-content-end">
        <!-- Kembali ke Materi -->
        <a href="<?= BASE_URL ?>admin/materials" class="btn-admin btn-admin-secondary flex-fill flex-md-grow-0 text-center">
            <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>
            <span>Kembali</span>
        </a>

        <!-- Tambah Kategori Baru -->
        <a href="<?= BASE_URL ?>admin/materials/categories/create" class="btn-admin btn-admin-primary flex-fill flex-md-grow-0 text-center">
            <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>
            <span>Tambah Kategori</span>
        </a>
    </div>
</div>