<?php

namespace App\Controllers\Admin;

use App\Models\Admin\QuizCategoriesModel;

class SettingsController extends AdminBaseController
{
    private string $configFilePath;

    public function __construct()
    {
        parent::__construct();
        // PERBAIKAN: Mengarah ke folder /config/ bukan /app/Config/
        $this->configFilePath = ROOT_PATH . '/config/app_settings.php';
    }

    /**
     * Tampilan Halaman Single-Page Settings
     */
    public function index(): void
    {
        $v = time();
        $this->addStyle("css/admin/admin-core.css?v={$v}");
        $this->addStyle("css/admin/admin-layout.css?v={$v}");
        $this->addStyle("css/admin/admin-header.css?v={$v}");
        $this->addStyle("css/admin/admin-sidebar.css?v={$v}");
        $this->addStyle("css/admin/admin-components.css?v={$v}");
        $this->addStyle("css/admin/settings.css?v={$v}");

        $this->addScript("js/admin/admin.js?v={$v}");
        $this->addScript("js/admin/admin-sidebar.js?v={$v}");

        // Load data level dari database
        $categoriesModel = new QuizCategoriesModel();
        $levels          = $categoriesModel->getAllLevels();

        // Load data settings dari file config/app_settings.php
        $settings = file_exists($this->configFilePath) 
            ? require $this->configFilePath 
            : [];

        $data = [
            'pageTitle'  => 'Pengaturan Sistem - EMU Japan',
            'activeMenu' => 'settings',
            'settings'   => $settings,
            'levels'     => $levels,
        ];

        $this->renderAdmin('settings/index', $data);
    }

    /**
     * Proses Update Pengaturan
     */
    public function update(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('admin/settings');
            return;
        }

        // 1. Ambil setting saat ini
        $currentSettings = file_exists($this->configFilePath) 
            ? require $this->configFilePath 
            : [];

        // 2. Tangkap Input Teks General
        $appName        = trim($_POST['app_name'] ?? 'EMU Japan');
        $appDescription = trim($_POST['app_description'] ?? '');
        $defaultLevelId = (int) ($_POST['default_level_id'] ?? 1);
        $maintenance    = isset($_POST['maintenance_mode']) ? (int) $_POST['maintenance_mode'] : 0;

        // 3. Handling Upload Logo
        $logoPath = $currentSettings['general']['app_logo'] ?? 'uploads/settings/logo.png';
        if (!empty($_FILES['app_logo']['name']) && $_FILES['app_logo']['error'] === UPLOAD_ERR_OK) {
            $uploadedLogo = $this->handleFileUpload($_FILES['app_logo'], 'logo');
            if ($uploadedLogo) {
                $logoPath = $uploadedLogo;
            }
        }

        // 4. Handling Upload Favicon
        $faviconPath = $currentSettings['general']['app_favicon'] ?? 'uploads/settings/favicon.ico';
        if (!empty($_FILES['app_favicon']['name']) && $_FILES['app_favicon']['error'] === UPLOAD_ERR_OK) {
            $uploadedFavicon = $this->handleFileUpload($_FILES['app_favicon'], 'favicon');
            if ($uploadedFavicon) {
                $faviconPath = $uploadedFavicon;
            }
        }

        // 5. Susun Array Settings Baru
        $newSettings = [
            'general' => [
                'app_name'        => $appName,
                'app_description' => $appDescription,
                'app_logo'        => $logoPath,
                'app_favicon'     => $faviconPath,
            ],
            'learning' => [
                'default_level_id' => $defaultLevelId,
            ],
            'system' => [
                'maintenance_mode' => $maintenance,
                'app_version'      => defined('APP_VERSION') ? APP_VERSION : '1.0.0',
                'php_version'      => PHP_VERSION,
                'environment'      => $currentSettings['system']['environment'] ?? 'Development',
            ]
        ];

        // 6. Tulis Kembali ke File Configuration PHP
        $fileContent = "<?php\n\n/**\n * Application Runtime Settings - EMU Japan\n * Auto-generated on " . date('Y-m-d H:i:s') . "\n */\n\nreturn " . var_export($newSettings, true) . ";\n";

        // Pastikan folder /config/ ada sebelum menulis file
        $configDir = dirname($this->configFilePath);
        if (!is_dir($configDir)) {
            mkdir($configDir, 0755, true);
        }

        if (file_put_contents($this->configFilePath, $fileContent, LOCK_EX) !== false) {
            $_SESSION['flash_success'] = 'Pengaturan berhasil diperbarui.';
        } else {
            $_SESSION['flash_error'] = 'Gagal menyimpan pengaturan ke file konfigurasi.';
        }

        $this->redirect('admin/settings');
    }

    /**
     * Helper Upload File Logo & Favicon
     */
    private function handleFileUpload(array $file, string $prefix): ?string
    {
        $targetDir = ROOT_PATH . '/public/uploads/settings/';
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed   = ['png', 'jpg', 'jpeg', 'svg', 'ico', 'webp'];

        if (!in_array($extension, $allowed)) {
            return null;
        }

        $fileName   = $prefix . '_' . time() . '.' . $extension;
        $targetPath = $targetDir . $fileName;

        if (move_uploaded_file($file['tmp_name'], $targetPath)) {
            return 'uploads/settings/' . $fileName;
        }

        return null;
    }
}