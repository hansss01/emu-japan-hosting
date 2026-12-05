<?php

namespace App\Controllers\Admin;

use App\Models\Admin\MaterialCategoriesModel;
use App\Services\SortOrderService;
use App\Constants\ContentStatus;

class MaterialCategoriesController extends AdminBaseController
{
    private MaterialCategoriesModel $categoriesModel;
    private SortOrderService $sortOrderService;

    public function __construct()
    {
        parent::__construct();
        $this->categoriesModel  = new MaterialCategoriesModel();
        $this->sortOrderService = new SortOrderService();
    }

    /**
     * Halaman Utama Kategori Materi (KPI + Filter + Tabel Paginasi)
     */
    public function index(): void
    {
        $allowedDays  = [1, 7, 30, 365];
        $rawDays      = filter_input(INPUT_GET, 'days', FILTER_VALIDATE_INT);
        $selectedDays = in_array($rawDays, $allowedDays, true) ? $rawDays : 30;

        $filters = [
            'search' => filter_input(INPUT_GET, 'search', FILTER_UNSAFE_RAW) ?? '',
            'status' => filter_input(INPUT_GET, 'status', FILTER_UNSAFE_RAW) ?? '',
            'days'   => $selectedDays,
            'sort'   => filter_input(INPUT_GET, 'sort', FILTER_UNSAFE_RAW) ?? 'desc',
        ];

        $page    = (int) (filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT) ?: 1);
        $perPage = 10;

        $kpi           = $this->categoriesModel->getCategoryKpiSummary($selectedDays);
        $paginatedData = $this->categoriesModel->getCategoriesPaginated($filters, $page, $perPage);

        $v = time();
        $this->addStyle("css/admin/material-categories.css?v={$v}");
        $this->addScript("js/admin/admin.js?v={$v}");
        $this->addScript("js/admin/admin-sidebar.js?v={$v}");
        $this->addScript("js/admin/material-categories.js?v={$v}");

        $data = [
            'pageTitle'    => 'Kategori Materi - EMU Japan',
            'activeMenu'   => 'materials',
            'kpi'          => $kpi,
            'categories'   => $paginatedData['data'],
            'pagination'   => [
                'total_rows'   => $paginatedData['total_rows'],
                'current_page' => $paginatedData['current_page'],
                'per_page'     => $paginatedData['per_page'],
                'total_pages'  => $paginatedData['total_pages'],
            ],
            'filters'      => $filters,
            'selectedDays' => $selectedDays,
        ];

        $this->renderAdmin('material-categories/index', $data);
    }

    /**
     * Form Tambah Kategori Baru
     */
    public function create(): void
    {
        $v = time();
        $this->addStyle("css/admin/material-categories.css?v={$v}");
        $this->addScript("js/admin/material-categories.js?v={$v}");

        $scopeCategories = $this->categoriesModel->getCategoriesInScope();
        $nextSortOrder   = $this->sortOrderService->getNextSortOrder('material_categories');

        $data = [
            'pageTitle'       => 'Tambah Kategori Materi - EMU Japan',
            'activeMenu'      => 'materials',
            'category'        => null,
            'scopeCategories' => $scopeCategories,
            'nextSortOrder'   => $nextSortOrder,
        ];

        $this->renderAdmin('material-categories/form', $data);
    }

    /**
     * Proses Simpan Kategori Baru
     */
    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . 'admin/materials/categories');
            exit;
        }

        $name        = trim($_POST['name'] ?? '');
        $targetOrder = !empty($_POST['sort_order']) ? (int) $_POST['sort_order'] : 1;
        
        $slug = $this->slugify($name);

        $statusInput = $_POST['status'] ?? ContentStatus::DRAFT;
        $status      = is_numeric($statusInput) ? (int) $statusInput : ContentStatus::DRAFT;

        $postData = [
            'name'        => $name,
            'slug'        => $slug,
            'description' => trim($_POST['description'] ?? ''),
            'status'      => $status,
        ];

        if (empty($name)) {
            $_SESSION['flash_error'] = 'Nama kategori wajib diisi.';
            $_SESSION['old_input']   = $_POST;
            header('Location: ' . BASE_URL . 'admin/materials/categories/create');
            exit;
        }

        if ($this->categoriesModel->isSlugExists($slug)) {
            $_SESSION['flash_error'] = 'Kategori dengan nama ini sudah ada.';
            $_SESSION['old_input']   = $_POST;
            header('Location: ' . BASE_URL . 'admin/materials/categories/create');
            exit;
        }

        // 1. Dapatkan posisi urutan terakhir
        $nextOrder = $this->sortOrderService->getNextSortOrder('material_categories');
        $postData['sort_order'] = $nextOrder;

        // 2. Simpan Record
        $newId = $this->categoriesModel->createCategory($postData);

        if ($newId !== false && $newId > 0) {
            // 3. Pindahkan ke posisi target jika berbeda
            if ($targetOrder !== $nextOrder) {
                $this->sortOrderService->move('material_categories', $newId, $targetOrder);
            }

            $_SESSION['flash_success'] = 'Kategori materi berhasil ditambahkan.';
            header('Location: ' . BASE_URL . 'admin/materials/categories');
            exit;
        } else {
            $_SESSION['flash_error'] = 'Gagal menyimpan kategori materi ke database.';
            $_SESSION['old_input']   = $_POST;
            header('Location: ' . BASE_URL . 'admin/materials/categories/create');
            exit;
        }
    }

    /**
     * Form Edit Kategori
     */
    public function edit(int $id): void
    {
        $category = $this->categoriesModel->getCategoryById($id);

        if (!$category) {
            $_SESSION['flash_error'] = 'Kategori materi tidak ditemukan.';
            header('Location: ' . BASE_URL . 'admin/materials/categories');
            exit;
        }

        $v = time();
        $this->addStyle("css/admin/material-categories.css?v={$v}");
        $this->addScript("js/admin/material-categories.js?v={$v}");

        $scopeCategories = $this->categoriesModel->getCategoriesInScope();

        $data = [
            'pageTitle'       => 'Edit Kategori - ' . htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8'),
            'activeMenu'      => 'materials',
            'category'        => $category,
            'scopeCategories' => $scopeCategories,
            'nextSortOrder'   => (int) $category['sort_order'],
        ];

        $this->renderAdmin('material-categories/form', $data);
    }

    /**
     * Proses Update Kategori
     */
    public function update(int $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . 'admin/materials/categories');
            exit;
        }

        $category = $this->categoriesModel->getCategoryById($id);
        if (!$category) {
            $_SESSION['flash_error'] = 'Kategori materi tidak ditemukan.';
            header('Location: ' . BASE_URL . 'admin/materials/categories');
            exit;
        }

        $name        = trim($_POST['name'] ?? '');
        $targetOrder = !empty($_POST['sort_order']) ? (int) $_POST['sort_order'] : (int) $category['sort_order'];
        
        $slug = $this->slugify($name);

        $statusInput = $_POST['status'] ?? ContentStatus::DRAFT;
        $status      = is_numeric($statusInput) ? (int) $statusInput : ContentStatus::DRAFT;

        $postData = [
            'name'        => $name,
            'slug'        => $slug,
            'description' => trim($_POST['description'] ?? ''),
            'status'      => $status,
        ];

        if (empty($name)) {
            $_SESSION['flash_error'] = 'Nama kategori tidak boleh kosong.';
            header("Location: " . BASE_URL . "admin/materials/categories/{$id}/edit");
            exit;
        }

        if ($this->categoriesModel->isSlugExists($slug, $id)) {
            $_SESSION['flash_error'] = 'Kategori dengan nama ini sudah digunakan.';
            header("Location: " . BASE_URL . "admin/materials/categories/{$id}/edit");
            exit;
        }

        // Update Data Dasar
        $this->categoriesModel->updateCategory($id, $postData);

        // Pindahkan Urutan Posisi secara Global
        $this->sortOrderService->move('material_categories', $id, $targetOrder);

        $_SESSION['flash_success'] = 'Kategori materi berhasil diperbarui.';
        header('Location: ' . BASE_URL . 'admin/materials/categories');
        exit;
    }

    /**
     * Proses Hapus Kategori
     */
    public function delete(int $id): void
    {
        $category = $this->categoriesModel->getCategoryById($id);

        if (!$category) {
            $_SESSION['flash_error'] = 'Kategori materi tidak ditemukan.';
            header('Location: ' . BASE_URL . 'admin/materials/categories');
            exit;
        }

        if ($this->categoriesModel->hasMaterials($id)) {
            $_SESSION['flash_error'] = 'Kategori "' . htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') . '" tidak dapat dihapus karena masih memiliki materi terkait.';
            header('Location: ' . BASE_URL . 'admin/materials/categories');
            exit;
        }

        $deleted = $this->sortOrderService->removeAndReorder('material_categories', $id);

        if ($deleted) {
            $_SESSION['flash_success'] = 'Kategori materi berhasil dihapus dan urutan telah dirapikan.';
        } else {
            $_SESSION['flash_error'] = 'Gagal menghapus kategori dari database.';
        }

        header('Location: ' . BASE_URL . 'admin/materials/categories');
        exit;
    }

    /**
     * Endpoint API JSON untuk Live Preview Sort Order Kategori
     */
    public function getScopeCategoriesApi(): void
    {
        if (ob_get_length()) ob_clean();

        header('Content-Type: application/json');

        $categories = $this->categoriesModel->getCategoriesInScope();

        echo json_encode([
            'status'     => 'success',
            'categories' => $categories,
            'total'      => count($categories)
        ]);
        exit;
    }

    private function slugify(string $text): string
    {
        $text = preg_replace('~[^\pL\d]+~u', '-', $text);
        $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
        $text = preg_replace('~[^-\w]+~', '', $text);
        $text = trim($text, '-');
        $text = preg_replace('~-+~', '-', $text);
        $text = strtolower($text);

        return empty($text) ? 'kategori-' . time() : $text;
    }
}