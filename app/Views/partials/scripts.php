<?php
/**
 * File: app/Views/partials/scripts.php
 */
$pageTemplate = $pageTemplate ?? 'default';
?>
<script src="<?= asset('bootstrap/js/bootstrap.bundle.min.js') ?>"></script>

<script src="<?= asset('js/script.js') ?>"></script>
<script src="<?= asset('js/speech.js') ?>"></script>

<?php if ($pageTemplate === "character"): ?>
    <script src="<?= asset('js/character.js') ?>"></script>
<?php endif; ?>
<?php
/**
 * File: app/Views/partials/scripts.php
 */
$pageTemplate = $pageTemplate ?? 'default';
?>
<script src="<?= asset('js/vendor/bootstrap.bundle.min.js') ?>"></script>

<script src="<?= asset('js/app.js') ?>"></script>

<?php if ($pageTemplate === 'dashboard'): ?>
    <script src="<?= asset('js/pages/dashboard.js') ?>"></script>
<?php elseif ($pageTemplate === 'character'): ?>
    <script src="<?= asset('js/pages/character.js') ?>"></script>
<?php elseif ($pageTemplate === 'material'): ?>
    <script src="<?= asset('js/pages/material.js') ?>"></script>
<?php elseif ($pageTemplate === 'quiz'): ?>
    <script src="<?= asset('js/pages/quiz.js') ?>"></script>
<?php endif; ?>