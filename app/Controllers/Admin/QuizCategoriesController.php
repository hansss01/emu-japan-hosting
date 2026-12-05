<?php

namespace App\Controllers\Admin;

use App\Models\Admin\QuizCategoriesModel;
use App\Models\Admin\QuizModel;
use App\Constants\ContentStatus;
use App\Services\SortOrderService;

/**
 * Quiz Categories Controller - EMU Japan
 * File: app/Controllers/Admin/QuizCategoriesController.php
 */
class QuizCategoriesController extends AdminBaseController
{
    private QuizCategoriesModel $categoriesModel;
    private QuizModel $quizModel;
    private SortOrderService $sortOrderService;

    public function __construct()
    {
        parent::__construct();
        $this->categoriesModel  = new QuizCategoriesModel();
        $this->quizModel        = new QuizModel();
        $this->sortOrderService = new SortOrderService();
    }

    /**
     * Halaman Utama Kelola Kategori Kuis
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
        $this->addStyle("css/admin/quizzes.css?v={$v}");

        $this->addScript("js/admin/admin.js?v={$v}");
        $this->addScript("js/admin/admin-sidebar.js?v={$v}");
        $this->addScript("js/admin/quiz-categoriess.js?v={$v}");

        $filters = [
            'search' => $search,
            'status' => $status,
            'sort'   => strtolower($_GET['sort'] ?? 'asc'),
        ];

        $paginatedData = $this->categoriesModel->getCategoriesPaginated($filters, $page, $perPage);

        // Lampirkan daftar kuis untuk modal view di tiap kategori
        if (!empty($paginatedData['data'])) {
            foreach ($paginatedData['data'] as &$cat) {
                $cat['quizzes_list'] = $this->quizModel->getQuizzesInScope((int) $cat['id']);
            }
            unset($cat);
        }

        $data = [
            'pageTitle'  => 'Kelola Kategori Kuis - EMU Japan',
            'activeMenu' => 'quizzes',
            'categories' => $paginatedData['data'],
            'pagination' => [
                'total_rows'   => $paginatedData['total_rows'],
                'current_page' => $paginatedData['current_page'],
                'per_page'     => $paginatedData['per_page'],
                'total_pages'  => $paginatedData['total_pages'],
            ],
            'filters'    => $filters,
        ];

        $this->renderAdmin('quiz-categories/index', $data);
    }

    /**
     * Form Tambah Kategori
     */
    public function create(): void
    {
        $v = time();
        $this->addStyle("css/admin/admin-core.css?v={$v}");
        $this->addStyle("css/admin/quizzes.css?v={$v}");
        $this->addScript("js/admin/admin.js?v={$v}");
        $this->addScript("js/admin/quiz-categoriess.js?v={$v}");

        $scopeCategories = $this->categoriesModel->getCategoriesInScope();
        $nextOrder       = $this->sortOrderService->getNextSortOrder('quiz_categories');

        $data = [
            'pageTitle'       => 'Tambah Kategori Kuis - EMU Japan',
            'activeMenu'      => 'quizzes',
            'category'        => null,
            'isEdit'          => false,
            'nextOrder'       => $nextOrder,
            'scopeCategories' => $scopeCategories
        ];

        $this->renderAdmin('quiz-categories/form', $data);
    }

    /**
     * Simpan Kategori Baru
     */
    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('admin/quiz-categories/create');
            return;
        }

        $name        = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $targetOrder = !empty($_POST['sort_order']) ? (int) $_POST['sort_order'] : null;
        $status      = isset($_POST['status']) && $_POST['status'] !== '' ? (int) $_POST['status'] : ContentStatus::PUBLISHED;

        if (empty($name)) {
            $_SESSION['flash_error'] = 'Nama kategori wajib diisi.';
            $_SESSION['old_input']   = $_POST;
            $this->redirect('admin/quiz-categories/create');
            return;
        }

        $nextOrder = $this->sortOrderService->getNextSortOrder('quiz_categories');

        $postData = [
            'name'        => $name,
            'slug'        => $this->slugify($name),
            'description' => $description,
            'sort_order'  => $nextOrder,
            'status'      => $status,
        ];

        $newCatId = $this->categoriesModel->createCategory($postData);

        if ($newCatId) {
            if ($targetOrder !== null && $targetOrder !== $nextOrder) {
                $this->sortOrderService->move('quiz_categories', $newCatId, $targetOrder);
            }

            $_SESSION['flash_success'] = 'Kategori kuis berhasil ditambahkan.';
            $this->redirect('admin/quiz-categories');
        } else {
            $_SESSION['flash_error'] = 'Gagal menyimpan kategori kuis.';
            $_SESSION['old_input']   = $_POST;
            $this->redirect('admin/quiz-categories/create');
        }
    }

    /**
     * Form Edit Kategori
     */
    public function edit(int $id): void
    {
        $category = $this->categoriesModel->getCategoryById($id);
        if (!$category) {
            $_SESSION['flash_error'] = 'Kategori tidak ditemukan.';
            $this->redirect('admin/quiz-categories');
            return;
        }

        $v = time();
        $this->addStyle("css/admin/admin-core.css?v={$v}");
        $this->addStyle("css/admin/quizzes.css?v={$v}");
        $this->addScript("js/admin/admin.js?v={$v}");
        $this->addScript("js/admin/quiz-categoriess.js?v={$v}");

        $scopeCategories = $this->categoriesModel->getCategoriesInScope();

        $data = [
            'pageTitle'       => 'Edit Kategori: ' . htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') . ' - EMU Japan',
            'activeMenu'      => 'quizzes',
            'category'        => $category,
            'isEdit'          => true,
            'scopeCategories' => $scopeCategories
        ];

        $this->renderAdmin('quiz-categories/form', $data);
    }

    /**
     * Update Kategori
     */
    public function update(int $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect("admin/quiz-categories/{$id}/edit");
            return;
        }

        $category = $this->categoriesModel->getCategoryById($id);
        if (!$category) {
            $_SESSION['flash_error'] = 'Kategori tidak ditemukan.';
            $this->redirect('admin/quiz-categories');
            return;
        }

        $name        = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $targetOrder = (int) ($_POST['sort_order'] ?? $category['sort_order']);
        $status      = isset($_POST['status']) && $_POST['status'] !== '' ? (int) $_POST['status'] : ContentStatus::PUBLISHED;

        if (empty($name)) {
            $_SESSION['flash_error'] = 'Nama kategori wajib diisi.';
            $_SESSION['old_input']   = $_POST;
            $this->redirect("admin/quiz-categories/{$id}/edit");
            return;
        }

        $postData = [
            'name'        => $name,
            'slug'        => $this->slugify($name),
            'description' => $description,
            'status'      => $status,
        ];

        if ($this->categoriesModel->updateCategory($id, $postData)) {
            $oldOrder = (int) $category['sort_order'];

            if ($targetOrder !== $oldOrder) {
                $this->sortOrderService->move('quiz_categories', $id, $targetOrder);
            }

            $_SESSION['flash_success'] = 'Kategori kuis berhasil diperbarui.';
            $this->redirect('admin/quiz-categories');
        } else {
            $_SESSION['flash_error'] = 'Gagal memperbarui kategori kuis.';
            $_SESSION['old_input']   = $_POST;
            $this->redirect("admin/quiz-categories/{$id}/edit");
        }
    }

    /**
     * Hapus Kategori
     */
    public function delete(int $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('admin/quiz-categories');
            return;
        }

        $category = $this->categoriesModel->getCategoryById($id);
        if (!$category) {
            $_SESSION['flash_error'] = 'Kategori tidak ditemukan.';
            $this->redirect('admin/quiz-categories');
            return;
        }

        if ($this->sortOrderService->removeAndReorder('quiz_categories', $id)) {
            $_SESSION['flash_success'] = 'Kategori kuis berhasil dihapus.';
        } else {
            $_SESSION['flash_error'] = 'Gagal menghapus kategori (pastikan tidak ada kuis yang masih terkait).';
        }

        $this->redirect('admin/quiz-categories');
    }

    /**
     * API Scope Categories Realtime (Form Sort Order Live Preview)
     */
    public function getScopeCategoriesApi(): void
    {
        if (ob_get_length()) ob_clean();

        header('Content-Type: application/json; charset=utf-8');

        $categories = $this->categoriesModel->getCategoriesInScope();

        echo json_encode([
            'status'     => 'success',
            'categories' => $categories,
            'total'      => count($categories)
        ]);
        exit;
    }

    /**
     * API Scope Quizzes Realtime
     */
    public function getScopeQuizzesApi(): void
    {
        if (ob_get_length()) ob_clean();

        header('Content-Type: application/json; charset=utf-8');

        $categoryId = isset($_GET['category_id']) && $_GET['category_id'] !== '' ? (int) $_GET['category_id'] : null;

        if (!$categoryId) {
            echo json_encode(['quizzes' => []]);
            exit;
        }

        $quizzes = $this->quizModel->getQuizzesInScope($categoryId);

        echo json_encode(['quizzes' => $quizzes]);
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

        return empty($text) ? 'category-' . time() : $text;
    }
}