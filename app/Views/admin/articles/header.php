<?php
/**
 * Sub-view: Articles Header Component - EMU Japan
 * File: app/Views/admin/articles/header.php
 */
?>

<div class="admin-page-header mb-3 mb-md-4">
    <!-- TEKS JUDUL & DESKRIPSI (Khusus Desktop) -->
    <div class="title-group d-none d-md-block">
        <h1 class="d-flex align-items-center h4 fw-bold text-dark mb-1">
            <i class="bi bi-newspaper me-2 text-emu-red" aria-hidden="true"></i>
            <span>Artikel & Berita </span>
        </h1>
        <p class="text-muted fs-xs mb-0">
            Kelola artikel membaca dengan 4 tingkatan bahasa (Indonesia, Easy, Medium, dan Hard).
        </p>
    </div>

    <!-- TOMBOL AKSI UTAMA (Mobile & Desktop) -->
    <div class="admin-page-actions w-100 w-md-auto d-flex gap-2 justify-content-end">
        <!-- Tambah Artikel Baru -->
        <a href="<?= BASE_URL ?>admin/articles/create" class="btn-admin btn-admin-primary flex-fill flex-md-grow-0 text-center">
            <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>
            <span>Tambah Artikel</span>
        </a>
    </div>
</div>