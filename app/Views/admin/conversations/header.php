<?php
/**
 * Sub-view: Conversations Header Component - EMU Japan
 * File: app/Views/admin/conversations/header.php
 */
?>
<div class="admin-page-header">
    <div class="title-group">
        <h1 class="d-flex align-items-center">
            <i class="bi bi-chat-dots text-primary me-2" aria-hidden="true"></i>
            <span>Percakapan Bahasa Jepang (Kaiwa)</span>
        </h1>
        <p>
            Kelola modul latihan percakapan, dialog antar penutur (speaker), furigana, romaji, dan terjemahan.
        </p>
    </div>

    <div class="admin-page-actions">
        <a href="<?= BASE_URL ?>admin/conversations/categories" class="btn-admin btn-admin-secondary">
            <i class="bi bi-folder2-open" aria-hidden="true"></i>
            <span>Kategori Percakapan</span>
        </a>
        <a href="<?= BASE_URL ?>admin/conversations/create" class="btn-admin btn-admin-primary">
            <i class="bi bi-plus-lg" aria-hidden="true"></i>
            <span>Tambah Percakapan</span>
        </a>
    </div>
</div>