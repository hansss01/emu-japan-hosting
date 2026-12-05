<!DOCTYPE html>
<html lang="id">

<?php include ROOT_PATH . '/app/Views/partials/head.php'; ?>

<body class="auth-page">

<?php
if (isset($templateFile) && file_exists($templateFile)) {
    require $templateFile;
}
?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<?php if (isset($scripts) && is_array($scripts)): ?>
    <?php foreach ($scripts as $script): ?>
        <script src="<?= asset($script) ?>"></script>
    <?php endforeach; ?>
<?php endif; ?>

</body>
</html>