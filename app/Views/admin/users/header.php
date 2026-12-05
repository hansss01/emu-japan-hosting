<?php
/**
 * Sub-view: Users Header
 * File: app/Views/admin/users/header.php
 */
?>

<div class="admin-page-header">
    <div class="title-group">
        <h1 class="d-flex align-items-center">
            <span>Manajemen Pengguna</span>
        </h1>
        <p>
            Kelola akun pengguna, hak akses role, serta pantau level pembelajaran EMU Japan.
        </p>
    </div>

    <div class="admin-page-actions">
        <a href="<?= BASE_URL ?>admin/users/create" class="btn-admin btn-admin-primary">
            <i class="bi bi-person-plus fs-6" aria-hidden="true"></i>
            <span>Tambah Pengguna</span>
        </a>
    </div>
</div>