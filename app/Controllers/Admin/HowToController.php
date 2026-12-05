<?php

namespace App\Controllers\Admin;

use App\Models\Admin\HowToModel;
use App\Constants\ContentStatus;
use App\Services\SortOrderService;

/**
 * How-To Controller - EMU Japan
 * File: app/Controllers/Admin/HowToController.php
 */
class HowToController extends AdminBaseController
{
    private HowToModel $howToModel;
    private SortOrderService $sortOrderService;

    public function __construct()
    {
        parent::__construct();
        $this->howToModel       = new HowToModel();
        $this->sortOrderService = new SortOrderService();
    }

    /**
     * Halaman Utama Panduan Pembelajaran (How-To)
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
        $this->addScript("js/admin/howto.js?v={$v}");

        $filters = [
            'search' => $search,
            'status' => $status,
            'sort'   => strtolower($_GET['sort'] ?? 'asc'),
        ];

        $paginatedData = $this->howToModel->getHowToPaginated($filters, $page, $perPage);

        // Jika Request via AJAX / Fetch Filter tanpa Reload
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
            header('Content-Type: application/json');

            $items     = $paginatedData['data'];
            $viewsPath = dirname(__DIR__, 2) . '/Views/admin/howto/';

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
            'pageTitle'  => 'Kelola Panduan Pembelajaran - EMU Japan',
            'activeMenu' => 'howto',
            'kpi'        => $this->howToModel->getKpiStats(),
            'items'      => $paginatedData['data'],
            'pagination' => [
                'total_rows'   => $paginatedData['total_rows'],
                'current_page' => $paginatedData['current_page'],
                'per_page'     => $paginatedData['per_page'],
                'total_pages'  => $paginatedData['total_pages'],
            ],
            'filters'    => $filters,
        ];

        $this->renderAdmin('howto/index', $data);
    }

    /**
     * Form Tambah Panduan How-To
     */
    public function create(): void
    {
        $v = time();
        $this->addStyle("css/admin/admin-core.css?v={$v}");
        $this->addScript("js/admin/admin.js?v={$v}");
        $this->addScript("js/admin/howto.js?v={$v}");

        $scopeItems = $this->howToModel->getHowToInScope();

        $data = [
            'pageTitle'  => 'Tambah Panduan Pembelajaran - EMU Japan',
            'activeMenu' => 'howto',
            'item'       => null,
            'isEdit'     => false,
            'scopeItems' => $scopeItems
        ];

        $this->renderAdmin('howto/form', $data);
    }

    /**
     * Simpan Panduan How-To Baru
     */
    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('admin/howto/create');
            return;
        }

        $title       = trim($_POST['title'] ?? '');
        $slug        = trim($_POST['slug'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $content     = trim($_POST['content'] ?? '');
        $targetOrder = !empty($_POST['sort_order']) ? (int) $_POST['sort_order'] : null;
        $status      = isset($_POST['status']) && $_POST['status'] !== '' ? (int) $_POST['status'] : ContentStatus::PUBLISHED;

        if (empty($title)) {
            $_SESSION['flash_error'] = 'Judul panduan wajib diisi.';
            $_SESSION['old_input']   = $_POST;
            $this->redirect('admin/howto/create');
            return;
        }

        // Generate Slug jika kosong
        if (empty($slug)) {
            $slug = $this->slugify($title);
        } else {
            $slug = $this->slugify($slug);
        }

        $nextOrder = $this->sortOrderService->getNextSortOrder('how_to');

        $postData = [
            'title'       => $title,
            'slug'        => $slug,
            'description' => $description,
            'content'     => $content,
            'sort_order'  => $nextOrder,
            'status'      => $status,
        ];

        $newItemId = $this->howToModel->createHowTo($postData);

        if ($newItemId) {
            if ($targetOrder !== null && $targetOrder !== $nextOrder) {
                $this->sortOrderService->move('how_to', $newItemId, $targetOrder);
            }

            $_SESSION['flash_success'] = 'Panduan pembelajaran berhasil ditambahkan.';
            $this->redirect('admin/howto');
        } else {
            $_SESSION['flash_error'] = 'Gagal menyimpan panduan.';
            $_SESSION['old_input']   = $_POST;
            $this->redirect('admin/howto/create');
        }
    }

    /**
     * Form Edit Panduan How-To
     */
    public function edit(int $id): void
    {
        $item = $this->howToModel->getHowToById($id);
        if (!$item) {
            $_SESSION['flash_error'] = 'Panduan pembelajaran tidak ditemukan.';
            $this->redirect('admin/howto');
            return;
        }

        $v = time();
        $this->addStyle("css/admin/admin-core.css?v={$v}");
        $this->addScript("js/admin/admin.js?v={$v}");
        $this->addScript("js/admin/howto.js?v={$v}");

        $scopeItems = $this->howToModel->getHowToInScope();

        $data = [
            'pageTitle'  => 'Edit Panduan: ' . htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8') . ' - EMU Japan',
            'activeMenu' => 'howto',
            'item'       => $item,
            'isEdit'     => true,
            'scopeItems' => $scopeItems
        ];

        $this->renderAdmin('howto/form', $data);
    }

    /**
     * Update Panduan How-To
     */
    public function update(int $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect("admin/howto/{$id}/edit");
            return;
        }

        $item = $this->howToModel->getHowToById($id);
        if (!$item) {
            $_SESSION['flash_error'] = 'Panduan tidak ditemukan.';
            $this->redirect('admin/howto');
            return;
        }

        $title       = trim($_POST['title'] ?? '');
        $slug        = trim($_POST['slug'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $content     = trim($_POST['content'] ?? '');
        $targetOrder = (int) ($_POST['sort_order'] ?? $item['sort_order']);
        $status      = isset($_POST['status']) && $_POST['status'] !== '' ? (int) $_POST['status'] : ContentStatus::PUBLISHED;

        if (empty($title)) {
            $_SESSION['flash_error'] = 'Judul panduan wajib diisi.';
            $_SESSION['old_input']   = $_POST;
            $this->redirect("admin/howto/{$id}/edit");
            return;
        }

        if (empty($slug)) {
            $slug = $this->slugify($title);
        } else {
            $slug = $this->slugify($slug);
        }

        $postData = [
            'title'       => $title,
            'slug'        => $slug,
            'description' => $description,
            'content'     => $content,
            'status'      => $status,
        ];

        if ($this->howToModel->updateHowTo($id, $postData)) {
            $oldOrder = (int) $item['sort_order'];

            if ($targetOrder !== $oldOrder) {
                $this->sortOrderService->move('how_to', $id, $targetOrder);
            }

            $_SESSION['flash_success'] = 'Panduan pembelajaran berhasil diperbarui.';
            $this->redirect('admin/howto');
        } else {
            $_SESSION['flash_error'] = 'Gagal memperbarui panduan.';
            $_SESSION['old_input']   = $_POST;
            $this->redirect("admin/howto/{$id}/edit");
        }
    }

    /**
     * Hapus Panduan How-To
     */
    public function delete(int $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('admin/howto');
            return;
        }

        $item = $this->howToModel->getHowToById($id);
        if (!$item) {
            $_SESSION['flash_error'] = 'Panduan tidak ditemukan.';
            $this->redirect('admin/howto');
            return;
        }

        if ($this->sortOrderService->removeAndReorder('how_to', $id)) {
            $_SESSION['flash_success'] = 'Panduan pembelajaran berhasil dihapus.';
        } else {
            $_SESSION['flash_error'] = 'Gagal menghapus panduan.';
        }

        $this->redirect('admin/howto');
    }

    /**
     * API Scope Items Realtime (Form Sort Order Live Preview)
     */
    public function getScopeItemsApi(): void
    {
        header('Content-Type: application/json');

        $items = $this->howToModel->getHowToInScope();

        echo json_encode(['items' => $items]);
        exit;
    }

    /**
     * Helper Helper Slug Generator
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