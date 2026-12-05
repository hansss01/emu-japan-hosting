<?php

namespace App\Controllers\Admin;

use App\Models\Admin\DictionaryModel;
use App\Constants\ContentStatus;
use App\Services\SortOrderService;

/**
 * Dictionary Controller - EMU Japan
 * File: app/Controllers/Admin/DictionaryController.php
 */
class DictionaryController extends AdminBaseController
{
    private DictionaryModel $dictionaryModel;
    private SortOrderService $sortOrderService;

    public function __construct()
    {
        parent::__construct();
        $this->dictionaryModel  = new DictionaryModel();
        $this->sortOrderService = new SortOrderService();
    }

    /**
     * Halaman Utama Kamus Kosakata
     */
    public function index(): void
    {
        $search     = trim($_GET['search'] ?? '');
        $categoryId = isset($_GET['category_id']) && $_GET['category_id'] !== '' ? (int) $_GET['category_id'] : null;
        $levelId    = isset($_GET['level_id']) && $_GET['level_id'] !== '' ? (int) $_GET['level_id'] : null;
        $status     = isset($_GET['status']) && $_GET['status'] !== '' ? (int) $_GET['status'] : null;
        $page       = isset($_GET['page']) ? max(1, (int) $_GET['page']) : 1;
        $perPage    = 10;

        $v = time();
        $this->addStyle("css/admin/admin-core.css?v={$v}");
        $this->addStyle("css/admin/admin-layout.css?v={$v}");
        $this->addStyle("css/admin/admin-header.css?v={$v}");
        $this->addStyle("css/admin/admin-sidebar.css?v={$v}");
        $this->addStyle("css/admin/admin-components.css?v={$v}");

        $this->addScript("js/admin/admin.js?v={$v}");
        $this->addScript("js/admin/admin-sidebar.js?v={$v}");
        $this->addScript("js/admin/dictionary.js?v={$v}");

        $filters = [
            'search'      => $search,
            'category_id' => $categoryId,
            'level_id'    => $levelId,
            'status'      => $status,
            'sort'        => strtolower($_GET['sort'] ?? 'asc'),
        ];

        $paginatedData = $this->dictionaryModel->getWordsPaginated($filters, $page, $perPage);

       // Jika request via AJAX / Fetch (Filter tanpa reload)
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
            header('Content-Type: application/json');

            $words     = $paginatedData['data'];
            // Disesuaikan langsung ke folder dictionary (tanpa subfolder partials)
            $viewsPath = dirname(__DIR__, 2) . '/Views/admin/dictionary/';

            // Render Table Partial
            ob_start();
            include $viewsPath . 'table.php';
            $tableHtml = ob_get_clean();

            // Render Pagination Partial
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
            'pageTitle'  => 'Kelola Kamus Kosakata - EMU Japan',
            'activeMenu' => 'dictionary',
            'kpi'        => $this->dictionaryModel->getKpiStats(),
            'words'      => $paginatedData['data'],
            'categories' => $this->dictionaryModel->getAllCategories(),
            'levels'     => $this->dictionaryModel->getAllLevels(),
            'pagination' => [
                'total_rows'   => $paginatedData['total_rows'],
                'current_page' => $paginatedData['current_page'],
                'per_page'     => $paginatedData['per_page'],
                'total_pages'  => $paginatedData['total_pages'],
            ],
            'filters'    => $filters,
        ];

        $this->renderAdmin('dictionary/index', $data);
    }

    /**
     * Form Tambah Kosakata
     */
    public function create(): void
    {
        $v = time();
        $this->addStyle("css/admin/admin-core.css?v={$v}");
        $this->addScript("js/admin/admin.js?v={$v}");
        $this->addScript("js/admin/dictionary.js?v={$v}");

        $data = [
            'pageTitle'  => 'Tambah Kosakata Baru - EMU Japan',
            'activeMenu' => 'dictionary',
            'categories' => $this->dictionaryModel->getAllCategories(),
            'levels'     => $this->dictionaryModel->getAllLevels(),
            'word'       => null,
            'isEdit'     => false,
            'scopeWords' => []
        ];

        $this->renderAdmin('dictionary/form', $data);
    }

    /**
     * Simpan Kosakata Baru
     */
    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('admin/dictionary/create');
            return;
        }

        $japanese    = trim($_POST['japanese'] ?? '');
        $kana        = trim($_POST['kana'] ?? '');
        $romaji      = trim($_POST['romaji'] ?? '');
        $meaning     = trim($_POST['meaning'] ?? '');
        $categoryId  = !empty($_POST['category_id']) ? (int) $_POST['category_id'] : null;
        $levelId     = !empty($_POST['level_id']) ? (int) $_POST['level_id'] : null;
        $targetOrder = !empty($_POST['sort_order']) ? (int) $_POST['sort_order'] : null;
        $status      = isset($_POST['status']) && $_POST['status'] !== '' ? (int) $_POST['status'] : ContentStatus::PUBLISHED;

        if (empty($japanese) || empty($meaning) || empty($categoryId) || empty($levelId)) {
            $_SESSION['flash_error'] = 'Huruf Jepang, Arti, Kategori, dan Level JLPT wajib diisi.';
            $_SESSION['old_input']   = $_POST;
            $this->redirect('admin/dictionary/create');
            return;
        }

        $nextOrder = $this->sortOrderService->getNextSortOrder('dictionary', [
            'category_id' => $categoryId
        ]);

        $postData = [
            'category_id' => $categoryId,
            'level_id'    => $levelId,
            'japanese'    => $japanese,
            'kana'        => $kana,
            'romaji'      => $romaji,
            'meaning'     => $meaning,
            'sort_order'  => $nextOrder,
            'status'      => $status,
        ];

        $newWordId = $this->dictionaryModel->createWord($postData);

        if ($newWordId) {
            if ($targetOrder !== null && $targetOrder !== $nextOrder) {
                $this->sortOrderService->move('dictionary', $newWordId, $targetOrder, [
                    'category_id' => $categoryId
                ]);
            }

            $_SESSION['flash_success'] = 'Kosakata baru berhasil ditambahkan.';
            $this->redirect('admin/dictionary');
        } else {
            $_SESSION['flash_error'] = 'Gagal menyimpan kosakata.';
            $_SESSION['old_input']   = $_POST;
            $this->redirect('admin/dictionary/create');
        }
    }

    /**
     * Form Edit Kosakata
     */
    public function edit(int $id): void
    {
        $word = $this->dictionaryModel->getWordById($id);
        if (!$word) {
            $_SESSION['flash_error'] = 'Kosakata tidak ditemukan.';
            $this->redirect('admin/dictionary');
            return;
        }

        $v = time();
        $this->addStyle("css/admin/admin-core.css?v={$v}");
        $this->addScript("js/admin/admin.js?v={$v}");
        $this->addScript("js/admin/dictionary.js?v={$v}");

        $categoryId = (int) $word['category_id'];
        $scopeWords  = $this->dictionaryModel->getWordsInScope($categoryId);

        $data = [
            'pageTitle'  => 'Edit Kosakata: ' . htmlspecialchars($word['japanese'], ENT_QUOTES, 'UTF-8') . ' - EMU Japan',
            'activeMenu' => 'dictionary',
            'word'       => $word,
            'categories' => $this->dictionaryModel->getAllCategories(),
            'levels'     => $this->dictionaryModel->getAllLevels(),
            'isEdit'     => true,
            'scopeWords' => $scopeWords
        ];

        $this->renderAdmin('dictionary/form', $data);
    }

    /**
     * Update Kosakata
     */
    public function update(int $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect("admin/dictionary/{$id}/edit");
            return;
        }

        $word = $this->dictionaryModel->getWordById($id);
        if (!$word) {
            $_SESSION['flash_error'] = 'Kosakata tidak ditemukan.';
            $this->redirect('admin/dictionary');
            return;
        }

        $japanese    = trim($_POST['japanese'] ?? '');
        $kana        = trim($_POST['kana'] ?? '');
        $romaji      = trim($_POST['romaji'] ?? '');
        $meaning     = trim($_POST['meaning'] ?? '');
        $categoryId  = !empty($_POST['category_id']) ? (int) $_POST['category_id'] : null;
        $levelId     = !empty($_POST['level_id']) ? (int) $_POST['level_id'] : null;
        $targetOrder = (int) ($_POST['sort_order'] ?? $word['sort_order']);
        $status      = isset($_POST['status']) && $_POST['status'] !== '' ? (int) $_POST['status'] : ContentStatus::PUBLISHED;

        if (empty($japanese) || empty($meaning) || empty($categoryId) || empty($levelId)) {
            $_SESSION['flash_error'] = 'Huruf Jepang, Arti, Kategori, dan Level JLPT wajib diisi.';
            $_SESSION['old_input']   = $_POST;
            $this->redirect("admin/dictionary/{$id}/edit");
            return;
        }

        $postData = [
            'category_id' => $categoryId,
            'level_id'    => $levelId,
            'japanese'    => $japanese,
            'kana'        => $kana,
            'romaji'      => $romaji,
            'meaning'     => $meaning,
            'status'      => $status,
        ];

        if ($this->dictionaryModel->updateWord($id, $postData)) {
            $oldCategoryId = (int) $word['category_id'];
            $oldOrder      = (int) $word['sort_order'];

            if ($oldCategoryId !== $categoryId) {
                $this->sortOrderService->removeAndReorder('dictionary', $id, ['category_id' => $oldCategoryId]);
                $this->sortOrderService->move('dictionary', $id, $targetOrder, ['category_id' => $categoryId]);
            } else if ($targetOrder !== $oldOrder) {
                $this->sortOrderService->move('dictionary', $id, $targetOrder, ['category_id' => $categoryId]);
            }

            $_SESSION['flash_success'] = 'Kosakata berhasil diperbarui.';
            $this->redirect('admin/dictionary');
        } else {
            $_SESSION['flash_error'] = 'Gagal memperbarui kosakata.';
            $_SESSION['old_input']   = $_POST;
            $this->redirect("admin/dictionary/{$id}/edit");
        }
    }

    /**
     * Hapus Kosakata
     */
    public function delete(int $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('admin/dictionary');
            return;
        }

        $word = $this->dictionaryModel->getWordById($id);
        if (!$word) {
            $_SESSION['flash_error'] = 'Kosakata tidak ditemukan.';
            $this->redirect('admin/dictionary');
            return;
        }

        $categoryId = (int) $word['category_id'];

        if ($this->sortOrderService->removeAndReorder('dictionary', $id, ['category_id' => $categoryId])) {
            $_SESSION['flash_success'] = 'Kosakata berhasil dihapus.';
        } else {
            $_SESSION['flash_error'] = 'Gagal menghapus kosakata.';
        }

        $this->redirect('admin/dictionary');
    }

    /**
     * API Scope Words Realtime (Untuk Live Preview Sort Order di Form)
     */
    public function getScopeWordsApi(): void
    {
        header('Content-Type: application/json');

        $categoryId = isset($_GET['category_id']) && $_GET['category_id'] !== '' ? (int) $_GET['category_id'] : null;

        if (!$categoryId) {
            echo json_encode(['words' => []]);
            exit;
        }

        $words = $this->dictionaryModel->getWordsInScope($categoryId);

        echo json_encode(['words' => $words]);
        exit;
    }
}