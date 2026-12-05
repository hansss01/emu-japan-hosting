<?php

namespace App\Controllers\Admin;

use App\Models\Admin\DictionaryCategoriesModel;
use App\Models\Admin\DictionaryModel;
use App\Constants\ContentStatus;
use App\Services\SortOrderService;

/**
 * Dictionary Categories Controller - EMU Japan
 * File: app/Controllers/Admin/DictionaryCategoriesController.php
 */
class DictionaryCategoriesController extends AdminBaseController
{
    private DictionaryCategoriesModel $categoriesModel;
    private DictionaryModel $dictionaryModel;
    private SortOrderService $sortOrderService;

    public function __construct()
    {
        parent::__construct();
        $this->categoriesModel  = new DictionaryCategoriesModel();
        $this->dictionaryModel  = new DictionaryModel();
        $this->sortOrderService = new SortOrderService();
    }

    /**
     * Halaman Utama Kelola Kategori Kamus
     */
    public function index(): void
    {
        $search  = trim($_GET['search'] ?? '');
        $status  = isset($_GET['status']) && $_GET['status'] !== '' ? (int) $_GET['status'] : null;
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
        $this->addScript("js/admin/dictionary-categories.js?v={$v}");

        $filters = [
            'search' => $search,
            'status' => $status,
            'sort'   => strtolower($_GET['sort'] ?? 'asc'),
        ];

        $paginatedData = $this->categoriesModel->getCategoriesPaginated($filters, $page, $perPage);

        // Lampirkan daftar kata untuk tiap kategori (agar modal view instan tanpa AJAX terpisah)
        if (!empty($paginatedData['data'])) {
            foreach ($paginatedData['data'] as &$cat) {
                $cat['words_list'] = $this->dictionaryModel->getWordsInScope((int) $cat['id']);
            }
            unset($cat);
        }

        $data = [
            'pageTitle'  => 'Kelola Kategori Kamus - EMU Japan',
            'activeMenu' => 'dictionary',
            'categories' => $paginatedData['data'],
            'pagination' => [
                'total_rows'   => $paginatedData['total_rows'],
                'current_page' => $paginatedData['current_page'],
                'per_page'     => $paginatedData['per_page'],
                'total_pages'  => $paginatedData['total_pages'],
            ],
            'filters'    => $filters,
        ];

        $this->renderAdmin('dictionary-categories/index', $data);
    }

    /**
     * Form Tambah Kategori Kamus
     */
    public function create(): void
    {
        $v = time();
        $this->addStyle("css/admin/admin-core.css?v={$v}");
        $this->addScript("js/admin/admin.js?v={$v}");
        $this->addScript("js/admin/dictionary-categories.js?v={$v}");

        $scopeCategories = $this->categoriesModel->getCategoriesInScope();

        $data = [
            'pageTitle'       => 'Tambah Kategori Kamus - EMU Japan',
            'activeMenu'      => 'dictionary',
            'category'        => null,
            'isEdit'          => false,
            'scopeCategories' => $scopeCategories
        ];

        $this->renderAdmin('dictionary-categories/form', $data);
    }

    /**
     * Simpan Kategori Kamus
     */
    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('admin/dictionary/categories/create');
            return;
        }

        $name        = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $targetOrder = !empty($_POST['sort_order']) ? (int) $_POST['sort_order'] : null;
        $status      = isset($_POST['status']) && $_POST['status'] !== '' ? (int) $_POST['status'] : ContentStatus::PUBLISHED;

        if (empty($name)) {
            $_SESSION['flash_error'] = 'Nama kategori kamus wajib diisi.';
            $_SESSION['old_input']   = $_POST;
            $this->redirect('admin/dictionary/categories/create');
            return;
        }

        $nextOrder = $this->sortOrderService->getNextSortOrder('dictionary_categories');

        $postData = [
            'name'        => $name,
            'description' => $description,
            'sort_order'  => $nextOrder,
            'status'      => $status,
        ];

        $newCatId = $this->categoriesModel->createCategory($postData);

        if ($newCatId) {
            if ($targetOrder !== null && $targetOrder !== $nextOrder) {
                $this->sortOrderService->move('dictionary_categories', $newCatId, $targetOrder);
            }

            $_SESSION['flash_success'] = 'Kategori kamus berhasil ditambahkan.';
            $this->redirect('admin/dictionary/categories');
        } else {
            $_SESSION['flash_error'] = 'Gagal menyimpan kategori kamus.';
            $_SESSION['old_input']   = $_POST;
            $this->redirect('admin/dictionary/categories/create');
        }
    }

    /**
     * Form Edit Kategori Kamus
     */
    public function edit(int $id): void
    {
        $category = $this->categoriesModel->getCategoryById($id);
        if (!$category) {
            $_SESSION['flash_error'] = 'Kategori tidak ditemukan.';
            $this->redirect('admin/dictionary/categories');
            return;
        }

        $v = time();
        $this->addStyle("css/admin/admin-core.css?v={$v}");
        $this->addScript("js/admin/admin.js?v={$v}");
        $this->addScript("js/admin/dictionary-categories.js?v={$v}");

        $scopeCategories = $this->categoriesModel->getCategoriesInScope();

        $data = [
            'pageTitle'       => 'Edit Kategori: ' . htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') . ' - EMU Japan',
            'activeMenu'      => 'dictionary',
            'category'        => $category,
            'isEdit'          => true,
            'scopeCategories' => $scopeCategories
        ];

        $this->renderAdmin('dictionary-categories/form', $data);
    }

    /**
     * Update Kategori Kamus
     */
    public function update(int $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect("admin/dictionary/categories/{$id}/edit");
            return;
        }

        $category = $this->categoriesModel->getCategoryById($id);
        if (!$category) {
            $_SESSION['flash_error'] = 'Kategori tidak ditemukan.';
            $this->redirect('admin/dictionary/categories');
            return;
        }

        $name        = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $targetOrder = (int) ($_POST['sort_order'] ?? $category['sort_order']);
        $status      = isset($_POST['status']) && $_POST['status'] !== '' ? (int) $_POST['status'] : ContentStatus::PUBLISHED;

        if (empty($name)) {
            $_SESSION['flash_error'] = 'Nama kategori wajib diisi.';
            $_SESSION['old_input']   = $_POST;
            $this->redirect("admin/dictionary/categories/{$id}/edit");
            return;
        }

        $postData = [
            'name'        => $name,
            'description' => $description,
            'status'      => $status,
        ];

        if ($this->categoriesModel->updateCategory($id, $postData)) {
            $oldOrder = (int) $category['sort_order'];

            if ($targetOrder !== $oldOrder) {
                $this->sortOrderService->move('dictionary_categories', $id, $targetOrder);
            }

            $_SESSION['flash_success'] = 'Kategori kamus berhasil diperbarui.';
            $this->redirect('admin/dictionary/categories');
        } else {
            $_SESSION['flash_error'] = 'Gagal memperbarui kategori kamus.';
            $_SESSION['old_input']   = $_POST;
            $this->redirect("admin/dictionary/categories/{$id}/edit");
        }
    }

    /**
     * Hapus Kategori Kamus
     */
    public function delete(int $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('admin/dictionary/categories');
            return;
        }

        $category = $this->categoriesModel->getCategoryById($id);
        if (!$category) {
            $_SESSION['flash_error'] = 'Kategori tidak ditemukan.';
            $this->redirect('admin/dictionary/categories');
            return;
        }

        if ($this->sortOrderService->removeAndReorder('dictionary_categories', $id)) {
            $_SESSION['flash_success'] = 'Kategori kamus berhasil dihapus.';
        } else {
            $_SESSION['flash_error'] = 'Gagal menghapus kategori.';
        }

        $this->redirect('admin/dictionary/categories');
    }

    /**
     * API Scope Categories Realtime (Form Sort Order Live Preview)
     */
    public function getScopeCategoriesApi(): void
    {
        header('Content-Type: application/json');

        $categories = $this->categoriesModel->getCategoriesInScope();

        echo json_encode(['categories' => $categories]);
        exit;
    }
}