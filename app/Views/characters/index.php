<?php
/**
 * View: app/Views/characters/index.php
 * EMU Japan - Japanese Learning Reference Interface
 */
$currentType = strtolower($type ?? 'hiragana');
?>

<link rel="stylesheet" href="<?= function_exists('asset') ? asset('css/pages/characters/character.css') : '/assets/css/pages/characters/character.css' ?>?v=<?= time() ?>">

<main class="character-page-wrapper py-4">
    <div class="container-emu">
        
        <!-- Hero Section -->
        <?php include __DIR__ . '/hero.php'; ?>

        <!-- Loop Kelompok Huruf (A, KA, SA, DAKUON, dll) -->
        <div class="characters-container">
            <?php if (!empty($groups)): ?>
                <?php foreach ($groups as $groupName => $characters): ?>
                    <?php include __DIR__ . '/card.php'; ?>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                    Tidak ada karakter yang ditemukan.
                </div>
            <?php endif; ?>
        </div>

        <!-- Modal Detail Karakter -->
        <?php include __DIR__ . '/modal.php'; ?>

    </div>
</main>

<!-- Page Script -->
<script src="<?= function_exists('asset') ? asset('js/pages/characters/character.js') : '/assets/js/pages/characters/character.js' ?>?v=<?= time() ?>"></script>