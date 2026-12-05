<?php

namespace App\Controllers;

use Core\Controller;
use App\Models\DashboardModel;

class DashboardController extends Controller
{
    private DashboardModel $dashboardModel;

    public function __construct()
    {
        // Instansiasi model user dashboard
        $this->dashboardModel = new DashboardModel();
    }

    public function index(): void
    {
        $loggedIn = function_exists('isLoggedIn') ? isLoggedIn() : false;
        $user     = function_exists('currentUser') ? currentUser() : null;
        
        // 1. Ambil ID User secara robust
        $userId = null;
        if ($loggedIn) {
            if (is_array($user)) {
                $userId = $user['id'] ?? $user['user_id'] ?? null;
            } elseif (is_object($user)) {
                $userId = $user->id ?? $user->user_id ?? null;
            }
            
            if (!$userId && isset($_SESSION['user_id'])) {
                $userId = $_SESSION['user_id'];
            }
        }

        // 2. Ambil statistik global (Bekerja sempurna untuk Guest & User Login)
        $globalStats = [
            'total_materi'        => $this->dashboardModel->getTotalMateri(),
            'total_quiz'          => $this->dashboardModel->getTotalQuiz(),
            'total_flashcard'     => $this->dashboardModel->getTotalFlashcard(),
            'total_vocab'         => $this->dashboardModel->getTotalVocab(),
            'total_howto'         => $this->dashboardModel->getTotalHowTo(),
            'total_articles'      => $this->dashboardModel->getTotalArticles(),
            'total_conversations' => $this->dashboardModel->getTotalConversations(),
        ];

        // 3. Ambil data progres personal jika user sudah login
        $userProgress = $userId ? $this->dashboardModel->getDashboard((int) $userId) : null;

        // Normalisasi data Quiz Stats
        $quizStatsRaw = $userProgress['quiz_stats'] ?? [];
        $quizStatsNormalized = [
            'total_score'        => (float)($quizStatsRaw['total_score'] ?? $quizStatsRaw['sum_score'] ?? 0),
            'max_possible_score' => (float)($quizStatsRaw['max_possible_score'] ?? $quizStatsRaw['max_score'] ?? 0),
            'avg_score'          => (float)($quizStatsRaw['avg_score'] ?? $quizStatsRaw['average_score'] ?? 0),
            'quiz_completed'     => (int)($quizStatsRaw['quiz_completed'] ?? $quizStatsRaw['completed'] ?? 0),
            'total_quizzes'      => (int)($quizStatsRaw['total_quizzes'] ?? $quizStatsRaw['total'] ?? $globalStats['total_quiz']),
        ];

        if (is_array($userProgress)) {
            $userProgress['quiz_stats'] = $quizStatsNormalized;
        }

        // 4. Susun snapshot data LENGKAP dengan fallback angka global jika Guest
        $snapshotData = [
            'materi_completed'     => (int)($userProgress['snapshot']['materi_completed'] ?? 0),
            'total_materi'         => (int)($userProgress['snapshot']['total_materi'] ?? $globalStats['total_materi']),
            'quiz_completed'       => (int)($userProgress['snapshot']['quiz_completed'] ?? 0),
            'total_quiz'           => (int)($userProgress['snapshot']['total_quiz'] ?? $globalStats['total_quiz']),
            'flashcard_learned'    => (int)($userProgress['snapshot']['flashcard_learned'] ?? 0),
            'total_flashcard'      => (int)($userProgress['snapshot']['total_flashcard'] ?? $globalStats['total_flashcard']),
            'vocab_learned'        => (int)($userProgress['snapshot']['vocab_learned'] ?? 0),
            'total_vocab'          => (int)($userProgress['snapshot']['total_vocab'] ?? $globalStats['total_vocab']),
            'howto_completed'      => (int)($userProgress['snapshot']['howto_completed'] ?? 0),
            'total_howto'          => (int)($userProgress['snapshot']['total_howto'] ?? $globalStats['total_howto']),
            'articles_completed'   => (int)($userProgress['snapshot']['articles_completed'] ?? 0),
            'total_articles'       => (int)($userProgress['snapshot']['total_articles'] ?? $globalStats['total_articles']),
            'conversations_read'   => (int)($userProgress['snapshot']['conversations_read'] ?? 0),
            'total_conversations'  => (int)($userProgress['snapshot']['total_conversations'] ?? $globalStats['total_conversations']),
        ];

        // Array $stats cadangan untuk kelengkapan view stats-counter.php
        $stats = [
            'total_materials'     => $snapshotData['total_materi'],
            'total_quizzes'       => $snapshotData['total_quiz'],
            'total_flashcards'    => $snapshotData['total_flashcard'],
            'total_vocab'         => $snapshotData['total_vocab'],
            'total_howto'         => $snapshotData['total_howto'],
            'total_articles'      => $snapshotData['total_articles'],
            'total_conversations' => $snapshotData['total_conversations'],
            'last_updated'        => null
        ];

        // 5. Flag komponen UI
        $showHero         = true;
        $showCommunity    = true;
        $showStatistics   = true;
        $showLearningMenu = true;

        // --- MANAJEMEN ASSET SPESIFIK HALAMAN ---
        $this->addStyle('css/pages/dashboard/dashboard.css');

        if ($showHero) {
            $this->addStyle('css/pages/dashboard/hero-showcase.css');
        }

        if ($showCommunity) {
            $this->addStyle('css/pages/dashboard/community.css');
        }

        if ($showStatistics) {
            $this->addStyle('css/pages/dashboard/stats-counter.css');
        }

        if ($showLearningMenu) {
            $this->addStyle('css/pages/dashboard/learning-menu.css');
        }

        if ($userProgress) {
            $this->addStyle('css/pages/dashboard/user-progress.css');
        }
$this->addStyle('css/pages/dashboard/user-progress.css');
        $this->addScript('js/pages/dashboard/hero-showcase.js');

        // 6. Susun data untuk View
        $data = [
            'pageTitle'        => 'Dashboard - EMU Japan',
            'showHero'         => $showHero,
            'showCommunity'    => $showCommunity,
            'showStatistics'   => $showStatistics,
            'showCTA'          => true,
            'showLearningMenu' => $showLearningMenu,
            'showAnnouncement' => $loggedIn,
            
            'loggedIn'         => $loggedIn,
            'user'             => $user,
            'userProgress'     => $userProgress,
            'dashboard'        => $userProgress,

            'continueLearning' => $userProgress['continue_learning'] ?? null,
            'snapshot'         => $snapshotData,
            'stats'            => $stats,
            'quizStats'        => $quizStatsNormalized,
            'recentTimeline'   => $userProgress['recent_timeline'] ?? [],
        ];

        // Render ke View
        $this->render('dashboard/index', $data);
    }
}