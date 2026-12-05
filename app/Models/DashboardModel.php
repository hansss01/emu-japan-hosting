<?php

namespace App\Models;

use Core\Model;

class DashboardModel extends Model
{
    /**
     * Mengambil seluruh paket data untuk Dashboard User
     */
    public function getDashboard(int $userId): array
    {
        return [
            'continue_learning' => $this->getContinueLearning($userId),
            'snapshot'          => $this->getLearningSnapshot($userId),
            'quiz_stats'        => $this->getQuizStatistics($userId),
            'recent_timeline'   => $this->getRecentActivity($userId)
        ];
    }

    public function getContinueLearning(int $userId): ?array
    {
        $userId = (int) $userId;
        if ($userId <= 0) return null;

        $sql = "SELECT module, item_id, last_viewed, completed_at 
                FROM user_learning_progress 
                WHERE user_id = {$userId} 
                ORDER BY COALESCE(completed_at, last_viewed) DESC 
                LIMIT 1";

        $res  = $this->query($sql);
        $data = $res ? $this->fetchOne($res) : null;

        if ($data) {
            $item = $this->resolveLearningItem($data['module'], (int)$data['item_id']);
            $time = $data['completed_at'] ?? $data['last_viewed'];

            return [
                'title'            => $item['title'],
                'url'              => $item['url'],
                'type'             => $this->translateModule($data['module']),
                'last_time'        => $this->formatTimeAgo($time),
                'progress_percent' => $this->calculateModulePercent($userId, $data['module'])
            ];
        }

        return null;
    }

    public function getLearningSnapshot(int $userId): array
    {
        $userId = (int) $userId;

        $materiComp  = $userId > 0 ? $this->getSingleCount("SELECT COUNT(*) as total FROM user_learning_progress WHERE user_id = {$userId} AND module = 'material' AND is_completed = 1") : 0;
        $quizComp    = $userId > 0 ? $this->getSingleCount("SELECT COUNT(DISTINCT quiz_id) as total FROM quiz_attempts WHERE user_id = {$userId} AND status = 'completed'") : 0;
        $fcComp      = $userId > 0 ? $this->getSingleCount("SELECT COUNT(*) as total FROM user_learning_progress WHERE user_id = {$userId} AND module = 'flashcard' AND is_completed = 1") : 0;
        $dictComp    = $userId > 0 ? $this->getSingleCount("SELECT COUNT(*) as total FROM user_learning_progress WHERE user_id = {$userId} AND module = 'dictionary' AND is_completed = 1") : 0;
        $howtoComp   = $userId > 0 ? $this->getSingleCount("SELECT COUNT(*) as total FROM user_learning_progress WHERE user_id = {$userId} AND module = 'howto' AND is_completed = 1") : 0;
        $articleComp = $userId > 0 ? $this->getSingleCount("SELECT COUNT(*) as total FROM user_learning_progress WHERE user_id = {$userId} AND module = 'article' AND is_completed = 1") : 0;
        $convComp    = $userId > 0 ? $this->getSingleCount("SELECT COUNT(*) as total FROM user_learning_progress WHERE user_id = {$userId} AND module = 'conversation' AND is_completed = 1") : 0;

        return [
            'materi_completed'     => $materiComp,
            'total_materi'         => $this->getTotalMateri(),
            'quiz_completed'       => $quizComp,
            'total_quiz'           => $this->getTotalQuiz(),
            'flashcard_learned'    => $fcComp,
            'total_flashcard'      => $this->getTotalFlashcard(),
            'vocab_learned'        => $dictComp,
            'total_vocab'          => $this->getTotalVocab(),
            'howto_completed'      => $howtoComp,
            'total_howto'          => $this->getTotalHowTo(),
            'articles_completed'   => $articleComp,
            'total_articles'       => $this->getTotalArticles(),
            'conversations_read'   => $convComp,
            'total_conversations'  => $this->getTotalConversations()
        ];
    }

    public function getQuizStatistics(int $userId): array
    {
        $userId = (int) $userId;

        if ($userId <= 0) {
            return [
                'total_score'        => 0,
                'max_possible_score' => 0,
                'avg_score'          => 0,
                'average_score'      => 0,
                'quiz_completed'     => 0,
                'total_quizzes'      => $this->getTotalQuiz()
            ];
        }

        $sql = "SELECT 
                    COUNT(DISTINCT quiz_id) AS quiz_completed,
                    COALESCE(SUM(best_score), 0) AS total_score,
                    COALESCE(AVG(best_score), 0) AS avg_score
                FROM (
                    SELECT quiz_id, MAX(score) AS best_score 
                    FROM quiz_attempts 
                    WHERE user_id = {$userId} 
                      AND (status = 'completed' OR score > 0)
                    GROUP BY quiz_id
                ) AS user_best_scores";

        $res = $this->query($sql);
        $row = $res ? $this->fetchOne($res) : [];

        $totalQuizzes     = $this->getTotalQuiz();
        $maxPossibleScore = $totalQuizzes * 100;

        $rawAvg        = (float)($row['avg_score'] ?? 0);
        $rawTotalScore = (float)($row['total_score'] ?? 0);

        return [
            'total_score'        => round($rawTotalScore, 1),
            'max_possible_score' => $maxPossibleScore,
            'avg_score'          => round($rawAvg, 1),
            'average_score'      => round($rawAvg, 1),
            'quiz_completed'     => (int) ($row['quiz_completed'] ?? 0),
            'total_quizzes'      => $totalQuizzes
        ];
    }

    public function getRecentActivity(int $userId): array
    {
        $userId = (int) $userId;
        if ($userId <= 0) return [];

        $sql = "SELECT module, item_id, is_completed, completed_at, last_viewed 
                FROM user_learning_progress 
                WHERE user_id = {$userId} 
                ORDER BY COALESCE(completed_at, last_viewed) DESC 
                LIMIT 10";

        $res = $this->query($sql);
        $activities = $res ? $this->fetchAll($res) : [];
        $formatted = [];

        if (!empty($activities)) {
            foreach ($activities as $act) {
                $item   = $this->resolveLearningItem($act['module'], (int)$act['item_id']);
                $time   = $act['completed_at'] ?? $act['last_viewed'];
                $prefix = (int)($act['is_completed'] ?? 0) ? 'Menyelesaikan' : 'Membuka';

                $formatted[] = [
                    'title'      => $item['title'],
                    'type'       => $prefix . ' ' . $this->translateModule($act['module']),
                    'icon_class' => $this->getModuleBootstrapIcon($act['module']),
                    'time'       => $this->formatTimeAgo($time)
                ];
            }
        }

        return $formatted;
    }

    private function calculateModulePercent(int $userId, string $module): int
    {
        $completed = 0;
        $total = 0;

        switch ($module) {
            case 'material':
                $completed = $this->getSingleCount("SELECT COUNT(*) as total FROM user_learning_progress WHERE user_id = {$userId} AND module = 'material' AND is_completed = 1");
                $total     = $this->getTotalMateri();
                break;

            case 'quiz':
                $completed = $this->getSingleCount("SELECT COUNT(DISTINCT quiz_id) as total FROM quiz_attempts WHERE user_id = {$userId} AND status = 'completed'");
                $total     = $this->getTotalQuiz();
                break;

            case 'flashcard':
                $completed = $this->getSingleCount("SELECT COUNT(*) as total FROM user_learning_progress WHERE user_id = {$userId} AND module = 'flashcard' AND is_completed = 1");
                $total     = $this->getTotalFlashcard();
                break;

            case 'dictionary':
                $completed = $this->getSingleCount("SELECT COUNT(*) as total FROM user_learning_progress WHERE user_id = {$userId} AND module = 'dictionary' AND is_completed = 1");
                $total     = $this->getTotalVocab();
                break;

            case 'howto':
                $completed = $this->getSingleCount("SELECT COUNT(*) as total FROM user_learning_progress WHERE user_id = {$userId} AND module = 'howto' AND is_completed = 1");
                $total     = $this->getTotalHowTo();
                break;

            case 'article':
                $completed = $this->getSingleCount("SELECT COUNT(*) as total FROM user_learning_progress WHERE user_id = {$userId} AND module = 'article' AND is_completed = 1");
                $total     = $this->getTotalArticles();
                break;

            case 'conversation':
                $completed = $this->getSingleCount("SELECT COUNT(*) as total FROM user_learning_progress WHERE user_id = {$userId} AND module = 'conversation' AND is_completed = 1");
                $total     = $this->getTotalConversations();
                break;
        }

        if ($total <= 0) return 0;

        return (int) round(($completed / $total) * 100);
    }

    private function resolveLearningItem(string $module, int $itemId): array
    {
        $result = ['title' => 'Konten Belajar', 'url' => '#'];

        switch ($module) {
            case 'material':
                $data = $this->fetchOne($this->query("SELECT title, slug FROM materials WHERE id = {$itemId}"));
                if ($data) {
                    $result['title'] = $data['title'];
                    $result['url']   = function_exists('url') ? url('materials/' . $data['slug']) : '/materials/' . $data['slug'];
                }
                break;

            case 'dictionary':
                $data = $this->fetchOne($this->query("SELECT japanese, meaning FROM dictionary WHERE id = {$itemId}"));
                if ($data) {
                    $result['title'] = $data['japanese'] . ' (' . $data['meaning'] . ')';
                    $result['url']   = function_exists('url') ? url('dictionary') : '/dictionary';
                }
                break;

            case 'flashcard':
                $data = $this->fetchOne($this->query("SELECT kanji, hiragana FROM flashcards WHERE id = {$itemId}"));
                if ($data) {
                    $title = $data['kanji'];
                    if (!empty($data['hiragana'])) {
                        $title .= ' (' . $data['hiragana'] . ')';
                    }
                    $result['title'] = $title;
                    $result['url']   = function_exists('url') ? url('flashcard') : '/flashcard';
                }
                break;

            case 'quiz':
                $data = $this->fetchOne($this->query("SELECT title, slug FROM quizzes WHERE id = {$itemId}"));
                if ($data) {
                    $result['title'] = $data['title'];
                    $result['url']   = function_exists('url') ? url('quiz/' . $data['slug']) : '/quiz/' . $data['slug'];
                }
                break;

            case 'howto':
                $data = $this->fetchOne($this->query("SELECT title, slug FROM how_to WHERE id = {$itemId}"));
                if ($data) {
                    $result['title'] = $data['title'];
                    $result['url']   = function_exists('url') ? url('how-to/' . $data['slug']) : '/how-to/' . $data['slug'];
                }
                break;

            case 'article':
                $data = $this->fetchOne($this->query("SELECT title, slug FROM articles WHERE id = {$itemId}"));
                if ($data) {
                    $result['title'] = $data['title'];
                    $result['url']   = function_exists('url') ? url('articles/' . $data['slug']) : '/articles/' . $data['slug'];
                }
                break;

            case 'conversation':
                $data = $this->fetchOne($this->query("SELECT title FROM conversations WHERE id = {$itemId}"));
                if ($data) {
                    $result['title'] = $data['title'];
                    $result['url']   = function_exists('url') ? url('conversation/' . $itemId) : '/conversation/' . $itemId;
                }
                break;
        }

        return $result;
    }

    private function getModuleBootstrapIcon(string $module): string
    {
        $map = [
            'material'     => 'bi-journal-bookmark-fill text-danger',
            'dictionary'   => 'bi-translate text-primary',
            'flashcard'    => 'bi-card-heading text-warning',
            'quiz'         => 'bi-patch-check-fill text-success',
            'howto'        => 'bi-compass-fill text-info',
            'article'      => 'bi-newspaper text-secondary',
            'conversation' => 'bi-chat-dots-fill text-purple'
        ];
        return $map[$module] ?? 'bi-file-earmark-text text-secondary';
    }

    private function translateModule(string $module): string
    {
        $map = [
            'material'     => 'Materi',
            'dictionary'   => 'Kamus',
            'flashcard'    => 'Flashcard',
            'quiz'         => 'Quiz',
            'howto'        => 'Panduan',
            'article'      => 'Artikel',
            'conversation' => 'Percakapan'
        ];
        return $map[$module] ?? 'Konten';
    }

    private function formatTimeAgo(?string $datetime): string
    {
        if (!$datetime) return 'Baru saja';
        $diff = time() - strtotime($datetime);

        if ($diff < 60) return 'Baru saja';
        if ($diff < 3600) return floor($diff / 60) . ' menit lalu';
        if ($diff < 86400) return floor($diff / 3600) . ' jam lalu';
        return floor($diff / 86400) . ' hari lalu';
    }

    private function getSingleCount(string $sql): int
    {
        try {
            $res = $this->query($sql);
            if (!$res) return 0;
            $row = $this->fetchOne($res);
            return (int) ($row['total'] ?? 0);
        } catch (\Throwable $e) {
            return 0;
        }
    }

    public function getTotalMateri(): int
    {
        return $this->getSingleCount("SELECT COUNT(*) as total FROM materials");
    }

    public function getTotalQuiz(): int
    {
        return $this->getSingleCount("SELECT COUNT(*) as total FROM quizzes");
    }

    public function getTotalFlashcard(): int
    {
        return $this->getSingleCount("SELECT COUNT(*) as total FROM flashcards");
    }

    public function getTotalVocab(): int
    {
        return $this->getSingleCount("SELECT COUNT(*) as total FROM dictionary");
    }

    public function getTotalHowTo(): int
    {
        $count = $this->getSingleCount("SELECT COUNT(*) as total FROM how_to");
        if ($count === 0) {
            $count = $this->getSingleCount("SELECT COUNT(*) as total FROM howtos");
        }
        return $count;
    }

    public function getTotalArticles(): int
    {
        return $this->getSingleCount("SELECT COUNT(*) as total FROM articles");
    }

    public function getTotalConversations(): int
    {
        return $this->getSingleCount("SELECT COUNT(*) as total FROM conversations");
    }
}