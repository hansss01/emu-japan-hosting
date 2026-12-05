<?php

namespace App\Controllers\Admin;

use App\Models\Admin\ConversationsModel;
use App\Constants\ContentStatus;
use App\Services\SortOrderService;

/**
 * Conversations Controller - EMU Japan
 * File: app/Controllers/Admin/ConversationsController.php
 */
class ConversationsController extends AdminBaseController
{
    private ConversationsModel $conversationsModel;
    private SortOrderService $sortOrderService;

    public function __construct()
    {
        parent::__construct();
        $this->conversationsModel = new ConversationsModel();
        $this->sortOrderService   = new SortOrderService();
    }

    /**
     * Halaman Utama Percakapan (Kaiwa)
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
        $this->addScript("js/admin/conversations.js?v={$v}");

        $filters = [
            'search'      => $search,
            'category_id' => $categoryId,
            'level_id'    => $levelId,
            'status'      => $status,
            'sort'        => strtolower($_GET['sort'] ?? 'asc'),
        ];

        $paginatedData = $this->conversationsModel->getConversationsPaginated($filters, $page, $perPage);

        // Request via AJAX / Fetch Filter tanpa Reload
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
            header('Content-Type: application/json');

            $items     = $paginatedData['data'];
            $viewsPath = dirname(__DIR__, 2) . '/Views/admin/conversations/';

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

        // Lampirkan baris dialog penuh pada tiap item untuk Modal View Instan
        if (!empty($paginatedData['data'])) {
            foreach ($paginatedData['data'] as &$conv) {
                $conv['lines'] = $this->conversationsModel->getLinesByConversationId((int) $conv['id']);
            }
            unset($conv);
        }

        $data = [
            'pageTitle'  => 'Kelola Percakapan (Kaiwa) - EMU Japan',
            'activeMenu' => 'conversations',
            'kpi'        => $this->conversationsModel->getKpiStats(),
            'items'      => $paginatedData['data'],
            'categories' => $this->conversationsModel->getAllCategories(),
            'levels'     => $this->conversationsModel->getAllLevels(),
            'pagination' => [
                'total_rows'   => $paginatedData['total_rows'],
                'current_page' => $paginatedData['current_page'],
                'per_page'     => $paginatedData['per_page'],
                'total_pages'  => $paginatedData['total_pages'],
            ],
            'filters'    => $filters,
        ];

        $this->renderAdmin('conversations/index', $data);
    }

    /**
     * Form Tambah Percakapan
     */
    public function create(): void
    {
        $v = time();
        $this->addStyle("css/admin/admin-core.css?v={$v}");
        $this->addScript("js/admin/admin.js?v={$v}");
        $this->addScript("js/admin/conversations.js?v={$v}");

        $data = [
            'pageTitle'  => 'Tambah Percakapan Baru - EMU Japan',
            'activeMenu' => 'conversations',
            'categories' => $this->conversationsModel->getAllCategories(),
            'levels'     => $this->conversationsModel->getAllLevels(),
            'item'       => null,
            'isEdit'     => false,
            'scopeItems' => []
        ];

        $this->renderAdmin('conversations/form', $data);
    }

    /**
     * Simpan Percakapan Baru
     */
    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('admin/conversations/create');
            return;
        }

        $title            = trim($_POST['title'] ?? '');
        $description      = trim($_POST['description'] ?? '');
        $categoryId       = !empty($_POST['category_id']) ? (int) $_POST['category_id'] : null;
        $levelId          = !empty($_POST['level_id']) ? (int) $_POST['level_id'] : null;
        $estimatedMinutes = !empty($_POST['estimated_minutes']) ? (int) $_POST['estimated_minutes'] : 5;
        $targetOrder      = !empty($_POST['sort_order']) ? (int) $_POST['sort_order'] : null;
        $status           = isset($_POST['status']) && $_POST['status'] !== '' ? (int) $_POST['status'] : ContentStatus::PUBLISHED;

        $linesRaw = $_POST['lines'] ?? [];

        if (empty($title) || empty($categoryId) || empty($levelId)) {
            $_SESSION['flash_error'] = 'Judul, Kategori, dan Level JLPT wajib diisi.';
            $_SESSION['old_input']   = $_POST;
            $this->redirect('admin/conversations/create');
            return;
        }

        $nextOrder = $this->sortOrderService->getNextSortOrder('conversations', [
            'category_id' => $categoryId
        ]);

        $postData = [
            'category_id'       => $categoryId,
            'level_id'          => $levelId,
            'title'             => $title,
            'description'       => $description,
            'estimated_minutes' => $estimatedMinutes,
            'sort_order'        => $nextOrder,
            'status'            => $status,
        ];

        $newConvId = $this->conversationsModel->createConversation($postData);

        if ($newConvId) {
            if ($targetOrder !== null && $targetOrder !== $nextOrder) {
                $this->sortOrderService->move('conversations', $newConvId, $targetOrder, [
                    'category_id' => $categoryId
                ]);
            }

            // Sync Baris Dialog
            $this->conversationsModel->syncLines($newConvId, $linesRaw);

            $_SESSION['flash_success'] = 'Percakapan baru berhasil ditambahkan.';
            $this->redirect('admin/conversations');
        } else {
            $_SESSION['flash_error'] = 'Gagal menyimpan percakapan.';
            $_SESSION['old_input']   = $_POST;
            $this->redirect('admin/conversations/create');
        }
    }

    /**
     * Form Edit Percakapan
     */
    public function edit(int $id): void
    {
        $item = $this->conversationsModel->getConversationById($id);
        if (!$item) {
            $_SESSION['flash_error'] = 'Percakapan tidak ditemukan.';
            $this->redirect('admin/conversations');
            return;
        }

        $v = time();
        $this->addStyle("css/admin/admin-core.css?v={$v}");
        $this->addScript("js/admin/admin.js?v={$v}");
        $this->addScript("js/admin/conversations.js?v={$v}");

        $categoryId = (int) $item['category_id'];
        $scopeItems = $this->conversationsModel->getConversationsInScope($categoryId);

        $data = [
            'pageTitle'  => 'Edit Percakapan: ' . htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8') . ' - EMU Japan',
            'activeMenu' => 'conversations',
            'item'       => $item,
            'categories' => $this->conversationsModel->getAllCategories(),
            'levels'     => $this->conversationsModel->getAllLevels(),
            'isEdit'     => true,
            'scopeItems' => $scopeItems
        ];

        $this->renderAdmin('conversations/form', $data);
    }

    /**
     * Update Percakapan
     */
    public function update(int $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect("admin/conversations/{$id}/edit");
            return;
        }

        $item = $this->conversationsModel->getConversationById($id);
        if (!$item) {
            $_SESSION['flash_error'] = 'Percakapan tidak ditemukan.';
            $this->redirect('admin/conversations');
            return;
        }

        $title            = trim($_POST['title'] ?? '');
        $description      = trim($_POST['description'] ?? '');
        $categoryId       = !empty($_POST['category_id']) ? (int) $_POST['category_id'] : null;
        $levelId          = !empty($_POST['level_id']) ? (int) $_POST['level_id'] : null;
        $estimatedMinutes = !empty($_POST['estimated_minutes']) ? (int) $_POST['estimated_minutes'] : 5;
        $targetOrder      = (int) ($_POST['sort_order'] ?? $item['sort_order']);
        $status           = isset($_POST['status']) && $_POST['status'] !== '' ? (int) $_POST['status'] : ContentStatus::PUBLISHED;

        $linesRaw = $_POST['lines'] ?? [];

        if (empty($title) || empty($categoryId) || empty($levelId)) {
            $_SESSION['flash_error'] = 'Judul, Kategori, dan Level JLPT wajib diisi.';
            $_SESSION['old_input']   = $_POST;
            $this->redirect("admin/conversations/{$id}/edit");
            return;
        }

        $postData = [
            'category_id'       => $categoryId,
            'level_id'          => $levelId,
            'title'             => $title,
            'description'       => $description,
            'estimated_minutes' => $estimatedMinutes,
            'status'            => $status,
        ];

        if ($this->conversationsModel->updateConversation($id, $postData)) {
            $oldCategoryId = (int) $item['category_id'];
            $oldOrder      = (int) $item['sort_order'];

            if ($oldCategoryId !== $categoryId) {
                $this->sortOrderService->removeAndReorder('conversations', $id, ['category_id' => $oldCategoryId]);
                $this->sortOrderService->move('conversations', $id, $targetOrder, ['category_id' => $categoryId]);
            } else if ($targetOrder !== $oldOrder) {
                $this->sortOrderService->move('conversations', $id, $targetOrder, ['category_id' => $categoryId]);
            }

            // Sync Baris Dialog
            $this->conversationsModel->syncLines($id, $linesRaw);

            $_SESSION['flash_success'] = 'Percakapan berhasil diperbarui.';
            $this->redirect('admin/conversations');
        } else {
            $_SESSION['flash_error'] = 'Gagal memperbarui percakapan.';
            $_SESSION['old_input']   = $_POST;
            $this->redirect("admin/conversations/{$id}/edit");
        }
    }

    /**
     * Hapus Percakapan
     */
    public function delete(int $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('admin/conversations');
            return;
        }

        $item = $this->conversationsModel->getConversationById($id);
        if (!$item) {
            $_SESSION['flash_error'] = 'Percakapan tidak ditemukan.';
            $this->redirect('admin/conversations');
            return;
        }

        $categoryId = (int) $item['category_id'];

        if ($this->sortOrderService->removeAndReorder('conversations', $id, ['category_id' => $categoryId])) {
            $_SESSION['flash_success'] = 'Percakapan berhasil dihapus.';
        } else {
            $_SESSION['flash_error'] = 'Gagal menghapus percakapan.';
        }

        $this->redirect('admin/conversations');
    }

    /**
     * API Scope Items Realtime (Form Sort Order Live Preview)
     */
    public function getScopeItemsApi(): void
    {
        header('Content-Type: application/json');

        $categoryId = isset($_GET['category_id']) && $_GET['category_id'] !== '' ? (int) $_GET['category_id'] : null;

        if (!$categoryId) {
            echo json_encode(['items' => []]);
            exit;
        }

        $items = $this->conversationsModel->getConversationsInScope($categoryId);

        echo json_encode(['items' => $items]);
        exit;
    }
}