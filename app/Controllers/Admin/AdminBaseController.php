<?php

namespace App\Controllers\Admin;

use Core\Controller;

/**
 * Base Controller khusus untuk semua Controller Admin
 */
abstract class AdminBaseController extends Controller
{
    public function __construct()
    {
        // HAPUS: parent::__construct(); -> Core\Controller tidak punya constructor

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // 1. Cek Login
        if (!isset($_SESSION['user_id'])) {
            redirect('login');
            exit;
        }

        // 2. Cek Role Admin
        if (($_SESSION['role'] ?? '') !== 'admin') {
            redirect('dashboard');
            exit;
        }

        // Auto-inject CSS utama admin
        $this->addStyle('css/admin/admin.css');
    }

    /**
     * Helper render view khusus Admin
     */
    protected function renderAdmin(string $viewPath, array $data = []): void
    {
        // Teruskan $styles dan $scripts dari Core\Controller ke array $data
        $data['styles']  = $this->styles;
        $data['scripts'] = $this->scripts;

        extract($data);

        $cleanPath = ltrim($viewPath, '/');
        if (!str_starts_with($cleanPath, 'admin/')) {
            $cleanPath = 'admin/' . $cleanPath;
        }

        $templateFile = ROOT_PATH . '/app/Views/' . $cleanPath . '.php';

        // Panggil layout wrapper admin
        require_once ROOT_PATH . '/app/Views/admin/layouts/admin-app.php';
    }
}