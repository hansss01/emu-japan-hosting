<?php

namespace App\Controllers;

use Core\Controller;
use App\Models\DictionaryModel;
use App\Models\DictionaryCategoryModel;
use App\Models\LearningProgressModel;
use App\Constants\ContentStatus;

class DictionaryController extends Controller
{
    private DictionaryModel $dictionary;
    private DictionaryCategoryModel $category;
    private LearningProgressModel $progress;

    public function __construct()
    {
        if (method_exists(parent::class, '__construct')) {
            parent::__construct();
        }

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $this->dictionary = new DictionaryModel();
        $this->category   = new DictionaryCategoryModel();
        $this->progress   = new LearningProgressModel();
    }

    private function getUserId(): ?int
    {
        return $_SESSION['user_id'] 
            ?? $_SESSION['user']['id'] 
            ?? null;
    }

    /**
     * Halaman Utama & Filter Dictionary
     */
    public function index(): void
    {
        $pageTitle = 'Kamus Kosakata - EMU Japan';

        // Filter Parameters
        $keyword       = trim($_GET['search'] ?? '');
        $categoryId    = (int)($_GET['category'] ?? 0);
        $levelId       = (int)($_GET['level'] ?? 1); // Default JLPT N5 (ID: 1)
        $learnedStatus = trim($_GET['learned_status'] ?? 'all');
        $sort          = strtoupper($_GET['sort'] ?? 'ASC');

        if (!in_array($sort, ['ASC', 'DESC'], true)) {
            $sort = 'ASC';
        }

        $userId = $this->getUserId();

        // Data Utama
        $categories = $this->category->getAll();
        $words      = $this->dictionary->search($keyword, $categoryId, $levelId, $sort, $userId, $learnedStatus);
        $randomWord = $this->dictionary->random($levelId, $userId);

        // Data Statistik Progres
        $totalVocabulary = $this->dictionary->countPublished($levelId);
        $learnedCount    = 0;

        if ($userId) {
            $overallProgress = $this->progress->getOverallProgress($userId);
            $learnedCount    = $overallProgress['vocabulary_learned'] ?? 0;
        }

        // Response AJAX saat filter diubah
        if ($this->isAjaxRequest()) {
            $itemsView = ROOT_PATH . '/app/Views/dictionary/items.php';
            if (file_exists($itemsView)) {
                require $itemsView;
            }
            exit;
        }

        // Assets
        $v = time();
        $this->addStyle("css/pages/dictionary/dictionary.css?v={$v}");
        $this->addScript("js/pages/dictionary/dictionary.js?v={$v}");

        // Render Main View
        $this->render('dictionary/index', [
            'pageTitle'       => $pageTitle,
            'categories'      => $categories,
            'words'           => $words,
            'keyword'         => $keyword,
            'category'        => $categoryId,
            'level'           => $levelId,
            'learnedStatus'   => $learnedStatus,
            'sort'            => $sort,
            'randomWord'      => $randomWord,
            'totalVocabulary' => $totalVocabulary,
            'learnedCount'    => $learnedCount,
        ]);
    }

    /**
     * Endpoint AJAX: Ambil Kata Acak Selanjutnya
     */
    public function random(): void
    {
        $levelId = (int)($_GET['level'] ?? 1);
        $userId  = $this->getUserId();

        $word = $this->dictionary->random($levelId, $userId);

        $this->json([
            'success' => true,
            'word'    => $word
        ]);
    }

    /**
     * Endpoint POST / AJAX: Toggle Status Telah Dipelajari
     */
    public function toggleComplete(int $id): void
    {
        $userId = $this->getUserId();

        if (!$userId) {
            if ($this->isAjaxRequest()) {
                $this->json([
                    'success' => false,
                    'message' => 'Anda harus login terlebih dahulu untuk menyimpan progres belajar.'
                ], 401);
                return;
            }

            $this->redirect(BASE_URL . '/login');
            return;
        }

        $word = $this->dictionary->find($id);
        if (!$word || (int)($word['status'] ?? 0) !== ContentStatus::PUBLISHED) {
            if ($this->isAjaxRequest()) {
                $this->json([
                    'success' => false,
                    'message' => 'Kosakata tidak ditemukan atau belum dipublikasikan.'
                ], 404);
                return;
            }

            $this->redirect(BASE_URL . '/dictionary');
            return;
        }

        // Toggle di user_learning_progress
        $isLearned = $this->progress->saveProgress($userId, 'dictionary', $id, 'vocabulary');

        if ($this->isAjaxRequest()) {
            $this->json([
                'success'   => true,
                'isLearned' => (bool)$isLearned,
                'message'   => $isLearned ? 'Kosakata ditandai telah dipelajari.' : 'Tanda telah dipelajari dibatalkan.'
            ]);
            return;
        }

        $referer = $_SERVER['HTTP_REFERER'] ?? (BASE_URL . '/dictionary');
        $this->redirect($referer);
    }

    private function isAjaxRequest(): bool
    {
        return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
               strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }
}