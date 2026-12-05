<?php
/**
 * View Component: Group Section Karakter
 * EMU Japan Editorial Style
 */

$romajiList = array_map(
    fn($c) => strtolower($c['romaji'] ?? ''),
    $characters ?? []
);

$romajiSubtitle     = implode(' · ', array_filter($romajiList));
$formattedGroupName = trim(str_replace(['_', '-'], ' ', $groupName ?? ''));
?>

<section class="character-group-item mb-4 pb-2">

    <!-- Clean Group Header -->
    <header class="group-header mb-3 pb-2 border-bottom">
        <h2 class="group-title fw-bold text-dark mb-0 fs-5">
            <?= e($formattedGroupName) ?>
        </h2>

        <?php if (!empty($romajiSubtitle)): ?>
            <p class="group-subtitle text-muted text-caption mb-0 mt-1">
                <?= e($romajiSubtitle) ?>
            </p>
        <?php endif; ?>
    </header>

    <!-- Character Grid -->
    <div class="character-grid">
        <?php if (!empty($characters)): ?>
            <?php foreach ($characters as $char): ?>
                <?php include __DIR__ . '/card.php'; ?>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

</section>