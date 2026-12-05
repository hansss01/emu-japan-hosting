<?php

namespace App\Controllers;

use Core\Controller;
use App\Models\MaterialModel;
use App\Models\MaterialCategoryModel;
use App\Models\LearningProgressModel;
use App\Services\AchievementService;
use Core\Router;

class MaterialController extends Controller
{
    private MaterialCategoryModel $category;
    private MaterialModel $material;
    private LearningProgressModel $progress;

    public function __construct()
    {
        $this->category = model('MaterialCategoryModel');
        $this->material = model('MaterialModel');
        $this->progress = model('LearningProgressModel');
    }

    /**
     * Helper Ambil User ID dari Session
     */
    private function getUserId(): ?int
    {
        return $_SESSION['user_id'] 
            ?? $_SESSION['user']['id'] 
            ?? null;
    }

    /**
     * Daftar Materi: GET /materials
     */
    public function index(): void
    {
        $userId = $this->getUserId();

        // 1. Ambil Parameter Filter dari Query String (HTTP GET)
        $selectedStatus = isset($_GET['status']) ? trim((string)$_GET['status']) : 'all';
        $selectedLevel  = isset($_GET['level']) ? strtoupper(trim((string)$_GET['level'])) : '';

        // 2. Ambil Master Data Category & Overall Progress
        $rawCategories = $this->category->getWithMaterials($userId);
        $overall       = $this->material->getOverallProgress($userId);

        // 3. Ekstrak Daftar Level JLPT untuk Dropdown Filter
        $levelOrder = ['N5' => 1, 'N4' => 2, 'N3' => 3, 'N2' => 4, 'N1' => 5];
        $detectedLevels = [];

        foreach ($rawCategories as $cat) {
            $mats = $cat['materials'] ?? [];
            foreach ($mats as $m) {
                $lvl = '';
                if (!empty($m['level_code'])) {
                    $lvl = strtoupper(trim($m['level_code']));
                } elseif (!empty($m['level_name'])) {
                    $lvl = strtoupper(trim($m['level_name']));
                } elseif (!empty($m['level_id'])) {
                    $lvl = 'N' . (int)$m['level_id'];
                }
                $lvl = trim(str_replace('JLPT', '', $lvl));

                if (!empty($lvl) && isset($levelOrder[$lvl])) {
                    $detectedLevels[$lvl] = [
                        'id'   => $lvl,
                        'code' => $lvl,
                        'name' => 'JLPT ' . $lvl,
                        'rank' => $levelOrder[$lvl]
                    ];
                }
            }
        }

        uasort($detectedLevels, fn($a, $b) => $a['rank'] <=> $b['rank']);
        $levels = array_values($detectedLevels);

        // 4. Filter Kategori & Materi Server-Side
        $categories = [];
        foreach ($rawCategories as $cat) {
            $materials = array_filter($cat['materials'] ?? [], function($m) {
                return isset($m['status']) && (int)$m['status'] === 1;
            });

            // Filter berdasarkan Level (jika dipilih)
            if (!empty($selectedLevel) && $selectedLevel !== 'ALL') {
                $materials = array_filter($materials, function($m) use ($selectedLevel) {
                    $matLvl = '';
                    if (!empty($m['level_code'])) {
                        $matLvl = strtoupper(trim($m['level_code']));
                    } elseif (!empty($m['level_name'])) {
                        $matLvl = strtoupper(trim($m['level_name']));
                    } elseif (!empty($m['level_id'])) {
                        $matLvl = 'N' . (int)$m['level_id'];
                    }
                    $matLvl = trim(str_replace('JLPT', '', $matLvl));
                    return $matLvl === $selectedLevel;
                });
            }

            // Filter berdasarkan Status Belajar (jika dipilih)
            if ($selectedStatus === 'completed') {
                $materials = array_filter($materials, function($m) {
                    return !empty($m['is_completed']) || !empty($m['completed']);
                });
            } elseif ($selectedStatus === 'uncompleted') {
                $materials = array_filter($materials, function($m) {
                    return empty($m['is_completed']) && empty($m['completed']);
                });
            }

            // Simpan kembali data materi yang sudah difilter
            $cat['materials'] = array_values($materials);

            // Tampilkan kategori jika masih memiliki materi atau jika filter status adalah 'all'
            if (!empty($cat['materials']) || ($selectedStatus === 'all' && empty($selectedLevel))) {
                $categories[] = $cat;
            }
        }

        $pageTitle = 'Materi Pembelajaran - EMU Japan';

        // Asset Management untuk Halaman Index List
        $this->addStyle('css/pages/materials/hero.css');
        $this->addStyle('css/pages/materials/category-card.css');
        $this->addStyle('css/pages/materials/material-item.css');
        $this->addStyle('css/pages/materials/materials.css');
        $this->addScript('js/pages/materials/material.js');

        $this->render(
            'materials/index', 
            compact(
                'pageTitle', 
                'categories', 
                'overall', 
                'selectedStatus', 
                'selectedLevel', 
                'levels'
            )
        );
    }

    /**
     * Detail Kategori / Modul Pembelajaran: GET /materials/category/{slug}
     */
    public function category(string $slug): void
    {
        $userId     = $this->getUserId();
        $isLoggedIn = $userId !== null;

        // Ambil data kategori berdasarkan slug
        $categoryData = $this->category->findBySlug($slug);

        if (!$categoryData) {
            Router::error404();
            return;
        }

        $categoryId = (int) $categoryData['id'];

        // Ambil materi publikasi di bawah kategori ini
        $publishedMaterials = $this->material->getByCategory($categoryId);

        // Inject status progres penyelesaian user
        $completedCount = 0;
        foreach ($publishedMaterials as &$mat) {
            $isDone = $isLoggedIn 
                ? $this->material->isCompleted($userId, (int) $mat['id']) 
                : false;
            $mat['is_completed'] = $isDone;
            if ($isDone) {
                $completedCount++;
            }
        }
        unset($mat);

        $totalCount = count($publishedMaterials);
        $pageTitle  = ($categoryData['name'] ?? 'Modul') . ' - EMU Japan';

        // Asset Management untuk Halaman Kategori
        $this->addStyle('css/pages/materials/category-card.css');
        $this->addStyle('css/pages/materials/material-item.css');
        $this->addStyle('css/pages/materials/materials.css');
        $this->addScript('js/pages/materials/material.js');

        $this->render(
            'materials/category',
            [
                'pageTitle'          => $pageTitle,
                'category'           => $categoryData,
                'publishedMaterials' => $publishedMaterials,
                'completedCount'     => $completedCount,
                'totalCount'         => $totalCount,
                'isLoggedIn'         => $isLoggedIn
            ]
        );
    }

    /**
     * Detail Materi: GET /materials/{slug}
     */
    public function show(string $slug): void
    {
        $userId     = $this->getUserId();
        $isLoggedIn = $userId !== null;

        $material = $this->material->findBySlug($slug);

        if (!$material) {
            $material = $this->material->getBySlugOrId($slug, $userId);
        }

        if (!$material) {
            Router::error404();
            return;
        }

        // Tangani progress baca & status selesai materi aktif
        $isCompleted = false;
        if ($isLoggedIn) {
            if (method_exists($this->progress, 'markAsRead')) {
                $this->progress->markAsRead($userId, 'material', (int) $material['id'], 'grammar');
            }
            $isCompleted = $this->material->isCompleted($userId, (int) $material['id']);
        }

        // Navigasi & Sidebar Materi Sejenis
        $previous = $this->material->getPrevious((int) $material['category_id'], (int) $material['sort_order']);
        $next     = $this->material->getNext((int) $material['category_id'], (int) $material['sort_order']);

        $allMaterials = $this->material->getByCategory((int) $material['category_id']);
        $currentIndex = 0;

        foreach ($allMaterials as $index => $item) {
            if ((int) $item['id'] === (int) $material['id']) {
                $currentIndex = $index;
                break;
            }
        }

        // Ambil potongan list materi untuk sidebar (Maksimal 14 materi terdekat)
        $sidebarMaterials = array_slice($allMaterials, max(0, $currentIndex - 3), 14);

        foreach ($sidebarMaterials as &$sideItem) {
            $sideItem['is_completed'] = $isLoggedIn 
                ? $this->material->isCompleted($userId, (int)$sideItem['id']) 
                : false;
        }
        unset($sideItem);

        $pageTitle = $material['title'] . ' - EMU Japan';

        $this->addStyle('css/pages/materials/show.css');
        $this->addScript('js/pages/materials/show.js');

        $this->render(
            'materials/show',
            compact('pageTitle', 'material', 'previous', 'next', 'isCompleted', 'sidebarMaterials', 'isLoggedIn')
        );
    }

    /**
     * Toggle Progress Selesai / Batal: POST /materials/{slug}/complete
     */
    public function complete(string $slugOrId): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $userId = $this->getUserId();

        $requestedWith = strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '');
        $acceptHeader   = strtolower($_SERVER['HTTP_ACCEPT'] ?? '');
        $contentType    = strtolower($_SERVER['CONTENT_TYPE'] ?? '');
        
        $isAjax = ($requestedWith === 'xmlhttprequest') || 
                  (strpos($acceptHeader, 'application/json') !== false) || 
                  (strpos($contentType, 'application/json') !== false);

        if ($isAjax && ob_get_length()) {
            ob_clean();
        }

        if (!$userId) {
            if ($isAjax) {
                $this->sendJson(['success' => false, 'message' => 'Silakan login terlebih dahulu.'], 401);
                return;
            }
            $_SESSION['flash_error'] = 'Silakan login terlebih dahulu untuk menyimpan progress.';
            $this->redirect(url('login'));
            return;
        }

        $material = $this->material->getBySlugOrId($slugOrId, $userId);

        if (!$material) {
            if ($isAjax) {
                $this->sendJson(['success' => false, 'message' => 'Materi tidak ditemukan.'], 404);
                return;
            }
            Router::error404();
            return;
        }

        $materialId = (int)$material['id'];

        try {
            $isNowCompleted = $this->progress->toggleComplete($userId, 'material', $materialId, 'grammar');

            $achievements = [];
            if (class_exists('App\Services\AchievementService')) {
                $achievementService = new AchievementService();
                $achResponse = $achievementService->checkAndProcessProgress($userId);
                $achievements = $achResponse['achievements'] ?? [];
            }

            if ($isAjax) {
                $this->sendJson([
                    'success'      => true,
                    'is_completed' => $isNowCompleted,
                    'achievements' => $achievements,
                    'message'      => $isNowCompleted ? 'Materi ditandai selesai.' : 'Status selesai dibatalkan.'
                ]);
                return;
            }

            $_SESSION['flash_success'] = $isNowCompleted ? 'Selamat! Materi telah kamu selesaikan.' : 'Status materi diperbarui.';
            $this->redirect(url('materials/' . ($material['slug'] ?? $material['id'])));

        } catch (\Throwable $e) {
            if ($isAjax) {
                $this->sendJson([
                    'success' => false, 
                    'message' => 'Gagal menyimpan progres: ' . $e->getMessage(), 
                    'error'   => $e->getMessage()
                ], 500);
                return;
            }
            
            $_SESSION['flash_error'] = 'Terjadi kesalahan saat menyimpan progress.';
            $this->redirect(url('materials/' . ($material['slug'] ?? $material['id'])));
        }
    }

    private function sendJson(array $data, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }
}