<?php

namespace App\Controllers;

use Core\Controller;
use App\Models\ArticleModel;
use App\Models\LearningProgressModel;

class ArticlesController extends Controller
{
    private ArticleModel $articleModel;
    private LearningProgressModel $progressModel;

    public function __construct()
    {
        if (method_exists(parent::class, '__construct')) {
            parent::__construct();
        }

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $this->articleModel  = new ArticleModel();
        $this->progressModel = new LearningProgressModel();
    }

    /**
     * Helper untuk mengambil User ID dari session
     */
    private function getUserId(): ?int
    {
        return $_SESSION['user_id'] 
            ?? $_SESSION['user']['id'] 
            ?? null;
    }

    /**
     * Halaman Katalog Artikel Publik (/articles)
     */
    public function index(): void
    {
        $userId   = $this->getUserId();
        $articles = $this->articleModel->getPublishedArticles($userId);
        $progress = $this->articleModel->getOverallProgress($userId);

        $v = time();

        $this->addStyle("css/pages/articles/articles.css?v={$v}");
        $this->addScript("js/pages/articles/articles.js?v={$v}");

        $this->render('articles/index', [
            'pageTitle'         => 'Artikel Bahasa Jepang - EMU Japan',
            'articles'          => $articles,
            'totalArticles'     => $progress['total'],
            'completedArticles' => $progress['completed'],
            'articlePercent'    => $progress['progress']
        ]);
    }

    /**
     * Halaman Detail Artikel Multi-Level (/articles/{slug})
     */
    public function show(string $slug): void
    {
        $userId  = $this->getUserId();
        $article = $this->articleModel->getPublishedArticleBySlug($slug, $userId);

        if (!$article) {
            $this->redirect(BASE_URL . '/articles');
            return;
        }

        $contents   = $this->articleModel->getArticleContents((int)$article['id']);
        $vocabulary = $this->articleModel->getArticleVocabulary((int)$article['id']);

        $v = time();
        $this->addStyle("css/pages/articles/articles.css?v={$v}");
        $this->addScript("js/pages/articles/articles.js?v={$v}");

        $data = [
            'pageTitle'  => $article['title'] . ' - EMU Japan',
            'article'    => $article,
            'contents'   => $contents,
            'vocabulary' => $vocabulary
        ];

        $this->render('articles/show', $data);
    }

    /**
     * Endpoint POST / AJAX: Toggle Status Belajar Artikel (Hosting-Safe)
     */
    public function toggleComplete(int $id): void
    {
        // 1. Bersihkan output buffer agar tidak ada spasi/warning hosting yang mengotori JSON
        if (function_exists('ob_get_length') && ob_get_length()) {
            @ob_clean();
        }

        $userId = $this->getUserId();

        if (!$userId) {
            if ($this->isAjaxRequest()) {
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode([
                    'success' => false,
                    'message' => 'Silakan login terlebih dahulu untuk menyimpan progres belajar.'
                ]);
                http_response_code(401);
                exit;
            }

            $this->redirect(BASE_URL . '/login');
            return;
        }

        if ($id <= 0) {
            if ($this->isAjaxRequest()) {
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode([
                    'success' => false,
                    'message' => 'ID artikel tidak valid.'
                ]);
                http_response_code(400);
                exit;
            }

            $this->redirect(BASE_URL . '/articles');
            return;
        }

        try {
            $isLearned = $this->progressModel->saveProgress(
                $userId,
                'article',
                $id,
                'article'
            );

            $stats = $this->articleModel->getOverallProgress($userId);

            if ($this->isAjaxRequest()) {
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode([
                    'success'   => true,
                    'isLearned' => (bool)$isLearned,
                    'message'   => $isLearned
                        ? 'Artikel ditandai telah dipelajari.'
                        : 'Tanda dipelajari dibatalkan.',
                    'stats'     => [
                        'total'     => (int)$stats['total'],
                        'completed' => (int)$stats['completed'],
                        'progress'  => (int)$stats['progress']
                    ]
                ]);
                exit;
            }

            $referer = $_SERVER['HTTP_REFERER'] ?? (BASE_URL . '/articles');
            $this->redirect($referer);

        } catch (\Throwable $e) {
            error_log('[ArticlesController::toggleComplete] Error: ' . $e->getMessage());

            if ($this->isAjaxRequest()) {
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode([
                    'success' => false,
                    'message' => 'Gagal menyimpan progres artikel: ' . $e->getMessage()
                ]);
                http_response_code(500);
                exit;
            }

            $this->redirect($_SERVER['HTTP_REFERER'] ?? (BASE_URL . '/articles'));
        }
    }

    /**
     * Helper Deteksi Request AJAX
     */
    private function isAjaxRequest(): bool
    {
        return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
               strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }
}