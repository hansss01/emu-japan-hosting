<?php

namespace App\Models;

use Core\Model;
use PDO;
use App\Constants\ContentStatus;

/**
 * ============================================================
 * EMU Japan Web
 * File        : app/Models/QuizModel.php
 * Deskripsi   : Model Data Kuis & Pengerjaan (Refactored Sesuai Database Schema)
 * ============================================================
 */
class QuizModel extends Model
{
    /* ============================================================
        METHOD ADMIN / MANAGEMENT
    ============================================================ */

    public function count(): int
    {
        $sql = "SELECT COUNT(*) AS total FROM quizzes";
        $row = $this->fetchPDO($sql);
        return (int)($row['total'] ?? 0);
    }

    public function all(): array
    {
        $sql = "SELECT q.*, qc.name AS category_name, l.name AS level_name
                FROM quizzes q
                LEFT JOIN quiz_categories qc ON qc.id = q.category_id
                LEFT JOIN levels l ON l.id = q.level_id
                ORDER BY q.id DESC";
        return $this->fetchAllPDO($sql);
    }

    public function recent(int $limit = 5): array
    {
        $sql = "SELECT q.*, qc.name AS category_name
                FROM quizzes q
                LEFT JOIN quiz_categories qc ON qc.id = q.category_id
                ORDER BY q.id DESC
                LIMIT :limit";

        $stmt = self::$pdo->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $sql = "SELECT q.*, qc.name AS category_name, l.name AS level_name
                FROM quizzes q
                LEFT JOIN quiz_categories qc ON qc.id = q.category_id
                LEFT JOIN levels l ON l.id = q.level_id
                WHERE q.id = ?
                LIMIT 1";
        $result = $this->fetchPDO($sql, [$id]);
        return $result ?: null;
    }

    public function create(array $data): bool
    {
        $sql = "INSERT INTO quizzes (category_id, level_id, title, slug, description, duration_minutes, sort_order, status, created_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())";

        $params = [
            (int)($data['category_id'] ?? 0),
            (int)($data['level_id'] ?? 0),
            $data['title'] ?? '',
            $data['slug'] ?? '',
            $data['description'] ?? '',
            (int)($data['duration_minutes'] ?? $data['time_limit_minutes'] ?? 10),
            (int)($data['sort_order'] ?? 1),
            (int)($data['status'] ?? ContentStatus::DRAFT)
        ];

        return (bool)$this->queryPDO($sql, $params);
    }

    public function update(int $id, array $data): bool
    {
        $sql = "UPDATE quizzes SET
                    category_id = ?,
                    level_id = ?,
                    title = ?,
                    slug = ?,
                    description = ?,
                    duration_minutes = ?,
                    sort_order = ?,
                    status = ?
                WHERE id = ?";

        $params = [
            (int)($data['category_id'] ?? 0),
            (int)($data['level_id'] ?? 0),
            $data['title'] ?? '',
            $data['slug'] ?? '',
            $data['description'] ?? '',
            (int)($data['duration_minutes'] ?? $data['time_limit_minutes'] ?? 10),
            (int)($data['sort_order'] ?? 1),
            (int)($data['status'] ?? ContentStatus::DRAFT),
            $id
        ];

        return (bool)$this->queryPDO($sql, $params);
    }

    public function delete(int $id): bool
    {
        $sql = "DELETE FROM quizzes WHERE id = ?";
        return (bool)$this->queryPDO($sql, [$id]);
    }

    /* ============================================================
        ATTEMPT MANAGEMENT (quiz_attempts)
    ============================================================ */

    public function createAttempt(int $userId, int $quizId): int
    {
        $sql = "INSERT INTO quiz_attempts
                (user_id, quiz_id, status, score, total_questions, correct_answers, wrong_answers, duration_seconds, started_at, created_at)
                VALUES (?, ?, 'in_progress', 0, 0, 0, 0, 0, NOW(), NOW())";

        $this->queryPDO($sql, [$userId, $quizId]);
        return (int)self::$pdo->lastInsertId();
    }

    public function finishAttempt(
        int $attemptId,
        float $score,
        int $totalQuestions,
        int $correctCount,
        int $wrongCount,
        int $durationSeconds
    ): bool {
        $sql = "UPDATE quiz_attempts
                SET status = 'completed',
                    score = ?,
                    total_questions = ?,
                    correct_answers = ?,
                    wrong_answers = ?,
                    duration_seconds = ?,
                    finished_at = NOW(),
                    updated_at = NOW()
                WHERE id = ?";

        $params = [$score, $totalQuestions, $correctCount, $wrongCount, $durationSeconds, $attemptId];
        return (bool)$this->queryPDO($sql, $params);
    }

    public function getAttempt(int $attemptId, int $userId): ?array
    {
        $sql = "SELECT * FROM quiz_attempts
                WHERE id = ? AND user_id = ?
                LIMIT 1";

        $result = $this->fetchPDO($sql, [$attemptId, $userId]);
        return $result ?: null;
    }

    /* ============================================================
        HERO BANNER & OVERALL PROGRESS
    ============================================================ */

    public function getOverallProgress(?int $userId = null): array
    {
        $rowTotal = $this->fetchPDO("SELECT COUNT(*) AS total FROM quizzes WHERE status = ?", [ContentStatus::PUBLISHED]);
        $totalQuiz = (int)($rowTotal['total'] ?? 0);
        $maxScore  = $totalQuiz * 100;

        if (!$userId) {
            return [
                'completed'         => 0,
                'total'             => $totalQuiz,
                'progress'          => 0,
                'completion_rate'   => 0,
                'average_score'     => 0.0,
                'avg_score'         => 0.0,
                'total_score'       => 0.0,
                'max_score'         => $maxScore,
                'accumulation_rate' => 0
            ];
        }

        $sql = "SELECT 
                    (SELECT COUNT(DISTINCT qa.quiz_id) 
                     FROM quiz_attempts qa 
                     JOIN quizzes q ON q.id = qa.quiz_id 
                     WHERE qa.user_id = :uid1 AND qa.status = 'completed' AND q.status = :pub1) AS completed_count,

                    (SELECT SUM(max_s) FROM (
                        SELECT MAX(qa.score) AS max_s 
                        FROM quiz_attempts qa 
                        JOIN quizzes q ON q.id = qa.quiz_id 
                        WHERE qa.user_id = :uid2 AND qa.status = 'completed' AND q.status = :pub2 
                        GROUP BY qa.quiz_id
                    ) AS t) AS sum_score,

                    (SELECT AVG(max_s) FROM (
                        SELECT MAX(qa.score) AS max_s 
                        FROM quiz_attempts qa 
                        JOIN quizzes q ON q.id = qa.quiz_id 
                        WHERE qa.user_id = :uid3 AND qa.status = 'completed' AND q.status = :pub3 
                        GROUP BY qa.quiz_id
                    ) AS t) AS avg_score";

        $res = $this->fetchPDO($sql, [
            ':uid1' => $userId,
            ':pub1' => ContentStatus::PUBLISHED,
            ':uid2' => $userId,
            ':pub2' => ContentStatus::PUBLISHED,
            ':uid3' => $userId,
            ':pub3' => ContentStatus::PUBLISHED,
        ]);

        $completedCount   = (int)($res['completed_count'] ?? 0);
        $totalScore       = (float)($res['sum_score'] ?? 0);
        $averageScore     = round((float)($res['avg_score'] ?? 0), 1);
        $completionRate   = $totalQuiz > 0 ? (int)round(($completedCount / $totalQuiz) * 100) : 0;
        $accumulationRate = $maxScore > 0 ? (int)round(($totalScore / $maxScore) * 100) : 0;

        return [
            'completed'         => $completedCount,
            'total'             => $totalQuiz,
            'progress'          => $completionRate,
            'completion_rate'   => $completionRate,
            'average_score'     => $averageScore,
            'avg_score'         => $averageScore,
            'total_score'       => $totalScore,
            'max_score'         => $maxScore,
            'accumulation_rate' => $accumulationRate
        ];
    }

    /* ============================================================
        LEVEL + CATEGORY DATA & PROGRESS (REFACTORED)
    ============================================================ */

    public function getLevelsWithCategories(
        ?int $userId = null,
        $selectedLevel = null,
        string $selectedProgress = 'all'
    ): array {
        $sqlLevels = "SELECT * FROM levels WHERE status = 1";
        $params    = [];

        if (!empty($selectedLevel)) {
            $sqlLevels .= " AND (id = :level_id OR slug = :level_slug)";
            $params['level_id']   = $selectedLevel;
            $params['level_slug'] = is_string($selectedLevel) ? strtolower($selectedLevel) : '';
        }

        $sqlLevels .= " ORDER BY sort_order ASC, id ASC";
        $levels = $this->fetchAllPDO($sqlLevels, $params);

        $allLevels = [];
        foreach ($levels as $level) {
            $categories = $this->getCategories((int)$level['id'], $userId, $selectedProgress);
            
            // Masukkan level ke tampilan hanya jika memiliki kategori / kuis valid
            if (!empty($categories)) {
                $level['categories'] = $categories;
                $allLevels[] = $level;
            }
        }

        return $allLevels;
    }

    public function getCategories(
        $levelParam = null, 
        ?int $userId = null, 
        string $selectedProgress = 'all'
    ): array {
        $levelId = null;

        if (is_array($levelParam)) {
            $levelId = (int)($levelParam['id'] ?? 0);
        } elseif (is_numeric($levelParam) && $levelParam > 0) {
            $levelId = (int)$levelParam;
        }

        // Ambil level_id terkecil sebagai level default (N5 dengan ID = 1)
        $minLevelRow = $this->fetchPDO("SELECT MIN(id) AS min_id FROM levels WHERE status = 1");
        $defaultLevelId = (int)($minLevelRow['min_id'] ?? 1);

        if (!$levelId || $levelId <= 0) {
            $sql = "SELECT c.* FROM quiz_categories c WHERE c.status = 1 ORDER BY c.sort_order ASC, c.id ASC";
            $categoryList = $this->fetchAllPDO($sql);
        } else {
            // Ambil kategori yang kuisnya berada pada level_id ini.
            // Kategori tanpa kuis (q.id IS NULL) HANYA ditampilkan di level default (N5) agar tidak terduplikasi ke N4-N1.
            $sql = "SELECT DISTINCT c.* 
                    FROM quiz_categories c
                    LEFT JOIN quizzes q ON q.category_id = c.id AND q.status = :published_status
                    WHERE c.status = 1 
                      AND (
                          q.level_id = :level_id 
                          OR (q.id IS NULL AND :is_default = 1)
                      )
                    ORDER BY c.sort_order ASC, c.id ASC";

            $categoryList = $this->fetchAllPDO($sql, [
                'published_status' => ContentStatus::PUBLISHED,
                'level_id'         => $levelId,
                'is_default'       => ($levelId === $defaultLevelId) ? 1 : 0
            ]);
        }

        $categories = [];
        foreach ($categoryList as $category) {
            $categoryId = (int)$category['id'];

            // Pass levelId ke getQuizzes agar kuis difilter spesifik sesuai level
            $allQuizzes = $this->getQuizzes($categoryId, $userId, 'all', $levelId);
            $totalQuiz  = count($allQuizzes);

            $completedQuiz = 0;
            $totalScore    = 0.0;

            foreach ($allQuizzes as $q) {
                $isCompleted = !empty($q['is_completed']);

                if ($isCompleted) {
                    $completedQuiz++;
                    $score = (float)($q['best_score'] ?? $q['score'] ?? 0);
                    $totalScore += $score;
                }
            }

            $completedMaxScore = $completedQuiz * 100;
            $averageScore   = $completedQuiz > 0 ? round($totalScore / $completedQuiz, 1) : 0.0;
            $completionRate = $totalQuiz > 0 ? (int)round(($completedQuiz / $totalQuiz) * 100) : 0;

            $category['total_quiz']          = $totalQuiz;
            $category['completed_quiz']      = $completedQuiz;
            $category['progress_ratio_text'] = "{$completedQuiz}/{$totalQuiz}";
            $category['completion_rate']     = $completionRate;
            
            $category['total_score']         = (float)$totalScore;
            $category['completed_max_score'] = $completedMaxScore; 
            $category['score_ratio_text']    = "{$totalScore}/{$completedMaxScore}";
            $category['average_score']       = (float)$averageScore;
            $category['avg_score']           = (float)$averageScore;

            if ($selectedProgress === 'completed') {
                $category['quizzes'] = array_values(array_filter($allQuizzes, fn($q) => !empty($q['is_completed'])));
            } elseif ($selectedProgress === 'uncompleted') {
                $category['quizzes'] = array_values(array_filter($allQuizzes, fn($q) => empty($q['is_completed'])));
            } else {
                $category['quizzes'] = $allQuizzes;
            }

            if ($selectedProgress !== 'all' && empty($category['quizzes'])) {
                continue;
            }

            $categories[] = $category;
        }

        return $categories;
    }

    private function getQuizzes(int $categoryId, ?int $userId = null, string $selectedProgress = 'all', ?int $levelId = null): array
    {
        $quizzes = [];

        $sql = "SELECT * FROM quizzes WHERE category_id = ? AND status = ?";
        $params = [$categoryId, ContentStatus::PUBLISHED];

        if ($levelId && $levelId > 0) {
            $sql .= " AND level_id = ?";
            $params[] = $levelId;
        }

        $sql .= " ORDER BY sort_order ASC, id ASC";
        $quizList = $this->fetchAllPDO($sql, $params);

        foreach ($quizList as $quiz) {
            $quizId = (int)$quiz['id'];

            $bestScore   = 0.0;
            $attempts    = 0;
            $isCompleted = false;

            if ($userId) {
                $statSql = "SELECT 
                                COALESCE(MAX(score), 0) AS best_score,
                                COUNT(id) AS attempts,
                                SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_attempts
                            FROM quiz_attempts
                            WHERE quiz_id = ? AND user_id = ?";

                $stat = $this->fetchPDO($statSql, [$quizId, $userId]);

                $bestScore   = (float)($stat['best_score'] ?? 0);
                $attempts    = (int)($stat['attempts'] ?? 0);
                $isCompleted = ((int)($stat['completed_attempts'] ?? 0)) > 0;
            }

            $quiz['best_score']   = $bestScore;
            $quiz['score']        = $bestScore;
            $quiz['attempts']     = $attempts;
            $quiz['is_completed'] = $isCompleted;

            if ($selectedProgress == 'completed' && !$isCompleted) {
                continue;
            }
            if ($selectedProgress == 'uncompleted' && $isCompleted) {
                continue;
            }

            $quizzes[] = $quiz;
        }

        return $quizzes;
    }

    /* ============================================================
        STATISTIK & RIWAYAT USER
    ============================================================ */

    public function getQuizStatistic(int $quizId, ?int $userId = null): array
    {
        if (!$userId) {
            return [
                'best_score'     => 0.0,
                'total_attempts' => 0,
                'last_attempt'   => null,
                'status'         => 'Belum Pernah'
            ];
        }

        $sql = "SELECT
                    MAX(score) AS best_score,
                    COUNT(*) AS total_attempts,
                    MAX(created_at) AS last_attempt
                FROM quiz_attempts
                WHERE quiz_id = ? AND user_id = ? AND status = 'completed'";

        $row = $this->fetchPDO($sql, [$quizId, $userId]);

        $bestScore     = (float)($row['best_score'] ?? 0);
        $totalAttempts = (int)($row['total_attempts'] ?? 0);

        return [
            'best_score'     => $bestScore,
            'total_attempts' => $totalAttempts,
            'last_attempt'   => $row['last_attempt'],
            'status'         => $totalAttempts > 0 ? 'Selesai' : 'Belum Pernah'
        ];
    }

    public function getAttemptHistory(int $quizId, ?int $userId = null): array
    {
        if (!$userId) {
            return [];
        }

        $sql = "SELECT id, score, created_at
                FROM quiz_attempts
                WHERE quiz_id = ? AND user_id = ? AND status = 'completed'
                ORDER BY created_at DESC";

        return $this->fetchAllPDO($sql, [$quizId, $userId]);
    }

    public function findBySlug(string $slug): ?array
    {
        $sql = "SELECT q.*, qc.name AS category_name, l.name AS level_name
                FROM quizzes q
                LEFT JOIN quiz_categories qc ON qc.id = q.category_id
                LEFT JOIN levels l ON l.id = q.level_id
                WHERE q.slug = ? AND q.status = ?
                LIMIT 1";

        $result = $this->fetchPDO($sql, [$slug, ContentStatus::PUBLISHED]);
        return $result ?: null;
    }

    public function getQuestions(int $quizId): array
    {
        $sql = "SELECT * FROM quiz_questions WHERE quiz_id = ? ORDER BY sort_order ASC";
        return $this->fetchAllPDO($sql, [$quizId]);
    }

    public function getSidebarQuiz(int $levelId, ?int $userId = null, int $activeQuizId = 0): array
    {
        $sidebar = [];

        $sqlCategory = "SELECT DISTINCT c.* 
                        FROM quiz_categories c
                        LEFT JOIN quizzes q ON q.category_id = c.id
                        WHERE (q.level_id = :level_id OR q.level_id IS NULL) AND c.status = 1 
                        ORDER BY c.sort_order ASC, c.id ASC";
        $categories = $this->fetchAllPDO($sqlCategory, ['level_id' => $levelId]);

        foreach ($categories as $category) {
            $item = [
                'id'      => $category['id'],
                'name'    => $category['name'],
                'quizzes' => []
            ];

            $sqlQuiz = "SELECT * FROM quizzes WHERE category_id = ? AND level_id = ? AND status = ? ORDER BY sort_order ASC, id ASC";
            $quizResult = $this->fetchAllPDO($sqlQuiz, [$category['id'], $levelId, ContentStatus::PUBLISHED]);

            foreach ($quizResult as $quiz) {
                $qStat = $this->getQuizStatistic((int)$quiz['id'], $userId);

                $item['quizzes'][] = [
                    'id'        => $quiz['id'],
                    'title'     => $quiz['title'],
                    'slug'      => $quiz['slug'],
                    'score'     => $qStat['best_score'],
                    'completed' => $qStat['total_attempts'] > 0,
                    'active'    => $quiz['id'] == $activeQuizId
                ];
            }

            $sidebar[] = $item;
        }

        return $sidebar;
    }

    /* ============================================================
        ATTEMPT QUESTION ANSWERS (quiz_attempt_answers)
    ============================================================ */

    public function saveAttemptQuestionState(array $data): bool
    {
        $sql = "INSERT INTO quiz_attempt_answers
                (attempt_id, question_id, question_order, shuffled_options, computed_correct_answer, created_at)
                VALUES (?, ?, ?, ?, ?, NOW())";

        $params = [
            $data['attempt_id'],
            $data['question_id'],
            $data['question_order'],
            $data['shuffled_options'],
            $data['computed_correct_answer']
        ];

        return (bool)$this->queryPDO($sql, $params);
    }

    public function updateAttemptAnswer(int $attemptId, int $questionId, ?string $selectedAnswer, int $isCorrect): bool
    {
        $sql = "UPDATE quiz_attempt_answers
                SET selected_answer = ?, is_correct = ?, updated_at = NOW()
                WHERE attempt_id = ? AND question_id = ?";

        $params = [$selectedAnswer, $isCorrect, $attemptId, $questionId];
        return (bool)$this->queryPDO($sql, $params);
    }

    public function getAttemptQuestionsWithState(int $attemptId): array
    {
        $sql = "SELECT q.*, 
                       q.id AS id,
                       a.question_id AS question_id,
                       a.question_order, 
                       a.shuffled_options, 
                       a.computed_correct_answer
                FROM quiz_attempt_answers a
                JOIN quiz_questions q ON q.id = a.question_id
                WHERE a.attempt_id = ?
                ORDER BY a.question_order ASC";

        $results = $this->fetchAllPDO($sql, [$attemptId]);

        foreach ($results as &$row) {
            if (!empty($row['shuffled_options']) && is_string($row['shuffled_options'])) {
                $row['shuffled_options'] = json_decode($row['shuffled_options'], true) ?: [];
            }
        }
        unset($row);

        return $results;
    }

    public function getReviewQuestionsOrdered(int $attemptId): array
    {
        $sql = "SELECT
                    q.*,
                    q.id AS id,
                    a.question_id AS question_id,
                    a.computed_correct_answer AS correct_answer,
                    a.selected_answer,
                    a.is_correct,
                    a.shuffled_options,
                    a.question_order
                FROM quiz_attempt_answers a
                JOIN quiz_questions q ON q.id = a.question_id
                WHERE a.attempt_id = ?
                ORDER BY a.question_order ASC";

        $results = $this->fetchAllPDO($sql, [$attemptId]);

        foreach ($results as &$row) {
            if (!empty($row['shuffled_options']) && is_string($row['shuffled_options'])) {
                $row['shuffled_options'] = json_decode($row['shuffled_options'], true) ?: [];
            }
        }
        unset($row);

        return $results;
    }

    /* ============================================================
        METHOD TAMBAHAN UNTUK PUBLIC CATEGORY & LIST PAGE
    ============================================================ */

    /**
     * Ambil data kategori berdasarkan slug
     */
    public function getCategoryBySlug(string $slug): ?array
    {
        $sql = "SELECT c.* 
                FROM quiz_categories c 
                WHERE c.slug = :slug 
                LIMIT 1";

        $result = $this->fetchPDO($sql, ['slug' => $slug]);
        return $result ?: null;
    }

    /**
     * Ambil daftar kuis berdasarkan ID Kategori + Status Progress User
     */
    public function getQuizzesByCategoryId(int $categoryId, ?int $userId = null): array
    {
        $statusPublished = ContentStatus::PUBLISHED;

        $sql = "SELECT q.*, 
                (SELECT COALESCE(MAX(qa.score), 0) 
                 FROM quiz_attempts qa 
                 WHERE qa.quiz_id = q.id AND qa.user_id = :user_id1 AND qa.status = 'completed') AS best_score,
                (SELECT COUNT(*) 
                 FROM quiz_attempts qa 
                 WHERE qa.quiz_id = q.id AND qa.user_id = :user_id2 AND qa.status = 'completed') AS is_completed
                FROM quizzes q 
                WHERE q.category_id = :category_id AND q.status = :status
                ORDER BY q.sort_order ASC, q.id ASC";

        return $this->fetchAllPDO($sql, [
            'category_id' => $categoryId,
            'user_id1'    => $userId ?? 0,
            'user_id2'    => $userId ?? 0,
            'status'      => $statusPublished
        ]);
    }
}