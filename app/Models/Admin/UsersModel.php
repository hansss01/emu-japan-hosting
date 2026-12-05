<?php

namespace App\Models\Admin;

use Core\Model;

class UsersModel extends Model
{
    /**
     * =========================================================
     * 1. USER KPI MANAGEMENT SUMMARY
     * =========================================================
     */
    public function getUserKpiSummary(int $days = 30): array
    {
        $days = max(1, (int) $days);

        $summary = $this->fetchPDO("
            SELECT
                COUNT(id) AS total_users,
                SUM(CASE WHEN created_at >= DATE_SUB(NOW(), INTERVAL {$days} DAY) THEN 1 ELSE 0 END) AS new_users,
                SUM(CASE WHEN last_login_at >= DATE_SUB(NOW(), INTERVAL {$days} DAY) THEN 1 ELSE 0 END) AS active_users
            FROM users
        ") ?: ['total_users' => 0, 'new_users' => 0, 'active_users' => 0];

        $levelCounts = $this->fetchAllPDO("
            SELECT 
                l.name AS level_name,
                COUNT(u.id) AS total
            FROM levels l
            LEFT JOIN users u ON u.level_id = l.id
            GROUP BY l.id, l.name, l.sort_order
            ORDER BY l.sort_order ASC
        ") ?: [];

        return [
            'total_users'  => (int) ($summary['total_users'] ?? 0),
            'new_users'    => (int) ($summary['new_users'] ?? 0),
            'active_users' => (int) ($summary['active_users'] ?? 0),
            'level_counts' => $levelCounts,
        ];
    }

    /**
     * =========================================================
     * 2. PAGINATED USER LIST & FILTERS
     * =========================================================
     */
    public function getUsersPaginated(array $filters = [], int $page = 1, int $perPage = 10): array
    {
        $page = max(1, $page);
        $perPage = max(1, $perPage);
        $offset = ($page - 1) * $perPage;

        $where = [];
        $params = [];

        if (!empty($filters['search'])) {
            $searchTerm = '%' . trim($filters['search']) . '%';
            $where[] = "(u.name LIKE :search_name OR u.username LIKE :search_user OR u.email LIKE :search_email)";
            $params['search_name']  = $searchTerm;
            $params['search_user']  = $searchTerm;
            $params['search_email'] = $searchTerm;
        }

        if (!empty($filters['level_id'])) {
            $where[] = "u.level_id = :level_id";
            $params['level_id'] = (int) $filters['level_id'];
        }

        if (!empty($filters['role'])) {
            $where[] = "u.role = :role";
            $params['role'] = trim($filters['role']);
        }

        if (!empty($filters['days'])) {
            $days = max(1, (int) $filters['days']);
            $where[] = "u.created_at >= DATE_SUB(NOW(), INTERVAL {$days} DAY)";
        }

        $whereSql = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";
        $sortOrder = (isset($filters['sort']) && strtolower($filters['sort']) === 'asc') ? 'ASC' : 'DESC';

        $countQuery = "SELECT COUNT(u.id) AS total FROM users u {$whereSql}";
        $totalRowsRow = $this->fetchPDO($countQuery, $params);
        $totalRows = (int) ($totalRowsRow['total'] ?? 0);

        $dataQuery = "
            SELECT 
                u.id,
                u.name,
                u.username,
                u.email,
                u.avatar,
                u.role,
                u.auth_provider,
                u.last_login_at,
                u.created_at,
                l.name AS level_name,
                l.slug AS level_slug
            FROM users u
            LEFT JOIN levels l ON l.id = u.level_id
            {$whereSql}
            ORDER BY u.created_at {$sortOrder}
            LIMIT {$perPage} OFFSET {$offset}
        ";

        $users = $this->fetchAllPDO($dataQuery, $params) ?: [];

        return [
            'data'         => $users,
            'total_rows'   => $totalRows,
            'current_page' => $page,
            'per_page'     => $perPage,
            'total_pages'  => (int) ceil($totalRows / $perPage),
        ];
    }
/**
     * =========================================================
     * 3. USER DETAIL & ACTIVITY SUMMARY (Tabel: user_learning_progress & quiz_attempts)
     * =========================================================
     */
    public function getUserById(int $id): ?array
    {
        $user = $this->fetchPDO("
            SELECT 
                u.*,
                l.name AS level_name,
                l.slug AS level_slug
            FROM users u
            LEFT JOIN levels l ON l.id = u.level_id
            WHERE u.id = :id
            LIMIT 1
        ", ['id' => $id]);

        return $user ?: null;
    }

    public function getUserActivitySummary(int $userId): array
    {
        // 1. Query Rekapitulasi Progres dari tabel user_learning_progress
        $sqlProgress = "
            SELECT 
                COUNT(id) AS total_records,
                SUM(CASE WHEN is_completed = 1 THEN 1 ELSE 0 END) AS total_completed,
                SUM(CASE WHEN is_completed = 1 AND (type = 'material' OR module = 'material') THEN 1 ELSE 0 END) AS completed_materials,
                SUM(CASE WHEN is_completed = 1 AND (type = 'quiz' OR module = 'quiz') THEN 1 ELSE 0 END) AS completed_quizzes,
                SUM(CASE WHEN is_completed = 1 AND (type IN ('vocabulary', 'dictionary', 'hiragana', 'katakana', 'kanji', 'grammar') OR module = 'dictionary') THEN 1 ELSE 0 END) AS completed_vocab,
                SUM(CASE WHEN is_completed = 1 AND (type = 'flashcard' OR module = 'flashcard') THEN 1 ELSE 0 END) AS completed_flashcards
            FROM user_learning_progress
            WHERE user_id = :user_id
        ";

        try {
            $summary = $this->fetchPDO($sqlProgress, ['user_id' => $userId]) ?: [];
        } catch (\Exception $e) {
            $summary = [];
        }

        // 2. Query Statistik Kuis dari tabel quiz_attempts (Safe Catch)
        $quizSummary = [
            'total_attempts' => 0,
            'avg_score'      => 0,
            'passed_quiz'    => 0
        ];

        try {
            $quizSummary = $this->fetchPDO("
                SELECT 
                    COUNT(id) AS total_attempts,
                    COALESCE(AVG(score), 0) AS avg_score,
                    SUM(CASE WHEN score >= 70 THEN 1 ELSE 0 END) AS passed_quiz
                FROM quiz_attempts
                WHERE user_id = :user_id
            ", ['user_id' => $userId]) ?: $quizSummary;
        } catch (\Exception $e) {
            // Fallback aman jika tabel quiz_attempts belum dibuat
        }

        // 3. Return gabungan data lengkap tanpa dobel return
        return [
            'total_items'          => (int) ($summary['total_records'] ?? 0),
            'completed_items'      => (int) ($summary['total_completed'] ?? 0),
            'completed_materials'  => (int) ($summary['completed_materials'] ?? 0),
            'completed_quizzes'    => (int) ($summary['completed_quizzes'] ?? 0),
            'completed_vocab'      => (int) ($summary['completed_vocab'] ?? 0),
            'completed_flashcards' => (int) ($summary['completed_flashcards'] ?? 0),
            'quiz_attempts'        => (int) ($quizSummary['total_attempts'] ?? 0),
            'quiz_avg_score'       => round((float) ($quizSummary['avg_score'] ?? 0), 1),
            'quiz_passed'          => (int) ($quizSummary['passed_quiz'] ?? 0),
        ];
    }

    /**
     * =========================================================
     * 4. CRUD OPERATIONS & HELPER VALIDATION
     * =========================================================
     */
    public function createUser(array $data): bool
    {
        $sql = "
            INSERT INTO users (
                name, username, email, password, avatar, age, birth_date,
                level_id, role, auth_provider, created_at, updated_at
            ) VALUES (
                :name, :username, :email, :password, :avatar, :age, :birth_date,
                :level_id, :role, 'local', NOW(), NOW()
            )
        ";

        return $this->executePDO($sql, [
            'name'       => $data['name'],
            'username'   => $data['username'],
            'email'      => $data['email'],
            'password'   => password_hash($data['password'], PASSWORD_DEFAULT),
            'avatar'     => $data['avatar'] ?? 'avatar-1.png',
            'age'        => !empty($data['age']) ? (int)$data['age'] : null,
            'birth_date' => !empty($data['birth_date']) ? $data['birth_date'] : null,
            'level_id'   => !empty($data['level_id']) ? (int)$data['level_id'] : null,
            'role'       => $data['role'] ?? 'user',
        ]);
    }

    public function updateUser(int $id, array $data): bool
    {
        $params = [
            'id'       => $id,
            'level_id' => !empty($data['level_id']) ? (int)$data['level_id'] : null,
            'role'     => $data['role'] ?? 'user',
        ];

        $passwordSql = "";
        if (!empty($data['password'])) {
            $passwordSql = ", password = :password";
            $params['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }

        $sql = "
            UPDATE users SET
                level_id = :level_id,
                role = :role,
                updated_at = NOW()
                {$passwordSql}
            WHERE id = :id
        ";

        return $this->executePDO($sql, $params);
    }

    public function deleteUser(int $id): bool
    {
        return $this->executePDO("DELETE FROM users WHERE id = :id", ['id' => $id]);
    }

    public function isEmailExists(string $email, ?int $excludeId = null): bool
    {
        $sql = "SELECT COUNT(id) AS total FROM users WHERE email = :email";
        $params = ['email' => trim($email)];

        if ($excludeId !== null) {
            $sql .= " AND id != :exclude_id";
            $params['exclude_id'] = $excludeId;
        }

        $row = $this->fetchPDO($sql, $params);
        return ((int) ($row['total'] ?? 0)) > 0;
    }

    public function isUsernameExists(string $username, ?int $excludeId = null): bool
    {
        $sql = "SELECT COUNT(id) AS total FROM users WHERE username = :username";
        $params = ['username' => trim($username)];

        if ($excludeId !== null) {
            $sql .= " AND id != :exclude_id";
            $params['exclude_id'] = $excludeId;
        }

        $row = $this->fetchPDO($sql, $params);
        return ((int) ($row['total'] ?? 0)) > 0;
    }

    public function getAllLevels(): array
    {
        return $this->fetchAllPDO("SELECT id, name, slug FROM levels ORDER BY sort_order ASC") ?: [];
    }
}