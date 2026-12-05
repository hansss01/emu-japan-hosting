<?php

namespace App\Controllers\Admin;

use App\Models\Admin\ArticlesModel;
use App\Constants\ContentStatus;
use App\Services\SortOrderService;

/**
 * Articles Controller - EMU Japan
 * File: app/Controllers/Admin/ArticlesController.php
 */
class ArticlesController extends AdminBaseController
{
    private ArticlesModel $articlesModel;
    private SortOrderService $sortOrderService;

    public function __construct()
    {
        parent::__construct();
        $this->articlesModel    = new ArticlesModel();
        $this->sortOrderService = new SortOrderService();
    }

    /**
     * Halaman Utama Artikel & Berita
     */
    public function index(): void
    {
        $search  = trim($_GET['search'] ?? '');
        $status  = isset($_GET['status']) && $_GET['status'] !== '' ? (int) $_GET['status'] : null;
        $levelId = isset($_GET['level_id']) && $_GET['level_id'] !== '' ? (int) $_GET['level_id'] : null;
        $page    = isset($_GET['page']) ? max(1, (int) $_GET['page']) : 1;
        $perPage = 10;

        $v = time();
        $this->addStyle("css/admin/admin-core.css?v={$v}");
        $this->addStyle("css/admin/admin-layout.css?v={$v}");
        $this->addStyle("css/admin/admin-header.css?v={$v}");
        $this->addStyle("css/admin/admin-sidebar.css?v={$v}");
        $this->addStyle("css/admin/admin-components.css?v={$v}");

        $this->addScript("js/admin/admin.js?v={$v}");
        $this->addScript("js/admin/admin-sidebar.js?v={$v}");
        $this->addScript("js/admin/articles.js?v={$v}");

        $filters = [
            'search'   => $search,
            'status'   => $status,
            'level_id' => $levelId,
            'sort'     => strtolower($_GET['sort'] ?? 'asc'),
        ];

        $paginatedData = $this->articlesModel->getArticlesPaginated($filters, $page, $perPage);

        // Lampirkan data konten 4 versi untuk Modal View Instan
        if (!empty($paginatedData['data'])) {
            foreach ($paginatedData['data'] as &$art) {
                $art['contents'] = $this->articlesModel->getContentsByArticleId((int) $art['id']);
            }
            unset($art);
        }

        // Request via AJAX / Fetch Filter tanpa Reload
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
            header('Content-Type: application/json');

            $items     = $paginatedData['data'];
            $viewsPath = dirname(__DIR__, 2) . '/Views/admin/articles/';

            ob_start();
            include $viewsPath . 'table.php';
            $tableHtml = ob_get_clean();

            ob_start();
            $pagination = [
                'total_rows'   => $paginatedData['total_rows'],
                'current_page' => $paginatedData['current_page'],
                'per_page'     => $paginatedData['per_page'],
                'total_pages'  => $paginatedData['total_pages'],
            ];
            include $viewsPath . 'pagination.php';
            $paginationHtml = ob_get_clean();

            echo json_encode([
                'table'      => $tableHtml,
                'pagination' => $paginationHtml,
                'total_rows' => $paginatedData['total_rows']
            ]);
            exit;
        }

        $data = [
            'pageTitle'  => 'Kelola Artikel & Berita - EMU Japan',
            'activeMenu' => 'articles',
            'kpi'        => $this->articlesModel->getKpiStats(),
            'levels'     => $this->articlesModel->getAllLevels(),
            'items'      => $paginatedData['data'],
            'pagination' => [
                'total_rows'   => $paginatedData['total_rows'],
                'current_page' => $paginatedData['current_page'],
                'per_page'     => $paginatedData['per_page'],
                'total_pages'  => $paginatedData['total_pages'],
            ],
            'filters'    => $filters,
        ];

        $this->renderAdmin('articles/index', $data);
    }

    /**
     * Form Tambah Artikel Baru
     */
    public function create(): void
    {
        $v = time();
        $this->addStyle("css/admin/admin-core.css?v={$v}");
        $this->addScript("js/admin/admin.js?v={$v}");
        $this->addScript("js/admin/articles.js?v={$v}");

        $scopeItems = $this->articlesModel->getArticlesInScope();
        $levels     = $this->articlesModel->getAllLevels();

        $data = [
            'pageTitle'  => 'Tambah Artikel Baru - EMU Japan',
            'activeMenu' => 'articles',
            'item'       => null,
            'isEdit'     => false,
            'levels'     => $levels,
            'scopeItems' => $scopeItems
        ];

        $this->renderAdmin('articles/form', $data);
    }

    /**
     * Simpan Artikel Baru
     */
    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('admin/articles/create');
            return;
        }

        $title       = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $levelId     = !empty($_POST['level_id']) ? (int) $_POST['level_id'] : null;
        $targetOrder = !empty($_POST['sort_order']) ? (int) $_POST['sort_order'] : null;
        $status      = isset($_POST['status']) && $_POST['status'] !== '' ? (int) $_POST['status'] : ContentStatus::PUBLISHED;

        $contentsRaw = $_POST['contents'] ?? [];

        if (empty($title)) {
            $_SESSION['flash_error'] = 'Judul utama artikel wajib diisi.';
            $_SESSION['old_input']   = $_POST;
            $this->redirect('admin/articles/create');
            return;
        }

        $slug      = $this->slugify($title);
        $nextOrder = $this->sortOrderService->getNextSortOrder('articles');

        $postData = [
            'slug'        => $slug,
            'level_id'    => $levelId,
            'title'       => $title,
            'description' => $description,
            'sort_order'  => $nextOrder,
            'status'      => $status,
        ];

        $newArticleId = $this->articlesModel->createArticle($postData);

        if ($newArticleId) {
            if ($targetOrder !== null && $targetOrder !== $nextOrder) {
                $this->sortOrderService->move('articles', $newArticleId, $targetOrder);
            }

            // Sync 4 Versi Konten
            $this->articlesModel->syncContents($newArticleId, $contentsRaw);

            $_SESSION['flash_success'] = 'Artikel baru berhasil ditambahkan.';
            $this->redirect('admin/articles');
        } else {
            $_SESSION['flash_error'] = 'Gagal menyimpan artikel.';
            $_SESSION['old_input']   = $_POST;
            $this->redirect('admin/articles/create');
        }
    }

    /**
     * Form Edit Artikel
     */
    public function edit(int $id): void
    {
        $item = $this->articlesModel->getArticleById($id);
        if (!$item) {
            $_SESSION['flash_error'] = 'Artikel tidak ditemukan.';
            $this->redirect('admin/articles');
            return;
        }

        $v = time();
        $this->addStyle("css/admin/admin-core.css?v={$v}");
        $this->addScript("js/admin/admin.js?v={$v}");
        $this->addScript("js/admin/articles.js?v={$v}");

        $scopeItems = $this->articlesModel->getArticlesInScope();
        $levels     = $this->articlesModel->getAllLevels();

        $data = [
            'pageTitle'  => 'Edit Artikel: ' . htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8') . ' - EMU Japan',
            'activeMenu' => 'articles',
            'item'       => $item,
            'isEdit'     => true,
            'levels'     => $levels,
            'scopeItems' => $scopeItems
        ];

        $this->renderAdmin('articles/form', $data);
    }

    /**
     * Update Artikel
     */
    public function update(int $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect("admin/articles/{$id}/edit");
            return;
        }

        $item = $this->articlesModel->getArticleById($id);
        if (!$item) {
            $_SESSION['flash_error'] = 'Artikel tidak ditemukan.';
            $this->redirect('admin/articles');
            return;
        }

        $title       = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $levelId     = !empty($_POST['level_id']) ? (int) $_POST['level_id'] : null;
        $targetOrder = (int) ($_POST['sort_order'] ?? $item['sort_order']);
        $status      = isset($_POST['status']) && $_POST['status'] !== '' ? (int) $_POST['status'] : ContentStatus::PUBLISHED;

        $contentsRaw = $_POST['contents'] ?? [];

        if (empty($title)) {
            $_SESSION['flash_error'] = 'Judul utama artikel wajib diisi.';
            $_SESSION['old_input']   = $_POST;
            $this->redirect("admin/articles/{$id}/edit");
            return;
        }

        $slug = $this->slugify($title);

        $postData = [
            'slug'        => $slug,
            'level_id'    => $levelId,
            'title'       => $title,
            'description' => $description,
            'status'      => $status,
        ];

        if ($this->articlesModel->updateArticle($id, $postData)) {
            $oldOrder = (int) $item['sort_order'];

            if ($targetOrder !== $oldOrder) {
                $this->sortOrderService->move('articles', $id, $targetOrder);
            }

            // Sync 4 Versi Konten
            $this->articlesModel->syncContents($id, $contentsRaw);

            $_SESSION['flash_success'] = 'Artikel berhasil diperbarui.';
            $this->redirect('admin/articles');
        } else {
            $_SESSION['flash_error'] = 'Gagal memperbarui artikel.';
            $_SESSION['old_input']   = $_POST;
            $this->redirect("admin/articles/{$id}/edit");
        }
    }

    /**
     * Hapus Artikel
     */
    public function delete(int $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('admin/articles');
            return;
        }

        $item = $this->articlesModel->getArticleById($id);
        if (!$item) {
            $_SESSION['flash_error'] = 'Artikel tidak ditemukan.';
            $this->redirect('admin/articles');
            return;
        }

        if ($this->sortOrderService->removeAndReorder('articles', $id)) {
            $_SESSION['flash_success'] = 'Artikel berhasil dihapus.';
        } else {
            $_SESSION['flash_error'] = 'Gagal menghapus artikel.';
        }

        $this->redirect('admin/articles');
    }

    /**
     * API Scope Items Realtime (Form Sort Order Live Preview)
     */
    public function getScopeItemsApi(): void
    {
        header('Content-Type: application/json');

        $items = $this->articlesModel->getArticlesInScope();

        echo json_encode(['items' => $items]);
        exit;
    }

    /**
     * Helper Slug Generator
     */
    private function slugify(string $text): string
    {
        $text = preg_replace('~[^\pL\d]+~u', '-', $text);
        $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
        $text = preg_replace('~[^-\w]+~', '', $text);
        $text = trim($text, '-');
        $text = preg_replace('~-+~', '-', $text);
        $text = strtolower($text);

        return empty($text) ? 'n-a' : $text;
    }
}