<?php

namespace App\Controllers\Admin;

use App\Models\Admin\FlashcardsModel;
use App\Constants\ContentStatus;
use App\Services\SortOrderService;

/**
 * Flashcards Controller - EMU Japan
 * File: app/Controllers/Admin/FlashcardsController.php
 */
class FlashcardsController extends AdminBaseController
{
    private FlashcardsModel $flashcardsModel;
    private SortOrderService $sortOrderService;

    public function __construct()
    {
        parent::__construct();
        $this->flashcardsModel  = new FlashcardsModel();
        $this->sortOrderService = new SortOrderService();
    }

    /**
     * Halaman Utama Kelola Flashcards
     */
    public function index(): void
    {
        $search  = trim($_GET['search'] ?? '');
        $levelId = isset($_GET['level_id']) && $_GET['level_id'] !== '' ? (int) $_GET['level_id'] : null;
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
        $this->addScript("js/admin/flashcards.js?v={$v}");

        $filters = [
            'search'   => $search,
            'level_id' => $levelId,
            'status'   => $status,
            'sort'     => strtolower($_GET['sort'] ?? 'asc'),
        ];

        $paginatedData = $this->flashcardsModel->getFlashcardsPaginated($filters, $page, $perPage);

        // Jika Request via AJAX / Fetch Filter tanpa Reload
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
            header('Content-Type: application/json');

            $cards     = $paginatedData['data'];
            $viewsPath = dirname(__DIR__, 2) . '/Views/admin/flashcards/';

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

        // Lampirkan contoh kalimat penuh pada tiap item untuk Modal View Instan
        if (!empty($paginatedData['data'])) {
            foreach ($paginatedData['data'] as &$card) {
                $card['examples'] = $this->flashcardsModel->getExamplesByFlashcardId((int) $card['id']);
            }
            unset($card);
        }

        $data = [
            'pageTitle'  => 'Kelola Flashcards Kanji & Kosakata - EMU Japan',
            'activeMenu' => 'flashcards',
            'kpi'        => $this->flashcardsModel->getKpiStats(),
            'cards'      => $paginatedData['data'],
            'levels'     => $this->flashcardsModel->getAllLevels(),
            'pagination' => [
                'total_rows'   => $paginatedData['total_rows'],
                'current_page' => $paginatedData['current_page'],
                'per_page'     => $paginatedData['per_page'],
                'total_pages'  => $paginatedData['total_pages'],
            ],
            'filters'    => $filters,
        ];

        $this->renderAdmin('flashcards/index', $data);
    }

    /**
     * Form Tambah Flashcard
     */
    public function create(): void
    {
        $v = time();
        $this->addStyle("css/admin/admin-core.css?v={$v}");
        $this->addScript("js/admin/admin.js?v={$v}");
        $this->addScript("js/admin/flashcards.js?v={$v}");

        $data = [
            'pageTitle'  => 'Tambah Flashcard Baru - EMU Japan',
            'activeMenu' => 'flashcards',
            'levels'     => $this->flashcardsModel->getAllLevels(),
            'card'       => null,
            'isEdit'     => false,
            'scopeCards' => []
        ];

        $this->renderAdmin('flashcards/form', $data);
    }

    /**
     * Simpan Flashcard Baru
     */
    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('admin/flashcards/create');
            return;
        }

        $kanji       = trim($_POST['kanji'] ?? '');
        $meaning     = trim($_POST['meaning'] ?? '');
        $hiragana    = trim($_POST['hiragana'] ?? '');
        $onyomi      = trim($_POST['onyomi'] ?? '');
        $kunyomi     = trim($_POST['kunyomi'] ?? '');
        $notes       = trim($_POST['notes'] ?? '');
        $levelId     = !empty($_POST['level_id']) ? (int) $_POST['level_id'] : null;
        $targetOrder = !empty($_POST['sort_order']) ? (int) $_POST['sort_order'] : null;
        $status      = isset($_POST['status']) && $_POST['status'] !== '' ? (int) $_POST['status'] : ContentStatus::PUBLISHED;

        $examplesRaw = $_POST['examples'] ?? [];

        if (empty($kanji) || empty($meaning) || empty($levelId)) {
            $_SESSION['flash_error'] = 'Kanji, Arti, dan Level JLPT wajib diisi.';
            $_SESSION['old_input']   = $_POST;
            $this->redirect('admin/flashcards/create');
            return;
        }

        $nextOrder = $this->sortOrderService->getNextSortOrder('flashcards', [
            'level_id' => $levelId
        ]);

        $postData = [
            'level_id'   => $levelId,
            'kanji'      => $kanji,
            'meaning'    => $meaning,
            'hiragana'   => $hiragana,
            'onyomi'     => $onyomi,
            'kunyomi'    => $kunyomi,
            'notes'      => $notes,
            'sort_order' => $nextOrder,
            'status'     => $status,
        ];

        $newCardId = $this->flashcardsModel->createFlashcard($postData);

        if ($newCardId) {
            if ($targetOrder !== null && $targetOrder !== $nextOrder) {
                $this->sortOrderService->move('flashcards', $newCardId, $targetOrder, [
                    'level_id' => $levelId
                ]);
            }

            // Sync Contoh Kalimat
            $this->flashcardsModel->syncExamples($newCardId, $examplesRaw);

            $_SESSION['flash_success'] = 'Flashcard baru berhasil ditambahkan.';
            $this->redirect('admin/flashcards');
        } else {
            $_SESSION['flash_error'] = 'Gagal menyimpan flashcard.';
            $_SESSION['old_input']   = $_POST;
            $this->redirect('admin/flashcards/create');
        }
    }

    /**
     * Form Edit Flashcard
     */
    public function edit(int $id): void
    {
        $card = $this->flashcardsModel->getFlashcardById($id);
        if (!$card) {
            $_SESSION['flash_error'] = 'Flashcard tidak ditemukan.';
            $this->redirect('admin/flashcards');
            return;
        }

        $v = time();
        $this->addStyle("css/admin/admin-core.css?v={$v}");
        $this->addScript("js/admin/admin.js?v={$v}");
        $this->addScript("js/admin/flashcards.js?v={$v}");

        $levelId    = (int) $card['level_id'];
        $scopeCards = $this->flashcardsModel->getCardsInScope($levelId);

        $data = [
            'pageTitle'  => 'Edit Flashcard: ' . htmlspecialchars($card['kanji'], ENT_QUOTES, 'UTF-8') . ' - EMU Japan',
            'activeMenu' => 'flashcards',
            'card'       => $card,
            'levels'     => $this->flashcardsModel->getAllLevels(),
            'isEdit'     => true,
            'scopeCards' => $scopeCards
        ];

        $this->renderAdmin('flashcards/form', $data);
    }

    /**
     * Update Flashcard
     */
    public function update(int $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect("admin/flashcards/{$id}/edit");
            return;
        }

        $card = $this->flashcardsModel->getFlashcardById($id);
        if (!$card) {
            $_SESSION['flash_error'] = 'Flashcard tidak ditemukan.';
            $this->redirect('admin/flashcards');
            return;
        }

        $kanji       = trim($_POST['kanji'] ?? '');
        $meaning     = trim($_POST['meaning'] ?? '');
        $hiragana    = trim($_POST['hiragana'] ?? '');
        $onyomi      = trim($_POST['onyomi'] ?? '');
        $kunyomi     = trim($_POST['kunyomi'] ?? '');
        $notes       = trim($_POST['notes'] ?? '');
        $levelId     = !empty($_POST['level_id']) ? (int) $_POST['level_id'] : null;
        $targetOrder = (int) ($_POST['sort_order'] ?? $card['sort_order']);
        $status      = isset($_POST['status']) && $_POST['status'] !== '' ? (int) $_POST['status'] : ContentStatus::PUBLISHED;

        $examplesRaw = $_POST['examples'] ?? [];

        if (empty($kanji) || empty($meaning) || empty($levelId)) {
            $_SESSION['flash_error'] = 'Kanji, Arti, dan Level JLPT wajib diisi.';
            $_SESSION['old_input']   = $_POST;
            $this->redirect("admin/flashcards/{$id}/edit");
            return;
        }

        $postData = [
            'level_id' => $levelId,
            'kanji'    => $kanji,
            'meaning'  => $meaning,
            'hiragana' => $hiragana,
            'onyomi'   => $onyomi,
            'kunyomi'  => $kunyomi,
            'notes'    => $notes,
            'status'   => $status,
        ];

        if ($this->flashcardsModel->updateFlashcard($id, $postData)) {
            $oldLevelId = (int) $card['level_id'];
            $oldOrder   = (int) $card['sort_order'];

            if ($oldLevelId !== $levelId) {
                $this->sortOrderService->removeAndReorder('flashcards', $id, ['level_id' => $oldLevelId]);
                $this->sortOrderService->move('flashcards', $id, $targetOrder, ['level_id' => $levelId]);
            } else if ($targetOrder !== $oldOrder) {
                $this->sortOrderService->move('flashcards', $id, $targetOrder, ['level_id' => $levelId]);
            }

            // Sync Contoh Kalimat
            $this->flashcardsModel->syncExamples($id, $examplesRaw);

            $_SESSION['flash_success'] = 'Flashcard berhasil diperbarui.';
            $this->redirect('admin/flashcards');
        } else {
            $_SESSION['flash_error'] = 'Gagal memperbarui flashcard.';
            $_SESSION['old_input']   = $_POST;
            $this->redirect("admin/flashcards/{$id}/edit");
        }
    }

    /**
     * Hapus Flashcard
     */
    public function delete(int $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('admin/flashcards');
            return;
        }

        $card = $this->flashcardsModel->getFlashcardById($id);
        if (!$card) {
            $_SESSION['flash_error'] = 'Flashcard tidak ditemukan.';
            $this->redirect('admin/flashcards');
            return;
        }

        $levelId = (int) $card['level_id'];

        if ($this->sortOrderService->removeAndReorder('flashcards', $id, ['level_id' => $levelId])) {
            $_SESSION['flash_success'] = 'Flashcard berhasil dihapus.';
        } else {
            $_SESSION['flash_error'] = 'Gagal menghapus flashcard.';
        }

        $this->redirect('admin/flashcards');
    }

    /**
     * API Scope Cards Realtime (Form Sort Order Live Preview)
     */
    public function getScopeCardsApi(): void
    {
        header('Content-Type: application/json');

        $levelId = isset($_GET['level_id']) && $_GET['level_id'] !== '' ? (int) $_GET['level_id'] : null;

        if (!$levelId) {
            echo json_encode(['cards' => []]);
            exit;
        }

        $cards = $this->flashcardsModel->getCardsInScope($levelId);

        echo json_encode(['cards' => $cards]);
        exit;
    }
}