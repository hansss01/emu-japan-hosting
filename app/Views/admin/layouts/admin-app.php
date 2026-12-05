<?php require_once ROOT_PATH . '/app/Views/admin/layouts/admin_head.php'; ?>

<!-- 1. Pembungkus Utama (Satu-satunya Flex Container) -->
<div class="admin-wrapper" id="adminWrapper">

    <!-- 2. Sidebar di Kiri -->
    <?php require_once ROOT_PATH . '/app/Views/admin/layouts/admin_sidebar.php'; ?>

    <!-- 3. Area Utama di Kanan (Main Area) -->
    <div class="admin-main">
        
        <!-- Header Atas -->
        <?php require_once ROOT_PATH . '/app/Views/admin/layouts/admin_header.php'; ?>

        <!-- Isi Dashboard Dinamis -->
        <main class="admin-content">
            <?php
            if (isset($templateFile) && file_exists($templateFile)) {
                require $templateFile;
            } else {
                echo "<div class='alert alert-danger'>View template admin tidak dapat dimuat.</div>";
            }
            ?>
        </main>

        <!-- Footer Bawah (Opsional) -->
        <?php if (file_exists(ROOT_PATH . '/app/Views/admin/layouts/admin_footer.php')): ?>
            <?php require_once ROOT_PATH . '/app/Views/admin/layouts/admin_footer.php'; ?>
        <?php endif; ?>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?php if (!empty($scripts)): ?>
    <?php foreach ($scripts as $script): ?>
        <script src="<?= BASE_URL ?>public/assets/<?= ltrim($script, '/') ?>"></script>
    <?php endforeach; ?>
<?php endif; ?>
</body>
</html>