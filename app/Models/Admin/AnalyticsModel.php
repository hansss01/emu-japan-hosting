<?php

namespace App\Models\Admin;

use Core\Model;

class AnalyticsModel extends Model
{
    /**
     * Helper Private: Generate deret tanggal lengkap (Zero-Filling)
     * Menghasilkan array indexed tanggal berurutan dari [NOW - ($days-1)] sampai [NOW]
     */
    private function generateDateRange(int $days): array
    {
        $range = [];
        $daysCount = max(1, $days);

        for ($i = $daysCount - 1; $i >= 0; $i--) {
            $dateKey = date('Y-m-d', strtotime("-{$i} days"));
            $range[$dateKey] = [
                'date'      => date('d M', strtotime($dateKey)),
                'raw_date'  => $dateKey,
                'total'     => 0,
                'attempts'  => 0,
                'avg_score' => 0
            ];
        }

        return $range;
    }

    /**
     * Helper Private: Menghitung tanggal mulai query SQL
     */
    private function getStartDate(int $days): string
    {
        if ($days === 1) {
            return date('Y-m-d 00:00:00');
        }
        return date('Y-m-d 00:00:00', strtotime("-" . ($days - 1) . " days"));
    }

    /**
     * =========================================================
     * 1. USER ANALYTICS
     * =========================================================
     */
    public function getUserAnalytics(int $days = 30): array
    {
        $days = max(1, (int) $days);
        $startDate = $this->getStartDate($days);

        // A. Ringkasan User Metric
        $userSummary = $this->fetchPDO("
            SELECT
                COUNT(id) AS total_users,
                SUM(CASE WHEN created_at >= ? THEN 1 ELSE 0 END) AS new_users,
                SUM(CASE WHEN last_login_at >= ? THEN 1 ELSE 0 END) AS active_users
            FROM users
        ", [$startDate, $startDate]) ?: ['total_users' => 0, 'new_users' => 0, 'active_users' => 0];

        // B. Tren Pertumbuhan User Baru dengan Zero-Filling
        $dbGrowth = $this->fetchAllPDO("
            SELECT 
                DATE(created_at) AS date_key,
                COUNT(id) AS total
            FROM users
            WHERE created_at >= ?
            GROUP BY DATE(created_at)
            ORDER BY date_key ASC
        ", [$startDate]) ?: [];

        $dateRange = $this->generateDateRange($days);
        foreach ($dbGrowth as $row) {
            $key = $row['date_key'] ?? '';
            if (isset($dateRange[$key])) {
                $dateRange[$key]['total'] = (int) $row['total'];
            }
        }

        // Format Ulang Array untuk JavaScript / Chart
        $userGrowth = [];
        foreach ($dateRange as $item) {
            $userGrowth[] = [
                'date'  => $item['date'],
                'total' => $item['total']
            ];
        }

        // C. Distribusi User Berdasarkan Level
        $levelDistribution = $this->fetchAllPDO("
            SELECT 
                l.id,
                l.name AS level_name,
                l.slug AS level_slug,
                COUNT(u.id) AS total_users
            FROM levels l
            LEFT JOIN users u ON u.level_id = l.id
            GROUP BY l.id, l.name, l.slug, l.sort_order
            ORDER BY l.sort_order ASC
        ") ?: [];

        return [
            'summary' => [
                'total_users'  => (int) ($userSummary['total_users'] ?? 0),
                'new_users'    => (int) ($userSummary['new_users'] ?? 0),
                'active_users' => (int) ($userSummary['active_users'] ?? 0),
            ],
            'growth'             => $userGrowth,
            'level_distribution' => $levelDistribution,
        ];
    }

    /**
     * =========================================================
     * 2. CONTENT ANALYTICS (Pertumbuhan & Aktivitas Produksi Konten)
     * =========================================================
     */
    public function getContentAnalytics(int $days = 30): array
    {
        $days = max(1, (int) $days);
        $startDate = $this->getStartDate($days);

        $tables = [
            'materials'  => 'materials',
            'quizzes'    => 'quizzes',
            'flashcards' => 'flashcards',
            'vocabulary' => 'dictionary',
            'howto'      => 'how_to',
        ];

        $result = [];

        foreach ($tables as $key => $table) {
            // Total penambahan baru dalam periode
            $newRow = $this->fetchPDO("
                SELECT COUNT(id) AS total 
                FROM {$table} 
                WHERE created_at >= ?
            ", [$startDate]);

            // Daily breakdown dengan Zero-Filling
            $dbTrend = $this->fetchAllPDO("
                SELECT 
                    DATE(created_at) AS date_key,
                    COUNT(id) AS total
                FROM {$table}
                WHERE created_at >= ?
                GROUP BY DATE(created_at)
                ORDER BY date_key ASC
            ", [$startDate]) ?: [];

            $dateRange = $this->generateDateRange($days);
            foreach ($dbTrend as $row) {
                $dKey = $row['date_key'] ?? '';
                if (isset($dateRange[$dKey])) {
                    $dateRange[$dKey]['total'] = (int) $row['total'];
                }
            }

            $dailyTrend = [];
            foreach ($dateRange as $item) {
                $dailyTrend[] = [
                    'date'  => $item['date'],
                    'total' => $item['total']
                ];
            }

            $result[$key] = [
                'new_count'   => (int) ($newRow['total'] ?? 0),
                'daily_trend' => $dailyTrend,
            ];
        }

        return $result;
    }

    /**
     * =========================================================
     * 3. LEARNING ANALYTICS (Aktivitas Belajar & Materi Terpopuler)
     * =========================================================
     */
    public function getLearningAnalytics(int $days = 30): array
    {
        $days = max(1, (int) $days);
        $startDate = $this->getStartDate($days);

        // A. Ringkasan Progress Pembelajaran
        $progressSummary = $this->fetchPDO("
            SELECT 
                COUNT(id) AS activity_records,
                SUM(CASE WHEN is_completed = 1 THEN 1 ELSE 0 END) AS total_completed
            FROM user_learning_progress
            WHERE (last_viewed >= ?
                OR updated_at >= ?
                OR created_at >= ?)
        ", [$startDate, $startDate, $startDate]) ?: ['activity_records' => 0, 'total_completed' => 0];

        $activityRecords = (int) ($progressSummary['activity_records'] ?? 0);
        $totalCompleted  = (int) ($progressSummary['total_completed'] ?? 0);
        $completionRate  = $activityRecords > 0 ? round(($totalCompleted / $activityRecords) * 100, 1) : 0;

        // B. Top 5 Materi Paling Banyak Dipelajari
        $topMaterials = $this->fetchAllPDO("
            SELECT 
                m.id,
                m.title,
                COUNT(p.id) AS view_count,
                SUM(CASE WHEN p.is_completed = 1 THEN 1 ELSE 0 END) AS completed_count
            FROM user_learning_progress p
            JOIN materials m ON m.id = p.item_id
            WHERE (p.module = 'material' OR p.type = 'material')
              AND (p.last_viewed >= ? OR p.updated_at >= ?)
            GROUP BY m.id, m.title
            ORDER BY view_count DESC
            LIMIT 5
        ", [$startDate, $startDate]) ?: [];

        return [
            'summary' => [
                'activity_records' => $activityRecords,
                'total_completed'  => $totalCompleted,
                'completion_rate'  => $completionRate,
            ],
            'top_materials' => $topMaterials,
        ];
    }

    /**
     * =========================================================
     * 4. QUIZ ANALYTICS (Analisis Hasil & Performa Quiz)
     * =========================================================
     */
    public function getQuizAnalytics(int $days = 30): array
    {
        $days = max(1, (int) $days);
        $startDate = $this->getStartDate($days);

        // A. Ringkasan Performa Quiz (tetap mengambil skor dari tabel quiz_attempts)
        $quizSummary = $this->fetchPDO("
            SELECT 
                COUNT(id) AS total_attempts,
                COALESCE(AVG(score), 0) AS average_score,
                SUM(CASE WHEN score >= 60 THEN 1 ELSE 0 END) AS passed_attempts
            FROM quiz_attempts
            WHERE status = 'completed'
              AND created_at >= ?
        ", [$startDate]) ?: ['total_attempts' => 0, 'average_score' => 0, 'passed_attempts' => 0];

        $totalAttempts  = (int) ($quizSummary['total_attempts'] ?? 0);
        $passedAttempts = (int) ($quizSummary['passed_attempts'] ?? 0);
        $passRate       = $totalAttempts > 0 ? round(($passedAttempts / $totalAttempts) * 100, 1) : 0;

        // B. Daily Attempt Trend dengan Zero-Filling
        $dbQuizTrend = $this->fetchAllPDO("
            SELECT 
                DATE(created_at) AS date_key,
                COUNT(id) AS attempts,
                ROUND(AVG(score), 1) AS avg_score
            FROM quiz_attempts
            WHERE status = 'completed'
              AND created_at >= ?
            GROUP BY DATE(created_at)
            ORDER BY date_key ASC
        ", [$startDate]) ?: [];

        $dateRange = $this->generateDateRange($days);
        foreach ($dbQuizTrend as $row) {
            $qKey = $row['date_key'] ?? '';
            if (isset($dateRange[$qKey])) {
                $dateRange[$qKey]['attempts']  = (int) $row['attempts'];
                $dateRange[$qKey]['avg_score'] = (float) $row['avg_score'];
            }
        }

        $dailyQuizTrend = [];
        foreach ($dateRange as $item) {
            $dailyQuizTrend[] = [
                'date'      => $item['date'],
                'attempts'  => $item['attempts'],
                'avg_score' => $item['avg_score']
            ];
        }

        // C. Top 5 Quiz Terpopuler
        $popularQuizzes = $this->fetchAllPDO("
            SELECT 
                q.id,
                q.title,
                COUNT(qa.id) AS attempt_count,
                ROUND(AVG(qa.score), 1) AS avg_score
            FROM quiz_attempts qa
            JOIN quizzes q ON q.id = qa.quiz_id
            WHERE qa.status = 'completed'
              AND qa.created_at >= ?
            GROUP BY q.id, q.title
            ORDER BY attempt_count DESC
            LIMIT 5
        ", [$startDate]) ?: [];

        // D. Top 5 Quiz Tersulit
        $hardestQuizzes = $this->fetchAllPDO("
            SELECT 
                q.id,
                q.title,
                COUNT(qa.id) AS attempt_count,
                ROUND(AVG(qa.score), 1) AS avg_score
            FROM quiz_attempts qa
            JOIN quizzes q ON q.id = qa.quiz_id
            WHERE qa.status = 'completed'
              AND qa.created_at >= ?
            GROUP BY q.id, q.title
            HAVING attempt_count >= 1
            ORDER BY avg_score ASC
            LIMIT 5
        ", [$startDate]) ?: [];

        return [
            'summary' => [
                'total_attempts' => $totalAttempts,
                'average_score'  => round((float) ($quizSummary['average_score'] ?? 0), 1),
                'pass_rate'      => $passRate,
            ],
            'daily_trend'     => $dailyQuizTrend,
            'popular_quizzes' => $popularQuizzes,
            'hardest_quizzes' => $hardestQuizzes,
        ];
    }
}