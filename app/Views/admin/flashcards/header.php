<?php
/**
 * Sub-view: Flashcards Header Component - EMU Japan
 * File: app/Views/admin/flashcards/header.php
 */
?>
<div class="admin-page-header">
    <div class="title-group">
        <h1 class="d-flex align-items-center">
            <i class="bi bi-card-heading text-primary me-2" aria-hidden="true"></i>
            <span>Kartu Belajar Flashcards</span>
        </h1>
        <p>
            Kelola kartu hafalan kanji, onyomi, kunyomi, serta contoh kalimat aplikatifnya.
        </p>
    </div>

    <div class="admin-page-actions">
        <a href="<?= BASE_URL ?>admin/flashcards/create" class="btn-admin btn-admin-primary">
            <i class="bi bi-plus-lg" aria-hidden="true"></i>
            <span>Tambah Flashcard</span>
        </a>
    </div>
</div>