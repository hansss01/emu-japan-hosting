<?php
/**
 * Quick Actions Dashboard - EMU Japan Admin
 */
?>
<div class="admin-card h-100">

    <!-- HEADER -->
    <div class="admin-card-header">
        <h6 class="admin-card-title d-flex align-items-center">
            <i class="bi bi-speedometer2 me-2 text-primary" aria-hidden="true"></i>
            <span>Aksi Cepat</span>
        </h6>
    </div>

    <!-- ACTIONS LIST -->
    <div class="d-flex flex-column gap-2">

        <!-- 1. Materi -->
        <a href="<?= BASE_URL ?>admin/materials/create" class="btn-admin btn-admin-secondary justify-content-start w-100">
            <i class="bi bi-plus-circle text-primary" aria-hidden="true"></i>
            <span>Tambah Materi</span>
        </a>

        <!-- 2. Quiz -->
        <a href="<?= BASE_URL ?>admin/quizzes/create" class="btn-admin btn-admin-secondary justify-content-start w-100">
            <i class="bi bi-patch-question text-info" aria-hidden="true"></i>
            <span>Buat Quiz</span>
        </a>

        <!-- 3. Flashcard -->
        <a href="<?= BASE_URL ?>admin/flashcards/create" class="btn-admin btn-admin-secondary justify-content-start w-100">
            <i class="bi bi-card-text text-warning" aria-hidden="true"></i>
            <span>Buat Flashcard</span>
        </a>

        <!-- 4. Kosakata -->
        <a href="<?= BASE_URL ?>admin/vocabulary/create" class="btn-admin btn-admin-secondary justify-content-start w-100">
            <i class="bi bi-collection text-success" aria-hidden="true"></i>
            <span>Tambah Kosakata</span>
        </a>

        <!-- 5. Artikel Baru -->
        <a href="<?= BASE_URL ?>admin/articles/create" class="btn-admin btn-admin-secondary justify-content-start w-100">
            <i class="bi bi-newspaper text-danger" aria-hidden="true"></i>
            <span>Buat Artikel</span>
        </a>

        <!-- 6. Percakapan Baru (Conversations) -->
        <a href="<?= BASE_URL ?>admin/conversations/create" class="btn-admin btn-admin-secondary justify-content-start w-100">
            <i class="bi bi-chat-quote text-primary" aria-hidden="true"></i>
            <span>Buat Percakapan</span>
        </a>

        <!-- 7. Panduan Baru (How-To) -->
        <a href="<?= BASE_URL ?>admin/how-to/create" class="btn-admin btn-admin-secondary justify-content-start w-100">
            <i class="bi bi-file-earmark-text text-secondary" aria-hidden="true"></i>
            <span>Buat Panduan</span>
        </a>

    </div>
</div>