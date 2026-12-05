<?php
/**
 * View Partial: Header Page Kategori Kuis
 * File: app/Views/admin/quiz-categories/partials/_header.php
 */
?>
<div class="admin-page-header">
    <div class="title-group">
        <h1 class="d-flex align-items-center">
            <i class="bi bi-folder2-open text-primary me-2" aria-hidden="true"></i>
            <span>Kategori Kuis</span>
        </h1>
        <p>Kelola kategori kuis dan hierarki kelompok latihan secara global.</p>
    </div>

    <div class="admin-page-actions">
        <a href="<?= BASE_URL ?>admin/quizzes" class="btn-admin btn-admin-secondary">
            <i class="bi bi-patch-question" aria-hidden="true"></i>
            <span>Kelola Kuis</span>
        </a>
        <a href="<?= BASE_URL ?>admin/quiz-categories/create" class="btn-admin btn-admin-primary">
            <i class="bi bi-plus-lg" aria-hidden="true"></i>
            <span>Tambah Kategori</span>
        </a>
    </div>
</div>