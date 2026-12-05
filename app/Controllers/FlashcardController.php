<?php

namespace App\Controllers;

use Core\Controller;
use App\Models\FlashcardModel;
use App\Models\LearningProgressModel;

class FlashcardController extends Controller
{
    private FlashcardModel $flashcardModel;
    private LearningProgressModel $progressModel;

    public function __construct()
    {
        if (method_exists(parent::class, '__construct')) {
            parent::__construct();
        }

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $this->flashcardModel = new FlashcardModel();
        $this->progressModel  = new LearningProgressModel();
    }

    private function getUserId(): ?int
    {
        return $_SESSION['user_id'] 
            ?? $_SESSION['user']['id'] 
            ?? null;
    }

    /**
     * Halaman Utama & Filter Flashcard (Mirip DictionaryController@index)
     */
    public function index(): void
    {
        $pageTitle = 'Flashcard Kanji - EMU Japan';

        // Filter Parameters
        $selectedLevel  = trim($_GET['level'] ?? 'ALL');
        $selectedStatus = trim($_GET['status'] ?? 'all');
        $currentIndex   = isset($_GET['index']) ? max(0, (int)$_GET['index']) : 0;
        $isShuffle      = isset($_GET['shuffle']) && $_GET['shuffle'] == '1';

        $userId = $this->getUserId();

        // Data Utama Cards
        $cards      = $this->flashcardModel->getCards($userId, $selectedLevel, $selectedStatus, $isShuffle);
        $totalCards = count($cards);

        if ($currentIndex >= $totalCards && $totalCards > 0) {
            $currentIndex = $totalCards - 1;
        }

        $card      = $cards[$currentIndex] ?? null;
        $examples  = $card ? $this->flashcardModel->getExamples((int)$card['id']) : [];
        $isLearned = ($card && $userId) ? ((int)($card['is_completed'] ?? 0) === 1) : false;

        // Data Statistik Progres
        $stats = $this->flashcardModel->getProgressStats($userId, $selectedLevel);

        $learnedCount      = $stats['learned_count'] ?? 0;
        $totalKanjiOverall = $stats['total_cards'] ?? 0;
        $progressPercent   = $stats['progress_percent'] ?? 0;

        // Response AJAX saat filter diubah atau navigasi kartu
        if ($this->isAjaxRequest()) {
            $showView = ROOT_PATH . '/app/Views/flashcard/show.php';
            if (!file_exists($showView)) {
                $showView = dirname(__DIR__) . '/Views/flashcard/show.php';
            }
            if (file_exists($showView)) {
                require $showView;
            }
            exit;
        }

        // Assets
        $v = time();
        $this->addStyle("css/pages/flashcard/flashcard.css?v={$v}");
        $this->addScript("js/pages/flashcard/flashcard.js?v={$v}");

        // Render Main View
        $this->render('flashcard/index', [
            'pageTitle'         => $pageTitle,
            'card'              => $card,
            'cards'             => $cards,
            'examples'          => $examples,
            'currentIndex'      => $currentIndex,
            'currentDisplay'    => $totalCards > 0 ? ($currentIndex + 1) : 0,
            'totalCards'        => $totalCards,
            'selectedLevel'     => $selectedLevel,
            'selectedStatus'    => $selectedStatus,
            'isShuffle'         => $isShuffle ? 1 : 0,
            'isLearned'         => $isLearned,
            'learnedCount'      => $learnedCount,
            'totalKanjiOverall' => $totalKanjiOverall,
            'progressPercent'   => $progressPercent,
        ]);
    }

/**
     * Endpoint POST / AJAX: Toggle Status Telah Dipelajari (Hosting-Safe & Real-Time Stats)
     */
    public function toggleComplete(int $id): void
    {
        // Bersihkan output buffer agar tidak ada spasi/warning hosting yang mengotori JSON
        if (function_exists('ob_get_length') && ob_get_length()) {
            @ob_clean();
        }

        $userId = $this->getUserId();

        if (!$userId) {
            if ($this->isAjaxRequest()) {
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode([
                    'success' => false,
                    'message' => 'Anda harus login terlebih dahulu untuk menyimpan progres belajar.'
                ]);
                http_response_code(401);
                exit;
            }

            $this->redirect(BASE_URL . '/login');
            return;
        }

        $word = $this->dictionary->find($id);
        if (!$word || (int)($word['status'] ?? 0) !== ContentStatus::PUBLISHED) {
            if ($this->isAjaxRequest()) {
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode([
                    'success' => false,
                    'message' => 'Kosakata tidak ditemukan atau belum dipublikasikan.'
                ]);
                http_response_code(404);
                exit;
            }

            $this->redirect(BASE_URL . '/dictionary');
            return;
        }

        try {
            // Toggle di user_learning_progress
            $isLearned = $this->progress->saveProgress($userId, 'dictionary', $id, 'vocabulary');

            // Ambil statistik progress global/level terbaru untuk sinkronisasi real-time UI
            $currentLevel = $_GET['level'] ?? $_POST['level'] ?? 'ALL';
            $newStats = [];
            
            if (method_exists($this->dictionary, 'getProgressStats')) {
                $newStats = $this->dictionary->getProgressStats($userId, $currentLevel);
            } else {
                // Fallback manual penghitungan
                $learnedCount = $this->progress->countCompletedByUser($userId, 'dictionary', $currentLevel);
                $totalCount = method_exists($this->dictionary, 'countTotalByLevel') ? $this->dictionary->countTotalByLevel($currentLevel) : 0;
                $percentage = $totalCount > 0 ? round(($learnedCount / $totalCount) * 100) : 0;
                
                $newStats = [
                    'learned'    => $learnedCount,
                    'total'      => $totalCount,
                    'percentage' => $percentage
                ];
            }

            if ($this->isAjaxRequest()) {
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode([
                    'success'   => true,
                    'isLearned' => (bool)$isLearned,
                    'stats'     => $newStats, // <-- Dikirim agar progress bar ter-update real-time
                    'message'   => $isLearned ? 'Kosakata ditandai telah dipelajari.' : 'Tanda telah dipelajari dibatalkan.'
                ]);
                exit;
            }

            $referer = $_SERVER['HTTP_REFERER'] ?? (BASE_URL . '/dictionary');
            $this->redirect($referer);
        } catch (\Throwable $e) {
            if ($this->isAjaxRequest()) {
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode([
                    'success' => false,
                    'message' => 'Kesalahan sistem: ' . $e->getMessage()
                ]);
                http_response_code(500);
                exit;
            }
            $this->redirect(BASE_URL . '/dictionary');
        }
    }

    /**
     * Reset Progress
     */
    public function reset(): void
    {
        $userId = $this->getUserId();

        if (!$userId) {
            if ($this->isAjaxRequest()) {
                $this->json([
                    'success' => false,
                    'message' => 'Silakan login terlebih dahulu.'
                ], 401);
                return;
            }

            $this->redirect(BASE_URL . '/login');
            return;
        }

        $level = $_GET['level'] ?? 'ALL';

        if (strtoupper($level) === 'ALL') {
            $this->progressModel->resetAllProgress($userId, 'flashcard');
        } else {
            $this->progressModel->resetProgressByLevel($userId, $level);
        }

        if ($this->isAjaxRequest()) {
            $this->json([
                'success' => true,
                'message' => 'Progress berhasil di-reset.'
            ]);
            return;
        }

        $_SESSION['flash_message'] = "Progres pembelajaran " . ($level === 'ALL' ? "semua level" : "level $level") . " berhasil di-reset ke 0%.";
        $this->redirect(BASE_URL . '/flashcard?level=' . urlencode($level) . '&index=0');
    }

    private function isAjaxRequest(): bool
    {
        return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
               strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }
}