<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'Admin Panel') ?> - EMU Japan</title>

    <!-- 1. Bootstrap 5 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

    <!-- 2. Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- 3. CSS Admin System -->
    <link rel="stylesheet" href="<?= BASE_URL ?>public/assets/css/admin/admin.css?v=<?= time() ?>">

    <?php if (!empty($styles)): ?>
        <?php foreach ($styles as $style): ?>
            <link rel="stylesheet" href="<?= BASE_URL ?>public/assets/<?= $style ?>?v=<?= time() ?>">
        <?php endforeach; ?>
    <?php endif; ?>
</head>
<body class="admin-body" style="background-color: #f8fafc; margin: 0; padding: 0;">

    <div class="admin-wrapper" style="display: flex; width: 100%; min-height: 100vh;">
        
        <!-- Sidebar Fixed -->
        <?php include ROOT_PATH . '/app/Views/admin/layouts/sidebar.php'; ?>

        <!-- Main Content Area -->
        <div class="admin-main" style="flex: 1; display: flex; flex-direction: column; min-width: 0; margin-left: 260px;">
            
            <!-- Header -->
            <?php include ROOT_PATH . '/app/Views/admin/layouts/header.php'; ?>

            <!-- KONTEN UTAMA DENGAN PADDING KANAN KIRI & ATAS BAWAH SECARA EKSPLISIT -->
            <main class="admin-content-area" style="flex: 1; padding: 24px 32px 32px 32px !important; box-sizing: border-box !important; width: 100% !important;">
                <?= $content ?? '' ?>
            </main>

            <!-- Footer -->
            <footer class="admin-footer" style="padding: 16px 32px; background: #ffffff; border-top: 1px solid #e2e8f0; text-align: center; font-size: 0.75rem; color: #64748b;">
                &copy; <?= date('Y') ?> EMU Japan Admin Control Center. All Rights Reserved.
            </footer>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= BASE_URL ?>public/assets/js/admin/admin.js"></script>
</body>
</html>