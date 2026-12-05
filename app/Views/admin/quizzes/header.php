<?php
/**
 * Sub-view: Quizzes Header - EMU Japan
 * File: app/Views/admin/quizzes/header.php
 */
?>

<div class="admin-page-header">
    <div class="title-group">
        <h1 class="d-flex align-items-center">
   =
            <span>Manajemen Kuis & Latihan Soal</span>
        </h1>
        <p>
            Kelola bank kuis, target jumlah soal, durasi pengerjaan, serta status publikasi.
        </p>
    </div>

    <div class="admin-page-actions">
        <a href="<?= BASE_URL ?>admin/quiz-categories" class="btn-admin btn-admin-secondary">
            <i class="bi bi-folder2-open" aria-hidden="true"></i>
            <span>Kelola Kategori</span>
        </a>
        <a href="<?= BASE_URL ?>admin/quizzes/create" class="btn-admin btn-admin-primary">
            <i class="bi bi-plus-lg" aria-hidden="true"></i>
            <span>Tambah Kuis Baru</span>
        </a>
    </div>
</div>