<?php

namespace App\Controllers;

use Core\Controller;
use App\Models\HowToModel;
use App\Models\LearningProgressModel;

/**
 * ============================================================
 * EMU Japan Web
 * File         : app/Controllers/HowToController.php
 * Deskripsi    : Controller untuk Panduan Praktis (How To)
 * ============================================================
 */
class HowToController extends Controller
{
    private HowToModel $howToModel;
    private LearningProgressModel $progressModel;

    public function __construct()
    {
        if (method_exists(parent::class, '__construct')) {
            parent::__construct();
        }

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $this->howToModel    = new HowToModel();
        $this->progressModel = new LearningProgressModel();
    }

    /**
     * Helper untuk mengambil User ID dari session
     */
    private function getUserId(): ?int
    {
        return $_SESSION['user_id']
            ?? $_SESSION['user']['id']
            ?? null;
    }

    /**
     * Helper Deteksi Request AJAX
     */
    private function isAjaxRequest(): bool
    {
        return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
               strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }

    /**
     * 1. Halaman Index Listing Panduan (/how-to)
     */
    public function index(): void
    {
        $userId  = $this->getUserId();
        $keyword = trim($_GET['q'] ?? '');

        if ($keyword !== '') {
            $items = $this->howToModel->search($keyword, $userId);
        } else {
            $items = $this->howToModel->getPublished($userId);
        }

        $progress   = $this->howToModel->getOverallProgress($userId);
        $totalItems = $progress['total'];
        $pageTitle  = 'Panduan Praktis (How To) - EMU Japan';

        $v = time();
        $this->addStyle("css/pages/how-to/how-to.css?v={$v}");
        $this->addScript("js/pages/how-to/how-to.js?v={$v}");

        $this->render('how-to/index', [
            'pageTitle'         => $pageTitle,
            'items'             => $items,
            'keyword'           => $keyword,
            'totalItems'        => $totalItems,
            'completedCount'    => $progress['completed'],
            'progressPercent'   => $progress['progress'],
            'userId'            => $userId,
            'isLoggedIn'        => ($userId !== null)
        ]);
    }

    /**
     * 2. Halaman Detail Artikel Panduan (/how-to/{slug})
     */
    public function detail(string $slug): void
    {
        $userId = $this->getUserId();
        $item   = $this->howToModel->getBySlug($slug, $userId);

        if (!$item) {
            $this->redirect(BASE_URL . '/how-to');
            return;
        }

        $adjacent     = $this->howToModel->getAdjacent((int)($item['sort_order'] ?? 0));
        $previous     = $adjacent['previous'];
        $next         = $adjacent['next'];
        $sidebarItems = $this->howToModel->getSidebar($userId);

        $pageTitle = $item['title'] . ' - EMU Japan';

        $v = time();
        $this->addStyle("css/pages/how-to/how-to.css?v={$v}");
        $this->addScript("js/pages/how-to/how-to.js?v={$v}");

        $this->render('how-to/detail', [
            'pageTitle'    => $pageTitle,
            'item'         => $item,
            'previous'     => $previous,
            'next'         => $next,
            'sidebarItems' => $sidebarItems,
            'isCompleted'  => !empty($item['is_completed']),
            'userId'       => $userId,
            'isLoggedIn'   => ($userId !== null)
        ]);
    }

    /**
     * 3. Endpoint POST / AJAX: Toggle Status Belajar Panduan (/how-to/{id}/toggle-complete) - Hosting Safe
     */
    public function toggleComplete($id): void
    {
        // 1. Bersihkan output buffer agar tidak ada spasi/warning hosting yang mengotori JSON
        if (function_exists('ob_get_length') && ob_get_length()) {
            @ob_clean();
        }

        $userId = $this->getUserId();

        if (!$userId) {
            if ($this->isAjaxRequest()) {
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode([
                    'success' => false,
                    'message' => 'Silakan login terlebih dahulu untuk menyimpan progres belajar.'
                ]);
                http_response_code(401);
                exit;
            }

            $this->redirect(BASE_URL . '/login');
            return;
        }

        $itemId = (int)$id;

        // Jika $id berupa slug, cari ID item-nya terlebih dahulu
        if ($itemId <= 0 && is_string($id)) {
            $item = $this->howToModel->getBySlug($id, $userId);
            $itemId = (int)($item['id'] ?? 0);
        }

        if ($itemId <= 0) {
            if ($this->isAjaxRequest()) {
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode([
                    'success' => false,
                    'message' => 'ID panduan tidak valid.'
                ]);
                http_response_code(400);
                exit;
            }

            $this->redirect(BASE_URL . '/how-to');
            return;
        }

        try {
            // Toggle progres di user_learning_progress
            $isLearned = $this->progressModel->saveProgress(
                $userId,
                'how_to',
                $itemId,
                'how_to'
            );

            // Ambil statistik progres panduan terbaru
            $stats = $this->howToModel->getOverallProgress($userId);

            if ($this->isAjaxRequest()) {
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode([
                    'success'   => true,
                    'isLearned' => (bool)$isLearned,
                    'message'   => $isLearned
                        ? 'Panduan ditandai telah dipelajari.'
                        : 'Tanda dipelajari dibatalkan.',
                    'stats'     => [
                        'total'     => (int)($stats['total'] ?? 0),
                        'completed' => (int)($stats['completed'] ?? 0),
                        'progress'  => (int)($stats['progress'] ?? 0)
                    ]
                ]);
                exit;
            }

            $referer = $_SERVER['HTTP_REFERER'] ?? (BASE_URL . '/how-to');
            $this->redirect($referer);

        } catch (\Throwable $e) {
            error_log('[HowToController::toggleComplete] Error: ' . $e->getMessage());

            if ($this->isAjaxRequest()) {
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode([
                    'success' => false,
                    'message' => 'Gagal menyimpan progres panduan: ' . $e->getMessage()
                ]);
                http_response_code(500);
                exit;
            }

            $this->redirect($_SERVER['HTTP_REFERER'] ?? (BASE_URL . '/how-to'));
        }
    }
}