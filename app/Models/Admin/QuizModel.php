<?php

namespace App\Models\Admin;

use Core\Model;
use App\Constants\ContentStatus;

/**
 * Quiz Model - EMU Japan
 * File: app/Models/Admin/QuizModel.php
 */
class QuizModel extends Model
{
    /**
     * 1. AMBIL DAFTAR KUIS DENGAN PAGINASI & FILTER
     */
    public function getQuizzesPaginated(array $filters = [], int $page = 1, int $perPage = 10): array
    {
        $page    = max(1, $page);
        $perPage = max(1, $perPage);
        $offset  = ($page - 1) * $perPage;

        $where  = [];
        $params = [];

        if (!empty($filters['search'])) {
            $where[] = "(q.title LIKE :search OR q.description LIKE :search)";
            $params['search'] = '%' . trim($filters['search']) . '%';
        }

        if (!empty($filters['category_id'])) {
            $where[] = "q.category_id = :category_id";
            $params['category_id'] = (int) $filters['category_id'];
        }

        if (!empty($filters['level_id'])) {
            $where[] = "q.level_id = :level_id";
            $params['level_id'] = (int) $filters['level_id'];
        }

        if (isset($filters['status']) && $filters['status'] !== '' && $filters['status'] !== null) {
            $where[] = "q.status = :status";
            $params['status'] = (int) $filters['status'];
        }

        $whereSql = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";

        // Query Hitung Total Row
        $countQuery = "SELECT COUNT(q.id) AS total FROM quizzes q {$whereSql}";
        $totalRow   = $this->fetchPDO($countQuery, $params);
        $totalRows  = (int) ($totalRow['total'] ?? 0);

        // Query Data Kuis
        $dataQuery = "
            SELECT
                q.id,
                q.category_id,
                q.level_id,
                q.title,
                q.slug,
                q.description,
                q.total_questions AS target_questions,
                q.duration_minutes,
                q.is_shuffle_questions,
                q.is_shuffle_options,
                q.sort_order,
                q.status,
                q.created_at,
                q.updated_at,
                qc.name AS category_name,
                l.name AS level_name,
                COUNT(qq.id) AS actual_questions
            FROM quizzes q
            LEFT JOIN quiz_categories qc ON qc.id = q.category_id
            LEFT JOIN levels l ON l.id = q.level_id
            LEFT JOIN quiz_questions qq ON qq.quiz_id = q.id
            {$whereSql}
            GROUP BY
                q.id,
                q.category_id,
                q.level_id,
                q.title,
                q.slug,
                q.description,
                q.total_questions,
                q.duration_minutes,
                q.is_shuffle_questions,
                q.is_shuffle_options,
                q.sort_order,
                q.status,
                q.created_at,
                q.updated_at,
                qc.name,
                l.name
            ORDER BY q.sort_order ASC, q.id ASC
            LIMIT {$perPage} OFFSET {$offset}
        ";

        $quizzes = $this->fetchAllPDO($dataQuery, $params) ?: [];

        return [
            'data'         => $quizzes,
            'total_rows'   => $totalRows,
            'current_page' => $page,
            'per_page'     => $perPage,
            'total_pages'  => (int) ceil($totalRows / $perPage),
        ];
    }

    /**
     * 2. AMBIL DETAIL KUIS BY ID
     */
    public function getQuizById(int $id): ?array
    {
        $sql = "
            SELECT 
                q.id,
                q.category_id,
                q.level_id,
                q.title,
                q.slug,
                q.description,
                q.total_questions AS target_questions,
                q.duration_minutes,
                q.is_shuffle_questions,
                q.is_shuffle_options,
                q.sort_order,
                q.status,
                q.created_at,
                q.updated_at,
                qc.name AS category_name,
                l.name AS level_name,
                COUNT(qq.id) AS actual_questions
            FROM quizzes q
            LEFT JOIN quiz_categories qc ON qc.id = q.category_id
            LEFT JOIN levels l ON l.id = q.level_id
            LEFT JOIN quiz_questions qq ON qq.quiz_id = q.id
            WHERE q.id = :id
            GROUP BY q.id, q.category_id, q.level_id, q.title, q.slug, q.description, 
                     q.total_questions, q.duration_minutes, q.is_shuffle_questions, q.is_shuffle_options, 
                     q.sort_order, q.status, q.created_at, q.updated_at, qc.name, l.name
            LIMIT 1
        ";

        $quiz = $this->fetchPDO($sql, ['id' => $id]);
        return $quiz ?: null;
    }

    /**
     * 3. SIMPAN KUIS BARU + BULK QUESTIONS DALAM 1 TRANSACTION
     */
    public function createQuizWithQuestions(array $quizData, array $questions): int|false
    {
        try {
            if (method_exists($this, 'beginTransaction')) {
                $this->beginTransaction();
            }

            $sqlQuiz = "
                INSERT INTO quizzes (
                    category_id, level_id, title, slug, description, 
                    total_questions, duration_minutes, is_shuffle_questions, is_shuffle_options, 
                    sort_order, status, created_at, updated_at
                ) VALUES (
                    :category_id, :level_id, :title, :slug, :description, 
                    :total_questions, :duration_minutes, :is_shuffle_questions, :is_shuffle_options, 
                    :sort_order, :status, NOW(), NOW()
                )
            ";

            $executed = $this->executePDO($sqlQuiz, [
                'category_id'          => (int) $quizData['category_id'],
                'level_id'             => !empty($quizData['level_id']) ? (int) $quizData['level_id'] : null,
                'title'                => trim($quizData['title']),
                'slug'                 => trim($quizData['slug']),
                'description'          => !empty($quizData['description']) ? trim($quizData['description']) : null,
                'total_questions'      => (int) ($quizData['total_questions'] ?? count($questions)),
                'duration_minutes'     => (int) ($quizData['duration_minutes'] ?? 15),
                'is_shuffle_questions' => (int) ($quizData['is_shuffle_questions'] ?? 1),
                'is_shuffle_options'   => (int) ($quizData['is_shuffle_options'] ?? 1),
                'sort_order'           => (int) ($quizData['sort_order'] ?? 1),
                'status'               => (int) ($quizData['status'] ?? ContentStatus::DRAFT),
            ]);

            if (!$executed) {
                if (method_exists($this, 'rollBack')) $this->rollBack();
                return false;
            }

            $quizId = 0;
            if (property_exists($this, 'db') && $this->db instanceof \PDO) {
                $quizId = (int) $this->db->lastInsertId();
            } else {
                $lastRow = $this->fetchPDO("SELECT MAX(id) AS last_id FROM quizzes");
                $quizId  = (int) ($lastRow['last_id'] ?? 0);
            }

            if ($quizId <= 0) {
                if (method_exists($this, 'rollBack')) $this->rollBack();
                return false;
            }

            if (!empty($questions) && is_array($questions)) {
                $sqlQ = "
                    INSERT INTO quiz_questions (
                        quiz_id, question, option_a, option_b, option_c, option_d, 
                        correct_answer, explanation, sort_order, created_at, updated_at
                    ) VALUES (
                        :quiz_id, :question, :option_a, :option_b, :option_c, :option_d, 
                        :correct_answer, :explanation, :sort_order, NOW(), NOW()
                    )
                ";

                $order = 1;
                foreach ($questions as $q) {
                    $this->executePDO($sqlQ, [
                        'quiz_id'        => $quizId,
                        'question'       => trim($q['question']),
                        'option_a'       => trim($q['option_a']),
                        'option_b'       => trim($q['option_b']),
                        'option_c'       => trim($q['option_c']),
                        'option_d'       => trim($q['option_d']),
                        'correct_answer' => strtoupper(trim($q['correct_answer'] ?? 'A')),
                        'explanation'    => !empty($q['explanation']) ? trim($q['explanation']) : null,
                        'sort_order'     => $order++,
                    ]);
                }
            }

            if (method_exists($this, 'commit')) {
                $this->commit();
            }

            return $quizId;

        } catch (\Throwable $e) {
            if (method_exists($this, 'rollBack')) {
                $this->rollBack();
            }
            error_log('[EMU Japan Exception] Quiz Create Error: ' . $e->getMessage());
            $_SESSION['debug_db_error'] = $e->getMessage();
            return false;
        }
    }

    /**
     * 4. UPDATE DATA KUIS
     */
    public function updateQuiz(int $id, array $quizData): bool
    {
        $sql = "
            UPDATE quizzes
            SET category_id          = :category_id,
                level_id             = :level_id,
                title                = :title,
                slug                 = :slug,
                description          = :description,
                total_questions      = :total_questions,
                duration_minutes     = :duration_minutes,
                is_shuffle_questions = :is_shuffle_questions,
                is_shuffle_options   = :is_shuffle_options,
                status               = :status,
                updated_at           = NOW()
            WHERE id = :id
        ";

        return $this->executePDO($sql, [
            'id'                   => $id,
            'category_id'          => (int) $quizData['category_id'],
            'level_id'             => !empty($quizData['level_id']) ? (int) $quizData['level_id'] : null,
            'title'                => trim($quizData['title']),
            'slug'                 => trim($quizData['slug']),
            'description'          => !empty($quizData['description']) ? trim($quizData['description']) : null,
            'total_questions'      => (int) ($quizData['total_questions'] ?? 20),
            'duration_minutes'     => (int) ($quizData['duration_minutes'] ?? 15),
            'is_shuffle_questions' => (int) ($quizData['is_shuffle_questions'] ?? 1),
            'is_shuffle_options'   => (int) ($quizData['is_shuffle_options'] ?? 1),
            'status'               => (int) ($quizData['status'] ?? ContentStatus::DRAFT),
        ]);
    }

    /**
     * 5. UPDATE SAKLAR TOGGLE SETTING VIA AJAX
     */
    public function updateToggleSetting(int $id, string $field, int $value): bool
    {
        $allowedFields = ['is_shuffle_questions', 'is_shuffle_options'];
        if (!in_array($field, $allowedFields, true)) {
            return false;
        }

        $sql = "UPDATE quizzes SET {$field} = :val, updated_at = NOW() WHERE id = :id";
        return $this->executePDO($sql, ['val' => $value, 'id' => $id]);
    }

    /**
     * 6. HAPUS KUIS
     */
    public function deleteQuiz(int $id): bool
    {
        return $this->executePDO("DELETE FROM quizzes WHERE id = :id", ['id' => $id]);
    }

    /**
     * 7. AMBIL KUIS DALAM SCOPE KATEGORI (UNTUK PREVIEW SORT ORDER REALTIME)
     */
    public function getQuizzesInScope(?int $categoryId): array
    {
        if ($categoryId !== null && $categoryId > 0) {
            $sql = "SELECT id, title, sort_order FROM quizzes WHERE category_id = :category_id ORDER BY sort_order ASC";
            return $this->fetchAllPDO($sql, ['category_id' => $categoryId]) ?: [];
        }

        return [];
    }

    /**
     * 8. AMBIL SELURUH MASTER LEVEL JLPT
     */
    public function getAllLevels(): array
    {
        $sql = "SELECT id, name FROM levels ORDER BY id ASC";
        return $this->fetchAllPDO($sql) ?: [];
    }

    /**
     * 9. KPI SUMMARY KUIS
     */
    public function getQuizKpiSummary(): array
    {
        $sql = "
            SELECT 
                COUNT(id) AS total_quizzes,
                SUM(CASE WHEN status = 1 THEN 1 ELSE 0 END) AS total_published,
                SUM(CASE WHEN status = 0 THEN 1 ELSE 0 END) AS total_draft
            FROM quizzes
        ";
        $row = $this->fetchPDO($sql);

        return [
            'total_quizzes'   => (int) ($row['total_quizzes'] ?? 0),
            'total_published' => (int) ($row['total_published'] ?? 0),
            'total_draft'     => (int) ($row['total_draft'] ?? 0),
        ];
    }

    /**
     * 10. STATISTIK KUIS
     */
    public function getQuizStatistics(int $id): array
    {
        return [
            'total_attempts' => 0,
            'avg_score'      => 0,
            'pass_rate'      => 0
        ];
    }

    /**
     * 11. ATTEMPTS ATTEMPTED BY USERS
     */
    public function getQuizAttempts(int $limit = 10, int $offset = 0, ?int $quizId = null): array
    {
        return [];
    }

    /**
     * 12. RECENT ATTEMPTS
     */
    public function getRecentAttempts(int $limit = 5): array
    {
        return [];
    }
}